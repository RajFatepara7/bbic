<?php
defined( 'BASEPATH' )OR exit( 'No direct script access allowed' );
class DeliveryChallan extends MY_Controller{	
	private $indexPage = "delivery_challan/index";
    private $challanForm = "delivery_challan/form";

	public function __construct(){
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "Delivery Challan";
		$this->data['headData']->controller = "deliveryChallan";
		$this->data['headData']->pageUrl = "deliveryChallan";
	}

    public function index(){
        $this->data['tableHeader'] = getDispatchDtHeader($this->data['headData']->controller);    
        $this->load->view($this->indexPage,$this->data);
    }

    public function getDTRows(){
        $result = $this->challan->getDTRows($this->input->post());
        $sendData = array();$i=1;
        foreach($result['data'] as $row):
            $row->sr_no = $i++;
            $row->controller = $this->data['headData']->controller;
            $sendData[] = getDeliveryChallanData($row);
        endforeach;        
        $result['data'] = $sendData;
        $this->printJson($result);
    }

    public function createChallan(){
        $data = $this->input->post();
        $orderMaster = new stdClass();
        $orderMaster = $this->party->getParty($data['party_id']);        
        $orderMaster->party_id = $data['party_id'];
        $this->data['from_entry_type'] = 4;
		$this->data['ref_id'] = implode(',',$data['ref_id']);        
        $this->data['orderItems'] = $this->salesOrder->getOrderItemsForDC($data['ref_id']);
        $this->data['orderMaster'] = $orderMaster;      
        $this->data['trans_prefix'] = $this->transModel->getTransPrefix(5);
        $this->data['nextTransNo'] = $this->transModel->nextTransNo(5);
        $this->data['customerData'] = $this->party->getCustomerList();
		$this->data['locationData'] = $this->store->getStoreLocationList();
        $this->data['itemData'] = $this->item->getItemList(1);
        $this->data['rawItemData'] = $this->item->getItemList(3);
        $this->data['unitData'] = $this->item->itemUnits();
        
        $this->load->view($this->challanForm,$this->data);
    } 

    public function addChallan(){
        $this->data['from_entry_type'] = 0;
		$this->data['ref_id'] = "";
        $this->data['trans_prefix'] = $this->transModel->getTransPrefix(5);
        $this->data['nextTransNo'] = $this->transModel->nextTransNo(5);
        $this->data['customerData'] = $this->party->getCustomerList();
		$this->data['locationData'] = $this->store->getStoreLocationList();
        $this->data['itemData'] = $this->item->getItemList(1);
        $this->data['rawItemData'] = $this->item->getItemList(3);
        $this->data['unitData'] = $this->item->itemUnits();
        $this->load->view($this->challanForm,$this->data);
    }

    public function getItemData(){
		$id = $this->input->post('itemId');
        $result = $this->item->getItem($id);
        $unitData = $this->item->itemUnit($result->unit_id);
        $result->unit_name = $unitData->unit_name;
        $result->description = $unitData->description;
		$this->printJson($result);
	}

    public function save(){
        $data = $this->input->post();
        $errorMessage = array();
		//print_r($data);exit;
        if(empty($data['dc_no']))
            $errorMessage['dc_no'] = "DC. No. is required.";
        if(empty($data['party_id']))
            $errorMessage['party_id'] = "Party Name is required.";
        if(empty($data['item_id'][0]))
            $errorMessage['item_name_error'] = "Product is required.";       
        

        if(!empty($data['item_id'])):
			$i=1;
			foreach($data['item_id'] as $key=>$value):
				if(empty($data['location_id'][$key])):
					$errorMessage['batch_no'.$i] = "Batch No is required.";
				endif;
				/* else:
					$currentStock = $this->item->getBatchNoCurrentStock($value,$data['location_id'][$key],$data['batch_no'][$key])->stock_qty;
					if(empty($data['sales_id'])):
						if($currentStock < $data['qty'][$key]):
							$errorMessage["qty".$i] = "Stock not available.";
						endif;
					else:
						if(!empty($data['trans_id'][$key])):
							$transData = $this->challan->challanTransRow($data['trans_id'][$key]);
							if($transData->qty < $data['qty'][$key]):
								$qty = $data['qty'][$key] - $transData->qty;
								if($currentStock < $qty):
									$errorMessage["qty".$i] = "Stock not available.";
								endif;
							endif;
						else:
							if($currentStock < $data['qty'][$key]):
								$errorMessage["qty".$i] = "Stock not available.";
							endif;
						endif;
					endif;
				endif; */
				$i++;
			endforeach;
		endif;

        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
			$masterData = [ 
				'id' => $data['dc_id'],
                'entry_type' => $data['entry_type'],
                'from_entry_type' => $data['reference_entry_type'],
                'ref_id' => $data['reference_id'],
                'order_type' => $data['order_type'],
				'trans_prefix' => $data['dc_prefix'],
				'trans_no' => $data['dc_no'],
				'trans_date' => date('Y-m-d',strtotime($data['dc_date'])),
				'party_id' => $data['party_id'], 
				'party_name' => $data['party_name'], 
				'transport_name' => $data['dispatched_through'], 
				'lr_no' => $data['lr_no'], 
				'vehicle_no' => $data['vehicle_no'],
				'remark' => $data['remark'],
                'created_by' => $this->session->userdata('loginId')
			];		
							
			$itemData = [
				'id' => $data['trans_id'],
				'from_entry_type' => $data['from_entry_type'],
				'ref_id' => $data['ref_id'],
				'stock_eff' => $data['stock_eff'],
				'item_id' => $data['item_id'],
				'item_name' => $data['item_name'],
				'item_type' => $data['item_type'],
				'item_code' => $data['item_code'],
				'item_desc' => $data['item_desc'],
				'hsn_code' => $data['hsn_code'],
				'gst_per' => $data['gst_per'],
				'price' => $data['price'],
				'unit_id' => $data['unit_id'],
				'unit_name' => $data['unit_name'],
				'qty' => $data['qty'],
				'location_id' => $data['location_id'],
				'batch_no' => $data['batch_no'],
				'batch_qty' => $data['batch_qty'],
				'item_remark' => $data['item_remark'],
				'grn_data' => $data['grn_data']
			];
            $this->printJson($this->challan->save($masterData,$itemData));
        endif;
    }

    public function edit($id){
        $this->data['from_entry_type'] = 0;
		$this->data['ref_id'] = "";
        $this->data['challanData'] = $this->challan->getChallan($id);
		$this->data['locationData'] = $this->store->getStoreLocationList();
        $this->data['customerData'] = $this->party->getCustomerList();
        $this->data['itemData'] = $this->item->getItemList(1);
        $this->data['rawItemData'] = $this->item->getItemList(3);
        $this->data['unitData'] = $this->item->itemUnits();
        $this->load->view($this->challanForm,$this->data);
    }

    public function delete(){
		$id = $this->input->post('id');
		if(empty($id)):
			$this->printJson(['status'=>0,'message'=>'Something went wrong...Please try again.']);
		else:
			$this->printJson($this->challan->deleteChallan($id));
		endif;
	}

    public function getBatchNo(){
        $item_id = $this->input->post('item_id');
        $location_id = $this->input->post('location_id');
        $batchData = $this->item->locationWiseBatchStock($item_id,$location_id);
        $options = '<option value="">Select Batch No.</option>';
        foreach($batchData as $row):
			if($row->qty > 0):
				$options .= '<option value="'.$row->batch_no.'" data-stock="'.$row->qty.'">'.$row->batch_no.'</option>';
			endif;
        endforeach;
        $this->printJson(['status'=>1,'options'=>$options]);
    }

    public function getPartyChallans(){
        $this->printJson($this->challan->getPartyChallans($this->input->post('party_id')));
    }

    public function getPendingOrders(){
        $party_id = $this->input->post('party_id');
		$pendingOrders = '<option value="">General Items</option>';
		$soData = $this->salesOrder->getPendingOrders($party_id);
		foreach($soData as $row):
			$pendingOrders .= '<option value="'.$row->id.'" >'.getPrefixNumber($row->so_prefix,$row->so_no).'</option>';
		endforeach;
		$this->printJson(['status'=>1,'pendingOrders'=>$pendingOrders]);
    }

    public function getPendingOrderItems(){
        $order_id = $this->input->post('order_id');
		$orderItems = '<option value="">Select Product Name</option>';
		if(!empty($order_id)):
			$poItems = $this->salesOrder->getPendingOrderItems($order_id);
			if(!empty($poItems)):
				foreach($poItems as $row):
					$pendingQty = $row->qty - $row->dispatch_qty;
					$orderItems .= '<option value="'.$row->item_id.'" data-iname="['.$row->item_code.'] '.$row->item_name.'" data-so_trans_id="'.$row->id.'">['.$row->item_code.'] '.$row->item_name.' (Pending : '.$pendingQty.')</option>';
				endforeach;
			endif;
		else:
			$itemData = $this->item->getItemList(1);
			if(!empty($itemData)):
				foreach($itemData as $row):		
					$orderItems .= '<option value="'.$row->id.'" data-so_trans_id="">['.$row->item_code.'] '.$row->item_name.'</option>';
				endforeach; 
			endif;
			
		endif;
		$this->printJson(['status'=>1,'orderItems'=>$orderItems]);
    }

	public function batchWiseItemStock(){
		$data = $this->input->post();
        $result = $this->challan->batchWiseItemStock($data);
        $this->printJson($result);
	}

	public function getCustomerGrnNo(){
		$party_id = $this->input->post('party_id');
		$grnData = $this->grnModel->getCustomerGrn($party_id);
		
		$html = '<option value="">Select GRN No.</option>';
		foreach($grnData as $row):
			$html .= '<option value="'.$row->id.'">'.getPrefixNumber($row->grn_prefix,$row->grn_no).'</option>';
		endforeach;
		$this->printJson(['status'=>1,'options'=>$html]);
	}

	public function getGrnItems(){
		$grn_id = $this->input->post('grn_id');
		$grnItems = $this->grnModel->getGrnItems($grn_id);
		
		$html = '<option value="" data-remaining_qty="" >Select Item Name</option>';
		foreach($grnItems as $row):
			$html .= '<option value="'.$row->item_id.'" data-grn_trans_id="'.$row->id.'" data-remaining_qty="'.$row->remaining_qty.'">'.$row->item_name.'</option>';
		endforeach;
		$this->printJson(['status'=>1,'options'=>$html]);
	}
}
?>