<?php
class ManualAttendance extends MY_Controller
{
    private $indexPage = "hr/manual_attendance/index";
    private $manualForm = "hr/manual_attendance/form";
    private $punchTypeArr = ['0'=>'','1'=>'Device Punch','2'=>'Manual Punch','3'=>'Extra Hours'];

	public function __construct(){
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "Manual Attendance";
		$this->data['headData']->controller = "hr/manualAttendance";
	}
	
	public function index(){
        $this->data['tableHeader'] = getHrDtHeader("manualAttendance");
        $this->load->view($this->indexPage,$this->data);
    }
	
    public function getDTRows(){
        $result = $this->manualAttendance->getDTRows($this->input->post());
        $sendData = array();$i=1;
        foreach($result['data'] as $row):          
            $row->sr_no = $i++;         
            $sendData[] = getManualAttendanceData($row);
        endforeach;
        $result['data'] = $sendData;
        $this->printJson($result);
    }

    public function addManualAttendance(){
        $postData = $this->input->post();
        $this->data['empData'] = $this->employee->getEmp($this->session->userdata('loginId'));
        $this->data['empList'] = $this->employee->getEmpListV1($postData);
        $this->data['loginID'] = $this->session->userdata('loginId');
        $this->data['attendance_date'] = $postData['attendance_date'];
        if(isset($postData['status']) && !empty($postData['status'])) {$this->data['status'] = $postData['status'];}
        $this->load->view($this->manualForm,$this->data);
    }

    public function save(){
        $data = $this->input->post(); 
		$errorMessage = array();		
        if(empty($data['emp_id']))
			$errorMessage['emp_id'] = "Employee is required.";
        if(empty($data['punch_date']))
			$errorMessage['punch_date'] = "Attendance Date Time is required.";
        if(empty($data['punch_in']))
			$errorMessage['punch_in'] = "Punch Time is required.";
        if(empty($data['remark']))
			$errorMessage['remark'] = "Reason is required.";
		
        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $data['punch_date'] = (!empty($data['punch_in'])) ? date('Y-m-d H:i:s', strtotime($data['punch_date'].' '.$data['punch_in'])) : ""; unset($data['punch_in']);
            $data['attendance_date'] = date('Y-m-d', strtotime($data['punch_date']));
            $data['created_by'] = $this->session->userdata('loginId');
            $empData = $this->employee->getEmp($data['emp_id']);
            $data['emp_code'] = $empData->emp_code;
            
            $this->manualAttendance->save($data);

            $result = $this->getEmpPunchData($data['emp_id'], date('Y-m-d', strtotime($data['punch_date'])));
            
            $this->printJson($result);
        endif;
    }
    
    // Created By JP@19.03.2024
    public function setAutoShiftPunch(){
        $postData = $this->input->post(); 
		$errorMessage = array();		
        if(empty($postData['emp_id']))
			$errorMessage['sasp'] = "Employee is required.";
        if(empty($postData['attendance_date']))
			$errorMessage['sasp'] = "Attendance Date Time is required.";
        if(empty($postData['shift_start']))
			$errorMessage['sasp'] = "Undefined Shift Time.";
		
        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $shift_start = date('Y-m-d H:i:s', strtotime($postData['attendance_date'].' '.$postData['shift_start']));
            $result = [];
            if(!empty($shift_start))
            {
                $postData['id'] = "";unset($postData['shift_start']);
                // Shift End Punch
                $postData['punch_date'] = date('Y-m-d H:i:s', strtotime($shift_start." +84599 SECOND"));
                $postData['attendance_date'] = date('Y-m-d', strtotime($postData['attendance_date']));
                $postData['created_by'] = $this->session->userdata('loginId');
                $postData['remark'] = "AUTO SHIFT END PUNCH";
                $postData['punch_type'] = 2;
                //print_r($postData);exit;
                $result = $this->manualAttendance->save($postData);
                
                // Shift Start Punch of Next Day
                $postData['punch_date'] = date('Y-m-d H:i:s', strtotime(" +84601 seconds". $shift_start));
                $postData['attendance_date'] = date('Y-m-d', strtotime($postData['attendance_date']."+1 day"));
                $postData['remark'] = "AUTO SHIFT START PUNCH";
                //print_r($postData);exit;
                $result = $this->manualAttendance->save($postData);
            }
            $this->printJson($result);
        endif;
    }

    public function edit(){     
        $id = $this->input->post('id');
        $this->data['empData'] = $this->leave->getEmpData($this->session->userdata('loginId'));
        $this->data['empList'] = $this->employee->getEmployeeList();
        $this->data['dataRow'] = $dataRow = $this->manualAttendance->getManualAttendance($id);
        $this->data['loginID'] = $this->session->userdata('loginId');
        $this->data['punchData'] = $this->getEmpPunchData($dataRow->emp_id, $dataRow->punch_date);
        $this->load->view($this->manualForm,$this->data);
    }

    public function delete(){
        $id = $this->input->post('id');
        $attendance_date = $this->input->post('attendance_date');
        
        if(empty($id)):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:
            $loginID = $this->session->userdata('loginId');
            $this->printJson($this->manualAttendance->delete($id,$attendance_date),$loginID);
        endif;
    }

    public function deletePunch(){
        $data = $this->input->post();
        if(empty($data['id'])):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:
            $result = $this->manualAttendance->delete($data['id'],$data['attendance_date']);
            if($result['status']==1):
                $result = $this->getEmpPunchData($data['emp_id'], date('Y-m-d', strtotime($data['punch_date'])));
            endif;
            $this->printJson($result);
        endif;
    }

    public function getEmpPunchData($emp_id="", $atte_date=""){
        $rflag=0;
        if(empty($emp_id) && empty($atte_date)):
            $data = $this->input->post(); 
            $emp_id = $data['emp_id'];
            $atte_date = $data['punch_date'];
            $rflag=1;
        endif;
        $html = '';$i=1;$pnData="";$pnHtml="";
        if(!empty($emp_id) && !empty($atte_date)):
            
			$alogData = $this->biometric->getAttendanceLogsV2(['emp_id'=>$emp_id, 'attendance_date'=>date('Y-m-d',strtotime($atte_date))]);
            
            $empPunches = Array();
            if(!empty($alogData))
            {
                $empPunches = $this->biometric->getAlogByPunchDate(["emp_id"=>$alogData->emp_id,"punch_date"=>'"'.str_replace(',','","',$alogData->punch_date).'"']); // Get Data from attendnace_log Table
            }
            if(!empty($empPunches)):
                foreach($empPunches as $row):
                    $remark = (!empty($row->remark)) ? " (".$row->remark.")" : "";
                    $html .= '<tr>
                        <td>'.$i++.'</td>
                        <td>'.formatDate($row->punch_date, 'd-m-Y H:i:s').'</td>
                        <td>'.$this->punchTypeArr[$row->punch_type].$remark.'</td>
                        <td>
                            <a class="btn btn-outline-danger btn-sm btn-delete" href="javascript:void(0)" onclick="trashPunch('.$row->id.');" datatip="Remove" flow="left"><i class="ti-trash"></i></a>
                        </td>
                    </tr>';
                endforeach;
            else:
                $html .= "<tr><td class='text-center' colspan='4'>No Data Found</td></tr>";
            endif;
            
            $previusDate = date('Y-m-d', strtotime('-1 day', strtotime($atte_date)));
            $previusPunches = $this->biometric->getAttendanceLogs(['emp_id'=>$emp_id, 'from_date'=>date('Y-m-d',strtotime($previusDate)),'to_date'=>date('Y-m-d',strtotime($previusDate))]);
            $i=1;
            if(!empty($previusPunches[0])):
                foreach($previusPunches as $row):
                    $pnHtml .= '<tr>
                        <td>'.$i++.'</td>
                        <td>'.formatDate($row->punch_date, 'd-m-Y H:i:s').'</td>
                        <td>'.$this->punchTypeArr[$row->punch_type].'</td>
                    </tr>';
                endforeach;
            endif;
            
            $nextDate = date('Y-m-d', strtotime('+1 day', strtotime($atte_date)));
            $nextPunches = $this->biometric->getAttendanceLogs(['emp_id'=>$emp_id, 'from_date'=>date('Y-m-d',strtotime($nextDate)),'to_date'=>date('Y-m-d',strtotime($nextDate))]);
            
            if(!empty($nextPunches[0])):
                foreach($nextPunches as $row):
                    $pnHtml .= '<tr>
                        <td>'.$i++.'</td>
                        <td>'.formatDate($row->punch_date, 'd-m-Y H:i:s').'</td>
                        <td>'.$this->punchTypeArr[$row->punch_type].'</td>
                    </tr>';
                endforeach;
            endif;
            
            if(!empty($pnHtml)):
                $pnData = '<table class="table table-bordered align-items-center">
                    <thead class="thead-info">
                        <tr>
                            <th style="width:5%;">#</th>
                            <th>Punch Date & Time</th>
                            <th>Punch Type</th>
                        </tr>
                    </thead>
                    <tbody>'.$pnHtml.'</tbody>
                </table>';
            endif;
        else:
            $html .= "<tr><td class='text-center' colspan='4'>No Data Found</td></tr>";
        endif;

        if(empty($rflag)):
            return ['status'=>1,'tbody'=>$html,'pnData'=>$pnData];
        else:
            $this->printJson(['status'=>1,'tbody'=>$html,'pnData'=>$pnData]);
        endif;
    }
}
?>