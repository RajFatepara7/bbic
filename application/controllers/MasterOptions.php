<?php
class MasterOptions extends MY_Controller{
    private $indexPage = "master_options";
	public function __construct(){
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "Master Options";
		$this->data['headData']->controller = "masterOptions";
        $this->data['headData']->pageUrl = "masterOptions";
	}
	
	public function index(){
        $this->data['dataRow'] = $this->masterOption->getMasterOptions();
        $this->load->view($this->indexPage,$this->data);
    }

    public function save(){
        $data = $this->input->post();
        $errorMessage = array();
        
        if(empty($data['type']))
        {
            if(empty($data['color_code']))
                $errorMessage['color_code'] = "Color Code is required.";
            if(empty($data['thread_types']))
                $errorMessage['thread_types'] = "Thread Types is required.";
            if(empty($data['machine_idle_reason']))
                $errorMessage['machine_idle_reason'] = "Machine Idle Reason is required.";
            if(empty($data['ppap_level']))
                $errorMessage['ppap_level'] = "PPAP Level is required.";
        }
        
        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $data['created_by'] = $this->session->userdata('loginId');
            unset($data['type']);
            $this->printJson($this->masterOption->save($data));
        endif;
    }
	
	public function nightAllowance(){
        $this->data['dataRow'] = $this->masterOption->getMasterOptions();
        $this->load->view('night_allowance',$this->data);
    }
}
?>