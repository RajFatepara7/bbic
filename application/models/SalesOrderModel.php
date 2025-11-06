<?php
class SalesOrderModel extends MasterModel{

    private $orderMaster = "sales_order";
    private $orderTrans = "sales_order_trans";
    private $salesQuotation = "sales_quotation";
    private $salesQuotationTrans = "sales_quote_transaction";
    private $itemMaster = "item_master";
    private $transMain = "trans_main";
    private $transChild = "trans_child";

    public function getDTRows($data){
        $data['tableName'] = $this->transChild;
        $data['select'] = 'trans_child.id,trans_child.trans_main_id,trans_child.item_name,trans_child.trans_status,trans_child.qty,trans_child.dispatch_qty, trans_child.cod_date,trans_main.trans_prefix,trans_main.trans_no,trans_main.trans_date,trans_main.party_id,trans_main.party_name,trans_main.remark,trans_main.ref_by,trans_main.order_type,trans_main.sales_type';

        $data['join']['trans_main'] = "trans_main.id = trans_child.trans_main_id";
        $data['where']['trans_child.entry_type'] = 4;
        $data['order_by']['trans_main.trans_date'] = "DESC";
        $data['order_by']['trans_main.id'] = "DESC";
        $data['searchCol'][] = "CONCAT('/',trans_main.trans_no)";
        $data['searchCol'][] = "DATE_FORMAT(trans_main.trans_date,'%d-%m-%Y')";
        $data['searchCol'][] = "trans_main.party_name";
        $data['searchCol'][] = "trans_child.item_name";
        $data['searchCol'][] = "trans_child.qty";
        $data['searchCol'][] = "trans_child.dispatch_qty";
        $data['searchCol'][] = "DATE_FORMAT(trans_child.cod_date,'%d-%m-%Y')";
		$columns =array('','','trans_main.trans_no','trans_main.trans_date','','','trans_main.party_name','trans_child.item_name','trans_child.qty','trans_child.dispatch_qty', '','trans_child.cod_date');
		if(isset($data['order'])){$data['order_by'][$columns[$data['order'][0]['column']]] = $data['order'][0]['dir'];}
		return $this->pagingRows($data);
    } 
    
    public function save($masterData,$itemData){
        $id = $masterData['id'];
        //print_r($masterData);exit;
        if ($this->checkDuplicateOrder($masterData['party_id'], $masterData['trans_prefix'], $masterData['trans_no'], $id) > 0) :
            $errorMessage['so_no'] = "SO. No. is duplicate.";
            return ['status' => 0, 'message' => $errorMessage];
        else :
            if(empty($id)):  
                $salesOrderSave = $this->store($this->transMain, $masterData);
                $orderId = $salesOrderSave['insert_id'];                
        
                $result = ['status' => 1, 'message' => 'Sales Order saved successfully.','url'=>base_url("salesOrder")];
            else:
                $orderId = $id;
                $salesOrderTrans = $this->getSalesOrderTransactions($id);
                $this->store($this->transMain, $masterData);               
                
                foreach ($salesOrderTrans as $row) :
                    if (!in_array($row->item_id, $itemData['item_id'])):
                        $this->trash($this->transChild,['id'=> $row->id]);
                    endif;
                endforeach;               
        
                $result = ['status' => 1, 'message' => 'Sales Order updated successfully.','url'=>base_url("salesOrder")];
            endif;

            foreach($itemData['item_id'] as $key => $value) :
                $transData = [
                    'id'=>$itemData['id'][$key],
                    'trans_main_id' => $orderId,
                    'entry_type' => $masterData['entry_type'],
                    'from_entry_type' => $itemData['from_entry_type'][$key],
                    'ref_id' => $itemData['ref_id'][$key],
                    'item_id' => $value,
                    'item_name' => $itemData['item_name'][$key],
                    'item_type' => $itemData['item_type'][$key],
                    'item_code' => $itemData['item_code'][$key],
                    'item_desc' => $itemData['item_desc'][$key],
                    'unit_id' => $itemData['unit_id'][$key],
                    'unit_name' => $itemData['unit_name'][$key],
                    'hsn_code' => $itemData['hsn_code'][$key],
                    'drg_rev_no' => $itemData['drg_rev_no'][$key],
                    'qty' => $itemData['qty'][$key],
                    'price' => $itemData['price'][$key],
                    'cod_date' => $itemData['cod_date'][$key],
                    'amount' => $itemData['amount'][$key],
                    'taxable_amount' => $itemData['taxable_amount'][$key],
                    'gst_per' => $itemData['gst_per'][$key],
                    'gst_amount' => $itemData['gst_amount'][$key],
                    'igst_per' => $itemData['igst_per'][$key],
                    'igst_amount' => $itemData['igst_amount'][$key],
                    'cgst_per' => $itemData['cgst_per'][$key],
                    'cgst_amount' => $itemData['cgst_amount'][$key],
                    'sgst_per' => $itemData['sgst_per'][$key],
                    'sgst_amount' => $itemData['sgst_amount'][$key],
                    'disc_per' => $itemData['disc_per'][$key],
                    'disc_amount' => $itemData['disc_amount'][$key],
                    'net_amount' => $itemData['net_amount'][$key],
                    'item_remark' => $itemData['item_remark'][$key],
                    'created_by' => $masterData['created_by']
                ];
                $this->store($this->transChild, $transData);  
                if(!empty($itemData['ref_id'][$key])):
                    $this->store($this->transChild,['id'=>$itemData['ref_id'][$key],'trans_status'=>1]);
                endif;
            endforeach;

            return $result;
        endif;
    }

    public function checkDuplicateOrder($party_id,$so_prefix,$so_no,$id = ""){
		$data['tableName'] = $this->transMain;
		$data['where']['party_id'] = $party_id;
		$data['where']['trans_prefix']  = $so_prefix;
		$data['where']['trans_no']  = $so_no;
		$data['where']['entry_type']  = 4;
		if(!empty($id)){$data['where']['id != '] = $id;}
		return $this->numRows($data);
    }

    public function getSalesOrderTransactions($id){  
        $data['tableName'] = $this->transChild;        
        $data['where']['entry_type'] = 4;
        $data['where']['trans_main_id'] = $id;
        return $this->rows($data);
    }

    public function getOrderItems($transIds){
        $data['tableName'] = $this->transChild;        
        $data['where']['entry_type'] = 4;
        $data['where_in']['trans_main_id'] = $transIds;
        return $this->rows($data);
    }

    public function getSalesOrder($id){
        $data['tableName'] = $this->transMain;
        $data['where']['id'] = $id;
        $result = $this->row($data);
        $result->items = $this->getSalesOrderTransactions($id);
        return $result;
    }

    public function deleteOrder($id){
        $transData = $this->getSalesOrderTransactions($id);

        foreach($transData as $row):
            if(!empty($row->ref_id)):
                $this->store($this->transChild,['id'=>$row->ref_id,'trans_status'=>0]);
            endif;

            $where['id'] = $row->id;
		    $this->trash($this->transChild,$where);
        endforeach;	
        
        //enquiry master delete
		return $this->trash($this->transMain,['id'=>$id],'Sales Order');
    }

    public function checkSalesOrderPendingStatus($id){
        $data['select'] = "COUNT(trans_status) as orderStatus";
        $data['where']['trans_main_id'] = $id;
        $data['where']['trans_status'] = 0;
        $data['where']['entry_type'] = 4;
        $data['tableName'] = $this->transChild;
        return $this->specificRow($data)->orderStatus;
    }

    public function completeSalesOrderItem($id, $val, $msg) {
        $this->store($this->transChild, ['id'=> $id,'trans_status' => $val]);

        $data['tableName'] = $this->transChild;
        $data['where']['id'] = $id;
        $orderId = $this->row($data)->trans_main_id;
        $pendingOrder = $this->checkSalesOrderPendingStatus($orderId);

        if(empty($pendingOrder)) :
            $this->store($this->transMain, ['id' => $orderId,'trans_status' => 2]);
        else :
            $this->store($this->transMain, ['id' => $orderId,'trans_status' => 0]);
        endif;

        return ['status' => 1, 'message' => 'Order Item ' . $msg . ' successfully.'];
    }

    public function getPartyOrders($id){
        $queryData['tableName'] = $this->transMain;
        $queryData['select'] = "id,trans_prefix,trans_no,trans_date";
        $queryData['where']['trans_status'] = 0;
        $queryData['where']['entry_type'] = 4;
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

    public function getPartyItems($party_id){
		
		$queryData['tableName'] = $this->itemMaster;
	    $queryData['select'] = "item_master.id,item_master.item_code,item_master.item_name,item_master.category_id,item_master.description, item_master.item_type,item_master.hsn_code,item_master.gst_per,item_master.price,item_master.unit_id,item_master.qty,unit_master.unit_name";
		$queryData['leftJoin']['unit_master'] = "unit_master.id = item_master.unit_id";
		$queryData['where']['item_master.item_type'] = 1;
        $queryData['where']['item_master.party_id'] = $party_id;
        $itemData = $this->rows($queryData);//print_r($party_id);
        
        $partyItems='<option value="">Select Product Name</option>';
        if(!empty($itemData)):
            $i=1;//print_r($itemData);
			foreach ($itemData as $row):
				$partyItems .= '<option value='.$row->id.' data-row='.json_encode($row).'>['.$row->item_code.'] '.$row->item_name.'</option>';
			endforeach;
        endif;
        return ['status'=>1,'partyItems'=>$partyItems];
    }
}
?>