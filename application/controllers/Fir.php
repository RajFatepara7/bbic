<?php
class fir extends MY_Controller
{
    private $indexPage = "fir/index";
    private $formPage = "fir/accept_form";
    private $firDimension = "fir/fir_dimension";
    private $pending_fir_index = "fir/pending_fir_index";
    private $fir_index = "fir/fir_index";
    private $confirmView = "fir/fir_view";
    private $lot_form = "fir/form";
    private $sequence_form = "fir/sequence_form";
    private $fir_reading = "fir/fir_reading";
    private $print_form = "production/pir/print_form";

    public function __construct()
    {
        parent::__construct();
        $this->isLoggedin();
        $this->data['headData']->pageTitle = "FIR Report";
        $this->data['headData']->controller = "fir";
    }

    public function index()
    {
        $this->data['tableHeader'] = getQualityDtHeader("firInward");
        $this->load->view($this->indexPage, $this->data);
    }

    public function getDTRows($status=0)
    {
        $data = $this->input->post();
        $data['status'] = $status;
        $result = $this->fir->getDTRows($data);
        $sendData = array();
        $i = 1;
        foreach ($result['data'] as $row) :
            $row->sr_no = $i++;
            $row->controller = $this->data['headData']->controller;
            $sendData[] = getFIRInwardData($row);
        endforeach;
        $result['data'] = $sendData;
        $this->printJson($result);
    }

    public function pendingFirIndex()
    {
        $this->data['tableHeader'] = getQualityDtHeader("pendingFir");
        $this->load->view($this->pending_fir_index, $this->data);
    }

    public function getPendingFirDTRows($status=0)
    {
        $data = $this->input->post();
        $data['status'] = $status;
        $result = $this->fir->getPendingFirDTRows($data);
        $sendData = array();
        $i = 1;
        foreach ($result['data'] as $row) :
            $row->sr_no = $i++;
            $row->controller = $this->data['headData']->controller;
            $sendData[] = getPendingFirData($row);
        endforeach;
        $result['data'] = $sendData;
        $this->printJson($result);
    }

    public function acceptFIR(){ 
        $id= $this->input->post('id');
        $this->data['jobData'] = $this->processMovement->getJobTransMovement(['id'=>$id]);
        $this->load->view($this->formPage,$this->data);
    }

    public function addFirLot(){
        $id = $this->input->post('id');
        $this->data['firData'] =$firData = $this->processMovement->getJobTransMovement(['id'=>$id]);
        $this->data['movementList'] = $this->fir->getFIRPendingJobTrans(['job_card_id'=>$firData->job_card_id,'vendor_id'=>$firData->vendor_id]);
        $lot_no = $this->fir->getMaxLotNoJobcardWise(['job_card_id'=>$firData->job_card_id]);
        $fir_number="FIR/".$firData->job_number.'/'.$lot_no;
        $this->data['fir_prefix'] = "FIR/";
        $this->data['fir_no'] =$lot_no;
        $this->data['fir_number'] =$fir_number;
        $this->data['fg_no'] =$fg_no = $this->fir->getMaxFGNo(['item_id'=>$firData->product_id]);
        $year = n2y(date('Y'));
        $month = n2m(date('m'));
        $this->data['fg_batch_no'] =$year.$month.sprintf('%02d',$fg_no);

        // $prsData = $this->item->getPrdProcessDataProductProcessWise(['item_id'=>$firData->product_id,'process_id'=>$firData->in_process_id]);

        // $this->data['firDimensionData'] = $this->controlPlan->getCPDimenstion(['pfc_id'=>$prsData->pfc_process,'item_id'=>$firData->product_id,'control_method'=>'FIR']);
    
        // $this->data['empData'] = $this->employee->getEmpList();
        $this->load->view($this->lot_form,$this->data);
    }

    public function saveInward(){
        $data = $this->input->post();
        if($data['job_card_id'] == "")
            $errorMessage['job_card_id'] = "Jobcard is required.";
        if(empty($data['qty']) || $data['qty'] == "0.000"):
            $errorMessage['qty'] = "Quantity is required.";
        else:
            $fiStock = $this->processMovement->getJobTransMovement(['id'=>$data['job_trans_id']]);
            // print_r(($fiStock->inward_qty - $fiStock->in_qty));
            if($data['qty'] > ($fiStock->qty - $fiStock->accepted_qty)){
                $errorMessage['qty'] = "Quantity is not available.";
            }
        endif;
        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $data['created_by'] = $this->session->userdata('loginId');
            $this->printJson($this->fir->saveInward($data));
        endif;
    }   

    /**** Pending FIR Report Save */
    public function save(){
        $data = $this->input->post();
        if(empty($data['job_card_id']))
            $errorMessage['job_card_id'] = "Jobcard is required.";
        if(empty($data['total_ok_qty']) && empty($data['total_rej_qty']) && empty($data['total_rw_qty'])):
            $errorMessage['general_error'] = "OK Qty Or Rejection Qty. is required.";
        else:
            $totalQty = $data['total_ok_qty']+(!empty($data['total_rej_qty'])?$data['total_rej_qty']:0)+(!empty($data['total_rw_qty'])?$data['total_rw_qty']:0);
            if($totalQty != $data['qty']):
                $errorMessage['ok_qty'] = "Qty is not valid";
            endif;
                $i=1;
                $insqQtySum = array_sum($data['ok_qty'])+array_sum($data['ud_ok_qty'])+array_sum($data['rej_qty'])+array_sum($data['rw_qty']);
                if(empty($insqQtySum)){
                    $errorMessage['general_error'] = "Fill at least one parameter.";
                }else{
                    $totalRej = array_sum($data['rej_qty']);
                    if($data['total_rej_qty'] != $totalRej)
                        $errorMessage['general_error'] = "Rejection Qty does not match with Total Rejection Qty.";
                    
                    $totalRw = array_sum($data['rw_qty']);
                    if($data['total_rw_qty'] != $totalRw)
                        $errorMessage['general_error'] = "Rework Qty does not match with Total Rework Qty.";
                    foreach($data['dimension_id'] as $key=>$value){
                        $qty = $data['ok_qty'][$key]+$data['ud_ok_qty'][$key]+$data['rej_qty'][$key]+$data['rw_qty'][$key];
                    
                        if($qty > $data['qty']){
                            $errorMessage['insp_qty_'.$i] = "Quantity is invalid.";
                        }
                        $i++;
                    }
           
            }
        endif;
        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $data['created_by'] = $this->session->userdata('loginId');
            $result = $this->fir->save($data);
            $this->printJson($result);
        endif;
    }

    public function firIndex($status = 0)
    {
        $this->data['status'] = $status;
        $this->data['tableHeader'] = getQualityDtHeader("fir");
        $this->load->view($this->fir_index, $this->data);
    }

    public function getFirDTRows($status=0)
    {
        $data = $this->input->post();
        $data['status'] = $status;
        $result = $this->fir->getFirDTRows($data);
        $sendData = array();
        $i = 1;
        foreach ($result['data'] as $row) :
            $row->sr_no = $i++;
            $row->controller = $this->data['headData']->controller;
            $sendData[] = getFirData($row);
        endforeach;
        $result['data'] = $sendData;
        $this->printJson($result);
    }

    public function edit($id){
        $this->data['dataRow'] =$firData = $this->fir->getFIRMasterDetail($id);
        $this->data['firData'] =  $this->processMovement->getApprovalData($this->data['dataRow']->job_approval_id);
        $this->data['firDimensionData'] = $paramData = $this->fir->getFIRDimensionData(['fir_id'=>$id]);
        
       
        $this->data['empData'] = $this->employee->getEmpList();
        $this->data['pdiStock'] = $this->store->getItemStockBatchWise(['single_row'=>1,'stock_required'=>1,'item_id'=>$firData->item_id,'location_id'=>$this->PDI_STORE->id]);
        $this->load->view($this->firDimension,$this->data);
    }

    public function completeFirView(){
        $id = $this->input->post('id');
        $this->data['dataRow'] = $this->fir->getFIRMasterDetail($id);
        $this->data['firData'] =  $this->processMovement->getApprovalData($this->data['dataRow']->job_approval_id);
        $this->data['firDimensionData'] =$paramData = $this->fir->getFIRDimensionData(['fir_id'=>$id]);
        $this->load->view($this->confirmView,$this->data);
    }

    public function completeFir(){
        $id = $this->input->post('id');
        $result = $this->fir->completeFir($id);
        $this->printJson($result);
    }

     
    public function delete()
    {
          $id = $this->input->post('id');
          if (empty($id)) :
              $this->printJson(['status' => 0, 'message' => 'Somthing went wrong...Please try again.']);
          else :
              $result = $this->fir->delete($id);
              $this->printJson($result);
          endif;
    }

    /**** Pending FIR Report Save */
    public function saveLot(){
        $data = $this->input->post(); //print_r($data);exit;
        if(empty($data['job_card_id']))
            $errorMessage['job_card_id'] = "Jobcard is required.";
       
        if (!isset($data['job_trans_id']))
            $errorMessage['orderError'] = "Please Check atleast one Transaction.";

        if (!empty($data['job_trans_id'][0])) :
            foreach ($data['job_trans_id'] as $key => $value) :
                if (empty($data['lot_qty'][$key])) :
                    $errorMessage['lotQty' . $value] = "Qty. is required.";
                endif;
            endforeach;
        endif;
       
        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $data['created_by'] = $this->session->userdata('loginId');
            $result = $this->fir->saveLot($data);
            $this->printJson($result);
        endif;
    }

    public function fir_pdf($id){
        $this->data['dataRow'] = $dataRow = $this->fir->getFIRMasterDetail($id);
        $this->data['firData'] =  $this->processMovement->getApprovalData($this->data['dataRow']->job_approval_id);
        $this->data['firDimensionData'] =$paramData = $this->fir->getFIRDimensionData(['fir_id'=>$id]);
        
		$logo=base_url('assets/images/logo.png'); $unapproved = base_url('assets/images/unapproved.jpg');
		$this->data['letter_head']=base_url('assets/images/letterhead_top.png');
		
		$pdfData = $this->load->view('fir/fir_print',$this->data,true);
		$htmlHeader = '<table class="table">
							<tr>
								<td style="width:25%;"><img src="'.$logo.'" style="height:50px;"></td>
								<td class="org_title text-center" style="font-size:1.5rem;width:50%">Final Inspection Report</td>
								<td style="width:25%;" class="text-right"><span style="font-size:1rem;">R-QC-04 (00/01.10.17)</td>
							</tr>
						</table><hr style="margin:0px;">';
		$htmlFooter = '<table class="table top-table" style="margin-top:10px;border-top:1px solid #000000;">
						<tr>
							<td style="width:50%;">FIR No: '.$dataRow->fir_number.'</td>
							<td style="width:50%;text-align:right;">Page No. {PAGENO}/{nbpg}</td>
						</tr>
					</table>';
		
		$mpdf = new \Mpdf\Mpdf();
		$pdfFileName=$dataRow->fir_number.'.pdf';
		$stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
		$mpdf->WriteHTML($stylesheet,1);
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->SetHTMLHeader($htmlHeader);
		$mpdf->SetHTMLFooter($htmlFooter);
		$mpdf->AddPage('L','','','','',5,5,22,5,5,5,'','','','','','','','','','A4-L');
		$mpdf->WriteHTML($pdfData);
		$mpdf->Output($pdfFileName,'I');	
    }

    public function saveDimension(){
        $data = $this->input->post();
        if(empty($data['in_qty']) || $data['in_qty']==0.000):
            $errorMessage['inQty'.$data['id']] = "In Qty is required.";
        else:
            $data['inspected_qty'] = $data['ok_qty']+(!empty($data['ud_ok_qty'])?$data['ud_ok_qty']:0)+(!empty($data['rej_qty'])?$data['rej_qty']:0)+(!empty($data['rw_qty'])?$data['rw_qty']:0);
            if($data['inspected_qty'] > $data['in_qty']):
                $errorMessage['insp_qty_'.$data['id']] = "Qty is not valid";
            endif;   
            if(empty($data['inspector_id'])){
                $errorMessage['inspector_id'] = "Inspector is required.";
            }
        endif;
        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $data['created_by'] = $this->session->userdata('loginId');
            $result = $this->fir->saveDimension($data);
            $this->printJson($result);
        endif;
    }

    public function changeDimensionSequence(){
        $data = $this->input->post();
        $this->data['paramData'] = $this->fir->getFIRDimensionData(['fir_id'=>$data['id']]);
        $this->data['fir_id'] = $data['id'];
        $this->load->view($this->sequence_form,$this->data);
    }
    
    public function updateDimensionSequance(){
        $data = $this->input->post();
		$errorMessage = array();		
		if(empty($data['id']))
			$errorMessage['id'] = "Dimension is required.";
		
		if(empty($errorMessage)):
			$this->printJson($this->fir->updateDimensionSequance($data));			
		endif;
    }
    
    public function addFirReading($id){
        $this->data['firData']=$firData = $this->fir->getFIRMasterDetail($id);
        $paramData = $this->fir->getFIRDimensionData(['fir_id'=>$id]);
        
        $controlMethodArray=[];
        
        $this->data['paramData'] = $paramData;
        $this->data['dataRow'] = $this->fir->getFirReading($id);
        $this->data['empData'] = $this->employee->getEmpList();
        $this->load->view($this->fir_reading, $this->data);
    }

    /* Updated By :- Sweta @29-03-2024 */
    public function saveFirReading(){
        $data = $this->input->post();
        $errorMessage = Array();

        if(empty($data['inspector_id']))
            $errorMessage['inspector_id'] = "Inspected By is required.";

        $insParamData = $this->fir->getFIRDimensionData(['fir_id'=>$data['fir_id']]);
        if(count($insParamData) <= 0)
            $errorMessage['general'] = "Item Parameter is required.";
            
		if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $pre_inspection = Array();$param_ids = Array();$data['observation_sample'] = '';$reportTime =[];
            if(!empty($insParamData)):
                foreach($insParamData as $row):
                    $param = Array();
                    
                    for($j = 1; $j <=$data['sample_qty']; $j++):
                        $param[] = $data['sample'.$j.'_'.$row->dimension_id];
                        unset($data['sample'.$j.'_'.$row->dimension_id]);
                    endfor;
                    $param[] = $data['inspector_id'];

                    $param[] = $data['remark_'.$row->dimension_id];
                    unset($data['remark_'.$row->dimension_id]);

                    $pre_inspection[$row->dimension_id] = $param;
                    $param_ids[] = $row->dimension_id;
                endforeach;
            endif;
            unset($data['sample_size']);
            $data['parameter_ids'] = implode(',',$param_ids);
            $data['observation_sample'] = json_encode($pre_inspection);
            $data['param_count'] = count($param_ids);
            $data['created_by'] = $this->session->userdata('loginId');
            $this->printJson($this->fir->saveFirReading($data));
        endif;
    }
    
    /* Updated By :- Sweta @29-03-2024 */
    public function firReadingPrint($id,$highlight=0,$merge_pdf=""){
        $dataRow =  $this->fir->getFirReading($id);		
        $firData = $this->fir->getFIRMasterDetail($id);
        $pfcProcess = $this->item->getPrdProcessDataProductProcessWise(['item_id' =>$firData->item_id,'process_id'=>$firData->in_process_id]);
		$paramData = $this->fir->getFIRDimensionData(['fir_id'=>$id]);
		$companyData = $this->purchaseOrder->getCompanyInfo();
		$logo=base_url('assets/images/logo.png');
        $autoNumber = n2yFir(date("Y",strtotime($dataRow->trans_date))).n2m(date("m",strtotime($dataRow->trans_date)));

        $sample_qty = floatval($dataRow->sample_qty); //($dataRow->sample_qty > 10) ? floatval($dataRow->sample_qty) : 10;
        $htmlHeader  = '<table class="table">
                    <tr>
                        <td style="width:15%;"><img src="' . $logo . '" style="max-height:40px;"></td>
                        <td class="org_title text-center" style="font-size:1.5rem;">FINAL INSPECTION REPORT</td>
                        <td style="width:15%;"></td>
                    </tr>
                </table>';
          
		$mpdf = new \Mpdf\Mpdf();
		$pdfFileName = $dataRow->fir_number.'.pdf';
		$stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
		$mpdf->WriteHTML($stylesheet,1);
		$mpdf->SetDisplayMode('fullpage');

        $pageCount = ceil($sample_qty/10);
        $i = 1; 
        for($page = 1;$page<=$pageCount;$page++){
            $colspan = ($page == $pageCount && (($sample_qty - ($pageCount-1)*10) > 0))?($sample_qty - ($pageCount-1)*10):10;

                if(empty($merge_pdf)){            
                    $pdfData='<table class="table item-list-bb">
                        <tr class="text-left">
                            <th style="width:15%" class="bg-light">Part Description</th>
                            <td style="width:20%">'.(!empty($dataRow->item_name) ? $dataRow->item_name : "").'</td>
                            <th style="width:10%" class="bg-light">P.O. No.</th>
                            <td style="width:15%">'.(!empty($firData->po_no) ? $firData->po_no : "").'</td>      
                            <th style="width:10%" class="bg-light">Material Spec.</th>
                            <td style="width:10%">'.(!empty($dataRow->material_grade) ? $dataRow->material_grade : "").'</td>
                            <th style="width:10%" class="bg-light">Date</th>
                            <td style="width:10%">'.(!empty($dataRow->trans_date) ? formatDate($dataRow->trans_date) : '').'</td>
                        </tr>
                        <tr class="text-left">
                            <th class="bg-light">Drg No.</th>
                            <td>'.(!empty($dataRow->drawing_no) ? $dataRow->drawing_no : "").'</td>         
                            <th class="bg-light">Rev. No.</th>
                            <td>'.(!empty($dataRow->rev_no) ? $dataRow->rev_no : "").'</td>
                            <th class="bg-light">P.O. Qty.</th>
                            <td>'.(!empty($firData->po_qty) ? floatval($firData->po_qty) : "").'</td>
                            <th class="bg-light">PO Line</th>
                            <td>'.(!empty($firData->po_line) ? $firData->po_line : "").'</td>                        
                        </tr>
                        <tr class="text-left">
                            <th class="bg-light">FIR Number</th>
                            <td>'.(!empty($dataRow->fir_number) ? $dataRow->fir_number : "").'</td>
                            <th class="bg-light">Die/ Pattern No.</th>
                            <td>'.(!empty($dataRow->item_code) ? $dataRow->item_code : "").'</td>
                            <th class="bg-light">Inspected Qty.</th>
                            <td>'.(!empty($firData->qty) ? $firData->qty : "").'</td>
                            <th class="bg-light">Accepted Qty.</th>
                            <td>'.(!empty($firData->qty) ? $firData->qty : "").'</td>
                        </tr>
                    </table>';
                
                }else{             
                    $pdfData='<table class="table">
                        <tr><td class="fs-18 text-center" style="letter-spacing: 2px;font-weight:bold;padding:0px !important;">FIR Readings</td></tr>
                    </table>';                    
                }

                $pdfData.='<table class="table item-list-bb" style="margin-top:4px;">
                    <thead>
                        <tr class="bg-light">
                            <th rowspan="2">Balloon No</th>
                            <th rowspan="2">Drawing Dimension</th>
                            <th rowspan="2">Min.</th>
                            <th rowspan="2">Max.</th>
                            <th colspan="'.$colspan.'">Actual Dimension</th>
                            <th rowspan="2">Measuring Instrument</th>
                            <th rowspan="2">Remarks</th>
                        </tr>
                        <tr class="bg-light">';
                            for ($j = $i; $j < ($colspan+$i); $j++) {
                                $pdfData.= '<th>' . $autoNumber.$j . '</th>';
                            }
                        $pdfData.='</tr>
                    </thead>
                    <tbody>';
                    
                        foreach ($paramData as $param) :
                            $char_class='';
                            if(!empty($dataRow->observation_sample)){
                                $os = json_decode($dataRow->observation_sample);
                            } 
                            if(!empty($param->char_class)){ 
                                $char_class='<img src="' . base_url('assets/images/symbols/'.$param->char_class.'.png') . '" style="width:20px;display:inline-block;vertical-align:middle;" />'; 
                            }
                            
                            $other_req = (!empty($param->other_req) ? $param->other_req : '');
							$remarkTd = '';
							
                            $pdfData.='<tr>
                                    <td>'. $param->drg_balloon_no .'</td>
                                    <td>'. $param->product_param.' '.(($param->requirement == 4) ? $other_req : '') .'</td>
                                    <td>'. (($param->requirement == 1 || $param->requirement == 2) ? $param->min_req : '') .'</td>
                                    <td>'. (($param->requirement == 1 || $param->requirement == 3) ? $param->max_req : '') .'</td>';
                                        for ($j = $i; $j < ($colspan+$i); $j++) {
                                            $cls='';
                                            if($param->requirement==1){ 
                                                if(!empty($os->{$param->dimension_id}[$j-1])){
                                                    if(($param->max_req >= $os->{$param->dimension_id}[$j-1] && $param->min_req <= $os->{$param->dimension_id}[$j-1]) || ($os->{$param->dimension_id}[$j-1] == ""))
                                                    {$cls = "" ;}else{ $cls = ($highlight == 1) ? "bg-danger" : ""; }
                                                }
                                            }
                                            if($param->requirement==2){ 
                                                if(!empty($os->{$param->dimension_id}[$j-1])){
                                                    if(($param->min_req <= $os->{$param->dimension_id}[$j-1]) || ($os->{$param->dimension_id}[$j-1] == ""))
                                                    {$cls = "" ;}else{ $cls = ($highlight == 1) ? "bg-danger" : ""; }
                                                }
                                            }
                                            if($param->requirement==3){ 
                                                if(!empty($os->{$param->dimension_id}[$j-1])){
                                                    if(($param->max_req >= $os->{$param->dimension_id}[$j-1]) || ($os->{$param->dimension_id}[$j-1]) == "")
                                                    {$cls = "" ;}else{ $cls = ($highlight == 1) ? "bg-danger" : ""; } 
                                                }
                                            }

                                            $pdfData.= '<td class="'.$cls.' text-center">'. (!empty($os->{$param->dimension_id}[$j-1])?$os->{$param->dimension_id}[$j-1]:'') .'</td>';
                                        
											$remarkTd = '<td class="text-center">'. (!empty($os->{$param->dimension_id}[floatval($dataRow->sample_qty) + 1])?$os->{$param->dimension_id}[floatval($dataRow->sample_qty) + 1]:'').'</td>';
										}
                            $pdfData.='<td class="text-center" style="width:150px;">'.$param->fir_measur_tech.'</td>
                                    '.$remarkTd.'
                                </tr>';
                        endforeach;
            $pdfData.='</tbody></table>';

			$htmlFooter = '<table class="table top-table" style="margin-top:5px;border-top:1px solid #000;">
		                <tr>
                            <td style="width:50%;text-align:center;">'.(!empty($dataRow->inspector_name)?$dataRow->inspector_name:'').'</td>
                            <td style="width:50%;text-align:center;">'.(!empty($dataRow->approve_name)?$dataRow->approve_name:'').'</td>
                        </tr>
        		        <tr>
                            <th style="width:50%;">Inspected By</th>
                            <th style="width:50%;">Approved By</th>
                        </tr>
						<tr>
							<td style="width:50%;border-top:1px solid #000;">FIR No: '.$dataRow->fir_number.'</td>
							<td style="width:50%;border-top:1px solid #000;text-align:right;">Page No. {PAGENO}/{nbpg}</td>
						</tr>
					</table>';
					
            $mpdf->SetHTMLHeader($htmlHeader);
            $mpdf->SetHTMLFooter($htmlFooter);      
            $mpdf->AddPage('L','','','','',5,5,25,22,10,5,'','','','','','','','','','A4-L');
            $mpdf->WriteHTML($pdfData);   
            $i = $i+10;
        }  

        if(!empty($merge_pdf)){
            return $pdfData;
        }

        $mpdf->Output($pdfFileName,'I');	
    }

    /* Updated By :- Sweta @29-03-2024 */
    public function getFirDimensionData(){
        $data = $this->input->post();
        $empData = $this->employee->getEmpList();
        $paramData =  $this->fir->getFIRDimensionData(['fir_id'=>$data['fir_id']]);
        $dataRow = $this->fir->getFirReading($data['fir_id']);
        
        $tbodyData=""; $i=1; $tbcnt=1;
        
        $theadData ='<tr style="text-align:center;">
                <th rowspan="2" style="width:50%">#</th>
                <th rowspan="2" style="width:50%">Balloon No.</th>
                <th rowspan="2" style="width:50%">Drawing Dimension</th>
                <th rowspan="2" style="width:50%">Min.</th>
                <th rowspan="2" style="width:50%">Max.</th>
                <th rowspan="2" style="width:50%">Other</th>
                <th colspan="'.$data['sample_qty'].'">Observation on Samples</th>
                <th rowspan="2" style="width:50%">Measurement Tech.</th>
                <th rowspan="2" style="width:50%">Remarks</th>
            </tr>   
            <tr style="text-align:center;">';
                for ($c = 1; $c <= $data['sample_qty']; $c++) :
                    $theadData .='<th style="min-width:200px;">'.($c).'</th>';
                endfor;
        $theadData .='</tr>';
        
        if (!empty($paramData)) :
            foreach ($paramData as $row) :
                $obj = new StdClass;
                $cls = "";
                if (!empty($row->lower_limit) or !empty($row->upper_limit)) :
                    $cls = "floatOnly";
                endif;
                if (!empty($dataRow)) :
                    $obj = json_decode($dataRow->observation_sample);
                endif;
                $char_class=''; if(!empty($row->char_class)){ $char_class='<img src="' . base_url('assets/images/symbols/'.$row->char_class.'.png') . '" style="width:20px;display:inline-block;vertical-align:middle;" />'; }

                $tbodyData .= '<tr>
                                <td style="text-align:center;">' . $i++ . '</td>
                                <td>' . $row->drg_balloon_no . '</td>
                                <td>' . $row->product_param . '</td>
                                <td>' . (($row->requirement == 1 || $row->requirement == 2) ? $row->min_req : '') . '</td>
                                <td>' . (($row->requirement == 1 || $row->requirement == 3) ? $row->max_req : '') . '</td>
                                <td>' . (($row->requirement == 4) ? $row->other_req : '')  . '</td>';
                for ($c = 0; $c < $data['sample_qty']; $c++) :
                    if (!empty($obj->{$row->dimension_id})) :
                        $tbodyData .= '<td><input type="text" tabindex="'.(($c*10)+$tbcnt).'" name="sample' . ($c + 1) . '_' . $row->dimension_id . '" id="sample' . ($c + 1) . '_' . $i . '" class="form-control text-center parameter_limit' . $cls . '" value="' . $obj->{$row->dimension_id}[$c] . '" data-min="' . $row->min_req . '" data-max="' . $row->max_req . '" data-requirement="' . $row->requirement . '" data-row_id ="' . $i . '" ></td>';
                    else :
                        $tbodyData .= '<td><input type="text" tabindex="'.(($c*10)+$tbcnt).'" name="sample' . ($c + 1) . '_' . $row->dimension_id . '" id="sample' . ($c + 1) . '_' . $i . '" class="form-control text-center parameter_limit' . $cls . '" value=""  data-min="' . $row->min_req . '" data-max="' . $row->max_req . '" data-requirement="' . $row->requirement . '" data-row_id ="' . $i . '"></td>';
                    endif;
                endfor;

                $tbodyData .= '<td>' . $row->fir_measur_tech . '</td>
                            <td><input type="text" name="remark_'.$row->dimension_id.'"" id="remark_'.$row->id.'"" class="form-control" value="' . (!empty($obj->{$row->dimension_id})?$obj->{$row->dimension_id}[$c +1] : '') . '"></td>
                        </tr>';
            endforeach;
        endif;
        $tbcnt++;
        $this->printJson(['status'=>1,'tbodyData'=>$tbodyData,'theadData'=>$theadData]);
    }
    
    public function approveFir(){
		$data = $this->input->post();
		$this->printJson($this->fir->approveFir($data));
	}

    public function printForm(){
		$data = $this->input->post();
        $this->data['id'] = $data['id'];
        $this->load->view($this->print_form, $this->data);
	}
	
	public function printExcel($id,$highlight=0){
		$dataRow =  $this->fir->getFirReading($id);		
        $firData = $this->fir->getFIRMasterDetail($id);
        $pfcProcess = $this->item->getPrdProcessDataProductProcessWise(['item_id' =>$firData->item_id,'process_id'=>$firData->in_process_id]);
		$paramData = $this->fir->getFIRDimensionData(['fir_id'=>$id]);
		$companyData = $this->purchaseOrder->getCompanyInfo();
		$logo=base_url('assets/images/logo.png');
        $autoNumber = n2y(date("Y",strtotime($dataRow->trans_date))).n2m(date("m",strtotime($dataRow->trans_date)));
		
		$sample_qty = ($dataRow->sample_qty > 10) ? floatval($dataRow->sample_qty) : 10;
		
		$pageCount = ceil($sample_qty/10);
        $i = 1; 
		for($page = 1;$page<=$pageCount;$page++){
            $colspan = ($page == $pageCount && (($sample_qty - ($pageCount-1)*10) > 0))?($sample_qty - ($pageCount-1)*10):10;
			$htmlData	= '<table class="table" border="1">
								<tr>
									<td colspan="16" style="font-size:15px;text-align:center;">FINAL INSPECTION REPORT</td>
								</tr>
							</table>
							<table class="table item-list-bb" border="1">
								<tr class="text-left">
									<th colspan="2" class="bg-light">Part Description</th>
									<td colspan="2">'.(!empty($dataRow->item_name) ? $dataRow->item_name : "").'</td>
									<th colspan="2" class="bg-light">P.O. No.</th>
									<td colspan="2">'.(!empty($firData->po_no) ? $firData->po_no : "").'</td>      
									<th colspan="2" class="bg-light">Material Spec.</th>
									<td colspan="2">'.(!empty($dataRow->material_grade) ? $dataRow->material_grade : "").'</td>
									<th colspan="2" class="bg-light">Date</th>
									<td colspan="2">'.(!empty($dataRow->trans_date) ? formatDate($dataRow->trans_date) : '').'</td>
								</tr>
								<tr class="text-left">
									<th colspan="2" class="bg-light">Drg No.</th>
									<td colspan="2">'.(!empty($dataRow->drawing_no) ? $dataRow->drawing_no : "").'</td>         
									<th colspan="2" class="bg-light">Rev. No.</th>
									<td colspan="2">'.(!empty($dataRow->rev_no) ? $dataRow->rev_no : "").'</td>
									<th colspan="2" class="bg-light">P.O. Qty.</th>
									<td colspan="2">'.(!empty($firData->po_qty) ? floatval($firData->po_qty) : "").'</td>
									<th colspan="2" class="bg-light">PO Line</th>
									<td colspan="2">'.(!empty($firData->po_line) ? $firData->po_line : "").'</td>                        
								</tr>
								<tr class="text-left">
									<th colspan="2" class="bg-light">FIR Number</th>
									<td colspan="2">'.(!empty($dataRow->fir_number) ? $dataRow->fir_number : "").'</td>
									<th colspan="2" class="bg-light">Die/ Pattern No.</th>
									<td colspan="2">'.(!empty($dataRow->item_code) ? $dataRow->item_code : "").'</td>
									<th colspan="2" class="bg-light">Inspected Qty.</th>
									<td colspan="2">'.(!empty($firData->qty) ? $firData->qty : "").'</td>
									<th colspan="2" class="bg-light">Accepted Qty.</th>
									<td colspan="2">'.(!empty($firData->qty) ? $firData->qty : "").'</td>
								</tr>
							</table>';
						
			$htmlData	.='<table class="table item-list-bb" border="1" style="margin-top:4px;">
							<thead>
								<tr class="bg-light">
									<th rowspan="2">Balloon No</th>
									<th rowspan="2">Drawing Dimension</th>
									<th rowspan="2">Min.</th>
									<th rowspan="2">Max.</th>
									<th colspan="'.$colspan.'">Actual Dimension</th>
									<th rowspan="2">Measuring Instrument</th>
									<th rowspan="2">Remarks</th>
								</tr>
								<tr class="bg-light">';
									for ($j = $i; $j < ($colspan+$i); $j++) {
										$htmlData.= '<th>' . $autoNumber.$j . '</th>';
									}
								$htmlData.='</tr>
							</thead>
							<tbody>';
							foreach ($paramData as $param) :
								$char_class='';
								if(!empty($dataRow->observation_sample)){
									$os = json_decode($dataRow->observation_sample);
								} 
								if(!empty($param->char_class)){ 
									$char_class='<img src="' . base_url('assets/images/symbols/'.$param->char_class.'.png') . '" style="width:20px;display:inline-block;vertical-align:middle;" />'; 
								}
								
								$other_req = (!empty($param->other_req) ? $param->other_req : '');
								$remarkTd = '';
								
								$htmlData.='<tr>
										<td>'. $param->drg_balloon_no .'</td>
										<td>'. htmlentities($param->product_param).' '.(($param->requirement == 4) ? $other_req : '') .'</td>
										<td>'. (($param->requirement == 1 || $param->requirement == 2) ? $param->min_req : '') .'</td>
										<td>'. (($param->requirement == 1 || $param->requirement == 3) ? $param->max_req : '') .'</td>';
											for ($j = $i; $j < ($colspan+$i); $j++) {
												$cls='';
												if($param->requirement==1){ 
													if(!empty($os->{$param->dimension_id}[$j-1])){
														if(($param->max_req >= $os->{$param->dimension_id}[$j-1] && $param->min_req <= $os->{$param->dimension_id}[$j-1]) || ($os->{$param->dimension_id}[$j-1] == ""))
														{$cls = "" ;}else{ $cls = ($highlight == 1) ? "bg-danger" : ""; }
													}
												}
												if($param->requirement==2){ 
													if(!empty($os->{$param->dimension_id}[$j-1])){
														if(($param->min_req <= $os->{$param->dimension_id}[$j-1]) || ($os->{$param->dimension_id}[$j-1] == ""))
														{$cls = "" ;}else{ $cls = ($highlight == 1) ? "bg-danger" : ""; }
													}
												}
												if($param->requirement==3){ 
													if(!empty($os->{$param->dimension_id}[$j-1])){
														if(($param->max_req >= $os->{$param->dimension_id}[$j-1]) || ($os->{$param->dimension_id}[$j-1]) == "")
														{$cls = "" ;}else{ $cls = ($highlight == 1) ? "bg-danger" : ""; } 
													}
												}

												$htmlData.= '<td class="'.$cls.' text-center">'. (!empty($os->{$param->dimension_id}[$j-1])?$os->{$param->dimension_id}[$j-1]:'') .'</td>';
											
												$remarkTd = '<td class="text-center">'. (!empty($os->{$param->dimension_id}[floatval($dataRow->sample_qty) + 1])?$os->{$param->dimension_id}[floatval($dataRow->sample_qty) + 1]:'').'</td>';
											}
								$htmlData.='<td class="text-center">'.$param->fir_measur_tech.'</td>
										'.$remarkTd.'
									</tr>';
							endforeach;
				$htmlData.='</tbody></table>
							<table class="table top-table" style="margin-top:5px;border-top:1px solid #000;" border="1">
								<tr></tr>
								<tr></tr>
								<tr>
									<td colspan="8" style="width:50%;text-align:center;">'.(!empty($dataRow->inspector_name)?$dataRow->inspector_name:'').'</td>
									<td colspan="8" style="width:50%;text-align:center;">'.(!empty($dataRow->approve_name)?$dataRow->approve_name:'').'</td>
								</tr>
								<tr>
									<th colspan="8" style="width:50%;">Inspected By</th>
									<th colspan="8" style="width:50%;">Approved By</th>
								</tr>
							</table>';
		}
		
		$inspectionArr = ['htmlData'=>$htmlData];
		if(!empty($inspectionArr)){
			foreach($inspectionArr as $insp)
			{			
				$excelTable = $insp;
				$xls_filename = '/final_inspection' . $id . '.xls';
				
				header('Content-Type: application/vnd.ms-excel');
				header('Content-Disposition: attachment; filename='.$xls_filename);
				header('Pragma: no-cache');
				header('Expires: 0');
				echo $excelTable; exit;
			}
		}
	}
}
