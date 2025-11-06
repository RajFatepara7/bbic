<?php
class PayrollModel extends MasterModel{
    private $payrollTrans = "payroll_transaction";
    private $empMaster = "employee_master";
    private $empSalary = "emp_salary_detail";
    private $salaryStructure = "salary_structure";
    private $advanceSal = "advance_salary";
    private $empLoan = "emp_loan";
    private $salaryHeads = "salary_heads";
    private $ctcFormat = "ctc_format";
    
	public function getDTRows($data){
		$data['tableName'] = $this->payrollTrans;
        $data['select'] = "payroll_transaction.payroll_no,DATE_FORMAT(payroll_transaction.entry_date,'%d-%m-%Y %h:%i:%s %p') as entry_date,count(payroll_transaction.id) as total_emp,payroll_transaction.month,SUM(payroll_transaction.actual_sal) as salary_sum, GROUP_CONCAT(DISTINCT(department_master.name) SEPARATOR '<hr>') as dept_name";

        $data['leftJoin']['employee_master'] = "employee_master.id = payroll_transaction.emp_id";
        $data['leftJoin']['department_master'] = "employee_master.emp_dept_id = department_master.id";

        $data['where']["DATE_FORMAT(payroll_transaction.month,'%Y-%m-%d') >="] = $this->startYearDate;
        $data['where']["DATE_FORMAT(payroll_transaction.month,'%Y-%m-%d') <="] = $this->endYearDate;
        
        $data['group_by'][] = "payroll_transaction.payroll_no";

        $data['searchCol'][] = "";
        $data['searchCol'][] = "";
        $data['searchCol'][] = "DATE_FORMAT(payroll_transaction.entry_date,'%d-%m-%Y %h:%i:%s %p')";
        $data['searchCol'][] = "payroll_transaction.month";
        $data['searchCol'][] = "department_master.name";
        $data['searchCol'][] = "count(payroll_transaction.id)";
        $data['searchCol'][] = "SUM(payroll_transaction.actual_sal)";

        $data['order_by']['payroll_transaction.month'] = "DESC";
        
		$columns =array('','','payroll_transaction.entry_date','payroll_transaction.month','','');
		if(isset($data['order'])){$data['order_by'][$columns[$data['order'][0]['column']]] = $data['order'][0]['dir'];}
        
		return $this->pagingRows($data);
    }
    
    public function getEmpSalary(){
        $data['select'] = "emp_salary_detail.*,employee_master.emp_name,employee_master.emp_code,employee_master.emp_designation,emp_designation.title";
		$data['join']['employee_master'] = "employee_master.id = emp_salary_detail.emp_id";
		$data['join']['emp_designation'] = "emp_designation.id = employee_master.emp_designation";
		$data['tableName'] = $this->empSalary;
        return $this->rows($data);
    }

	public function getPayrollData($payroll_no,$emp_id=''){
		$data['select'] = "payroll_transaction.*,employee_master.emp_name,employee_master.emp_code,employee_master.pf_no,employee_master.uan_no, employee_master.sal_pay_mode, employee_master.bank_name, employee_master.account_no, employee_master.ifsc_code, employee_master.on_role_date, employee_master.emp_joining_date, department_master.name as dept_name, emp_designation.title as emp_designation_name,emp_category.category as emp_category_name,salary_structure.gross_pay,salary_structure.org_gross_pay";

		$data['leftJoin']['employee_master'] = "employee_master.id = payroll_transaction.emp_id";
        $data['leftJoin']['department_master'] = "employee_master.emp_dept_id = department_master.id";
        $data['leftJoin']['emp_designation'] = "employee_master.emp_designation = emp_designation.id";
        $data['leftJoin']['emp_category'] = "emp_category.id = employee_master.emp_category";
        $data['leftJoin']['salary_structure'] = "salary_structure.id = payroll_transaction.structure_id";
        
        $data['where']['payroll_transaction.payroll_no'] = $payroll_no;
        if (!empty($emp_id)) { $data['where']['payroll_transaction.emp_id'] = $emp_id; }
        $data['tableName'] = $this->payrollTrans;
		return $this->rows($data);
    }

    public function getPayrollTransactionByMonth($month){
        $data['select'] = "payroll_transaction.*,employee_master.emp_name,employee_master.emp_code,emp_category.category as emp_category_name";

		$data['leftJoin']['employee_master'] = "employee_master.id = payroll_transaction.emp_id";
        $data['leftJoin']['emp_category'] = "emp_category.id = employee_master.emp_category";
        
        $data['where']['payroll_transaction.month'] = $month;
        $data['tableName'] = $this->payrollTrans;
		return $this->rows($data);
    }

    public function getPayrollCollectionList($postData){
        $data['select'] = "payroll_transaction.actual_sal,payroll_transaction.net_salary,payroll_transaction.sal_diff,payroll_transaction.rounded_sal_diff,employee_master.emp_name,employee_master.emp_code";

		$data['leftJoin']['employee_master'] = "employee_master.id = payroll_transaction.emp_id";
        
        $data['where']['payroll_transaction.month'] = $postData['month'];
        $data['where']['payroll_transaction.emp_category'] = $postData['emp_category'];

        if(in_array($postData['report_type'],[1,4])):
            $data['where']['payroll_transaction.rounded_sal_diff < '] = 0;
        elseif($postData['report_type'] == 2):
            $data['where']['payroll_transaction.rounded_sal_diff > '] = 0;
        elseif($postData['report_type'] == 3):
            $data['where']['payroll_transaction.rounded_sal_diff <> '] = 0;
        endif;

        $data['tableName'] = $this->payrollTrans;
		return $this->rows($data);
    }

	public function getSalarySumByMonth($month){
		$data['select'] = "SUM(net_salary) as salary_sum";
        $data['where']['month']=$month;
        $data['tableName'] = $this->payrollTrans;
		return $this->row($data);
    }

    public function getCtcFromat($id){
        $queryData['tableName'] = $this->ctcFormat;
        $queryData['where']['id'] = $id;
        return $this->row($queryData);
    }

    public function getSalaryHeadList($data = array()){
        $queryData = array();
        $queryData['tableName'] = $this->salaryHeads;
        $queryData['select'] = "*";
        if(!empty($data['type'])):
            $queryData['where']['type'] = $data['type'];
        endif;
        if(isset($data['is_system'])):
            $queryData['where']['is_system'] = $data['is_system'];
        endif;
        if(!empty($data['ids'])):
            $queryData['where_in']['id'] = $data['ids'];
        endif;
        $queryData['order_by']['seq'] = "ASC";
        $result = $this->rows($queryData);
        return $result;
    }

    public function save($data){
        try {
            $this->db->trans_begin();
            
            if(!empty($data['payroll_no'])):
                $this->delete($data['payroll_no']);
            else:
                $data['entry_date'] = date("Y-m-d H:i:s");
                $data['payroll_no'] = strtotime($data['entry_date']);
            endif;
            
            $ctcFormat = $this->getCtcFromat($data['format_id']);
            $benefitHeads = $this->getSalaryHeadList(['type'=>2,'ids'=>$ctcFormat->bh_ids]);   
            
            $salaryData = $data['salary_data'];unset($data['salary_data']);
            $filterData = json_encode($data);     

		    $result = array(); 
            foreach($salaryData as $row):
                unset($row['emp_name']);
                $earningData = json_decode($row['earning_data']);
                $deductionData = json_decode($row['deduction_data']);
                $benefitData = json_decode($row['benefit_data']);
                $loanData = (!empty($row['loan_data']))?$row['loan_data']:array();
                $advanceData = (!empty($row['advance_data']))?$row['advance_data']:array();

                //$row['id'] = "";
                $row['payroll_no'] = $data['payroll_no'];
                $row['entry_date'] = $data['entry_date'];
                $row['ledger_id'] = $data['ledger_id'];
                $row['month'] = $data['month'];                
                $row['format_id'] = $data['format_id'];
                $row['payroll_type'] = $data['payroll_type'];
                $row['created_by'] = $data['created_by'];
                $row['filter_data'] = $filterData;
                $row['is_delete'] = 0;

                $row['loan_data'] = (!empty($row['loan_data']))?json_encode($row['loan_data']):NULL;
                $row['advance_data'] = (!empty($row['advance_data']))?json_encode($row['advance_data']):NULL;
                $row['wh_date_wise'] = (!empty($row['wh_date_wise']))?$row['wh_date_wise']:NULL;

                $orgBasicAmount = $basicAmount = 0; 
                foreach($earningData as $erow):
                    if(!empty($erow->system_code)):
                        $row[$erow->system_code] = $erow->amount;
                        if($erow->system_code == "basic"): 
                            $basicAmount = $erow->amount; $orgBasicAmount = $erow->org_amount; 
                        endif;
                    endif;
                endforeach;

                foreach($deductionData as $drow):
                    if(!empty($drow->system_code)):
                        $row[$drow->system_code] = $drow->amount;
                    endif;
                endforeach;

                foreach($benefitData as $brow):
                    if(!empty($brow->system_code)):
                        if(in_array($brow->system_code,['gratuity','cpf','bonus','la'])):
                            $row[$brow->system_code."_per"] = $brow->method_value;
                            $row[$brow->system_code."_amt"] = $brow->amount;
                            $row[$brow->system_code."_org_amt"] = $brow->org_amount;
                        endif;
                    endif;
                endforeach;                
                
                $result = $this->store($this->payrollTrans,$row,'Payroll');

                //Advance Salary Deduction Effect
                if(!empty($advanceData)):
                    foreach($advanceData as $adrow):
                        $deposit_amount = 0;
                        $deposit_amount += (!empty($adrow['amount']))?$adrow['amount']:0;
                        $deposit_amount += (!empty($adrow['org_amount']))?$adrow['org_amount']:0;

                        $setData = array();
                        $setData['tableName'] = $this->advanceSal;
                        $setData['where']['id'] = $adrow['id'];
                        $setData['set']['deposit_amount'] = 'deposit_amount, + '.($deposit_amount);
                        $this->setValue($setData);
                    endforeach;
                endif;

                //Loan EMI Deduction Effect
                if(!empty($loanData)):
                    foreach($loanData as $lrow):
                        $deposit_amount = 0;
                        $deposit_amount += (!empty($lrow['amount']))?$lrow['amount']:0;
                        $deposit_amount += (!empty($lrow['org_amount']))?$lrow['org_amount']:0;

                        $setData = array();
                        $setData['tableName'] = $this->empLoan;
                        $setData['where']['id'] = $lrow['id'];
                        $setData['set']['deposit_amount'] = 'deposit_amount, + '.($deposit_amount);
                        $this->setValue($setData);
                    endforeach;
                endif;

                if($row['adv_adj_amount'] <> 0):
                    $advAdjData = $this->advanceSalary->getAdvanceAdjustment(['payroll_no'=>$data['payroll_no'],'emp_id'=>$row['emp_id']]);

                    $advAdjArray = array();

                    $advAdjArray = [
                        'type' => 4,
                        'emp_id' => $row['emp_id'],
                        'emp_code' => $this->employee->getEmp($row['emp_id'])->emp_code,
                        'entry_date' => $data['entry_date'],
                        'facility_id' => $data['payroll_no'],
                        'payment_mode' => 'CS',
                        'amount' => $row['adv_adj_amount'],
                        'reason' => 'Advance Adjustment',
                        'approved_by' => $this->loginId,
                        'approved_at' => date("Y-m-d H:i:s"),
                        'sanctioned_by' => $this->loginId,
                        'sanctioned_at' => date("Y-m-d H:i:s"),
                        'sanctioned_amount' => $row['adv_adj_amount'],
                        'deposit_amount' => $row['adv_adj_amount'],
                        'status' => 3
                    ];

                    if(!empty($advAdjData)):
                        $advAdjArray['id'] = $advAdjData->id;
                    else:
                        $advAdjArray['id'] = "";
                        $advAdjArray['trans_no'] = $this->advanceSalary->getAdvanceAdjustmentNo();
                        $advAdjArray['trans_number'] = sprintf("AD%04d",$advAdjArray['trans_no']);
                    endif;

                    $this->store($this->advanceSal,$advAdjArray,'AdvanceSalary');
                else:
                    $this->trash($this->advanceSal,['facility_id'=>$data['payroll_no'],'emp_id'=>$row['emp_id']],'AdvanceSalary');
                endif;
            endforeach;
            
		    if ($this->db->trans_status() !== FALSE) : 
                $this->db->trans_commit();
                return $result;
            endif;
        } catch (\Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
        }
    }

    public function delete($payroll_no){
        try {
            $this->db->trans_begin();

            $payrollData = $this->getPayrollData($payroll_no);

            if(!empty($payrollData)):
                foreach($payrollData as $row):
                    $loanData = (!empty($row->loan_data))?json_decode($row->loan_data,false):array();
                    $advanceData = (!empty($row->advance_data))?json_decode($row->advance_data,false):array();

                    //Advance Salary Deduction reverse Effect
                    if(!empty($advanceData)):
                        foreach($advanceData as $adrow):
                            $deposit_amount = 0;
                            $deposit_amount += (!empty($adrow->amount))?$adrow->amount:0;
                            $deposit_amount += (!empty($adrow->org_amount))?$adrow->org_amount:0;

                            $setData = array();
                            $setData['tableName'] = $this->advanceSal;
                            $setData['where']['id'] = $adrow->id;
                            $setData['set']['deposit_amount'] = 'deposit_amount, - '.($deposit_amount);
                            $this->setValue($setData);
                        endforeach;
                    endif;

                    //Loan EMI Deduction reverse Effect
                    if(!empty($loanData)):
                        foreach($loanData as $lrow):
                            $deposit_amount = 0;
                            $deposit_amount += (!empty($lrow->amount))?$lrow->amount:0;
                            $deposit_amount += (!empty($lrow->org_amount))?$lrow->org_amount:0;

                            $setData = array();
                            $setData['tableName'] = $this->empLoan;
                            $setData['where']['id'] = $lrow->id;
                            $setData['set']['deposit_amount'] = 'deposit_amount, - '.($deposit_amount);
                            $this->setValue($setData);
                        endforeach;
                    endif;
                endforeach;
            endif;

            $result = $this->trash($this->payrollTrans,['payroll_no'=>$payroll_no],'Payroll');

            if ($this->db->trans_status() !== FALSE) : 
                $this->db->trans_commit();
                return $result;
            endif;
        } catch (\Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
        }
    }

    /* public function getEmployeeListForSalary($data){
        $queryData = array();
        $queryData['tableName'] = $this->empMaster;
        $queryData['where']['emp_dept_id'] = $data['dept_id'];
        $queryData['where']['emp_type'] = $data['emp_type'];
        return $this->rows($queryData);
    } */

    public function getEmployeeSalaryStructure($id){
        $queryData = array();
        $queryData['tableName'] = $this->salaryStructure;
        $queryData['select'] = "salary_structure.*,employee_master.emp_code,employee_master.emp_name,employee_master.traveling_charge,employee_master.pf_applicable, employee_master.gratuity_applicable, employee_master.bonus_applicable, employee_master.la_applicable,employee_master.on_role_date,employee_master.attendance_type,employee_master.salary_code,employee_master.emp_category,employee_master.emp_dept_id,employee_master.emp_type";
        $queryData['leftJoin']['employee_master'] = "employee_master.id = salary_structure.emp_id";
        $queryData['where']['salary_structure.id'] = $id;
        return $this->row($queryData);
    }

    public function getEmployeeListForCtcReport($data){
        $queryData['tableName'] = $this->salaryStructure;
        $queryData['select'] = "salary_structure.*,employee_master.emp_code,employee_master.emp_name,employee_master.traveling_charge,employee_master.pf_applicable, employee_master.gratuity_applicable, employee_master.bonus_applicable, employee_master.la_applicable,employee_master.on_role_date,employee_master.attendance_type,employee_master.salary_code,employee_master.emp_category,employee_master.emp_dept_id,employee_master.emp_type";

        $queryData['leftJoin']['employee_master'] = "employee_master.id = salary_structure.emp_id";

        if(!empty($data['dept_id'])):
            $queryData['where']['employee_master.emp_dept_id'] = $data['dept_id'];
        endif;

        if(!empty($data['emp_category'])):
            $queryData['where']['employee_master.emp_category'] = $data['emp_category'];
        endif;

        if(!empty($data['emp_type'])):
            $queryData['where']['employee_master.emp_type'] = $data['emp_type'];
        endif;

        if(!empty($data['pla_id'])):
            $queryData['customWhere'][] = ' FIND_IN_SET('.$data['pla_id'].',employee_master.pla_id) > 0';
        endif;

		if(!empty($data['fla_id'])):
            $queryData['customWhere'][] = ' FIND_IN_SET('.$data['fla_id'].',employee_master.fla_id) > 0';
        endif;

        if(!empty($data['on_role_type'])):
            if($data['on_role_type'] == 1):
				$queryData['customWhere'][] = 'employee_master.on_role_date IS NOT NULL';
			else:
				$queryData['customWhere'][] = 'employee_master.on_role_date IS NULL';
			endif;
        endif;

        $queryData['where']['salary_structure.format_id'] = $data['format_id'];
        $queryData['where']['salary_structure.is_active'] = 1;
        $queryData['where']['employee_master.approved_by >'] = 0;
        $queryData['where']['employee_master.relieve_type'] = 0;
        return $this->rows($queryData);
    }

    public function getEmployeeListForSalary($data){
		$m = date('m',strtotime($data['month']));
		$y = date('Y',strtotime($data['month']));
		
        $queryData = array();
        $queryData['tableName'] = $this->payrollTrans;
        $queryData['select'] = "GROUP_CONCAT(DISTINCT(emp_id) SEPARATOR ',') as emp_ids";
        $queryData['where']['month'] = $data['month'];
        $payroll = $this->row($queryData);

        $queryData = array();
        $queryData['tableName'] = $this->salaryStructure;
        $queryData['select'] = "salary_structure.*,employee_master.emp_code,employee_master.emp_name,employee_master.traveling_charge,employee_master.pf_applicable, employee_master.gratuity_applicable, employee_master.bonus_applicable, employee_master.la_applicable,employee_master.on_role_date,employee_master.attendance_type,employee_master.salary_code,employee_master.emp_category,employee_master.emp_dept_id,employee_master.emp_type";
        $queryData['leftJoin']['employee_master'] = "employee_master.id = salary_structure.emp_id";

		$queryData['where']['employee_master.emp_joining_date <= '] = $data['month'];
		//$queryData['customWhere'][] = 'MONTH(employee_master.emp_joining_date) <= '.$m.' AND YEAR(employee_master.emp_joining_date) <= '.$y;
		$queryData['customWhere'][] = '((employee_master.emp_relieve_date IS NULL) OR (employee_master.emp_relieve_date = "0000-00-00") OR (MONTH(employee_master.emp_relieve_date) >= '.$m.' AND YEAR(employee_master.emp_relieve_date) >= '.$y.'))';

        if(!empty($payroll->emp_ids)):
            $queryData['customWhere'][] = "salary_structure.emp_id NOT IN (".$payroll->emp_ids.")";
        endif;

        if(!empty($data['dept_id'])):
            $queryData['where']['employee_master.emp_dept_id'] = $data['dept_id'];
        endif;

        if(!empty($data['emp_category'])):
            $queryData['where']['employee_master.emp_category'] = $data['emp_category'];
        endif;

        if(!empty($data['emp_type'])):
            $queryData['where']['employee_master.emp_type'] = $data['emp_type'];
        endif;

        if(!empty($data['pla_id'])):
            $queryData['customWhere'][] = ' FIND_IN_SET('.$data['pla_id'].',employee_master.pla_id) > 0';
        endif;

		if(!empty($data['fla_id'])):
            $queryData['customWhere'][] = ' FIND_IN_SET('.$data['fla_id'].',employee_master.fla_id) > 0';
        endif;

        if(!empty($data['on_role_type'])):
            if($data['on_role_type'] == 1):
				$queryData['customWhere'][] = 'employee_master.on_role_date IS NOT NULL';
			else:
				$queryData['customWhere'][] = 'employee_master.on_role_date IS NULL';
			endif;
        endif;

        $queryData['where']['salary_structure.format_id'] = $data['format_id'];
        $queryData['where']['salary_structure.is_active'] = 1;
        //$queryData['where']['employee_master.approved_by >'] = 0;
		$result = $this->rows($queryData); 
		//$this->printQuery();
        return $result; 
    }

    public function getEmployeeEarnLeave($data=array()){
        $queryData['tableName'] = "leave_master";
        $queryData['select'] = "((TIMESTAMPDIFF(MONTH, '".$data['elStartDate']."', DATE_SUB('".$data['start_date']."', INTERVAL -1 DAY) ) * 1.25) - ifnull(SUM((CASE WHEN DATE_FORMAT(start_date,'%Y-%m-%d') >= '".$data['elStartDate']."' AND DATE_FORMAT(end_date,'%Y-%m-%d') <= '".$data['start_date']."' THEN total_days ELSE 0 END)),0)) as opening_el,(1 * 1.25) as allotted_el, SUM(CASE WHEN DATE_FORMAT(start_date,'%Y-%m-%d') >= '".$data['start_date']."' AND DATE_FORMAT(end_date,'%Y-%m-%d') <= '".$data['end_date']."' THEN total_days ELSE 0 END) as used_el";
        $queryData['where']['approve_status'] = 2;
        $queryData['where']['emp_id'] = $data['emp_id'];
        $result = $this->row($queryData); //$this->printQuery();exit;
        return $result;
    }
    
	/*** Get Advance Salary By Month ***/
    public function getAdvanceSal($postData){
		$data['tableName'] = $this->advanceSal;
		$data['select'] = "SUM(advance_salary.sanctioned_amount - advance_salary.deposit_amount) as advanceSal";
        $data['where']['advance_salary.entry_date <= '] = date('Y-m-t',strtotime($postData['month']));
        $data['where']['advance_salary.emp_id'] = $postData['emp_id'];
        return $this->row($data);
    }
    
	/*** Get  By Month ***/
    public function getEmpLoanPending($postData){
		$data['tableName'] = $this->empLoan;
		$data['select'] = "emp_loan.emi_amount as loanEmi, SUM(emp_loan.sanctioned_amount - emp_loan.deposit_amount) as pendingLoan";
        $data['where']['emp_loan.entry_date <= '] = date('Y-m-t',strtotime($postData['month']));
        $data['where']['emp_loan.emp_id'] = $postData['emp_id'];
        $data['where']['emp_loan.sanctioned_by > '] = 0;
        return $this->row($data);
    }

    public function savePayrollApproval($data){
        try {
            $this->db->trans_begin();

            $approvalData = $this->getPayrollApproval($data);
            
            $empIds = $data['approved_emp_id'];
            $unapprovedEmpIds = (!empty($data['unapproved_emp_id']))?$data['unapproved_emp_id']:array();
            unset($data['unapproved_emp_id']);
            if(!empty($approvalData->approved_emp_id)):
                $data['id'] = $approvalData->id;
                $empIds = array_merge(explode(",",$approvalData->approved_emp_id),$empIds);
                $empIds = array_filter($empIds, function ($value) use ($unapprovedEmpIds) { return !in_array($value, $unapprovedEmpIds); });
                $data['updated_by'] = $this->loginId;
            else:
                $data['id'] = "";
                $data['created_by'] = $this->loginId;
            endif;

            $empIds = array_unique($empIds);
            $empIds = array_values($empIds);

            $data['approved_emp_id'] = implode(",",$empIds);

            $result = $this->store("payroll_approved",$data);
            $result['message'] = "Employee Payroll approved successfully.";

		    if ($this->db->trans_status() !== FALSE) : 
                $this->db->trans_commit();
                return $result;
            endif;
        } catch (\Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
        }
    }

    public function getPayrollApproval($data){
        $queryData = array();
        $queryData['tableName'] = "payroll_approved";
        $queryData['where']['month'] = $data['month'];
        $queryData['where']['format_id'] = $data['format_id'];
        return $this->row($queryData);
    }

    /* Manual Attendance For Attendance Type = NO */
    public function getEmpListForManualAttendance($data){
        $queryData['tableName'] = $this->empMaster;
        $queryData['select'] = "employee_master.id as emp_id,employee_master.emp_code,employee_master.emp_name,employee_master.attendance_type,ma.present_days,ma.id,department_master.name as department_name,emp_designation.title as designation_name";

        $queryData['leftJoin']['(SELECT id,emp_id,present_days FROM manual_attendance WHERE is_delete = 0 AND month = "'.$data['month'].'") as ma'] = "ma.emp_id = employee_master.id";

        $queryData['leftJoin']['department_master'] = "employee_master.emp_dept_id = department_master.id";
        $queryData['leftJoin']['emp_designation'] = "employee_master.emp_designation = emp_designation.id";

        $queryData['where']['employee_master.attendance_type'] = $data['attendance_type'];
        $queryData['where']['employee_master.approved_by >'] = 0;

        if(!empty($data['emp_id'])):
            $queryData['where']['employee_master.id'] = $data['emp_id'];
        endif;

        $result = $this->rows($queryData);
        return $result;
    }

    public function saveManualAttendance($data){
        try {
            $this->db->trans_begin();                     

		    $result = array(); 
            foreach($data['attendance'] as $row):
                $row['month'] = $data['month'];
                $result = $this->store("manual_attendance",$row,'Attendance');
            endforeach;
            
		    if ($this->db->trans_status() !== FALSE) : 
                $this->db->trans_commit();
                return $result;
            endif;
        } catch (\Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
        }
    }

    public function getSalaryPaymentSheetData($data){
        $queryData = [];
        $queryData['tableName'] = $this->payrollTrans;
        $queryData['select'] = "payroll_transaction.month,payroll_transaction.net_salary,payroll_transaction.actual_sal,employee_master.emp_code,employee_master.emp_name,employee_master.account_no,employee_master.ifsc_code,employee_master.emp_contact,employee_master.emp_email";

        $queryData['leftJoin']['employee_master'] = "payroll_transaction.emp_id = employee_master.id";

        $queryData['where']['payroll_transaction.month'] = $data['month'];
        $queryData['where']['payroll_transaction.actual_sal > '] = 0;
        $queryData['where_in']['employee_master.sal_pay_mode'] = $data['sal_pay_mode'];

        $result = $this->rows($queryData);
        return $result;
    }
}
?>