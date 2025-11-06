<?php
class LeaveRequest extends MY_Controller
{
	private $indexPage = "app/leave_request";
	private $leave_form = "app/leave_request_form";

	public function __construct()
	{
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "Leave Request";
		$this->data['headData']->controller = "app/leaveRequest";
		$this->data['headData']->pageUrl = "leaveRequest";
	}

	public function index($status =0)
	{
        $this->data['status'] = $status;
		$this->data['bottomMenuName'] ='leaveRequest';
		$this->data['login_emp_id'] = $this->session->userdata('loginId');
        $this->data['leaveData'] = $this->leave->getLeaveRequestForApp(['status'=>$status,'login_emp_id'=> $this->session->userdata('loginId')]);
		$this->load->view($this->indexPage, $this->data);
	}
    

	public function addLeaveRequest(){
        $this->data['leaveType'] = $this->leave->getLeaveType();
        $this->data['empData'] = $this->employee->getEmp($this->session->userdata('loginId'));
        $this->data['empList'] = $empList = $this->employee->getEmployeeListByRole();       
        $this->data['relieverList'] = $this->employee->getEmpList();
        $this->load->view($this->leave_form,$this->data);
    }

	public function saveLeaveRequest(){
        $data = $this->input->post();
        $errorMessage = array();
		
		if(empty($data['emp_id']))
            $errorMessage['emp_id'] = "Employee is required.";
        if(empty($data['leave_type_id'])):
            $errorMessage['leave_type_id'] = "Leave Type is required.";
		endif;

		if(empty($data['start_date']))
            $errorMessage['start_date'] = "Start Date is required.";
            
        if(empty($data['type_leave'])){
            if(empty($data['start_section'])){
    			$errorMessage['start_section'] = "Start Section is required.";
            }
    		if($data['start_date'] != $data['end_date']){
        		if(empty($data['end_section'])){ $errorMessage['end_section'] = "End Section is required."; }
    		}
    		if(empty($data['end_date'])){ $errorMessage['end_date'] = "End Date is required."; }
    		$data['leave_type'] = $this->leaveSetting->getLeaveType($data['leave_type_id'])->leave_type;
    		
        }else{
            
            if(empty($data['end_time'])){ $errorMessage['end_time'] = "End Time is required."; }
    		else{ $data['end_date'] =  date('Y-m-d H:i:s', strtotime($data['start_date'].' '.$data['end_time'])); }
            
            if(empty($data['start_time'])){ $errorMessage['start_time'] = "Start Time is required."; }
            else{ $data['start_date'] = date('Y-m-d H:i:s', strtotime($data['start_date'].' '.$data['start_time'])); }
            
            if($data['total_days'] > 240)
                $errorMessage['total_days'] = "Invalid Total Mins.";
                
			$data['leave_type'] = "Short Leave";
        }   
        if(empty($data['leave_reason']))
            $errorMessage['leave_reason'] = "Reason is required.";    
		if(empty($data['total_days']))
            $errorMessage['generalError'] = "You have to apply atleast 1 Day Leave";
			
		if(!empty($errorMessage)):
				$this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            unset($data['start_time'],$data['end_time']);
			$data['created_at'] = date('Y-m-d H:i:s');
			$data['created_by'] = $this->session->userdata('loginId');
			 $empData = $this->employee->getEmp($data['emp_id']);
            if(empty($empData->pla_id)){
                $data['approve_status'] = 1;
            }
			$this->printJson($this->leave->save($data));
        endif;
    }

	public function editLeaveRequest($id){
        $this->data['leaveType'] = $this->leave->getLeaveType();
        $this->data['empList'] = $this->employee->getEmployeeList();
        $this->data['empData'] = $this->employee->getEmp($this->session->userdata('loginId'));
        $this->data['relieverList'] = $this->employee->getEmpList();
        $this->data['dataRow'] = $this->leave->getLeave($id);
        $this->load->view($this->leave_form,$this->data);
    }

    public function deleteLeaveRequest(){
        $id = $this->input->post('id');
        if(empty($id)):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:
            $this->printJson($this->leave->delete($id));
        endif;
    }
}
?>