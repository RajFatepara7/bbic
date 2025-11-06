<?php
class BalancingReportModel extends MasterModel{
    private $qc_report_master = "qc_report_master";
    private $qc_report_trans = "qc_report_trans";
    private $job_transaction = "job_transaction";

    public function getDTRows($data){
        $data['tableName'] = $this->job_transaction;
        $data['select']="job_transaction.*,item_master.full_name,item_master.item_code,mc.item_name as machine_name,mc.item_code as machine_code,job_card.job_number,process_master.process_name,job_card.party_id,item_master.item_name";
        $data['leftJoin']['job_card'] = "job_card.id = job_transaction.job_card_id";
        $data['leftJoin']['process_master'] = "process_master.id = job_transaction.process_id";
        $data['leftJoin']['item_master'] = "item_master.id = job_transaction.product_id";
        $data['leftJoin']['item_master mc'] = "mc.id = job_transaction.machine_id";
        $data['where']['job_transaction.entry_type'] = 0;
        $data['where']['job_transaction.process_id'] = 6;
        $data['group_by'][] = "job_transaction.id";

        if(!empty($data['status'])) { $data['where']['job_transaction.is_report'] = 2; }
        else{ $data['where_in']['job_transaction.is_report'] = "0,1"; }

        $data['searchCol'][] = "";
        $data['searchCol'][] = "";
        $data['searchCol'][] = "job_card.job_number";
        $data['searchCol'][] = "item_master.item_code";
        $data['searchCol'][] = "item_master.item_name";
        $data['searchCol'][] = "process_master.process_name";
        $data['searchCol'][] = "CONCAT(mc.item_code,mc.item_name)";

		$columns = array('','','job_card.job_number',"item_master.item_code",'item_master.item_name','process_master.process_name','mc.item_code');
		if(isset($data['order'])){$data['order_by'][$columns[$data['order'][0]['column']]] = $data['order'][0]['dir'];}
        return $this->pagingRows($data);
    }

    public function save($data){
        try {
            $this->db->trans_begin();
            
            $hardness = $data['hardness'];
            $res_unbalance = $data['res_unbalance'];
            $operator = $data['operator'];
            $supervisor = $data['supervisor'];
            $trans_id = $data['trans_id'];

            unset($data['hardness'],$data['res_unbalance'],$data['operator'],$data['supervisor'],$data['trans_id']);

            $masterSave = $this->store($this->qc_report_master,$data);
            $this->edit($this->job_transaction, ['id'=>$data['job_trans_id']], ['is_report'=>1]);
            foreach($hardness as $key=>$value){
              //if(!empty($value))
               // {
                    $transData = [
                        'id' => $trans_id[$key],
                        'entry_type' => $data['entry_type'],
                        'qc_master_id' => (!empty($data['id'])? $data['id'] : $masterSave['insert_id']),
                        'hardness' => $value,
                        'res_unbalance' => $res_unbalance[$key],
                        'operator' => $operator[$key],
                        'supervisor' => $supervisor[$key],
                        'created_by' => $data['created_by']
                    ];
                    $this->store($this->qc_report_trans,$transData);
              //  }
            }
			$result = ['status'=>1,'message'=>'Balancing report saved successfully.','url'=>base_url("balancingReport")];

            if ($this->db->trans_status() !== FALSE) :
                $this->db->trans_commit();
                return $result;
            endif;
        } catch (\Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
        }
	}

    public function getBalancingReportTrans($id){
        $data['tableName'] = $this->qc_report_trans;
        $data['select'] = "qc_report_trans.*,operator.emp_name as operatorName,supervisor.emp_name as supervisorName,qc_report_master.job_trans_id";
        $data['leftJoin']['qc_report_master'] = "qc_report_master.id = qc_report_trans.qc_master_id";
        $data['leftJoin']['employee_master operator'] = "operator.id = qc_report_trans.operator";
        $data['leftJoin']['employee_master supervisor'] = "supervisor.id = qc_report_trans.supervisor";
        $data['where']['qc_report_master.job_trans_id'] = $id;
        return $this->rows($data);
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