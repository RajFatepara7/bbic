<?php
class DepartmentModel extends MasterModel{
    private $departmentMaster = "department_master";
    private $empMaster = "employee_master";
    
	public function getDTRows($data){
        $data['tableName'] = $this->departmentMaster;
        $data['searchCol'][] = "name";
		$columns =array('','','name');
		if(isset($data['order'])){$data['order_by'][$columns[$data['order'][0]['column']]] = $data['order'][0]['dir'];}
        return $this->pagingRows($data);
    }
    
	public function getDepartmentList($is_production=""){
        $data['tableName'] = $this->departmentMaster;
		if(!empty($type)){$data['where']['is_production'] = $is_production;}
        return $this->rows($data);
    }

    public function getDepartment($id){
        $data['where']['id'] = $id;
        $data['tableName'] = $this->departmentMaster;
        return $this->row($data);
    }

    public function getEmployees($id=0){
		if(!empty($id))
		{
			$data['where']['id'] = $id;
			$data['tableName'] = $this->empMaster;
			return $this->row($data);
		}
		else
		{
			$data['order_by']['emp_name']='ASC';
			$data['tableName'] = $this->empMaster;
			return $this->rows($data);
		}
    }
	
    public function getLeaveAuthorities($emp_ids){
        $data['select'] = 'emp_name';
        $data['where_in']['id'] = $emp_ids;
        $data['tableName'] = $this->empMaster;
		$data['resultType']='resultRows';
        return $this->specificRow($data);
    }
	
    public function getLeaveAuthority($emp_id){
        $data['select'] = 'emp_name';
        $data['where']['id'] = $emp_id;
        $data['tableName'] = $this->empMaster;
        return $this->specificRow($data);
    }
	
	//Updated  By Karmi @27/04/2022
    public function save($data){
        if($this->checkDuplicate($data['name'],$data['id']) > 0):
            $errorMessage['name'] = "Department name is duplicate.";
            $result = ['status'=>0,'message'=>$errorMessage];
        else:
            $result =  $this->store($this->departmentMaster,$data,'Department');
        endif;
        return $result;
    }

    public function checkDuplicate($name,$id=""){
        $data['tableName'] = $this->departmentMaster;
        $data['where']['name'] = $name;
        
        if(!empty($id))
            $data['where']['id !='] = $id;
        return $this->numRows($data);
    }

    public function delete($id){
        return $this->trash($this->departmentMaster,['id'=>$id],'Department');
    }
	
	public function getDeptListWithEmpCount(){
        $data['tableName'] = $this->departmentMaster;
		$data['select'] = "department_master.id,department_master.name as dept_name,emp.total_emp";
		$data['leftJoin']['(SELECT COUNT(*) as total_emp,emp_dept_id from employee_master where is_delete=0 GROUP BY emp_dept_id) as emp'] = "emp.emp_dept_id=department_master.id";
		$data['customWhere'][] = "emp.total_emp > 0";
        return $this->rows($data);
    }
}
?>