<?php
class GeneralIssueModel extends MasterModel{

    private $stock_transaction = "stock_transaction";
  
    public function getDTRows($data){
            $data['tableName'] = $this->stock_transaction;
            $data['select'] = "stock_transaction.*,item_master.full_name,item_master.item_code,item_master.item_name";
            $data['leftJoin']['item_master'] =  "stock_transaction.item_id = item_master.id";
            $data['where']['stock_transaction.ref_date >= '] = $this->startYearDate;
            $data['where']['stock_transaction.ref_date <= '] = $this->endYearDate;
            $data['where']['stock_transaction.ref_id'] = 0;
            $data['where']['stock_transaction.trans_ref_id'] = 0;
            $data['where']['stock_transaction.ref_type'] = 16;
            $data['where']['stock_transaction.trans_type'] = 2;

            $data['searchCol'][] = "DATE_FORMAT(stock_transaction.ref_date,'%d-%m-%Y')";
            $data['searchCol'][] = "item_master.item_code";
            $data['searchCol'][] = "item_master.item_name";
            $data['searchCol'][] = "ABS(stock_transaction.qty)";
            $data['searchCol'][] = "stock_transaction.remark";

            $columns =array('','','stock_transaction.ref_date','item_master.item_code','item_master.item_name','stock_transaction.qty','stock_transaction.remark');
		    if(isset($data['order'])):
                $data['order_by'][$columns[$data['order'][0]['column']]] = $data['order'][0]['dir'];
            endif;            
       
        return $this->pagingRows($data);
    }

    /****  Issue */
    public function save($data){
        try {
            $this->db->trans_begin();
            foreach($data['location_id'] as $key=>$location_id){
                if($data['batch_qty'][$key] > 0){
                    $issueData = [
                        'id' => '',
                        'location_id' => $location_id,
                        'batch_no' => $data['batch_no'][$key],
                        'trans_type' => 2,
                        'item_id' => $data['item_id'],
                        'qty' => '-'.$data['batch_qty'][$key],
                        'ref_type' => 16,
                        'ref_date' => date("Y-m-d"),
                        'created_by' => $data['created_by'],
                        'remark' => $data['remark'],
                        'created_at' => date("Y-m-d H:i:s"),
                    ];            
                    $this->store($this->stock_transaction, $issueData);
                }
            }

            if ($this->db->trans_status() !== FALSE) :
                $this->db->trans_commit();
                return ['status' => 1, 'message' => 'Material Issue suucessfully.'];
            endif;
        } catch (\Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
        }
    }

    public function delete($id){
        try {
            $this->db->trans_begin();
            $result =  $this->trash($this->stock_transaction,['id'=>$id],'Store');
            if ($this->db->trans_status() !== FALSE) :
                $this->db->trans_commit();
                return $result;
            endif;
        } catch (\Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
        }
    }
  
}
?>