<?php
class SalesEnquiry extends MY_Controller{
    private $indexPage = 'sales_enquiry/index';
    private $enquiryForm = "sales_enquiry/form";    
    private $quotationForm = "sales_enquiry/sales_quotation";
    private $confirmQuotation = "sales_enquiry/confirm_quotation";
    private $npdIndexPage = 'sales_enquiry/npd_index';
    private $days_form = 'sales_enquiry/days_form';
    private $review_feasibility_days ='sales_enquiry/review_feasibility_days';
    private $npd_parts ="sales_enquiry/npd_parts";
    private $rfq_index ="sales_enquiry/rfq_index";
    private $decide_cft ="sales_enquiry/decide_cft";
    private $purchaseEnqForm = "purchase_enquiry/form";
    private $feasible_mail_form = "sales_enquiry/feasible_mail_form";
    
    public function __construct(){
        parent::__construct();
        $this->isLoggedin();
		$this->data['headData']->pageTitle = "Sales Enquiries";
		$this->data['headData']->controller = "salesEnquiry";
		$this->data['headData']->pageUrl = "salesEnquiry";
    }

    public function index(){
        $this->data['tableHeader'] = getSalesDtHeader($this->data['headData']->controller);    
        $this->load->view($this->indexPage,$this->data);
    }

    public function getDTRows($status = 0){
        $data = $this->input->post();$data['status'] = $status;
        $result = $this->salesEnquiry->getDTRows($data);
        $sendData = array();$i=1;
        foreach($result['data'] as $row):
            $row->sr_no = $i++;            
            if($row->trans_status == 0):
				$row->status = '<span class="badge badge-danger m-1">Pending</span>';
			elseif($row->trans_status == 1):
				$row->status = '<span class="badge badge-warning m-1">Feasibility Request</span>';
            elseif($row->trans_status == 2):
                $row->status = '<span class="badge badge-warning m-1">Feasibility Request Accepeted</span>';
            elseif($row->trans_status == 3):
                $row->status = '<span class="badge badge-warning m-1">RTS Initiated</span>';
			else:
				$row->status = '<span class="badge badge-info m-1">Closed</span>';
			endif;
            $row->controller = $this->data['headData']->controller;
            $sendData[] = getSalesEnquiryData($row);
        endforeach;        
        $result['data'] = $sendData;
        $this->printJson($result);
    }

    public function addEnquiry($lead_id=""){
        $this->data['from_entry_type'] = 0;
        $this->data['trans_prefix'] = $this->transModel->getTransPrefix(1);
        $this->data['nextTransNo'] = $this->transModel->nextTransNo(1);
        $this->data['lead_id'] = $lead_id;     
        $this->data['unitData'] = $this->item->itemUnits();     
        $this->data['itemData'] = $this->item->getItemList(1);
        $this->data['customerData'] = $this->party->getCustomerList(1,'1,2');
        $this->data['industryList'] = $this->masterDetail->getTypeforItem(1);
        $this->load->view($this->enquiryForm,$this->data);
    }

    public function save(){
        $data = $this->input->post();
        $errorMessage = array();
        if(empty($data['party_name']))
            $errorMessage['party_id'] = "Customer Name is required.";
        if(empty($data['trans_no']))
            $errorMessage['trans_no'] = 'Enquiry No. is required.';
        if(empty($data['item_name'][0]))
            $errorMessage['item_name_error'] = 'Item Name is required.';
        
        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:	
            // print_r($data);exit;
            $contactDetail = ['contact_person'=>$data['contact_person'],'contact_no'=>$data['contact_no'],'party_phone'=>$data['party_phone'],'contact_email'=>$data['contact_email']];
            $party_contact = json_encode($contactDetail);
            $masterData = [ 
                'id' => $data['enq_id'],
                'entry_type' => $data['form_entry_type'],
                'trans_prefix' => $data['trans_prefix'],
                'trans_no'=>$data['trans_no'], 
                'trans_date' => date('Y-m-d',strtotime($data['trans_date'])), 
                'party_id' => $data['party_id'],
                'party_name' => $data['party_name'],
                'party_contact'=>$party_contact,
				// 'contact_person'=>$data['contact_person'],
				// 'contact_no'=>$data['contact_no'],
				// 'contact_email'=>$data['contact_email'],
				// 'party_phone'=>$data['party_phone'],
				// 'party_email'=>$data['party_email'],
				// 'party_address'=>$data['party_address'],
				// 'party_pincode'=>$data['party_pincode'],
                'ref_by' => $data['ref_by'],
                'remark' => $data['remark'],
                'created_by' => $this->session->userdata('loginId')
            ];
                            
            $itemData = [
                'id' => $data['trans_id'],
                'from_entry_type' => $data['from_entry_type'],
                'item_id' => $data['item_id'],
                'item_type' => $data['item_type'],
                'item_code' => $data['item_code'],
                'item_name' => $data['item_name'],
                'item_desc' => $data['item_desc'],
                'hsn_code' => $data['hsn_code'],
                'price' => $data['price'],
                'gst_per' => $data['gst_per'],
                'qty' => $data['qty'],
                'unit_id' => $data['unit_id'],
                'unit_name' => $data['unit_name'],
                'item_remark' => $data['item_remark'],
                'drg_rev_no' => $data['drg_rev_no'],
                'rev_no' => $data['rev_no'],
                'batch_no' => $data['batch_no'],
                'grn_data' => $data['grn_data'],
                'cod_date' => $data['cod_date'],
                'job_card_id' => $data['job_card_id'],
                'batch_qty' => $data['batch_qty'],
                'p_or_m' => $data['p_or_m'],
                'stock_eff' => $data['stock_eff'],
                'automotive' => $data['automotive'],
                'quote_rev_no' => $data['quote_rev_no'],
                'qty_kg' => $data['qty_kg'],
                'packing_qty' => $data['packing_qty'],
                'dispatch_qty' => $data['dispatch_qty'],
                'net_amount' => $data['net_amount'],
                'created_by' => $this->session->userdata('loginId')
            ];
            $this->printJson($this->salesEnquiry->save($masterData,$itemData));
        endif;
    }

    public function edit($id){
        $this->data['dataRow'] =$dataRow = $this->salesEnquiry->getSalesEnquiry($id);
        $this->data['contactData'] = $this->party->getContactDataList($dataRow->party_id);
        $this->data['unitData'] = $this->item->itemUnits();
        $this->data['itemData'] = $this->item->getItemList(1);
        $this->data['customerData'] = $this->party->getCustomerList();
        $this->data['industryList'] = $this->masterDetail->getTypeforItem(1);
        $this->load->view($this->enquiryForm,$this->data);
    }

    public function delete(){
        $id = $this->input->post('id');
		if(empty($id)):
			$this->printJson(['status'=>0,'message'=>'Something went wrong...Please try again.']);
		else:
			$this->printJson($this->salesEnquiry->deleteEnquiry($id));
		endif;
    }

    public function closeEnquiry(){
        $id = $this->input->post('id');
		if(empty($id)):
			$this->printJson(['status'=>0,'message'=>'Something went wrong...Please try again.']);
		else:
			$this->printJson($this->salesEnquiry->closeEnquiry($id));
		endif;
    }

    public function reopenEnquiry(){
        $id = $this->input->post('id');
		if(empty($id)):
			$this->printJson(['status'=>0,'message'=>'Something went wrong...Please try again.']);
		else:
			$this->printJson($this->salesEnquiry->reopenEnquiry($id));
		endif;
    }

    public function getContactDetail(){
        $party_id = $this->input->post('party_id');
        $contactData = $this->party->getContactDataList($party_id);
        $contactOptions = '<option value="">Select</option>';
        if(!empty($contactData)){
            foreach($contactData as $row){
                $contactOptions .="<option data-row='".json_encode($row)."' value='".$row->contact_person."'>".$row->contact_person."</option>";
            }
        }
        $this->printJson(['status'=>1, "contactOptions"=>$contactOptions]);
    }
   
    public function feasibilityRequest(){
        $data = $this->input->post();
        $this->printJson($this->salesEnquiry->feasibilityRequestSave($data));
    }

    public function npdEnquiry(){
        $this->data['tableHeader'] = getSalesDtHeader($this->data['headData']->controller);    
        $this->load->view($this->npdIndexPage,$this->data);
    }

    public function getNpdEnqDTRows($status = 1){
        $data = $this->input->post();$data['status'] = $status;
        $result = $this->salesEnquiry->getNpdEnqDTRows($data);
        $sendData = array();$i=1;
        foreach($result['data'] as $row):
            $row->sr_no = $i++;         
            $cftData = $this->salesEnquiry->getEmployeeResponsibility($row->id);   
            $rtsData = $this->salesEnquiry->getEmptyRtsData($row->id);   
            
            $row->rts_completed = empty($rtsData)?1:0;
            $row->pending_initiate = !empty($cftData)?1:0;
            if($row->trans_status == 0):
				$row->status = '<span class="badge badge-danger m-1">Pending</span>';
			elseif($row->trans_status == 1):
				$row->status = '<span class="badge badge-warning m-1">Feasibility Request</span>';
            elseif($row->trans_status == 2):
                $row->status = '<span class="badge badge-warning m-1">Feasibility Request Accepeted</span>';
            elseif($row->trans_status == 3):
                $row->status = '<span class="badge badge-warning m-1">RTS Initiated</span>';
			else:
				$row->status = '<span class="badge badge-info m-1">Closed</span>';
			endif;
            $row->controller = $this->data['headData']->controller;
            $sendData[] = getNPDSalesEnquiryData($row);
        endforeach;        
        $result['data'] = $sendData;
        $this->printJson($result);
    }

    public function addFeasibilityDays(){
        $data = $this->input->post();
        $this->data['dataRow'] = $this->salesEnquiry->getEnquiryTrans($data['id']);    
        $this->load->view($this->days_form,$this->data);
    }

    public function saveFeasibilityDays(){
        $data = $this->input->post();
        $errorMessage = array();
        if(empty($data['feasible']))
            $errorMessage['feasible'] = "feasibility Days required.";
        if(empty($data['quote_days']))
            $errorMessage['quote_days'] = 'Quotation Days required.';
        
        
        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $data['feasibility_by'] = $this->session->userdata('loginId');
            $data['feasibility_at'] = date("Y-m-d H:i:s");
            $this->printJson($this->salesEnquiry->saveFeasibility($data));
        endif;
    }

    public function reviewNSendMail(){
        $data = $this->input->post();
        $this->data['dataRow'] = $this->salesEnquiry->getEnquiryTrans($data['id']);    
        $this->load->view($this->review_feasibility_days,$this->data);
    }

    public function sendMail(){

    }

    public function npdParts($id){
        $this->data['dataRow'] = $this->salesEnquiry->getEnquiryTrans($id);   
        $this->data['rtsPoints'] =  $this->salesEnquiry->getRTSPOints($id)['groupQuestions'];
        $this->data['mainHeadings'] =  $this->rtsQuestion->getMianHeadings($id);
        $this->load->view($this->npd_parts,$this->data); 
    }

    public function decideCFT(){
        $data = $this->input->post();
        $this->data['enqData'] = $this->salesEnquiry->getEnquiryTrans($data['id']);  
        $this->data['empList'] = $this->employee->getEmpList();
        $this->data['responsibilityList'] = $this->responsibility->getResponsibilityList();
        $this->data['html'] = $this->empResponsibilityHtml(['enq_id'=>$data['id']]);
        $this->load->view($this->decide_cft,$this->data); 
    }

    public function empResponsibilityHtml($data){
        $responsibilityData = $this->salesEnquiry->getEmployeeResponsibility($data['enq_id']);
        $html = '';
        if(!empty($responsibilityData)){
            $i=1;
            foreach($responsibilityData as $row){
                $rspData = $this->responsibility->getResponsibilitiesByIds($row->responsibility);
                $responsibility = implode(", ",array_column($rspData,'remark'));
                $editBtn ='<a class="btn btn-outline-success btn-edit permission-modify mr-2" href="javascript:void(0)" datatip="Edit" flow="down" onclick="editResponsibility('.$row->id.',this);"><i class="ti-pencil-alt" ></i></a>';
                $deleteBtn ='<a class="btn btn-outline-danger btn-edit permission-remove" href="javascript:void(0)" datatip="Delete" flow="down" onclick="deleteResponsibility('.$row->id.','.$row->enq_id.');"><i class="ti-trash" ></i></a>';

                $html .= '<tr>
                    <td>'.$i.'</td>
                    <td>'.$row->emp_name.'</td>
                    <td>'.$responsibility.'</td>
                    <td>'.$editBtn.$deleteBtn.'</td>
                </tr>';
                $i++;
            }
        }
        return $html;
    }

    public function saveCFT(){
        $data = $this->input->post();
        $errorMessage = array();
        if(empty($data['emp_id']))
            $errorMessage['emp_id'] = "Employee is required.";
        if(empty($data['responsibility']))
            $errorMessage['responsibility'] = 'Responsibility is required.';
        
        
        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $data['created_by'] = date("Y-m-d H:i:s");
            $result = $this->salesEnquiry->saveCFT($data);
            $result['html'] = $this->empResponsibilityHtml(['enq_id'=>$data['enq_id']]);
            $this->printJson($result);
        endif;
    }

    public function initiateRTS(){
        $data = $this->input->post();
        $data['initiate_by'] = $this->session->userdata('loginId');
        $data['initiate_at'] = date("Y-m-d H:i:s");
        $data['trans_status'] = 3;
        $this->printJson($this->salesEnquiry->initiateRTS($data));
    }

    public function rfq($id){
        $this->data['dataRow'] = $this->salesEnquiry->getEnquiryTrans($id);   
        $this->data['tableHeader'] = getSalesDtHeader('rfq');  
        $this->load->view($this->rfq_index,$this->data); 
    }

    public function getRFQDTRows($ref_id){
        $data = $this->input->post();$data['ref_id'] = $ref_id;$data['entry_type'] =2;
        $result = $this->purchaseEnquiry->getDTRows($data);
        $sendData = array();$i=1;
        foreach($result['data'] as $row):
            $row->sr_no = $i++;
            if($row->confirm_status == 0):
				$row->status = '<span class="badge badge-pill badge-danger m-1">Pending</span>';
			elseif($row->confirm_status == 1):
				$row->status = '<span class="badge badge-pill badge-primary m-1">Quotation</span>';
            elseif($row->confirm_status == 2):
                $row->status = '<span class="badge badge-pill badge-success m-1">Approve</span>';
            elseif($row->confirm_status == 3):
                $row->status = '<span class="badge badge-pill badge-warning m-1"> Rejected</span>';             
            endif;	
            $row->controller = "purchaseEnquiry";
            $sendData[] = getRFQData($row);
        endforeach;        
        $result['data'] = $sendData;
        $this->printJson($result);
    }

    public function addPurchaseEnquiry($id){
        $year = (date('m') > 3)?date('y').(date('y') +1):(date('y')-1).date('y');
        $this->data['partyData'] = $this->party->getPartyList();
        $this->data['unitData'] = $this->item->itemUnits();
        $this->data['enqPrefix'] = "ENQ".$year."/";
        $this->data['nextEnqNo'] = $this->purchaseEnquiry->nextEnqNo();
        $this->data['fgItemList'] = $this->item->getItemList();
        $this->data['rfqData'] = $this->salesEnquiry->getEnquiryTrans($id);
        $this->data['entry_type'] = 2;
        $this->load->view($this->purchaseEnqForm,$this->data);
    }

    public function editResponsibility(){
        $id = $this->input->post('id');
        $respData = $this->salesEnquiry->getResponsibilityDetail($id);
        $responsibilityList = $this->responsibility->getResponsibilityList();
        $options ='';
        foreach ($responsibilityList as $row) :
            $selected = (!empty($respData->responsibility) && in_array($row->id,explode(',',$respData->responsibility))?'selected':'');
            $options.= '<option value="' . $row->id . '" '.$selected.'>'.$row->remark . '</option>';
        endforeach;
        $respData->respOptions = $options;
        $this->printJson($respData);
    }

    public function deleteResponsibility(){
        $data = $this->input->post();
        if (empty($data['id'])) :
            $this->printJson(['status' => 0, 'message' => 'Somthing went wrong...Please try again.']);
        else :
            $result = $this->salesEnquiry->deleteResponsibility($data['id']);
            $result['html'] = $this->empResponsibilityHtml(['enq_id'=>$data['enq_id']]);
            $this->printJson($result);
        endif;
    }

    public function feasibleMailSend(){
        $data = $this->input->post();
        $this->data['dataRow'] = $this->salesEnquiry->getEnquiryTrans($data['id']);    
        $this->load->view($this->feasible_mail_form,$this->data);
    }

    public function feasibleMailSendSave(){
        $data = $this->input->post();
        $errorMessage = array();
        if(empty($data['feasibility_status']))
            $errorMessage['feasibility_status'] = "feasibility Days required.";
        if(empty($data['feasible_remark']) && $data['feasibility_status'] == 2)
            $errorMessage['feasible_remark'] = 'Reason is required.';
        
        
        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
         
            $postData['id']= $data['id'];
            $postData['feasibility_status']= $data['feasibility_status'];
            $postData['feasible_remark']= $data['feasible_remark'];
            if(!empty($data['mail_status'])){
                $data['feasible_email_by'] = $this->session->userdata('loginId');
                $data['feasible_email_at'] = date("Y-m-d H:i:s");
            }
            unset($data['mail_status']);
            $this->printJson($this->salesEnquiry->saveFeasibility($data));
        endif;
       
    }

    public function saveRTSQuestions(){
        $data = $this->input->post();  
        $errorMessage = array();
        if($data['req_status'] == '')
            $errorMessage['req_status'.$data['id']] = "Required.";
        if(empty($data['req_needs']))
            $errorMessage['req_needs'.$data['id']] = 'Required.';
        if(empty($data['responsible']))
            $errorMessage['responsible'.$data['id']] = 'Required.';
        if(empty($data['cust_comment']))
            $errorMessage['cust_comment'.$data['id']] = 'Required.';
        if(empty($data['q_status']))
            $errorMessage['q_status'.$data['id']] = 'Required.';
        
        
        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $this->printJson($this->salesEnquiry->saveRTSQuestions($data));
        endif;
       
    }
}
?>