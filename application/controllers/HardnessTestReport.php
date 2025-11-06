<?php
class HardnessTestReport extends MY_Controller
{
    private $indexPage = "hardness_test_report/index";
    private $formPage = "hardness_test_report/form";
   
    public function __construct(){
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "Hardness Test Report";
		$this->data['headData']->controller = "hardnessTestReport";
		$this->data['headData']->pageUrl = "hardnessTestReport";
	}
	
	public function index(){
        $this->data['tableHeader'] = getQualityDtHeader($this->data['headData']->controller);
        $this->load->view($this->indexPage,$this->data);
    }

    public function getDTRows($status=0){
        $data = $this->input->post(); $data['status']=$status;
        $result = $this->hardnessTestReport->getDTRows($data);
        $sendData = array();$i=1;
        foreach($result['data'] as $row):
            $row->sr_no = $i++;
            $sendData[] = getHardnessTestReportData($row);
        endforeach;
        $result['data'] = $sendData;
        $this->printJson($result);
    }

    public function addHardnessTestReport(){
        $this->data['nextReportNo'] = $this->hardnessTestReport->nextReportNo(1);
        $this->data['customerData'] = $this->party->getCustomerList();
        $this->data['itemData'] = $this->item->getItemList();
        $this->data['empData'] = $this->employee->getEmpList();
        $this->load->view($this->formPage,$this->data);
    }

    public function getReportData(){
        $data = $this->input->post();
        $tbodyData = "";
        for($i=1; $i<=floatval($data['po_qty']); $i++){
            $tbodyData .= '<tr class="text-center">
                <td>'.$i.'</td>
                <td>
                    <input type="text" name="hardness[]" id="hardness" class="form-control text-center floatOnly" value="" />
                </td>';
                if($i==1){
                    $tbodyData .='<td rowspan="'.floatval($data['po_qty']).'">
                        <input type="text" name="req_hardness" id="req_hardness" class="form-control text-center" value="" />
                    </td>';
                }
                $tbodyData .= '</tr>';
        }
        $tbodyData .= '<tr>
            <th class="text-center">Remarks : </th>
            <td colspan="2">
                <input type="text" name="remark" id="remark" class="form-control" value="" />
            </td>
        </tr>';
        $this->printJson(['status'=>1,'tbodyData'=>$tbodyData]);
    }

    public function edit($id){
		$this->data['mainData'] = $mainData = $this->hardnessTestReport->getHardnessTestReport($id);
		$this->data['transData'] = $this->hardnessTestReport->getHardnessTestReportTrans($id);
        $this->data['nextReportNo'] = $this->hardnessTestReport->nextReportNo(1);
        $this->data['customerData'] = $this->party->getCustomerList();
        $this->data['itemData'] = $this->item->getItemList();
        $this->data['empData'] = $this->employee->getEmpList();

        $jobData = $this->jobcard->getProductWiseJobcard(['product_id'=>$mainData->item_id,'order_status'=>2]);
        $options='Select Job Card';
        if(!empty($jobData)){
            foreach($jobData as $row){
                $selected = (!empty($mainData->job_card_id) && $mainData->job_card_id == $row->id) ? "selected" : "";
                $options .= '<option value="'.$row->id.'" '.$selected.'>'.$row->job_number.'</option>';
            }
        }
        $this->data['options'] = $options;
        $this->load->view($this->formPage,$this->data);
    }

    public function save(){
        $data = $this->input->post();
        $errorMessage = array();
        if (empty($data['report_no'])){
            $errorMessage['report_no'] = "Report no. is required.";
        }
		if (empty($data['party_id'])){
            $errorMessage['party_id'] = "Customer is required.";
        }
		if (empty($data['item_id'])){
            $errorMessage['item_id'] = "Product is required.";
        }
		if (empty($data['po_qty'])){
            $errorMessage['po_qty'] = "PO qty is required.";
        }
		if (empty($data['tested_by'])){
            $errorMessage['tested_by'] = "Tested by is required.";
        }

        if (!empty($errorMessage)) :
            $this->printJson(['status' => 0, 'message' => $errorMessage]);
        else :
            $data['created_by'] = $this->session->userdata('loginId');
            $this->printJson($this->hardnessTestReport->save($data));
        endif;
    }

    public function delete(){
        $id = $this->input->post('id');
        if(empty($id)):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:
            $this->printJson($this->hardnessTestReport->delete($id));
        endif;
    }
    
    public function approveReport(){
        $data = $this->input->post();
        if(empty($data['id'])):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:
            $data['approved_by'] = $this->loginId;
            $data['approved_at'] = date("Y-m-d H:i:s");
            $this->printJson($this->hardnessTestReport->approveReport($data));
        endif;
    }

    public function printTestReport($id){
		$this->data['mainData'] = $mainData = $this->hardnessTestReport->getHardnessTestReport($id);
		$this->data['transData'] = $this->hardnessTestReport->getHardnessTestReportTrans($id);

		$this->data['letter_head']=base_url('assets/images/letterhead-top.png');
				
		$pdfData = $this->load->view('hardness_test_report/print_test_report',$this->data,true);
		
		
		$htmlHeader = '<img src="'.$this->data['letter_head'].'" class="img" style="width:100%;height:130px;">';
		$htmlFooter = '<table class="table top-table">	
                        <tr class="text-center">
                            <td>'.$this->employee->getEmp($mainData->tested_by)->emp_name.'</td>
                            <td>'.$this->employee->getEmp($mainData->approved_by)->emp_name.'</td>
                        </tr>					
						<tr>
							<th style="width:25%;" class="text-center">TESTED BY</th>
							<th style="width:25%;" class="text-center">VERIFIED BY</th>
                            <td style="width:25%;text-align:right;">Page No. {PAGENO}/{nbpg}</td>
						</tr>
					</table>';
		
		$mpdf = $this->m_pdf->load();
		$pdfFileName='Harness_test_report-'.$id.'.pdf';
		$stylesheet = file_get_contents(base_url('assets/extra-libs/datatables.net-bs4/css/dataTables.bootstrap4.css'));
		$stylesheet = file_get_contents(base_url('assets/css/style.css?v='.time()));
		$stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
		$mpdf->WriteHTML($stylesheet,1);
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->showWatermarkImage = true;
		$mpdf->SetProtection(array('print'));		
		$mpdf->SetHTMLHeader($htmlHeader);
		$mpdf->SetHTMLFooter($htmlFooter);
		$mpdf->AddPage('P','','','','',5,5,45,5,5,5,'','','','','','','','','','A4-P');
		$mpdf->WriteHTML($pdfData);
		$mpdf->Output($pdfFileName,'I');
	}

    public function getJobCardList(){
        $data = $this->input->post();
        $jobData = $this->jobcard->getProductWiseJobcard(['product_id'=>$data['item_id'],'order_status'=>2]);
        $options='Select Job Card';
        if(!empty($jobData)){
            foreach($jobData as $row){
                $options .= '<option value="'.$row->id.'">'.$row->job_number.'</option>';
            }
        }
        $this->printJson(['status'=>1, 'options'=>$options]);
    }
}
?>