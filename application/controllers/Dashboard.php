<?php
class Dashboard extends MY_Controller{

	public function __construct()	{
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "Dashboard";
		$this->data['headData']->controller = "dashboard";
	}
	
    public function index(){
		$this->data['widgetPermission'] = $this->dashboard->getDashboardPermissions();
		$widget_class = (!empty($this->data['widgetPermission']->widget_class)) ? explode(',',$this->data['widgetPermission']->widget_class) : [];
		$this->data['poCount'] = $this->purchaseOrder->getPendingPoCount();
		$this->data['poData'] = (in_array('DP',$widget_class)) ? $this->dashboard->getDuePurchaseData() : [];
		$this->data['todayBirthdayList'] = (in_array('TBL',$widget_class)) ? $this->employee->getEmpTodayBirthdayList() : [];
		$this->data['jobList'] = (in_array('JBT',$widget_class)) ? $this->jobcard->getJobcardList() : [];
        $this->load->view('dashboard',$this->data);
    }
	
	public function getDailyAttendance(){
		$data = $this->input->post();
		$todayStats = $this->attendance->getAttendanceStatsByDate(formatDate($data['report_date'],'Y-m-d'));
		$i=1;$tBody='';
		if(!empty($todayStats['empInfo']))
		{
			foreach($todayStats['empInfo'] as $row)
			{
				$pnch = explode(',',$row->punch_time);
				if(!empty($pnch)){if($pnch[0] > $row->shiftStart){$row->attend_status = "Late Arrived";}}
				$statusCls = 'text-dark';$rowBg= '';
				if($row->attend_status == "Absent"){$statusCls = 'text-danger';}
				if($row->attend_status == "Late Arrived"){$statusCls = 'text-warning';}
				if($row->attend_status == "Week Off" OR $row->attend_status == "Holiday"){$rowBg = 'background:#efff0033';}
				$tBody .= '<tr style="'.$rowBg.'">';
					$tBody .= '<td class="text-center">'.$row->emp_code.'</td>';
					$tBody .= '<td>'.$row->emp_name.'</td>';
					$tBody .= '<td>'.$row->name.'</td>';
					$tBody .= '<td>'.$row->shift_name.'</td>';
					$tBody .= '<td>'.$row->title.'</td>';
					$tBody .= '<td>'.$row->category.'</td>';
					$tBody .= '<th class="'.$statusCls.'">'.$row->attend_status.'</th>';
					$tBody .= '<td class="text-center">'.$row->punch_time.'</td>';
				$tBody .= '</tr>';
			}
		}
		$this->printJson(['status'=>1,"totalEmp"=>$todayStats['totalEmp'],"present"=>$todayStats['present'],"late"=>$todayStats['late'],"absent"=>$todayStats['absent'],'tbody'=>$tBody]);
	}

    public function syncDeviceData(){
		$this->printJson($this->biometric->syncDeviceData());
    }
    
    public function generateBarcode(){
		$this->load->view('generate_barcode',$this->data);
	}

	public function getBarcode($jsonData=""){
		$data = (Array) decodeURL($jsonData);
		$pdfData='';
		if($data['type'] == "heat_barcode" || $data['type'] == "combine_barcode"){
			$pdfData .= '<table class="table text-center">
							<tr><td><b>HEAT NUMBER</b></td></tr>
							<tr><td><barcode code="'.$data['heat_no'].'" type="C128B" height="0.8" /></td></tr>
							<tr><td>'.$data['heat_no'].'</td></tr>
			 			</table>';
		}
		if($data['type'] == "part_barcode" || $data['type'] == "combine_barcode"){
			$pdfData .= '<table class="table text-center">
							<tr><td><b>PART NUMBER</b></td></tr>
							<tr><td><barcode code="'.$data['part_no'].'" type="C128B" height="0.8" /></td></tr>
							<tr><td>'.$data['part_no'].'</td></tr>
			 			</table>';
		}
		$mpdf = new \Mpdf\Mpdf(($data['type'] == "combine_barcode") ? ['format' => [75, 50]] : ['format' => [75, 30]]);
		$pdfFileName = base_url('assets/uploads/dashboard_barcode/'.$data['type'].'.pdf');
		$stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
		$mpdf->WriteHTML($stylesheet,1);
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->SetProtection(array('print'));
		$mpdf->AddPage('P','','','','',	3,3,3,3,3,3);
		$mpdf->WriteHTML($pdfData);
		$mpdf->Output($pdfFileName,'I');
	}
	
		public function showChartBaseOnCDate($report_date="15-01-2024"){

        set_time_limit(0);
        $postData = Array();
        if(!empty($this->input->post()))
        {
            $postData = $this->input->post();
            $report_date = $this->input->post('currentDate');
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

                    $totalEmp += $t_emp;$totalP += $presentEmp;$totalPL += $lateEmp;$totalL += $onLeave;$totalA += $absentEmp;$i++;
                }

                $this->printJson(['status'=>1,"totalEmp"=>$totalEmp,"present"=>$totalP,"late"=>$totalPL,"onleave"=>$totalL,"absent"=>$totalA]);
            }
            else
            {
                $this->printJson(['status'=>1,"totalEmp"=>0,"present"=>0,"late"=>0,"absent"=>0,'tbody'=>""]);
            }
        }
    }

    public function trackJobCardById()
    {
        $postData = $this->input->post();
        $id = $postData['id'];

        $html = '<h4 class="card-title" style="font-size:2rem;text-align:center;color:#A90000;">Sorry...!<br> No Data Found...!</h4>';

        $jobCardData = $this->jobcard->getJobcard($id);

        if (!empty($jobCardData)) {
            $html = '<h4 class="card-title" style="font-size:1rem;">
                            ' . $jobCardData->product_id . ' ' . $jobCardData->product_name . '<br>
                            <small style="color: #a1aab2;"><i class="fas fa-clock"></i> ' . formatDate($jobCardData->job_date) . ' | #' . $jobCardData->product_id . '  ' . $jobCardData->product_name . '</small>
                        </h4>';
        }
        $prodData = '';
        $okQty = $jobCardData->total_ok_qty - $jobCardData->total_rej_qty;
        $pendingQty = $jobCardData->qty - $okQty;

        $prodData .= '	<div class="row" style="width:100%;">
                                <span class="badge badge-primary font-bold col-md-4">Job Qty<br>' . floatVal($jobCardData->qty) . '</span>
                                <span class="badge badge-danger font-bold col-md-4">Pending Qty<br>' . floatVal($pendingQty) . '</span>
                                <span class="badge badge-warning text-white font-bold col-md-4">Finish Qty<br>' . floatVal($okQty) . '</span>
                            </div>';



        $jobData = $this->jobcard->trackJobCardById($postData);

        if (!empty($jobData)) {

            foreach ($jobData as $row) {
                $prodQty = $row->fq + $row->rq;
                $pendingQty = $row->oq - $prodQty;
                $workDone = 0;
                if (!empty($row->oq) and $row->oq > 0) {
                    $workDone = round((($prodQty * 100) / $row->oq), 2);
                }
                $prodData .= '<div class="steamline">
                                    <div class="sl-item">
                                        <div class="sl-left bg-success">' . $workDone . '%</div>
                                        <div class="sl-right">
                                            <div class="font-medium">' . $row->process_name . '</div>
                                            <div class="desc">
                                                <span class="badge badge-info font-bold">OQ : ' . floatVal($row->oq) . '</span>
                                                <span class="badge badge-success font-bold">FQ : ' . floatVal($row->fq) . '</span>
                                                <span class="badge badge-warning font-bold">RQ : ' . floatVal($row->rq) . '</span>
                                                <span class="badge badge-danger font-bold">PQ : ' . floatVal($pendingQty) . '</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>';
            }
        } else {
            $prodData .= '<br><h4 class="card-title" style="font-size:2rem;text-align:center;color:#A90000;">No Running<br>Production Found...!</h4>';
        }

        $html .= $prodData;
        $this->printJson(['html' => $html]);
    }
}
?>