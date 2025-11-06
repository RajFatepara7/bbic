<?php 
class PurchaseReportModel extends MasterModel
{
    private $mirTable = "mir";
    private $grnTrans = "grn_transaction";
    private $purchaseTrans = "purchase_order_trans";

    public function getPurchaseMonitoring($data){
        $queryData = array();
		$queryData['tableName'] = $this->purchaseTrans;
		$queryData['select'] = 'purchase_order_trans.*,purchase_order_master.po_date,item_master.item_name,item_master.full_name,party_master.party_name,purchase_order_master.po_prefix,purchase_order_master.po_no,purchase_order_master.remark';
		$queryData['join']['purchase_order_master'] = 'purchase_order_master.id = purchase_order_trans.order_id';
		$queryData['leftJoin']['item_master'] = 'item_master.id = purchase_order_trans.item_id';
		$queryData['leftJoin']['party_master'] = 'party_master.id = purchase_order_master.party_id';
		if(!empty($data['item_type'])){$queryData['where']['item_master.item_type'] = $data['item_type'];}
		if(!empty($data['party_id'])){$queryData['where']['purchase_order_master.party_id'] = $data['party_id'];}
        $queryData['customWhere'][] = "purchase_order_master.po_date BETWEEN '".$data['from_date']."' AND '".$data['to_date']."'";
        $queryData['where']['purchase_order_master.order_type'] = 0;
		$queryData['order_by']['purchase_order_master.po_date'] = 'ASC';
		return $this->rows($queryData);
    }
    
    public function getPurchaseReceipt($data){
        $queryData = array();
		$queryData['tableName'] = $this->mirTable;
		$queryData['select'] = 'mir.*,ge.trans_prefix as ge_prefix,ge.trans_no as ge_no,ge.inv_no as geinv_no,ge.doc_no as gedoc_no';
		$queryData['leftJoin']['mir as ge'] = 'mir.ref_id = ge.id';
		$queryData['where']['mir.trans_type'] = 2;
		$queryData['where']['mir.item_id'] = $data['item_id'];
		$queryData['where']['mir.po_trans_id'] = $data['grn_trans_id'];
        //$queryData['customWhere'][] = "mir.trans_date BETWEEN '".$data['from_date']."' AND '".$data['to_date']."'";
		$queryData['order_by']['mir.trans_date'] = 'ASC';
		$result = $this->rows($queryData);
		return $result;
    }
    

	public function getPurchaseAnalysis($data){
        $queryData = array();
		$queryData['tableName'] = $this->purchaseTrans;
        $queryData['select'] = "purchase_order_trans.*,purchase_order_master.po_no,purchase_order_master.po_prefix,purchase_order_master.po_date,purchase_order_master.party_id,purchase_order_master.net_amount,party_master.party_name,item_master.full_name,item_master.item_name";
        $queryData['leftJoin']['purchase_order_master'] = "purchase_order_master.id = purchase_order_trans.order_id AND purchase_order_master.is_delete = 0";
        $queryData['leftJoin']['party_master'] = "purchase_order_master.party_id = party_master.id";
        $queryData['leftJoin']['item_master'] = "item_master.id = purchase_order_trans.item_id";
        $queryData['where']['purchase_order_master.order_type !='] = 3;
        $queryData['customWhere'][] = "purchase_order_master.po_date BETWEEN '".$data['from_date']."' AND '".$data['to_date']."'";
		if(!empty($data['party_id'])){ $queryData['where']['purchase_order_master.party_id'] = $data['party_id'];} 
        if(!empty($data['item_id'])){ $queryData['where']['purchase_order_trans.item_id'] = $data['item_id'];}  
        if(!empty($data['item_type'])){ $queryData['where']['item_master.item_type'] = $data['item_type'];}  
        
        if(!empty($data['status']) AND $data['status'] == 0){
            $queryData['where']['purchase_order_trans.order_status'] = 0;
        }elseif(!empty($data['status']) AND $data['status'] == 1){
            $queryData['where']['purchase_order_trans.order_status'] = 1;
        }
		return $this->rows($queryData);
    }

    public function getPurchaseInward($data){
		$queryData = array();
		$queryData['tableName'] = $this->mirTable;
		$queryData['select'] = 'mir.*,purchase_order_trans.price as rate,party_master.party_name,item_master.item_name,purchase_order_master.po_prefix,purchase_order_master.po_no,purchase_order_master.po_date';
		$queryData['join']['item_master'] = 'item_master.id = mir.item_id';
		$queryData['join']['party_master'] = 'party_master.id = mir.party_id';
		$queryData['leftJoin']['purchase_order_master'] = 'purchase_order_master.id = mir.po_id';
		$queryData['leftJoin']['purchase_order_trans'] = 'purchase_order_trans.id = mir.po_trans_id';
		$queryData['where']['mir.trans_type'] = 2;

		if(!empty($data['item_type'])){$queryData['where']['item_master.item_type'] = $data['item_type'];}
        $queryData['customWhere'][] = "mir.trans_date BETWEEN '".$data['from_date']."' AND '".$data['to_date']."'";
		$queryData['order_by']['mir.trans_date'] = 'DESC';
		return $this->rows($queryData);
	}
}
?>