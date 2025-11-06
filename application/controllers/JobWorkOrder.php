<?php
class JobWorkOrder extends MY_Controller{
    private $indexPage = "job_work_order/index";
    private $orderForm = "job_work_order/form";
	private $work_order_form = "production/outsource/work_order_form";

	public function __construct(){
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "Job Work Order";
		$this->data['headData']->controller = "jobWorkOrder";
		$this->data['headData']->pageUrl = "jobWorkOrder";
	}
	
	public function index(){
        $this->data['tableHeader'] = getProductionHeader($this->data['headData']->controller);
        $this->load->view($this->indexPage,$this->data);
    }

    public function getDTRows($status=1){
		$data = $this->input->post(); $data['status'] = $status;
        $result = $this->jobWorkOrder->getDTRows($data);
        $sendData = array();$i=1;
        foreach($result['data'] as $row):
            $row->sr_no = $i++;
            $row->controller = $this->data['headData']->controller;
            $sendData[] = getJobWorkOrderData($row);
        endforeach;
        $result['data'] = $sendData;
        $this->printJson($result);
    }

	//Created By Karmi @16/05/2022
    function jobworkOrderChallanFull($trans_no,$party_id)
	{
		$this->data['jobData'] = $jobData = $this->jobWorkOrder->getJobWorkOrder($trans_no,$party_id); //print_r($this->data['jobData']); exit;
		$this->data['companyData'] = $this->jobWorkOrder->getCompanyInfo();
		$response="";$logo=base_url('assets/images/logo.png');
		$this->data['letter_head']=base_url('assets/images/letterhead-top.png');		
		$htmlHeader = '<img src="'.$this->data['letter_head'].'" class="img">';	

		$headData = '<div class="row">
			<div class="col-12">
				<table class="table"><tr><td class="fs-18 text-center" style="letter-spacing: 2px;font-weight:bold;padding:0px !important;" height="30">JOB WORK ORDER</td></tr></table>
        		<table class="table top-table-border" style="margin-top:2px;">
        			<tr>
        				<td rowspan="2" style="width:65%;vertical-align:top;">
        					<b>M/S. '.$jobData[0]->party_name.'</b> <br>
        					<small>'.$jobData[0]->party_address.'</small><br>
        					Kind. Attn. : '.$jobData[0]->contact_person.'<br>
        					Contact No. : '.$jobData[0]->party_mobile.'<br>
        					Email : '.$jobData[0]->contact_email.'<br>
        					GSTIN : '.$jobData[0]->gstin .'
        				</td>
        				<th style="width:15%;vertical-align:top;">Order No.</th>
        				<td style="width:20%;vertical-align:top;">'.$jobData[0]->trans_number.'</td>
        			</tr>
        			<tr>
        				<th>Order Date </th><td>'.formatDate($jobData[0]->order_date).'</td>
        			</tr>
        		</table>';
				
		$tableData = '<table class="table item-list-bb" style="margin-top:25px;">
					<tr>
						<th>#</th>
						<th>Item Name</th>
						<th>Process</th>
						<th>Unit</th>
						<th>Qty</th>
						<th>Pro. Charge</th>
						<th>Amount</th>
					</tr>';
					
					$i=1; $totalPrice=0; $totalAmount=0; $totalQty=0;$gstPer= [];
					if(!empty($jobData)):
						foreach($jobData as $row):
							$process = $this->process->getMultiProcess($row->process_id);
							$process_name = implode(', ', array_column($process,'process_name'));
							$totalAmt = $row->price * $row->qty;
							$tableData .= '<tr>';
								$tableData .= '<td>'.$i++.'</td>';
								$tableData .= '<td>['.$row->item_code.'] '.$row->item_name.'</td>';
								$tableData .= '<td>'.$process_name.'</td>';
								$tableData .= '<td>'.$row->unit_name.'</td>';
								$tableData .= '<td>'.sprintf('%0.2f',$row->qty).'</td>';
								$tableData .= '<td class="text-right">'.sprintf('%0.2f', $row->price).'</td>';
								$tableData .= '<td class="text-right">'.sprintf('%0.2f', $totalAmt).'</td>';
							$tableData .= '</tr>';
							$totalQty += $row->qty;
							$totalPrice += $row->price;
							$totalAmount += $totalAmt;
							$gstPer[] = $row->gst_per;
						endforeach;
					endif;
					$gst_per = (!empty($gstPer)) ? MAX($gstPer) : 0;
					$gstAmt = ($totalAmount * $gst_per) / 100;
					
					$tableData .='<tr>
						<th class="text-left" colspan="4">Total</th>
						<th>'.sprintf('%0.2f',$totalQty).'</th>
						<th class="text-right">'.sprintf('%0.2f',$totalPrice).'</th>
						<th class="text-right">'.sprintf('%0.2f',$totalAmount).'</th>
					</tr>
					<tr>
						<td class="text-left" colspan="5" rowspan="3">Note</td>
						<th>CGST('.($jobData[0]->gst_per / 2).'%)</th>
						<td class="text-right">'.sprintf('%0.2f', ($gstAmt/2)).'</td>
					</tr>
					<tr>
						<th>SGST('.($jobData[0]->gst_per / 2).'%)</th>
						<td class="text-right">'.sprintf('%0.2f', ($gstAmt/2)).'</td>
					</tr>
					<tr>
						<th>Grand Total</th>
						<td class="text-right">'.sprintf('%0.2f', ($gstAmt + $totalAmount)).'</td>
					</tr>';
		$tableData .= '</table>
				</div>
			</div>';
		
		$htmlFooter .= '<table class="table top-table" style="margin-top:0px;border-top:1px solid #545454;">
				<tr>
					<td style="width:62%;" class="text-center"></td>
					<th style="width:35%;">For, '.$this->data['companyData']->company_name.'</th>
				</tr>
				<tr><td colspan="2" height="20"></td></tr>
				<tr>
					<td style="width:25%;" class="text-center">(Prepared By)</td>
					<td style="width:25%;" class="text-center">(Authorised Signatory)</td>
				</tr>
			</table>
			<table class="table top-table" style="margin-top:0px;border-top:1px solid #545454;">
				<tr>
					<td style="width:25%;">PO No. & Date : '.$jobData[0]->trans_number.'⚫'.formatDate($jobData[0]->order_date).'</td>
					<td style="width:25%;"></td>
					<td style="width:25%;text-align:right;">Page No. {PAGENO}/{nbpg}</td>
				</tr>
			</table>';
					
		$pdfData = $headData.$tableData; //$this->load->view('job_work_order/printjw',$this->data,true);		
		$mpdf = $this->m_pdf->load();
		$pdfFileName='JWO-REG-'.$id.'.pdf';
		$stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
		$mpdf->WriteHTML($stylesheet,1);
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->SetProtection(array('print'));
		$mpdf->SetHTMLHeader($htmlHeader);
		$mpdf->SetHTMLFooter($htmlFooter);
		$mpdf->AddPage('P','','','','',5,5,39,5,5,5,'','','','','','','','','','A4-P');
		$mpdf->WriteHTML($pdfData);
		$mpdf->Output($pdfFileName,'I');
	}
	
	public function edit(){
		$data = $this->input->post();
		$this->data['challan_id'] = $data['id'];
		$this->data['challanData'] = $this->outsource->getVendorChallan($data['id']);
		$this->data['challanTransData'] = $this->outsource->getVendorChallanTransData($data['id']);
		$this->load->view($this->work_order_form, $this->data);
	}

	public function save(){
		$data = $this->input->post();
		$errorMessage = array();
		
		$i=1;
		foreach ($data['price'] as $key => $price) :
			if (empty($price)) :
				$errorMessage['price' . $i] = "Price is required.";
			endif;
			if(empty($data['hsn_code'][$key])) :
				$errorMessage['hsn_code' . $i] = "HSN Code is required.";
			endif;
			$i++;
		endforeach;
		

		if (!empty($errorMessage)) :
			$this->printJson(['status' => 0, 'message' => $errorMessage]);
		else :
			$data['created_by'] = $this->loginId;
			$this->printJson($this->outsource->saveWorkOrder($data));
		endif;
	}
}
?>