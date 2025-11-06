<?php
class LeaveAuthorityModel extends MasterModel
{
    private $empMaster = "employee_master";
	
	public function getLeaveAuthority($postData){
		$postData['tableName'] = $this->empMaster;	
		$postData['select'] = "employee_master.id,employee_master.emp_name,employee_master.pla_id,employee_master.fla_id,";
		$postData['select'] .= '
		(
		    SELECT GROUP_CONCAT(pla_emp.emp_name) FROM employee_master as pla_emp WHERE FIND_IN_SET(pla_emp.id, employee_master.pla_id) AND is_delete = 0
		) as plaList,
		(
		    SELECT GROUP_CONCAT(fla_emp.emp_name) FROM employee_master as fla_emp WHERE FIND_IN_SET(fla_emp.id, employee_master.fla_id) AND is_delete = 0
		) as flaList';
        $postData['where']['employee_master.emp_role !='] = "-1";
        if(!empty($postData['dept_id'])){$postData['where']['employee_master.emp_dept_id'] = $postData['dept_id'];}
        $postData['where']['employee_master.is_active'] = 1;
        $result = $this->rows($postData);
        //$this->printQuery();
        return $result;
    }
    
    public function saveAuthority($data){
        try{
            $this->db->trans_begin();

            $result = Array();
            if(!empty($data['id'])):	
                if(!empty($data['pla_id'])):
                    $result = $this->edit($this->empMaster, ['id'=>$data['id']], ['pla_id' => $data['pla_id'], 'fla_id' => $data['fla_id'], 'updated_by' => $data['updated_by'], 'updated_at' => $data['updated_at']]);
                else:
                    $result = $this->edit($this->empMaster, ['id'=>$data['id']], ['fla_id' => $data['fla_id'], 'updated_by' => $data['updated_by'], 'updated_at' => $data['updated_at']]);
                endif;
            endif;

            if ($this->db->trans_status() !== FALSE):
                $this->db->trans_commit();
                return $result;
            endif;
        }catch(\Exception $e){
            $this->db->trans_rollback();
            return ['status'=>2,'message'=>"somthing is wrong. Error : ".$e->getMessage()];
        }	
    }
    
    public function savePrimaryAuthority($data){
        try{
            $this->db->trans_begin();

            $result = Array();
            if(!empty($data['id'])):			         
                $result = $this->edit($this->empMaster, ['id'=>$data['id']], ['pla_id' => $data['pla_id'],'updated_by' => $data['updated_by'], 'updated_at' => $data['updated_at']]);
            endif;

            if ($this->db->trans_status() !== FALSE):
                $this->db->trans_commit();
                return $result;
            endif;
        }catch(\Exception $e){
            $this->db->trans_rollback();
            return ['status'=>2,'message'=>"somthing is wrong. Error : ".$e->getMessage()];
        }	
    }
    
    public function saveCopyAuthority($data){ 
        $to_id = explode(',',$data['emp_to_id']);
        $fromData = $this->employee->getEmp($data['from_id']);

        foreach($to_id as $key=>$value) :        
            $this->edit($this->empMaster, ['id'=>$value], ['pla_id' => $fromData->pla_id,'fla_id' => $fromData->fla_id]);
        endforeach;
        $result = ['status'=>1,'message'=>'Authority Copied successfully.'];
        return $result;
    }
}
?>