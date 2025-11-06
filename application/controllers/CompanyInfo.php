<?php
class CompanyInfo extends MY_Controller{
    private $indexPage = "company_info";
	public function __construct(){
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "Company Info";
		$this->data['headData']->controller = "companyInfo";
        $this->data['headData']->pageUrl = "companyInfo";
	}
	
	public function index(){
        $this->data['dataRow'] = $this->employee->getCompanyInfo();
        $this->load->view($this->indexPage,$this->data);
    }

    public function save(){
        $data = $this->input->post();
        $errorMessage = array();
    
        if(empty($data['company_email']))
            $errorMessage['company_email'] = "Company Email is required.";
        if(empty($data['company_slogan']))
            $errorMessage['company_slogan'] = "Company Slogan is required.";
       
        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $data['created_by'] = $this->session->userdata('loginId');
            $this->printJson($this->employee->saveCompanyInfo($data));
        endif;
    }
}
?>