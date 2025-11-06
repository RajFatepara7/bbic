<?php
class GeneralIssue extends MY_Controller{
    private $index = "general_issue/index";
    private $form = "general_issue/form";

    public function __construct(){
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "General Issue";
		$this->data['headData']->controller = "generalIssue";
		$this->data['headData']->pageUrl = "generalIssue";
	}
	
	public function index(){
        $this->data['tableHeader'] = getStoreDtHeader('generalIssue');
        $this->load->view($this->index,$this->data);
    }

    public function getDTRows($stock_type=1){
		$data = $this->input->post(); $data['stock_type'] = $stock_type;
        $result = $this->generalIssue->getDTRows($data); 
        $sendData = array();$i=1;
        foreach($result['data'] as $row):          
            $row->sr_no = $i++;
            $sendData[] = getGeneralIssueData($row);
        endforeach;
        $result['data'] = $sendData;
        $this->printJson($result);
    }

    public function issueMaterial(){
        $data = $this->input->post();
        $this->data['categoryList']=$this->itemCategory->categoryList();
        $this->load->view($this->form,$this->data);
    }


    public function getBatchWiseStockData(){
        $data = $this->input->post();
        $stockData = $this->store->getItemStockBatchWise(['item_id' => $data['item_id'],'stock_required'=>1]);
        $tbodyData="";
        if(!empty($stockData)){
            $i=1;
            foreach($stockData as $row){
                $tbodyData .= '<tr>
                    <td>'.$row->location.' ['.$row->store_name.']</td>
                    <td>'.$row->batch_no.'</td>
                    <td>'.$row->qty.'</td>
                    <td>
                        <input type="hidden" class="form-control" data-rowid="'.$i.'"  name="location_id[]" id="location_id'.$i.'"  value="'.$row->location_id.'">
                        <input type="hidden" class="form-control" data-rowid="'.$i.'"  name="batch_no[]" id="batch_no'.$i.'" value="'.$row->batch_no.'">
                        <input type="text" class="form-control batchQty checkStatus'.$i.'" data-rowid="'.$i.'" data-cl_stock="'.$row->qty.'"   name="batch_qty[]" id="batch_qty'.$i.'" >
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

  
    public function getItemListOnType(){
        $data = $this->input->post();
        $itemList = $this->item->getItemList($data['item_type']);
        $options = '<option value="">Select Item</option>';
        if(!empty($itemList)){
            foreach($itemList as $row){
                $options .= '<option value="'.$row->id.'">'.$row->item_code.' '.$row->item_name.'</option>';
            }
        }
        $this->printJson(['status'=>1,'options'=>$options]);
    }

    public function save(){
        $data = $this->input->post();
        $errorMessage = array();
        if(empty($data['item_id'])){
            $errorMessage['item_id'] = "Item is required.";
        }
        if(empty($data['location_id'])){
            $errorMessage['batch_details'] = "Batch Detail is required.";
        }else{
            $i=1;
            $totalQty = array_sum($data['batch_qty']);
            if($totalQty <= 0){
                $errorMessage['batch_details'] = "Qty is required.";
            }else{
                foreach($data['location_id'] as $key=>$location_id){
                    $stockData = $this->store->getItemStockBatchWise(['item_id' => $data['item_id'],'location_id'=>$location_id,'batch_no'=>$data['batch_no'][$key],'single_row'=>1]);
                    if($data['batch_qty'][$key] >  $stockData->qty){
                        $errorMessage['batch_qty'.$i] ="Stock Not available.";
                    }
                }
            }
            
        }
        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $data['created_by'] = $this->session->userdata('loginId');
            $this->printJson($this->generalIssue->save($data));	
        endif;
    }

    public function delete(){
        $id = $this->input->post('id');
        if(empty($id)):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:
            $this->printJson($this->generalIssue->delete($id));
        endif;
    }

}
?>