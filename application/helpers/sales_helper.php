<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

/* get Pagewise Table Header */
function getSalesDtHeader($page){	
	/* Sales Enquiry Header */
    $data['salesEnquiry'][] = ["name"=>"Action","style"=>"width:5%;"];
	$data['salesEnquiry'][] = ["name"=>"#","style"=>"width:5%;"];
	$data['salesEnquiry'][] = ["name"=>"Enq. No."];
    $data['salesEnquiry'][] = ["name"=>"Enq. Date"];
    $data['salesEnquiry'][] = ["name"=>"Customer Name"];
    $data['salesEnquiry'][] = ["name"=>"Item Name"];
    $data['salesEnquiry'][] = ["name"=>"Qty"];
    $data['salesEnquiry'][] = ["name"=>"Status"];
    $data['salesEnquiry'][] = ["name"=>"Remark"];

	/* Sales Quotation Header */
    $data['salesQuotation'][] = ["name"=>"Action","style"=>"width:5%;"];
	$data['salesQuotation'][] = ["name"=>"#","style"=>"width:5%;"];
	$data['salesQuotation'][] = ["name"=>"Quote No."];
    $data['salesQuotation'][] = ["name"=>"Quote Date"];
    $data['salesQuotation'][] = ["name"=>"Customer Name"];
    $data['salesQuotation'][] = ["name"=>"Product Name"];
    $data['salesQuotation'][] = ["name"=>"Qty"];
    $data['salesQuotation'][] = ["name"=>"Quote Price"];
    $data['salesQuotation'][] = ["name"=>"Confirmed Price"];
    $data['salesQuotation'][] = ["name"=>"Confirmed Date"];

    /* Proforma Invoice Header */
    $data['proformaInvoice'][] = ["name"=>"Action","style"=>"width:5%;"];
	$data['proformaInvoice'][] = ["name"=>"#","style"=>"width:5%;"];
	$data['proformaInvoice'][] = ["name"=>"Invoice No."];
    $data['proformaInvoice'][] = ["name"=>"Invoice Date"];
    $data['proformaInvoice'][] = ["name"=>"Customer Name"]; 
    $data['proformaInvoice'][] = ["name"=>"Product Name"]; 
    $data['proformaInvoice'][] = ["name"=>"Product Amount"]; 
    $data['proformaInvoice'][] = ["name"=>"Bill Amount"]; 

    /* Sales Order Header */
    $data['salesOrder'][] = ["name"=>"Action","style"=>"width:5%;"];
	$data['salesOrder'][] = ["name"=>"SO. No."];
    $data['salesOrder'][] = ["name"=>"SO. Date","style"=>"width:10%;"];
    $data['salesOrder'][] = ["name"=>"Order Type"];
    $data['salesOrder'][] = ["name"=>"Slaes Type"];
    $data['salesOrder'][] = ["name"=>"Customer Name"];
    $data['salesOrder'][] = ["name"=>"Product"];
    $data['salesOrder'][] = ["name"=>"Order Qty."];
    $data['salesOrder'][] = ["name"=>"Dispatch Qty."];
    $data['salesOrder'][] = ["name"=>"Pending Qty."];
    $data['salesOrder'][] = ["name"=>"Delivery Date"]; 
    

    /* Sales Invoice Header */
    $data['salesInvoice'][] = ["name"=>"Action","style"=>"width:5%;"];
	$data['salesInvoice'][] = ["name"=>"#","style"=>"width:5%;"];
	$data['salesInvoice'][] = ["name"=>"Invoice No."];
    $data['salesInvoice'][] = ["name"=>"Invoice Date"];
    $data['salesInvoice'][] = ["name"=>"Customer Name"]; 
    $data['salesInvoice'][] = ["name"=>"Product Name"]; 
    $data['salesInvoice'][] = ["name"=>"Product Amount"]; 
    $data['salesInvoice'][] = ["name"=>"Bill Amount"]; 


    /* Cycle Time Header */   
    /* $data['cycleTime'][] = ["name"=>"#","style"=>"width:5%;"];
    $data['cycleTime'][] = ["name"=>"Part Code"];
    $data['cycleTime'][] = ["name"=>"Manage Time","style"=>"width:20%;"]; */

    /* Tool Consumption Header */
    /* $data['toolConsumption'][] = ["name"=>"#","style"=>"width:5%;"];
    $data['toolConsumption'][] = ["name"=>"Tool Description"];
    $data['toolConsumption'][] = ["name"=>"Action","style"=>"width:20%;"]; */    
    
    /* Sales Invoice Header */
    $data['jobworkScrapInvoice'][] = ["name"=>"Action","style"=>"width:5%;"];
	$data['jobworkScrapInvoice'][] = ["name"=>"#","style"=>"width:5%;"];
	$data['jobworkScrapInvoice'][] = ["name"=>"Invoice No."];
    $data['jobworkScrapInvoice'][] = ["name"=>"Invoice Date"];
    $data['jobworkScrapInvoice'][] = ["name"=>"Customer Name"]; 
    $data['jobworkScrapInvoice'][] = ["name"=>"Bill Amount"]; 
	
	/* Responsibility Header */
    $data['responsibility'][] = ["name"=>"Action","style"=>"width:5%;"];
	$data['responsibility'][] = ["name"=>"#","style"=>"width:5%;"];
	$data['responsibility'][] = ["name"=>"Remark"];
   
    /* Purchase Enquiry Header */
    $data['rfq'][] = ["name"=>"Action","style"=>"width:5%;"];
	$data['rfq'][] = ["name"=>"#","style"=>"width:5%;"];
	$data['rfq'][] = ["name"=>"Enquiry No."];
    $data['rfq'][] = ["name"=>"Enquiry Date"];
    $data['rfq'][] = ["name"=>"Supplier Name"];
    $data['rfq'][] = ["name"=>"Item Description"];
    $data['rfq'][] = ["name"=>"Qty"];
    $data['rfq'][] = ["name"=>"Status"];

	return tableHeader($data[$page]);
}

/* Sales Enquiry Table Data */
function getSalesEnquiryData($data){
    $deleteParam = $data->trans_main_id.",'Sales Enquiry'";
    $closeParam = $data->trans_main_id.",'Sales Enquiry'";
    $edit = "";$delete = "";$close = "";$reopen = "";$quotation="";  $feasibleBtn = ""; 

    if(empty($data->trans_status)):

        $feasibleBtn = '<a href="javascript:void(0)" class="btn btn-warning btn-delete permission-remove" onclick="feasibilityRequest('.$data->id.',1);" datatip="Fesibility Request" flow="down"><i class="fas fa-paper-plane"></i></a>'; 
        $edit = '<a href="'.base_url($data->controller.'/edit/'.$data->trans_main_id).'" class="btn btn-success btn-edit permission-modify" datatip="Edit" flow="down"><i class="fa fa-edit"></i></a>';

        $delete = '<a href="javascript:void(0)" class="btn btn-danger btn-delete permission-remove" onclick="trash('.$deleteParam.');" datatip="Remove" flow="down"><i class="ti-trash"></i></a>';

    else:
        // $quotation = '<a href="'.base_url('salesQuotation/createQuotation/'.$data->trans_main_id).'" class="btn btn-info permission-write" datatip="Create Quotation" flow="down"><i class="fa fa-file-alt"></i></a>';

    endif;

    $action = getActionButton($quotation.$feasibleBtn.$edit.$delete.$close.$reopen);

    return [$action,$data->sr_no,getPrefixNumber($data->trans_prefix,$data->trans_no),date("d-m-Y",strtotime($data->trans_date)),$data->party_name,$data->item_name,$data->qty,$data->status,$data->remark];
}

/* Sales Quotation Table Data */
function getSalesQuotationData($data){
    $deleteParam = $data->trans_main_id.",'Sales Quotation'";
    $closeParam = $data->trans_main_id.",'Sales Quotation'";
    $confirm = "";$edit = "";$delete = "";$saleOrder ="";$printBtn = '';$revision = '';
    if(empty($data->confirm_by)):

        $confirm = '<a href="javascript:void(0)" class="btn btn-info confirmQuotation permission-write" data-id="'.$data->trans_main_id.'" data-quote_id="'.$data->trans_main_id.'"  data-party="'.$data->party_name.'" data-customer_id="'.$data->party_id.'" data-quote_no="'.getPrefixNumber($data->trans_prefix,$data->trans_no).'" data-quotation_date="'.date("d-m-Y",strtotime($data->trans_date)).'" data-button="both" data-modal_id="modal-lg" data-function="getQuotationItems" data-form_title="Confirm Quotation" datatip="Confirm Quotation" flow="down"><i class="fa fa-check"></i></a>';

        $edit = '<a href="'.base_url($data->controller.'/edit/'.$data->trans_main_id).'" class="btn btn-success btn-edit permission-modify" datatip="Edit" flow="down"><i class="fa fa-edit"></i></a>';
		
        $revision = '<a href="'.base_url($data->controller.'/reviseQuotation/'.$data->trans_main_id).'" class="btn btn-primary btn-edit permission-modify" datatip="Revision" flow="down"><i class="fa fa-retweet"></i></a>';

		$delete = '<a href="javascript:void(0)" class="btn btn-danger btn-delete permission-remove" onclick="trash('.$deleteParam.');" datatip="Remove" flow="down"><i class="ti-trash"></i></a>';
    else:
        if(empty($data->trans_status)):
            $saleOrder = '<a href="'.base_url('salesOrder/createOrder/'.$data->trans_main_id).'" class="btn btn-info permission-write" datatip="Create Order" flow="down"><i class="fa fa-file-alt"></i></a>';
        endif;
    endif;
	
	$printBtn = '<a class="btn btn-success btn-edit permission-approve" href="'.base_url($data->controller.'/printQuotation/'.$data->trans_main_id).'" target="_blank" datatip="Print" flow="down"><i class="fas fa-print" ></i></a>';
	
	
    $action = getActionButton($printBtn.$confirm.$revision.$edit.$delete.$saleOrder);
	
    return [$action,$data->sr_no,getPrefixNumber($data->trans_prefix,$data->trans_no),date("d-m-Y",strtotime($data->trans_date)),$data->party_name,$data->item_name,floatVal($data->qty),$data->price,$data->org_price,(!empty($data->cod_date))?date("d-m-Y",strtotime($data->cod_date)):""];
}

/* Proforma Invoice Table Data */
function getProformaInvoiceData($data){
    $deleteParam = $data->trans_main_id.",'Proforma Invoice'";

    $edit = '<a href="'.base_url($data->controller.'/edit/'.$data->trans_main_id).'" class="btn btn-success btn-edit permision-modify" datatip="Edit" flow="down"><i class="fa fa-edit"></i></a>';

    $delete = '<a href="javascript:void(0)" class="btn btn-danger btn-delete permission-remove" onclick="trash('.$deleteParam.');" datatip="Remove" flow="down"><i class="ti-trash"></i></a>';

	$print = '<a href="javascript:void(0)" class="btn btn-primary btn-edit printInvoice" datatip="Print Invoice" flow="down" data-id="'.$data->trans_main_id.'"><i class="fa fa-print"></i></a>';
	
    $action = getActionButton($print.$edit.$delete);

    return [$action,$data->sr_no,getPrefixNumber($data->trans_prefix,$data->trans_no),date("d-m-Y",strtotime($data->trans_date)),$data->party_name,$data->item_name,$data->net_amount,$data->inv_amount];
}

/* Sales Order Table Data */
function getSalesOrderData($data){
    $deleteParam = $data->trans_main_id.",'Sales Order'";
    $view = ""; $edit = ""; $delete = ""; $complete = ""; $invoiceCreate = "";$dispatch = "";
    $invoice = "";
    
	
    if(empty($data->trans_status)):
        
        $complete = '<a href="javascript:void(0)" class="btn btn-warning completeOrderItem permission-modify" data-id="'.$data->id.'" data-val="2" data-msg="Closed" datatip="Short Close" flow="down" ><i class="fa fa-check" ></i></a>';

        $dispatch = '<a href="javascript:void(0)" class="btn btn-primary createDeliveryChallan permission-write" data-id="'.$data->party_id.'" data-party_name="'.$data->party_name.'" datatip="Create Challan" flow="down"><i class="fa fa-truck" ></i></a>';

        $invoice = '<a href="javascript:void(0)" class="btn btn-primary createSalesInvoice permission-write" data-id="'.$data->party_id.'" data-party_name="'.$data->party_name.'" datatip="Create Invoice" flow="down"><i class="fa fa-file-alt" ></i></a>';

        $edit = '<a href="'.base_url($data->controller.'/edit/'.$data->trans_main_id).'" class="btn btn-success btn-edit permisssion-modify" datatip="Edit" flow="down"><i class="fa fa-edit"></i></a>';

        $delete = '<a href="javascript:void(0)" class="btn btn-danger btn-delete permission-remove" onclick="trash('.$deleteParam.');" datatip="Remove" flow="down"><i class="ti-trash"></i></a>';     
        
    endif;    

    $action = getActionButton($complete.$dispatch.$invoice.$edit.$delete);
    $orderType = "";
    $salesType = "";

    if($data->sales_type == 1):
        $orderType = "Manufacturing";
        $salesType = "Manufacturing (Domestics)";
    elseif($data->sales_type == 2):
        $orderType = "Manufacturing";
        $salesType = "Manufacturing (Export)";
    elseif($data->sales_type == 3):
        $orderType = "Job Order";
        $salesType = "Jobwork (Domestics)";
    endif;
	
	$responseData[] = $action;
	$responseData[] = getPrefixNumber($data->trans_prefix,$data->trans_no);
    $responseData[] = formatDate($data->trans_date);
    $responseData[] = $orderType;
    $responseData[] = $salesType;
    $responseData[] = $data->party_name;
    $responseData[] = $data->item_name;
    $responseData[] = $data->qty;
    $responseData[] = $data->dispatch_qty;
    $responseData[] = $data->pending_qty;
    $responseData[] = formatDate($data->cod_date); 	
	return $responseData;
}

/* Sales Invoice Table Data */
function getSalesInvoiceData($data){
    $deleteParam = $data->trans_main_id.",'Sales Invoice'";

    $edit = '<a href="'.base_url($data->controller.'/edit/'.$data->trans_main_id).'" class="btn btn-success btn-edit permission-modify" datatip="Edit" flow="down"><i class="fa fa-edit"></i></a>';

    $delete = '<a href="javascript:void(0)" class="btn btn-danger btn-delete permission-remove" onclick="trash('.$deleteParam.');" datatip="Remove" flow="down"><i class="ti-trash"></i></a>';

	$print = '<a href="javascript:void(0)" class="btn btn-primary btn-edit printInvoice permission-approve" datatip="Print Invoice" flow="down" data-id="'.$data->trans_main_id.'"><i class="fa fa-print"></i></a>';
	
    $action = getActionButton($print.$edit.$delete);

    return [$action,$data->sr_no,getPrefixNumber($data->trans_prefix,$data->trans_no),date("d-m-Y",strtotime($data->trans_date)),$data->party_name,$data->item_name,$data->net_amount,$data->inv_amount];
}

/* 
function getCycleTimeData($data){

    $cycleTime = '<button type="button" class="btn waves-effect waves-light btn-outline-primary addCycleTime" data-id="'.$data->id.'" data-product_name="'.$data->item_name.'" data-button="both" data-modal_id="modal-md" data-function="addCycleTime" data-form_title="Set Cycle Time">Set Cycle Time</button>';

    return [$data->sr_no,$data->item_code,$cycleTime];
}
 */
/* function ToolConsumption($data){

    $toolConsumption = '<button type="button" class="btn waves-effect waves-light btn-outline-primary addToolConsumption permission-modify" data-id="'.$data->id.'" data-product_name="'.$data->item_name.'" data-button="both" data-modal_id="modal-md" data-function="addToolConsumption" data-form_title="Add Tool Consumption">Add Tool Consumption</button>';

    return [$data->sr_no,$data->item_code,$toolConsumption];
} */

/* Sales Invoice Table Data */
function getScrapInvoiceData($data){
    $deleteParam = $data->id.",'Scrap Invoice'";

    $edit = '<a href="'.base_url($data->controller.'/edit/'.$data->id).'" class="btn btn-success btn-edit permission-modify" datatip="Edit" flow="down"><i class="fa fa-edit"></i></a>';

    $delete = '<a href="javascript:void(0)" class="btn btn-danger btn-delete permission-remove" onclick="trash('.$deleteParam.');" datatip="Remove" flow="down"><i class="ti-trash"></i></a>';

	$print = '<a href="javascript:void(0)" class="btn btn-primary btn-edit printInvoice permission-approve" datatip="Print Invoice" flow="down" data-id="'.$data->id.'"><i class="fa fa-print"></i></a>';
	
    $action = getActionButton($print.$edit.$delete);

    return [$action,$data->sr_no,getPrefixNumber($data->trans_prefix,$data->trans_no),date("d-m-Y",strtotime($data->trans_date)),$data->party_name,$data->net_amount];
}

function getNPDSalesEnquiryData($data){
    $feasibleAcceptBtn ='';$addFeasibleBtn='';$emailBtn = ""; $npdBtn ="";$dcftBtn="";$intRTSBtn=""; $feasiblemailBtn = "";

    if($data->trans_status == 1):
        $feasibleAcceptBtn= '<a href="javascript:void(0)" class="btn btn-warning btn-delete permission-remove" onclick="feasibilityRequest('.$data->id.',2);" datatip="Fesibility Request" flow="down"><i class=" fas fa-check-circle
        "></i></a>'; 
    elseif($data->trans_status == 2):
        $addParam = "{'id' : " . $data->id . ", 'modal_id' : 'modal-md', 'form_id' : 'feasibilityForm', 'title' : 'Add Feasibility Days','fnedit' : 'addFeasibilityDays', 'fnsave' : 'saveFeasibilityDays'}";
        $addFeasibleBtn = '<a class="btn btn-success btn-edit permission-modify" href="javascript:void(0)" datatip="Add Feasibility Days" flow="down" onclick="edit(' . $addParam . ');"><i class=" fas fa-plus"></i></a>';
        if(!empty($data->feasible)){
            $mailparam = "{'id' : " . $data->id . ", 'modal_id' : 'modal-md', 'form_id' : 'feasibilityForm', 'title' : 'Add Feasibility Days','fnedit' : 'reviewNSendMail', 'fnsave' : 'sendMail'}";
            $emailBtn = '<a class="btn btn-facebook btn-edit permission-modify" href="javascript:void(0)" datatip="Add Feasibility Days" flow="down" onclick="sendMail(' . $mailparam . ');"><i class=" icon-Mail-Forward"></i></a>';
        }
    endif;

    if($data->trans_status > 1 && !empty($data->feasible)){
        $dcftBtn = '<a  class="btn  btn-info btn-edit decideCFT" data-button="close" data-modal_id="modal-lg"  data-enq_id="'.$data->id.'" data-function="decideCFT" data-form_title="Decide CFT" data-fnsave="saveCFT" datatip = "Decide CFT"  flow="down" > <i class="fas fa-user-plus
        "></i> </a>	';
        if(!empty($data->pending_initiate) && $data->trans_status == 2){
            $intRTSBtn = '<a class="btn  btn-primary initiateRTS" data-enq_id="'.$data->id.'" datatip = "Initiate RTS"  flow="down"><i class="mdi mdi-arrow-right-drop-circle"></i></a>	';
        }
    }
    $enqNo = getPrefixNumber($data->trans_prefix,$data->trans_no);
    if($data->trans_status == 3){
        $enqNo = '<a href="'.base_url($data->controller.'/npdParts/'.$data->id).'" target="_blank">'.getPrefixNumber($data->trans_prefix,$data->trans_no).'</a>';

        if(empty($data->feasible_email_by) && !empty($data->rts_completed)){
            $feasibleMailparam = "{'id' : " . $data->id . ", 'modal_id' : 'modal-md', 'form_id' : 'feasibilityForm', 'title' : 'Feasibility Mail','fnedit' : 'feasibleMailSend', 'fnsave' : 'feasibleMailSendSave'}";
            $feasiblemailBtn = '<a class="btn btn-facebook btn-edit permission-modify" href="javascript:void(0)" datatip="Feasibility Mail" flow="down" onclick="feasibleMailSend(' . $feasibleMailparam . ');"><i class="icon-Mail-Forward"></i></a>';
        }
    }
    $action = getActionButton($feasiblemailBtn.$intRTSBtn .$dcftBtn.$emailBtn.$feasibleAcceptBtn.$addFeasibleBtn);

    return [$action,$data->sr_no, $enqNo,date("d-m-Y",strtotime($data->trans_date)),$data->party_name,$data->item_name,$data->qty,$data->status,$data->remark];

}

/* Employee Responsibility Table Data */
function getResponsibilityData($data){
    $deleteParam = $data->id.",'Responsibility'";
    $editParam = "{'id' : ".$data->id.", 'modal_id' : 'modal-md', 'form_id' : 'editEmployeeResponsibility', 'title' : 'Update Employee Responsibility'}";
    $edit = '<a class="btn btn-success btn-edit permission-modify" href="javascript:void(0)" datatip="Edit" flow="down" onclick="edit('.$editParam.');"><i class="ti-pencil-alt" ></i></a>';
    $delete = '<a href="javascript:void(0)" class="btn btn-danger btn-delete permission-remove" onclick="trash('.$deleteParam.');" datatip="Remove" flow="down"><i class="ti-trash"></i></a>';
    $action = getActionButton($edit.$delete);
    return [$action,$data->sr_no,$data->remark];
}

function getRFQData($data){
    $deleteParam = $data->ref_id.",'Purchase Enquiry'";
    $closeParam = $data->ref_id.",'Purchase Enquiry'";
    $closeParam = $data->ref_id.",'Purchase Enquiry'";
    $enqComplete = "";$edit = "";$delete = "";$close = "";$reopen = ""; $approve="";$reject="";

    $cnDate = (!empty($data->enq_ref_date))?date("d-m-Y",strtotime($data->enq_ref_date)):"";
    if(($data->confirm_status == 0)):
        $reject = '<a href="javascript:void(0)" class="btn btn-success approvePEnquiry permission-modify" data-id="'.$data->ref_id.'" data-val="3" data-msg="Reject" datatip="Reject Enquiry" flow="down"><i class="fa fa-window-close"></i></a>';     
        $enqComplete = '<a href="javascript:void(0)" class="btn btn-info btn-complete enquiryConfirmed permission-modify" data-id="'.$data->ref_id.'" data-party="'.$data->supplier_name.'" data-enqno="'.$data->enq_prefix.$data->enq_no.'" data-enqdate="'.date("d-m-Y",strtotime($data->enq_date)).'" data-button="both" data-modal_id="modal-xl" data-function="getEnquiryData" data-form_title="Purchase Enquiry Quotation" datatip="Quotation" flow="down"><i class="fa fa-check"></i></a>';
        $edit = '<a href="'.base_url($data->controller.'/edit/'.$data->ref_id).'" class="btn btn-success btn-edit permission-modify" datatip="Edit" flow="down"><i class="fa fa-edit"></i></a>';
        $delete = '<a href="javascript:void(0)" class="btn btn-danger btn-delete permission-remove" onclick="trash('.$deleteParam.');" datatip="Remove" data-tooltip="tooltip" data-placement="bottom" data-original-title="Remove" flow="down"><i class="ti-trash"></i></a>';
    endif;
    $action = getActionButton($approve.$reject.$enqComplete.$edit.$delete);
    return [$action,$data->sr_no,$data->enq_prefix.$data->enq_no.(!empty($data->sub_enq_no)?'/'.$data->sub_enq_no:''),date("d-m-Y",strtotime($data->enq_date)),$data->supplier_name,$data->item_name,$data->qty,$data->status,$data->item_remark];
}
?>