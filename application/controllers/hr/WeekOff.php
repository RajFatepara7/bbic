<?php
class WeekOff extends MY_Controller
{
    private $indexPage = "hr/week_off/index";
    private $form = "hr/week_off/form";
    
	public function __construct(){
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "Week Off Adjusment";
		$this->data['headData']->controller = "hr/weekOff";
		$this->data['headData']->pageUrl = "hr/weekOff";
	}
	
	public function index(){
        $this->data['tableHeader'] = getHrDtHeader('weekOff');
        $this->load->view($this->indexPage,$this->data);
    }
	
    public function getDTRows(){
        $result = $this->weekOffModel->getDTRows($this->input->post());
        $sendData = array();$i=1;$count=0;
        foreach($result['data'] as $row):          
            $row->sr_no = $i++;         
            $sendData[] = getWeekOffData($row);
        endforeach;
        $result['data'] = $sendData;
        $this->printJson($result);
    }

    public function addWeekOff(){
        $this->load->view($this->form, $this->data);
    }

    public function save(){
        $data = $this->input->post();
		$errorMessage = array();
        if(empty($data['wo_date'])):
			$errorMessage['wo_date'] = "Week Off is required.";
		else:
			if(date('l', strtotime($data['wo_date'])) !== 'Wednesday')
				$errorMessage['wo_date'] = "Invalid Date.";
		endif;
        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $data['created_by'] = $this->session->userdata('loginId');
            $this->printJson($this->weekOffModel->save($data));
        endif;
    }

    public function edit(){
        $id = $this->input->post('id');
        $this->data['dataRow'] = $this->weekOffModel->getWeekOff(['id'=>$id]);
        $this->load->view($this->form, $this->data);
    }

    public function delete(){
        $id = $this->input->post('id');
        if(empty($id)):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:
            $this->printJson($this->weekOffModel->delete($id));
        endif;
    }
}
?>