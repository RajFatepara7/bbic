<?php
defined( 'BASEPATH' )OR exit( 'No direct script access allowed' );
class SalesOrder extends MY_Controller
{
	private $indexPage = "sales_order/index";
	private $orderForm = "sales_order/form";
    private $orderView = "sales_order/view";
	public function __construct(){
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "Sales Order";
		$this->data['headData']->controller = "salesOrder";
		$this->data['headData']->pageUrl = "salesOrder";
	}
	
	public function index(){
        $this->data['tableHeader'] = getSalesDtHeader($this->data['headData']->controller);    
        $this->load->view($this->indexPage,$this->data);
    }

    public function getDTRows(){
        $result = $this->salesOrder->getDTRows($this->input->post());
        $sendData = array();$i=1;
        foreach($result['data'] as $row):
            $row->sr_no = $i++;
			$row->pending_qty=$row->qty - $row->dispatch_qty;            
            $row->controller = $this->data['headData']->controller;
            $sendData[] = getSalesOrderData($row);
        endforeach;        
        $result['data'] = $sendData;
        $this->printJson($result);
    }

	public function createOrder($id){
		$this->data['from_entry_type'] = 2;
		$this->data['ref_id'] = $id;
        $this->data['trans_prefix'] = $this->transModel->getTransPrefix(4);
        $this->data['nextTransNo'] = $this->transModel->nextTransNo(4);
		$this->data['orderData'] = $this->salesQuotation->getSalesQuotation($id);
		$this->data['customerData'] = $this->party->getCustomerList();
		$this->data['itemData'] = $this->item->getItemList(1);
		$this->data['unitData'] = $this->item->itemUnits();        
		$this->load->view($this->orderForm,$this->data);
	}

    public function addOrder(){
		$this->data['from_entry_type'] = 0;
		$this->data['ref_id'] = "";
        $this->data['trans_prefix'] = $this->transModel->getTransPrefix(4);
        $this->data['nextTransNo'] = $this->transModel->nextTransNo(4);
		$this->data['customerData'] = $this->party->getCustomerList();
		$this->data['itemData'] = $this->item->getItemList(1);
		$this->data['unitData'] = $this->item->itemUnits(); 
		$this->data['ppapLevel'] = explode(',',$this->grnModel->getMasterOptions()->ppap_level);       
		$this->load->view($this->orderForm,$this->data);
	}

	public function save(){
		$data = $this->input->post();
		$errorMessage = array();
		if(empty($data['party_id']))
			$errorMessage['party_id'] = "Party name is required.";
		if(empty($data['so_no']))
			$errorMessage['so_no'] = "SO. No. is required.";
		if(empty($data['item_id'][0]))
			$errorMessage['item_name_error'] = "Item name is required.";
		if(empty($data['delivery_date'][0]))
			$errorMessage['item_name_error'] = "Delivery Date is required.";
		
		if(!empty($errorMessage)):
			$this->printJson(['status'=>0,'message'=>$errorMessage]);
		else:
			$masterData = [ 
				'id' => $data['order_id'],
				'entry_type' => $data['form_entry_type'],
				'from_entry_type' => $data['reference_entry_type'],
				'ref_id' => $data['reference_id'],
				'trans_prefix'=>$data['so_prefix'], 
				'trans_no'=>$data['so_no'], 
				'trans_date' => date('Y-m-d',strtotime($data['so_date'])), 
				'doc_no'=>$data['cust_po_no'], 
				'doc_date'=>date('Y-m-d',strtotime($data['cust_po_date'])), 
				'gst_type' => $data['gst_type'], 
				'party_id' => $data['party_id'],
				'party_name' => $data['party_name'],
				'party_state_code' => $data['party_state_code'],				
				'order_type' => $data['order_type'],
				'sales_type' => $data['sales_type'],
				'ref_by' => $data['reference_by'], 
				'total_amount' => ($data['amount_total'] + $data['disc_amt_total']),
				'taxable_amount' => $data['amount_total'],
				'gst_amount' => $data['igst_amt_total'],
				'freight_amount' => $data['freight_amt'],
				'igst_amount' => $data['igst_amt_total'], 
				'cgst_amount' => $data['cgst_amt_total'], 
				'sgst_amount' => $data['sgst_amt_total'], 
				'disc_amount' => $data['disc_amt_total'],
				'round_off_amount' => $data['round_off'], 
				'net_amount' => $data['net_amount_total'],
				'remark' => $data['remark'],
                'created_by' => $this->session->userdata('loginId')
			];
			
			$itemData = [
				'id' => $data['trans_id'],
				'from_entry_type' => $data['from_entry_type'],
				'ref_id' => $data['ref_id'],
				'item_id' => $data['item_id'],
				'item_name' => $data['item_name'],
				'item_type' => $data['item_type'],
				'item_code' => $data['item_code'],
				'item_desc' => $data['item_desc'],
				'unit_id' => $data['unit_id'],
				'unit_name' => $data['unit_name'],
				'hsn_code' => $data['hsn_code'],
				'drg_rev_no' => $data['drg_rev_no'],
				'qty' => $data['qty'],
				'price' => $data['price'],
				'cod_date' => $data['delivery_date'],
				'amount' => ($data['amount'] + $data['disc_amt']),
				'taxable_amount' => $data['amount'],
				'gst_per' => $data['gst_per'],
				'gst_amount' => $data['igst_amt'],
				'igst_per' => $data['igst'],
				'igst_amount' => $data['igst_amt'],
				'cgst_per' => $data['cgst'],
				'cgst_amount' => $data['cgst_amt'],
				'sgst_per' => $data['sgst'],
				'sgst_amount' => $data['sgst_amt'],
				'disc_per' => $data['disc_per'],
				'disc_amount' => $data['disc_amt'],
				'net_amount' => $data['total_amount'],
				'item_remark' => $data['item_remark']
			];
           
            if($_FILES['order_image']['name'] != null || !empty($_FILES['order_image']['name'])):
                $this->load->library('upload');
				$_FILES['userfile']['name']     = $_FILES['order_image']['name'];
				$_FILES['userfile']['type']     = $_FILES['order_image']['type'];
				$_FILES['userfile']['tmp_name'] = $_FILES['order_image']['tmp_name'];
				$_FILES['userfile']['error']    = $_FILES['order_image']['error'];
				$_FILES['userfile']['size']     = $_FILES['order_image']['size'];
				
				$imagePath = realpath(APPPATH . '../assets/uploads/sales_order/');
				$config = ['file_name' => time()."_order_item_".$_FILES['userfile']['name'],'allowed_types' => '*','max_size' => 10240,'overwrite' => FALSE, 'upload_path'	=>$imagePath];

				$this->upload->initialize($config);
				if (!$this->upload->do_upload()):
					$errorMessage['order_image'] = $this->upload->display_errors();
					$this->printJson(["status"=>0,"message"=>$errorMessage]);
				else:
					$uploadData = $this->upload->data();
					$masterData['order_file'] = $uploadData['file_name'];
				endif;
			endif;
				
			$this->printJson($this->salesOrder->save($masterData,$itemData));
		endif;
	}

	public function edit($id){
		$this->data['from_entry_type'] = 0;
		$this->data['ref_id'] = "";
		$this->data['customerData'] = $this->party->getCustomerList();
		$this->data['itemData'] = $this->item->getItemList(1);
		$this->data['unitData'] = $this->item->itemUnits();
		$this->data['dataRow'] = $this->salesOrder->getSalesOrder($id);
		$this->data['ppapLevel'] = explode(',',$this->grnModel->getMasterOptions()->ppap_level);  
		$this->load->view($this->orderForm,$this->data);
	}
	
	public function view($id){
		$this->data['dataRow'] = $this->salesOrder->getSalesOrder($id);
		$this->load->view($this->orderView,$this->data);
    }
    
    public function delete(){
		$id = $this->input->post('id');
		if(empty($id)):
			$this->printJson(['status'=>0,'message'=>'Something went wrong...Please try again.']);
		else:
			$this->printJson($this->salesOrder->deleteOrder($id));
		endif;
	}

	public function completeInv(){
		$id = $this->input->post('id');
		$val = $this->input->post('val');
		$msg = $this->input->post('msg');
		if(empty($id)):
			$this->printJson(['status'=>0,'message'=>'Something went wrong...Please try again.']);
		else:
			$this->printJson($this->salesOrder->completeInv($id,$val,$msg));
		endif;
	}

	public function getPartyOrders(){
		$this->printJson($this->salesOrder->getPartyOrders($this->input->post('party_id')));
	}
	
	public function completeOrderItem(){
		$id = $this->input->post('id');
		$val = $this->input->post('val');
		$msg = $this->input->post('msg');
		if(empty($id)):
			$this->printJson(['status'=>0,'message'=>'Something went wrong...Please try again.']);
		else:
			$this->printJson($this->salesOrder->completeSalesOrderItem($id,$val,$msg));
		endif;
	}
	
	public function getRequiredMaterial(){
		$item_id = $this->input->post('item_id');
		$qty = $this->input->post('qty');
		$this->printJson($this->salesOrder->getRequiredMaterial($item_id,$qty));
	}
	
	public function getPartyItems(){
		$this->printJson($this->item->getPartyItems($this->input->post('party_id')));
	}
}
?>