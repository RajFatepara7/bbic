<?php
class NpdJobcard extends MY_Controller{

    private $indexPage = "production/npd_job/index";
    private $formPage = "production/npd_job/form";
    private $issue_material = "production/npd_job/issue_material";
    private $jobDetail = "production/npd_job/jobcard_detail";
    private $storeLocation = "production/npd_job/store_location";
    private $foundry_issue_form = "production/npd_job/foundry_issue_form";

    public function __construct(){
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "NPD Jobcard";
		$this->data['headData']->controller = "production/npdJobcard";
	}
	
	public function index(){
        $this->data['headData']->pageUrl = "production/npdJobcard";
        $this->data['tableHeader'] = getProductionHeader("npdJobcard");
        $this->load->view($this->indexPage,$this->data);
    }

    public function getDTRows($status=0){
        $data = $this->input->post(); $data['status'] = $status;
        $result = $this->npdJobcard->getDTRows($data);
        $sendData = array();$i=1;
        foreach($result['data'] as $row):
            $row->sr_no = $i++;
            $row->controller = $this->data['headData']->controller;
            $sendData[] = getNpdJobcardData($row);
        endforeach;
        $result['data'] = $sendData;
        $this->printJson($result);
    }

    public function addJobcard(){
        $this->data['jobPrefix'] = "NJC-" . n2y(date('Y'));
        $this->data['jobNo'] = sprintf('%04d', $this->npdJobcard->getNextJobNo(2));
        $this->data['productData'] = $this->item->getItemList(1);
        $this->load->view($this->formPage,$this->data);
    }

    public function save(){
        $data = $this->input->post();
        $errorMessage = array();

        if(empty($data['product_id'])){ $errorMessage['product_id'] = "Product is required.";}
        if(empty($data['stock_type'])){ $errorMessage['stock_type'] = "Stock Type is required.";}
		if(empty($data['qty']) || $data['qty'] == "0.000") {$errorMessage['qty'] = "Quantity is required.";}
		if(empty($data['job_date'])):
			$errorMessage['job_date'] = "Date is required.";
		else:
		    if(($data['job_date'] < $this->startYearDate) OR ($data['job_date'] > $this->endYearDate) )
			    $errorMessage['job_date'] = "Invalid Date";
		endif;

        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $data['created_by'] = $this->session->userdata('loginId');
            $this->printJson($this->npdJobcard->save($data));
        endif;
    }

    public function edit(){
        $id = $this->input->post('id');        
        $this->data['jobPrefix'] = "NJC-" . n2y(date('Y'));
        $this->data['jobNo'] = sprintf('%04d', $this->npdJobcard->getNextJobNo(2));
        $this->data['dataRow'] = $this->npdJobcard->getJobCard($id);
        $this->data['productData'] = $this->item->getItemList(1);
        $this->load->view($this->formPage,$this->data);
    }

    public function delete(){
        $id = $this->input->post('id');
        if(empty($id)):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:
            $this->printJson($this->npdJobcard->delete($id));
        endif;
    }

    public function issueMaterial(){
        $data = $this->input->post();
        $this->data['jobData'] = $jobData = $this->npdJobcard->getJobcard($data['id']);
        $this->data['itemBomData'] = $this->item->getItemList(3);
        $this->data['jobBomData'] = $this->jobMaterialIssue->getJobRmData(['job_card_id'=>$data['id']]);
        $this->data['issueData'] = $this->jobMaterialIssue->getMaterialIssueData(['job_card_id'=>$data['id']]);
        $this->load->view($this->issue_material,$this->data);
    }

    public function getBatchWiseStockData(){
        $data = $this->input->post();
        $stockData = $this->store->getItemStockBatchWise(['item_id' => $data['rm_item_id'],'stock_required'=>1]);
        $tbodyData="";
        if(!empty($stockData)){
            $i=1;
            foreach($stockData as $row){
                $tbodyData .= '<tr>
                    <td>
                        <input type="checkbox" id="md_ch_'.$i.'" name="batch_no[]" class="filled-in batchCheck chk-col-success" value="'.$row->batch_no.'"  data-rowid="'.$i.'"><label for="md_ch_'.$i.'" class="mr-3"></label>
                        <input type="hidden" id="location_id'.$i.'"  name="location_id[]" value="'.$row->location_id.'" class="checkStatus'.$i.'" disabled>
                        <input type="hidden" id="stock_qty'.$i.'"  name="stock_qty[]" value="'.$row->qty.'" class="checkStatus'.$i.'"  disabled>
                    </td>
                    <td>'.$row->location.'</td>
                    <td>'.$row->store_name.'</td>
                    <td>'.$row->batch_no.'</td>
                    <td>'.$row->qty.'</td>
                    <td>
                        <input type="text" class="form-control batchQty checkStatus'.$i.'" data-rowid="'.$i.'" data-cl_stock="'.$row->qty.'"   name="batch_qty[]" id="batch_qty'.$i.'" disabled>
                        <div class="error batch_qty'.$i.'"></div>
                    </td>
                </tr>';
                $i++;
            }
        }else{
            $tbodyData.='<tr><th colspan="6">No data available.</th></tr>';
        }
        $this->printJson(['status' => 1,'tbodyData'=>$tbodyData]);
    }

    public function saveIssueMaterial(){
        $data = $this->input->post(); 
        if (empty($data['rm_item_id']))
            $errorMessage['rm_item_id'] = "item is required.";

        if(empty($data['batch_qty'])){
            $errorMessage['stock_error'] = "Material is required.";
        }
        elseif (array_sum($data['batch_qty'])<=0){
             $errorMessage['stock_error'] = "Material is required.";
        }else{
            $i=1;
            foreach($data['batch_no'] as $key=>$batch_no){
                $stockData = $this->store->getItemStockBatchWise(['item_id'=>$data['rm_item_id'],'batch_no'=>$batch_no,'location_id'=>$data['location_id'][$key],'single_row'=>1]);
                if($data['batch_qty'][$key] > $stockData->qty){
                    $errorMessage['stock_error'] = "Stock Not available.";
                }
            }
        }
             
        if (!empty($errorMessage)) :
            $this->printJson(['status' => 0, 'message' => $errorMessage]);
        else :
            $data['created_by'] = $this->session->userdata('loginId');
            $this->printJson($this->jobMaterialIssue->saveIssueMaterial($data));
        endif;
    }
    
    /* foundry metarial issue start */
    public function issueFoundryMT(){
        $data = $this->input->post();
        $this->data['jobData']=$jobData = $this->npdJobcard->getJobcard($data['id']);
        $this->data['itemBomData'] = $this->item->getItemList(3);
        
        $this->data['issueData'] = $this->jobMaterialIssue->getMaterialIssueData(['job_card_id'=>$data['id']]);
        $this->load->view($this->foundry_issue_form,$this->data);
    }

    public function getFoundryStockData($postData = ''){
        
        $postData = $this->input->post();
        if(!empty($postData['item_id'])){ $postData['item_code']=0; }
        
        $stockData = $this->foundryInward->getFoundryStockData(['item_code' => $postData['item_code'],'item_id'=>$postData['item_id'],'material_grade'=>$postData['material_grade']]);
        
        $tbodyData="";
        if(!empty($stockData)){
            $i=1;
            foreach($stockData as $row){
                $pending_qty = $row->qty - $row->issue_qty;
                $tbodyData .= '<tr>
                    <td>
                        <input type="checkbox" id="md_ch_'.$i.'" name="fi_id[]" class="filled-in foundryCheck chk-col-success" value="'.$row->id.'"  data-rowid="'.$i.'"><label for="md_ch_'.$i.'" class="mr-3"></label>
                    </td>
                    <td>'.$row->m_outward_no.'</td>
                    <td>'.formatDate($row->mo_date).'</td>
                    <td>'.$row->item_code.'</td>
                    <td>'.$row->item_description.'</td>
                    <td>'.$row->material_grade.'</td>
                    <td>'.$row->part_no.'</td>
                    <td>'.$row->mc_drw_no.'</td>
                    <td>'.$row->location.'</td>
                    <td>'.$row->batch_no.'</td>
                    <td>'.$row->prc_no.'</td>
                    <td>'.$row->pattern_no.'</td>
                    <td>'.$row->qty.'</td>
                    <td>'.$pending_qty.'</td>
                    <td>
                        <input type="text" class="form-control batchQty foundryCheckStatus'.$i.'" data-rowid="'.$i.'" data-cl_stock="'.$pending_qty.'"   name="batch_qty[]" id="batch_qty'.$i.'" disabled>
                        <input type="hidden" class="form-control  foundryCheckStatus'.$i.'" data-rowid="'.$i.'"  value="'.$row->material_grade.'"  name="material_grade[]" id="material_grade'.$i.'" disabled>
                        <div class="error batch_qty'.$i.'"></div>
                    </td>
                </tr>';
                $i++;
            }
        }else{
            $tbodyData.='<tr><th colspan="15">No data available.</th></tr>';
        }
        $this->printJson(['status' => 1,'tbodyData'=>$tbodyData]);
    }

    public function saveFoundryMT(){
        $data = $this->input->post(); 

        if(empty($data['batch_qty'])){
            $errorMessage['stock_error'] = "Material is required.";
        }
        elseif (array_sum($data['batch_qty'])<=0){
             $errorMessage['stock_error'] = "Material is required.";
        }else{
            $i=1;
            foreach($data['fi_id'] as $key=>$fi_id){
                $fiData = $this->foundryInward->inwardData($fi_id);
                if($data['batch_qty'][$key] > ($fiData->qty - $fiData->issue_qty)){
                    $errorMessage['stock_error'] = "Stock Not available.";
                }
                $data['rm_item_id'] = $fiData->item_id;
                $data['batch_no'][$key] = $fiData->batch_no;
            }

            if(count(array_unique($data['material_grade'])) > 1){
                $errorMessage['stock_error'] = "Multiple Material Grade not alloweded";
            }
        }
             
        if (!empty($errorMessage)) :
            $this->printJson(['status' => 0, 'message' => $errorMessage]);
        else :
            $data['created_by'] = $this->session->userdata('loginId');
            $this->printJson($this->jobMaterialIssue->saveFoundryMT($data));
        endif;
    }
    /* foundry metarial issue end */

    public function view($id){
        $this->data['headData']->pageUrl = "production/npdJobcard";
        $jobCardData = $this->npdJobcard->getJobCard($id);
        $this->data['dataRow'] = $jobCardData;
		$this->data['processList'] = $this->process->getProcessList();
        $this->data['machineList'] = $this->item->getItemList(5);
        $this->data['operatorList'] = $this->employee->getMachineOperatorList();
        $this->data['logData'] = $this->npdJobcard->getNpdJobTransDetail($id);
        $this->load->view($this->jobDetail,$this->data);
    }

    public function saveLogDetail(){
        $data = $this->input->post();
        $errorMessage = array();

        if(empty($data['entry_date']))
            $errorMessage['entry_date'] = "Date is required.";
        if(empty($data['process_id']))
            $errorMessage['process_id'] = "Proces is required.";
        if(empty($data['machine_id']))
            $errorMessage['machine_id'] = "Machine is required.";
        if(empty($data['operator_id']))
            $errorMessage['operator_id'] = "Operator is required.";
        if(empty($data['ok_qty']) && empty($data['rejection_qty']))
            $errorMessage['ok_qty'] = "Ok Qty OR Rejection Qty is required.";     

        $jobCardData = $this->npdJobcard->getJobCard($data['job_card_id']);
        $pendingQty = ($jobCardData->qty - $jobCardData->total_rej_qty);
        $okQty  = (!empty($data['ok_qty']) ? $data['ok_qty'] : 0 );
        $rejectQty = (!empty($data['rejection_qty']) ? $data['rejection_qty'] : 0 );
      
        if(($okQty + $rejectQty) > $pendingQty){
            $errorMessage['ok_qty'] = "Invalid Qty.";
        }

        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $data['created_by'] = $this->session->userdata('loginId');
            $this->npdJobcard->saveLogDetail($data);

            $logData = $this->npdJobcard->getNpdJobTransDetail($data['job_card_id']);
            $tbodyData="";$i=1; 
            if(!empty($logData)):
                $i=1;
                foreach($logData as $row):
                    $tbodyData.= '<tr>
                                <td class="text-center">'.$i++.'</td>
                                <td class="text-center">'.formatdate($row->entry_date).'</td>
                                <td class="text-center">'.$row->process_name.'</td>
                                <td class="text-center">'.$row->item_name.'</td>
                                <td class="text-center">'.$row->emp_name.'</td>
                                <td class="text-center">'.$row->ok_qty.'</td>
                                <td class="text-center">'.$row->rejection_qty.'</td>
                                <td class="text-center">'.$row->remark.'</td>
                                <td class="text-center">
                                    <button type="button" onclick="trashLogdetail('.$row->id.','.$row->job_card_id.');" class="btn btn-outline-danger waves-effect waves-light btn-delete permission-remove"><i class="ti-trash"></i></button>
                                </td>
                            </tr>';
                endforeach;
            else:
                $tbodyData.= '<tr><td colspan="11" style="text-align:center;">No Data Found</td></tr>';
            endif;
            $this->printJson(['status'=>1,"tbodyData"=>$tbodyData]);
        endif;
    }

    public function deleteLogTransdetail(){
        $data = $this->input->post();
        if(empty($data['id'])):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:            
            $this->npdJobcard->deleteLogTransdetail($data);
            $logData = $this->npdJobcard->getNpdJobTransDetail($data['job_card_id']);

            $tbodyData="";$i=1; 
            if(!empty($logData)):
                $i=1;
                foreach($logData as $row):
                    $tbodyData.= '<tr>
                                <td class="text-center">'.$i++.'</td>
                                <td class="text-center">'.formatdate($row->entry_date).'</td>
                                <td class="text-center">'.$row->process_name.'</td>
                                <td class="text-center">'.$row->item_name.'</td>
                                <td class="text-center">'.$row->emp_name.'</td>
                                <td class="text-center">'.$row->ok_qty.'</td>
                                <td class="text-center">'.$row->rejection_qty.'</td>
                                <td class="text-center">'.$row->remark.'</td>
                                <td class="text-center">
                                    <button type="button" onclick="trashLogdetail('.$row->id.','.$row->job_card_id.');" class="btn btn-outline-danger waves-effect waves-light btn-delete permission-remove"><i class="ti-trash"></i></button>
                                </td>
                            </tr>';
                endforeach;
            else:
                $tbodyData.= '<tr><td colspan="11" style="text-align:center;">No Data Found</td></tr>';
            endif;
            $this->printJson(['status'=>1,"tbodyData"=>$tbodyData]);
        endif;
    }

    public function storeLocation(){
        $id = $this->input->post('id');
        $jobcardData = $this->npdJobcard->getJobCard($id);
        $this->data['job_id'] = $id;
        $this->data['jobNo'] = $jobcardData->job_number;
        $this->data['pending_qty'] = ($jobcardData->qty - ($jobcardData->total_rej_qty  + $jobcardData->total_ok_qty));
        $this->data['product_name'] = '['.$jobcardData->product_code.'] '.$jobcardData->product_name;
        $this->data['transactionData'] = $this->npdJobcard->getStoreLocationTrans($id);
        $this->load->view($this->storeLocation, $this->data);
    }

    public function saveStoreLocation(){
        $data = $this->input->post();
        $errorMessage = array();
        $jobcardData = $this->npdJobcard->getJobCard($data['job_id']);
        $pendingQty = ($jobcardData->qty - ($jobcardData->total_rej_qty  + $jobcardData->total_ok_qty));
        if (empty($data['location_id']))
            $errorMessage['location_id'] = "Store Location is required.";
        if (!empty($data['qty']) && $data['qty'] != "0.000") :
            if ($data['qty'] > $pendingQty) :
                $errorMessage['qty'] = "Invalid Qty.";
            endif;
        else :
            $errorMessage['qty'] = "Qty is required.";
        endif;
        if (!empty($errorMessage)) :
            $this->printJson(['status' => 0, 'message' => $errorMessage]);
        else :
            $data['trans_date'] = formatDate($data['trans_date'], 'Y-m-d');
            $data['product_id'] = $jobcardData->product_id;
            $data['created_by'] = $this->session->userdata('loginId');
            $this->printJson($this->npdJobcard->saveStoreLocation($data));
        endif;
    }

    public function deleteStoreLocationTrans(){
        $id = $this->input->post('id');
        if (empty($id)) :
            $this->printJson(['status' => 0, 'message' => 'Somthing went wrong...Please try again.']);
        else :
            $this->printJson($this->npdJobcard->deleteStoreLocationTrans($id));
        endif;
    }

    public function changeNpdJobStatus(){
        $data = $this->input->post();
        if(empty($data['id'])):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:
            $this->printJson($this->npdJobcard->changeNpdJobStatus($data));
        endif;
    }
    
    function printBlankMrc($id){
        $this->data['jobData'] = $this->jobcard->getJobcard($id,'Y');
        $jobCardData = $this->data['jobData'];
        $this->data['companyData'] = $this->jobcard->getCompanyInfo();

        $this->data['materialDetail'] = $this->jobMaterialIssue->getMaterialIssueData(['job_card_id'=>$id,'batch_no'=>(($jobCardData->stock_type == 1)?'batch_no':'')]);
        $response = "";
        $logo = base_url('assets/images/logo.png');
        $icon = base_url('assets/images/favicon.png');
        $logo_text = base_url('assets/images/bb_text_logo.png');
        $this->data['letter_head'] = base_url('assets/images/letterhead-top.png');
        $this->data['letter_footer'] = base_url('assets/images/lh-footer.png');

        $pdfData = $this->load->view('production/npd_job/blank_mrc_print', $this->data, true);
        
        $htmlHeader = '<table class="table">
                            <tr>
                                <td style="width:20%;"><img src="' . $icon . '" class="img" style="height:80px;"></td>
                                <th style="width:60%;color:#E11F26;font-size:2.5em;text-align:center;"><img src="' . $logo_text . '" class="img" style="height:65px;"></th>
                                <th style="width:20%;color:#4798E8;font-size:3.5em;text-align:right;">'.$this->data['jobData']->scrap_code.'</th>
                            </tr>
                        </table>';

        $mpdf = $this->m_pdf->load();
        $pdfFileName = 'DC-REG-' . $id . '.pdf';
        $stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
        $mpdf->WriteHTML($stylesheet, 1);
        $mpdf->SetDisplayMode('fullpage');
        $mpdf->SetHTMLHeader($htmlHeader);
        $mpdf->AddPage('P', '', '', '', '', 5, 5, 27, 5, 4, 4, '', '', '', '', '', '', '', '', '', 'A4-P');
        $mpdf->WriteHTML($pdfData);
        $mpdf->Output($pdfFileName, 'I');
    }
}
?>