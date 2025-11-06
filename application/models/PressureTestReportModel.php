<?php
class PressureTestReportModel extends MasterModel{
    private $qc_report_master = "qc_report_master";
    private $job_transaction = "job_transaction";

    public function getDTRows($data){
        $data['tableName'] = $this->job_transaction;
        $data['select']="job_transaction.*,item_master.full_name,item_master.item_code,mc.item_name as machine_name,mc.item_code as machine_code,job_card.job_number,process_master.process_name,job_card.party_id";
        $data['leftJoin']['job_card'] = "job_card.id = job_transaction.job_card_id";
        $data['leftJoin']['process_master'] = "process_master.id = job_transaction.process_id";
        $data['leftJoin']['item_master'] = "item_master.id = job_transaction.product_id";
        $data['leftJoin']['item_master mc'] = "mc.id = job_transaction.machine_id";
        $data['where']['job_transaction.entry_type'] = 0;
        $data['where_in']['job_transaction.process_id'] = "28,34";
        $data['group_by'][] = "job_transaction.id";

        if(!empty($data['status'])) { $data['where']['job_transaction.is_report'] = 2; }
        else{ $data['where_in']['job_transaction.is_report'] = "0,1"; }

        $data['searchCol'][] = "";
        $data['searchCol'][] = "";
        $data['searchCol'][] = "job_card.job_number";
        $data['searchCol'][] = "item_master.item_code";
        $data['searchCol'][] = "item_master.full_name";
        $data['searchCol'][] = "process_master.process_name";
        $data['searchCol'][] = "CONCAT(mc.item_code,mc.item_name)";

		$columns = array('','','job_card.job_number',"item_master.item_code",'item_master.full_name','process_master.process_name','mc.item_code');
		if(isset($data['order'])){$data['order_by'][$columns[$data['order'][0]['column']]] = $data['order'][0]['dir'];}
        return $this->pagingRows($data);
    }

    public function save($data){
        try {
            $this->db->trans_begin();

            $this->store($this->qc_report_master,$data);
            $this->edit($this->job_transaction, ['id'=>$data['job_trans_id']], ['is_report'=>1]);

			$result = ['status'=>1,'message'=>'Pressure test report saved successfully.','url'=>base_url("pressureTestReport")];

            if ($this->db->trans_status() !== FALSE) :
                $this->db->trans_commit();
                return $result;
            endif;
        } catch (\Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
        }
	}

    public function getPressureTestReport($id){
        $data['tableName'] = $this->qc_report_master;
        $data['select'] = "qc_report_master.*,party_master.party_name,item_master.full_name,item_master.drawing_no,inspector.emp_name as inspector,approve.emp_name as approve_by,job_card.material_grade,job_transaction.job_card_id,foundry_inward.po_no,foundry_inward.po_line";
        $data['leftJoin']['party_master'] = "party_master.id = qc_report_master.party_id";
        $data['leftJoin']['item_master'] = "item_master.id = qc_report_master.item_id";
        $data['leftJoin']['employee_master inspector'] = "inspector.id = qc_report_master.tested_by";
        $data['leftJoin']['employee_master approve'] = "approve.id = qc_report_master.approved_by";
        $data['leftJoin']['job_transaction'] = "job_transaction.id = qc_report_master.job_trans_id";
        $data['leftJoin']['job_card'] = "job_card.id = job_transaction.job_card_id";
        $data['leftJoin']['job_material_issue'] =  "job_material_issue.job_card_id = job_card.id";
        $data['leftJoin']['foundry_inward'] =  "job_material_issue.fi_id = foundry_inward.id";
        $data['where']['qc_report_master.job_trans_id'] = $id;
        return $this->row($data);
    }
    
    public function approveReport($data){
        try {
            $this->db->trans_begin();

            $result = $this->edit($this->qc_report_master, ['job_trans_id'=>$data['id']], ['approved_by'=>$data['approved_by'], 'approved_at'=>$data['approved_at']]);
            $this->edit($this->job_transaction, ['id'=>$data['id']], ['is_report'=>2]);

            if ($this->db->trans_status() !== FALSE) :
                $this->db->trans_commit();
                return $result;
            endif;
        } catch (\Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
        }
    }
}