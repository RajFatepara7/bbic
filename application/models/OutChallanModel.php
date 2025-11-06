<?php
class OutChallanModel extends MasterModel{
    private $transMain = "in_out_challan";
    private $transChild = "in_out_challan_trans";
    private $instrumentsReturn = "instruments_return";

    public function nextTransNo($entry_type){
        $data['select'] = "MAX(challan_no) as challan_no";
        $data['where']['challan_type'] = $entry_type;
        $data['where']['challan_date >= '] = $this->startYearDate;
        $data['where']['challan_date <= '] = $this->endYearDate;
        $data['tableName'] = $this->transMain;
		$trans_no = $this->specificRow($data)->challan_no;
		$nextTransNo = (!empty($trans_no))?($trans_no + 1):1;        
		return $nextTransNo;
    }
    
    public function getDTRows($data){
        $data['tableName'] = $this->transMain;
        $data['where']['in_out_challan.challan_date >= '] = $this->startYearDate;
        $data['where']['in_out_challan.challan_date <= '] = $this->endYearDate;
        $data['where']['in_out_challan.challan_type'] = 2;
        $data['order_by']['in_out_challan.id'] = 'DESC';

        $data['searchCol'][] = "CONCAT('/',in_out_challan.challan_no)";
        $data['searchCol'][] = "DATE_FORMAT(in_out_challan.challan_date,'%d-%m-%Y')";
        $data['searchCol'][] = "in_out_challan.party_name";
        $data['searchCol'][] = "in_out_challan_trans.item_name";
        $data['searchCol'][] = "in_out_challan_trans.qty";

		$columns =array('','','in_out_challan.challan_no','in_out_challan.challan_date','in_out_challan.party_name','in_out_challan_trans.item_name','in_out_challan_trans.qty','in_out_challan_trans.item_remark');
		if(isset($data['order'])){$data['order_by'][$columns[$data['order'][0]['column']]] = $data['order'][0]['dir'];}
		return $this->pagingRows($data);
    }

    public function challanTransRow($trans_id){
        $queryData['tableName'] = $this->transChild;
        $queryData['where']['id'] = $trans_id;
        return $this->row($queryData);
    }

    public function save($masterData,$itemData){
        try{
            $this->db->trans_begin();

            if(empty($masterData['id'])):
                $masterData['challan_no'] = $this->nextTransNo(2);
                $outChallan = $this->store($this->transMain,$masterData);
                $mainId = $outChallan['insert_id'];
                $result = ['status'=>1,'message'=>'Challan Saved Successfully.','url'=>base_url("outChallan")];
            else:
                $this->store($this->transMain,$masterData);
                $mainId = $masterData['id'];
                $challanItems = $this->getOutChallanTrans($mainId);
                foreach($challanItems as $row):
                    if(!in_array($row->id,$itemData['id'])):
                        $this->trash($this->transChild,['id'=>$row->id]);
                    endif;
                endforeach;

                $result = ['status'=>1,'message'=>'Challan updated Successfully.','url'=>base_url("outChallan")];
            endif;

            foreach($itemData['item_id'] as $key=>$value):
        
                $transData = [
                    'id' => $itemData['id'][$key],
                    'in_out_ch_id' => $mainId,
                    'item_id' => $value,
                    'item_name' => $itemData['item_name'][$key], 
                    'qty' => $itemData['qty'][$key],               
                    'unit_id' => $itemData['unit_id'][$key],               
                    'is_returnable' => $itemData['is_returnable'][$key],        
                    'item_remark' => $itemData['item_remark'][$key],
                    'created_by' => $itemData['created_by']
                ];
                /** Insert Record in Delivery Transaction **/
                $this->store($this->transChild,$transData);
            endforeach;
            
            if ($this->db->trans_status() !== FALSE):
                $this->db->trans_commit();
                return $result;
            endif;
        }catch(\Exception $e){
            $this->db->trans_rollback();
            return ['status'=>2,'message'=>"somthing is wrong. Error : ".$e->getMessage()];
        }	
    }

    public function getOutChallanTrans($id){
        $queryData = array();
        $queryData['tableName'] = $this->transChild;
        $queryData['where']['in_out_ch_id'] = $id;
        return $this->rows($queryData);
    }

    public function getOutChallanTransRow($id){
        $queryData = array();
        $queryData['tableName'] = $this->transChild;
        $queryData['where']['id'] = $id;
        return $this->row($queryData);
    }

    public function getOutChallan($id){
        $queryData['tableName'] = $this->transMain;
        $queryData['select'] = "in_out_challan.*,party_master.party_address,party_master.contact_person,party_master.party_phone,party_master.party_email,party_master.gstin";
        $queryData['leftJoin']['party_master'] = "party_master.id = in_out_challan.party_id";
        $queryData['where']['in_out_challan.id'] = $id;
        $challanData = $this->row($queryData);
        $challanData->itemData = $this->getOutChallanTrans($id);
        return $challanData;
    }

    public function deleteChallan($id){
        try{
            $this->db->trans_begin();
            $transData = $this->getOutChallanTrans($id);
            foreach($transData as $row):    
                $this->trash($this->transChild,['id'=>$row->id]);
            endforeach;
            $result = $this->trash($this->transMain,['id'=>$id],'Challan');
            if ($this->db->trans_status() !== FALSE):
                $this->db->trans_commit();
                return $result;
            endif;
        }catch(\Exception $e){
            $this->db->trans_rollback();
            return ['status'=>2,'message'=>"somthing is wrong. Error : ".$e->getMessage()];
        }	
    }

    public function getReceiveItemTrans($data){
        $queryData['tableName'] = $this->instrumentsReturn;
        $queryData['select'] = 'instruments_return.*,in_out_challan_trans.item_name';
        $queryData['join']['in_out_challan_trans'] = "in_out_challan_trans.id = instruments_return.challan_trans_id";
        $queryData['where']['instruments_return.ref_id'] = $data['ref_id'];
        $itemTrans = $this->rows($queryData);
        $htmlData = "";
        if(!empty($itemTrans)):
            $i=1;
            foreach($itemTrans as $row):
                $deleteBtn = '<button type="button" onclick="trashReceiveItem('.$row->id.','.abs($row->return_qty).');" class="btn btn-outline-danger waves-effect waves-light"><i class="ti-trash"></i></button>';
                $htmlData .= '<tr>
                    <td>'.$i++.'</td>
                    <td>'.$row->item_name.'</td>
                    <td>'.date("d-m-Y",strtotime($row->return_date)).'</td>
                    <td>'.abs($row->return_qty).'</td>
                    <td>'.$deleteBtn.'</td>
                </tr>';
            endforeach;
        endif;
        $option = "<option value=''>Select Item</option>"; $pendingQty='';
        $itemData = $this->getItemList($data['ref_id']);
        foreach ($itemData as $row) :
            $pendingQty = $row->qty - $row->return_qty;
            $option .= '<option value="' . $row->id .'">' . $row->item_name . ' (Pend. Qty:'.$pendingQty.')</option>';
        endforeach;

        return ['status'=>1,'result'=>$itemTrans,'resultHtml'=>$htmlData,'option' =>$option ];
    }

    public function saveReceiveItem($data){ 
        try{
            $this->db->trans_begin();  
            $stockReturnData = [
                'id'=>'',
                'challan_trans_id'=>$data['challan_trans_id'],
                'challan_type'=> 1,
                'return_date'=>$data['return_date'],
                'ref_id'=>$data['ref_id'],
                'return_qty'=>$data['qty'],
                'created_by'=>$data['created_by']
            ];
            $result = $this->store($this->instrumentsReturn,$stockReturnData);
            $setData = Array();
            $setData['tableName'] = $this->transChild;
            $setData['where']['id'] = $data['challan_trans_id'];
            $setData['set']['return_qty'] = 'return_qty, + '.$data['qty'];
            $this->setValue($setData);

            unset($data['challan_trans_id']);
            $result = $this->getReceiveItemTrans($data);
            if ($this->db->trans_status() !== FALSE):
                $this->db->trans_commit();
                return $result;
            endif;
        }catch(\Exception $e){
            $this->db->trans_rollback();
            return ['status'=>2,'message'=>"somthing is wrong. Error : ".$e->getMessage()];
        }	
    }

    public function deleteReceiveItem($id){ 
        try{
            $this->db->trans_begin();
            $queryData['tableName'] = $this->instrumentsReturn;
            $queryData['where']['id'] = $id;
            $transRow = $this->row($queryData);

            /** Update Item Stock **/
            $this->edit($this->instrumentsReturn,['id'=>$transRow->id],['is_delete'=>1]);

            $setData = Array();
            $setData['tableName'] = $this->transChild;
            $setData['where']['id'] = $transRow->challan_trans_id;
            $setData['set']['return_qty'] = 'return_qty, - '.abs($transRow->return_qty);
            $this->setValue($setData);

            $result = $this->getReceiveItemTrans(['ref_id'=>$transRow->ref_id]);
            if ($this->db->trans_status() !== FALSE):
                $this->db->trans_commit();
                return $result;
            endif;
        }catch(\Exception $e){
            $this->db->trans_rollback();
            return ['status'=>2,'message'=>"somthing is wrong. Error : ".$e->getMessage()];
        }	
    }

    public function getItemList($id){
        $queryData = array();
        $queryData['tableName'] = $this->transChild;
        $queryData['where']['is_returnable'] = 1;
        $queryData['where']['in_out_ch_id'] = $id;
        $queryData['where']['(qty - return_qty) >'] = 0;
        return $this->rows($queryData);
    }
	
	/*  Create By : Avruti @29-11-2021 10:10 AM
        update by : 
        note : 
    */
    //---------------- API Code Start ------//

    public function getCount(){        
        $data['tableName'] = $this->transChild;
        return $this->numRows($data);
    }

    public function getOutChallanList_api($limit, $start,$type=0){
        $data['tableName'] = $this->transChild;
        $data['select'] = 'in_out_challan_trans.*,in_out_challan.id as trans_main_id,in_out_challan.challan_prefix,in_out_challan.challan_no,in_out_challan.challan_type,in_out_challan.challan_date,in_out_challan.party_id,in_out_challan.party_name';
        $data['join']['in_out_challan'] = "in_out_challan.id = in_out_challan_trans.in_out_ch_id";
		$data['where']['in_out_challan.challan_type'] = 2;
        
        $data['length'] = $limit;
        $data['start'] = $start;
        return $this->rows($data);
    }

    //------ API Code End -------//
}
?>