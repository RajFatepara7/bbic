<?php
class Payroll extends MY_Controller
{
    private $indexPage = "hr/payroll/index";
    private $payrollForm = "hr/payroll/form";
    private $editEmpSalaryForm = "hr/payroll/edit_emp_salary_form";
    private $payrollView = "hr/payroll/view";
    private $payrollDataPage = "hr/payroll/payroll_data";
    private $attendanceForm = "hr/payroll/attendance_form";
	
	public function __construct(){
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "Payroll";
		$this->data['headData']->controller = "hr/payroll";
		$this->data['headData']->pageUrl = "hr/payroll";
	}
	
	public function index(){
        $this->data['tableHeader'] = getHrDtHeader('payroll');

        $start = new DateTime($this->startYearDate);
        $start->modify('first day of this month');
        $end = new DateTime($this->endYearDate);
        $end->modify('first day of next month');
        $interval = DateInterval::createFromDateString('1 month');
        $period = new DatePeriod($start, $interval, $end);
        $monthList = array();
        foreach ($period as $dt): $monthList[] = $dt->format("Y-m-t"); endforeach;

        $this->data['monthList'] = (object) $monthList;
        $this->data['categoryData'] = $this->category->getCategoryList();
        $this->load->view($this->indexPage,$this->data);
    }
	
	public function getDTRows(){
        $result = $this->payroll->getDTRows($this->input->post());
		$sendData = array();$i=1;
        foreach($result['data'] as $row):      
			$row->sr_no = $i++;
            $sendData[] = getPayrollData($row);
        endforeach;
        $result['data'] = $sendData;
        $this->printJson($result);
    }
	
    public function loadSalaryForm(){
        $start = new DateTime($this->startYearDate);
        $start->modify('first day of this month');
        $end = new DateTime($this->endYearDate);
        $end->modify('first day of next month');
        $interval = DateInterval::createFromDateString('1 month');
        $period = new DatePeriod($start, $interval, $end);
        $monthList = array();
        foreach ($period as $dt): $monthList[] = $dt->format("Y-m-t"); endforeach;

        $this->data['monthList'] = (object) $monthList;
        $this->data['deptRows'] = $this->department->getDepartmentList();
        $this->data['ctcFormat'] = $this->salaryStructure->getCtcFormats();
        $this->data['categoryData'] = $this->category->getCategoryList();
        $this->data['empList'] = $this->employee->getEmpListForPermission();
        $this->load->view($this->payrollForm,$this->data);
    }
    
    public function getPayrollData($month){
        $this->data['empData'] = $this->payroll->getPayrollData($month);
        $this->load->view($this->payrollDataPage,$this->data);
    }

    public function makeSalary(){
        $this->data['empData'] = $this->payroll->getEmpSalary();
        $this->load->view($this->payrollForm,$this->data);
    }
    
    public function save(){
        $data = $this->input->post(); 
        $errorMessage = array();
        if(empty($data['month']))
            $errorMessage['month'] = "Month is required.";

        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $data['created_by'] = $this->session->userdata('loginId');
            $this->printJson($this->payroll->save($data));
        endif;
    }

    public function edit($payroll_no){
        $start = new DateTime($this->startYearDate);
        $start->modify('first day of this month');
        $end = new DateTime($this->endYearDate);
        $end->modify('first day of next month');
        $interval = DateInterval::createFromDateString('1 month');
        $period = new DatePeriod($start, $interval, $end);
        $monthList = array();
        foreach ($period as $dt): $monthList[] = $dt->format("Y-m-t"); endforeach;

        $this->data['monthList'] = (object) $monthList;
        $this->data['deptRows'] = $this->department->getDepartmentList();
        $this->data['ctcFormat'] = $this->salaryStructure->getCtcFormats();
        $this->data['categoryData'] = $this->category->getCategoryList();
        
        $salaryData = $this->payroll->getPayrollData($payroll_no);
        $ctcFormat = $this->salaryStructure->getCtcFromat($salaryData[0]->format_id);
        $this->data['earningHeads'] = $this->salaryStructure->getSalaryHeadList(['type'=>1,'ids'=>$ctcFormat->eh_ids]);
        $this->data['deductionHeads'] = $this->salaryStructure->getSalaryHeadList(['type'=>-1,'ids'=>$ctcFormat->dh_ids]);
        $this->data['salaryData'] = $salaryData;
        //print_r($salaryData);exit;
        $this->load->view($this->payrollForm,$this->data);
    }

    public function delete(){
        $id = $this->input->post('id');
        if(empty($id)):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:
            $this->printJson($this->payroll->delete($id));
        endif;
    }

    public function savePayrollApproval(){
        $data = $this->input->post();
        $errorMessage = array();

        if(empty($data['format_id']))
            $errorMessage['format_id'] = "CTC Format is required.";
        if(empty($data['month']))
            $errorMessage['month'] = "Month is required.";
        if(empty($data['approved_emp_id']))
            $errorMessage['approved_emp_id'] = "Please select an employee for approval.";

        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $this->printJson($this->payroll->savePayrollApproval($data));
        endif;
    }

    public function printSalarySlip($payroll_no="",$emp_id=""){
        $salaryData = $this->payroll->getPayrollData($payroll_no,$emp_id);   
        $companyInfo = $this->masterModel->getCompanyInfo();

        $mpdf = new \Mpdf\Mpdf();
		$pdfFileName='salary-slip.pdf';
		$stylesheet = file_get_contents(base_url('assets/css/pdf_style.css?v='.time()));
        $mpdf->WriteHTML($stylesheet,1);
		$mpdf->SetDisplayMode('fullpage');
        $mpdf->AddPage('P','','','','',6,5,5,0,5,6,'','','','','','','','','','A4-P');

        $pdfData = "";$countData = count($salaryData);$i=0;
        foreach($salaryData as $row):
            $empEl = array();
            if($row->emp_category == 1):
                $elStartDate = ($this->startYearDate > $row->emp_joining_date)?$this->startYearDate:$row->emp_joining_date;
                $postData = ['emp_id'=>$row->emp_id,'start_date'=>date("Y-m-01",strtotime($row->month)),'end_date'=>date("Y-m-t",strtotime($row->month)),'elStartDate'=>$elStartDate];
                $empEl = $this->payroll->getEmployeeEarnLeave($postData);
            endif;

            $row->opening_el = (!empty($empEl->opening_el))?$empEl->opening_el:0;
            $row->allotted_el = (!empty($empEl->allotted_el))?$empEl->allotted_el:0;
            $row->used_el = (!empty($empEl->used_el))?$empEl->used_el:0;

            $row->earning_data = json_decode($row->earning_data,false);
            $row->deduction_data = json_decode($row->deduction_data,false);
            $row->loan_data = (!empty($row->loan_data))?json_decode($row->loan_data,false):array();
            $row->advance_data = (!empty($row->advance_data))?json_decode($row->advance_data,false):array();
            $this->data['salaryData'] = $row;
            $this->data['companyInfo'] = $companyInfo;

            //$this->data['slip_no'] = 1;
            /* $pdfData .= "<hr>";
            $this->data['slip_no'] = 2;
            $pdfData .= $this->load->view('hr/payroll/print_salary_slip',$this->data,true);  */

            $pdfData .= $this->load->view('hr/payroll/print_actual_salary_slip',$this->data,true); 

           /*  if(!empty($slip_type)): //Actual Slip
                $pdfData .= $this->load->view('hr/payroll/print_actual_salary_slip',$this->data,true); 
            else: // On Paper Slip
                $pdfData .= $this->load->view('hr/payroll/print_salary_slip',$this->data,true); 
            endif; */
            if($countData != ++$i): $pdfData .= "<pagebreak>"; endif;
            $mpdf->WriteHTML($pdfData);

            $pdfData = "";
            //break;
        endforeach;
		
		$mpdf->Output($pdfFileName,'I');
    }

    public function pointCollectionPDF(){
        $data = $this->input->post();
        $companyInfo = $this->masterModel->getCompanyInfo();
        
        if($data['file_type'] == "pdf"):
            $categoryData = $this->category->getCategoryList();

            $footerHtml = '<table class="table border-top m-t-10">
                <tr>
                    <td style="width:25%;">Printed Date : '.date("d-m-Y").'</td>
                    <td style="width:25%;"></td>
                    <td style="width:25%;text-align:right;">Page No. {PAGENO}/{nbpg}</td>
                </tr>
            </table>';


            $mpdf = new \Mpdf\Mpdf();
            $pdfFileName='salary-slip.pdf';
            $stylesheet = file_get_contents(base_url('assets/css/pdf_style.css?v='.time()));
            $mpdf->WriteHTML($stylesheet,1);
            $mpdf->SetDisplayMode('fullpage');
            $mpdf->AddPage('P','','','','',6,5,5,15,5,6,'','','','','','','','','','A4-P');
            if($data['report_type'] == 3): //Summary

                $this->data['title'] = "Summary Table for Month of ". date("F Y",strtotime($data['month']));
                if(!empty($data['emp_category'])):
                    $this->data['payrollData'] = $payrollData = $this->payroll->getPayrollCollectionList($data);
                    $this->data['category_name'] = $data['category_name'];

                    $payable = 0;
                    if(!empty($payrollData)):
                        $payable = array_sum(array_column($payrollData,'actual_sal'));
                    endif;

                    $summaryData = [
                        [
                            'category_name'=>$data['category_name'],
                            'payable'=>$payable
                        ]
                    ];
                    
                    $this->data['summaryData'] = $summaryData;
                else:
                    $summaryData = array();
                    foreach($categoryData as $row): 
                        $data['emp_category'] = $row->id;
                        $payrollData = $this->payroll->getPayrollCollectionList($data);

                        $payable = 0;
                        if(!empty($payrollData)):
                            $payable = array_sum(array_column($payrollData,'actual_sal'));
                        endif;

                        $summaryData[] = [
                            'category_name'=>$row->category,
                            'payable'=>$payable
                        ];
                    endforeach;
                    $this->data['summaryData'] = $summaryData;                
                endif;

                $pdfData = $this->load->view('hr/payroll/print_point_summary',$this->data,true);

            elseif($data['report_type'] == 5): //Cover Print For Paid List
                $coverPdf = new \Mpdf\Mpdf(['mode' => 'utf-8', 'format' => [225,98]]); // Landscap
                $pdfFileName = 'cover_print_paid_list.pdf';
                $stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
                $coverPdf->WriteHTML($stylesheet, 1);
                $coverPdf->SetDisplayMode('fullpage');
                $coverPdf->SetProtection(array('print'));

                $pdfData = "";
                if(!empty($data['emp_category'])):
                    $data['report_type'] = 2;
                    $this->data['payrollData'] = $payrollData = $this->payroll->getPayrollCollectionList($data);
                    $this->data['category_name'] = $data['category_name'];
                    $this->data['month'] = $data['month'];
                    $pdfData = $this->load->view('hr/payroll/cover_print_received_paid_reg',$this->data,true);
                else:
                    $pdfData = "";$i=0;
                    foreach($categoryData as $row): ++$i; 
                        $data['emp_category'] = $row->id;
                        $data['report_type'] = 2;
                        $this->data['payrollData'] = $payrollData = $this->payroll->getPayrollCollectionList($data);
                        $this->data['category_name'] = $row->category;
                        $this->data['month'] = $data['month'];
                        if(!empty($payrollData)):
                            $pdfData .= $this->load->view('hr/payroll/cover_print_received_paid_reg',$this->data,true);
                        endif;
                    endforeach;
                endif;

                $coverPdf->AddPage('P', '', '', '', '', 20, 20, 10, 10, 1, 1);
                $coverPdf->WriteHTML($pdfData);
                $coverPdf->Output($pdfFileName, 'I');
            
            endif;

            $mpdf->SetHTMLFooter($footerHtml);
            $mpdf->WriteHTML($pdfData);
            $mpdf->Output($pdfFileName,'I');
        else:
            if(in_array($data['report_type'],[1,2])):
                $earningHeads = $this->salaryStructure->getSalaryHeadList(['type'=>1]);
                $deductionHeads = $this->salaryStructure->getSalaryHeadList(['type'=>-1]);

                $eth = '';$betd = '';
                foreach($earningHeads as $row):
                    $eth .= '<th>'.$row->head_name.'</th>';
                endforeach;

                $dth = '';$bdtd = '';
                foreach($deductionHeads as $row):
                    $dth .= '<th>'.$row->head_name.'</th>';
                endforeach;

                $thead = '<tr>
                    <th>Salary Code</th>
                    <th>Emp Code</th>
                    <th>Employee Name</th>
                    <th>Category</th>
                    <th>Salary Amount</th>
                    <th>Salary Basis</th>
                    <th>Wage/Pay Days</th>
                    <th>Rate Hour/Present</th>
                    <th>Working Hour/Absent</th>
                    <th>Week Off</th>
                    '.$eth.'
                    <th>Gross Salary</th>
                    '.$dth.'
                    <th>Advance Amount</th>
                    <th>Loan EMI Amount</th>
                </tr>';

                $payrollTransaction = $this->payroll->getPayrollTransactionByMonth($data['month']);
                $html = '';
                foreach($payrollTransaction as $row):
                    $earningData = json_decode($row->earning_data,false);
                    $deductionData = json_decode($row->deduction_data,false);

                    $etd = '';
                    foreach($earningHeads as $erow):
                        if(isset($earningData->{$erow->id})):
                            $etd .= '<td>'.$earningData->{$erow->id}->org_amount.'</td>';
                        else:
                            $etd .= '<td>0</td>';
                        endif;
                    endforeach;

                    $dtd = '';
                    foreach($deductionHeads as $drow):
                        if(isset($deductionData->{$drow->id})):
                            $dtd .= '<td>'.$deductionData->{$drow->id}->org_amount.'</td>';
                        else:
                            $dtd .= '<td>0</td>';
                        endif;
                    endforeach;
         
                    $html .= '<tr>
                        <td>'.$row->salary_code.'</td>
                        <td>'.$row->emp_code.'</td>
                        <td>
                            '.$row->emp_name.'
                        </td>
                        <td>
                            '.$row->emp_category_name.'
                        </td>
                        <td>'.$row->actual_sal.'</td>
                        <td>
                            '.$row->salary_basis.'
                        </td>
                        <td>
                            '.(($row->salary_basis == 'H')?$row->wage:$row->working_days).'
                        </td>                                                                    
                        <td>
                            '.(($row->salary_basis == 'H')?$row->r_hr:$row->present_days).'
                        </td>
                        <td>
                            '.(($row->salary_basis == 'H')?$row->total_wh:$row->absent_days).'
                        </td>
                        <td>
                            '.$row->week_off.'
                        </td>
                        '.$etd.'
                        <td>
                            '.$row->org_total_earning.'            
                        </td>
                        '.$dtd.'
                        <td>'.$row->org_advance_deduction.'</td>
                        <td>'.$row->org_emi_amount.'</td>
                    </tr>';
                endforeach;

                $response = '<table class="table-bordered jpExcelTable" border="1" repeat_header="1">';
                $response .= '<thead>'.$thead.'</thead><tbody>'.$html.'</tbody></table>';

                $xls_filename = 'Payroll-'.date("m-Y",strtotime($data['month'])).'.xls';
            else:
                $sal_pay_mode = [];
                if($data['report_type'] == 3): $sal_pay_mode = ["'BANK'"]; // Bank
                elseif($data['report_type'] == 4): $sal_pay_mode = ["'CB'"]; // Cash By Bank
                elseif($data['report_type'] == 5): $sal_pay_mode = ["'CASH'"]; // Cash
                endif;

                $result = $this->payroll->getSalaryPaymentSheetData(['month'=>$data['month'],'sal_pay_mode'=>$sal_pay_mode,'report_type'=>$data['report_type']]);
                $headingColspan = 6;

                $thead = '<tr>';
                $thead .= '<th>Sr No.</th>';
                $thead .= '<th>Token No.</th>';
                $thead .= '<th>Employee Name</th>';
                if($data['report_type'] == 3):
                    $headingColspan = 8;
                    $thead .= '<th>Bank Account No.</th>';
                    $thead .= '<th>IFSC Code</th>';
                endif;
                $thead .= '<th>Mobile No.</th>';
                $thead .= '<th>Mail ID</th>';
                $thead .= '<th>Amount</th>';

                $tbody = ''; $totalAmount = 0; $i = 1;
                foreach($result as $row):
                    $tbody .= '<tr>';
                    $tbody .= '<td>'.$i.'</td>';
                    $tbody .= '<td>'.$row->emp_code.'</td>';
                    $tbody .= '<td>'.$row->emp_name.'</td>';
                    if($data['report_type'] == 3):
                        $tbody .= '<td>'.$row->account_no.'</td>';
                        $tbody .= '<td>'.$row->ifsc_code.'</td>';
                    endif;
                    $tbody .= '<td>'.$row->emp_contact.'</td>';
                    $tbody .= '<td>'.$row->emp_email.'</td>';
                    $tbody .= '<td>'.floatval($row->actual_sal).'</td>';
                    $tbody .= '</tr>';

                    $totalAmount += $row->actual_sal;
                    $i++;
                endforeach;

                $xls_filename = "";

                if($data['report_type'] == 3): $xls_filename = "BANK-PAYMENT"; // Bank
                elseif($data['report_type'] == 4): $xls_filename = "CASH-PAYMENT"; // Cash By Bank
                elseif($data['report_type'] == 5): $xls_filename = "BANK-BY-CASH-PAYMENT"; // Cash
                endif;

                $response = '<table class="table-bordered jpExcelTable" border="1" repeat_header="1">
                    <thead> 
                        <tr>
                            <th colspan="'.$headingColspan.'">
                                '.$companyInfo->company_name.' - '.str_replace("-"," ",$xls_filename).' for Month of '.(date("M Y",strtotime($data['month']))).'
                            </th>
                        </tr>
                        <tr>
                            <th colspan="'.($headingColspan - 2).'"></th>
                            <th>Total Bulk Pay</th>
                            <th>'.$totalAmount.'</th>
                        </tr>
                        '.$thead.'
                    </thead>
                    <tbody>'.$tbody.'</tbody>
                </table>';

                $xls_filename .= "-".date("m-Y",strtotime($data['month'])).".xls";
            endif;
				
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment; filename='.$xls_filename);
            header('Pragma: no-cache');
            header('Expires: 0');

            ob_clean();
            flush();

            echo $response;
        endif;
    }
    
    public function salarySlip($payroll_no){        
        $salaryData = $this->payroll->getPayrollData($payroll_no);
        $ctcFormat = $this->salaryStructure->getCtcFromat($salaryData[0]->format_id);
        $this->data['earningHeads'] = $this->salaryStructure->getSalaryHeadList(['type'=>1,'ids'=>$ctcFormat->eh_ids]);
        $this->data['deductionHeads'] = $this->salaryStructure->getSalaryHeadList(['type'=>-1,'ids'=>$ctcFormat->dh_ids]);
        $this->data['salaryData'] = $salaryData;
        $this->load->view('hr/payroll/salary_slip_view',$this->data); 
    }

    /* Manual Attendance For Attendance Type = NO */
    public function manualAttendance(){
        $start_year = date('Y-m-d', strtotime("-3 months",strtotime($this->startYearDate)));
        $start = new DateTime($start_year);
        $start->modify('first day of this month');
        $end = new DateTime($this->endYearDate);
        $end->modify('first day of next month');
        $interval = DateInterval::createFromDateString('1 month');
        $period = new DatePeriod($start, $interval, $end);
        $monthList = array();
        foreach ($period as $dt): $monthList[] = $dt->format("Y-m-t"); endforeach;

        $this->data['monthList'] = (object) $monthList;
        $this->load->view($this->attendanceForm,$this->data);
    }

    public function getManualAttendanceHtml(){
        $data = $this->input->post();
        $result = $this->payroll->getEmpListForManualAttendance($data);

        $totalDays = date("t",strtotime($data['month']));
        $weekOff = getDaysCountInCurrentMonth('Wednesday',$data['month']);
        $totalDays -= $weekOff;

        $html = '';$i=1;
        foreach($result as $row):
            $html .= '<tr>
                <td>'.$row->emp_code.'</td>
                <td>'.$row->emp_name.'</td>
                <td>'.$row->department_name.'</td>
                <td>'.$row->designation_name.'</td>
                <td style="width:20%;">
                    <input type="hidden" name="attendance['.$i.'][id]" value="'.$row->id.'">
                    <input type="hidden" name="attendance['.$i.'][emp_id]" value="'.$row->emp_id.'">
                    <input type="text" name="attendance['.$i.'][present_days]" class="form-control numericOnly" value="'.$row->present_days.'">
                    <div class="error present_days_'.$row->emp_id.'"></div>
                </td>
            </tr>';
            $i++;
            //((!empty($row->present_days))?$row->present_days:$totalDays)
        endforeach;

        $html = (!empty($html))?$html:'<tr><td colspan="5" class="text-center">No data available in table</td></tr>';

        $this->printJson(['status'=>1,'tbody'=>$html]);
    }

    public function saveManualAttendance(){
        $data = $this->input->post();
        $errorMessage = array();

        if(empty($data['month'])):
            $errorMessage['month'] = "Please select month.";
        else:
            $totalDays = date("t",strtotime($data['month']));
            $weekOff = getDaysCountInCurrentMonth('Wednesday',$data['month']);
            $totalDays -= $weekOff;
            foreach($data['attendance'] as $row):
                if(!empty($row['present_days'])):
                    if($row['present_days'] > $totalDays):
                        $errorMessage['present_days_'.$row['emp_id']] = "Invalid Present Days.";
                    endif;
                endif;
            endforeach;
        endif;

        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $this->printJson($this->payroll->saveManualAttendance($data));
        endif;
    }

    /*************************** Load Salary Data***************************************/    
    public function getEmployeeSalaryData($jsonData=""){
        if($_SERVER['REQUEST_METHOD'] === 'POST'):
            $data = $this->input->post();
        else:
            $data = (Array) decodeURL($jsonData);
            $data['view'] = 1;
        endif;
        
        $ctcFormat = $this->salaryStructure->getCtcFromat($data['format_id']);
        $earningHeads = $this->salaryStructure->getSalaryHeadList(['type'=>1,'ids'=>$ctcFormat->eh_ids]);
        $deductionHeads = $this->salaryStructure->getSalaryHeadList(['type'=>-1,'ids'=>$ctcFormat->dh_ids]);
        $benefitHeads = $this->salaryStructure->getSalaryHeadList(['type'=>2,'ids'=>$ctcFormat->bh_ids]);

        $headCount = (empty($data['view']))?12:11;
        $eth = '';$betd = '';
        foreach($earningHeads as $row):
            $eth .= '<th>'.str_replace(" ","<br>",$row->head_name).'</th>';
            $betd .= '<td>0</td>';
            $headCount++;
        endforeach;

        $dth = '';$bdtd = '';
        foreach($deductionHeads as $row):
            $dth .= '<th>'.str_replace(" ","<br>",$row->head_name).'</th>';
            $bdtd .= '<td>0</td>';
            $headCount++;
        endforeach;

        $thead = '<tr>
            '.((!isset($data['file_type']))?((empty($data['view']))?"<th>#</th>":"<th><input type='checkbox' id='masterApproval' class='filled-in chk-col-success masterApproval' ><label for='masterApproval'></label></th>"):"").'
            <th>Salary<br>Code</th>
            <th>Emp<br>Code</th>
            <th>Employee Name</th>
            <th>Salary<br>Amount</th>
            <th>Wage</th>
            <th>Rate<br>Hour</th>
            <th>Week<br>Off</th>
            <th>Working<br>Hour</th>
            '.$eth.'
            <th>Gross<br>Salary</th>
            '.$dth.'
            <th>Advance<br>Amount</th>
            <th>Loan EMI<br>Amount</th>
        </tr>';

        $approvedPayroll = $this->payroll->getPayrollApproval(['month'=>$data['month'],'format_id'=>$data['format_id']]);

        $empData = $this->payroll->getEmployeeListForSalary($data);
        $empAttendanceData = $this->biometric->getSalaryHours(['from_date'=>$data['month'],'to_date'=>date('Y-m-t',strtotime($data['month'])),'dept_id'=>$data['dept_id'],'emp_type'=>$data['emp_type'],'emp_category'=>$data['emp_category'],'on_role_type'=>$data['on_role_type'],'pla_id'=>$data['pla_id'],'fla_id'=>$data['fla_id'],'payroll'=>1]);
		
        $empManualAttendance = $this->payroll->getEmpListForManualAttendance(['attendance_type'=>0,'month'=>$data['month']]);
        $ema = array();
        foreach($empManualAttendance as $row):
            $ema[$row->emp_id] = $row->present_days;
        endforeach;
        $empManualAttendance =  $ema;

        $penaltyData = $this->advanceSalary->getPenaltyList(['from_date' => date("Y-m-01",strtotime($data['month'])), 'to_date' => date("Y-m-t",strtotime($data['month']))]);
        $incentiveAmt = $penaltyAmt = [];
        foreach($penaltyData as $row):
            if(!isset($incentiveAmt[$row->emp_id])): $incentiveAmt[$row->emp_id] = 0; endif;
            if(!isset($penaltyAmt[$row->emp_id])): $penaltyAmt[$row->emp_id] = 0; endif;
            if($row->penalty_type == 1): $incentiveAmt[$row->emp_id] += $row->amount; else: $penaltyAmt[$row->emp_id] += $row->amount; endif;
        endforeach;

        $salaryConfig = $this->masterModel->getMasterOptions();
        $empAttendanceData['salaryConfig'] = $salaryConfig;
        $empAttendanceData['incentiveAmt'] = $incentiveAmt; 
        $empAttendanceData['penaltyAmt'] = $penaltyAmt; 
        $empAttendanceData['month'] = $data['month'];
                
        $html = '';$sr_no=1; 
        $empAttendanceData['totalDays'] = date("t",strtotime($data['month'])); 
        
        //$holiday = countDayInMonth("Wednesday",$data['month']);
        //$empAttendanceData['totalDays'] -= $holiday; 
        if(!empty($empData)):
            foreach($empData as $row):         
                $twh = (isset($empAttendanceData[$row->emp_id]['twh']))?$empAttendanceData[$row->emp_id]['twh']:0;      
                if($twh > 0):  
                    $calPostData = [
                        'sr_no' => $sr_no,
                        'month' => $data['month'],
                        'empData' => $row,
                        'empAttendanceData' => $empAttendanceData,
                        'incentiveAmt' => (isset($incentiveAmt[$row->emp_id]))?$incentiveAmt[$row->emp_id]:0,
                        'penaltyAmt' => (isset($penaltyAmt[$row->emp_id]))?$penaltyAmt[$row->emp_id]:0,
                        'earningHeads' => $earningHeads,
                        'deductionHeads' => $deductionHeads,
                        'benefitHeads' => $benefitHeads,
                        'empManualAttendance' => $empManualAttendance
                    ];
                    $empSalaryData =  $this->calculateEmpSalaryData($calPostData);

                    $empSalaryData['betd'] = $betd;
                    $empSalaryData['bdtd'] = $bdtd;

                    $etd = "";
                    foreach($empSalaryData['earning_data'] as $row):
                        /* if($data['payroll_type'] == 1):
                            $etd .= "<td>".$row['amount']."</td>";
                        else: */
                            $etd .= "<td>".$row['org_amount']."</td>";
                        //endif;
                    endforeach;

                    $dtd = "";
                    foreach($empSalaryData['deduction_data'] as $row):
                        /* if($data['payroll_type'] == 1):
                            $dtd .= "<td>".$row['amount']."</td>";
                        else: */
                            $dtd .= "<td>".$row['org_amount']."</td>";
                        //endif;
                    endforeach;

                    $empSalaryData['etd'] = $etd;
                    $empSalaryData['dtd'] = $dtd;

                    $empSalaryData['view'] = $data['view'];
                    $empSalaryData['payroll_type'] = $data['payroll_type'];
                    $empSalaryData['export_data'] = (isset($data['file_type']))?1:0;
                    $empSalaryData['approvedPayroll'] = $approvedPayroll;
                    $rowHtml = $this->getEmployeeSalaryHtml($empSalaryData);

                    $html .= "<tr id='".$sr_no."'>".$rowHtml."</tr>";

                    $sr_no++;
                endif;
            endforeach;
        else:
            if(empty($data['view'])):
                /*$html = '<tr>
                    <td id="noData" class="text-center" colspan="'.$headCount.'">No data available in table</td>
                </tr>';*/
            endif;
        endif;
        
        if($_SERVER['REQUEST_METHOD'] === 'POST'):
            $this->printJson(['status'=>1,'emp_salary_head'=>$thead,'emp_salary_html'=>$html]);
        else:
            $response = '<table class="table-bordered jpExcelTable" border="1" repeat_header="1">';
            $response .= '<thead>'.$thead.'</thead><tbody>'.$html.'</tbody></table>';
            if($data['file_type'] == 'excel'):
				$xls_filename = (($data['payroll_type'] == 1)?'payroll-':'actual-payroll-').date("m-Y",strtotime($data['month'])).'.xls';
				
				header('Content-Type: application/vnd.ms-excel');
				header('Content-Disposition: attachment; filename='.$xls_filename);
				header('Pragma: no-cache');
				header('Expires: 0');
				
				echo $response;
			else:
			    $companyData = $this->attendance->getCompanyInfo();
				$htmlHeader = '<div class="table-wrapper">
                    <table class="table txInvHead">
                        <tr class="txRow">
                            <td class="fs-17 text-left" style="letter-spacing: 1px;font-weight:bold;">'.$companyData->company_name.'</td>
                            <td class="text-right pad-right-10"><b>Report Month : '.date("F-Y",strtotime($data['month'])).'</td>
                        </tr>
                    </table>
                </div>';
				$htmlFooter = '<table style="border-top:1px solid #000;padding:3px;">
                    <tr>
                        <td style="width:50%;text-align:left;">Printed On {DATE j-m-Y}</td>
                        <td style="width:50%;text-align:right;">Page No :- {PAGENO}</td>
                    </tr>
                </table>';
				
				$mpdf = new \Mpdf\Mpdf();
				$pdfFileName=(($data['payroll_type'] == 1)?'payroll-':'actual-payroll-').date("m-Y",strtotime($data['month'])).'.pdf';
				$stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
				$mpdf->WriteHTML($stylesheet,1);
				$mpdf->SetDisplayMode('fullpage');
				$mpdf->SetProtection(array('print'));
				
				$mpdf->SetHTMLHeader($htmlHeader);
				$mpdf->SetHTMLFooter($htmlFooter);
				
				$mpdf->AddPage('L','','','','',5,5,17,10,5,0,'','','','','','','','','','A4-L');
				$mpdf->WriteHTML($response);
				$mpdf->Output($pdfFileName,'I');
			endif;
        endif;
    }
    
    public function viewSalary(){
        $start_year = date('Y-m-d', strtotime("-3 months",strtotime($this->startYearDate)));
        $start = new DateTime($start_year);
        $start->modify('first day of this month');
        $end = new DateTime($this->endYearDate);
        $end->modify('first day of next month');
        $interval = DateInterval::createFromDateString('1 month');
        $period = new DatePeriod($start, $interval, $end);
        $monthList = array();
        foreach ($period as $dt): $monthList[] = $dt->format("Y-m-t"); endforeach;

        $this->data['monthList'] = (object) $monthList;
        $this->data['deptRows'] = $this->department->getDepartmentList();
        $this->data['ctcFormat'] = $this->salaryStructure->getCtcFormats();
        $this->data['categoryData'] = $this->category->getCategoryList();
        $this->data['empList'] = $this->employee->getEmpListForPermission();
        $this->load->view($this->payrollView,$this->data);   
    }

    public function editEmployeeSalaryData(){
        $data = $this->input->post();
        $salaryData = $data['salary_data'][$data['key_value']];
        $sr_no = $data['key_value'];
        $salaryData = (object) $salaryData;    
        $salaryData->earning_data = (!empty($salaryData->earning_data))?json_decode($salaryData->earning_data):array();
        $salaryData->deduction_data = (!empty($salaryData->deduction_data))?json_decode($salaryData->deduction_data):array();
        $salaryData->benefit_data = (!empty($salaryData->benefit_data))?json_decode($salaryData->benefit_data):array();

        $ctcFormat = $this->salaryStructure->getCtcFromat($data['format_id']);
        $earningHeads = $this->salaryStructure->getSalaryHeadList(['type'=>1,'ids'=>$ctcFormat->eh_ids]);
        $deductionHeads = $this->salaryStructure->getSalaryHeadList(['type'=>-1,'ids'=>$ctcFormat->dh_ids]);
        $benefitHeads = $this->salaryStructure->getSalaryHeadList(['type'=>2,'ids'=>$ctcFormat->bh_ids]);

        $empData = $this->payroll->getEmployeeSalaryStructure($salaryData->structure_id);
        $empAttendanceData = $this->biometric->getSalaryHours(['from_date'=>$data['month'],'dept_id'=>$data['dept_id'],'emp_id'=>$salaryData->emp_id,'payroll'=>1]);
        $empManualAttendance = $this->payroll->getEmpListForManualAttendance(['attendance_type'=>0,'month'=>$data['month'],'emp_id'=>$salaryData->emp_id]);
        $ema = array();
        foreach($empManualAttendance as $row):
            $ema[$row->emp_id] = $row->present_days;
        endforeach;
        $empManualAttendance =  $ema;
       
        $salaryConfig = $this->masterModel->getMasterOptions();
        $empAttendanceData['salaryConfig'] = $salaryConfig;      
        $empAttendanceData['month'] = $data['month'];  

        $empAttendanceData['totalDays'] = date("t",strtotime($data['month'])); 
        /* $holiday = countDayInMonth("Wednesday",$data['month']);
        $empAttendanceData['totalDays'] -= $holiday; */      
        if(!empty($empData)):
            $calPostData = [
                'sr_no' => $sr_no,
                'month' => $data['month'],
                'empData' => $empData,
                'empAttendanceData' => $empAttendanceData,
                'earningHeads' => $earningHeads,
                'deductionHeads' => $deductionHeads,
                'benefitHeads' => $benefitHeads,
                'empManualAttendance' => $empManualAttendance,
                'salaryData' => $salaryData
            ]; 
            $empSalaryData = $this->calculateEmpSalaryData($calPostData);           
        endif;

        $this->data['salaryData'] = (object) $empSalaryData;
        $this->load->view($this->editEmpSalaryForm,$this->data);
    }

    public function saveEmployeeSalaryData(){
        $data = $this->input->post();
        $data['sr_no'] = $data['row_index'];
        $etd = "";
        foreach($data['earning_data'] as $row):
            $etd .= "<td>".$row['org_amount']."</td>";
        endforeach;

        $dtd = "";
        foreach($data['deduction_data'] as $row):
            $dtd .= "<td>".$row['org_amount']."</td>";
        endforeach;

        $data['etd'] = $etd;
        $data['dtd'] = $dtd;
        $data['wh_date_wise'] = (!empty($data['wh_date_wise']))?json_decode($data['wh_date_wise']):[];
        $data['view'] = 0;
        $data['payroll_type'] = 2;
        $html = $this->getEmployeeSalaryHtml($data);
        $this->printJson(['status'=>1,'salary_data'=>$html]);
    }

    public function calculateEmpSalaryData($postData){
        $sr_no = $postData['sr_no'];
        $empData = $postData['empData'];
        $empAttendanceData = $postData['empAttendanceData'];
        $earningHeads = $postData['earningHeads'];
        $deductionHeads = $postData['deductionHeads'];
        $benefitHeads = $postData['benefitHeads'];
        $empManualAttendance = $postData['empManualAttendance'];
        $incentiveAmt = (!empty($postData['incentiveAmt']))?$postData['incentiveAmt']:0;
        $penaltyAmt = (!empty($postData['penaltyAmt']))?$postData['penaltyAmt']:0;  
        $salaryData = (!empty($postData['salaryData']))?$postData['salaryData']:array();

        $salaryConfig = (!empty($empAttendanceData['salaryConfig']))?$empAttendanceData['salaryConfig']:[];      
        $empSalarayHeads = (!empty($empData->salary_head_json))?json_decode($empData->salary_head_json):array();

        $totalDays = $empAttendanceData['totalDays'];
        $paidWO = (isset($empAttendanceData[$empData->emp_id]['paidWO']))?$empAttendanceData[$empData->emp_id]['paidWO']:0;
        $o_wo = (isset($empAttendanceData[$empData->emp_id]['o_wo']))?$empAttendanceData[$empData->emp_id]['o_wo']:0;
        $tst = (isset($empAttendanceData[$empData->emp_id]['tst']))?$empAttendanceData[$empData->emp_id]['tst']:0;
        $twh = (isset($empAttendanceData[$empData->emp_id]['twh']))?$empAttendanceData[$empData->emp_id]['twh']:0;
        $total_wh = (isset($empAttendanceData[$empData->emp_id]['twh']))?round(($empAttendanceData[$empData->emp_id]['twh']/3600),2):0;
        $tot = (isset($empAttendanceData[$empData->emp_id]))?round(($empAttendanceData[$empData->emp_id]['tot']/3600),2):0;
        $present = (isset($empAttendanceData[$empData->emp_id]))?($empAttendanceData[$empData->emp_id]['tpd']):0;
        $absent = (isset($empAttendanceData[$empData->emp_id]))?($empAttendanceData[$empData->emp_id]['tad']):0;
        $hl_present = (isset($empAttendanceData[$empData->emp_id]))?($empAttendanceData[$empData->emp_id]['half_present_days']):0;
		$manual_present = (isset($empManualAttendance[$empData->emp_id])) ? ($empManualAttendance[$empData->emp_id]) : 0;
        $present = (empty($empData->attendance_type)) ? ((!empty($manual_present)) ? $manual_present : 0 ) : $present;        

        $wh_date_wise = (!empty($empAttendanceData[$empData->emp_id]['hrsData']))?$empAttendanceData[$empData->emp_id]['hrsData']:array();        
        $wo_sp = $actual_wo = 0;
        
        $woData = $this->biometric->getWO(['from_date'=>date("Y-m-01",strtotime($postData['month'])),'to_date'=>date("Y-m-t",strtotime($postData['month']))]);
        
        $week_off = 0;$payDays=0;$p_wo = 0;$p_hrs=0;$min_hrs=28800;$mealAmount = 0;$woPresent = 0;$minLimitPerDay = 14400; 
        for($i=1;$i<=$totalDays;$i++):
		    $currentDay =  date("D",strtotime(date("Y-m",strtotime($postData['month']))."-".$i));
		    $currentDate =  date("d-m-Y",strtotime(date("Y-m",strtotime($postData['month']))."-".$i));
            $totalWorkingHr = (isset($wh_date_wise[$i]))?$wh_date_wise[$i]['twh']:0;
			
            if(strtotime(date('d-m-Y')) >= strtotime($currentDate)):
                if($empData->emp_category == 1):
                    if($currentDay == 'Wed'):
                        $wo_flag = false;$week_off++;
                        if(!empty($woData->wo_dates)):
                            $w_arr = explode(',',$woData->wo_dates);
                            if(in_array($currentDate,$w_arr)){$wo_flag = true;}
                        endif;
                        if(!$wo_flag){$p_wo++;}

                        if($totalWorkingHr > 0): $woPresent++; $week_off--; endif;
                    endif;
                endif;

                if($totalWorkingHr > 0 && $totalWorkingHr < $minLimitPerDay): $present--; endif;

                $payDays++;

                if ($totalWorkingHr >= $salaryConfig->n1_min && $totalWorkingHr <= $salaryConfig->n1_max):
                    $mealAmount += $salaryConfig->n1_rate;
                elseif ($totalWorkingHr >= $salaryConfig->n2_min && $totalWorkingHr <= $salaryConfig->n2_max):
                    $mealAmount += $salaryConfig->n2_rate;
                endif;
            endif;
		endfor;
        
        $twh += (($p_wo) * $tst);
        $total_wh = (!empty($twh))?round(($twh/3600),2):0;
        
        $absent = (($payDays - $present - $week_off) > 0)?($payDays - $present - $week_off):0;
        
        if($empData->emp_category == 1):
            $absent = ($absent + ($hl_present / 2));
        endif;
        		
		// If Manual Attendance found then calculate Absent based on Present & WO
        if(!empty($manual_present) AND $manual_present > 0){$absent = ($payDays - $present - $week_off);}
		
        $present = ($present > 0)?$present:0;
        $travelingDays = 0;
        if($empData->emp_category == 1):  // For Office Staff
            $travelingDays = ($present - ($hl_present / 2)) + $hl_present;
        else:
            $travelingDays = $present;
        endif;

        $empEarningData = array();$empDeductionData = array();$empBenefitData = array();$etd = '';$dtd = '';
        $tst_hr = ($tst > 0)?round(($tst/3600),0):10;
        $totalShiftHours = ($empData->emp_category == 1)?$tst_hr:8;//($tst > 0)?round(($tst/3600),0):0;
        $actual_wage=0;$r_hr = 0;$actual_salary = 0;
        $grossSalary = 0; $orgGrossSalary = 0;
        $totalDeduction = 0; $orgDeduction=0;
        $netSalary = 0; $orgNetSalary = 0; 

        $working_hr = ($empData->emp_category == 1)?($total_wh - $tot):$total_wh;
        if($empData->salary_duration == "H"):
            $actual_wage = ((!empty($empData->ctc_amount))?$empData->ctc_amount:0);
            $r_hr = ($totalShiftHours > 0)?round(($actual_wage / $totalShiftHours),2):0;
            $actual_salary = round(($r_hr * $working_hr),0);
		else:
            $actual_wage = (!empty($empData->org_gross_pay)) ? round(($empData->org_gross_pay / $totalDays),2) : 0;
			$r_hr = (!empty($empData->org_gross_pay) && $totalShiftHours > 0) ? round(($empData->org_gross_pay / $totalDays / $totalShiftHours),2) : 0;
            $actual_salary = round(($r_hr * $working_hr),0);
        endif;

        $basicAmount = 0;$hraAmount = 0;$orgBasicAmt = 0;$orgHraAmount = 0;$pfLimit = 15000;$ptLimit = 12000;
        
        if(!empty($salaryData->earning_data) && $salaryData->total_wh == $total_wh):
            $empEarningData = (array)$salaryData->earning_data;
            $grossSalary = $salaryData->total_earning;
            $orgGrossSalary = $salaryData->org_total_earning;
        else:
            foreach($earningHeads as $erow):
                $amount = 0;$value = 0;$orgAmount = 0;$orgValue = 0;

                if(!empty($empData->attendance_type)):
                    if((!empty($empSalarayHeads->{$erow->id}->cal_method) && $empSalarayHeads->{$erow->id}->cal_method == 1)):
                        $value = ((!empty($empSalarayHeads->{$erow->id}->cal_value))?$empSalarayHeads->{$erow->id}->cal_value:0);
                        $amount = round((($value/$totalDays)*$present),0);  
                        
                        $orgValue = ((!empty($empSalarayHeads->{$erow->id}->org_cal_value))?$empSalarayHeads->{$erow->id}->org_cal_value:0);
                        if($erow->system_code == "ca" && !empty($empData->traveling_charge) && $empData->salary_duration == "H"):
                            $orgValue -= round((26 * $empData->traveling_charge),0);
                        endif;
                        $orgAmount = round((($orgValue/$totalDays)*$present),0);  
                    else:
                        $value = ((!empty($empSalarayHeads->{$erow->id}->method_value))?$empSalarayHeads->{$erow->id}->method_value:0);
                        $value = round((($basicAmount * $value)/100),0);
                        $amount = round((($value/$totalDays)*$present),0);

                        $orgValue = ((!empty($empSalarayHeads->{$erow->id}->method_value))?$empSalarayHeads->{$erow->id}->method_value:0);
                        $orgValue = round((($orgBasicAmt * $orgValue)/100),0);
                        if($erow->system_code == "ca" && !empty($empData->traveling_charge) && $empData->salary_duration == "H"):
                            $orgValue -= round((26 * $empData->traveling_charge),0);
                        endif;                        
                        $orgAmount = round((($orgValue/$totalDays)*$present),0);
                    endif;

                    //if($empData->salary_duration == "H" && $erow->system_code == "basic"):
                    if($erow->system_code == "basic"):
                        $orgAmount = $actual_salary;
                    endif;                    
                else:
                    $value = ((!empty($empSalarayHeads->{$erow->id}->cal_value))?$empSalarayHeads->{$erow->id}->cal_value:0);
                    $amount = round((($value/$totalDays)*$present),0);  
                        
                    $orgValue = ((!empty($empSalarayHeads->{$erow->id}->org_cal_value))?$empSalarayHeads->{$erow->id}->org_cal_value:0);
                    if($erow->system_code == "ca" && !empty($empData->traveling_charge) && $empData->salary_duration == "H"):
                        $orgValue -= round((26 * $empData->traveling_charge),0);
                    endif;
                    $orgAmount = round((($orgValue/$totalDays)*$present),0);  
                endif;

                $method_value = (!empty($empSalarayHeads->{$erow->id}->method_value))?$empSalarayHeads->{$erow->id}->method_value:0;
                $cal_method = (!empty($empSalarayHeads->{$erow->id}->cal_method))?$empSalarayHeads->{$erow->id}->cal_method:0;
                $cal_value = (!empty($empSalarayHeads->{$erow->id}->cal_value))?$empSalarayHeads->{$erow->id}->cal_value:0;                

                if($erow->system_code == "ca" && !empty($empData->traveling_charge) && $empData->salary_duration == "H"):
                    $orgAmount += round(($travelingDays * $empData->traveling_charge),0);
                    $orgAmount += round(($wo_sp * $empData->traveling_charge),0);
                endif;

                $amount = round($amount,0);
                $orgAmount = round($orgAmount,0);

                if($erow->system_code == "basic"): 
                    $basicAmount = round($amount,0); $orgBasicAmt = round($orgAmount,0); 
                    $basicValue = round($value,0); $orgBasicValue = round($orgValue,0); 
                endif;       
                if($erow->system_code == "hra"): 
                    $hraAmount = round($amount,0); $orgHraAmount = round($orgAmount,0); 
                    $hraValue = round($value,0); $orgHraValue = round($orgValue,0); 
                endif; 
                
				// Variable Pay [Office Staff OT & Holiday Salary]
                if($erow->system_code == "vp"):
                    /* if($empData->salary_duration != "H"):
                        $orgAmount += round(($r_hr * $tot),0);
                    endif; */
                    if($empData->emp_category == 1):
                        $orgAmount += round(($r_hr * $tot),0);
                    endif;
                endif;

                if($erow->system_code == "sp"):
                    $orgAmount += round($incentiveAmt,0);
                endif;

                if($erow->system_code == "ma"):
                    $orgAmount = round($mealAmount,0);
                endif;

                if(empty($empData->on_role_date)): $amount = $method_value = 0;  endif;

                $empEarningData[$erow->id]['head_name'] = $erow->head_name;
                $empEarningData[$erow->id]['system_code'] = $erow->system_code;
                $empEarningData[$erow->id]['cal_method'] = $cal_method;
                $empEarningData[$erow->id]['method_value'] = $method_value;
                $empEarningData[$erow->id]['cal_value'] = $cal_value;
                $empEarningData[$erow->id]['amount'] = $amount;
                $empEarningData[$erow->id]['org_amount'] = $orgAmount;
                
				if(!empty($empData->on_role_date) AND (strtotime($empData->on_role_date) > strtotime($postData['month']))){$amount = 0;}
				
                $grossSalary += $amount;
                $orgGrossSalary += $orgAmount;
                $etd .= '<td>'.$amount.'</td>';
            endforeach;
        endif;		
		
        if(!empty($salaryData->deduction_data) && $salaryData->total_wh == $total_wh):
            $empDeductionData = (array)$salaryData->deduction_data;
            $totalDeduction = $salaryData->total_deduction - ($salaryData->emi_amount + $salaryData->advance_deduction);
            $orgDeduction = $salaryData->org_total_deduction - ($salaryData->org_emi_amount + $salaryData->org_advance_deduction);			
        else:
            foreach($deductionHeads as $drow):
                $amount = 0;$value = 0;$orgAmount = 0;$orgValue = 0;

                if(in_array($drow->system_code,["pf","pt","lwf","ccd"])):
                    if($drow->system_code == "pf" && !empty($empSalarayHeads->{$drow->id}->method_value) && $empData->pf_applicable == 1):
						if(empty($empData->on_role_date) OR ($empData->on_role_date <= $postData['month'])){
                            $pfValuation = ($orgGrossSalary - $orgHraAmount);
                            if($pfValuation >= $pfLimit):
                                $orgAmount = $amount = (($pfLimit * $empSalarayHeads->{$drow->id}->method_value) / 100);
                            else:
                                $orgAmount = $amount = (($pfValuation * $empSalarayHeads->{$drow->id}->method_value) / 100);
                            endif;

                            if($grossSalary <= 0):
                                $amount = 0;
                            endif;
						}
                    endif;

                    if($drow->system_code == "pt"):
						if(empty($empData->on_role_date) OR ($empData->on_role_date <= $postData['month'])){
                            
                            if($orgGrossSalary >= $ptLimit):
                                $orgAmount = $amount = 200;
                            endif;

                            if($grossSalary <= 0):
                                $amount = 0;
                            endif;
						}
                    endif;

                    if($drow->system_code == "lwf" && !empty($empSalarayHeads->{$drow->id}->cal_value)):
                        if(in_array(date("m",strtotime($empAttendanceData['month'])),["06","12"])):
                            $orgAmount = $amount = $empSalarayHeads->{$drow->id}->cal_value;
                        endif;
                    endif;

                    if($drow->system_code == "ccd" && !empty($cd_charge)):
                        $orgAmount = $amount = 0;
                    endif;                          
                else:
                    if(!empty($empData->attendance_type)):
                        if((!empty($empSalarayHeads->{$drow->id}->cal_method) && $empSalarayHeads->{$drow->id}->cal_method == 1)):
                            $value = ((!empty($empSalarayHeads->{$drow->id}->cal_value))?$empSalarayHeads->{$drow->id}->cal_value:0);
                            $amount = round((($value/$totalDays)*$present),0); 
                            
                            $orgValue = ((!empty($empSalarayHeads->{$drow->id}->org_cal_value))?$empSalarayHeads->{$drow->id}->org_cal_value:0);
                            $orgAmount = round((($orgValue/$totalDays)*$present),0);  
                        else:
                            $value = ((!empty($empSalarayHeads->{$drow->id}->method_value))?$empSalarayHeads->{$drow->id}->method_value:0);
                            $value = round((($grossSalary * $value)/100),0);
                            $amount = round((($value/$totalDays)*$present),0);

                            $orgValue = ((!empty($empSalarayHeads->{$drow->id}->method_value))?$empSalarayHeads->{$drow->id}->method_value:0);
                            $orgValue = round((($orgGrossSalary * $orgValue)/100),0);
                            $orgAmount = round((($orgValue/$totalDays)*$present),0);
                        endif;
                    else:
                        $value = ((!empty($empSalarayHeads->{$drow->id}->cal_value))?$empSalarayHeads->{$drow->id}->cal_value:0);
                        $amount = round((($value/$totalDays)*$present),0); 
                        
                        $orgValue = ((!empty($empSalarayHeads->{$drow->id}->org_cal_value))?$empSalarayHeads->{$drow->id}->org_cal_value:0);
                        $orgAmount = round((($orgValue/$totalDays)*$present),0);  
                    endif;
                endif;

                $method_value = (!empty($empSalarayHeads->{$drow->id}->method_value))?$empSalarayHeads->{$drow->id}->method_value:0;
                $cal_method = (!empty($empSalarayHeads->{$drow->id}->cal_method))?$empSalarayHeads->{$drow->id}->cal_method:0;
                //$cal_value = (!empty($empSalarayHeads->{$drow->id}->cal_value))?$empSalarayHeads->{$drow->id}->cal_value:0;
                $cal_value = (!empty($empSalarayHeads->{$drow->id}->org_cal_value))?$empSalarayHeads->{$drow->id}->org_cal_value:0;

                if($drow->system_code == "od"):
                    $orgAmount += round($penaltyAmt,0);
                endif;

                if(empty($empData->on_role_date)): $method_value = $amount = $orgAmount = 0; endif;

                $amount = round($amount,0);
                $orgAmount = round($orgAmount,0);
                $empDeductionData[$drow->id]['head_name'] = $drow->head_name;
                $empDeductionData[$drow->id]['system_code'] = $drow->system_code;
                $empDeductionData[$drow->id]['cal_method'] = $cal_method;
                $empDeductionData[$drow->id]['method_value'] = $method_value;
                $empDeductionData[$drow->id]['cal_value'] = $cal_value;
                $empDeductionData[$drow->id]['amount'] = $amount;
                $empDeductionData[$drow->id]['org_amount'] = $orgAmount;

                $totalDeduction += $amount;
                $orgDeduction += $orgAmount;
                $dtd .= '<td>'.$amount.'</td>';
            endforeach; 
        endif;

        if(!empty($salaryData->benefit_data) && $salaryData->total_wh == $total_wh):
            $empBenefitData = (array)$salaryData->benefit_data;
        else:
            foreach($benefitHeads as $brow):
                $amount = 0;$value = 0;$orgAmount = 0;$orgValue = 0;

                if(in_array($brow->system_code,["gratuity","bonus","cpf","la"])):
                    if($brow->system_code == "cpf" && !empty($empSalarayHeads->{$brow->id}->method_value) && $empData->pf_applicable == 1):
                        $pfValuation = ($orgGrossSalary - $orgHraAmount);
                        if($pfValuation >= $pfLimit):
                            $orgAmount = $amount = (($pfLimit * $empSalarayHeads->{$brow->id}->method_value) / 100);
                        else:
                            $orgAmount = $amount = (($pfValuation * $empSalarayHeads->{$brow->id}->method_value) / 100);
                        endif;

                        if($orgGrossSalary <= 0):
                            $orgAmount = 0;
                        endif;
                    endif;

                    if($empData->salary_duration == "H"):
                        if($brow->system_code == "bonus" && $empData->bonus_applicable == 1):
                            if((!empty($empSalarayHeads->{$brow->id}->cal_method) && $empSalarayHeads->{$brow->id}->cal_method == 1)):
                                $value = ((!empty($empSalarayHeads->{$brow->id}->cal_value))?$empSalarayHeads->{$brow->id}->cal_value:0);
                                $amount = round((($value/$totalDays)*$present),0); 
                            
                                $orgValue = ((!empty($empSalarayHeads->{$brow->id}->org_cal_value))?$empSalarayHeads->{$brow->id}->org_cal_value:0);
                                $orgAmount = round((($orgValue/$totalDays)*$present),0); 
                            else:
                                $value = ((!empty($empSalarayHeads->{$brow->id}->method_value))?$empSalarayHeads->{$brow->id}->method_value:0);
                                $value = round((($basicAmount * $value)/100),0);                                
                                $amount = round((($value/$totalDays)*$present),0);

                                $orgValue = ((!empty($empSalarayHeads->{$brow->id}->method_value))?$empSalarayHeads->{$brow->id}->method_value:0);
                                $orgValue = ($totalShiftHours > 0)?round(($totalDays/$totalShiftHours) * $actual_wage,0):0;
                                $orgAmount = ($orgValue > 0)?round((($orgValue/$totalDays)*$present),0):0;
                                //$orgAmount = ($orgValue < 1000)?$orgValue:1000;
                            endif;
                        endif;

                        if($brow->system_code == "gratuity" && $empData->gratuity_applicable == 1):
                            if((!empty($empSalarayHeads->{$brow->id}->cal_method) && $empSalarayHeads->{$brow->id}->cal_method == 1)):
                                $value = ((!empty($empSalarayHeads->{$brow->id}->cal_value))?$empSalarayHeads->{$brow->id}->cal_value:0);
                                $amount = round((($value/$totalDays)*$present),0); 
                                
                                $orgValue = ((!empty($empSalarayHeads->{$brow->id}->org_cal_value))?$empSalarayHeads->{$brow->id}->org_cal_value:0);
                                $orgAmount = round((($orgValue/$totalDays)*$present),0);  
                            else:
                                $value = ((!empty($empSalarayHeads->{$brow->id}->method_value))?$empSalarayHeads->{$brow->id}->method_value:0);
                                $value = round((($basicAmount * $value)/100),0);
                                $amount = round((($value/$totalDays)*$present),0);
        
                                $orgValue = ((!empty($empSalarayHeads->{$brow->id}->method_value))?$empSalarayHeads->{$brow->id}->method_value:0);
                                $orgValue = round((($orgBasicAmt * $orgValue)/100),0);
                                $orgAmount = round((($orgValue/$totalDays)*$present),0);
                            endif;
                        endif;
                    else:
                        if($brow->system_code == "bonus" && $empData->bonus_applicable == 1):
                            if((!empty($empSalarayHeads->{$brow->id}->cal_method) && $empSalarayHeads->{$brow->id}->cal_method == 1)):
                                $value = ((!empty($empSalarayHeads->{$brow->id}->cal_value))?$empSalarayHeads->{$brow->id}->cal_value:0);
                                $amount = round((($value/$totalDays)*$present),0); 
                                
                                $orgValue = ((!empty($empSalarayHeads->{$brow->id}->org_cal_value))?$empSalarayHeads->{$brow->id}->org_cal_value:0);
                                $orgAmount = round((($orgValue/$totalDays)*$present),0);  
                            else:
                                $value = ((!empty($empSalarayHeads->{$brow->id}->method_value))?$empSalarayHeads->{$brow->id}->method_value:0);
                                $value = round((($basicAmount * $value)/100),0);
                                $amount = round((($value/$totalDays)*$present),0);
        
                                $orgValue = ((!empty($empSalarayHeads->{$brow->id}->method_value))?$empSalarayHeads->{$brow->id}->method_value:0);
                                $orgValue = round((($orgBasicAmt * $orgValue)/100),0);
                                $orgAmount = round((($orgValue/$totalDays)*$present),0);
                            endif;
                        endif;

                        if($brow->system_code == "gratuity" && $empData->gratuity_applicable == 1):
                            if((!empty($empSalarayHeads->{$brow->id}->cal_method) && $empSalarayHeads->{$brow->id}->cal_method == 1)):
                                $value = ((!empty($empSalarayHeads->{$brow->id}->cal_value))?$empSalarayHeads->{$brow->id}->cal_value:0);
                                $amount = round((($value/$totalDays)*$present),0); 
                                
                                $orgValue = ((!empty($empSalarayHeads->{$brow->id}->org_cal_value))?$empSalarayHeads->{$brow->id}->org_cal_value:0);
                                $orgAmount = round((($orgValue/$totalDays)*$present),0);  
                            else:
                                $value = ((!empty($empSalarayHeads->{$brow->id}->method_value))?$empSalarayHeads->{$brow->id}->method_value:0);
                                $value = round((($basicAmount * $value)/100),0);
                                $amount = round((($value/$totalDays)*$present),0);
        
                                $orgValue = ((!empty($empSalarayHeads->{$brow->id}->method_value))?$empSalarayHeads->{$brow->id}->method_value:0);
                                $orgValue = round((($orgBasicAmt * $orgValue)/100),0);
                                $orgAmount = round((($orgValue/$totalDays)*$present),0);
                            endif;
                        endif;
                    endif;

                    if($brow->system_code == "la" && !empty($empSalarayHeads->{$brow->id}->method_value) && $empData->la_applicable == 1):
                        if((!empty($empSalarayHeads->{$brow->id}->cal_method) && $empSalarayHeads->{$brow->id}->cal_method == 1)):
                            $value = ((!empty($empSalarayHeads->{$brow->id}->cal_value))?$empSalarayHeads->{$brow->id}->cal_value:0);
                            $amount = round((($value/$totalDays)*$present),0); 
                            
                            $orgValue = ((!empty($empSalarayHeads->{$brow->id}->org_cal_value))?$empSalarayHeads->{$brow->id}->org_cal_value:0);
                            $orgAmount = round((($orgValue/$totalDays)*$present),0);  
                        else:
                            $value = ((!empty($empSalarayHeads->{$brow->id}->method_value))?$empSalarayHeads->{$brow->id}->method_value:0);
                            $amount = round(((($grossSalary/$totalDays) * $value)),0);
    
                            $orgValue = ((!empty($empSalarayHeads->{$brow->id}->method_value))?$empSalarayHeads->{$brow->id}->method_value:0);
                            $orgAmount = round(((($orgGrossSalary/$totalDays) * $orgValue)),0);
                        endif;
                    endif;
                else:
                    if(!empty($empData->attendance_type)):
                        if((!empty($empSalarayHeads->{$brow->id}->cal_method) && $empSalarayHeads->{$brow->id}->cal_method == 1)):
                            $value = ((!empty($empSalarayHeads->{$brow->id}->cal_value))?$empSalarayHeads->{$brow->id}->cal_value:0);
                            $amount = round((($value/$totalDays)*$present),0); 
                            
                            $orgValue = ((!empty($empSalarayHeads->{$brow->id}->org_cal_value))?$empSalarayHeads->{$brow->id}->org_cal_value:0);
                            $orgAmount = round((($orgValue/$totalDays)*$present),0);  
                        else:
                            $value = ((!empty($empSalarayHeads->{$brow->id}->method_value))?$empSalarayHeads->{$brow->id}->method_value:0);
                            $value = round((($grossSalary * $value)/100),0);
                            $amount = round((($value/$totalDays)*$present),0);

                            $orgValue = ((!empty($empSalarayHeads->{$brow->id}->method_value))?$empSalarayHeads->{$brow->id}->method_value:0);
                            $orgValue = round((($orgGrossSalary * $orgValue)/100),0);
                            $orgAmount = round((($orgValue/$totalDays)*$present),0);
                        endif;
                    else:
                        $value = ((!empty($empSalarayHeads->{$brow->id}->cal_value))?$empSalarayHeads->{$brow->id}->cal_value:0);
                        $amount = round((($value/$totalDays)*$present),0); 
                        
                        $orgValue = ((!empty($empSalarayHeads->{$brow->id}->org_cal_value))?$empSalarayHeads->{$brow->id}->org_cal_value:0);
                        $orgAmount = round((($orgValue/$totalDays)*$present),0);  
                    endif;
                endif;                

                $method_value = (!empty($empSalarayHeads->{$brow->id}->method_value))?$empSalarayHeads->{$brow->id}->method_value:0;
                $cal_method = (!empty($empSalarayHeads->{$brow->id}->cal_method))?$empSalarayHeads->{$brow->id}->cal_method:0;
                $cal_value = (!empty($empSalarayHeads->{$brow->id}->cal_value))?$empSalarayHeads->{$brow->id}->cal_value:0;

                if(empty($empData->on_role_date) && $brow->system_code != "bonus"): $method_value = $amount = $orgAmount = 0; endif;

                $amount = round($amount,0);
                $orgAmount = round($orgAmount,0);
                $empBenefitData[$brow->id]['head_name'] = $brow->head_name;
                $empBenefitData[$brow->id]['system_code'] = $brow->system_code;
                $empBenefitData[$brow->id]['cal_method'] = $cal_method;
                $empBenefitData[$brow->id]['method_value'] = $method_value;
                $empBenefitData[$brow->id]['cal_value'] = $cal_value;
                $empBenefitData[$brow->id]['amount'] = $amount;
                $empBenefitData[$brow->id]['org_amount'] = $orgAmount;

            endforeach;
        endif;
		
        // Advance Salary
        $adsData = (!empty($empAttendanceData[$empData->emp_id]['advance_data']))?$empAttendanceData[$empData->emp_id]['advance_data']:array();
        $adSalary=0;$orgAdSalary=0;$totalAdSalary=0;
        $a=0;$adsHtml='';$adSalaryData=array();
        if(!empty($salaryData->advance_data)):
            $adSalaryData = $salaryData->advance_data;
            $adSalary = $salaryData->advance_deduction;
            $orgAdSalary = $salaryData->org_advance_deduction;
            $totalAdSalary = $salaryData->org_advance_deduction;
        else:
            foreach($adsData as $adsRow):
                $adSalaryData[$a] = [
                    'id'=>$adsRow->id,
                    'vou_no' => $adsRow->vou_no,
                    'entry_date' => $adsRow->entry_date,
                    'payment_mode' => $adsRow->payment_mode,
                    /* 'amount'=> ($adsRow->payment_mode != "CS")?$adsRow->pending_amount:0,
                    'org_amount' => ($adsRow->payment_mode == "CS")?$adsRow->pending_amount:0, */
                    'amount'=> 0,
                    'org_amount' => $adsRow->pending_amount,
                    'advance_amount' => $adsRow->pending_amount,
                    'sanctioned_amount' => $adsRow->sanctioned_amount
                ];
                $adSalary += 0;
                $orgAdSalary += $adsRow->pending_amount;
                $totalAdSalary += $adsRow->pending_amount;				
                $a++;
            endforeach;
        endif;
		
        // Employee Loans
        $l=0;$loanEmi=0;$orgLoanEmi=0;$totalLoanEmi=0;$pendingLoan=0;$emiAmount=0;$loanHtml = '';
        $loanData = (!empty($empAttendanceData[$empData->emp_id]['loan_data']))?$empAttendanceData[$empData->emp_id]['loan_data']:array();
        $loanDataRows = array();        
        if(!empty($salaryData->loan_data)):
            foreach($salaryData->loan_data as $loanRow):
                $loanRow = (object) $loanRow;
                $loanDataRows[$l] = [
                    'id'=>$loanRow->id,
                    'loan_date' => $loanRow->loan_date,
                    'loan_no' => $loanRow->loan_no,
                    'payment_mode' => $loanRow->payment_mode,
                    'amount'=> $loanRow->amount,
                    'org_amount'=> $loanRow->org_amount,
                    'loan_amount'=> $loanRow->loan_amount,
                    'sanctioned_amount' => $loanRow->sanctioned_amount
                ];
                $loanEmi += $loanRow->amount;
                $orgLoanEmi += $loanRow->org_amount;
                $totalLoanEmi += ($loanRow->amount + $loanRow->org_amount);
                $pendingLoan += ($loanRow->loan_amount - ($loanRow->amount + $loanRow->org_amount));
                $l++;
            endforeach;
        else:
            foreach($loanData as $loanRow):
                $emiAmount = ($loanRow->pending_amount > $loanRow->emi_amount)?$loanRow->emi_amount:$loanRow->pending_amount;
                
                $loanDataRows[$l] = [
                    'id' => $loanRow->id,
                    'loan_date' => $loanRow->loan_date,
                    'loan_no' => $loanRow->loan_no,
                    'payment_mode' => $loanRow->payment_mode,
                    /* 'amount'=> ($loanRow->payment_mode != "CS")?$emiAmount:0,
                    'org_amount'=> ($loanRow->payment_mode == "CS")?$emiAmount:0, */
                    'amount' => 0,
                    'org_amount'=> $emiAmount,
                    'loan_amount' => $loanRow->pending_amount,
                    'sanctioned_amount' => $loanRow->sanctioned_amount
                ];
                $loanEmi += 0;
                $orgLoanEmi += $emiAmount;
                $totalLoanEmi += $emiAmount;
                $pendingLoan += ($loanRow->pending_amount - $emiAmount);
                $l++;
            endforeach;
        endif;        

        $orgDeduction += $totalAdSalary;
        $orgDeduction += $totalLoanEmi;
        
        $totalDeduction += $adSalary;
        $totalDeduction += $loanEmi;
		//print_r($totalDeduction);exit;
		
        $orgNetSalary = round($orgGrossSalary -  $orgDeduction,0); // Actual Net Pay
        $netSalary = round($grossSalary - $totalDeduction,0); // On Paper Net Pay
		if(!empty($empData->on_role_date) AND (strtotime($empData->on_role_date) > strtotime($postData['month']))){$netSalary = 0;}
        $sal_diff = round($orgNetSalary - $netSalary,0); // Salary Difference [Actual - On Parer]

        //Advance Adjustment
        $advAdjAmount = (!empty($salaryData->adv_adj_amount))?$salaryData->adv_adj_amount:0;
        $sal_diff = $sal_diff + $advAdjAmount;

        $rounded_sal_diff = 0;
        if(!empty($sal_diff)):
            $rounded_sal_diff = (($sal_diff > 0)?(ceil($sal_diff / 10) * 10):((floor(abs($sal_diff) / 10) * 10) * -1));
        endif;        
        
        $dataRow = [
            'sr_no' => $sr_no,
            'id' => (!empty($salaryData->id))?$salaryData->id:"",
            'emp_category' => $empData->emp_category,
            'emp_type' => $empData->emp_type,
            'on_role_type' => (!empty($empData->on_role_date))?1:2,
            'dept_id' => $empData->emp_dept_id,
            'structure_id' => $empData->id,
            'emp_id' => $empData->emp_id,
            'emp_code' => $empData->emp_code,
            'emp_name' => $empData->emp_name,
            'salary_code' => $empData->salary_code,
            'salary_basis' => $empData->salary_duration,
            'pf_applicable' => $empData->pf_applicable,
            'total_wh' => $total_wh,
            'tot' => $tot,
            'wh_date_wise' => $wh_date_wise,
            'wage' => $actual_wage,
            'r_hr' => $r_hr,
            'actual_sal' => $orgNetSalary,
            'sal_diff' => $sal_diff,
            'rounded_sal_diff' => $rounded_sal_diff,
            'total_days' => $empAttendanceData['totalDays'],
            'working_days' => $payDays,
            'week_off' => $week_off,
            'traveling_days' => $travelingDays,
            'traveling_charge' => $empData->traveling_charge,
            'present_days' => $present,
            'half_present_days' => $hl_present,
            'absent_days' => $absent,
            'etd' => $etd,
            'org_total_earning' => $orgGrossSalary,
            'total_earning' => $grossSalary,
            'earning_data' => $empEarningData,
            'dtd' => $dtd,
            'org_total_deduction' => $orgDeduction,
            'total_deduction' => $totalDeduction,
            'deduction_data' => $empDeductionData,
            'benefit_data' => $empBenefitData,
            'advance_deduction' => $adSalary,
            'org_advance_deduction' => $orgAdSalary,
            'total_advance_deduction' => $totalAdSalary,
            'advance_data' => $adSalaryData,
            'emi_amount' => $loanEmi,
            'org_emi_amount' => $orgLoanEmi,
            'total_emi_amount' => $totalLoanEmi,
            'loan_data' => $loanDataRows,
            'pending_loan' => $pendingLoan,
            'net_salary' => $netSalary,
            'adv_adj_amount' => $advAdjAmount
        ];
		
        return $dataRow;
    }

    public function getEmployeeSalaryHtml($row){
        $row = (object) $row;
        $empIds = (!empty($row->approvedPayroll->approved_emp_id))?explode(',',$row->approvedPayroll->approved_emp_id):array();
        $salaryCode = '"'.$row->salary_code.'"';
        
        $row->rounded_sal_diff = 0;
        if(!empty($row->sal_diff)):
            $row->rounded_sal_diff = (($row->sal_diff > 0)?(ceil($row->sal_diff / 10) * 10):((floor(abs($row->sal_diff) / 10) * 10) * -1));
        endif;

        $hiddenInputs = "";
        if(empty($row->view)):
            $hiddenInputs = "<input type='hidden' name='salary_data[".$row->sr_no."][id]' value='".$row->id."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][emp_category]' value='".$row->emp_category."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][emp_type]' value='".$row->emp_type."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][on_role_type]' value='".$row->on_role_type."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][dept_id]' value='".$row->dept_id."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][structure_id]' value='".$row->structure_id."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][emp_id]' value='".$row->emp_id."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][emp_name]' value='".$row->emp_name."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][pf_applicable]' value='".$row->pf_applicable."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][salary_code]' value='".$row->salary_code."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][salary_basis]' value='".$row->salary_basis."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][total_wh]' value='".$row->total_wh."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][tot]' value='".$row->tot."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][wage]' value='".$row->wage."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][r_hr]' value='".$row->r_hr."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][actual_sal]' value='".$row->actual_sal."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][sal_diff]' value='".$row->sal_diff."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][rounded_sal_diff]' value='".$row->rounded_sal_diff."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][total_days]' value='".$row->total_days."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][working_days]' value='".$row->working_days."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][week_off]' value='".$row->week_off."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][traveling_days]' value='".$row->traveling_days."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][traveling_charge]' value='".$row->traveling_charge."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][present_days]' value='".$row->present_days."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][half_present_days]' value='".$row->half_present_days."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][absent_days]' value='".$row->absent_days."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][total_earning]' value='".$row->total_earning."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][org_total_earning]' value='".$row->org_total_earning."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][earning_data]' value='".json_encode($row->earning_data)."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][net_salary]' value='".$row->net_salary."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][total_deduction]' value='".$row->total_deduction."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][org_total_deduction]' value='".$row->org_total_deduction."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][deduction_data]' value='".json_encode($row->deduction_data)."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][benefit_data]' value='".json_encode($row->benefit_data)."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][advance_deduction]' value='".$row->advance_deduction."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][org_advance_deduction]' value='".$row->org_advance_deduction."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][emi_amount]' value='".$row->emi_amount."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][org_emi_amount]' value='".$row->org_emi_amount."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][adv_adj_amount]' value='".$row->adv_adj_amount."'>
            <input type='hidden' name='salary_data[".$row->sr_no."][wh_date_wise]' value='".((!empty($row->wh_date_wise))?json_encode($row->wh_date_wise):"")."'>";

            $a=0;
            if(!empty($row->advance_data)):
                foreach($row->advance_data as $adsRow):
                    $adsRow = (object) $adsRow;
                    $hiddenInputs .= "<input type='hidden' name='salary_data[".$row->sr_no."][advance_data][".$a."][id]' value='".$adsRow->id."'>";
                    $hiddenInputs .= "<input type='hidden' name='salary_data[".$row->sr_no."][advance_data][".$a."][vou_no]' value='".$adsRow->vou_no."'>";
                    $hiddenInputs .= "<input type='hidden' name='salary_data[".$row->sr_no."][advance_data][".$a."][entry_date]' value='".$adsRow->entry_date."'>";
                    $hiddenInputs .= "<input type='hidden' name='salary_data[".$row->sr_no."][advance_data][".$a."][payment_mode]' value='".$adsRow->payment_mode."'>";
                    $hiddenInputs .= "<input type='hidden' name='salary_data[".$row->sr_no."][advance_data][".$a."][amount]' value='".$adsRow->amount."'>";
                    $hiddenInputs .= "<input type='hidden' name='salary_data[".$row->sr_no."][advance_data][".$a."][org_amount]' value='".$adsRow->org_amount."'>";
                    $hiddenInputs .= "<input type='hidden' name='salary_data[".$row->sr_no."][advance_data][".$a."][advance_amount]' value='".$adsRow->advance_amount."'>";
                    $hiddenInputs .= "<input type='hidden' name='salary_data[".$row->sr_no."][advance_data][".$a."][sanctioned_amount]' value='".$adsRow->sanctioned_amount."'>";
                    $a++;
                endforeach;
            endif;

            $l=0;
            if(!empty($row->loan_data)):
                foreach($row->loan_data as $loanRow): 
                    $loanRow = (object) $loanRow;
                    $hiddenInputs .= "<input type='hidden' name='salary_data[".$row->sr_no."][loan_data][".$l."][id]' value='".$loanRow->id."'>";
                    $hiddenInputs .= "<input type='hidden' name='salary_data[".$row->sr_no."][loan_data][".$l."][payment_mode]' value='".$loanRow->payment_mode."'>";
                    $hiddenInputs .= "<input type='hidden' name='salary_data[".$row->sr_no."][loan_data][".$l."][loan_no]' value='".$loanRow->loan_no."'>";
                    $hiddenInputs .= "<input type='hidden' name='salary_data[".$row->sr_no."][loan_data][".$l."][loan_date]' value='".$loanRow->loan_date."'>";
                    $hiddenInputs .= "<input type='hidden' name='salary_data[".$row->sr_no."][loan_data][".$l."][amount]' value='".$loanRow->amount."'>";
                    $hiddenInputs .= "<input type='hidden' name='salary_data[".$row->sr_no."][loan_data][".$l."][org_amount]' value='".$loanRow->org_amount."'>";
                    $hiddenInputs .= "<input type='hidden' name='salary_data[".$row->sr_no."][loan_data][".$l."][loan_amount]' value='".$loanRow->loan_amount."'>";
                    $hiddenInputs .= "<input type='hidden' name='salary_data[".$row->sr_no."][loan_data][".$l."][sanctioned_amount]' value='".$loanRow->sanctioned_amount."'>";
                    $l++;
                endforeach;
            endif;
        endif;

        $editButton = "";
        if(!empty($row->id)):
            $editButton = "<button type='button' class='btn btn-outline-warning' title='Edit' onclick='Edit(".$row->sr_no.", ".$salaryCode.");'><i class='ti-pencil-alt'></i></button>";
        else:
            $editButton = (!empty($empIds) && in_array($row->emp_id,$empIds))?"<i class='ti-check text-success'></i>":"<i class='ti-close text-danger'></i>";
            $hiddenInputs = (!empty($empIds) && in_array($row->emp_id,$empIds))?$hiddenInputs:"";
        endif;

        $salaryAdj = $row->org_advance_deduction + $row->org_emi_amount;
        $salaryDiffClass = ((abs($salaryAdj) == abs($row->sal_diff))?"text-success":"");
        $html = "";

        if(empty($row->view)):
            $html .= "<td class='text-center'>".$editButton."</td>";
        else:
            if(empty($row->export_data)):
                $checked = (!empty($empIds) && in_array($row->emp_id,$empIds))?"checked":"";
                $html .= '<td class="text-center"><input type="checkbox" id="approval_'.$row->sr_no.'" name="approved_emp_id[]" class="filled-in chk-col-success approval check_'.$row->sr_no.'" value="'.$row->emp_id.'" '.$checked.'><label for="approval_'.$row->sr_no.'"></label></td>';
            endif;
        endif;
           
        $html .= "<td>".$row->salary_code."</td>
            <td>".$row->emp_code."</td>
            <td>
                ".$row->emp_name."
                ".((empty($row->view))?$hiddenInputs:"")."
            </td>
            <td>".$row->actual_sal."</td>
            <td>
                ".$row->wage."
            </td>                                                                    
            <td>
                ".$row->r_hr."
            </td>
            <td>
                ".$row->week_off."
            </td>
            <td>".$row->total_wh."</td>
            ".((!empty($row->etd))?$row->etd:$row->betd)."
            <td>
                ".$row->org_total_earning."            
            </td>
            ".((!empty($row->dtd))?$row->dtd:$row->bdtd)."
            <td>".$row->org_advance_deduction."</td>
            <td>".$row->org_emi_amount."</td>";

        return $html;
    }
}
?>