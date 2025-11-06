<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

/* get Pagewise Table Header */
function getDispatchDtHeader($page){

    /*Packing  Header */
    $data['packingInward'][] = ["name"=>"Action","style"=>"width:5%;"];
    $data['packingInward'][] = ["name" => "#", "style" => "width:4%;", "textAlign" => "center" , "srnoPosition" => 0];
    $data['packingInward'][] = ["name" => "FG Batch No", "textAlign" => "center"];
    $data['packingInward'][] = ["name" => "Job No", "textAlign" => "center"];
    $data['packingInward'][] = ["name" => "Part", "textAlign" => "center"];
    $data['packingInward'][] = ["name" => "Qty", "textAlign" => "center"];
    $data['packingInward'][] = ["name" => "Accepted Qty", "textAlign" => "center"];
    $data['packingInward'][] = ["name" => "Unaccepted Qty", "textAlign" => "center"];

    /*Packing  Header */
    $data['fbPacking'][] = ["name"=>"Action","style"=>"width:5%;"];
    $data['fbPacking'][] = ["name" => "#", "style" => "width:4%;", "textAlign" => "center" , "srnoPosition" => 0];
    $data['fbPacking'][] = ["name" => "Date", "textAlign" => "center"];
    $data['fbPacking'][] = ["name" => "Transaction No", "textAlign" => "center"];
    $data['fbPacking'][] = ["name" => "Part", "textAlign" => "center"];
    $data['fbPacking'][] = ["name" => "Qty", "textAlign" => "center"];
    $data['fbPacking'][] = ["name" => "Remark", "textAlign" => "center"];

    /* Pending Packing */
    $data['pendingPacking'][] = ["name"=>"Action","style"=>"width:5%;"];
    $data['pendingPacking'][] = ["name" => "#", "style" => "width:4%;", "textAlign" => "center" , "srnoPosition" => 0];
    $data['pendingPacking'][] = ["name" => "Batch No", "textAlign" => "center"];
    $data['pendingPacking'][] = ["name" => "Job No", "textAlign" => "center"];
    $data['pendingPacking'][] = ["name" => "Part", "textAlign" => "center"];
    $data['pendingPacking'][] = ["name" => "Qty", "textAlign" => "center"];

    /* packing Header */
    $data['packing'][] = ["name"=>"Action","style"=>"width:5%;"];
    $data['packing'][] = ["name"=>"#","style"=>"width:5%;","textAlign"=>"center"];
    $data['packing'][] = ["name"=>"Packing No."];
    $data['packing'][] = ["name"=>"Packing Date"];
    //$data['packing'][] = ["name"=>"SO No."];
    $data['packing'][] = ["name"=>"Product Name"];
    $data['packing'][] = ["name"=>"Box Capacity"];
    $data['packing'][] = ["name"=>"Total Box"];
    $data['packing'][] = ["name"=>"Total Qty."];
    $data['packing'][] = ["name"=>"Pending Dispatch"];
    $data['packing'][] = ["name"=>"Remark"];
    
    /* packing bom Header */
    $data['packingBom'][] = ["name"=>"#","style"=>"width:5%;","textAlign"=>"center"];
    $data['packingBom'][] = ["name"=>"Product"];
    $data['packingBom'][] = ["name"=>"Action","style"=>"width:15%;","textAlign"=>"center"];
    
    /* Delivery Challan Header */
    $data['deliveryChallan'][] = ["name"=>"Action","style"=>"width:5%;"];
	$data['deliveryChallan'][] = ["name"=>"#","style"=>"width:5%;"];
	$data['deliveryChallan'][] = ["name"=>"DC. No."];
    $data['deliveryChallan'][] = ["name"=>"DC. Date"];
    $data['deliveryChallan'][] = ["name"=>"Customer Name"]; 
    $data['deliveryChallan'][] = ["name"=>"Product Name"]; 
    $data['deliveryChallan'][] = ["name"=>"Dispatch Qty."]; 
    $data['deliveryChallan'][] = ["name"=>"Note"];
    
    /* Item Header */
    $data['packingMaterial'][] = ["name"=>"Action","style"=>"width:5%;"];
    $data['packingMaterial'][] = ["name"=>"#","style"=>"width:5%;"];
    $data['packingMaterial'][] = ["name"=>"Item Code"];
    $data['packingMaterial'][] = ["name"=>"Item Name"];
    $data['packingMaterial'][] = ["name"=>"HSN Code"];
    $data['packingMaterial'][] = ["name"=>"Opening Qty"];
    $data['packingMaterial'][] = ["name"=>"Stock Qty"];
    $data['packingMaterial'][] = ["name"=>"Manage Stock"];
    
    /* Out Challan Header */
    $data['outChallan'][] = ["name"=>"Action","style"=>"width:5%;"];
    $data['outChallan'][] = ["name"=>"#","style"=>"width:5%;"];
    $data['outChallan'][] = ["name"=>"Challan No."];
    $data['outChallan'][] = ["name"=>"Challan Date"];
    $data['outChallan'][] = ["name"=>"Party Name"];
    $data['outChallan'][] = ["name"=>"Remark"];

    return tableHeader($data[$page]);
}



/* Packing Bom Data */
function getPackingBomData($data){
    $editParam = "{'id' : ".$data->id.", 'modal_id' : 'modal-lg', 'form_id' : 'editPackingBom', 'title' : 'Update Packing BOM'}";

    $btn = '<div class="btn-group" role="group" aria-label="Basic example">
                <a class="btn btn-success btn-sm btn-edit permission-modify" href="javascript:void(0)" datatip="BOM" flow="down" onclick="edit('.$editParam.');"><i class="fas fa-dolly-flatbed"></i></a>
            </div>';

    return [$data->sr_no,$data->item_code,$btn];
}

/* Delivery Challan */
function getDeliveryChallanData($data){
    $deleteParam = $data->trans_main_id.",'Delivery Challan'";
    $invoice = "";$edit = "";$delete = "";
    if(empty($data->trans_status)):
        //$invoice = '<a href="javascript:void(0)" class="btn btn-primary createInvoice permission-write" data-id="'.$data->party_id.'" data-party_name="'.$data->party_name.'" datatip="Invoice" flow="down"><i class="fa fa-file-alt" ></i></a>';    

        $edit = '<a href="'.base_url($data->controller.'/edit/'.$data->trans_main_id).'" class="btn btn-success btn-edit permission-modify" datatip="Edit" flow="down"><i class="fa fa-edit"></i></a>';

        $delete = '<a href="javascript:void(0)" class="btn btn-danger btn-delete permission-remove" onclick="trash('.$deleteParam.');" datatip="Remove" flow="down"><i class="ti-trash"></i></a>';
    endif;

    $action = getActionButton($invoice.$edit.$delete);

    return [$action,$data->sr_no,getPrefixNumber($data->trans_prefix,$data->trans_no),formatDate($data->trans_date),$data->party_name,$data->item_name,$data->qty,$data->item_remark];
}


/* Packing Header */
function getPackingInwardData($data){
    
    $acceptBtn ='' ;$tital ='Accept Packing Qty <small>[ Unaccept Qty : '.floatval($data->movement_qty - $data->packing_qty).' ]</small>';
    $param = "{'id' : ".$data->id.", 'modal_id' : 'modal-md', 'form_id' : 'aceptQty', 'title' : '".$tital."', 'fnedit' : 'acceptPacking','fnsave' : 'saveInward'}";

    $acceptBtn = '<a class="btn btn-success btn-edit permission-modify" href="javascript:void(0)" datatip="Accept Packing" flow="down" onclick="edit('.$param.');"><i class=" fas fa-check-circle" ></i></a>';

    $action = getActionButton($acceptBtn);
    return [ $action,$data->sr_no,$data->fg_batch_no,$data->job_number,$data->full_name,floatval($data->movement_qty),floatval(abs($data->packing_qty)),floatval($data->movement_qty - $data->packing_qty)];

}

/* Packing Header */
function getFBPackingData($data){
    
    $deleteParam = $data->id.",'First Box'";
    $delete = '<a href="javascript:void(0)" class="btn btn-danger btn-delete permission-remove" onclick="trashFirstBox('.$deleteParam.');" datatip="Remove" flow="down"><i class="ti-trash"></i></a>';
    $action = getActionButton($delete);
    return [ $action,$data->sr_no,formatDate($data->entry_date),$data->trans_number,$data->full_name,$data->qty,$data->remark];

}

function getPendingPackingData($data){
    $title = 'Add Packing Lot <small>[ Pending Qty : '.floatval($data->qty).' ]</small>';
    $param = "{'job_approval_id' : ".$data->job_approval_id.",'job_card_id' : ".$data->job_card_id.",'batch_no' : '".$data->batch_no."', 'modal_id' : 'modal-xl', 'form_id' : 'addLot', 'title' : '".$title."', 'fnedit' : 'addPackingLot','fnsave' : 'saveLot'}";

    $lotBtn = '<a class="btn btn-success btn-edit permission-modify" href="javascript:void(0)" datatip="Add Lot" flow="down" onclick="addPackingLot('.$param.');"><i class="fas fa-plus" ></i></a>';


    $title = 'Store to Packing Area <small>[ Pending Qty : '.floatval($data->qty).' ]</small>';
    $moveParam = "{'job_approval_id' : ".$data->job_approval_id.",'job_card_id' : ".$data->job_card_id.",'batch_no' : '".$data->batch_no."','pending_qty' : ".$data->qty.", 'modal_id' : 'modal-md', 'form_id' : 'moveQty', 'title' : '".$title."', 'fnedit' : 'movePackingQty','fnsave' : 'saveMovedPackingQty'}";
    $moveBtn = '<a class="btn btn-warning btn-edit permission-modify" href="javascript:void(0)" datatip="Move Qty" flow="down" onclick="addPackingLot('.$moveParam.');"><i class="fa fa-reply" ></i></a>';

    $action = getActionButton($lotBtn.$moveBtn);
    return [ $action,$data->sr_no,$data->batch_no,$data->job_number,$data->full_name,floatval($data->qty)];
}


/* Packing Data */
function getPackingData($data){
    $editParam = "{'id' : ".$data->id.", 'modal_id' : 'modal-lg', 'form_id' : 'editPackingOrder', 'title' : 'Update Packing Order'}";
    $edit = '<a class="btn btn-success btn-sm btn-edit permission-modify" href="'.base_url('packing/edit/'.$data->id).'" datatip="Edit" flow="down"><i class="fa fa-edit"></i></a>';

    $deleteParam = $data->id.",'Packing Order'";
    $delete = '<a href="javascript:void(0)" class="btn btn-danger btn-delete permission-remove" onclick="trash('.$deleteParam.');" datatip="Remove" flow="down"><i class="ti-trash"></i></a>';

    $print = '<a class="btn btn-info" href="'.base_url('packing/packingPrint/'.$data->id).'" target="_blank" datatip="Print" flow="down"><i class="fas fa-print" ></i></a>';
    
    $item_name = (!empty($data->item_code) ? "[".$data->item_code."] ".$data->item_name : $data->item_name);

    $action = getActionButton($print.$edit.$delete);
    return [$action,$data->sr_no,$data->trans_number,formatDate($data->trans_date),$item_name,$data->qty_box,$data->total_box,$data->total_box_qty,$data->pending_qty,$data->remark];
}

/* Item Table Data */
function getPackingItemData($data){
    $deleteParam = $data->id.",'Item'";
    $editParam = "{'id' : ".$data->id.",'item_type' :".$data->item_type.", 'modal_id' : 'modal-lg', 'form_id' : 'editItem', 'title' : 'Update Item','fnedit' : 'editPackingMaterial', 'fnsave' : 'savePackingMaterial'}";

    $editButton = '<a class="btn btn-success btn-edit permission-modify" href="javascript:void(0)" datatip="Edit" flow="down" onclick="edit('.$editParam.');"><i class="ti-pencil-alt" ></i></a>';
    $deleteButton = '<a class="btn btn-danger btn-delete permission-remove" href="javascript:void(0)" onclick="trash('.$deleteParam.');" datatip="Remove" flow="down"><i class="ti-trash"></i></a>';

    $approvalButton = '';
    if(empty($data->approved_by)){
        $approvalParam = "{'id' : ".$data->id.", 'modal_id' : 'modal-md', 'form_id' : 'itemApproval', 'title' : 'Item Approval : <br><small>".$data->item_name."</small>', 'fnedit' : 'itemApproval', 'fnsave' : 'saveItemApproval'}";
        $approvalButton = '<a class="btn btn-info btn-approval permission-modify" href="javascript:void(0)" datatip="Item Approval" flow="down" onclick="edit('.$approvalParam.');"><i class="fa fa-check" ></i></a>';
    }
    $hsnDetail = '';
	if(!empty($data->hsnDetail)){$hsnDetail = '<br><small>'.$data->hsnDetail.'</small>';}
	
    $mq = '';
    if($data->qty < $data->min_qty){ $mq = 'text-danger'; }
	$qty = '<a href="'.base_url('reports/productReport/itemWiseStock/'.$data->id).'" class="'.$mq.'">'.$data->qty.' ('.$data->unit_name.')</a>';

    $openingStock = '<button type="button" class="btn waves-effect waves-light btn-outline-primary itemOpeningStock permission-modify" data-id="'.$data->id.'" data-item_name="'.$data->item_name.'" data-button="close" data-modal_id="modal-lg" data-function="addOpeningStock" data-form_title="Opening Stock">Opening Stock</button>';
	$approvalButton = '';
    $action = getActionButton($approvalButton.$editButton.$deleteButton);    
    return [$action,$data->sr_no,$data->item_code,$data->full_name,$data->hsn_code,$data->opening_qty.' ('.$data->unit_name.')',$qty,$openingStock];
}

/* OutChallan Table Data */
function getOutChallanData($data){
    $deleteParam = $data->id.",'Challan'";    

    $edit = '<a href="'.base_url($data->controller.'/edit/'.$data->id).'" class="btn btn-success btn-edit permission-modify" datatip="Edit" flow="down"><i class="fa fa-edit"></i></a>';

    $delete = '<a href="javascript:void(0)" class="btn btn-danger btn-delete permission-remove" onclick="trash('.$deleteParam.');" datatip="Remove" flow="down"><i class="ti-trash"></i></a>';
        
    $returnParams = ['ref_id'=>$data->id];
    $returnBtn = "<a href='javascript:void(0)' class='btn btn-info returnItem permission-modify' datatip='Receive' flow='down' data-row='".json_encode($returnParams)."' ><i class='fas fa-reply'></i></a>";

    $printOutChallan = '<a class="btn btn-success btn-edit" href="'.base_url($data->controller.'/outChallan_pdf/'.$data->id).'" target="_blank" datatip="Print" flow="down"><i class="fas fa-print" ></i></a>';

    $action = getActionButton($printOutChallan.$returnBtn.$edit.$delete);
    return [$action,$data->sr_no,getPrefixNumber($data->challan_prefix,$data->challan_no),formatDate($data->challan_date),$data->party_name,$data->remark];
}
?>