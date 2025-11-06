<?php
class JobMaterialIssue extends MY_Controller{
    private $index = "production/job_material_issue/index";
    private $stock_issue_form = "production/job_material_issue/stock_issue_form";
    private $foundry_issue_form = "production/job_material_issue/foundry_issue_form";

    public function __construct(){
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "Jobcard Material Issue";
		$this->data['headData']->controller = "production/jobMaterialIssue";
		$this->data['headData']->pageUrl = "production/jobMaterialIssue";
	}
	
	public function index($stock_type =1){
        $this->data['stock_type'] = $stock_type;
        $this->data['tableHeader'] = getStoreDtHeader('jobMaterialIssue');
        $this->load->view($this->index,$this->data);
    }

    public function getDTRows($stock_type=1){
		$data = $this->input->post(); $data['stock_type'] = $stock_type;
        $result = $this->jobMaterialIssue->getDTRows($data); 
        $sendData = array();$i=1;
        foreach($result['data'] as $row):          
            $row->sr_no = $i++;
            $sendData[] = getJobMaterialIssueData($row);
        endforeach;
        $result['data'] = $sendData;
        $this->printJson($result);
    }

    public function issuePurchaseMT(){
        $data = $this->input->post();
        $this->data['jobData']=$jobData = $this->jobcard->getJobcard($data['id']);
        $this->data['itemBomData']= $this->item->getProductKitData($jobData->product_id);
        $this->data['jobBomData'] = $this->jobMaterialIssue->getJobRmData(['job_card_id'=>$data['id']]);
        $this->data['issueData'] = $this->jobMaterialIssue->getMaterialIssueData(['job_card_id'=>$data['id']]);
        $this->load->view($this->stock_issue_form,$this->data);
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

    public function savePurchaseMT(){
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
            
            $this->printJson($this->jobMaterialIssue->savePurchaseMT($data));
        endif;
    }

    public function issueFoundryMT(){
        $data = $this->input->post();
        $this->data['jobData']=$jobData = $this->jobcard->getJobcard($data['id']);
        $this->data['itemBomData'] = $itemBomData = $this->item->getProductKitData($jobData->product_id); 
        $itmIds=0;
        if(!empty($itemBomData)){
            $itemidArr = array_column($itemBomData,'ref_item_id');    
            $itmIds = (!empty($itemidArr))? implode(',',$itemidArr) : 0;
        }
        $this->data['foundryStock'] = $this->getFoundryStockData(['item_code'=>$jobData->product_code,'item_id'=>$itmIds,'material_grade'=>$jobData->material_grade]);
        //print_r($this->db->last_query()); exit;
        
        $this->data['issueData'] = $this->jobMaterialIssue->getMaterialIssueData(['job_card_id'=>$data['id']]);
        
        $this->load->view($this->foundry_issue_form,$this->data);
    }


    public function getFoundryStockData($postData){
        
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
        return $tbodyData;
        // $this->printJson(['status' => 1,'tbodyData'=>$tbodyData]);
    }

    public function saveFoundryMT(){
        $data = $this->input->post(); 
        // if (empty($data['rm_item_id']))
        //      $errorMessage['rm_item_id'] = "item is required.";
        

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


}
?>