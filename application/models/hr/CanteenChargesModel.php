<?php
class CanteenChargesModel extends MasterModel{
    private $canteen_log = "canteen_log";
    
	public function getDTRows($data){
        $data['tableName'] = $this->canteen_log;
        $data['select'] = "canteen_log.*,employee_master.emp_code,employee_master.emp_name";
        $data['leftJoin']['employee_master'] = "employee_master.id = canteen_log.emp_id";
       
        $data['searchCol'][] = "emp_code";
        $data['searchCol'][] = "emp_name";
        $data['searchCol'][] = "month";
        $data['searchCol'][] = "amount";

		$columns =array('','','emp_code','emp_name','month','amount');
		if(isset($data['order'])){$data['order_by'][$columns[$data['order'][0]['column']]] = $data['order'][0]['dir'];}
        return $this->pagingRows($data);
    }

    public function getCanteenChargesData($id){
        $data['tableName'] = $this->canteen_log;
        $data['where']['id'] = $id;
        return $this->row($data);
    }

    public function save($data){  
        try{
			$this->db->trans_begin();

            $canteenLogData = [
                'id' => $data['id'],
                'emp_code' => $data['emp_code'],
                'emp_id' => $data['emp_id'],
                'month' => date('Y-m-d',strtotime($data['month'])),
                'amount' => (!empty($data['amount']) ? ($data['amount']) : 0),
                'created_by' => $data['created_by']
            ];
            $this->store($this->canteen_log,$canteenLogData);

            $result = ['status' => 1, 'message' => 'Canteen Charges saved successfully.'];

			if ($this->db->trans_status() !== FALSE):
				$this->db->trans_commit();
				return $result;
			endif;
		}catch(\Exception $e){
			$this->db->trans_rollback();
			return ['status'=>2,'message'=>"somthing is wrong. Error : ".$e->getMessage()];
		}	
    }

    public function delete($id){
        return $this->trash($this->canteen_log,['id'=>$id],'Canteen Charges');
    }

    public function getExcelData(){
        $data['tableName'] = $this->canteen_log;
        $data['select'] = 'canteen_log.*,employee_master.emp_name';
        $data['leftJoin']['employee_master'] = 'employee_master.id = canteen_log.emp_id';
        $result = $this->rows($data);
        return $result;
    }

    public function getEmployeeByCode($emp_code){
        $data['tableName'] = 'employee_master';
        $data['select'] = "employee_master.id, employee_master.emp_code";
        $data['where']['emp_code'] = $emp_code;
        return $this->row($data);
    }
}
?>