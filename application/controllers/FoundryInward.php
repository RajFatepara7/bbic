<?php
defined('BASEPATH') or exit('No direct script access allowed');
class FoundryInward extends MY_Controller
{
	private $indexPage = "foundry_inward/index";
	private $grnForm = "foundry_inward/form";
	private $inward_qc = "foundry_inward/inward_qc";
	
	public function __construct()
	{
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "Foundry Inward";
		$this->data['headData']->controller = "foundryInward";
	}

	public function index()
	{
		$this->data['headData']->pageUrl = "foundryInward";
		$this->data['tableHeader'] = getProductionHeader($this->data['headData']->controller);
		$this->load->view($this->indexPage, $this->data);
	}

	public function getDTRows($status = 0)
	{
		$data = $this->input->post();$data['status'] = $status;
		$result = $this->foundryInward->getDTRows($data);
		$sendData = array();
		$i = 1;
		foreach ($result['data'] as $row) :
			$row->sr_no = $i++;
			$row->controller = $this->data['headData']->controller;
			$sendData[] = getFoundryInwardData($row);
		endforeach;
		$result['data'] = $sendData;
		$this->printJson($result);
	}

	public function addFoundryInward()
	{
		$this->data['nextNo'] = $this->foundryInward->getNextNo();
		$this->data['trans_prefix'] = 'FI/'.n2y(date("Y"));
		$this->data['locationData'] = $this->stockTransac->getStoreLocationList(['store_type'=>'0,5,15','group_store_opt'=>1,'final_location'=>1])['storeGroupedArray']; 
		$this->data['itemList'] = $this->item->getFoundryItemList();
        $this->data['materialGrades']=$this->materialGrade->getMaterialGrades();
		$this->load->view($this->grnForm, $this->data);
	}

	public function save()
	{
		$data = $this->input->post(); 
		$errorMessage = array();
		
		if (empty($data['trans_no']))
			$errorMessage['trans_no'] = "Inward No. is required.";
		
		if (empty($data['item_id'][0])):
			$errorMessage['general_error'] = "Item is required.";
		else:
			if(!empty($data['item_id'])):
				$i=1;
				foreach($data['item_id'] as $key=>$value):
					if(empty($value)):
						$errorMessage['item_id'.$i] = "Item Not found..!";
					endif; 
					$i++;
				endforeach;
			endif;
		endif;

		if (!empty($data['material_grade'])):
			$i=1;
			foreach($data['material_grade'] as $key=>$value):
				if(empty($value)):
					$errorMessage['material_grade'.$i] = "Grade is required.";
				else:
					$metalData = $this->materialGrade->getMaterialGradeByName($value);
					if(empty($metalData->material_grade)):
						$errorMessage['material_grade'.$i] = "Grade Not found..!";
					endif;
				endif; 
				$i++;
			endforeach;
		endif;
		

		if (!empty($errorMessage)) :
			$this->printJson(['status' => 0, 'message' => $errorMessage]);
		else :
			$itemData =[
				'id' => $data['trans_id'],
				'trans_no' => $data['trans_no'],
				'trans_prefix' => $data['trans_prefix'],
				'trans_number' => $data['trans_number'],
				'trans_date' => date("Y-m-d"),
				'm_outward_no'=>$data['m_outward_no'],
				'mo_date'=>$data['mo_date'],
				'oa_no'=>$data['oa_no'],
				'party_code' => $data['party_code'],
				'po_no'=>$data['po_no'],
				'po_line'=>$data['po_line'],
				'po_qty'=>$data['po_qty'],
				'item_remark'=>$data['item_remark'],
				'prc_no'=>$data['prc_no'],
				'item_id'=> $data['item_id'],
				'item_code'=>$data['item_code'],
				'item_description'=>$data['item_description'],
				'pattern_no'=>$data['pattern_no'],
				'part_no'=>$data['part_no'],
				'mc_drw_no'=>$data['mc_drw_no'],
				'material_grade'=>$data['material_grade'],
				'batch_no'=>$data['batch_no'],
				'wt_pcs' => $data['wt_pcs'],
				'qty' => $data['qty'],
				'mc_drw_no' => $data['mc_drw_no'],
				'location_id' => $data['location_id'],
				'created_by' =>  $this->loginId
			];
			//print_r($itemData);exit;
			$this->printJson($this->foundryInward->save($itemData));
		endif;
	}

	public function edit($id)
	{
		if (empty($id)) :
			return redirect(base_url('foundryInward'));
		else :
			$transData  = $this->foundryInward->inwardData($id);
			$this->data['dataRow'] = $this->foundryInward->getInwardTransactions(['trans_number'=>$transData->trans_number]);
			$this->data['locationData'] = $this->stockTransac->getStoreLocationList(['store_type'=>'0,5,15','group_store_opt'=>1,'final_location'=>1])['storeGroupedArray']; 
			$this->data['itemList'] = $this->item->getFoundryItemList();
			$this->data['materialGrades']=$this->materialGrade->getMaterialGrades();
			$this->load->view($this->grnForm, $this->data);
		endif;
	}

	public function delete()
	{
		$id = $this->input->post('id');
		if (empty($id)) :
			$this->printJson(['status' => 0, 'message' => 'Somthing went wrong...Please try again.']);
		else :
			$this->printJson($this->foundryInward->delete($id));
		endif;
	}

	public function inwardQc(){
		$data = $this->input->post();
		$this->data['dataRow']  = $this->foundryInward->inwardData($data['id']);
		$this->data['locationData'] = $this->stockTransac->getStoreLocationList(['store_type'=>'0,5,15','group_store_opt'=>1,'final_location'=>1])['storeGroupedArray']; 
		$this->load->view($this->inward_qc, $this->data);
	}

	public function saveInwardQc(){
		$data = $this->input->post(); //print_r($data);exit;
		$errorMessage = array();

		if (empty($data['location_id'])){
			$errorMessage['location_id'] = "Location is required.";
		}
		$qcQty = (!empty($data['ok_qty'])?$data['ok_qty']:0)+(!empty($data['rej_qty'])?$data['rej_qty']:0)+(!empty($data['short_qty'])?$data['short_qty']:0);
		$inwardData  = $this->foundryInward->inwardData($data['id']);
		if($qcQty == 0){
			$errorMessage['ok_qty'] = "Qty is required.";
		}elseif($qcQty != $inwardData->qty){
			$errorMessage['ok_qty'] = "Invalid Qty";
		}

		if (!empty($errorMessage)) :
			$this->printJson(['status' => 0, 'message' => $errorMessage]);
		else :
			$this->printJson($this->foundryInward->saveInwardQc($data));
		endif;
	}

	public function getItemDetails(){
		$data = $this->input->post();
		
		$data['item_code'] = substr($data['item_code'], 0, -4);
		$data['part_no'] = trim($data['part_no']);
		
        $itemDetail = $this->item->getItemFromCode($data['item_code'],3,$data['part_no']);
        $this->printJson(['status'=>1,'data'=>['itemDetail'=>$itemDetail]]);
	}
}
 