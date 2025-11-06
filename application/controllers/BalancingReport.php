<?php
class BalancingReport extends MY_Controller
{
    private $indexPage = "balancing_report/index";
    private $formPage = "balancing_report/form";
   
    public function __construct(){
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "Balancing Report";
		$this->data['headData']->controller = "balancingReport";
		$this->data['headData']->pageUrl = "balancingReport";
	}
	
	public function index(){
        $this->data['tableHeader'] = getQualityDtHeader($this->data['headData']->controller);
        $this->load->view($this->indexPage,$this->data);
    }

    public function getDTRows($status=0){
        $data = $this->input->post(); $data['status']=$status;
        $result = $this->balancingReport->getDTRows($data);
        $sendData = array();$i=1;
        foreach($result['data'] as $row):
            $row->sr_no = $i++;
            $sendData[] = getBalancingReportData($row);
        endforeach;
        $result['data'] = $sendData;
        $this->printJson($result);
    }

    public function addBalancingReport($id,$item_id,$qty="",$party_id=""){
        $this->data['dataRow'] = $dataRow = $this->pressureTestReport->getPressureTestReport($id);
        $this->data['transData'] = $this->balancingReport->getBalancingReportTrans($id);
        $this->data['nextReportNo'] = $this->hardnessTestReport->nextReportNo(2);
        $this->data['customerData'] = $this->party->getCustomerList();
        $this->data['itemData'] = $this->item->getItemList();
        $this->data['empData'] = $this->employee->getEmpList();
        $this->data['itemData'] = $this->item->getItem($item_id);
        $this->data['job_trans_id'] = $id;
        $this->data['party_id'] = $party_id;
        $this->data['qty'] = $qty;
        $this->data['jobTransData'] = $this->processMovement->getJobTransaction($id);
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
        if($data['entry_type'] == 1){
            if (empty($data['tested_by'])){
                $errorMessage['tested_by'] = "Tested by is required.";
            }
        }
		elseif($data['entry_type'] == 2){
            if (empty($data['tested_by'])){
                $errorMessage['tested_by'] = "Inspected by is required.";
            }
        }
        elseif($data['entry_type'] == 3){
            if (empty($data['tested_by'])){
                $errorMessage['tested_by'] = "Prepared by is required.";
            }
        }

        if (!empty($errorMessage)) :
            $this->printJson(['status' => 0, 'message' => $errorMessage]);
        else :
            $data['created_by'] = $this->session->userdata('loginId');
            $this->printJson($this->balancingReport->save($data));
        endif;
    }
    
    public function approveReport(){
        $data = $this->input->post();
        if(empty($data['id'])):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:
            $data['approved_by'] = $this->loginId;
            $data['approved_at'] = date("Y-m-d H:i:s");
            $this->printJson($this->balancingReport->approveReport($data));
        endif;
    }

    public function printTestReport($id){
		$this->data['mainData'] = $mainData = $this->pressureTestReport->getPressureTestReport($id);
        $this->data['transData'] = $this->balancingReport->getBalancingReportTrans($id);

		$this->data['letter_head']=base_url('assets/images/letterhead-top.png');

		$pdfData = $this->load->view('balancing_report/print_test_report',$this->data,true);		
		
		$htmlHeader = '<img src="'.$this->data['letter_head'].'" class="img" style="width:100%;height:130px;">';
		$htmlFooter = '<table class="table top-table">	
                        <tr class="text-center">
                            <td>'.(!empty($mainData->inspector) ? $mainData->inspector : '').'</td>
                            <td>'.(!empty($mainData->approve_by) ? $mainData->approve_by : '').'</td>
                        </tr>					
						<tr>
							<th style="width:25%;" class="text-center">Inspected By</th>
							<th style="width:25%;" class="text-center">Approved By</th>
                            <td style="width:25%;text-align:right;">Page No. {PAGENO}/{nbpg}</td>
						</tr>
					</table>';
		
		$mpdf = $this->m_pdf->load();
		$pdfFileName='Balancing_report-'.$id.'.pdf';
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
}
?>