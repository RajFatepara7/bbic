<?php
class AttendanceReport extends MY_Controller
{
	private $indexPage = "report/hr_report/index";
	private $emp_report = "report/hr_report/emp_report";
	private $monthlyAttendance = "report/hr_report/month_attendance";
	private $monthSummary = "report/hr_report/month_summary";
	private $monthlySummary = "report/hr_report/monthly_summary";
	private $attendanceLog = "report/hr_report/attendance_log";
	private $empRole = ["1" => "Admin", "2" => "Production Manager", "3" => "Accountant", "4" => "Sales Manager", "5" => "Purchase Manager", "6" => "Employee"];

	public function __construct(){
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "HR Report";
		$this->data['headData']->controller = "reports/attendanceReport";
		$this->data['floatingMenu'] = '';//$this->load->view('report/hr_report/floating_menu',[],true);
	}

	public function index(){
		$this->data['pageHeader'] = 'HR REPORT';
		$this->load->view($this->indexPage, $this->data);
	}
	
	// Daterange Attendance Summary
	public function monthlyAttendanceSummary(){
		$this->data['deptList'] = $this->department->getDepartmentList();
		$this->load->view($this->monthSummary, $this->data);
	}

	public function printMonthlySummary111($dates,$biomatric_id="ALL",$file_type = 'excel'){		
		set_time_limit(0);
		if(!empty($dates))
		{
			$duration = explode('~',$dates);
			$biomatric_id = ($biomatric_id == "ALL") ? '' : $biomatric_id ;
			$empData = $this->employee->getEmpListForReport(['biomatric_id'=>$biomatric_id]);
			$companyData = $this->attendance->getCompanyInfo();
			$current_month  = date("m");
			$month  = date("m",strtotime($duration[0]));
			$year  = date("Y",strtotime($duration[0]));
			$FromDate = date("Y-m-d",strtotime($duration[0]));
			$ToDate  = date("Y-m-d",strtotime($duration[1]));
			
			$fdate = date("Y-m-d 00:00:01",strtotime($duration[0]));
			$tdate  = date("Y-m-d 23:59:59",strtotime($duration[1]));
			
			$empTable = '';
			$thead ='';$tbody ='';$i=1;$printData='';$empCount = 1;
			$begin = new DateTime($FromDate);
			$end = new DateTime($ToDate);
			$end = $end->modify( '+1 day' ); 
			
			$interval = new DateInterval('P1D');
			$daterange = new DatePeriod($begin, $interval ,$end);
			
			foreach($daterange as $date)
			{
				$currentDate =  date("Y-m-d",strtotime($date->format("Y-m-d")));
				$nextDate = date('Y-m-d', strtotime($currentDate . ' +1 day'));
				$currentDay = date('D', strtotime($currentDate));
				if(!empty($empData))
				{
					foreach($empData as $row)
					{
						
						$shift_name = '';$allPunches = '';
						//if(!empty($row->emp_joining_date) AND (strtotime($row->emp_joining_date) <= strtotime($currentDate)))
					    //{
							$empAttendanceLog = $this->biometric->getEmpPunchesByDate($row->id, $currentDate);
							
							$empPunches = array_column($empAttendanceLog, 'punch_date');
							$shift_name = array_column($empAttendanceLog, 'shift_name')[0];
							if(!empty($empPunches[0]))
							{
								
								$empPunches = explode(',',$empPunches[0]);							
								$punch_type = array_column($empAttendanceLog, 'punch_type');
							    $xremark = implode(',',array_column($empAttendanceLog, 'xremark'));
								
								$ts_time = array_column($empAttendanceLog, 'ts_time')[0]; // Total Shift Time
								$lunch_time = array_column($empAttendanceLog, 'lunch_time')[0];
								$lunch_start = array_column($empAttendanceLog, 'lunch_start')[0];
								$lunch_end = array_column($empAttendanceLog, 'lunch_end')[0];
								$shift_type = array_column($empAttendanceLog, 'shift_type')[0];
								$xmins = array_column($empAttendanceLog, 'xmins')[0];
								$xminsMinus = array_column($empAttendanceLog, 'xminsMinus')[0];
								$startLunch = date('d-m-Y H:i:s', strtotime($currentDate.' '.$lunch_start));
								$endLunch = date('d-m-Y H:i:s', strtotime($currentDate.' '.$lunch_end));
								
								$sortType = ($shift_type == 1) ? 'ASC' : 'ASC';
								$empPunches = sortDates($empPunches,$sortType);
								$punch_in = date('d-m-Y H:i:s', strtotime(min($empPunches)));
								$punch_out = date('d-m-Y H:i:s', strtotime(max($empPunches)));
								
								$t=1;$wph = Array();$idx=0;$stay_time=0;$twh = 0;$wh=0;$ot=0;$present_status = 'P';
								// Count Total Time [1-2,3-4,5-6.....]
								foreach($empPunches as $punch)
								{
									$wph[$idx][]=strtotime($punch);
									if($t%2 == 0){$stay_time += floatVal($wph[$idx][1]) - floatVal($wph[$idx][0]);$idx++;}
									$t++;
								}
								$twh = $stay_time;
								
								// Reduce Lunch Time
								if((strtotime($punch_in) < strtotime($startLunch)) AND (strtotime($punch_out) > strtotime($endLunch)))
								{
									$countedLT = 0;
									if(count($empPunches) > 2){$countedLT = strtotime($empPunches[2]) - strtotime($empPunches[1]);$twh += $countedLT;}
									//if($countedLT>=2){$countedLT = floatVal($wph[1][0]) - floatVal($wph[0][1]);}
									if($countedLT > $lunch_time){$lunch_time = $countedLT;}
									$twh = $twh - $lunch_time;
								}
								
								// Get Extra (+)Hours
    							$exHrsTime = '<td style="text-align:center;font-size:12px;">--:--</td>';$exTime = 0;    							
    							if(!empty($xmins))
    							{
    								$exTime = intVal($xmins) * 60;
									$xhours = intVal($xmins/60);
									$xmins = intVal($xmins) - ($xhours * 60);
    								$exh = (!empty($xhours)) ? $xhours : '00';
    								$exm = (!empty($xmins)) ? $xmins : '00';
    								
    								if($xhours < 0 OR $xmins < 0):
    								    $exHrsTime = '<td style="text-align:center;color:#aa0000;font-size:12px;font-weight:bold;">'.abs($exh).' H : '.abs($exm).' M</td>';
    								else:
    								    $exHrsTime = '<td style="text-align:center;font-size:12px;">'.abs($exh).' H : '.abs($exm).' M</td>';
    								endif;
									
									$twh += $exTime;
    							}
    							
								// Get Extra (-)Hours
    							$exHrsTimeM = '<td style="text-align:center;font-size:12px;">--:--</td>';$exTime = 0;    							
    							if(!empty($xminsMinus))
    							{
    								$exTime = intVal($xminsMinus) * 60;
									$xhours = intVal($xminsMinus/60);
									$xminsMinus = intVal($xminsMinus) - ($xhours * 60);
    								$exh = (!empty($xhours)) ? $xhours : '00';
    								$exm = (!empty($xminsMinus)) ? $xminsMinus : '00';
    								
    								if($xhours < 0 OR $xminsMinus < 0):
    								    $exHrsTimeM = '<td style="text-align:center;color:#aa0000;font-size:12px;font-weight:bold;">'.abs($exh).' H : '.abs($exm).' M</td>';
    								else:
    								    $exHrsTimeM = '<td style="text-align:center;font-size:12px;">'.abs($exh).' H : '.abs($exm).' M</td>';
    								endif;
									
									$twh += $exTime;
    							}
								
								// Count Overtime and Working Time as per shift
								if($twh > $ts_time){$wh = $ts_time;$ot = $twh - $ts_time;}else{$wh = $twh;}
								
								$ap = Array();
								foreach($empPunches as $p){$ap[] = date("H:i:s",strtotime($p));}
								$allPunches = implode(', ',$ap);
								
								// Check For Missed Punch
								if(count($empPunches) % 2 != 0)
								{
									$status = '<td style="text-align:center;color:#233288;font-size:12px;">M</td>';
								}
								else
								{
									if($twh <= 0){$status = '<td style="text-align:center;color:#aa0000;font-size:12px;">A</td>';}
									else{$status = '<td style="text-align:center;color:#00aa00;font-size:12px;">'.$present_status.'</td>';}
								}
								$workHrs = '<td style="text-align:center;font-size:12px;">'.formatSeconds($wh).'</td>';
								$ltTd = '<td style="text-align:center;font-size:12px;">'.formatSeconds($lunch_time).'</td>';
								$exHrs = $exHrsTime;
								$exHrsM = $exHrsTimeM;
								$exRemark = '<td style="text-align:center;font-size:10px;">'.$xremark.'</td>';
								$otData = '<td style="text-align:center;font-size:12px;">'.formatSeconds($ot).'</td>';
								$totalWorkHrs = '<td style="text-align:center;font-size:12px;">'.formatSeconds($twh).'</td>';
							}
							else
							{
								$attend_status = false;if($currentDay == 'Wed'){$present_status = 'W';}else{$present_status='A';}
								$status = '<td style="text-align:center;color:#aa0000;font-size:12px;">'.$present_status.'</td>';
								$workHrs = '<td style="text-align:center;font-size:12px;">--:--</td>';
								$ltTd = '<td style="text-align:center;font-size:12px;">--:--</td>';
								$exHrs= '<td style="text-align:center;font-size:12px;">--:--</td>';
								$exHrsM= '<td style="text-align:center;font-size:12px;">--:--</td>';
								$exRemark= '<td style="text-align:center;font-size:12px;">--:--</td>';
								$otData = '<td style="text-align:center;font-size:12px;">--:--</td>';
								$totalWorkHrs = '<td style="text-align:center;font-size:12px;">--:--</td>';
							}
						/*}
						else
						{
							$shift_name = 'NA';$allPunches='NA';
							$status = '<td style="text-align:center;;font-size:12px;">NA</td>';
							$workHrs = '<td style="text-align:center;font-size:12px;">NA</td>';
							$ltTd = '<td style="text-align:center;font-size:12px;">NA</td>';
							$exHrs= '<td style="text-align:center;font-size:12px;">NA</td>';
							$otData = '<td style="text-align:center;font-size:12px;">NA</td>';
							$totalWorkHrs = '<td style="text-align:center;font-size:12px;">NA</td>';
						}*/
						$empTable .='<tr>';
							$empTable .='<td style="text-align:center;font-size:12px;">'.$row->emp_code.'</td>';
							$empTable .='<td style="text-align:left;font-size:12px;">'.$row->emp_name.'</td>';
							$empTable .='<td style="font-size:12px;">'.$row->dept_name.'</td>';
							$empTable .='<td style="font-size:12px;">'.$shift_name.'</td>';
							$empTable .='<td style="font-size:12px;">'.date("d-m-Y",strtotime($currentDate)).'</td>';
							$empTable .= $status.$workHrs.$ltTd.$exHrsM.$exHrs.$exRemark.$otData.$totalWorkHrs;
							$empTable .='<td style="font-size:12px;text-align:left;">'.$allPunches.'</td>';
						$empTable .='</tr>';			
					}
				}
			}
			$response = '<table class="table-bordered itemList" border="1" repeat_header="1">';
				$response .= '<thead>
						<tr style="background:#eee;">
							<th style="width:80px;">Emp Code</th>
							<th>Employee</th>
							<th>Department</th>
							<th>Shift</th>
							<th>Punch Date</th>
							<th>Status</th>
							<th>WH</th>
							<th>Lunch</th>
							<th>(-)Hours</th>
							<th>(+)Hours</th>
							<th>Ex. Reason</th>
							<th>OT</th>
							<th>TWH</th>
							<th style="width:220px;">All Pucnhes</th>
						</tr></thead><tbody>'.$empTable.'</tbody></table>';
			//echo $response;exit;
			if($file_type == 'excel')
			{
				$xls_filename = 'monthlyAttendance.xls';
				
				header('Content-Type: application/vnd.ms-excel');
				header('Content-Disposition: attachment; filename='.$xls_filename);
				header('Pragma: no-cache');
				header('Expires: 0');
				
				echo $response;
			}
			else
			{
				$htmlHeader = '<div class="table-wrapper">
									<table class="table txInvHead">
										<tr class="txRow">
											<td class="fs-17 text-left" style="letter-spacing: 1px;font-weight:bold;">'.$companyData->company_name.'</td>
											<td class="text-right pad-right-10"><b>Report Month : '.date("F-Y",strtotime($year.'-'.$month.'-01')).'</td>
										</tr>
									</table>
								</div>';
				$htmlFooter = '<table style="border-top:1px solid #000;padding:3px;">
								<tr><td style="width:50%;text-align:left;">Printed On {DATE j-m-Y}</td><td style="width:50%;text-align:right;">Page No :- {PAGENO}</td></tr>
								</table>';
				
				$mpdf = $this->m_pdf->load();
				$pdfFileName='monthlyAttendance.pdf';
				$stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
				$mpdf->WriteHTML($stylesheet,1);
				$mpdf->SetDisplayMode('fullpage');
				$mpdf->SetProtection(array('print'));
				
				$mpdf->SetHTMLHeader($htmlHeader);
				$mpdf->SetHTMLFooter($htmlFooter);
				
				$mpdf->AddPage('L','','','','',5,5,17,10,5,0,'','','','','','','','','','A4-L');
				$mpdf->WriteHTML($response);
				$mpdf->Output($pdfFileName,'I');
			}
		}
	}
	
	/*** New Summary Report By JP @ 25.02.2023 replace printMonthlySummary_old ***/
	public function printMonthlySummary($dates,$biomatric_id="ALL",$file_type = 'excel',$dept_id=''){
		set_time_limit(0);
		if(!empty($dates)){
			$duration = explode('~',$dates);
			$biomatric_id = ($biomatric_id == "ALL") ? '' : $biomatric_id ;
			$empAttendanceLog = $this->biometric->getDateWiseSummaryV2(['from_date'=>$duration[0],'to_date'=>$duration[1],'emp_code'=>$biomatric_id,'dept_id'=>$dept_id]);
			
			$companyData = $this->attendance->getCompanyInfo();
			$current_month  = date("m");
			$FromDate = date("Y-m-d",strtotime($duration[0]));
			$ToDate  = date("Y-m-d",strtotime($duration[1]));			
			
			$begin = new DateTime($FromDate);
			$end = new DateTime($ToDate);
			$end = $end->modify( '+1 day' ); 
			
			$interval = new DateInterval('P1D');
			$dateRange = new DatePeriod($begin, $interval ,$end);

			$empTable='';$aLogData=Array();$ltCount=0;$eoCount=0;$ltPenalty=0;$eoPenalty=0;$totalHrs = 0;$lastShiftTime = 0;
			foreach($empAttendanceLog as $row){
				$shift_name = '';$allPunches = '';$allPunches1 = '';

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
				
				$t=1;$wph = Array();$idx=0;$stay_time=0;$twh = 0;$wh=0;$wh_wl=0;$ot=0;$eot=0;$xtime='';$status='';$ps='';$ruLimit = 900;$ruMaxLimit = 1800;
				$late_in_s = 0;$early_in_s = 0;$early_out_s = 0;$late_out_s = 0;$lastp_index = count($empPunches)-1;	
				
				// Count Early In, Late In, Early Out, Late Out Time in Seconds
				//print_r($shift_start);exit;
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
			    if($early_in_s > ($row->ru_in_time*60)){$eot = $early_in_s;}
			    elseif($early_in_s <= ($row->ru_in_time*60)){$empPunches[0] = date('Y-m-d H:i:s', strtotime($empPunches[0] . ' +' . $early_in_s . ' SECOND' ));}
				//if($early_in_s <= ($row->ru_in_time*60)){$empPunches[0] = date('Y-m-d H:i:s', strtotime($empPunches[0]) + $early_in_s );}
				
				$ruSec = 0;
				// Trim Late In Punch
				{
    				if($late_in_s <= ($row->rd_in_time*60)){$empPunches[0] = date('Y-m-d H:i:s', strtotime($empPunches[0]) - $late_in_s);}
    				else{
        			    if($late_in_s > ($row->ltp_minute*60) AND $late_in_s <= $ruMaxLimit){
        			        
        			        if($late_in_s <= $ruLimit){
            			        $ruSec = $ruLimit - $late_in_s;
            			        $empPunches[0] = date('Y-m-d H:i:s', strtotime($empPunches[0]) + $ruSec);
            			    }
            			    else{
            			        $ruSec = $ruMaxLimit - $late_in_s;
            			        $empPunches[0] = date('Y-m-d H:i:s', strtotime($empPunches[0]) + $ruSec);
            			    }
        			    }
    				}
				}
				// Trim Early Out Punch
				if($early_out_s <= ($row->ru_out_time*60)){$empPunches[$lastp_index] = date('Y-m-d H:i:s', strtotime($empPunches[$lastp_index]) + $early_out_s);}
				
				// Trim Late Out Punch
				if($late_out_s <= ($row->rd_out_time*60)){$empPunches[$lastp_index] = date('Y-m-d H:i:s', strtotime($empPunches[$lastp_index]) - $late_out_s);}
				
				$punch_in = date('d-m-Y H:i:s', strtotime(min($empPunches)));
				$punch_out = date('d-m-Y H:i:s', strtotime(max($empPunches)));
				
				$ap = Array();
				foreach($empPunches as $p){$ap[] = date("H:i:s",strtotime($p));}
				$allPunches = implode(', ',$ap);
				
				// Count Overtime as per shift
				$row->ot_mins = (empty($row->adjust_to)) ? $row->ot_mins : 0;
				
				// Count Total Time [1-2,3-4,5-6.....]
				$wph1 = Array();$idx1=0;$wstay_time=0;$t1=1;$punch_diff=0;$x1=0;$aa=[];
				
				foreach($empPunches as $punch){
					if(strtotime($punch) > strtotime($shift_end)){
						$aa[]=$punch;
						if($x1 == 0 AND isset($wph[$idx]) ){
							
							$wph[$idx][]=strtotime($shift_end);
							if($t%2 == 0){
								$stay_time += floatVal($wph[$idx][1]) - floatVal($wph[$idx][0]);
								$idx++;
							}
							$t++;
							
							$punch_diff = floatVal(strtotime($punch) - strtotime($shift_end));
							$wstay_time += $punch_diff;
							
						}else{
							$wph1[$idx1][]=strtotime($punch);
							if($t1%2 == 0)
							{
								$wstay_time += floatVal($wph1[$idx1][1]) - floatVal($wph1[$idx1][0]);
								$idx1++;
							}
							$t1++;
						}
						$x1++;
					}else{
						$wph[$idx][]=strtotime($punch);
						if($t%2 == 0)
						{
							$stay_time += floatVal($wph[$idx][1]) - floatVal($wph[$idx][0]);
							$idx++;
						}
						$t++;
					}
				}					
				$twh = $stay_time;
				//print_r(($punch_in)." , ".(s2hi($twh))." , ".$late_in_s." , " .$empPunches[0]);exit;
                
				// Reduce Lunch Time
				$fixLunch = ($row->emp_category == 1)?1800:1800; // office staff [30 minutes] & worker [30 Minutes]
				if((strtotime($punch_in) < strtotime($startLunch)) AND (strtotime($punch_out) > strtotime($endLunch))){
					$countedLT = 0;
					if(count($empPunches) > 2){
						$countedLT = strtotime($empPunches[2]) - strtotime($empPunches[1]);
						$twh += $countedLT;
						if($row->emp_category == 1 OR $row->dept_name == "MELTING")
						{
    						if($countedLT > $fixLunch){
    							if($row->emp_category == 1): // Office Staff
    								$fixLunch = $countedLT - $fixLunch; // CUT LUNCH GREATER THEN 30 MINS
    							else:
    							    if($row->dept_name == "MELTING"):
    							        $fixLunch = $countedLT - $fixLunch; // CUT LUNCH GREATER THEN 30 MINS
    							    else:
    							        $fixLunch = $countedLT; // CUT LUNCH TOTAL
    							    endif;
    								
    							endif;
    						}
    						else
    						{
        						if($row->emp_category == 1): // Office Staff
        							$fixLunch = 0;
        						endif;
        						if($row->dept_name == "MELTING"){$fixLunch = 0;}
    					    }
						}
						else // WORKER
						{
						    if($countedLT <= 3600){
    							$fixLunch = 3600;
    						}
    						else
    						{
        						$fixLunch = $countedLT;
    					    }
						}
					}else{
						if($row->emp_category == 1 OR $row->dept_name == "MELTING"){$fixLunch = 0;}
						else{$fixLunch = 3600;}
					}
					$row->lunch_time=$fixLunch;
				}else{$row->lunch_time=0;}
				
				
				$twh -= $row->lunch_time;
				
				// Get Extra Hours
				$xtime = '<td style="text-align:center;font-size:12px;">--:--</td>';    							
				if(!empty($row->ex_mins)){
					$textStyle= ($row->ex_mins < 0) ? "color:#aa0000;font-weight:bold;" : "";
					$xtime = '<td style="text-align:center;font-size:12px;'.$textStyle.'">'.formatSeconds(abs($row->ex_mins),'H:i').'</td>';
					
				}
				
				$ot = $wstay_time;
				$ot += $eot;
				$twh -= $eot; // Early IN
				
				$wh = $twh;
				//$wh_wl=$wh + $row->lunch_time;
				$twh += $row->ot_mins;
				$twh += $row->ex_mins;
				$twh += $row->adj_mins;
				$twh1 = $twh;
				
				
				//print_r($stay_time." , ".$wh." , ".$row->lunch_time ." , ". $wstay_time." , ".$eot." , ".$ot." , ".$twh);exit;
				
				if((count($empPunches) % 2) != 0){$ot = 0;$twh = 0;$wh = 0;$twh1 = 0;}
				
				$trimSeconds = 900;$trimLimit = 900;$upperTrim = 600;$lowerTrim = 300; // Round Punch By Seconds
				$twh = trimTimeSecUL($twh,$trimSeconds,$lowerTrim,$upperTrim);
				
				// Set Present/Absent/ Status					
				$ps='A';$status = '<td style="text-align:center;color:#aa0000;font-size:12px;">'.$ps.'</td>';
				if($currentDay == 'Wed'){
				    $ps = 'WO';
				}
				if(count($empPunches) > 0){
					if($twh > 0){
					    $ps='P';
					    //if($late_in_s > 300){$ps='L';}
					    //elseif($early_out_s > 300){$ps='EO';}
						if($late_in_s > ($row->ltp_minute*60)){$ps='L';}
					    elseif($early_out_s > ($row->eop_minute*60)){$ps='EO';}
					}else{$ps='A';}
					if(count($empPunches) % 2 != 0){$ps='M';}
				}
				
				if($ps == 'M'){$status = '<td style="text-align:center;color:#233288;font-size:12px;">'.$ps.'</td>';}
				if($ps == 'WO'){$status = '<td style="text-align:center;color:#000000;font-size:12px;">'.$ps.'</td>';}
				if($ps == 'P'){$status = '<td style="text-align:center;color:#00aa00;font-size:12px;">'.$ps.'</td>';}
				if($ps == 'L'){$status = '<td style="text-align:center;background:#AA0000;color:#FFFFFF;font-size:12px;">'.$ps.'</td>';}
				if($ps == 'EO'){$status = '<td style="text-align:center;background:#FF5800;color:#FFFFFF;font-size:12px;">'.$ps.'</td>';}
				
				
				$workHrs = '<td style="text-align:center;font-size:12px;">'.formatSeconds($wh,'H:i').'</td>';
				$ltTd = '<td style="text-align:center;font-size:12px;">'.formatSeconds($row->lunch_time,'H:i').'</td>';
				$exHrs = $xtime;
				$otData = '<td style="text-align:center;font-size:12px;">'.formatSeconds($ot,'H:i').'</td>';
				$aotData = '<td style="text-align:center;font-size:12px;">'.formatSeconds($row->ot_mins,'H:i').'</td>';
				$adjTime = '<td style="text-align:center;font-size:12px;">'.formatSeconds($row->adj_mins,'H:i').'</td>';
				$totalWorkHrs = '<td style="text-align:center;font-size:12px;">'.formatSeconds($twh,'H:i').'</td>';
				//$totalWorkHrs .= '<td style="text-align:center;font-size:12px;">'.formatSeconds($twh1,'H:i').'</td>';
				$totalHrs += $twh;
				
				if($ps == 'A'){
					$status = '<td style="text-align:center;color:#aa0000;font-size:12px;">'.$ps.'</td>';
					$workHrs = '<td style="text-align:center;font-size:12px;">--:--</td>';
					$ltTd = '<td style="text-align:center;font-size:12px;">--:--</td>';
					$exHrs= '<td style="text-align:center;font-size:12px;">--:--</td>';
					$otData = '<td style="text-align:center;font-size:12px;">--:--</td>';
					$aotData = '<td style="text-align:center;font-size:12px;">--:--</td>';
					$adjTime = '<td style="text-align:center;font-size:12px;">--:--</td>';
					$totalWorkHrs = '<td style="text-align:center;font-size:12px;">--:--</td>';
					//$totalWorkHrs .= '<td style="text-align:center;font-size:12px;">--:--</td>';
				}

				$empTable = '';
				$empTable .='<tr>';
					$empTable .='<td style="text-align:center;font-size:12px;">'.$row->emp_code.'</td>';
					$empTable .='<td style="text-align:left;font-size:12px;">'.$row->emp_name.'</td>';
					$empTable .='<td style="font-size:12px;">'.$row->dept_name.'</td>';
					$empTable .='<td style="font-size:12px;">'.$row->shift_name.'</td>';
					$empTable .='<td style="font-size:12px;">'.$currentDay.'</td>';
					$empTable .='<td style="font-size:12px;">'.date("d-m-Y",strtotime($row->attendance_date)).'</td>';
					$empTable .= $status.$workHrs.$ltTd.$exHrs.$otData.$aotData.$adjTime.$totalWorkHrs;
					$empTable .='<td style="font-size:12px;text-align:left;">'.$allPunches1.'</td>';
					//$empTable .='<td style="font-size:12px;text-align:left;">'.$allPunches.'</td>';
				$empTable .='</tr>';
				$aLogData[$row->emp_id][date("dmY",strtotime($row->attendance_date))]['htmlData']=$empTable;
				$aLogData[$row->emp_id][date("dmY",strtotime($row->attendance_date))]['lastShift']=$row->shift_name;
				$aLogData[$row->emp_id][date("dmY",strtotime($row->attendance_date))]['emp_category']=$row->emp_category;
				$aLogData[$row->emp_id][date("dmY",strtotime($row->attendance_date))]['twh']=$twh;
				$aLogData[$row->emp_id][date("dmY",strtotime($row->attendance_date))]['ts_time']=$row->ts_time;
				$lastShiftTime = $row->ts_time;
			}
			$empTable = '';$lastShift = '';$totalPWO = 0;
			$empData = $this->employee->getEmpListForReport(['biomatric_id'=>$biomatric_id,'currentDate'=>$duration[0],'attendance_type'=>1,'emp_dept_id'=>$dept_id]);
			$woData = $this->biometric->getWO(['from_date'=>$duration[0],'to_date'=>$duration[1]]);
			
			foreach($empData as $row)
			{
				$lastShift = $row->lastShift;
				foreach($dateRange as $date)
				{
					$dateKey =  date("dmY",strtotime($date->format("Y-m-d")));
					$currentDate =  date("d-m-Y",strtotime($date->format("Y-m-d")));
					$currentDay =  date("D",strtotime($date->format("Y-m-d")));
					$wo_flag = false;$min_hrs = 28800; // 7 HRS on Working WO
					if(!empty($woData->wo_dates)){$w_arr = explode(',',$woData->wo_dates);if(in_array($currentDate,$w_arr)){$wo_flag = true;}}
					$paidWO = 0;
					if(!empty($aLogData[$row->id][$dateKey]))
					{
					    if($currentDay == 'Wed'){
    					    $twh = (!empty($aLogData[$row->id][$dateKey]['twh']) ? $aLogData[$row->id][$dateKey]['twh'] : 0);
    					    $ts_time = (!empty($aLogData[$row->id][$dateKey]['ts_time']) ? $aLogData[$row->id][$dateKey]['ts_time'] : 0);
    					    if($aLogData[$row->id][$dateKey]['emp_category'] == 1): // Paid Wed for Office Staff
    					        $wo_stay = 0;$paidWO += $ts_time;
    					        if($twh < $ts_time)
        					    {
        					        $paidWO = (($twh >= $min_hrs) ? ($ts_time - $twh) : 0);
        					    }
    					        
        					endif;
					    }
						$empTable .= $aLogData[$row->id][$dateKey]['htmlData'];
						$lastShift = $aLogData[$row->id][$dateKey]['lastShift'];
						$lastShiftTime = $aLogData[$row->id][$dateKey]['ts_time'];
					}
					else
					{
						$status = '<td style="text-align:center;color:#aa0000;font-size:12px;">A</td>';
						if($currentDay == 'Wed'){
						    $status = '<td style="text-align:center;color:#000000;font-size:12px;">WO</td>';
						    if($row->emp_category == 1){ $paidWO = $lastShiftTime; }
						}
						$empTable .='<tr>';
							$empTable .='<td style="text-align:center;font-size:12px;">'.$row->emp_code.'</td>';
							$empTable .='<td style="text-align:left;font-size:12px;">'.$row->emp_name.'</td>';
							$empTable .='<td style="font-size:12px;">'.$row->dept_name.'</td>';
							$empTable .='<td style="font-size:12px;">'.$lastShift.'</td>';
							$empTable .='<td style="font-size:12px;">'.$currentDay.'</td>';
							$empTable .='<td style="font-size:12px;">'.$currentDate.'</td>';
							$empTable .= $status;
							$empTable .= '<td style="text-align:center;font-size:12px;">--:--</td>';
							$empTable .= '<td style="text-align:center;font-size:12px;">--:--</td>';
							$empTable .= '<td style="text-align:center;font-size:12px;">--:--</td>';
							$empTable .= '<td style="text-align:center;font-size:12px;">--:--</td>';
							$empTable .= '<td style="text-align:center;font-size:12px;">--:--</td>';
							$empTable .= '<td style="text-align:center;font-size:12px;">--:--</td>';
							$empTable .= '<td style="text-align:center;font-size:12px;">--:--</td>';
							//$empTable .= '<td style="text-align:center;font-size:12px;">--:--</td>';
							$empTable .='<td style="font-size:12px;text-align:left;"></td>';
							//$empTable .='<td style="font-size:12px;text-align:left;"></td>';
						$empTable .='</tr>';
					}
					if(strtotime(date('d-m-Y')) >= strtotime($currentDate)){$totalPWO += $paidWO;}
					//$totalHrs += $paidWO;
				}
			}
			$totalHrs += $totalPWO;
			$response = '<table class="table-bordered itemList" border="1" repeat_header="1">';
				$response .= '<thead>
        						<tr style="background:#eee;">
        							<th style="width:80px;">Emp Code</th>
        							<th>Employee</th>
        							<th>Department</th>
        							<th>Shift</th>
        							<th>Day</th>
        							<th>Punch Date</th>
        							<th>Status</th>
        							<th>WH</th>
        							<th>Lunch</th>
        							<th>Ex.Hrs</th>
        							<th>OT</th>
        							<th>AOT</th>
        							<th>Adj. Time</th>
        							<th>TWH</th>
        							<!--<th>ATWH</th>-->
        							<th>All Pucnhes</th>
        							<!--<th>Actual Punch</th>-->
        						</tr>
    						</thead>
    						<tbody>'.$empTable.'</tbody></table>';
			
			if($file_type == 'excel')
			{
				$xls_filename = 'monthlyAttendance.xls';
				
				header('Content-Type: application/vnd.ms-excel');
				header('Content-Disposition: attachment; filename='.$xls_filename);
				header('Pragma: no-cache');
				header('Expires: 0');
				
				echo $response;
			}
			else
			{
			    $startDate = (!empty($duration[0])) ? date("d.m.Y",strtotime($duration[0])):'';
			    $endDate = (!empty($duration[1])) ? date("d.m.Y",strtotime($duration[1])):'';
			    
				$htmlHeader = '<div class="table-wrapper">
									<table class="table txInvHead">
										<tr class="txRow">
											<td class="fs-17 text-left" style="letter-spacing: 1px;font-weight:bold;">'.$companyData->company_name.'</td>
											<td class="text-right pad-right-10"><b>Report Period : '.$startDate.'-'.$endDate.'</td>
										</tr>
									</table>
								</div>';
				$WO_HTML = (!empty($totalPWO) ? '| PAID WO : '.formatSeconds($totalPWO,'H:i') : '' );
				$htmlFooter = '<table style="border-top:1px solid #000;padding:3px;">
								<tr>
								    <td style="width:50%;text-align:left;">Printed On {DATE '.date('d-m-Y').'} | TOTAL HOURS : '.formatSeconds($totalHrs,'H:i').$WO_HTML.'</td>
								    <td style="width:50%;text-align:right;">Page No :- {PAGENO}</td>
								</tr>
								</table>';
				
				$mpdf = new \Mpdf\Mpdf();
				$pdfFileName='attendanceSummary.pdf';
				$stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
				$mpdf->WriteHTML($stylesheet,1);
				$mpdf->SetDisplayMode('fullpage');
				$mpdf->SetProtection(array('print'));
				
				$mpdf->SetHTMLHeader($htmlHeader);
				$mpdf->SetHTMLFooter($htmlFooter);
				
				$mpdf->AddPage('L','','','','',5,5,17,10,5,0,'','','','','','','','','','A4-L');
				$mpdf->WriteHTML($response);
				$mpdf->Output($pdfFileName,'I');
			}
		}
	}
	
	// Monthly Attendance Hourly
	public function monthlyAttendance(){
		$this->data['deptRows'] = $this->department->getDepartmentList();
		$this->load->view($this->monthlyAttendance, $this->data);
	}
	
	public function getHourlyReport($month="",$dept_id="",$emp_type="All",$report_type=1,$file_type = 'pdf',$biomatric_id="ALL"){
		set_time_limit(0);
		$postData = Array();
		if(!empty($this->input->post())):
			$month = $this->input->post('month');
			$dept_id = $this->input->post('dept_id');
			$file_type = $this->input->post('file_type');
			$emp_type = $this->input->post('emp_type');
			$report_type = $this->input->post('report_type');
		endif;
		$emp_type=($emp_type == 'All') ? '' : $emp_type;
		$postData['month'] = date('Y-m-d',strtotime($month));
		$postData['dept_id'] = $dept_id;
		$postData['file_type'] = $file_type;
		$postData['emp_type'] = $emp_type;
		$postData['etype'] = 'STRICT';
		$postData['report_type'] = $report_type;
		$companyData = $this->attendance->getCompanyInfo();
		$dept_name = '';
		//$etype = ($emp_type != 1) ? '2,3' : $emp_type;
		
		if(!empty($month)):
		    //$postData['emp_code']='10016';
			$empData = $this->biometric->getEmpShiftLog($postData);
			$attendanceData = $this->biometric->getSalaryHours(['from_date'=>date('Y-m-01',strtotime($month)),'to_date'=>date('Y-m-t',strtotime($month)),'dept_id'=>$dept_id,'emp_type'=>$emp_type,'datewise'=>1]);	
			
			$lastDay = intVal(date('t',strtotime($postData['month'])));
			
			$thead='<tr style="background:#dddddd;"><th style="width:50px;">Code</th><th style="width:220px;">Emp Name</th>';
			for($d=1;$d<=$lastDay;$d++):	
				$thead.='<th class="text-center">'.$d.'</th>'; 
			endfor;
			if($report_type == 1):
			    $thead.='<th class="text-center">WP/WO</th>';
			    $thead.='<th class="text-center">Present <br> Days</th>';
			    $thead.='<th class="text-center">Half <br>Leave</th>';
			    $thead.='<th class="text-center">Absent <br> Days</th>';    
			    $thead.='<th class="text-center">Total <br> Days</th>';
			    $thead.='</tr>';   
			else:
			    $thead.='<th class="text-center">Total</th></tr>';
			endif;
			
			$tbody='';$i=0;$hdLimit = 0;$minLimitPerDay = 14400;
			
			foreach($empData as $row):
				/* if($emp_type == 1){ $hdLimit = ((!empty($attendanceData[$row->emp_id]['tst']))?$attendanceData[$row->emp_id]['tst']:39600);}else{$hdLimit = 28800;} */
				$hdLimit = ((!empty($attendanceData[$row->emp_id]['tst'])))?(($attendanceData[$row->emp_id]['tst'] / 2) + 1800):28800;
				$tr_bg = ($i % 2 == 0) ? '' : '#efefef';$i++;
				$dept_name = $row->dept_name;

				$tbody.='<tr style="background:'.$tr_bg.'">';
				$tbody.='<td class="text-center">'.$row->emp_code.'</td>';
				$tbody.='<td>'.$row->emp_name.'</td>';
				
                if($report_type == 1):
                    $totalDays = date("t",strtotime($month)); 
                    $holiday = countDayInMonth("Wednesday",$month);
                    $totalDays -= $holiday; 
                    $presentDays = 0;$absentDays = 0;$weekOff=0;$wp=0;$hl=0;
    				for($d=1;$d<=$lastDay;$d++):
    					$wh = (!empty($attendanceData[$row->emp_id][$d]))?$attendanceData[$row->emp_id][$d]:0;
    					$day = 0;$text = "A";$class="bg-danger text-white";
    					if($wh >= $hdLimit):
    					    $day = 1;
    					    $text = "P";
    					    $class = "text-success";
    					elseif($wh > 0 && $wh < $minLimitPerDay):
    					    $day = 0;
    					    $text = "A";
    					    $class="bg-danger text-white";
						elseif($wh >= $minLimitPerDay && $wh < $hdLimit):
    					    $day = 0.5;
    					    $text = "HL";$hl++;
    					    $class = "bg-info text-dark";
    					endif;
    					
    					if(date("D",strtotime(date($d."-m-Y",strtotime($month)))) == "Wed")
						{
    					    if($text == "A"){$text = "W";}
							if($text == "P"){$text = "WP";$wp++;$class = "text-success";}
							if($text == "HL"){$text = "WHL";$wp++;}
    					    $class = "bg-light text-dark";
    					    $weekOff ++;
							$day = 0;
    					}
    					
    					$tbody .= '<td class="text-center '.$class.'">'.$text.'</td>';
    					$presentDays += $day;
    					
    				endfor;
    				$absentDays = (($totalDays - $presentDays) > 0)?$totalDays - $presentDays:0;
    				$tbody .= '<td class="text-center" style="width:45px;">'.$wp.'/'.$weekOff.'</td>';
    				$tbody .= '<td class="text-center" style="width:45px;background:#7ae8d6;">'.$presentDays.'</td>';
    				$tbody .= '<td class="text-center" style="width:45px;">'.$hl.'</td>';
    				$tbody .= '<td class="text-center" style="width:45px;">'.$absentDays.'</td>';
    				$tbody .= '<td class="text-center" style="width:45px;">'.$totalDays.'</td>'; 
    				$tbody .= '</tr>';
                else:
    				$wh = 0;$p_wo = 0;$p_hrs = 0;$twh = 0;$min_hrs = 28800;$lastD = intVal(date('t',strtotime($postData['month'])));
			        if(date('Y-m-d') <= date("Y-m-t",strtotime($month))){$lastD = intVal(date('d'));}
    				
    				$tst = (!empty($attendanceData[$row->emp_id]['tst']))?$attendanceData[$row->emp_id]['tst']:0;
    				$twh = (!empty($attendanceData[$row->emp_id]['twh']))?$attendanceData[$row->emp_id]['twh']:0;
    				
    				$woData = $this->biometric->getWO(['from_date'=>date("Y-m-01",strtotime($month)),'to_date'=>date("Y-m-t",strtotime($month))]);
    				for($d=1;$d<=$lastDay;$d++):
    				    $currentDay =  date("D",strtotime(date("Y-m",strtotime($month))."-".$d));
    				    $currentDate =  date("d-m-Y",strtotime(date("Y-m",strtotime($month))."-".$d));
    					$wh = (!empty($attendanceData[$row->emp_id][$d]))?$attendanceData[$row->emp_id][$d]:0;
    					//$tbody .= '<td class="text-center">'.sprintf('%0.2f',(round($wh/3600,2))).'</td>';
    					
    					if(strtotime(date('d-m-Y')) >= strtotime($currentDate))
    					{
        					if($currentDay == 'Wed'){
            					$wo_flag = false;
                				if(!empty($woData->wo_dates)){$w_arr = explode(',',$woData->wo_dates);if(in_array($currentDate,$w_arr)){$wo_flag = true;}}
                				if(!$wo_flag){$p_wo++;}
        					}
    					}
    					$tbody .= '<td class="text-center">'.formatSeconds($wh,'H:i').'</td>';
    				endfor;
                    
    				$twh += (($p_wo) * $tst);
    				$tbody.='<td class="text-center" style="width:45px;">'.sprintf('%0.2f',round(($twh/3600),2)).'</td>'; 
    				$tbody.='</tr>';
    			endif;
			endforeach;


			$tableHeader = '';if(empty($postData['dept_id'])){$dept_name = 'All Department';};
			$tableHeader = '<tr style="background:#dddddd;"><th colspan="2" class="text-left">'.$dept_name.'</th>';
			$tableHeader .= '<th colspan="'.($lastDay-5).'">'.$companyData->company_name.'</th>';
			$tableHeader .= '<th colspan="6" class="text-right">'.date("F-Y",strtotime($postData['month'])).'</th></tr>';
			
			$response = '<table class="table-bordered itemList" border="1" repeat_header="1">';
			$response .= '<thead>'.$tableHeader.$thead.'</thead>';
			$response .= '<tbody>'.$tbody.'</tbody></table>';
 			
			if($file_type == 'excel'):
				$xls_filename = 'monthlyAttendance_'.$dept_name.'.xls';
				
				header('Content-Type: application/vnd.ms-excel');
				header('Content-Disposition: attachment; filename='.$xls_filename);
				header('Pragma: no-cache');
				header('Expires: 0');
				
				echo $response;
			
			elseif($file_type == 'pdf'):
				$htmlHeader = '<div class="table-wrapper">
					<table class="table txInvHead">
						<tr class="txRow">
							<td class="fs-17 text-left" style="letter-spacing: 1px;font-weight:bold;">'.$companyData->company_name.'</td>
							<td class="text-right pad-right-10"><b>Report Month : '.date("F-Y",strtotime($postData['month'])).'</td>
						</tr>
					</table>
				</div>';
				$htmlFooter = '<table style="border-top:1px solid #000;padding:3px;">
					<tr><td style="width:50%;text-align:left;">Printed On {DATE j-m-Y}</td><td style="width:50%;text-align:right;">Page No :- {PAGENO}</td></tr>
				</table>';
				
				$mpdf = new \Mpdf\Mpdf();
				$pdfFileName='monthlyAttendance.pdf';
				$stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
				$mpdf->WriteHTML($stylesheet,1);
				$mpdf->SetDisplayMode('fullpage');
				$mpdf->SetProtection(array('print'));
				
				$mpdf->SetHTMLHeader($htmlHeader);
				$mpdf->SetHTMLFooter($htmlFooter);
				
				$mpdf->AddPage('L','','','','',5,5,17,10,5,0,'','','','','','','','','','A4-L');
				$mpdf->WriteHTML($response);
				$mpdf->Output($pdfFileName,'I');
			
			else:
				$this->printJson(['status'=>1,'thead'=>$thead,'tbody'=>$tbody]);
			endif;
		endif;
	}
	
	// Missed Punch
	public function mismatchPunch(){        
        $this->data['pageHeader'] = 'EMPLOYEE PUNCHES';
        $this->data['deptRows'] = $this->department->getDepartmentList();
		$this->data['empList'] = $this->employee->getEmpListByDept();
        $this->load->view("report/hr_report/mismatch_punch",$this->data);
    }
	
	public function getAllPunches_14062023($report_date="",$punch_status=""){
		
		set_time_limit(0);
		$postData = Array();
		if(!empty($this->input->post()))
		{
			$report_date = $this->input->post('report_date');
			$punch_status = $this->input->post('punch_status');
		}
		$postData['report_date'] = date('Y-m-d',strtotime($report_date));
		$postData['punch_status'] = $punch_status;
		//$companyData = $this->attendance->getCompanyInfo();
		$dept_name = '';
		//print_r($postData['punch_status']);exit;
		if(!empty($postData['report_date']))
		{
			$mpData = $this->biometric->getAllPunches($postData);
			$html = "";
			foreach($mpData as $row):
				$allPunches =  '';$mcls = "";
				if($row->punchCount > 0)
				{
					$empPunches = explode(',',$row->punch_date);
					$sortType = ($row->shift_type == 1) ? 'ASC' : 'ASC';
					$empPunches = sortDates($empPunches,$sortType);
					$ap = Array();$mcls = (($row->punchCount % 2 != 0)) ? 'text-danger' : '';
					foreach($empPunches as $p){$ap[] = date("H:i:s",strtotime($p));}
					$allPunches = implode(', ',$ap);
				}
				$html .= '
					<tr>
						<td>'.$row->emp_code.'</td>
						<td>'.$row->emp_name.'</td>
						<td>'.$row->dept_name.'</td>
						<td>'.$row->shift_name.'</td>
						<td>'.$row->emp_dsg.'</td>
						<td class="text-left '.$mcls.'">'.$allPunches.'</td>
						<td class="text-center"><a href="#" class="float-right manualAttendance btn btn-sm btn-success" data-button="close" data-empid="'.$row->emp_id.'" data-adate="'.$report_date.'" data-button="both" data-modal_id="modal-lg" data-function="addManualAttendance" data-form_title="Add Manual Attendance"> View ('.$row->punchCount.')</a></td>
					</tr>
				';
			endforeach;
			$this->printJson(['status'=>1,'tbody'=>$html]);
		}
	}
	
	
	// Get All Punches (Used In Manual Attendance) Created By JP@15.06.2023
	public function getAllPunches($report_date="",$punch_status=""){
		
		set_time_limit(0);
		$postData = Array();
		if(!empty($this->input->post()))
		{
			$report_date = $this->input->post('report_date');
			$punch_status = $this->input->post('punch_status');
		}
		$postData['report_date'] = date('Y-m-d',strtotime($report_date));
		$postData['punch_status'] = $punch_status;
		
		$dept_name = '';
		
		if(!empty($postData['report_date']))
		{
			$mpData = $this->biometric->getAllPunches($postData);
			$html = "";
			foreach($mpData as $row):
				$allPunches =  '';$mcls = "";
				if($row->punchCount > 0)
				{
					$empPunches = explode(',',$row->punch_date);
					$sortType = ($row->shift_type == 1) ? 'ASC' : 'ASC';
					$empPunches = sortDates($empPunches,$sortType);
					$ap = Array();
					//$mcls = (($row->punchCount % 2 != 0) OR ($row->punchCount > 4)) ? 'text-danger' : '';
					$mcls = (($row->punchCount % 2) != 0) ? 'text-danger' : '';
					foreach($empPunches as $p){$ap[] = date("H:i:s",strtotime($p));}
					$allPunches = implode(', ',$ap);
				}
				$html .= '
					<tr>
						<td>'.$row->emp_code.'</td>
						<td>'.$row->emp_name.'</td>
						<td>'.$row->dept_name.'</td>
						<td>'.$row->shift_name.'</td>
						<td>'.$row->emp_dsg.'</td>
						<td class="text-left '.$mcls.'">'.$allPunches.'</td>
						<td class="text-center"><a href="#" class="float-right manualAttendance btn btn-sm btn-success" data-button="close" data-empid="'.$row->emp_id.'" data-adate="'.$report_date.'" data-button="both" data-modal_id="modal-lg" data-function="addManualAttendance" data-form_title="Add Manual Attendance"> View ('.$row->punchCount.')</a></td>
					</tr>
				';
			endforeach;
			$this->printJson(['status'=>1,'tbody'=>$html]);
		}
	}
	
	// Get Daily Attendance (Used In Attendance Dashboard)
	public function getDailyAttendance_14062023($report_date=""){
		
		set_time_limit(0);
		$postData = Array();
		if(!empty($this->input->post()))
		{
			$report_date = $this->input->post('report_date');
		}
		$postData['report_date'] = date('Y-m-d',strtotime($report_date));
		//$companyData = $this->attendance->getCompanyInfo();
		$dept_name = '';
		
		if(!empty($postData['report_date']))
		{
			$mpData = $this->biometric->getPunchByDate($postData['report_date']);
			
			$empTable = "";$totalEmp=0;$presentEmp=0;$absentEmp=0;$lateEmp=0;
			if(!empty($mpData))
			{
				$totalEmp=count($mpData);
				foreach($mpData as $row):
					$empPunches = $row->punch_date;$status= 'P';$allPunches = "";			
					if(!empty($empPunches))
					{
						$empPunches = explode(',',$empPunches);
						$sortType = ($row->shift_type == 1) ? 'ASC' : 'ASC';
						$empPunches = sortDates($empPunches,$sortType);
						if(strtotime($row->shift_start) < strtotime($empPunches[0])){$lateEmp++;$status= 'P (L)';} // Count Late Arrival
						
						$ap = Array();
						foreach($empPunches as $p){$ap[] = date("H:i:s",strtotime($p));}
						$allPunches = implode(', ',$ap);
						$status= 'P';$presentEmp++;
					}
					else{$status= 'A';$absentEmp++;}
					
					$empTable .= '
						<tr>
							<td>'.$row->emp_code.'</td>
							<td>'.$row->emp_name.'</td>
							<td>'.$row->dept_name.'</td>
							<td>'.$row->shift_name.'</td>
							<td>'.$row->emp_dsg.'</td>
							<td>'.$status.'</td>
							<td>'.$allPunches.'</td>
						</tr>
					';
				endforeach;
				$this->printJson(['status'=>1,"totalEmp"=>$totalEmp,"present"=>$presentEmp,"late"=>$lateEmp,"absent"=>$absentEmp,'tbody'=>$empTable]);
			}
			else
			{
				$this->printJson(['status'=>1,"totalEmp"=>0,"present"=>0,"late"=>0,"absent"=>0,'tbody'=>""]);
			}
		}
	}
    
    
	// Get Daily Attendance (Used In Attendance Dashboard) Created By JP@15.06.2023
	public function getDailyAttendance($report_date="",$dept_id=""){
		
		set_time_limit(0);
		$postData = Array();
		if(!empty($this->input->post()))
		{
			$report_date = $this->input->post('report_date');
			$dept_id = $this->input->post('dept_id');
		}
		$postData['report_date'] = (!empty($report_date)) ? date('Y-m-d',strtotime($report_date)) : '';
		//$companyData = $this->attendance->getCompanyInfo();
		$dept_name = '';
		
		
		if(!empty($postData['report_date']))
		{
		    $dates = $postData['report_date'] .'~'. $postData['report_date'];
		    $logData = $this->getAttendanceLogAll($dates,$dept_id,"ALL",'view');
			$response = Array();
			$response['status'] = 1;
			$response['totalEmp'] = (!empty($logData['totalEmp'])) ? $logData['totalEmp'] : 0;
			$response['present'] = (!empty($logData['present'])) ? $logData['present'] : 0;
			$response['late'] = (!empty($logData['late'])) ? $logData['late'] : 0;
			$response['absent'] = (!empty($logData['absent'])) ? $logData['absent'] : 0;
			$response['onleave'] = (!empty($logData['onleave'])) ? $logData['onleave'] : 0;
			$response['tbody'] = (!empty($logData['empTable'])) ? $logData['empTable'] : 0;
			//print_r($response);exit;
		    $this->printJson($response);
		}
		else
		{
			$this->printJson(['status'=>1,"totalEmp"=>0,"present"=>0,"late"=>0,"absent"=>0,'tbody'=>""]);
		}
	}

    
	public function getAbsentReport($fDate="",$file_type='pdf'){
		
		set_time_limit(0);
		
		if(empty($fDate)){$postData['report_date'] = date('Y-m-d');}
		else{$postData['report_date'] = date('Y-m-d',strtotime($fDate));}
		$companyData = $this->attendance->getCompanyInfo();
		$reportData = "";
		if(!empty($postData['report_date']))
		{
			$mpData = $this->biometric->getAbsentReport($postData['report_date']);
			$i=1;
			foreach($mpData as $row):
				$reportData .= '<tr>
									<td class="text-center">'.$i++.'</td>
									<td class="text-center">'.$row->emp_code.'</td>
									<td>'.$row->emp_name.'</td>
									<td>'.$row->shift_name.'</td>
									<td>'.$row->dept_name.'</td>
									<td>'.$row->emp_dsg.'</td>
								</tr>';
			endforeach;			
		}
		
		$response = '<table class="table-bordered itemList" border="1" repeat_header="1">';
		$response .= '<thead>
				<tr style="background:#eee;"><th colspan="6">Absent Report [ '.date('d-m-Y',strtotime($postData['report_date'])).' ]</th></tr>
				<tr style="background:#eee;">
					<th style="width:50px;">#</th>
					<th style="width:100px;">Emp Code</th>
					<th>Employee</th>
					<th>Shift</th>
					<th>Department</th>
					<th>Designation</th>
				</tr></thead><tbody>'.$reportData.'</tbody></table>';
		//echo $response;exit;
		if($file_type == 'excel')
		{
			$xls_filename = 'monthlyAttendance.xls';
			
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename='.$xls_filename);
			header('Pragma: no-cache');
			header('Expires: 0');
			
			echo $response;
		}
		else
		{
			$htmlHeader = '<div class="table-wrapper">
								<table class="table txInvHead">
									<tr class="txRow">
										<td class="fs-17 text-left" style="letter-spacing: 1px;font-weight:bold;">'.$companyData->company_name.'</td>
										<td class="text-right pad-right-10"><b>Report Date : '.date('d-m-Y',strtotime($postData['report_date'])).'</td>
									</tr>
								</table>
							</div>';
			$htmlFooter = '<table style="border-top:1px solid #000;padding:3px;">
							<tr><td style="width:50%;text-align:left;">Printed On {DATE j-m-Y}</td><td style="width:50%;text-align:right;">Page No :- {PAGENO}</td></tr>
							</table>';
			
			$mpdf = $this->m_pdf->load();
			$pdfFileName='absentReport_'.date('d-m-Y',strtotime($postData['report_date'])).'.pdf';
			$stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
			$mpdf->WriteHTML($stylesheet,1);
			$mpdf->SetDisplayMode('fullpage');
			$mpdf->SetProtection(array('print'));
			$mpdf->SetTitle('Absent Report '.date('d-m-Y',strtotime($postData['report_date'])));
			
			$mpdf->SetHTMLHeader($htmlHeader);
			$mpdf->SetHTMLFooter($htmlFooter);
			
			$mpdf->AddPage('P','','','','',5,5,17,10,5,0,'','','','','','','','','','A4-P');
			$mpdf->WriteHTML($response);
			$mpdf->Output($pdfFileName,'I');
		}
	}
	
	// Print Monthly Attendance EMP WISE | 04.12.2022
	public function printMonthlyAttendance($dept_id,$month, $file_type = 'excel')
	{
		set_time_limit(0);
		$postData = Array();
		if(!empty($this->input->post()))
		{
			$month = $this->input->post('month');
			$dept_id = $this->input->post('dept_id');
			$file_type = $this->input->post('file_type');
		}
		$postData['month'] = date('Y-m-d',strtotime($month));
		$postData['dept_id'] = $dept_id;
		$postData['file_type'] = $file_type;
		$companyData = $this->attendance->getCompanyInfo();
		$dept_name = '';
		
		if(!empty($month))
		{
			$empData = $this->biometric->getEmpShiftLog($postData);			
			$lastDay = intVal(date('t',strtotime($postData['month'])));

			$punchData = NULL;$thead = '';$tbody = '';$i = 1;$printData = '';$empCount = 1;
			
			$emp1 = array();$response = '';$empTable = '';$pageData = array();
			if (!empty($empData)) {
				foreach ($empData as $emp) {
					$present = 0;$leave = 0;$absent = 0;$theadDate = '';$theadDay = '';
					$wo = 0;$wh = 0;$wi = 0;$oth = 0;$oti = 0;$ot=0;$totalWH= 0;$totalOT = 0;$totalTWH = 0;
					$inData = '';$outData = '';$lunchInData = '';$lunchOutData = '';
					$workHrs = '';$otData = '';$status = '';

					$inData .= '<tr><th style="border:1px solid #888;font-size:12px;">IN</th>';
					$lunchInData .= '<tr><th style="border:1px solid #888;font-size:12px;">L-START</th>';
					$lunchOutData .= '<tr><th style="border:1px solid #888;font-size:12px;">L-END</th>';
					$outData .= '<tr><th style="border:1px solid #888;font-size:12px;">OUT</th>';
					$workHrs .= '<tr><th style="border:1px solid #888;font-size:12px;">WH</th>';
					$otData .= '<tr><th style="border:1px solid #888;font-size:12px;">OT</th>';
					$status .= '<tr><th style="border:1px solid #888;font-size:12px;">STATUS</th>';
					for($d=1;$d<=$lastDay;$d++){
						$attend_status = false;
						$dt = str_pad($d, 2, '0', STR_PAD_LEFT);
						$currentDate = date('Y-m-'.$dt,strtotime($postData['month']));
						$punchDates = array();
						$day = date("D", strtotime($currentDate));
						if ($day == 'Wed') {$wo++;}
						$theadDate .= '<th style="border:1px solid #888;text-align:center;font-size:12px;">' . $d . '</th>';
						$theadDay .= '<th style="border:1px solid #888;text-align:center;font-size:12px;">' . $day . '</th>';
						
						$empAttendanceLog = $this->biometric->getEmpPunchesByDate($emp->emp_id,$currentDate);
						$empPunches = array_column($empAttendanceLog, 'punch_date');
						
						if(!empty($empPunches[0]))
						{
							$empPunches = explode(',',$empPunches[0]);
							
							$ts_time = array_column($empAttendanceLog, 'ts_time')[0]; // Total Shift Time
							$lunch_time = array_column($empAttendanceLog, 'lunch_time')[0];
							$lunch_start = array_column($empAttendanceLog, 'lunch_start')[0];
							$lunch_end = array_column($empAttendanceLog, 'lunch_end')[0];
							$shift_type = array_column($empAttendanceLog, 'shift_type')[0];
							$shift_name = array_column($empAttendanceLog, 'shift_name')[0];
							$xmins = array_column($empAttendanceLog, 'xmins')[0];
							$startLunch = date('d-m-Y H:i:s', strtotime($currentDate.' '.$lunch_start));
							$endLunch = date('d-m-Y H:i:s', strtotime($currentDate.' '.$lunch_end));
							
							$sortType = ($shift_type == 1) ? 'ASC' : 'ASC';
							$empPunches = sortDates($empPunches,$sortType);
							$punch_in = date('H:i', strtotime(min($empPunches)));
							$punch_out = date('H:i', strtotime(max($empPunches)));
							
							$lunch_in = '--:--';
							$lunch_out = '--:--';
							$totalPunches = count($empPunches);
							if (intVal($totalPunches) > 2) :
								$lunch_in = date('H:i', strtotime($empPunches[1]));
								if (intVal($totalPunches) > 3) :
									$lunch_out = date('H:i', strtotime($empPunches[2]));
								endif;
							endif;
							
							$t=1;$wph = Array();$idx=0;$stay_time=0;$twh = 0;$wh=0;$ot=0;$present_status = 'P';
							// Count Total Time [1-2,3-4,5-6.....]
							foreach($empPunches as $punch)
							{
								$wph[$idx][]=strtotime($punch);
								if($t%2 == 0){$stay_time += floatVal($wph[$idx][1]) - floatVal($wph[$idx][0]);$idx++;}
								$t++;
							}
							$twh = $stay_time;
							
							// Reduce Lunch Time
							if((strtotime(min($empPunches)) < strtotime($startLunch)) AND (strtotime(max($empPunches)) > strtotime($endLunch)))
							{
								$countedLT = 0;
								if(count($empPunches) > 2){$countedLT = strtotime($empPunches[2]) - strtotime($empPunches[1]);$twh += $countedLT;}
								if($countedLT > $lunch_time){$lunch_time = $countedLT;}
								$twh = $twh - $lunch_time;
							}
							
							// Get Extra Hours
							$exTime = 0;
							if(!empty($xmins)){$exTime = intVal($xmins) * 60;$twh += $exTime;}
							
							// Count Overtime and Working Time as per shift
							if($twh > $ts_time){$wh = $ts_time;$ot = $twh - $ts_time;}else{$wh = $twh;}
							
							$totalWH += $wh;$totalOT += $ot;$totalTWH += $twh;
							
							$inData .= '<td style="border:1px solid #888;text-align:center;font-size:12px;width:40px;">' . $punch_in . '</td>';
							$lunchInData .= '<td style="border:1px solid #888;text-align:center;font-size:12px;width:40px;">' . $lunch_in . '</td>';
							$lunchOutData .= '<td style="border:1px solid #888;text-align:center;font-size:12px;width:40px;">' . $lunch_out . '</td>';
							$outData .= '<td style="border:1px solid #888;text-align:center;font-size:12px;width:40px;">' . $punch_out . '</td>';
							$workHrs .= '<td style="border:1px solid #888;text-align:center;font-size:12px;width:40px;">' . s2hi($wh) . '</td>';
							$otData .= '<td style="border:1px solid #888;text-align:center;font-size:12px;width:40px;">' . s2hi($ot) . '</td>';
							$dayStatus = 'P';
							if ($day == 'Wed') {$dayStatus = 'PW';}
							$status .= '<th style="border:1px solid #888;text-align:center;color:#00aa00; font-size:12px;width:40px;">'.$dayStatus.'</th>';
							

							$present++;
						}
						else{
							$attend_status = false;
							$inData .= '<td style="border:1px solid #888;text-align:center;font-size:12px;width:40px;">--:--</td>';
							$lunchInData .= '<td style="border:1px solid #888;text-align:center;font-size:12px;width:40px;">--:--</td>';
							$lunchOutData .= '<td style="border:1px solid #888;text-align:center;font-size:12px;width:40px;">--:--</td>';
							$outData .= '<td style="border:1px solid #888;text-align:center;font-size:12px;width:40px;">--:--</td>';
							$workHrs .= '<td style="border:1px solid #888;text-align:center;font-size:12px;width:40px;">--:--</td>';
							$otData .= '<td style="border:1px solid #888;text-align:center;font-size:12px;width:40px;">--:--</td>';
							$dayStatus = 'WO';
							if ($day != 'Wed') {$dayStatus = 'A';$absent++;}
							$status .= '<th style="border:1px solid #888;text-align:center;color:#cc0000;font-size:12px;width:40px;">'.$dayStatus.'</th>';
							
						}
					}

					$inData .= '</tr>';
					$outData .= '</tr>';
					$lunchInData .= '</tr>';
					$lunchOutData .= '</tr>';
					$workHrs .= '</tr>';
					$otData .= '</tr>';
					$status .= '</tr>';

					$empTable = '<table class="table-bordered" style="border:1px solid #888;margin-bottom:10px;">';
					$empTable .= '<tr style="background:#eeeeee;">';
					//$empTable .= '<th style="border:1px solid #888;font-size:12px;">Empcode</th>';
					$empTable .= '<th style="border:1px solid #888;text-align:left;font-size:12px;" colspan="'.($lastDay - 15).'">' . $emp->emp_code . ' - ' . $emp->emp_name . '</th>';
					//$empTable .= '<th style="border:1px solid #888;font-size:12px;" colspan="2">Name</th>';
					//$empTable .= '<th style="border:1px solid #888;text-align:left;font-size:12px;" colspan="' . ($lastDay - 18) . '">' . $emp->emp_name . '</th>';
					$empTable .= '<th style="border:1px solid #888;color:#00aa00;font-size:12px;" colspan="3">Present : ' . $present . '</th>';
					$empTable .= '<th style="border:1px solid #888;color:#cc0000;font-size:12px;" colspan="3">Absent : ' . $absent . '</th>';
					$empTable .= '<th style="border:1px solid #888;font-size:12px;" colspan="2">LV : ' . $leave . '</th>';
					$empTable .= '<th style="border:1px solid #888;font-size:12px;" colspan="2">WO : ' . $wo . '</th>';
					$empTable .= '<th style="border:1px solid #888;font-size:12px;" colspan="3">WH : ' . s2hi($totalTWH) . '</th>';
					$empTable .= '<th style="border:1px solid #888;font-size:12px;" colspan="3">Total OT : ' . s2hi($totalOT) . '</th>';
					$empTable .= '</tr>';

					$empTable .= '<tr><td rowspan="2" style="border:1px solid #888;font-size:12px;text-align:center;">#</td>' . $theadDate . '</tr>';
					$empTable .= '<tr>' . $theadDay . '</tr>';
					$empTable .= $inData . $lunchInData . $lunchOutData . $outData . $workHrs . $otData . $status;
					$empTable .= '</table>';
					$response .= $empTable;
					if ($empCount == 4) {
						$pageData[] = $response;
						$response = '';
						$empCount = 1;
					} else {$empCount++;}
				}
			}
			$pageData[] = $response;
			//print_r($pageData);exit;
			if ($file_type == 'excel') {
				$xls_filename = 'monthlyAttendance.xls';

				header('Content-Type: application/vnd.ms-excel');
				header('Content-Disposition: attachment; filename=' . $xls_filename);
				header('Pragma: no-cache');
				header('Expires: 0');
				
				foreach ($pageData as $page) :
					echo $page;
				endforeach;
			} else {
				$htmlHeader = '<div class="table-wrapper">
									<table class="table txInvHead">
										<tr class="txRow">
											<td class="fs-17 text-left" style="letter-spacing: 1px;font-weight:bold;">' . $companyData->company_name . '</td>
											<td class="text-right pad-right-10"><b>Report Month : ' . date("F-Y", strtotime($postData['month'])) . '</td>
										</tr>
									</table>
								</div>';
				$htmlFooter = '<table style="border-top:1px solid #000;padding:3px;">
								<tr><td style="width:50%;text-align:left;">Printed On {DATE j-m-Y}</td><td style="width:50%;text-align:right;">Page No :- {PAGENO}</td></tr>
								</table>';

				// $mpdf = $this->m_pdf->load();
				
				$mpdf = new \Mpdf\Mpdf();
				$pdfFileName = 'monthlyAttendance.pdf';
				$stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
				$mpdf->WriteHTML($stylesheet, 1);
				$mpdf->SetDisplayMode('fullpage');
				$mpdf->SetProtection(array('print'));

				$mpdf->SetHTMLHeader($htmlHeader);
				$mpdf->SetHTMLFooter($htmlFooter);

				foreach ($pageData as $page) :
					$mpdf->AddPage('L', '', '', '', '', 5, 5, 17, 10, 5, 0, '', '', '', '', '', '', '', '', '', 'A4-L');
					$mpdf->WriteHTML($page);
				endforeach;
				$mpdf->Output($pdfFileName, 'I');
			}
		}
	}

	/*** Migrate Attendnace Data in Alog Summary Date Wise By JP @ 16.05.2023 ***/
	public function migrateAttendanceDateWise($dates,$biomatric_id="ALL"){
		set_time_limit(0);
		if(!empty($dates)):
			$i=0;
			$duration = explode('~',$dates);
			$biomatric_id = ($biomatric_id == "ALL") ? '' : $biomatric_id ;
			//$empData = $this->employee->getEmpListForReport(['biomatric_id'=>$biomatric_id]);
			$empData = $this->employee->getEmpList(['biomatric_id'=>$biomatric_id,'emp_role'=>'-1']);
			//print_r($empData);exit;
			$current_month  = date("m");
			$month  = date("m",strtotime($duration[0]));
			$year  = date("Y",strtotime($duration[0]));
			$FromDate = date("Y-m-d",strtotime($duration[0]));
			$ToDate  = date("Y-m-d",strtotime($duration[1]));			
			
			$empCount = 1;
			$begin = new DateTime($FromDate);
			$end = new DateTime($ToDate);
			$end = $end->modify( '+1 day' ); 
			
			$interval = new DateInterval('P1D');
			$dateRange = new DatePeriod($begin, $interval ,$end);
			//print_r($dateRange);exit;
			$postData = ['dateRange'=>$dateRange,'empData'=>$empData];
			$result = $this->biometric->saveAlogSummaryData($postData);
			
			print_r($result);exit;
		else:
			echo "Something hoes Wrong...!";
		endif;
	}
	
	/*******************************************************
			New Attendance Reports By JP@06.06.2023
	*******************************************************/
	
	/*** ALL New Attendance Summary Report By JP @ 08.06.2023 AUTO SHIFT ***/
	public function viewAttendanceLog(){
	    $this->data['headData']->pageTitle = "HR Report / Attendance Log";
		$this->data['empList'] = $this->employee->getEmployeeList('emp_code');
		$this->data['deptRows'] = $this->department->getDepartmentList();
		$this->load->view($this->attendanceLog, $this->data);
	}
	
	/*** ALL New Attendance Summary Report By JP @ 08.06.2023  AUTO SHIFT ***/
	public function getAttendanceLogAll($dates,$dept_id='',$biomatric_id="ALL",$file_type = 'excel',$punch_status=""){
	    set_time_limit(0);
		if(!empty($dates)){
		    if($file_type == 'ALL'){$file_type='excel';}
		    if($dept_id == 'ALL'){$dept_id='';}
			$duration = explode('~',$dates);
			$biomatric_id = ($biomatric_id == "ALL") ? '' : $biomatric_id ;
			
			
			$companyData = $this->attendance->getCompanyInfo();
			$current_month  = date("m");
			$FromDate = date("Y-m-d",strtotime($duration[0]));
			$ToDate  = date("Y-m-d",strtotime($duration[1]));			
			
			$begin = new DateTime($FromDate);
			$end = new DateTime($ToDate);
			$end = $end->modify( '+1 day' ); 
			
			$interval = new DateInterval('P1D');
			$dateRange = new DatePeriod($begin, $interval ,$end);		
			
			$totalEmp=0;$presentEmp=0;$lateEmp=0;$absentEmp=0;$onleave=0;
			$logData = Array();
			$empList = $this->employee->getEmpListForAttendance(['biomatric_id'=>$biomatric_id,'dept_id'=>$dept_id,'to_date'=>$duration[1]]);
			if(!empty($empList))
			{
				$totalEmp = count($empList);
				foreach($empList as $emp)
				{
					$empAttendanceLog = $this->biometric->getAttendanceLogsAll(['from_date'=>$duration[0],'to_date'=>$duration[1],'emp_code'=>$emp->emp_code,'dept_id'=>$dept_id]);
					$empLogs = [];$empDateLog=[];$tdCount=[];
					
					foreach($empAttendanceLog as $row){$empLogs[] = (Array) $row;}
					$oe=0;$reportData=[];$pc=0;$i=0;$punchesTd='';$empKey='';
					$prevDateKey='';$shift_name = '';$shift_start='';$shift_end='';$ru_in='';$rd_in='';$ru_out='';$rd_out='';$addM=0;$diff=0;$minusM=0;
					
					foreach($dateRange as $date)
					{
						$currentDay = $date->format("D");
						$currentDate = $date->format("d-m-Y");
						$dateKey = $date->format("dmy");
						$empPunches = Array();$empDayPunch = Array();
						$dateArr = array_keys(array_combine(array_keys($empLogs), array_column($empLogs, 'attendance_date')),$currentDate);
						$lunch_time='';$tstime='';$wh=0;$lunch=0;$ex_hrs=0;$ot=0;$total_hrs=0;$pc=0;$rmFlag=true;
						$status = '';$empDateLog[$dateKey]['empDayPunch']=Array();
						$prevPunchCount = (isset($empDateLog[$prevDateKey]['empDayPunch'])) ? count($empDateLog[$prevDateKey]['empDayPunch']) : 0;
						if(!empty($dateArr))
						{
							foreach($dateArr as $key){ $empPunches[] = $empLogs[$key];}
							foreach($empPunches as $row)
							{
								$punchTime = formatDate($row['punch_date'],'d-m-Y H:i:s');
								if($prevDateKey != $dateKey)
								{
									if(($oe % 2 != 0) AND $prevPunchCount > 0)
									{
									    $startPunchHrs = intval(date('H',strtotime($empDateLog[$prevDateKey]['empDayPunch'][0])));
									    $startPunchMnt = intval(date('i',strtotime($empDateLog[$prevDateKey]['empDayPunch'][0])));
									    $startTimeMnt = (($startPunchHrs * 60) + $startPunchMnt);
									    if($startTimeMnt <= 930)
    									{
    										$empDateLog[$prevDateKey]['empDayPunch'][$prevPunchCount] = $punchTime;
    										$rmFlag=false;
    									}
    									else
    									{
    									    $oe=0;
    										$shiftData = $this->biometric->getNearestShift(['allowed_shift'=>$emp->allowed_shift,'min_punch'=>$punchTime,'emp_category'=>$row['emp_category']]);
    										
    										if(!empty($shiftData->shift_name))
    										{
    											$shift_name = $shiftData->shift_name;
    											$lunch_time = $shiftData->total_lunch_time;
    											$tstime = $shiftData->total_shift_time;
    											$shift_start = $shiftData->shift_start;
    											$shift_end = $shiftData->shift_end;
    											$ru_in = $shiftData->ru_in_time;
    											$rd_in = $shiftData->rd_in_time;
    											$ru_out = $shiftData->ru_out_time;
    											$rd_out = $shiftData->rd_out_time;
    											
												$actual_in = his2s(formatDate($punchTime,'H:i:s'));
    											$shiftStartSecond = his2s($shiftData->shift_start);
    											if(!empty($ru_in))
    											{
        											if($actual_in < $shiftStartSecond){
        											    $diff = $shiftStartSecond - $actual_in;
        											    if(($diff/60) <= $ru_in){
        											        $punchTime = date('d-m-Y H:i:s',strtotime($punchTime.' +'.$diff.' seconds'));
        											    }
        											}
    											}
    											if(!empty($rd_in))
    											{
        											if($actual_in > $shiftStartSecond){
        											    $diff = $actual_in - $shiftStartSecond;
        											    if(($diff/60) <= $rd_in){
        											        $punchTime = date('d-m-Y H:i:s',strtotime($punchTime.' -'.$diff.' seconds'));
        											    }
        											}
    											}
    										}
    									}
								    }
									else
									{
										$oe=0;
										$shiftData = $this->biometric->getNearestShift(['allowed_shift'=>$emp->allowed_shift,'min_punch'=>$punchTime,'emp_category'=>$row['emp_category']]);
										
										if(!empty($shiftData->shift_name))
										{
											$shift_name = $shiftData->shift_name;
											$lunch_time = $shiftData->total_lunch_time;
											$tstime = $shiftData->total_shift_time;
											$shift_start = $shiftData->shift_start;
											$shift_end = $shiftData->shift_end;
											$ru_in = $shiftData->ru_in_time;
											$rd_in = $shiftData->rd_in_time;
											$ru_out = $shiftData->ru_out_time;
											$rd_out = $shiftData->rd_out_time;
											
											$actual_in = his2s(formatDate($punchTime,'H:i:s'));
											$shiftStartSecond = his2s($shiftData->shift_start);
											if(!empty($ru_in))
											{
												if($actual_in < $shiftStartSecond){
													$diff = $shiftStartSecond - $actual_in;
													if(($diff/60) <= $ru_in){
														$punchTime = date('d-m-Y H:i:s',strtotime($punchTime.' +'.$diff.' seconds'));
													}
												}
											}
											if(!empty($rd_in))
											{
												if($actual_in > $shiftStartSecond){
													$diff = $actual_in - $shiftStartSecond;
													if(($diff/60) <= $rd_in){
														$punchTime = date('d-m-Y H:i:s',strtotime($punchTime.' -'.$diff.' seconds'));
													}
												}
											}
										}
									}
								}
								if($rmFlag){$empDayPunch[] = $punchTime;}
								
								$prevDateKey=$dateKey;$rmFlag=true;$oe++;
							}
						}
						
						$empDateLog[$dateKey]['status'] = $status;
						$empDateLog[$dateKey]['emp_id'] = $emp->id;
						$empDateLog[$dateKey]['emp_code'] = $emp->emp_code;
						$empDateLog[$dateKey]['emp_name'] = $emp->emp_name;
						$empDateLog[$dateKey]['dept_name'] = $emp->dept_name;
						$empDateLog[$dateKey]['attendance_day'] = $currentDay;
						$empDateLog[$dateKey]['attendance_date'] = $currentDate;
						$empDateLog[$dateKey]['shift_name'] = $shift_name;
						$empDateLog[$dateKey]['lunch_time'] = $lunch_time;
						$empDateLog[$dateKey]['tstime'] = $tstime;
						$empDateLog[$dateKey]['wh'] = $wh;
						$empDateLog[$dateKey]['lunch'] = $lunch;
						$empDateLog[$dateKey]['ex_hrs'] = $ex_hrs;
						$empDateLog[$dateKey]['ot'] = $ot;
						$empDateLog[$dateKey]['total_hrs'] = $total_hrs;
						$empDateLog[$dateKey]['empDayPunch'] = $empDayPunch;
						$empDateLog[$dateKey]['week_off'] = $emp->week_off;
						
						$empDateLog[$dateKey]['shift_start'] = $shift_start;
						$empDateLog[$dateKey]['shift_end'] = $shift_end;
						$empDateLog[$dateKey]['ru_in'] = $ru_in;
						$empDateLog[$dateKey]['rd_in'] = $rd_in;
						$empDateLog[$dateKey]['ru_out'] = $ru_out;
						$empDateLog[$dateKey]['rd_out'] = $rd_out;
						$i++;
					}
					if(!empty($empDateLog)){$logData[] = $empDateLog;}
				}
			}
			
			
			$tdFontSize= ($file_type != 'view') ? 'font-size:12px;' : 'color:#000;font-size:14px;' ;
			$oe=0;$empTable='';
			//$maxPunches = ( strpos( $_SERVER['REQUEST_URI'], 'getAllPunches' ) !== false) ? 7 : 6;
			$maxPunches = 8;
			
			if(!empty($logData))
			{
				foreach($logData as $dateRow)
				{//print_r($dateRow);exit;
					foreach($dateRow as $row)
					{
						$lunch_time = (!empty($row['lunch_time'])) ? time2his($row['lunch_time'],'S') : 0;$tstime = (!empty($row['tstime'])) ? time2his($row['tstime'],'S') : 0;
						$punchesTd='';$pc=0;$empPunches=[];$t=1;$wph = Array();$idx=0;$stay_time=0;$twh = 0;$wh=0;$ot=0;$xtime='';$status='';$ps='';
						//if((count($row['empDayPunch']) % 2) != 0){$status='Mr';}else{$status=$row['status'];}
						$punchCount = count($row['empDayPunch']);
						$showPunch = true;
						if($punch_status == 'M' AND ($punchCount % 2) == 0){$showPunch = false;}
						if($punch_status == 'A' AND $punchCount > 0){$showPunch = false;}
						if($showPunch)
						{
							if($punchCount > 0)
							{
								$status = 'P';$presentEmp++;
								if($row['attendance_day'] == $row['week_off']){$status = 'PWO';}
								else{ if(($punchCount % 2) != 0){$status = 'M';} }
							}
							else
							{
								if($row['attendance_day'] == $row['week_off']){$status = 'WO';}
								else
								{
								    $leaveData = $this->leave->checkOnleaveByDate(['emp_id'=>$row['emp_id'],'attendance_date'=>$row['attendance_date']]);
								    
								    if(!empty($leaveData)){$status = 'L';$onleave++;}
								    else{$status = 'A';$absentEmp++;}
								    
								}
							}
							
							// Trim OUT Punch as per Shift Configuration
							if($punchCount > 1)
							{
								$lastPunchTime = $row['empDayPunch'][$punchCount-1];
								$actual_out = his2s(formatDate($lastPunchTime,'H:i:s'));
								$shiftEndSecond = (!empty($row['shift_end'])) ? his2s($row['shift_end']) : '00:00:00';
								/*$shiftEndSecond = '00:00:00';
								if(!empty($row['shift_end'])){
								    $shiftEndSecond = his2s($row['shift_end']); 
								}*/
								if(!empty($row['ru_out']))
								{
									if($actual_out < $shiftEndSecond){
										$diff = $shiftEndSecond - $actual_out;
										if(($diff/60) <= $row['ru_out']){
											$row['empDayPunch'][$punchCount-1] = date('d-m-Y H:i:s',strtotime($lastPunchTime.' +'.$diff.' seconds'));
										}
									}
								}
								if(!empty($row['rd_out']))
								{
									if($actual_out > $shiftEndSecond){
										$diff = $actual_out - $shiftEndSecond;
										if(($diff/60) <= $row['rd_out']){
											$row['empDayPunch'][$punchCount-1] = date('d-m-Y H:i:s',strtotime($lastPunchTime.' -'.$diff.' seconds'));
										}
									}
								}
							}
							
							foreach($row['empDayPunch'] as $pnch)
							{
								$bg = '';//($oe % 2 == 0) ? 'background:#EEEEEE;' : 'background:#FFFFFF;' ;
								$punchesTd .= '<td style="text-align:center;width:50px;'.$bg.'">'.date('H:i:s',strtotime($pnch)).'</td>';
								$oe++;$pc++;
								
								// Count Total Time [1-2,3-4,5-6.....]
								$wph[$idx][]=strtotime($pnch);
								if($t%2 == 0){$stay_time += floatVal($wph[$idx][1]) - floatVal($wph[$idx][0]);$idx++;}
								$t++;
							}
							$twh = $stay_time;
							$wh = $twh - $lunch_time;
							$ot = ($twh > $tstime) ? ($twh - $tstime) : 0;
							$wh = $twh - $ot;
							
							
							$empTable .= '<tr>';
								$empTable .= '<td style="text-align:center;'.$tdFontSize.'">'.$row['emp_code'].'</td>';
								$empTable .= '<td style="text-align:left;'.$tdFontSize.'">'.$row['emp_name'].'</td>';
								$empTable .= '<td style="'.$tdFontSize.'">'.$row['dept_name'].'</td>';
								$empTable .= '<td style="'.$tdFontSize.'">'.$row['shift_name'].'</td>';
								$empTable .= '<td style="text-align:center;'.$tdFontSize.'">'.$row['attendance_day'].'</td>';
								$empTable .= '<td style="text-align:center;'.$tdFontSize.'">'.$row['attendance_date'].'</td>';
								$empTable .= '<td style="text-align:center;'.$tdFontSize.'">'.$status.'</td>';
								$empTable .= '<td style="text-align:center;'.$tdFontSize.'">'.formatSeconds(abs($wh),'H:i').'</td>';
								$empTable .= '<td style="text-align:center;'.$tdFontSize.'">'.formatSeconds(abs($lunch_time),'H:i').'</td>';
								$empTable .= '<td style="text-align:center;'.$tdFontSize.'">'.$row['ex_hrs'].'</td>';
								$empTable .= '<td style="text-align:center;'.$tdFontSize.'">'.formatSeconds(abs($ot),'H:i').'</td>';
								$empTable .= '<td style="text-align:center;'.$tdFontSize.'">'.formatSeconds(abs($twh),'H:i').'</td>';
								
								$empTable .= $punchesTd;
								if($punchCount<$maxPunches)
								{
									for($x=$pc;$x<$maxPunches;$x++){$empTable .='<td style="width:50px;"></td>';}
								}
								
								if(!empty($punch_status))
								{
									$empTable .= '<td class="text-center"><a href="#" class="float-right manualAttendance btn btn-sm btn-success" data-button="close" data-empid="'.$row['emp_id'].'" data-adate="'.date('Y-m-d',strtotime($row['attendance_date'])).'" data-button="both" data-modal_id="modal-lg" data-function="addManualAttendance" data-form_title="Add Manual Attendance"> View ('.$punchCount.')</a></td>';
								}
							$empTable .= '</tr>';
						}
					}
				}
			}
			
			
			$response = '<table class="table-bordered itemList" border="1" repeat_header="1">';
				$response .= '<thead>
						<tr style="background:#eee;">
							<th style="width:80px;">Emp Code</th>
							<th>Employee</th>
							<th>Department</th>
							<th>Shift</th>
							<th>Day</th>
							<th>Punch Date</th>
							<th>Status</th>
							<th>WH</th>
							<th>Lunch</th>
							<th>Ex.Hrs</th>
							<th>OT</th>
							<th>TWH</th>
							<th colspan="'.$maxPunches.'">All Pucnhes</th>
						</tr></thead><tbody>'.$empTable.'</tbody></table>';
			//echo $response;exit;
			if($file_type == 'excel')
			{
				$xls_filename = 'monthlyAttendance.xls';
				
				header('Content-Type: application/vnd.ms-excel');
				header('Content-Disposition: attachment; filename='.$xls_filename);
				header('Pragma: no-cache');
				header('Expires: 0');
				
				echo $response;
			}
			elseif($file_type == 'pdf')
			{
				$htmlHeader = '<div class="table-wrapper">
									<table class="table txInvHead">
										<tr class="txRow">
											<td class="fs-17 text-left" style="letter-spacing: 1px;font-weight:bold;">'.$companyData->company_name.'</td>
											<td class="text-right pad-right-10"><b>Report Period : '.date("d.m.Y",strtotime($duration[0]).'-'.date("d.m.Y",strtotime($duration[1]))).'</td>
										</tr>
									</table>
								</div>';
				$htmlFooter = '<table style="border-top:1px solid #000;padding:3px;">
								<tr><td style="width:50%;text-align:left;">Printed On {DATE j-m-Y}</td><td style="width:50%;text-align:right;">Page No :- {PAGENO}</td></tr>
								</table>';
				
				$mpdf = new \Mpdf\Mpdf();
				$pdfFileName='attendanceSummary.pdf';
				$stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
				$mpdf->WriteHTML($stylesheet,1);
				$mpdf->SetDisplayMode('fullpage');
				//$mpdf->SetProtection(array('print'));
				
				$mpdf->SetHTMLHeader($htmlHeader);
				$mpdf->SetHTMLFooter($htmlFooter);
				
				$mpdf->AddPage('L','','','','',5,5,17,10,5,0,'','','','','','','','','','A4-L');
				$mpdf->WriteHTML($response);
				$mpdf->Output($pdfFileName,'I');
			}
			else{return ['empTable'=>$empTable,"totalEmp"=>$totalEmp,"present"=>$presentEmp,"late"=>$lateEmp,"absent"=>$absentEmp,"onleave"=>$onleave];}
		}
	}
	
	// Get Employee List by Department Id
    public function getEmpListByDept(){
        
        $postData = $this->input->post();
        
        $empList = $this->employee->getEmpListByDept($postData);
        
        $empOptions = '<option value="ALL">ALL</option>';
        if(!empty($empList))
        {
            foreach($empList as $row)
            {
                if(!empty($row->biomatric_id)){$empOptions .='<option value="'.$row->biomatric_id.'">['.$row->emp_code.'] '.$row->emp_name.'</option>';}
            }
        }
        
        $this->printJson(['status'=>1,'msg'=>'Success','empOptions'=>$empOptions]);
    }
	
		// Get Attendance Summary Created By JP@19.07.2023 (Used In Attendance Dashboard)
	public function getAttendanceSummary($report_date=""){
		
		set_time_limit(0);
		$postData = Array();
		if(!empty($this->input->post()))
		{
			$postData = $this->input->post();
			$report_date = $this->input->post('report_date');
		}
		$postData['report_date'] = date('Y-m-d',strtotime($report_date));
		$dept_name = '';
		if(!empty($postData['report_date']))
		{
			$deptData = $this->department->getDeptListWithEmpCount();$tbody = "";$totalEmp=0;$totalP=0;$totalPL=0;$totalL=0;$totalA=0;$i=0;
			if(!empty($deptData))
			{
				foreach($deptData as $dept)
				{
					$postData['dept_id']=$dept->id;
					$mpData = $this->biometric->getAttendanceSummary($postData);
					//print_r($this->db->last_query());exit;
					$presentEmp=0;$absentEmp=0;$lateEmp=0;$onLeave=0;$t_emp=0;
					if(!empty($mpData))
					{
						foreach($mpData as $row):
							$empPunches = $row->punch_date;$status= 'A';$allPunches = "";	
							if(!empty($empPunches))
							{
								$empPunches = explode(',',$empPunches);
								$sortType = ($row->shift_type == 1) ? 'ASC' : 'ASC';
								$empPunches = sortDates($empPunches,$sortType);
								
								$ap = Array();
								foreach($empPunches as $p){$ap[] = date("H:i:s",strtotime($p));}
								$allPunches = implode(', ',$ap);
								$status= 'P';
								if(strtotime($row->shift_start) < strtotime($empPunches[0])){$lateEmp++;$status= 'P (L)';}else{$presentEmp++;}
							}
							else{$status= 'A';$absentEmp++;}
							$t_emp++;
						endforeach;
					}
					$bgCls = ($i%2 == 0) ? 'bg-light' : '';
					$linkURL = 'reports/attendanceReport/viewAttendanceLog/'.$postData['report_date'].'~'.$postData['report_date'].'/'.$dept->id;
					/*$tbody .='<tr class="text-center '.$bgCls.'">
									<th class="text-left">'.$dept->dept_name.'</th>
									<th><a href="'.base_url($linkURL).'" target="_blank">'.$t_emp.'</a></th>
									<th><a href="'.base_url($linkURL.'/P').'" target="_blank">'.$presentEmp.'</a></th>
									<th><a href="'.base_url($linkURL.'/LT').'" target="_blank">'.$lateEmp.'</a></th>
									<th><a href="'.base_url($linkURL.'/L').'" target="_blank">'.$onLeave.'</a></th>
									<th><a href="'.base_url($linkURL.'/A').'" target="_blank">'.$absentEmp.'</a></th>
								</tr>';*/
					$tbody .='<tr class="text-center '.$bgCls.'">
									<th class="text-left">'.$dept->dept_name.'</th>
									<th>'.$t_emp.'</th>
									<th>'.$presentEmp.'</th>
									<th>'.$lateEmp.'</th>
									<th>'.$onLeave.'</th>
									<th>'.$absentEmp.'</th>
								</tr>';
					$totalEmp += $t_emp;$totalP += $presentEmp;$totalPL += $lateEmp;$totalL += $onLeave;$totalA += $absentEmp;$i++;
				}
				$thead ='<tr class="bg-secondary1 text-center">
							<th class="text-left" rowspan="2">Department</th>
							<th style="width:10%;" class="bg-primary text-white">'.$totalEmp.'</th>
							<th style="width:10%;" class="bg-success text-white">'.$totalP.'</th>
							<th style="width:10%;" class="bg-warning text-white">'.$totalPL.'</th>
							<th style="width:10%;" class="bg-info text-white">'.$totalL.'</th>
							<th style="width:10%;" class="bg-danger text-white">'.$totalA.'</th>
						</tr>';
				$thead .='<tr class="bg-secondary1 text-center">
							<th style="width:10%;">Total</th>
							<th style="width:10%;">Present</th>
							<th style="width:10%;">Late</th>
							<th style="width:10%;">On Leave</th>
							<th style="width:10%;">Absent</th>
						</tr>';
				$this->printJson(['status'=>1,"totalEmp"=>$totalEmp,"present"=>$totalP,"late"=>$totalPL,"onleave"=>$totalL,"absent"=>$totalA,'tbody'=>$tbody,'thead'=>$thead]);
			}
			else
			{
				$this->printJson(['status'=>1,"totalEmp"=>0,"present"=>0,"late"=>0,"absent"=>0,'tbody'=>""]);
			}
		}
	}
	
    // employee attendance
	public function mismatchPunchV2(){
		$this->data['pageHeader'] = 'EMPLOYEE ATTENDANCE';
		$this->data['deptList'] = $this->department->getDepartmentList();
		$this->data['empList'] = $this->employee->getEmployeeList('emp_code');
		$this->load->view("report/hr_report/mismatch_punch_v2",$this->data);
	}

	// Get Single Employee Wise Punches 
	public function getEmployeePunches($report_date="",$punch_status=""){
		set_time_limit(0);
		$postData = Array();
		if(!empty($this->input->post()))
		{
			$dept_id = $this->input->post('dept_id');
			$biomatric_id = $this->input->post('biomatric_id');
			$from_date = $this->input->post('from_date');
			$to_date = $this->input->post('to_date');
		}
		$postData['from_date'] = date('Y-m-d',strtotime($from_date));
		$postData['to_date'] = date('Y-m-d',strtotime($to_date));
		
		$dept_name = '';
		if(!empty($postData['from_date']) && !empty($postData['to_date'])){
			$empAttendanceLog = $this->biometric->getDateWiseSummaryV2(['from_date'=>$postData['from_date'],'to_date'=>$postData['to_date'],'emp_code'=>$biomatric_id,'dept_id'=>$dept_id]);

			$html = "";
			foreach($empAttendanceLog as $row):
				$allPunches =  ''; $mcls = '';
				$empPunches = explode(',',$row->punch_date);
				$sortType = ($row->shift_type == 1) ? 'ASC' : 'ASC';
				$empPunches = sortDates($empPunches,$sortType);
				$ap = Array();
				foreach($empPunches as $p){$ap[] = date("H:i:s",strtotime($p));}
				$punch_count = count($ap);
				
				$mcls = (($punch_count % 2 != 0)) ? 'text-danger' : '';
				$allPunches = implode(', ',$ap);
				$html .= '<tr>
					<td>'.$row->emp_code.'</td>
					<td>'.$row->emp_name.'</td>
					<td>'.$row->dept_name.'</td>
					<td>'.date("d-m-Y",strtotime($row->attendance_date)).'</td>
					<td class="text-left '.$mcls.'">'.$allPunches.'</td>
					<td>
						<a href="#" class="float-right setAutoShiftPunch btn btn-sm btn-danger ml-2" data-emp_id="'.$row->emp_id.'" data-emp_code="'.$row->emp_code.'" data-shift_start="'.$row->shift_start.'" data-adate="'.date("Y-m-d",strtotime($row->attendance_date)).'" > Set Auto Punch </a>
						<a href="#" class="float-right manualAttendance btn btn-sm btn-success" data-button="close" data-empid="'.$row->emp_id.'" data-adate="'.date("Y-m-d",strtotime($row->attendance_date)).'" data-button="both" data-modal_id="modal-lg" data-function="addManualAttendance" data-form_title="Add Manual Attendance"> View Punch </a>
					</td>
				</tr>';
			endforeach;

			$this->printJson(['status'=>1,'tbody'=>$html]);
		}
	}
	
	public function getEmployeeList(){
	    $data = $this->input->post();
	    $empList = $this->employee->getEmpListV1($data); 
	    
	    $option = '<option value=""> Select Employee </option>';
	    foreach($empList as $row):
            if(!empty($row->biomatric_id)):
                $option .= '<option value="'.$row->biomatric_id.'">['.$row->emp_code.'] '.$row->emp_name.'</option>';
            endif;
        endforeach;
        
        $this->printJson(['status'=>1,'option'=>$option]);
	}
	
	public function getDeptWiseEmpList(){
	    $data = $this->input->post();
	    $empList = $this->employee->getEmpListForReport(['attendance_type'=>1, 'emp_dept_id'=>$data['dept_id']]);
	    $options='';
		if($this->loginId == -1 OR $this->loginId == 1){ $options = '<option value="ALL">ALL Employee</option>'; }
		foreach($empList as $row):
			if(!empty($row->biomatric_id)):
				$options .= '<option value="'.$row->biomatric_id.'">['.$row->emp_code.'] '.$row->emp_name.'</option>';
			endif;
		endforeach;       
        $this->printJson(['status'=>1,'options'=>$options]);
	}
}
?>