<?php
class Outsource extends MY_Controller
{
	private $indexPage = "production/outsource/index";
	private $movementForm = "production/jobcard/production_form";
	private $challanIndex = "production/outsource/challan_index";
	private $challanForm = "production/outsource/challan_modal";
	private $inwardFrom = "production/outsource/vendor_inward";
	private $work_order_form = "production/outsource/work_order_form";
	private $receive_challan_log = "production/outsource/receive_challan_log";
	private $bulk_receive_form = "production/outsource/bulk_receive_form";

	public function __construct()
	{
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "Outsource";
		$this->data['headData']->controller = "production/outsource";
	}

	public function index($status = 0)
	{
		$this->data['tableHeader'] = getProductionHeader("outSource");
		$this->data['vendorData'] = $this->party->getVendorList();
		$this->data['status'] = 0;
		$this->load->view($this->indexPage, $this->data);
	}

	public function getDTRows($status = 0, $dates = '')
	{
		$data = $this->input->post();
		$data['status'] = $status;
		if (!empty($dates)) {
			$data['from_date'] = explode('~', $dates)[0];
			$data['to_date'] = explode('~', $dates)[1];
		}
		$sendData = array();
		$i = 1;

		$result = $this->outsource->getDTRows($data);
		foreach ($result['data'] as $row) :
			$row->sr_no = $i++;
			$row->controller = $this->data['headData']->controller;
			$sendData[] = getOutsourceData($row);
		endforeach;
		$result['data'] = $sendData;
		$this->printJson($result);
	}

	public function createOutsourceChallan($party_id)
	{
		$this->data['vendor_id'] = $party_id;
		$this->data['resultData'] = $this->outsource->getPendingOSTransaction(['vendor_id' => $party_id]);
		$this->data['vendorList'] = $this->party->getVendorList();
		$this->load->view($this->challanForm, $this->data);
	}

	public function getPendingOSTransaction($postData = [])
	{
		if (empty($postData)) {
			$postData = $this->input->post();
		}
		$resultData = $this->outsource->getPendingOSTransaction($postData);
		$transData = "";
		$i = 1;
		if (!empty($resultData)) :
			foreach ($resultData as $row) :
				$transData .= '<tr>
					<td class="text-center fs-12">
						<input type="checkbox" id="md_checkbox_' . $i . '" name="id[]" class="filled-in chk-col-success challanCheck" data-rowid="' . $i . '" value="' . $row->id . '"  ><label for="md_checkbox_' . $i . '" class="mr-3"></label>
					</td>
					<td class="text-center fs-12">' . $row->job_number . '</td>
					<td class="text-cente fs-12">' . formatDate($row->job_date) . '</td>
					<td class="text-center fs-12">' . $row->full_name . '</td>
					<td class="text-center fs-12">' . floatVal($row->qty) . '</td>
					<td class="text-center fs-12">' . $row->pending_qty . '</td>
					<td class="text-center fs-12">
						<input type="hidden" id="out_qty' . $i . '" value="' . floatVal($row->pending_qty) . '">                   
						<input type="text" id="ch_qty' . $i . '" name="ch_qty[]" data-rowid="' . $i . '" class="form-control challanQty numericOnly" value="0" disabled>
						<div class="error chQty' . $row->id . '"></div>
					</td>
				</tr>';
				$i++;
			endforeach;
		else :
			$transData .= '<tr><td colspan="7" class="text-center">No data available in table</td></tr>';
		endif;
		return $transData;
		$this->printJson(['status' => 1, 'transData' => $transData]);
	}

	public function save()
	{
		$data = $this->input->post();
		$errorMessage = array();
		
		$data['trans_prefix'] = (!empty($data['trans_prefix'])) ? $data['trans_prefix'] : 'VC/' . n2y(date('Y'));
		if (empty($data['challan_id']) && empty($data['trans_no'])) :
			$data['trans_no'] = $this->outsource->nextChallanNo();
		endif;

		if (!isset($data['id']))
			$errorMessage['orderError'] = "Please Check atleast one order.";

		if (!empty($data['id'][0])) :
			foreach ($data['id'] as $key => $value) :
				if (empty($data['ch_qty'][$key]) && empty($data['challan_id'])) :
					$errorMessage['chQty' . $value] = "Qty. is required.";
				else:
					$movementData = $this->processMovement->getOutwardTransPrint($value);
					$pending_qty = $movementData->qty-$movementData->outsource_qty;
					if($data['ch_qty'][$key] > $pending_qty){
						$errorMessage['chQty' . $value] = "Qty. is invalid.";
					}
				endif;

				if (empty($data['ch_price'][$key]) && empty($data['challan_id'])) :
				 	$errorMessage['chPrice' . $value] = "Price is required.";
				endif;
				if (empty($data['hsn_code'][$key]) && empty($data['challan_id'])) :
					$errorMessage['hsn_code' . $value] = "HSN Code is required.";
			   	endif;
			endforeach;
		endif;

		if (!empty($errorMessage)) :
			$this->printJson(['status' => 0, 'message' => $errorMessage]);
		else :
			$data['created_by'] = $this->loginId;
			$this->printJson($this->outsource->save($data));
		endif;
	}

	public function vendorInwardOld()
	{
		$data = $this->input->post();
		$id =  $data['id'];
		$outwardData = $this->processMovement->getApprovalData($data['id']);
		$transData = $this->processMovement->getOutwardTransPrint($data['job_trans_id']);
		// $outwardData->pqty = $transData->qty - $transData->outsource_qty;
		$outwardData->pqty = ($transData->available_qty * $outwardData->output_qty) - $transData->outsource_qty;
		$this->data['dataRow'] = $outwardData;
		$this->data['dataRow']->entry_type = 4;
		$this->data['dataRow']->ref_id = $data['job_trans_id'];
		$this->data['dataRow']->vendor_id = $transData->vendor_id;
		$this->data['dataRow']->batch_no=$transData->batch_no;
		$this->data['outwardTrans'] = $this->processMovement->getOutwardTrans($outwardData->id, 4)['htmlData'];
		$this->data['vendorList'] = $this->party->getVendorList();
		$this->data['operatorList'] = $this->employee->getMachineOperatorList();
		$this->data['idleReasonList'] = $this->comment->getIdleReason();
		$this->data['rejectionComments'] = $this->comment->getCommentList();
		$this->data['shiftData'] = $this->shiftModel->getShiftList();
		$this->data['masterOption'] = $this->processMovement->getMasterOptions();
		$prdPrsData = $this->item->getPrdProcessDataProductProcessWise(['item_id' => $outwardData->product_id, 'process_id' => $outwardData->in_process_id]);
		$this->data['cycle_time'] = $prdPrsData->cycle_time;
		$this->data['machineData'] = $this->item->getMachineTypeWiseMachine($prdPrsData->typeof_machine);
		$jobCardData = $this->jobcard->getJobcard($outwardData->job_card_id);
		$jobProcess = explode(",", $jobCardData->process);

		$stageHtml = '<option value="">Select Stage</option>
                    <option value="0" data-process_name="Row Material">Row Material</option>';
		if (!empty($outwardData->in_process_id)) {
			$in_process_key = array_keys($jobProcess, $outwardData->in_process_id)[0];
			foreach ($jobProcess as $key => $value) :
				if ($key <= $in_process_key) :
					$processData = $this->process->getProcess($value);
					$stageHtml .= '<option value="' . $processData->id . '" data-process_name="' . $processData->process_name . '">' . $processData->process_name . '</option>';
				endif;
			endforeach;
		}
		$this->data['dataRow']->stage = $stageHtml;
        $this->data['heatData'] = $this->processMovement->getHeatData(['job_card_id'=>$outwardData->job_card_id ]);
        $this->data['bomData'] = $this->jobMaterialIssue->getJobRmData(['job_card_id'=>$outwardData->job_card_id]);
		$this->load->view($this->movementForm, $this->data);
	}

	public function vendorInward()
	{
		$data = $this->input->post();
		$this->data['transData']=$this->getChallanTransHtml(['entry_type'=>3,'ref_id'=>$data['ref_id'],'challan_id'=>$data['challan_id']]);
		$this->data['jobData'] = $this->jobcard->getJobcard($data['job_card_id']);
		$this->load->view($this->inwardFrom, $this->data);
	}

	public function getChallanTransHtml($data){
		$transData = $this->outsource->getOutsourceData($data); //print_r($this->db->last_query()); exit;
		$html = '';
		if(!empty($transData)){
			foreach($transData as $row){
			    $batchData = $this->processMovement->getHeatData(['job_card_id'=>$row->job_card_id]);
				$pending_qty = ($row->available_qty * $row->output_qty) - $row->outsource_qty;
				$selectBox = '<select id="batch_no_'.$row->id.'" class="form-control single-select">
								<option value="">Select Heat No</option>';
							if(!empty($batchData)){
								foreach($batchData as $batch){
									$selectBox .='<option value="'.$batch->batch_no.'">'.$batch->batch_no.'</option>';
								}
							}
							$selectBox .= '</select>';
				$btnSave="";
				if($pending_qty > 0){  $btnSave = '<button type="button" class="btn waves-effect waves-light btn-success btn-block" onclick="saveVendorReceive('.$row->id.')" >Save</button>'; }
				$html.='<tr>
						<td>'.$row->process_name.'</td>
						<td>'.floatval($row->qty).'</td>
						<td>'.floatval($row->available_qty).'</td>
						<td>'.floatval($pending_qty).'</td>
						<td>
							<input type="hidden" id="ref_id_'.$row->id.'"  value="'. ((!empty($row->id)) ? $row->id : '') .'">
							<input type="hidden" id="job_ref_id_'.$row->id.'"  value="'. ((!empty($row->ref_id)) ? $row->ref_id : '') .'">
							<input type="hidden" id="challan_id_'.$row->id.'"  value="'. ((!empty($row->challan_id)) ? $row->challan_id : '') .'">
							<input type="hidden" id="vendor_id_'.$row->id.'"  value="'. ((!empty($row->vendor_id)) ? $row->vendor_id : '') .'">
							<input type="hidden" id="job_approval_id_'.$row->id.'"  value="'. ((!empty($row->job_approval_id)) ? $row->job_approval_id : "") .'">
							<input type="hidden" id="in_process_id_'.$row->id.'"  value="'. ((!empty($row->in_process_id)) ? $row->in_process_id : "0") .'">
							<input type="hidden" id="out_process_id_'.$row->id.'"  value="'. ((!empty($row->out_process_id)) ? $row->out_process_id : "0") .'">

							<input type="text" id="out_qty_'.$row->id.'" class="form-control numericOnly req " value="">
							<div class="error batch_stock_error"></div>
							<div class="error out_qty_'.$row->id.'"></div>
						</td>
						<td>
								'.$selectBox.'
								<div class="error batch_no_'.$row->id.'"></div>
						</td>
						<td>
							<input type="text" id="rej_qty_'.$row->id.'" class="form-control floatOnly qtyCal">
						</td>
						<td>
							<input type="text" id="rw_qty_'.$row->id.'" class="form-control floatOnly qtyCal">
						</td>
						<td>
							<input type="text" id="hold_qty_'.$row->id.'" class="form-control floatOnly qtyCal">
						</td>
						
						<td>
							<input type="text" id="without_prs_qty_'.$row->id.'" class="form-control floatOnly qtyCal">
						</td>

						<td>
							<input type="text" id="remark_'.$row->id.'" class="form-control">
						</td>
						<td>
							'.$btnSave.'
						</td>
						
					</tr>';
			}
		}else{
			$html .= '<tr><th colspan="11" class="text=center">No data available</th></tr>';
		}

		return $html;
	}

	public function getOutsourceTransHtml($challan_id){
		$transData = $this->outsource->getOutsourceTransData($challan_id);
		
		$html = '';
		if(!empty($transData)):
			$i=1;
			foreach($transData as $row):
				$html .= '<tr>
					<td>'.$i++.'</td>
					<td>'.formatDate($row->entry_date).'</td>
					<td>'.$row->process_name.'</td>
					<td>'.$row->qty.'</td>
					<td>'.$row->rej_qty.'</td>
					<td>'.$row->remark.'</td>
					<td></td>
				</tr>';
			endforeach;
		else:
			$html .= '<tr>
				<td class="text-center" colspan="7">No data available in table</td>
			</tr>';
		endif;

		return $html;
	}

	public function delete()
	{
		$id = $this->input->post('id');
		if (empty($id)) :
			$this->printJson(['status' => 0, 'message' => 'Somthing went wrong...Please try again.']);
		else :
			$this->printJson($this->outsource->delete($id));
		endif;
	}

	function jobworkOutChallan($id)
	{
		$jobData = $this->outsource->getVendorChallan($id);
		$companyData = $this->db->where('id', 1)->get('company_info')->row();
		$response = "";
		$logo = base_url('assets/images/logo.png');

		$topSectionO = '<table class="table" style="border-bottom:1px solid #036aae;">
						<tr>
							<td style="width:30%;"><img src="' . $logo . '" style="height:40px;"></td>
							<td class="org_title text-uppercase text-center" style="font-size:1.3rem;width:40%">JOB WORK CHALLAN</td>
							<td style="width:30%;" class="text-right"><span style="letter-spacing:1px;">GST No.:<span style="letter-spacing:1px;">' . $companyData->company_gst_no . '</span><br><b>Original Copy</b></span></td>
						</tr>
					</table>
					<table class="table" style="border-bottom:1px solid #036aae;margin-bottom:2px;">
						<tr><td class="org-address text-center" style="font-size:13px;">' . $companyData->company_address . '</td></tr>
					</table>';
		$topSectionV = '<table class="table" style="border-bottom:1px solid #036aae;">
						<tr>
							<td style="width:30%;"><img src="' . $logo . '" style="height:40px;"></td>
							<td class="org_title text-uppercase text-center" style="font-size:1.3rem;width:40%">JOB WORK CHALLAN</td>
							<td style="width:30%;" class="text-right"><span style="letter-spacing:1px;">GST No.:<span style="letter-spacing:1px;">' . $companyData->company_gst_no . '</span><br><b>Vendor Copy</b></span></td>
						</tr>
					</table>
					<table class="table" style="border-bottom:1px solid #036aae;margin-bottom:2px;">
						<tr><td class="org-address text-center" style="font-size:13px;">' . $companyData->company_address . '</td></tr>
					</table>';
		$baseSection = '<table class="vendor_challan_table">
							<tr style="">
								<td rowspan="2" style="width:70%;vertical-align:top;">
									<b>TO : ' . $jobData->party_name . '</b><br>
									<span style="font-size:12px;">' . $jobData->party_address . '<br>
									<b>GSTIN No. :</b> <span style="letter-spacing:2px;">' . $jobData->gstin . '</span>
								</td>
								<td class="text-left" height="25"><b>Challan No. :</b> ' . $jobData->trans_number . ' </td>
							</tr>
							<tr>
								<td class="text-left" height="25"><b>Challan Date :</b> ' . date("d-m-Y", strtotime($jobData->trans_date)) . ' </td>
							</tr>
						</table>';
		$itemList = '<table class="table table-bordered jobChallanTable">
					<tr class="text-center bg-light-grey">
						<th>#</th>
						<th>Part Code</th>
						<th>Job No.</th>
						<th>Process</th>
						<th style="width:15%;">Nos.</th>
					</tr>';

		$i = 1;
		$itemCode = "";
		$jobNo = "";
		$deliveryDate = "";
		$processName = "";
		$remark = "";
		$inQty = "";
		$weight = "";
		$totalOut = 0;
		$totalValue = 0;
		$totalWeight = 0;
		$blnkRow = 4;
		$challanData = $this->outsource->getVendorChallanTransData($id);
		if (!empty($challanData)) {
			foreach ($challanData as $jobTransData) :
				$batch = array();
				$batchNos = explode(",",$jobTransData->batch_no);
				$batchQty = explode(",",$jobTransData->batch_qty);
				foreach($batchNos as $key=>$batch_no){
					$batch[] = "Batch No : ".$batch_no.' | Qty : '.$batchQty[$key];
				}
				$batchData = implode(", ",$batch);
				$itemList .= '<tr>
                        <td style="vertical-align:top;padding:5px;">' . $i++ . '</td>
                        <td style="vertical-align:top;padding:5px;">
							' . $jobTransData->item_code.'  '.$jobTransData->item_name . '
							<p><small>['.$batchData.']</small></p>
						</td>
                        <td style="vertical-align:top;padding:5px;">' . $jobTransData->job_number . '</td>
                        <td style="vertical-align:top;padding:5px;">' . $jobTransData->process_name . '</td>
                        <td class="text-center" style="vertical-align:top;padding:5px;">' . ((!empty($jobTransData->qty)) ? sprintf('%0.0f', $jobTransData->qty) : '') . '</td>
                    </tr>';
				$totalOut += sprintf('%0.0f', $jobTransData->qty);
				$totalValue += ($jobTransData->qty * $jobTransData->ch_price);
			endforeach;
		}

		for ($j = $i; $j < $blnkRow; $j++) :
			$itemList .= '<tr>
    			<td style="vertical-align:top;padding:5px;" height="50px"></td>
    			<td style="vertical-align:top;padding:5px;"></td>
    			<td style="vertical-align:top;padding:5px;"></td>
    			<td style="vertical-align:top;padding:5px;"></td>
			</tr>';
		endfor;

		$itemList .= '<tr class="bg-light-grey">';
		$itemList .= '<th class="text-left" colspan="3" style="font-size:14px;">Total Value : ' . sprintf('%0.0f', $totalValue) . '</th>';
		$itemList .= '<th class="text-right" style="font-size:14px;">Total Qty</th>';
		$itemList .= '<th class="text-center" style="font-size:14px;">' . sprintf('%0.0f', $totalOut) . '</th>';
		$itemList .= '</tr></table>';

		$bottomTable = '<table class="table table-bordered" style="width:100%;">';
		$bottomTable .= '<tr>';
		$bottomTable .= '<td class="text-center" style="width:50%;border:0px;"></td>';
		$bottomTable .= '<td class="text-center" style="width:50%;font-size:1rem;border:0px;"><b>For, ' . $companyData->company_name . '</b></td>';
		$bottomTable .= '</tr>';
		$bottomTable .= '<tr><td height="60" style="border:0px;"></td></tr>';
		$bottomTable .= '<tr>';
		$bottomTable .= '<td class="text-center" style="vertical-align:bottom !important;font-size:1rem;border:0px;">Received By</td>';
		$bottomTable .= '<td class="text-center" style="font-size:1rem;border:0px;">Authorised Signatory</td>';
		$bottomTable .= '</tr>';
		$bottomTable .= '</table>';

		$originalCopy = '<div style="width:210mm;height:140mm;">' . $topSectionO . $baseSection . $itemList . $bottomTable . '</div>';
		$vendorCopy = '<div style="width:210mm;height:140mm;">' . $topSectionV . $baseSection . $itemList . $bottomTable . '</div>';

		$pdfData = $originalCopy . "<br>" . $vendorCopy;
		$mpdf = $this->m_pdf->load();
		$pdfFileName = 'DC-REG-' . $id . '.pdf';
		$stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
		$mpdf->WriteHTML($stylesheet, 1);
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->SetProtection(array('print'));

		$mpdf->AddPage('P', '', '', '', '', 5, 5, 5, 5, 5, 5, '', '', '', '', '', '', '', '', '', 'A4-P');
		$mpdf->WriteHTML($pdfData);
		$mpdf->Output($pdfFileName, 'I');
	}

	public function pendingForChallan()
	{
		$this->data['tableHeader'] = getProductionHeader("pendingChallan");
		$this->data['vendorData'] = $this->party->getVendorList();
		$this->load->view($this->challanIndex, $this->data);
	}

	public function getPendingChallanDTRows($status = 0, $dates = '')
	{
		$data = $this->input->post();
		$data['status'] = $status;
		if (!empty($dates)) {
			$data['from_date'] = explode('~', $dates)[0];
			$data['to_date'] = explode('~', $dates)[1];
		}
		$sendData = array();
		$i = 1;

		$result = $this->outsource->getPendingChallanDTRows($data);  //print_r($this->db->last_query());
		foreach ($result['data'] as $row) :
			$row->sr_no = $i++;
			$row->controller = $this->data['headData']->controller;
			$sendData[] = getPendingChallanData($row);
		endforeach;
		$result['data'] = $sendData;
		$this->printJson($result);
	}

	public function getJobMaterilIssueData(){
		$data = $this->input->post();
		$result =$this->jobMaterialIssue->getMaterialIssueData(['job_card_id'=>$data['job_card_id'],'group_by'=>'batch_no']);
		$tbodyData = '';
		if(!empty($result)){
			$i=1;
			foreach($result as $row){
			    $batchQty = 0;
				if($row->stock_type == 2){
					$batchQty = $row->total_issue_qty.'NOS';
				}else{
					$nos = round($row->total_issue_qty/$row->wt_pcs , 2);
					$batchQty = $row->total_issue_qty.$row->unit_name.' ('.floor($nos).'NOS)';
				}
				$tbodyData.='
					<tr>
						<td>'.$i++.'</td>
						<td >
							'.$row->batch_no.'
							<input type="hidden" name="batch_no[]" value="'.$row->batch_no.'">
						</td> 
						<td >
							'.$batchQty.'
						</td> 
						<td>
							<input type="text" name="batch_qty[]" value="" class="form-control numericOnly">
						</td>
					</tr>
				
				';
			}
		}

		$this->printJson(['status'=>1,'tbodyData'=>$tbodyData]);
	}


	public function createOrder(){
		$data = $this->input->post();
		$this->data['challan_id'] = $data['id'];
		$this->data['challanData'] = $this->outsource->getVendorChallan($data['id']);
		$this->data['challanTransData'] = $this->outsource->getVendorChallanTransData($data['id']);
		$this->load->view($this->work_order_form, $this->data);
	}

	public function saveWorkOrder(){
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

	public function saveVendorReceive()
    {
        $data = $this->input->post();
        $errorMessage = array();
        if (empty($data['job_card_id'])):
            $errorMessage['job_card_id'] = "Job Card No. is required.";
        endif;
        
        if (empty($data['product_id'])):
            $errorMessage['product_id'] = "Product Name is required.";
        endif;
        
        if (empty($data['out_qty']) && empty($data['rej_qty'])  && empty($data['rw_qty']) && empty($data['hold_qty']) && empty($data['without_prs_qty'])):
            $errorMessage['general_error'] = "Out Qty Or Rejection Qty. is required.";
        endif;
        
        if (empty($data['entry_date']) or $data['entry_date'] == null or $data['entry_date'] == "") :
            $errorMessage['entry_date'] = "Date is required.";
        endif;
        
        if(empty($data['batch_no']) && (!empty($data['rej_qty']) || !empty($data['rw_qty']) || !empty($data['hold_qty']))){
            $errorMessage['batch_no_'.$data['ref_id']] = "Heat No is required.";
        }
        
        $pendingQty = 0;
        $outwardData = $this->processMovement->getApprovalData($data['job_approval_id']);
        $transData = $this->processMovement->getOutwardTransPrint($data['ref_id']);
        $pendingQty = ($transData->available_qty * $outwardData->output_qty) - $transData->outsource_qty;

        $totalProdQty = (!empty($data['out_qty']))?$data['out_qty']:0 ;
        $totalProdQty += (!empty($data['rej_qty'])) ? $data['rej_qty'] : 0;
        $totalProdQty += (!empty($data['rw_qty'])) ? $data['rw_qty'] : 0; 
        $totalProdQty += (!empty($data['hold_qty'])) ? $data['hold_qty'] : 0;
        $totalProdQty += (!empty($data['without_prs_qty'])) ? $data['without_prs_qty'] : 0;
        if($pendingQty < $totalProdQty) :
            $errorMessage['out_qty_'.$data['ref_id']] = "Qty not available.";
        endif;

        if (!empty($errorMessage)) :
            $this->printJson(['status' => 0, 'message' => $errorMessage]);
        else :
            //Movement Data
            $movementData = [
                'id' => '',
                'entry_date' => $data['entry_date'],
                'trans_type' => 1,
                'entry_type' => 4,
                'ref_id' => (!empty($data['ref_id'])) ? $data['ref_id'] : 0,
                'vendor_id' => (!empty($data['vendor_id'])) ? $data['vendor_id'] : 0,
                'job_card_id' => $data['job_card_id'],
                'job_approval_id' => $data['job_approval_id'],
                'process_id' => $data['in_process_id'],
                'product_id' => $data['product_id'],
                'qty' => !empty($data['out_qty']) ? $data['out_qty'] : 0,
                'remark' => $data['remark'],
                'cycle_time' => 0,
                'production_time' => 0,
                'send_to' => 0,
                'machine_id' => !empty($data['machine_id']) ? $data['machine_id'] : '',
                'shift_id' => !empty($data['shift_id']) ? $data['shift_id'] : '',
                'operator_id' => !empty($data['operator_id']) ? $data['operator_id'] : '',
                'rej_qty' => !empty($data['rej_qty']) ? $data['rej_qty'] : 0,
                'rw_qty' => !empty($data['rw_qty']) ? $data['rw_qty'] : 0,
                'hold_qty' => !empty($data['hold_qty']) ? $data['hold_qty'] : 0,
                'without_prs_qty' => !empty($data['without_prs_qty']) ? $data['without_prs_qty'] : 0,
                'batch_no' => !empty($data['batch_no']) ? $data['batch_no'] : '',
                'in_challan_no' => !empty($data['in_challan_no']) ? $data['in_challan_no'] : '',
                'created_by' => $this->session->userdata('loginId')
            ];
            $result = $this->processMovement->save($movementData);
			$result['transData'] = $this->getChallanTransHtml(['entry_type'=>3,'ref_id'=>$data['job_ref_id'],'challan_id'=>$data['challan_id']]);
            $this->printJson($result);
        endif;
    }

	public function receiveChallanTrans(){
		$data = $this->input->post();
        $id =  $data['id'];
        $outwardData = $this->processMovement->getApprovalData($id);//print_r($outwardData);exit;
        $this->data['dataRow'] = $outwardData;
        $this->data['dataRow']->ref_id = '';
		$this->data['outwardTrans'] = $this->processMovement->getOutwardTrans($outwardData->id, 4)['htmlData'];
		$this->load->view($this->receive_challan_log, $this->data);
    
	}

	public function bulkReceive()
	{
		$data = $this->input->post();
		$this->data['transData']=$transData = $this->outsource->getOutsourceData(['entry_type'=>3,'ref_id'=>$data['ref_id'],'challan_id'=>$data['challan_id']]);
		$this->data['jobData'] = $this->jobcard->getJobcard($data['job_card_id']);
		$this->load->view($this->bulk_receive_form, $this->data);
	}

	public function saveBulkReceive(){
		$data = $this->input->post(); //print_r($data);exit;
        $errorMessage = array();
        if (empty($data['ok_qty']))
            $errorMessage['ok_qty'] = "Qty is required.";
        if (!empty($errorMessage)) :
            $this->printJson(['status' => 0, 'message' => $errorMessage]);
        else :
			$i = 1;
			foreach($data['ref_id'] as $key=>$ref_id){
				$jobTransData = $this->processMovement->getJobTransMovement(['id'=>$ref_id]);
				$pending_qty = ($jobTransData->available_qty * $jobTransData->output_qty) - $jobTransData->outsource_qty;
				if($data['ok_qty'] <= $pending_qty){
					//Movement Data
					$movementData = [
						'id' => '',
						'entry_date' => $data['entry_date'],
						'trans_type' => 1,
						'entry_type' => 4,
						'ref_id' => $ref_id,
						'vendor_id' => $data['vendor_id'][$key],
						'job_card_id' => $data['job_card_id'],
						'job_approval_id' => $data['job_approval_id'][$key],
						'process_id' => $data['in_process_id'][$key],
						'product_id' => $data['product_id'],
						'qty' => !empty($data['ok_qty']) ? $data['ok_qty'] : 0,
						'remark' => '',
						'cycle_time' => 0,
						'production_time' => 0,
						'send_to' => 0,
						'machine_id' => '',
						'shift_id' => '',
						'operator_id' => '',
						'rej_qty' =>  0,
						'rw_qty' =>  0,
						'hold_qty' => 0,
						'without_prs_qty' => 0,
						'batch_no' => '',
						'in_challan_no' => !empty($data['in_challan_no']) ? $data['in_challan_no'] : '',
						'created_by' => $this->session->userdata('loginId')
					];
					$result = $this->processMovement->save($movementData);
				}else{
					$errorMessage['ok_qty'] = "Qty is invalid. ";
					$this->printJson(['status' => 0, 'message' => $errorMessage]);
				}
				$i++;
			}
            
            $this->printJson($result);
        endif;
	}
	
	// CREATED BY MEGHAVI @24/08/2023
	function jobworkChallan($id)
	{
		$jobData = $this->outsource->getVendorChallan($id); 
		$companyData = $this->db->where('id', 1)->get('company_info')->row();
		$response = "";
		$logo=base_url('assets/images/logo.png'); 
		$this->data['letter_head']=base_url('assets/images/letterhead-top.png');

		$topSectionO = '<img src="'.$this->data['letter_head'].'" class="img"></b>';
		
		$baseSection = '<table class="vendor_challan_table" style="margin-top:10px;">
							<tr>
								<th colspan="2" class="text-center" style="letter-spacing: 2px;font-size:17px;">JOBWORK CHALLAN</th>
							</tr>
							<tr style="">
								<td rowspan="5" style="width:60%;vertical-align:top;">
									<b>TO : ' . $jobData->party_name . '</b><br>
									<span style="font-size:12px;">' . $jobData->party_address . '<br><br>
									<b>GSTIN No. :</b> <span style="letter-spacing:2px;">' . $jobData->gstin . '</span>
								</td>
								<td class="text-left" height="25"><b>Challan No. :</b> ' . $jobData->trans_number . ' </td>
								
							</tr>
							<tr>
								<td class="text-left" height="25"><b>Challan Date :</b> ' . date("d-m-Y", strtotime($jobData->trans_date)) . ' </td>
							</tr>
							<tr>
								<td class="text-left"><b>L.R Date :</b>' . date("d-m-Y", strtotime($jobData->lr_date)) . ' </td>
							</tr>
							<tr>
								<td class="text-left"><b>L.R No. :</b> ' . $jobData->lr_no . '</td>
							</tr>
							<tr>
								<td class="text-left"><b>Driver :</b> ' . $jobData->driver_name . '</td>
							</tr>
							<tr>
								<td class="text-left"><b>Transporter :</b>  ' . $jobData->transporter . '</td>	
								<td class="text-left"><b>Vehicle No. :</b> ' . $jobData->vehicle_no . ' </td>
							</tr>
						
							<tr>
								<td class="text-left"><b>Place Of Supply :</b> ' . $jobData->city_name . ' </td>
								<td class="text-left"><b>Date Of Supply :</b> ' . date("d-m-Y", strtotime($jobData->trans_date)) . '</td>
							</tr>
							
							
						</table>';
		$itemList = '<table class="table table-bordered jobChallanTable">
					<tr class="text-center bg-light-grey">
						<th style="width:5%;">#</th>
						<th style="width:25%;">Description</th>
						<th style="width:10%;">Metal</th>
						<th style="width:10%;">Job No</th>
						<th style="width:10%;">Process</th>
						<th style="width:8%;">HSN Code</th>
						<th style="width:8%;">Total Wt.</th>
						<th style="width:8%;">Qty.</th>
						<th style="width:8%;">Material Price</th>
						<th style="width:8%;">Taxable Value</th>
					</tr>';

		$i=1; $itemCode=""; $jobNo=""; $deliveryDate=""; $processName=""; $remark=""; $inQty=""; $weight=""; $totalOut=0; $totalValue=0; $totalWeight=0; $totalTaxable=0; $blnkRow=8;
		$challanData = $this->outsource->getVendorChallanTransData($id);
		if (!empty($challanData)) {
			foreach ($challanData as $jobTransData) :
				$batch = array();$totalWt="";
				$batchNos = explode(",",$jobTransData->batch_no);
				$batchQty = explode(",",$jobTransData->batch_qty);
				$processArr = array_unique(explode(", ",$jobTransData->process_name));
				$process_name = implode(", ",$processArr);
				foreach($batchNos as $key=>$batch_no){
					$batch[] = "Batch No : ".$batch_no.' | Qty : '.$batchQty[$key];
				}
				$totalWt = ($jobTransData->qty * $jobTransData->wt_pcs);
				$taxableValue = ($totalWt * $jobTransData->ch_price);
				$batchData = implode(", ",$batch);
				$itemList .= '<tr>
                        <td style="vertical-align:top;padding:5px;width:5%;">' . $i++ . '</td>
                        <td style="vertical-align:top;padding:5px;width:25%;">
							' . $jobTransData->fitem_code.'  '.$jobTransData->item_description . '
							<p><small>['.$batchData.']</small></p>
							<p><small>M/C Drg. No : '.$jobTransData->mc_drw_no.'</small></p>
						</td>
						<td style="vertical-align:top;padding:5px;width:10%;">'.$jobTransData->material_grade.'</td>
                        <td style="vertical-align:top;padding:5px;width:10%;">' . $jobTransData->job_number . '</td>
                        <td style="vertical-align:top;padding:5px;width:10%;">' . $process_name . '</td>
                        <td style="vertical-align:top;padding:5px;width:8%;">' . $jobTransData->hsn_code . '</td>
                        <td style="vertical-align:top;padding:5px;width:8%;">'.$totalWt.'</td>
                        <td style="vertical-align:top;padding:5px;width:8%;">'.$jobTransData->qty.'</td>
                        <td style="vertical-align:top;padding:5px;width:8%;">'.$jobTransData->ch_price.'</td>
                        <td class="text-center" style="vertical-align:top;padding:5px;width:8%;">'.$taxableValue.'</td>
                    </tr>';
				$totalOut += sprintf('%0.0f', $jobTransData->qty);
				$totalValue += ($jobTransData->qty * $jobTransData->ch_price);
				$totalTaxable += $taxableValue;
			endforeach;
		}

		for ($j = $i; $j < $blnkRow; $j++) :
			$itemList .= '<tr>
    			<td style="vertical-align:top;padding:5px;" height="50px"></td>
    			<td style="vertical-align:top;padding:5px;"></td>
    			<td style="vertical-align:top;padding:5px;"></td>
    			<td style="vertical-align:top;padding:5px;"></td>
    			<td style="vertical-align:top;padding:5px;"></td>
    			<td style="vertical-align:top;padding:5px;"></td>
    			<td style="vertical-align:top;padding:5px;"></td>
    			<td style="vertical-align:top;padding:5px;"></td>
    			<td style="vertical-align:top;padding:5px;"></td>
			</tr>';
		endfor;

		
		/*$gstAmt = ($totalTaxable * 12) / 100;
		$party_stateCode = (!empty($jobData->gstin)) ? substr($jobData->gstin, 0, 2) : '';
		
		if(!empty($jobData->gstin)){
    		if($party_stateCode != "24"){
    			$itemList .='<tr>
    						<th class="text-left" colspan="7">Total</th>
    						<th>'.sprintf('%0.2f',$totalOut).'</th>
    						<th class="text-right"></th>
    						<th class="text-right">'.sprintf('%0.2f',$totalTaxable).'</th>
    					</tr>
    					<tr>
    						<td class="text-left" colspan="8" rowspan="2"><b>Note :</b><br>'.$jobTransData->remark.'</td>
    						<th>IGST(12%)</th>
    						<td class="text-right">'.sprintf('%0.2f', ($gstAmt)).'</td>
    					</tr>
    					<tr>
    						<th>Grand Total</th>
    						<td class="text-right">'.sprintf('%0.2f', ($gstAmt + $totalTaxable)).'</td>
    					</tr>';
    			$itemList .= '</tr></table>';
    		}else{
    			$itemList .='<tr>
    						<th class="text-left" colspan="7">Total</th>
    						<th>'.sprintf('%0.2f',$totalOut).'</th>
    						<th class="text-right"></th>
    						<th class="text-right">'.sprintf('%0.2f',$totalTaxable).'</th>
    					</tr>
    					<tr>
    						<th class="text-left" colspan="8" rowspan="3"><b>Note :</b><br>'.$jobTransData->remark.'</th>
    						<th>CGST(6%)</th>
    						<th class="text-right">'.sprintf('%0.2f', ($gstAmt/2)).'</th>
    					</tr>
    					<tr>
    						<th>SGST(6%)</th>
    						<th class="text-right">'.sprintf('%0.2f', ($gstAmt/2)).'</th>
    					</tr>
    					<tr>
    						<th>Grand Total</th>
    						<th class="text-right">'.sprintf('%0.2f', ($gstAmt + $totalTaxable)).'</th>
    					</tr>';
    			$itemList .= '</tr></table>';
    		}
		}else{
			$itemList .='<tr>
						<th class="text-left" colspan="7">Total</th>
						<th>'.sprintf('%0.2f',$totalOut).'</th>
						<th class="text-right"></th>
						<th class="text-right">'.sprintf('%0.2f',$totalTaxable).'</th>
					</tr>
					<tr>
						<th class="text-left" colspan="8" rowspan="3"><b>Note :</b><br>'.$jobTransData->remark.'</th>
						<th>CGST(6%)</th>
						<th class="text-right">'.sprintf('%0.2f', ($gstAmt/2)).'</th>
					</tr>
					<tr>
						<th>SGST(6%)</th>
						<th class="text-right">'.sprintf('%0.2f', ($gstAmt/2)).'</th>
					</tr>
					<tr>
						<th>Grand Total</th>
						<th class="text-right">'.sprintf('%0.2f', ($gstAmt + $totalTaxable)).'</th>
					</tr>';
			$itemList .= '</tr></table>';
		}*/
		
		$itemList1 .='<tr>
						<th class="text-left" colspan="7">Total</th>
						<th>'.sprintf('%0.2f',$totalOut).'</th>
						<th class="text-right"></th>
						<th class="text-right">'.sprintf('%0.2f',$totalTaxable).'</th>
					</tr>
					<tr>
						<th class="text-left" colspan="10"><b>Note :</b><br>'.$jobTransData->remark.'</th>
					</tr>
				</table>
		
		<table class="table table-bordered item-list-bb">
			<tr>
				<td class="text-center" style="width:40%;vertical-align:top;"><b>Nature Of Processing Required</b><br>('.$jobData->nature_of_process.')</td>
				<th></th>
				<th style="vertical-align:top;border-bottom:0px;">For,BB Investment Casting <br><br></th>
			</tr>
			<tr>
				<td class="text-left" style="width:40%;vertical-align:top;"><b>Declaration :</b> We Declare That Invoice Shows the actual price of the goods described and that all particulars are true and correct.</td>
				<th class="text-center" style="vertical-align:bottom;">Common Seal</th>
				<th style="vertical-align:bottom;border-top:0px;" >(Authorised Signatory)</th>
			</tr>
			';
		$itemList1 .= '</tr></table>';
		
		
		$originalCopy = '<div style="width:210mm;height:140mm;">' . $topSectionO . $baseSection . $itemList .$itemList1. '</div>';

		$pdfData = $originalCopy;
		$mpdf = $this->m_pdf->load();
		$pdfFileName = 'DC-REG-' . $id . '.pdf';
		$stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
		$mpdf->WriteHTML($stylesheet, 1);
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->AddPage('P', '', '', '', '', 5, 5, 5, 25, 5, 5, '', '', '', '', '', '', '', '', '', 'A4-P');
		$mpdf->WriteHTML($pdfData);
		$mpdf->Output($pdfFileName, 'I');
	}
}
