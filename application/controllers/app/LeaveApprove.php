<?php
class LeaveApprove extends MY_Controller
{
	private $indexPage = "app/leave_approve";
	private $leave_form = "app/leave_approve_form";

	public function __construct()
	{
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "Leave Approve";
		$this->data['headData']->controller = "app/leaveApprove";
		$this->data['headData']->pageUrl = "leaveApprove";
	}

	public function index($status =0)
	{
        $this->data['status'] = $status;
		$this->data['bottomMenuName'] ='leaveApprove';
		$this->data['login_emp_id'] = $this->session->userdata('loginId');
        $this->data['leaveAppData'] = $this->leaveApprove->getLeaveApproveForApp(['status'=>$status,'login_emp_id'=> $this->session->userdata('loginId')]);

		$this->load->view($this->indexPage, $this->data);
	}

    public function addLeaveApprove($id){
        $this->data['dataRow'] = $this->leaveApprove->getLeave($id);
       
        $this->load->view($this->leave_form,$this->data);
    }

    public function saveLeaveApprove(){
        $data = $this->input->post();  
        $errorMessage = array();
        if(empty($data['id']))
            $errorMessage['generalError'] = "Leave is not defined.";
		if(empty($data['approve_status']))
            $errorMessage['approve_status'] = "Status is required.";
			
		if(!empty($errorMessage)):
				$this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
			$data['login_id'] = $this->session->userdata('loginId');
			$this->printJson($this->leaveApprove->save($data));
		endif;
	}
    
}
?>