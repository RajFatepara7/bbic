<?php 
class FoundryInwardModel extends MasterModel
{
	private $foundry_inward = "foundry_inward";
	private $stockTrans = "stock_transaction";
   
    public function getNextNo(){
        $queryData['tableName'] = $this->foundry_inward; 
        $queryData['select'] = "ifnull(MAX(trans_no + 1),1) as next_no";
        return $this->row($queryData)->next_no;
    }

	public function getDTRows($data){
        $data['tableName'] = $this->foundry_inward;
        $data['select'] = "foundry_inward.*,fg.item_name";
        $data['leftJoin']['item_master'] = "item_master.id = foundry_inward.item_id";
        $data['leftJoin']['item_master as fg'] = "item_master.fg_id = fg.id";
        
        if(empty($data['status'])){
            $data['where']['foundry_inward.issue_qty <= '] = 0;
        }else{
            $data['where']['foundry_inward.issue_qty > '] = 0;
        }
		
        $data['order_by']['foundry_inward.trans_date'] = "DESC";
        $data['order_by']['foundry_inward.id'] = "DESC";

        $data['searchCol'][] = "";
		$data['searchCol'][] = "";
        $data['searchCol'][] = "foundry_inward.trans_number";
        $data['searchCol'][] = "DATE_FORMAT(foundry_inward.trans_date,'%d-%m-%Y')";
		$data['searchCol'][] = "foundry_inward.m_outward_no";
		$data['searchCol'][] = "DATE_FORMAT(foundry_inward.mo_date,'%d-%m-%Y')";
        $data['searchCol'][] = "foundry_inward.oa_no";
        $data['searchCol'][] = "foundry_inward.party_code";
        $data['searchCol'][] = "foundry_inward.po_no";
        $data['searchCol'][] = "foundry_inward.po_line";
        $data['searchCol'][] = "foundry_inward.po_qty";
        $data['searchCol'][] = "foundry_inward.item_remark";
        $data['searchCol'][] = "foundry_inward.prc_no";
        $data['searchCol'][] = "foundry_inward.item_code";
        $data['searchCol'][] = "item_master.item_name";
        $data['searchCol'][] = "foundry_inward.pattern_no";
        $data['searchCol'][] = "foundry_inward.part_no";
        $data['searchCol'][] = "foundry_inward.mc_drw_no";
        $data['searchCol'][] = "foundry_inward.material_grade";
        $data['searchCol'][] = "foundry_inward.batch_no";
        $data['searchCol'][] = "foundry_inward.wt_pcs";
        $data['searchCol'][] = "foundry_inward.qty";
        $data['searchCol'][] = "foundry_inward.ok_qty";
        $data['searchCol'][] = "foundry_inward.short_qty";
        $data['searchCol'][] = "foundry_inward.rej_qty";

		$columns =array('','','foundry_inward.trans_number','foundry_inward.trans_date',"foundry_inward.m_outward_no", "DATE_FORMAT(foundry_inward.mo_date,'%d-%m-%Y')","foundry_inward.oa_no","foundry_inward.party_code","foundry_inward.po_no","foundry_inward.po_line","foundry_inward.po_qty","foundry_inward.item_remark","foundry_inward.prc_no","foundry_inward.item_code","item_master.item_name","foundry_inward.pattern_no","foundry_inward.part_no","foundry_inward.mc_drw_no","foundry_inward.material_grade","foundry_inward.batch_no","foundry_inward.wt_pcs","foundry_inward.qty","foundry_inward.ok_qty","foundry_inward.short_qty","foundry_inward.rej_qty");
		if(isset($data['order'])){$data['order_by'][$columns[$data['order'][0]['column']]] = $data['order'][0]['dir'];}

        return $this->pagingRows($data); 
	}

	public function save($itemData){
		try {
            $this->db->trans_begin();
			
			$fiData = $this->foundryInward->getInwardTransactions(['trans_number'=>$itemData['trans_number']]);
			if(!empty($fiData)){
				foreach($fiData as $row){
					if(!in_array($row->id,$itemData['id'])):						
						$this->trash($this->foundry_inward,['id'=>$row->id]);
					endif;
				}	
			}
			$i=1;
			foreach($itemData['item_id'] as $key=>$value):
				$transData = [
								'id' => $itemData['id'][$key],
								'trans_no' => $itemData['trans_no'],
								'trans_prefix' => $itemData['trans_prefix'],
								'trans_number' => $itemData['trans_number'],
								'trans_date' => date("Y-m-d"),
								'm_outward_no'=>$itemData['m_outward_no'][$key],
								'mo_date'=>date("Y-m-d",strtotime(strtr($itemData['mo_date'][$key], '/', '-'))),
								'oa_no'=>$itemData['oa_no'][$key],
								'party_code'=>$itemData['party_code'][$key],
								'po_no'=>$itemData['po_no'][$key],
								'po_line'=>$itemData['po_line'][$key],
								'po_qty'=>$itemData['po_qty'][$key],
								'item_remark'=>$itemData['item_remark'][$key],
								'prc_no'=>$itemData['prc_no'][$key],
								'item_id'=> $value,
								'item_code'=>$itemData['item_code'][$key],
								'item_description'=>$itemData['item_description'][$key],
								'pattern_no'=>$itemData['pattern_no'][$key],
								'part_no'=>$itemData['part_no'][$key],
								'mc_drw_no'=>$itemData['mc_drw_no'][$key],
								'material_grade'=>$itemData['material_grade'][$key],
								'batch_no'=>$itemData['batch_no'][$key],
								'wt_pcs' => $itemData['wt_pcs'][$key],
								'qty' => $itemData['qty'][$key],
								'mc_drw_no' => $itemData['mc_drw_no'][$key],
								'location_id' => $itemData['location_id'][$key],
								'created_by' => $itemData['created_by']
							];	
				$inwardData = $this->getInwardNoData($transData['m_outward_no']);
				if(!empty($inwardData)){
					if (($inwardData->trans_no != $transData['trans_no']) && ($inwardData->m_outward_no == $transData['m_outward_no'])){
						$errorMessage['m_outward_no'.$i] = "M. Outward No is duplicate.";
						return ['status' => 0, 'message' => $errorMessage];
					}else{
						$result = $this->store($this->foundry_inward,$transData);
					}	
				}else{
					$result = $this->store($this->foundry_inward,$transData);
				}	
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

	public function getInwardNoData($m_outward_no){
		$data['tableName'] = $this->foundry_inward;
		$data['where']['m_outward_no'] = $m_outward_no;
		return $this->row($data);
    }

	public function getInwardTransactions($postData){
		$data['tableName'] = $this->foundry_inward;
        $data['select'] = "foundry_inward.*,fg.item_name,fg.item_code";
        $data['join']['item_master'] = "item_master.id = foundry_inward.item_id";
        $data['join']['item_master as fg'] = "item_master.fg_id = fg.id";
        $data['leftJoin']['location_master'] = "location_master.id = foundry_inward.location_id";
       	if(!empty($postData['id'])){ $data['where']['foundry_inward.id'] = $postData['id'];}       
       	if(!empty($postData['trans_number'])){ $data['where']['foundry_inward.trans_number'] = $postData['trans_number'];}       
		$result = $this->rows($data);
		return $result;
	}

	public function inwardData($id){
		$data['tableName'] = $this->foundry_inward;
		$data['select'] = "foundry_inward.*,fg.item_name,fg.item_code,fg.full_name";
        $data['join']['item_master'] = "item_master.id = foundry_inward.item_id";
        $data['join']['item_master as fg'] = "item_master.fg_id = fg.id";
        $data['where']['foundry_inward.id'] = $id;
		$result = $this->row($data);
		return $result;
	}

	public function delete($id){
		try {
            $this->db->trans_begin();
			$result = $this->trash($this->foundry_inward,['id'=>$id]);
			if ($this->db->trans_status() !== FALSE) :
                $this->db->trans_commit();
                return $result;
            endif;
        } catch (\Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
        }
	}

	public function saveInwardQc($data){
		try {
            $this->db->trans_begin();
			$inwardData  = $this->foundryInward->inwardData($data['id']);
			$stockQueryData = [
				'id'=>'',
				'location_id'=>$data['location_id'],
				'batch_no'=>$inwardData->batch_no,
				'trans_type'=>1,
				'item_id'=>$inwardData->item_id,
				'qty'=>$data['ok_qty'],
				'ref_type'=>35,
				'ref_id'=>$inwardData->id,
				'ref_no'=>$inwardData->trans_no,
				'ref_date'=>date("Y-m-d"),
				'created_by'=>$this->loginID
			];
			$this->store($this->stockTrans,$stockQueryData);
			
			$result = $this->store($this->foundry_inward,['id'=>$data['id'],'status'=>1,'ok_qty'=>$data['ok_qty'],'rej_qty'=>$data['rej_qty'],'short_qty'=>$data['short_qty']]);
			if ($this->db->trans_status() !== FALSE) :
                $this->db->trans_commit();
                return $result;
            endif;
        } catch (\Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
        }
	}
	
	public function getFoundryStockData($postData){
		$data['tableName'] = $this->foundry_inward;
        $data['select'] = "foundry_inward.*,fg.item_name,fg.item_code,fg.party_code,location_master.location";
        $data['join']['item_master'] = "item_master.id = foundry_inward.item_id";
        $data['join']['item_master as fg'] = "item_master.fg_id = fg.id";
        $data['leftJoin']['location_master'] = "location_master.id = foundry_inward.location_id";
       	if(!empty($postData['item_id'])){ $data['where_in']['foundry_inward.item_id'] = $postData['item_id'];}   
       	if(!empty($postData['item_code'])){ $data['where']['foundry_inward.item_code'] = $postData['item_code'];}   
       	if(!empty($postData['material_grade'])){ $data['where']['foundry_inward.material_grade'] = $postData['material_grade'];}   
		$data['customWhere'][] ='(foundry_inward.qty-foundry_inward.issue_qty) > 0';          
		$result = $this->rows($data);
		return $result;
	}
	
	/* Created By :- Sweta @29-08-2023 */
	public function getPartyCodeList(){
		$data['tableName'] = $this->foundry_inward;
		$data['select'] = "DISTINCT(party_code)";
		return $this->rows($data);
	}

	/* Created By :- Sweta @29-08-2023 */
	public function getBatchNoList(){
		$data['tableName'] = $this->foundry_inward;
		$data['select'] = "DISTINCT(batch_no)";
		return $this->rows($data);
	}
}
?>