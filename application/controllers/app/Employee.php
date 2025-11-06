<?php
class Employee extends MY_Controller
{
	private $indexPage = "app/emp_list";
	private $profilePage = "app/emp_detail";
	private $monthAttendSummary = "app/monthly_summary";

	public function __construct()
	{
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "Employee List";
		$this->data['headData']->controller = "app/employee";
	}

	public function index(){
		$this->data['bottomMenuName'] ='employee';
        $this->data['empData'] = $this->employee->getEmployeeForApp();;
		$this->load->view($this->indexPage, $this->data);
	}

	public function empProfile($emp_code){
	    $qrText = explode("~",$emp_code);
	    $emp_code = (!empty($qrText[0])) ? $qrText[0] : '';
		$this->data['bottomMenuName'] ='employee';
		$this->data['empData'] = $this->employee->getEmpByCode($emp_code);
		$this->data['transHtml'] = $this->getCanteenData($this->data['empData']->id);
		$masterData = $this->employee->getMasterOptions();
		$this->data['qrCode'] = $this->getQRCode($this->data['empData']->emp_code,'assets/uploads/emp_qr/',$this->data['empData']->id);
		$trans_type = 1;
        $lunch_time = explode("-",$masterData->lunch_time);
        $dinner_time = explode("-",$masterData->dinner_time);
        if(date("H:i") >= date("H:i",strtotime($lunch_time[0])) &&  date("H:i") <= date("H:i",strtotime($lunch_time[1])))
        {
            $trans_type = 1;
        }elseif(date("H:i") >= date("H:i",strtotime($dinner_time[0])) &&  date("H:i") <= date("H:i",strtotime($dinner_time[1]))){
            $trans_type = 2;
        }
		$this->data['trans_type'] = $trans_type;
		$this->data['guestData'] = $this->employee->getGuestAppointmentData(['emp_id'=>$this->data['empData']->id,'trans_date'=>date("Y-m-d"),'trans_type'=>$trans_type,'single_row'=>1]);
		$this->load->view($this->profilePage, $this->data);
	}
    
	public function saveCanteenDetail(){
		$data = $this->input->post();
		$data['id'] = "";
		$result = $this->employee->saveEmpCanteenDetail($data);
		$result['transHtml'] = $this->getCanteenData($data['emp_id']);
        $this->printJson($result);
	}

	public function getCanteenData($emp_id){
		$result = $this->employee->getEmpCanteenData(['emp_id'=>$emp_id,'from_date'=>date("Y-m-1"),'to_date'=>date("Y-m-t")]);
		$html="";
		if(!empty($result)){
			$i=1;
			foreach($result as $row){
				$deleteBtn = '<button type="button" class="btn btn-icon btn-outline-danger me-1 btn-sm" onclick="trashData('.$row->id.','.$row->emp_id.');">
								<ion-icon name="trash-outline" role="img" class="md hydrated" aria-label="share outline"></ion-icon>
							</button>';
				$html .= '<tr>
							<td>'.$i++.'</td>
							<td>'.date("d-m-Y H:i:s",strtotime($row->created_at)).'</td>
							<td>'.(($row->trans_type==1)?'Lunch':'Dinner').'</td>
							<td>'.$row->no_person.'</td>
						</tr>';
			}
		}else{
			$html .= '<tr> <td colspan="3" class="text-center">No Data Available</td> </tr>';
		}
		return $html;
	}

	public function deleteEmpCanteenData(){
		$data = $this->input->post();
		if(empty($data['id'])):
			$this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
		else:
			$result = $this->employee->deleteEmpCanteenData($data['id']);
			$result['transHtml'] = $this->getCanteenData($data['emp_id']);
			$this->printJson($result);
		endif;
	}

	public function monthlyAttendanceSummary($month = 1){
		$this->data['bottomMenuName'] ='monthlyAttendanceSummary';
		$this->data['month'] = $month;
		$empData = $this->employee->getEmployee($this->loginId);
		$duration = [];
		if($month == 1){
			$duration[0] =date("Y-m-1");
			$duration[1] =date("Y-m-t");
		}else{
			$duration[0] =date("Y-m-1",strtotime("-1 month"));
			$duration[1] =date("Y-m-t",strtotime("-1 month"));
		}
		set_time_limit(0);
		if(!empty($duration)){
			$biomatric_id = $empData->biomatric_id ;
			$empAttendanceLog = $this->biometric->getDateWiseSummaryV2(['from_date'=>$duration[0],'to_date'=>$duration[1],'emp_code'=>$biomatric_id]);
			$companyData = $this->attendance->getCompanyInfo();
			$current_month  = date("m");
			$FromDate = date("Y-m-d",strtotime($duration[0]));
			$ToDate  = date("Y-m-d",strtotime($duration[1]));			
			
			$begin = new DateTime($FromDate);
			$end = new DateTime($ToDate);
			$end = $end->modify( '+1 day' ); 
			
			$interval = new DateInterval('P1D');
			$dateRange = new DatePeriod($begin, $interval ,$end);

			$empTable='';$totalWH='';$aLogData=Array();$monthWorkHrs=0;$ltCount=0;$eoCount=0;$ltPenalty=0;$eoPenalty=0;$aLogData['wh'] = 0;$aLogData['lhrs'] = 0;$aLogData['xhrs'] = 0;$aLogData['ot'] = 0;$aLogData['aot'] = 0;$aLogData['twh'] = 0;
			foreach($empAttendanceLog as $row)
			{
				$shift_name = '';$allPunches = '';$allPunches1 = '';
				//if(!empty($row->emp_joining_date) AND (strtotime($row->emp_joining_date) <= strtotime($currentDate)))
				//{
					$empPunches = explode(',',$row->punch_date);
					$sortType = ($row->shift_type == 1) ? 'ASC' : 'ASC';
					$empPunches = sortDates($empPunches,$sortType);					
					
					$currentDay = date('D', strtotime($row->attendance_date));
					$xmins = $row->ex_mins;
					$startLunch = date('d-m-Y H:i:s', strtotime($row->attendance_date.' '.$row->lunch_start));
					$endLunch = date('d-m-Y H:i:s', strtotime($row->attendance_date.' '.$row->lunch_end));
					
					$shift_start = date('d-m-Y H:i:s', strtotime($row->attendance_date.' '.$row->shift_start));
					$nextDate = ($row->shift_type == 2) ? date('Y-m-d', strtotime($row->attendance_date . ' +1 day')) :$row->attendance_date;
					$shift_end = date('d-m-Y H:i:s', strtotime($nextDate.' '.$row->shift_end));
					$punch_in = date('d-m-Y H:i:s', strtotime(min($empPunches)));
					$punch_out = date('d-m-Y H:i:s', strtotime(max($empPunches)));					
					
					$ap = Array();
					foreach($empPunches as $p){$ap[] = date("H:i:s",strtotime($p));}
					$allPunches1 = implode(', ',$ap);
					
					$t=1;$wph = Array();$idx=0;$stay_time=0;$twh = 0;$wh=0;$ot=0;$xtime='';$status='';$ps='';
					$late_in_s = 0;$early_in_s = 0;$early_out_s = 0;$late_out_s = 0;$lastp_index = count($empPunches)-1;	
					
					// Count Early In, Late In, Early Out, Late Out Time in Seconds
					if(strtotime($punch_in) < strtotime($shift_start)){$early_in_s = strtotime($shift_start) - strtotime($punch_in);}
					if(strtotime($punch_in) > strtotime($shift_start)){$late_in_s = strtotime($punch_in) - strtotime($shift_start);}
					if(strtotime($punch_out) < strtotime($shift_end)){$early_out_s = strtotime($shift_end) - strtotime($punch_out);}
					if(strtotime($punch_out) > strtotime($shift_end)){$late_out_s = strtotime($punch_out) - strtotime($shift_end);}
					
					
					// Apply Attendace Policy
					{
						// Apply Late In Policy
						if($late_in_s > ($row->ltp_minute*60)){$ltCount++;}
						if($ltCount > $row->ltp_days){$twh -= ($row->ltp_phrs*3600);$ltPenalty += $row->ltp_phrs;$ltCount--;}
						
						// Apply Early Out Policy
						if($early_out_s > ($row->eop_minute*60)){$eoCount++;}
						if($eoCount > $row->eop_days){$twh -= ($row->eop_phrs*3600);$eoPenalty += $row->eop_phrs;$eoCount--;}
					}
					
					// Trim Early In Punch
					if($early_in_s <= ($row->ru_in_time*60)){$empPunches[0] = date('Y-m-d H:i:s', strtotime($empPunches[0]) + $early_in_s );}
					// Trim Late In Punch
					if($late_in_s <= ($row->rd_in_time*60)){$empPunches[0] = date('Y-m-d H:i:s', strtotime($empPunches[0]) - $late_in_s);}
					
					// Trim Early Out Punch
					if($early_out_s <= ($row->ru_out_time*60)){$empPunches[$lastp_index] = date('Y-m-d H:i:s', strtotime($empPunches[$lastp_index]) + $early_out_s);}
					// Trim Late Out Punch
					if($late_out_s <= ($row->rd_out_time*60)){$empPunches[$lastp_index] = date('Y-m-d H:i:s', strtotime($empPunches[$lastp_index]) - $late_out_s);}
					$punch_in = date('d-m-Y H:i:s', strtotime(min($empPunches)));
					$punch_out = date('d-m-Y H:i:s', strtotime(max($empPunches)));
					$punch_inH = intVal(date('H', strtotime($punch_in)));
					
					$ap = Array();
					foreach($empPunches as $p){$ap[] = date("H:i:s",strtotime($p));}
					$allPunches = implode(', ',$ap);
					
					// Count Overtime as per shift
					if(strtotime($punch_out) > strtotime($shift_end)){$ot = strtotime($punch_out) - strtotime($shift_end);}
					$row->ot_mins = (empty($row->adjust_to)) ? $row->ot_mins : 0;
					
					// Count Total Time [1-2,3-4,5-6.....]
					foreach($empPunches as $punch)
					{
						$wph[$idx][]=strtotime($punch);
						if($t%2 == 0){$stay_time += floatVal($wph[$idx][1]) - floatVal($wph[$idx][0]);$idx++;}
						$t++;
					}
					$twh = $stay_time;
					
					// Reduce Lunch Time
					$fixLunch = 3600; // 1 Hour
					$row->lunch_time = 0;
					//if($punch_inH < 16 AND (!in_array($row->emp_unit_id,[5])))
					if($punch_inH < 16)
					{
    					if((strtotime($punch_in) < strtotime($startLunch)) AND (strtotime($punch_out) > strtotime($endLunch)))
    					{
    						$countedLT = 0;$xlt = 0;
    						if(count($empPunches) > 2)
    						{
    							$countedLT = strtotime($empPunches[2]) - strtotime($empPunches[1]);
    							$twh += $countedLT;
    							if($countedLT > $fixLunch)
    							{
    								$fixLunch = $countedLT;
    							}
    						}
    						$row->lunch_time = $fixLunch;
    					}
					}
					//$row->lunch_time = $fixLunch;
					$twh -= $row->lunch_time;
					
					// Get Extra Hours
					$xtime = '<td style="text-align:center;font-size:12px;">--:--</td>';    							
					if(!empty($row->ex_mins))
					{
						$textStyle= ($row->ex_mins < 0) ? "color:#aa0000;font-weight:bold;" : "";
						$xtime = '<td style="text-align:center;font-size:12px;'.$textStyle.'">'.formatSeconds(abs($row->ex_mins),'H:i').'</td>';
						
					}
					$twh -= $ot;
					$wh = $twh;
					$twh += $row->ot_mins;
					$twh += $row->ex_mins;
					$twh += $row->adj_mins;
					$twh1 = $twh;
					
					/*$trimSeconds = 1800;$upperTrim = 1500;$lowerTrim = 300;// Round Punch By Seconds
					$trimDay = $twh % $trimSeconds;
					if($trimDay < $upperTrim){$twh -= $trimDay;}else{$twh += ($trimSeconds-$trimDay);}*/
					
					// Set Present/Absent/ Status					
					$ps='A';$status = '<td style="text-align:center;color:#aa0000;font-size:12px;">'.$ps.'</td>';
					if($currentDay == 'Wed'){$ps = 'WO';}
					if(count($empPunches) > 0)
					{
						if($twh > 0){$ps='P';}else{$ps='A';}
						if(count($empPunches) % 2 != 0){$ps='M';}
					}
					
					if($ps == 'M'){$status = '<a href="javascript:void(0)" class="btn btn-sm btn-primary fs-11 btn-block" style="padding:2px 4px;">'.$ps.'</a>';}
					if($ps == 'WO'){$status = '<a href="javascript:void(0)" class="btn btn-sm btn-dark fs-11  btn-block" style="padding:2px 4px;">'.$ps.'</a>';}
					if($ps == 'P'){$status = '<a href="javascript:void(0)" class="btn btn-sm btn-success fs-11  btn-block" style="padding:2px 4px;">'.$ps.'</a>';}
					
					
					$workHrs = '<div class="col">'.formatSeconds($wh,'H:i').'</div>';
					$ltTd = '<div class="col">'.formatSeconds($row->lunch_time,'H:i').'</div>';
					$exHrs = $xtime;
					$aotData = '<div class="col">'.formatSeconds($row->ot_mins,'H:i').'</div>';
					$totalWorkHrs = formatSeconds($twh,'H:i');
					$monthWorkHrs += $twh;
					
					if($ps == 'A')
					{
						$status = '<a href="javascript:void(0)" class="btn btn-sm btn-danger fs-11  btn-block" style="padding:2px 4px;">'.$ps.'</a>';
						$workHrs = '<td style="text-align:center;font-size:12px;">--:--</td>';
						$ltTd = '<td style="text-align:center;font-size:12px;">--:--</td>';
						$exHrs= '<div class="col"> --:--</div>';
						$aotData = '<div class="col"> --:--</div>';
						$totalWorkHrs = '--:--';//<td></td>';
					}
					
				
				
				$empTable .='<li>
					<div class="listItem item transition "  data-category="transition" style="display: block;">';
						$empTable .='<div class="in ">';
							$empTable .='<div>';
								$empTable .='<a href="#" class="text-bold-500 text-dark">'.date('d-m-Y', strtotime($row->attendance_date)).'</a>';
								$empTable .='<div class="text-small text-secondary "> <label class="text-bold">Shift : </label> '.$row->shift_name.'</div>';
								$empTable .='<div class="text-small text-secondary "> <label class="text-bold">Punches : </label> '.$allPunches.'</div>';
							$empTable .='</div>';
						$empTable .= '<div class="text-end">
										<div class="icon-box1 fs-11 bg-danger right text-center" style="width:100%;padding:8px;border-radius:10px;margin-bottom:3px;">'.$totalWorkHrs.'</div>
										'.$status.'
										</div>';
						$empTable .='</div>';
				$empTable .= '<div class="row text-center">
									<div class="col text-small">WH</div>
									<div class="col text-small">Lunch</div>
									<div class="col text-small">OT</div>
							</div>';
				$empTable .= '<div class="row text-center listview-title text-dark">
								'.$workHrs.'
								'.$ltTd.'
								'.$aotData.'
							</div>';
				$empTable .= '</div>';
				$empTable .= '</li>';
			}
		
			$totalWH .='<li>
				<div class="listItem item transition "  data-category="transition" style="display: block;">';
				$totalWH .='<div class="in">';
					$totalWH .='<div>
									<div class="text-bold-500 text-dark">Total Working Hours</div>
								</div>';
					$totalWH .= '<div class="text-end">
									<div class="icon-box1 text-bold-500 bg-danger right text-center" style="width:100%;padding:8px;border-radius:10px;margin-bottom:3px;">'.formatSeconds($monthWorkHrs,'H:i').'</div>	
								  </div>';
				$totalWH .='</div>';
			$totalWH .= '</div>';
			$totalWH .= '</li>';
		}
		$this->data['attendData'] = $totalWH.$empTable;
		$this->load->view($this->monthAttendSummary, $this->data);
	}
	
}
?>