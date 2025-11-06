<?php
class DeliveryChallanModel extends MasterModel{
    private $deliveryChallan = "delivery_challan";
    private $deliveryTrans = "delivery_transaction";
    private $productMaster = "item_master";
    private $itemMaster = "item_master";
    private $stockTrans = "stock_transaction";
    private $orderMaster = "sales_order";
    private $orderTrans = "sales_order_trans";
    private $transMain = "trans_main";
    private $transChild = "trans_child";

    public function getDTRows($data){
        $data['tableName'] = $this->transChild;
        $data['select'] = "trans_child.id,trans_child.trans_main_id,trans_child.item_name,trans_child.trans_status,trans_child.qty,trans_child.dispatch_qty, trans_child.cod_date,trans_child.item_remark,trans_main.trans_prefix,trans_main.trans_no,trans_main.trans_date,trans_main.party_id,trans_main.party_name,trans_main.remark";

        $data['join']['trans_main'] = "trans_main.id = trans_child.trans_main_id";
        $data['where']['trans_child.entry_type'] = 5;
        $data['where']['trans_main.order_type'] = 1;
        $data['order_by']['trans_main.trans_date'] = "DESC";
        $data['order_by']['trans_main.id'] = "DESC";

		$data['searchCol'][] = "CONCAT(trans_main.trans_prefix,trans_main.trans_no)";
        $data['searchCol'][] = "DATE_FORMAT(trans_main.trans_date,'%d-%m-%Y')";
        $data['searchCol'][] = "trans_main.party_name";
        $data['searchCol'][] = "trans_child.item_name";
        $data['searchCol'][] = "trans_child.qty";
        $data['searchCol'][] = "trans_main.remark";

        $columns =array('','','trans_main.trans_no','trans_main.trans_date','trans_main.party_name','trans_child.item_name','trans_child.qty','trans_main.remark');
		if(isset($data['order'])){$data['order_by'][$columns[$data['order'][0]['column']]] = $data['order'][0]['dir'];}

		return $this->pagingRows($data);
    }

    public function save($masterData, $itemData){
        $dc_id = $masterData['id'];
		if(empty($dc_id)):
			/** Insert Delivery Challan Master Data **/
			$dcSaved = $this->store($this->transMain,$masterData);
			$dc_id = $dcSaved['insert_id'];		

			$result = ['status'=>1,'message'=>'Delivery Challan saved successfully.','url'=>base_url("deliveryChallan")];
		else:
			$queryData['tableName'] = $this->transChild;
            $queryData['where']['trans_main_id'] = $dc_id;
            $queryData['where']['entry_type'] = 5;
            $challanData = $this->rows($queryData);
            foreach($challanData as $row):

                if(!empty($row->grn_data)):
                    $grnData = json_decode($row->grn_data);
                    foreach($grnData as $grnRow):
                        $grnRow = json_decode($grnRow);
                        $setData = Array();
                        $setData['tableName'] = "grn_transaction";
                        $setData['where']['id'] = $grnRow->grn_trans_id;
                        $setData['set']['remaining_qty'] = 'remaining_qty, + '.$grnRow->grn_qty;
                        $this->setValue($setData);
                    endforeach;
                endif;

                if(!empty($row->ref_id)):
                    $setData = Array();
                    $setData['tableName'] = $this->transChild;
                    $setData['where']['id'] = $row->ref_id;
                    $setData['set']['dispatch_qty'] = 'dispatch_qty, - '.$row->qty;
                    $this->setValue($setData);
    
                    $queryData = array();
                    $queryData['tableName'] = $this->transChild;
                    $queryData['where']['id'] = $row->ref_id;
                    $transRow = $this->row($queryData);
    
                    if($transRow->qty != $transRow->dispatch_qty):
                        $this->store($this->transChild,['id'=>$row->ref_id,'trans_status'=>0]);
                    endif;
                endif;

                if($row->stock_eff == 1):
                    /** Update Item Stock **/
                    $setData = Array();
                    $setData['tableName'] = $this->itemMaster;
                    $setData['where']['id'] = $row->item_id;
                    $setData['set']['qty'] = 'qty, + '.$row->qty;
                    $qryresult = $this->setValue($setData);

                    /** Remove Stock Transaction **/
                    $this->remove($this->stockTrans,['ref_id'=>$row->id,'trans_type'=>2,'ref_type'=>4]);
                endif;

                if(!in_array($row->id,$itemData['id'])):
                    $this->trash($this->transChild,['id'=>$row->id]);
                endif;

                
            endforeach;
			
			/** Update Delivery Challan Master Data **/
			$dcSaved = $this->store($this->transMain,$masterData);			
			
			$result = ['status'=>1,'message'=>'Delivery Challan updated successfully.','url'=>base_url("deliveryChallan")];
		endif;

        foreach($itemData['item_id'] as $key=>$value):
            
            $batch_qty = array(); $batch_no = array(); $location_id = array();
            $batchQty = explode(",",$itemData['batch_qty'][$key]);
			$batchNo = explode(",",$itemData['batch_no'][$key]);
			$locationId = explode(",",$itemData['location_id'][$key]);
			foreach($batchNo as $ak=>$av):
				if(!empty($batchQty[$ak])):
					$batch_qty[] = $batchQty[$ak];
					$batch_no[] = $av;
					$location_id[] = $locationId[$ak];
				endif;
			endforeach;

            $transData = [
                'id' => $itemData['id'][$key],
                'entry_type' => $masterData['entry_type'],
                'trans_main_id' => $dc_id,
                'from_entry_type' => $itemData['from_entry_type'][$key],
                'ref_id' => $itemData['ref_id'][$key],
                'stock_eff' => $itemData['stock_eff'][$key],
                'item_id' => $value,
                'item_name' => $itemData['item_name'][$key],
                'item_type' => $itemData['item_type'][$key],
                'item_code' => $itemData['item_code'][$key],
                'item_desc' => $itemData['item_desc'][$key],
                'hsn_code' => $itemData['hsn_code'][$key],
                'gst_per' => $itemData['gst_per'][$key],
                'price' => $itemData['price'][$key],
                'unit_id' => $itemData['unit_id'][$key],
                'unit_name' => $itemData['unit_name'][$key],
                'qty' => $itemData['qty'][$key],
                'location_id' => implode(",",$location_id),
                'batch_no' => implode(",",$batch_no),
                'batch_qty' => implode(",",$batch_qty),
                'item_remark' => $itemData['item_remark'][$key],
                'grn_data' => $itemData['grn_data'][$key],
                'created_by' => $masterData['created_by']
            ];

            /** Insert Record in Delivery Transaction **/
            $saveDCTrans = $this->store($this->transChild,$transData);
            $refID = (empty($itemData['id'][$key]))?$saveDCTrans['insert_id']:$itemData['id'][$key];

            if(!empty($itemData['grn_data'][$key])):
                $grnData = json_decode($itemData['grn_data'][$key]);
                foreach($grnData as $row):
                    $row = json_decode($row);
                    $setData = Array();
                    $setData['tableName'] = "grn_transaction";
                    $setData['where']['id'] = $row->grn_trans_id;
                    $setData['set']['remaining_qty'] = 'remaining_qty, - '.$row->grn_qty;
                    $this->setValue($setData);
                endforeach;
            endif;

            if(!empty($itemData['ref_id'][$key])):
                $setData = Array();
                $setData['tableName'] = $this->transChild;
                $setData['where']['id'] = $itemData['ref_id'][$key];
                $setData['set']['dispatch_qty'] = 'dispatch_qty, + '.$itemData['qty'][$key];
                $this->setValue($setData);

                $queryData = array();
                $queryData['tableName'] = $this->transChild;
                $queryData['where']['id'] = $itemData['ref_id'][$key];
                $transRow = $this->row($queryData);

                if($transRow->qty == $transRow->dispatch_qty):
                    $this->store($this->transChild,['id'=>$itemData['ref_id'][$key],'trans_status'=>1]);
                endif;
            endif;

            // print_r($transData);
            if( $itemData['stock_eff'][$key] == 1):
                /** Update Item Stock **/
                $setData = Array();
                $setData['tableName'] = $this->itemMaster;
                $setData['where']['id'] = $itemData['item_id'][$key];
                $setData['set']['qty'] = 'qty, - '.$itemData['qty'][$key];
                $this->setValue($setData);

                /*** UPDATE STOCK TRANSACTION DATA ***/
                foreach($batch_qty as $bk=>$bv):
                    $stockQueryData['id']="";
                    $stockQueryData['location_id']=$location_id[$bk];
                    if(!empty($batch_no[$bk])){$stockQueryData['batch_no'] = $batch_no[$bk];}
                    $stockQueryData['trans_type']=2;
                    $stockQueryData['item_id']=$itemData['item_id'][$key];
                    $stockQueryData['qty'] = "-".$bv;
                    $stockQueryData['ref_type']=4;
                    $stockQueryData['ref_id']=$refID;
                    $stockQueryData['ref_no']=getPrefixNumber($masterData['trans_prefix'],$masterData['trans_no']);
                    $stockQueryData['ref_date']=$masterData['trans_date'];
                    $stockQueryData['created_by']=$this->loginID;
                    $this->store($this->stockTrans,$stockQueryData);
                endforeach;
            endif;
        endforeach;
        
        if(!empty($masterData['ref_id'])):
            $refIds = explode(",",$masterData['ref_id']);
            foreach($refIds as $key=>$value):
                $pendingItems = $this->salesOrder->checkSalesOrderPendingStatus($value);
                if(empty($pendingItems)):
                    $this->store($this->transMain,['id'=>$value,'trans_status'=>1]);
                endif;
            endforeach;
        endif;

        return $result;
    }

    public function challanTransRow($id){
        $queryData['tableName'] = $this->transChild;
        $queryData['where']['id'] = $id;
        return $this->row($queryData);
    }

    public function getChallan($id){
        $queryData['tableName'] = $this->transMain;
        $queryData['where']['id'] = $id;
        $queryData['where']['entry_type'] = 5;
        $challanData = $this->row($queryData);
        $challanData->itemData = $this->getChallanTransactions($id);
        return $challanData;
    }

    public function getChallanTransactions($id){
        $queryData['tableName'] = $this->transChild;
        $queryData['where']['trans_main_id'] = $id;
        $queryData['where']['entry_type'] = 5;
        return $this->rows($queryData);
    }

    public function deleteChallan($id){
        $transData = $this->getChallan($id);
        foreach($transData->itemData as $row):
            if(!empty($row->grn_data)):
                $grnData = json_decode($row->grn_data);
                foreach($grnData as $grnRow):
                    $grnRow = json_decode($grnRow);
                    $setData = Array();
                    $setData['tableName'] = "grn_transaction";
                    $setData['where']['id'] = $grnRow->grn_trans_id;
                    $setData['set']['remaining_qty'] = 'remaining_qty, + '.$grnRow->grn_qty;
                    $this->setValue($setData);
                endforeach;
            endif;

            if(!empty($row->ref_id)):
                $setData = Array();
                $setData['tableName'] = $this->transChild;
                $setData['where']['id'] = $row->ref_id;
                $setData['set']['dispatch_qty'] = 'dispatch_qty, - '.$row->qty;
                $this->setValue($setData);

                $queryData = array();
                $queryData['tableName'] = $this->transChild;
                $queryData['where']['id'] = $row->ref_id;
                $transRow = $this->row($queryData);

                if($transRow->qty != $transRow->dispatch_qty):
                    $this->store($this->transChild,['id'=>$row->ref_id,'trans_status'=>0]);
                endif;
            endif;

            if($row->stock_eff == 1):
                /** Update Item Stock **/
                $setData = Array();
                $setData['tableName'] = $this->itemMaster;
                $setData['where']['id'] = $row->item_id;
                $setData['set']['qty'] = 'qty, + '.$row->qty;
                $qryresult = $this->setValue($setData);

                /** Remove Stock Transaction **/
                $this->remove($this->stockTrans,['ref_id'=>$row->id,'trans_type'=>2,'ref_type'=>4]);
            endif;
            $this->trash($this->transChild,['id'=>$row->id]);
        endforeach;

        if(!empty($transData->ref_id)):
            $refIds = explode(",",$transData->ref_id);
            foreach($refIds as $key=>$value):
                $pendingItems = $this->salesOrder->checkSalesOrderPendingStatus($value);
                if(empty($pendingItems)):
                    $this->store($this->transMain,['id'=>$value,'trans_status'=>0]);
                endif;
            endforeach;
        endif;
        return $this->trash($this->transMain,['id'=>$id],'Delivery Challan');
    }

    public function getPartyChallans($id){
        $queryData['tableName'] = $this->transMain;
        $queryData['select'] = "id,trans_prefix,trans_no,trans_date";
        $queryData['where']['trans_status'] = 0;
        $queryData['where']['entry_type'] = 5;
        $queryData['where']['party_id'] = $id;
        $resultData = $this->rows($queryData);
        
        $html="";
        if(!empty($resultData)):
            $i=1;
            foreach($resultData as $row):
                $html .= '<tr>
                            <td class="text-center">
                                <input type="checkbox" id="md_checkbox_'.$i.'" name="ref_id[]" class="filled-in chk-col-success" value="'.$row->id.'"  ><label for="md_checkbox_'.$i.'" class="mr-3"></label>
                            </td>
                            <td class="text-center">'.getPrefixNumber($row->trans_prefix,$row->trans_no).'</td>
                            <td class="text-center">'.formatDate($row->trans_date).'</td>
                          </tr>';
                $i++;
            endforeach;
        else:
            $html = '<tr><td class="text-center" colspan="3">No Data Found</td></tr>';
        endif;
        return ['status'=>1,'htmlData'=>$html,'result'=>$resultData];
    }

    public function getChallanItems($transIds){
        $data['tableName'] = $this->transChild;        
        $data['where']['entry_type'] = 5;
        $data['where_in']['trans_main_id'] = $transIds;
        return $this->rows($data);
    }

    public function checkChallanPendingStatus($id){
        $data['select'] = "COUNT(trans_status) as orderStatus";
        $data['where']['trans_main_id'] = $id;
        $data['where']['trans_status'] = 0;
        $data['where']['entry_type'] = 5;
        $data['tableName'] = $this->transChild;
        return $this->specificRow($data)->orderStatus;
    }


    public function batchWiseItemStock($data){
        $i=1;$tbody="";
		$locationData = $this->store->getStoreLocationList('',$this->RTD_STORE->id);
		if(!empty($locationData)){
			foreach($locationData as $lData){                
				
				foreach($lData['location'] as $batch):
                    $queryData = array();
					$queryData['tableName'] = "stock_transaction";
					$queryData['select'] = "SUM(qty) as qty,batch_no";
					$queryData['where']['item_id'] = $data['item_id'];
					$queryData['where']['location_id'] = $batch->id;
					$queryData['order_by']['id'] = "asc";
					$queryData['group_by'][] = "batch_no";
					$result = $this->rows($queryData);
					if(!empty($result)){
                        $batch_no = array();
						foreach($result as $row){
                            $batch_no = (!empty($data['trans_id']))?explode(",",$data['batch_no']):$data['batch_no'];
                            $batch_qty = (!empty($data['trans_id']))?explode(",",$data['batch_qty']):$data['batch_qty'];
                            if($row->qty > 0 || !empty($batch_no) && in_array($row->batch_no,$batch_no)):
                                if(!empty($batch_no) && in_array($row->batch_no,$batch_no)):
                                    $arrayKey = array_search($row->batch_no,$batch_no);
                                    $qty = $batch_qty[$arrayKey];
                                    $cl_stock = (!empty($data['trans_id']))?floatVal($row->qty + $batch_qty[$arrayKey]):floatVal($row->qty);
                                else:
                                    $qty = "";
                                    $cl_stock = floatVal($row->qty);
                                endif;                                
                                
                                $tbody .= '<tr>';
                                    $tbody .= '<td class="text-center">'.$i.'</td>';
                                    $tbody .= '<td>['.$lData['store_name'].'] '.$batch->location.'</td>';
                                    $tbody .= '<td>'.$row->batch_no.'</td>';
                                    $tbody .= '<td>'.floatVal($row->qty).'</td>';
                                    $tbody .= '<td>
                                        <input type="text" name="batch_quantity[]" class="form-control floatOnly batchQty" id="batch_qty'.$i.'" data-rowid="'.$i.'" data-cl_stock="'.$cl_stock.'" min="0" value="'.$qty.'" />
                                        <input type="hidden" name="batch_number[]" id="batch_number'.$i.'" value="'.$row->batch_no.'" />
                                        <input type="hidden" name="location[]" id="location'.$i.'" value="'.$batch->id.'" />
                                        <div class="error batch_qty'.$i.'"></div>
                                    </td>';
                                $tbody .= '</tr>';
                                $i++;
                            endif;
						}
					}
				endforeach;
			}
		}else{
            $tbody = '<tr><td class="text-center" colspan="5">No Data Found.</td></tr>';
        }
        return ['status'=>1,'batchData'=>$tbody];
    }
}
?>