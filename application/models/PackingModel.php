<?php
class PackingModel extends MasterModel{
    private $packingMaster = "packing_master";
    private $packingTrans = "packing_transaction";
    private $itemKit = "item_kit";
    private $stockTrans = "stock_transaction";

    public function getNetxNo(){
        $data['tableName'] = $this->packingMaster;
        $data['select'] = "MAX(trans_no) as trans_no";
        $data['where']['packing_master.trans_date >='] = $this->startYearDate;
        $data['where']['packing_master.trans_date <='] = $this->endYearDate;
		$trans_no = $this->specificRow($data)->trans_no;
		$nextTransNo = (!empty($trans_no))?($trans_no + 1):1;
		return $nextTransNo; 
    }

    public function getDTRows($data){
        $data['tableName'] = $this->packingTrans;
        $data['select'] = "packing_master.id,packing_master.trans_number,packing_master.trans_date,item_master.item_code,item_master.item_name,packing_transaction.qty_box,packing_transaction.total_box,packing_transaction.total_box_qty,packing_transaction.remark,(packing_transaction.total_box_qty - packing_transaction.dispatch_qty) as pending_qty";
        $data['leftJoin']['packing_master'] = "packing_transaction.packing_id = packing_master.id";
        $data['leftJoin']['item_master'] = "packing_transaction.item_id = item_master.id";

        if($data['status'] == 0):
            $data['where']['(packing_transaction.total_box_qty - packing_transaction.dispatch_qty) >'] = 0;
        else:
            $data['where']['(packing_transaction.total_box_qty - packing_transaction.dispatch_qty) <='] = 0;
        endif;
		
        $data['where']['packing_master.trans_date >='] = $this->startYearDate;
        $data['where']['packing_master.trans_date <='] = $this->endYearDate;
        
        $data['order_by']['packing_master.trans_no'] = "DESC";

        $data['searchCol'][] = "packing_master.trans_number";
        $data['searchCol'][] = "DATE_FORMAT(packing_master.trans_date,'%d-%m-%Y')";
        $data['searchCol'][] = "CONCAT(trans_main.trans_prefix,'/',trans_main.trans_no)";
        $data['searchCol'][] = "item_master.item_name";
        $data['searchCol'][] = "packing_transaction.qty_box";
        $data['searchCol'][] = "packing_transaction.total_box";
        $data['searchCol'][] = "packing_transaction.total_box_qty";
        $data['searchCol'][] = "(packing_transaction.total_box_qty - packing_transaction.dispatch_qty)";
        $data['searchCol'][] = "packing_master.remark";
        
		$columns = array('','');
        foreach($data['searchCol'] as $key=>$value):
            $columns[] = $value;
        endforeach;

		if(isset($data['order'])){$data['order_by'][$columns[$data['order'][0]['column']]] = $data['order'][0]['dir'];}
        return $this->pagingRows($data);
    }

    public function getItemCurrentStock($postData){ 
        $queryData['tableName'] = "stock_transaction";
        $queryData['select'] = "SUM(qty) as qty";
        $queryData['where']['item_id'] = $postData['item_id'];
        if(!empty($postData['location_id'])){$queryData['where']['location_id'] = $postData['location_id'];}
        if(!empty($postData['batch_no'])){$queryData['where']['batch_no'] = $postData['batch_no'];}
        return $this->row($queryData);
    }

    public function batchWiseItemStock($item_id){
		$data['tableName'] = "stock_transaction";
		$data['select'] = "SUM(stock_transaction.qty) as qty,stock_transaction.batch_no,stock_transaction.location_id,location_master.store_name,location_master.location";
        $data['leftJoin']['location_master'] = "stock_transaction.location_id = location_master.id";
		$data['where']['stock_transaction.item_id'] = $item_id;
		$data['order_by']['stock_transaction.id'] = "asc";
        $data['group_by'][] = "stock_transaction.location_id";
		$data['group_by'][] = "stock_transaction.batch_no";
		return $this->rows($data);
	}

    public function getPacking($id){
        $queryData['tableName'] = $this->packingMaster;
        $queryData['select'] = "packing_master.*,item_master.item_code,item_master.item_name";   
        $queryData['leftJoin']['item_master'] = "packing_master.item_id = item_master.id";
        $queryData['where']['packing_master.id'] = $id;
        $result = $this->row($queryData);
        $result->items = $this->getPackingTrans($id);
        return $result;
    }

    public function getPackingTrans($id){
        $queryData['tableName'] = $this->packingTrans;
        $queryData['select'] = "packing_transaction.*, box_master.item_code as box_item_code, box_master.item_name as box_item_name, box_master.max_order_qty as box_weight, item_master.item_code, item_master.item_name, partistion_master.item_name as partistion_item_name";   
        $queryData['leftJoin']['item_master'] = "packing_transaction.item_id = item_master.id";
        $queryData['leftJoin']['item_master as box_master'] = "packing_transaction.box_item_id = box_master.id";
        $queryData['leftJoin']['item_master as partistion_master'] = "packing_transaction.partistion_item_id = partistion_master.id";
        $queryData['where']['packing_transaction.packing_id'] = $id;
        return $this->rows($queryData);
    }

    public function getPackingTransRow($id){
        $queryData['tableName'] = $this->packingTrans; 
        $queryData['select'] = "packing_transaction.*, box_master.item_code as box_item_code, box_master.item_name as box_item_name, box_master.max_order_qty as box_weight, item_master.item_code, item_master.item_name, partistion_master.item_name as partistion_item_name";   
        $queryData['leftJoin']['item_master'] = "packing_transaction.item_id = item_master.id";
        $queryData['leftJoin']['item_master as box_master'] = "packing_transaction.box_item_id = box_master.id";
        $queryData['leftJoin']['item_master as partistion_master'] = "packing_transaction.partistion_item_id = partistion_master.id";
        $queryData['where']['packing_transaction.id'] = $id;
        return $this->row($queryData);
    }
    
    //New Store Single Batch created by Mansee @ 04.07.2023
    public function save($data){
        try {
            $this->db->trans_begin();

            if(!empty($data['id'])):
                /** Remove Stock Transaction **/
                $this->remove($this->stockTrans,['ref_id'=>$data['id'],'ref_type'=>15]);
                $this->trash($this->packingTrans,['packing_id'=>$data['id']]);
            endif;

            $materialData = $data['material_data'];unset($data['material_data']);
            $result = $this->store($this->packingMaster,$data,'Packing');
            $packingId = (empty($data['id']))?$result['insert_id']:$data['id'];
            
            $i=1;
            foreach($materialData as $row):
                if(empty($row['id'])):
                    $row['created_by'] = $this->loginId;
                else:
                    $row['updated_by'] = $this->loginId;
                endif;
                $row['packing_id'] = $packingId;
                $row['is_delete'] = 0;

                $transResult = $this->store($this->packingTrans,$row);
                $transId = (empty($row['id']))?$transResult['insert_id']:$row['id'];

                /* Box Stock Deduction */
                $stockQueryData = array();
                $stockQueryData['id']="";
                $stockQueryData['location_id']=$this->PACK_MTR_STORE->id;
                $stockQueryData['batch_no'] = "GB";
                $stockQueryData['trans_type']=2;
                $stockQueryData['item_id']=$row['box_item_id'];
                $stockQueryData['qty'] = ($row['total_box'] * -1);
                $stockQueryData['ref_type']=15;
                $stockQueryData['ref_id']=$packingId;
                $stockQueryData['trans_ref_id']=$transId;
                $stockQueryData['ref_no']=$data['trans_number'];
                $stockQueryData['ref_date']=$data['trans_date'];
                $stockQueryData['created_by']=$this->loginID;

                if($data['packing_type'] == 2 && $i == 1):
                    $this->store($this->stockTrans,$stockQueryData);
                elseif($data['packing_type'] == 1):
                    $this->store($this->stockTrans,$stockQueryData);
                endif;

                /* Partistion Stock Deduction */
                if(!empty($row['partistion_item_id'])):
                    $stockQueryData['item_id']=$row['partistion_item_id'];
                    $stockQueryData['qty'] = ($row['partistion_item_qty'] * -1);
                    $this->store($this->stockTrans,$stockQueryData);
                endif;
                
                $batchData = json_decode($row['batch_detail'],false);
                $stock_reduce = $stock_plus = ''; $i=1; $remark =[]; $grade =[]; $totalQty = 0;
                foreach($batchData as $batchRow):
                    /* Product Stock Deduction From Packing Area */
                    $stockQueryData = array();
                    $stockQueryData['id']="";
                    $stockQueryData['location_id']=$batchRow->location_id;
                    $stockQueryData['batch_no'] = $batchRow->batch_no;
					$stockQueryData['material_grade'] = $batchRow->material_grade;
                    $stockQueryData['trans_type']=2;
                    $stockQueryData['item_id']=$row['item_id'];
                    $stockQueryData['qty'] = ($batchRow->batch_qty * -1);
                    $stockQueryData['ref_type']=15;
                    $stockQueryData['ref_id']=$packingId;
                    $stockQueryData['trans_ref_id']=$transId;
                    $stockQueryData['ref_no']=$data['trans_number'];
                    $stockQueryData['ref_date']=$data['trans_date'];
                    $stockQueryData['created_by']=$this->loginID;
                    $stockReduce = $this->store($this->stockTrans,$stockQueryData);
                    
                    // Sum of Qty to merge in Plus Record
                    $totalQty += $batchRow->batch_qty;
                    $remark[] = $batchRow->batch_no;
                    $grade[] = $batchRow->material_grade;
                endforeach;

                /* Product Stock Plus to Ready to Dispatch Store */
                $stockPlus = array();
                $stockPlus['id']="";
                $stockPlus['location_id']=$this->RTD_STORE->id;
                $stockPlus['batch_no'] =$data['trans_number'];
				$stockPlus['material_grade'] = implode(',',$grade);
                $stockPlus['item_id']=$row['item_id'];
                $stockPlus['trans_type']=1;
                $stockPlus['size']=$row['qty_box'];
                $stockPlus['qty'] =  $totalQty;
                $stockPlus['ref_type']=15;
                $stockPlus['ref_id']=$packingId;
                $stockPlus['trans_ref_id']=$transId;
                $stockPlus['ref_no']=$data['trans_number'];
                $stockPlus['ref_date']=$data['trans_date'];
                $stockPlus['remark']=implode(',',$remark);
                $stockPlus['created_by']=$this->loginID;
                $stockPlus = $this->store($this->stockTrans,$stockPlus);

                $i++;
            endforeach;
            
            if ($this->db->trans_status() !== FALSE) :
                $this->db->trans_commit();
                return $result;
            endif;
        } catch (\Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
        }
    }

    public function deletePackingTrans($id){
        $packingTrans = $this->getPackingTransRow($id);
        
        $this->remove($this->stockTrans,['ref_id'=>$packingTrans->packing_id,'trans_ref_id'=>$id,'ref_type'=>15]);
        $result = $this->trash($this->packingTrans,['id'=>$id]);

        return $result;
    }
    
    public function delete($id){
        $packingOrderData = $this->getPacking($id);

        if($packingOrderData->is_delete == 0):
            /** Remove Stock Transaction **/
            $this->remove($this->stockTrans,['ref_id'=>$id,'ref_type'=>15]);
            
            foreach($packingOrderData->items as $trans):
                $this->trash($this->packingTrans,['id'=>$trans->id]);
            endforeach;
            
            return $this->trash($this->packingMaster,['id'=>$id],"Packing");
        else:
            return ['status' => 1 ,'message' => 'Packing deleted successfully.'];
        endif;
    }
}
?>