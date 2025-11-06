<?php
class Notification extends MY_Controller{   

    public function __construct(){
        parent::__construct();
        $this->data['headData']->controller = "notification";
    }

    public function index(){
        $this->load->view('notification',$this->data);
    }

    public function send(){
        $data = $this->input->post();

        $data['notificationMsg'] = (!empty($data['notificationMsg']))?$data['notificationMsg']:"Notification test successfull.";
        $data['notificationTitle'] = (!empty($data['notificationTitle']))?$data['notificationTitle']:"Test Notification";
        $data['payload'] = [];
        $data['controller'] = ["notification"];
        $data['action'] = "W";
        $data['callBack'] = base_url('notification');

        $result = $this->masterModel->notify($data);
        $this->printJson($result);
    }
}
?>