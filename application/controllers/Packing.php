<?php
class Packing extends MY_Controller{

    private $indexPage = "packing/index";
    private $formPage = "packing/form";
   
    public function __construct(){
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "Packing";
		$this->data['headData']->controller = "packing";
		$this->data['headData']->pageUrl = "packing";
	}

    public function index(){
        $this->data['tableHeader'] = getDispatchDtHeader($this->data['headData']->controller);
        $this->load->view($this->indexPage,$this->data);
    }

    public function getDTRows($status=0){
        $data = $this->input->post();$data['status'] = $status;
		$result = $this->packings->getDTRows($data);
        $sendData = array();$i=$data['start']+1;
        foreach($result['data'] as $row):
            $row->sr_no = $i++;
            $sendData[] = getPackingData($row);
        endforeach;
        $result['data'] = $sendData;
        $this->printJson($result);
    }

    public function addPacking(){
        $this->data['trans_prefix'] = "DP-".n2m(date('m'))."-";
        $this->data['trans_no'] = $this->packings->getNetxNo();
        $this->data['productData'] = $this->item->getItemList(1);
        $this->data['packingMaterial'] =  $this->item->getItemList(9);
        $this->load->view($this->formPage,$this->data);
    }

    public function getStandardByfgid(){
        $fg_id = $this->input->post('fg_id'); $options='<option value="">Select Packing Material</option>';
        $packingData = $this->packingStandard->getStandardByfgid($fg_id);
        if(!empty($packingData)):
            foreach($packingData as $row):
                $options .= '<option value="'.$row->box_item_id.'" data-box_wt="'.$row->empty_box_wt.'">'.$row->item_name.'</option>';
            endforeach;
        endif;
        $this->printJson(['status'=>1,'options'=>$options]);
    }

    public function getSalesOrderList(){
        $item_id = $this->input->post('fg_id'); $options='<option value="">Select Sales Order</option>';
        $soData = $this->salesOrder->pendingSoByItemId($item_id);
        if(!empty($soData)):
            foreach($soData as $row):
                $options .= '<option value="'.$row->id.'">'.$row.' ['.$row->item_code.'] '.$row->item_name.'</option>';
            endforeach;
        endif;
        $this->printJson(['status'=>1,'options'=>$options]);
    }

    public function getBatchNo(){ 
        $item_id = $this->input->post('product_id');
        $batchData = $this->packings->batchWiseItemStock($item_id);
        $options = '<option value="" data-batch_no="" data-stock="">Select Batch No.</option>';
        foreach($batchData as $row):
			if($row->qty > 0):
				$options .= '<option value="'.$row->location_id.'" data-batch_no="'.$row->batch_no.'" data-stock="'.$row->qty.'">[ '.$row->store_name.' ]'.$row->batch_no.'</option>';
			endif;
        endforeach;
        $this->printJson(['status'=>1,'options'=>$options]);
    }

    public function getProductBatchDetails(){
        $data = $this->input->post();
        $postData = ['item_id'=>$data['item_id'],'location_id'=>$this->PACK_MTR_STORE->id,'group_by'=>'stock_transaction.material_grade','stock_required'=>1];
        $batchData = $this->store->getItemStockBatchWise($postData);

        $i=1;$tbody = '';
        if(!empty($batchData)):
            foreach($batchData as $row):
                $batchId = trim(preg_replace('/[^A-Za-z0-9]/', '', $row->batch_no)).$row->location_id;
                $location_name = '['.$row->store_name.'] '.$row->location;
                $tbody .= '<tr id="'.$batchId.'">
                    <td>'.$i.'</td>
                    <td>['.$row->store_name.'] '.$row->location.'</td>
                    <td>'.$row->batch_no.'</td>
                    <td>'.$row->material_grade.'</td>
                    <td id="closing_stock_'.$i.'">'.floatval($row->qty).'</td>
                    <td>
                        <input type="text" name="batch_qty[]" id="batch_qty_'.$i.'" class="form-control floatOnly calculateBatchQty" data-srno="'.$i.'" value="">
                        <input type="hidden" name="location_id[]" id="location_id_'.$i.'" value="'.$row->location_id.'">
                        <input type="hidden" name="batch_no[]" id="batch_no_'.$i.'" value="'.$row->batch_no.'">
                        <input type="hidden" name="material_grade[]" id="material_grade_'.$i.'" value="'.$row->material_grade.'">
                        <input type="hidden" name="batch_id[]" id="batch_id_'.$i.'" value="'.$batchId.'">
                        <input type="hidden" name="location_name[]" id="location_name_'.$i.'" value="'.$location_name.'">
                        <input type="hidden" name="batch_stock[]" id="batch_stock_'.$i.'" value="'.floatVal($row->qty).'">
                        <div class="error batch_qty_'.$i.'"></div>
                    </td>
                </tr>';
                $i++;
            endforeach;
        else:
            $tbody .= '<tr id="batchNoData">
                <td colspan="6" class="text-center">
                    No data available in table
                </td>
            </tr>';
        endif;
        /*$soData = $this->salesOrder->pendingSoByItemId($data['item_id']);
        $soOptions = '<option value="0">Self Packing</option>';
        if(!empty($soData)){
            foreach($soData as $row){
                $soOptions .= '<option value="'.$row->id.'">'.($row->trans_prefix.$row->trans_no.' | '.$row->doc_no.' | Order: '.floatVal($row->qty).' | Pending: '.floatVal($row->qty - $row->packing_qty)).'</option>';
			}
        }*/
        $this->printJson(['status'=>1,'batchTbody'=>$tbody]);
    }

    public function save(){
        $data = $this->input->post();
        $errorMessage = array();        
		
        if(empty($data['trans_date']))
            $errorMessage['trans_date'] = "Packing Date is required.";
        if(empty($data['material_data'])):
            $errorMessage['material_error'] = "Packing Transaction is requried.";
        else:
            foreach($data['material_data'] as $key => $row):                
                $postData = ['item_id'=>$row['box_item_id'],'location_id'=>$this->PACK_MTR_STORE->id,'batch_no'=>"GB"];
                $boxStock = $this->packings->getItemCurrentStock($postData);
                $boxStockQty = (!empty($boxStock->qty))?$boxStock->qty:0;
                if(!empty($row['id'])):
                    $packingTrans = $this->packings->getPackingTransRow($row['id']);
                    $boxStockQty = $boxStockQty + $packingTrans->total_box;
                endif;
                if($row['total_box'] > $boxStockQty):
                    //$errorMessage['total_box_'.$key] = "Stock not avalible.";
                endif;

                $postData = ['item_id'=>$row['partistion_item_id'],'location_id'=>$this->PACK_MTR_STORE->id,'batch_no'=>"GB"];
                $currentStock = $this->packings->getItemCurrentStock($postData);
                $stockQty = (!empty($currentStock->qty))?$currentStock->qty:0;
                if(!empty($row['id'])):
                    $packingTrans = $this->packings->getPackingTransRow($row['id']);
                    $stockQty = $stockQty + $packingTrans->partistion_item_qty;
                endif;
                if($row['partistion_item_qty'] > $stockQty):
                    $errorMessage['partistion_item_qty_'.$key] = "Stock not avalible.";
                endif;
            endforeach;
        endif;
        
        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            if(empty($data['id'])):
                $data['trans_no'] = $this->packings->getNetxNo();
                $data['trans_prefix'] = "DP-".n2m(date('m'))."-";
                $data['trans_number'] = $data['trans_prefix'].$data['trans_no'];
                $data['created_by'] = $this->loginId;
            else:
                $data['trans_number'] = $data['trans_prefix'].$data['trans_no'];
                $data['updated_by'] = $this->loginId;
            endif;
            $data['total_box'] = array_sum(array_column($data['material_data'],'total_box'));
            $data['total_qty'] = array_sum(array_column($data['material_data'],'total_box_qty'));
            $this->printJson($this->packings->save($data));
        endif;
    }

    public function edit($id){
        $packingOrderData = $this->packings->getPacking($id);    
        $this->data['dataRow'] = $packingOrderData;
        $this->data['productData'] = $this->item->getItemList(1);
        $this->data['packingMaterial'] =  $this->item->getItemList(9);
        $this->load->view($this->formPage,$this->data);
    }

    public function deletePackingTrans(){
        $id = $this->input->post('id');
		if(empty($id)):
			$this->printJson(['status'=>0,'message'=>'Something went wrong...Please try again.']);
		else:
			$this->printJson($this->packings->deletePackingTrans($id));
		endif;
    }

    public function delete(){
		$id = $this->input->post('id');
		if(empty($id)):
			$this->printJson(['status'=>0,'message'=>'Something went wrong...Please try again.']);
		else:
			$this->printJson($this->packings->delete($id));
		endif;
	}
	
	public function packingPrint($id){
        $packingDetail = $this->packings->getPacking($id);
        $order_no = $packingDetail->trans_number;

        $tbody = '';$cartoonHtml = $itemHtml = ''; $totalNetWeight = $totalPackingWeight = $totalGrossWeight = $totalCartoonWeight = $totalPackingGrossWeight = 0;

        $cartoonDetail = array_reduce($packingDetail->items, function($itemData, $row) {
            $itemData[$row->box_item_id]['box_item_id'] = $row->box_item_id;
            $itemData[$row->box_item_id]['box_item_name'] = $row->box_item_name;
            $itemData[$row->box_item_id]['box_weight'] = $row->box_weight;
            $itemData[$row->box_item_id]['item'][] = $row->box_item_id.'-'.$row->item_id;                
            return $itemData;
        }, []);

        $itemDetail = array_reduce($packingDetail->items, function($itemData, $row) {
            $itemData[$row->box_item_id.'-'.$row->item_id][] = $row;
            return $itemData;
        }, []);

        $a=1;
        foreach($cartoonDetail as $cartoon_no => $cartoon):

            $cartoonCount = COUNT($cartoon['item']);
            $cartoon['item'] = array_unique($cartoon['item']);

            $cartoonHtml .= '<tr>';
                $cartoonHtml .= '<td rowspan="'.$cartoonCount.'">'.$a++.'</td>';
                $cartoonHtml .= '<td rowspan="'.$cartoonCount.'">'.$cartoon['box_item_name'].'</td>';
            
                $cartoonItemHtml = ''; $itemHtml = ''; $grossWeight = 0; $c=1;
                foreach($cartoon['item'] as $item):
                    
                    $i=1;$itemCount = COUNT($itemDetail[$item]);                    

                    foreach($itemDetail[$item] as $row):
                        $row->net_weight = round(($row->total_box_qty * $row->wt_pcs),3);
                        $row->packing_weight = round(($row->casting_weight * $row->total_box_qty),3);
                        $row->gross_weight = round(($row->net_weight + $row->packing_weight),3);

                        if($c == 1):
                            $cartoonHtml .= '<td rowspan="'.$itemCount.'">'.$row->item_name.'</td>';
                            $cartoonHtml .= '<td class="text-right">'.floatval($row->qty_box).'</td>';
                            $cartoonHtml .= '<td class="text-right">'.floatval($row->total_box).'</td>';
                            $cartoonHtml .= '<td class="text-right">'.floatval($row->total_box_qty).'</td>';
                            $cartoonHtml .= '<td class="text-right">'.sprintf("%.3f",$row->wt_pcs).'</td>';
                            $cartoonHtml .= '<td class="text-right">'.sprintf("%.3f",$row->net_weight).'</td>';
                            $cartoonHtml .= '<td class="text-right">'.sprintf("%.3f",$row->packing_weight).'</td>';
                            $cartoonHtml .= '<td class="text-right">'.sprintf("%.3f",$row->gross_weight).'</td>';
                            $c++;
                        else:                                
                            $itemHtml .= '<tr>';
                                if($i == 1):
                                    $itemHtml .= '<td rowspan="'.$itemCount.'">'.$row->item_name.'</td>';
                                endif;
                                $itemHtml .= '<td class="text-right">'.floatval($row->qty_box).'</td>';
                                $itemHtml .= '<td class="text-right">'.floatval($row->total_box).'</td>';
                                $itemHtml .= '<td class="text-right">'.floatval($row->total_box_qty).'</td>';
                                $itemHtml .= '<td class="text-right">'.sprintf("%.3f",$row->wt_pcs).'</td>';
                                $itemHtml .= '<td class="text-right">'.sprintf("%.3f",$row->net_weight).'</td>';
                                $itemHtml .= '<td class="text-right">'.sprintf("%.3f",$row->packing_weight).'</td>';
                                $itemHtml .= '<td class="text-right">'.sprintf("%.3f",$row->gross_weight).'</td>';
                            $itemHtml .= '</tr>';                                
                        endif;
                        $i++;
                        $grossWeight += $row->gross_weight;

                        $totalNetWeight += $row->net_weight;
                        $totalPackingWeight += $row->packing_weight;
                        $totalGrossWeight += $row->gross_weight;                            
                    endforeach;
                endforeach;                
                
                $cartoonHtml .= '<td rowspan="'.$cartoonCount.'" class="text-right">'.sprintf("%.3f",$cartoon['box_weight']).'</td>';
                $cartoonHtml .= '<td rowspan="'.$cartoonCount.'" class="text-right">'.sprintf("%.3f",($cartoon['box_weight'] + $grossWeight)).'</td>';
            $cartoonHtml .= '</tr>';
            $cartoonHtml .= $itemHtml;

            $totalCartoonWeight += $cartoon['box_weight'];
            $totalPackingGrossWeight += $cartoon['box_weight'] + $grossWeight;
        endforeach;

        $tbody = $cartoonHtml;

        $pdfData = '<table class="table item-list-bb" border="1">
            <thead>
                <tr>
                    <th colspan="2">
                        '.$order_no.'
                    </th>
                    <th colspan="10">
                        Packing Annexure
                    </th>
                </tr>
                <tr>
                    <th>Sr. No.</th>
                    <th style="width:10%;">Box Size (cm)</th>
                    <th>Item Name</th>
                    <th>Qty Per Box (Nos)</th>
                    <th>Total Box (Nos)</th>
                    <th>Total Qty. (Nos)</th>
                    <th>Net Weight Per Piece (kg)</th>
                    <th>Total Net Weight (kg)</th>
                    <th>Casting Weight (kg)</th>
                    <th>Item Gross Weight (kg)</th>
                    <th>Box Weight (kg)</th>
                    <th>Packing Gross Weight (kg)</th>
                </tr>
            </thead>
            <tbody>'.$tbody.'</tbody>
            <tfoot>
                <tr>
                    <th colspan="7" class="text-right">Total</th>
                    <th class="text-right">'.sprintf("%.3f",$totalNetWeight).'</th>
                    <th class="text-right">'.sprintf("%.3f",$totalPackingWeight).'</th>
                    <th class="text-right">'.sprintf("%.3f",$totalGrossWeight).'</th>
                    <th class="text-right">'.sprintf("%.3f",$totalCartoonWeight).'</th>
                    <th class="text-right">'.sprintf("%.3f",$totalPackingGrossWeight).'</th>
                </tr>
            </tfoot>
        </table>';

        //print_r($pdfData);exit;

        $mpdf = new \Mpdf\Mpdf(['mode' => 'utf-8', 'format' => [100,50]]); // Landscap
        $pdfFileName ='pack' . '.pdf';
        $stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
        $mpdf->WriteHTML($stylesheet, 1);
        $mpdf->SetDisplayMode('fullpage');
        $mpdf->SetProtection(array('print'));
        $mpdf->AddPage('P','','','','',10,5,5,15,5,5,'','','','','','','','','','A4-P');
        $mpdf->WriteHTML($pdfData);
        $mpdf->Output($pdfFileName, 'I');
    }
}
?>