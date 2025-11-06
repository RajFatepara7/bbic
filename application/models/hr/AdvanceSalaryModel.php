<?php
class AdvanceSalaryModel extends MasterModel
{
    private $advanceSalary = "advance_salary";
    private $empMaster = "employee_master";
    private $emp_facility = "emp_facility";

	public function getDTRows($data){
        $data['tableName'] = $this->advanceSalary;
        $data['select'] = "advance_salary.*,employee_master.emp_name,employee_master.emp_code,sanction.emp_name as sanctioned_by_name,(advance_salary.sanctioned_amount - advance_salary.deposit_amount) as pending_amount,facility_master.ficility_type,dept.name as dept_name";
        $data['leftJoin']['employee_master'] = "advance_salary.emp_id = employee_master.id";
        $data['leftJoin']['employee_master as sanction'] = "advance_salary.sanctioned_by = sanction.id";
        $data['leftJoin']['facility_master'] = "advance_salary.facility_id = facility_master.id";
        $data['leftJoin']['department_master dept'] = "employee_master.emp_dept_id = dept.id";
        $data['where']['advance_salary.type'] = 1;
        $data['order_by']['advance_salary.entry_date']='DESC';
        $data['order_by']['advance_salary.id']='DESC';

            
        $data['searchCol'][] = "advance_salary.entry_date";
        $data['searchCol'][] = "CONCAT(employee_master.emp_code,' ',employee_master.emp_name)";
        $data['searchCol'][] = "advance_salary.amount";
        $data['searchCol'][] = "advance_salary.reason";
        $data['searchCol'][] = "sanction.emp_name";
        $data['searchCol'][] = "advance_salary.sanctioned_at";
        $data['searchCol'][] = "advance_salary.sanctioned_amount";
        $data['searchCol'][] = "advance_salary.deposit_amount";
        $data['searchCol'][] = "(advance_salary.sanctioned_amount - advance_salary.deposit_amount)";
        
		$columns =array('','');
        $i=2;
        foreach($data['searchCol'] as $key=>$colName):
            $columns[$i] = $colName;$i++;
        endforeach;
		
		if(isset($data['order'])){$data['order_by'][$columns[$data['order'][0]['column']]] = $data['order'][0]['dir'];}
        $result = $this->pagingRows($data);
        
        return $result;
    }

    public function getAdvanceSalary($id){
        $data['tableName'] = $this->advanceSalary;        
        $data['select'] = "advance_salary.*,employee_master.emp_name,employee_master.emp_code";
        $data['leftJoin']['employee_master'] = "advance_salary.emp_id = employee_master.id";
        $data['where']['advance_salary.id'] = $id;
        return $this->row($data);
    }

    public function save($data){         
        return $this->store($this->advanceSalary,$data,'AdvanceSalary');         
    }  

    public function delete($id){
         return $this->trash($this->advanceSalary,['id'=>$id],'AdvanceSalary');
    }
    
    public function savePenalty($data){
        return $this->store($this->advanceSalary,$data,'Penalty');
    }

    public function getPenaltyList($data = []){
        $queryData['tableName'] = $this->advanceSalary;
        $queryData['select'] = "advance_salary.*,advance_salary.entry_date as date,employee_master.emp_name,employee_master.emp_code";
        
        $queryData['leftJoin']['employee_master'] = "advance_salary.emp_id = employee_master.id";
        
        $queryData['where']['advance_salary.type'] = 2;
        if(!empty($data['from_date']) && !empty($data['to_date'])):
            $queryData['where']['advance_salary.entry_date >='] = $data['from_date'];
            $queryData['where']['advance_salary.entry_date <='] = $data['to_date'];
        endif;

        $queryData['order_by']['advance_salary.entry_date']='DESC';
        $queryData['order_by']['advance_salary.id']='DESC';

        $result = $this->rows($queryData);
        return $result;
    }
    
    public function getPenaltyRows($data){
        $data['tableName'] = $this->advanceSalary;
        $data['select'] = "advance_salary.*,advance_salary.entry_date as date,employee_master.emp_name,employee_master.emp_code";
        $data['leftJoin']['employee_master'] = "advance_salary.emp_id = employee_master.id";
        $data['where']['advance_salary.type'] = 2;
        $data['order_by']['advance_salary.entry_date']='DESC';
        $data['order_by']['advance_salary.id']='DESC';

        $data['searchCol'][] = "";
        $data['searchCol'][] = "";
        $data['searchCol'][] = "DATE_FORMAT(advance_salary.entry_date,'%d-%m-%Y')";
        $data['searchCol'][] = "employee_master.emp_name";
        $data['searchCol'][] = "advance_salary.amount";
        $data['searchCol'][] = "advance_salary.reason";

        $columns =array('','','advance_salary.entry_date','employee_master.emp_name','advance_salary.amount','advance_salary.reason');		    
		if(isset($data['order'])){$data['order_by'][$columns[$data['order'][0]['column']]] = $data['order'][0]['dir'];}
        $result = $this->pagingRows($data);
        return $result;
    }
    
    public function getAdvanceRTGS($data){
        $data['tableName'] = $this->advanceSalary;
        $data['select'] = "advance_salary.*,employee_master.ename_bank,employee_master.bank_branch,employee_master.ifsc_code,employee_master.account_no,employee_master.bank_name";
        $data['leftJoin']['employee_master'] = "advance_salary.emp_id = employee_master.id";
        $data['where']['advance_salary.payment_mode'] = "BA";
        $data['where']['advance_salary.entry_date '] = $data['from_date'];
        if(!empty($data['rtgs'])){
            $data['where']['employee_master.bank_name !='] = "BANK OF INDIA";
        }else{
            $data['where']['employee_master.bank_name'] = "BANK OF INDIA";
        }
        return $this->rows($data);
    }
    
        /* Facility*/
    //23-08-2024
    public function saveFacility($data){
        return $this->store($this->emp_facility,$data,'Facility');
    }

    public function getFacilityRows($data){
        $data['tableName'] = $this->emp_facility;
        $data['select'] = "emp_facility.*,employee_master.emp_name,employee_master.emp_code,facility_master.ficility_type,facility_master.is_returnable";
        $data['leftJoin']['employee_master'] = "emp_facility.emp_id = employee_master.id";
        $data['leftJoin']['facility_master'] = "emp_facility.facility_id = facility_master.id";

        $data['order_by']['emp_facility.id']='DESC';

        $data['searchCol'][] = "";
        $data['searchCol'][] = "";
        $data['searchCol'][] = "emp_facility.issue_date";
        $data['searchCol'][] = "employee_master.emp_name";
        $data['searchCol'][] = "facility_master.ficility_type";
        $data['searchCol'][] = "emp_facility.amount";
        $data['searchCol'][] = "emp_facility.remark";

        $columns =array('','','emp_facility.issue_date','employee_master.emp_name','facility_master.ficility_type','emp_facility.amount','emp_facility.remark');		    
		if(isset($data['order'])){$data['order_by'][$columns[$data['order'][0]['column']]] = $data['order'][0]['dir'];}
        $result = $this->pagingRows($data);
        return $result;
    }

    public function getFacilityData($id){
        $data['tableName'] = $this->emp_facility;        
        $data['select'] = "emp_facility.*,";
        $data['where']['emp_facility.id'] = $id;
        return $this->row($data);
    }

    public function deleteFacility($id){
        return $this->trash($this->emp_facility,['id'=>$id],'Facility');
   }

   public function returnFacility($data){ 
        $this->store($this->emp_facility, ['id' => $data['id'], 'is_return' => $data['val']]);
        return ['status' => 1, 'message' => 'Facility ' . $data['msg'] . ' successfully.'];
    }
}
?>