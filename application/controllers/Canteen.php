<?php
class Canteen extends MY_Controller{

	public function __construct()	{
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "Canteen";
		$this->data['headData']->controller = "canteen";
	}
	
	public function index(){
	    
		$this->data['todayCount'] = $this->canteen->getMealCount(['from_date'=>date("Y-m-d"),'to_date'=>date("Y-m-d")]);
		$this->data['currentMnthCount'] = $this->canteen->getMealCount(['from_date'=>date("Y-m-1"),'to_date'=>date("Y-m-t")]); 
		$this->data['chartData'] = $this->canteen->getMealCountMonthly();
		$this->data['empList'] = $this->employee->getEmpList();
		$this->data['canteenData'] = $this->appointmentHtml();
        $this->load->view('canteen',$this->data);
    }


	public function saveCanteenAppointment(){
		$data = $this->input->post();
		$errorMessage = array();
		if(empty($data['trans_date'])){
			$errorMessage['trans_date'] = "Date is required.";
		}
		if(empty($data['emp_id'])){
			$errorMessage['emp_id'] = "Employee is required.";
		}
		if(empty($data['trans_type'])){
			$errorMessage['trans_type'] = "Meal Type is required.";
		}
		if(empty($data['no_person'])){
			$errorMessage['no_person'] = "No Of Guest is required.";
		}

		if(empty($errorMessage)){
			$appointmentData = $this->employee->getGuestAppointmentData(['trans_type'=>$data['trans_type'],'emp_id'=>$data['emp_id'],'trans_date'=>$data['trans_date']]);
			if(!empty($appointmentData)){
				$this->printJson(['status'=>2,'message'=>'Sorry...You can not get appointment']);
			}
		}

		if(!empty($errorMessage)):
			$this->printJson(['status'=>0,'message'=>$errorMessage]);
		else:
			$data['id'] = "";
			$result = $this->employee->saveCanteenAppointment($data);
			$result['canteenData'] = $this->appointmentHtml();
            $this->printJson($result);
		endif;
	}

	public function appointmentHtml(){
		$canteenData =  $this->employee->getGuestAppointmentData(['trans_date'=>date("Y-m-d")]);
		$html='';
		if(!empty($canteenData)){
			$i=1; 
			foreach($canteenData as $row){
				$deleteBtn="";
				if(empty($row->canteen_status)):
                	$deleteBtn ='<a class="btn btn-outline-danger btn-delete btn-sm permission-remove" href="javascript:void(0)" datatip="Cancel" flow="down" onclick="trashAppointment('.$row->id.');"><i class="ti-trash" ></i></a>';
				endif;
				$html.='<tr class="text-center">
							<td style="padding:5px">'.$i++.'</td>
							<td class="text-left">'.$row->emp_name.'</td>
							<td >'.$row->no_person.'</td>
							<td >'.(($row->trans_type == 1)?'<span class="label label-info">Lunch</span>':'<span class="label label-purple">Dinner</span>').'</td>
							<td >'.(!empty($row->canteen_status)?'<span class="label label-success">Meal Over</span>':'<span class="label label-danger">Pending</span>').'</td>
							<td class="text-center">'.$deleteBtn.'</td>
						</tr>';
			}
		}
		return $html;
	}

	public function deleteAppointment(){
        $data=$this->input->post();
        if(empty($data['id'])):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:
            $this->employee->deleteAppointment($data['id']);
			$result['canteenData'] = $this->appointmentHtml();
			$this->printJson($result);
        endif;
    }
	
}
?>