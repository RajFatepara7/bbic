<?php
class LeaveAuthority extends MY_Controller
{
    private $indexPage = "hr/leave/leave_authority";
    private $copy_authority = "hr/leave/copy_authority";

	public function __construct(){
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "Leave Authority";
		$this->data['headData']->controller = "hr/leaveAuthority";
	}
	
	public function index(){
		$this->data['deptRows'] = $this->department->getDepartmentList();
        $this->load->view($this->indexPage,$this->data);
    }

	public function getLeaveAuthority(){
        $data = $this->input->post();
        $result = $this->leaveAuthorityModel->getLeaveAuthority($data); 
		$tbody=''; $i = 1;
		$empOpt = '';
		if(!empty($result))
		{
			foreach($result as $row)
			{
				$authParam = "'".$row->id."','".$row->fla_id."','".$row->emp_name."'";
				$primaryParam = "'".$row->id."','".$row->pla_id."','".$row->emp_name."'";
				$tbody.='<tr>
				
					<td>'.$i++.'</td>
					<td class="text-left">'.$row->emp_name.'</td>
					<td class="text-left">'.str_replace(',','/',$row->plaList).'</td>
					<td class="text-left">'.str_replace(',',' / ',$row->flaList).'<span class="fla_id'.$row->id.' error"></span></td>
					<td>
						<div class="btn-group" role="group" aria-label="Basic example">
							<button type="button" class="btn btn-sm waves-effect waves-light btn-twitter" onclick="openPrimaryLeaveAuthModal('.$primaryParam.');">Primary Authority</button>
							<button type="button" class="btn btn-sm waves-effect waves-light btn-info" onclick="openLeaveAuthModal('.$authParam.');">Final Authority</button>
						</div>
					</td>					
				</tr>';
			}
		}
        $this->printJson(['status'=>1,"tbodyData"=>$tbody]);
    }
	
	public function getEmpLeaveAuthDetail(){
        $postData = $this->input->post();
        $empData = $this->employee->getEmpList();
		$plaOptions=''; $flaOptions = '';
		
		if(!empty($empData))
		{
			foreach($empData as $row)
			{
				if($postData['emp_id'] != $row->id):
					$selected1 = (!empty($postData['pla']) AND in_array($row->id, explode(",", $postData['pla']))) ? 'selected' : '';
					$plaOptions.= '<option value="'.$row->id.'" '.$selected1.'>'.$row->emp_name.'</option>';
				
					$selected2 = (!empty($postData['fla']) AND in_array($row->id, explode(",", $postData['fla']))) ? 'selected' : '';
					$flaOptions.= '<option value="'.$row->id.'" '.$selected2.'>'.$row->emp_name.'</option>';
				endif;
			}
		}
        $this->printJson(['status'=>1,"plaOptions"=>$plaOptions,"flaOptions"=>$flaOptions]);
    }

    public function saveAuthority(){
        $data = $this->input->post();
        $errorMessage = array();
        if(empty($data['fla_id']))
            $errorMessage['fla_id'] = "Atleast 1 Authoriser required.";
			
		if(!empty($errorMessage)):
				$this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
			$data['updated_by'] = $this->session->userdata('loginId');
        	$data['updated_at'] = date("Y-m-d H:i:s");
        	$result = $this->leaveAuthorityModel->saveAuthority($data);
        	$this->printJson($result);
        endif;
    }
    
	public function savePrimaryAuthority(){
		$data = $this->input->post();
		$data['updated_by'] = $this->session->userdata('loginId');
		$data['updated_at'] = date("Y-m-d H:i:s");
		$result = $this->leaveAuthorityModel->savePrimaryAuthority($data);
		$this->printJson($result);
	 }
	 
    public function copyAuthority(){
        $this->data['fromList'] = $this->employee->getEmpList();
        $this->data['deptRows'] = $this->department->getDepartmentList();
        $this->load->view($this->copy_authority,$this->data);
    }

    public function getDeptWiseEmpList(){
        $dept_id = $this->input->post('emp_dept_id');
        $empList = $this->employee->getEmpListByDept(['dept_id'=>$dept_id]);
        $options = '';
        foreach($empList as $row):
            $options .=  '<option  value="'.$row->id.'" >'.$row->emp_name.'</option>';
        endforeach;
        $this->printJson(['status'=>1,'options'=>$options]);
    }

    public function saveCopyAuthority(){ 
        $data = $this->input->post(); 
        $errorMessage = array();
        if(empty($data['from_id']))
            $errorMessage['from_id'] = "From User is required.";
        if(empty($data['emp_to_id']))
            $errorMessage['emp_to_id'] = "To User is required.";
        
        if(!empty($errorMessage)):
			$this->printJson(['status'=>0,'message'=>$errorMessage]);
		else:
            $this->printJson($this->leaveAuthorityModel->saveCopyAuthority($data));
        endif;
    }
}
?>