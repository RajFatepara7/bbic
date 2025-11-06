<?php
class HardnessTestReportModel extends MasterModel{
    private $qc_report_master = "qc_report_master";
    private $qc_report_trans = "qc_report_trans";

    public function nextReportNo($entry_type){
        $data['select'] = "MAX(report_no) as report_no";
        $data['where']['entry_type'] = $entry_type;
        $data['tableName'] = $this->qc_report_master;
		$report_no = $this->specificRow($data)->report_no;
		$nextReportNo = (!empty($report_no))?($report_no + 1):1;
		return $nextReportNo;
    }

    public function getDTRows($data){
        $data['tableName'] = $this->qc_report_master;
        $data['select'] = "qc_report_master.*,party_master.party_name,item_master.full_name,item_master.item_code,item_master.item_name";
        $data['leftJoin']['party_master'] = "party_master.id = qc_report_master.party_id";
        $data['leftJoin']['item_master'] = "item_master.id = qc_report_master.item_id";
        $data['where']['entry_type'] = 1;

        if(!empty($data['status'])) { $data['where']['qc_report_master.approved_by >'] = 0; }
        else{ $data['where']['qc_report_master.approved_by <='] = 0; }

        $data['searchCol'][] = "";
        $data['searchCol'][] = "";
        $data['searchCol'][] = "report_number";
        $data['searchCol'][] = "report_date";
        $data['searchCol'][] = "party_master.party_name";
        $data['searchCol'][] = "item_master.item_name";
        $data['searchCol'][] = "po_qty";
        $data['searchCol'][] = "dispatch_qty";

		$columns =array('','','report_number','report_date','party_master.party_name','item_master.item_name','po_qty','dispatch_qty');
		if(isset($data['order'])){$data['order_by'][$columns[$data['order'][0]['column']]] = $data['order'][0]['dir'];}
        return $this->pagingRows($data);
    }

    public function save($data){
        try {
            $this->db->trans_begin();

            $hardness = $data['hardness']; unset($data['hardness']);

            $masterSave = $this->store($this->qc_report_master,$data);

            foreach($hardness as $key=>$value){
                if(!empty($value))
                {
                    $transData = [
                        'id' => '',
                        'entry_type' => $data['entry_type'],
                        'qc_master_id' => $masterSave['insert_id'],
                        'hardness' => $value,
                        'created_by' => $data['created_by']
                    ];
                    $this->store($this->qc_report_trans,$transData);
                }
            }

			$result = ['status'=>1,'message'=>'Hardness test report saved successfully.','url'=>base_url("hardnessTestReport")];

            if ($this->db->trans_status() !== FALSE) :
                $this->db->trans_commit();
                return $result;
            endif;
        } catch (\Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
        }
	}

    public function delete($id){
        try {
            $this->db->trans_begin();

            $result = $this->trash($this->qc_report_master,['id'=>$id]);
            $this->trash($this->qc_report_trans,['qc_master_id'=>$id]);

            if ($this->db->trans_status() !== FALSE) :
                $this->db->trans_commit();
                return $result;
            endif;
        } catch (\Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
        }
    }
    
    public function approveReport($data){
        try {
            $this->db->trans_begin();

            $result = $this->store($this->qc_report_master,$data);

            if ($this->db->trans_status() !== FALSE) :
                $this->db->trans_commit();
                return $result;
            endif;
        } catch (\Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
        }
    }

    public function getHardnessTestReport($id){
        $data['tableName'] = $this->qc_report_master;
        $data['select'] = "qc_report_master.*,party_master.party_name,item_master.item_code,item_master.full_name,item_master.item_name,job_material_issue.batch_no,job_card.material_grade";
        $data['leftJoin']['party_master'] = "party_master.id = qc_report_master.party_id";
        $data['leftJoin']['item_master'] = "item_master.id = qc_report_master.item_id";
        $data['leftJoin']['job_card'] = "job_card.id = qc_report_master.job_card_id";
        $data['leftJoin']['job_material_issue'] = "job_material_issue.job_card_id = job_card.id";
        $data['where']['qc_report_master.entry_type'] = 1;
        $data['where']['qc_report_master.id'] = $id;
        return $this->row($data);
    }

    public function getHardnessTestReportTrans($id){
        $data['tableName'] = $this->qc_report_trans;
        $data['where']['qc_report_trans.entry_type'] = 1;
        $data['where']['qc_report_trans.qc_master_id'] = $id;
        return $this->rows($data);
    }
}