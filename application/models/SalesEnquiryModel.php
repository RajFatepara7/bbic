<?php
class SalesEnquiryModel extends MasterModel{
    private $salesEnquiryMaster = "sales_enquiry";
    private $salesEnquiryTrans = "trans_child";
    private $salesQuotation = "sales_quotation";
    private $salesQuotationTrans = "sales_quote_transaction";
    private $itemMaster = "item_master";
    private $partyMaster = "party_master";
    private $transMain = "trans_main";
    private $transChild = "trans_child";
    private $npdParts = "npd_parts";
    private $rtsTransaction = "rts_transaction";
    
    
	public function getDTRows($data){
        $data['tableName'] = $this->transChild;
        $data['select'] = 'trans_child.id,trans_child.trans_main_id,trans_child.item_name,trans_child.item_code,trans_child.trans_status,trans_child.qty, trans_main.trans_prefix,trans_main.trans_no,trans_main.trans_date,trans_main.party_name,trans_main.remark,trans_main.ref_by';
        $data['join']['trans_main'] = "trans_main.id = trans_child.trans_main_id";
		$data['where']['trans_child.entry_type'] = 1;
		if(empty($data['status'])){ $data['where']['trans_child.trans_status'] = 0; }
		else{ $data['where']['trans_child.trans_status >'] = 0; }
        $data['order_by']['trans_main.trans_date'] = "DESC";
        $data['order_by']['trans_main.id'] = "DESC";
         $data['searchCol'][] = "CONCAT('/',trans_main.trans_no)";
        $data['searchCol'][] = "DATE_FORMAT(trans_main.trans_date,'%d-%m-%Y')";
        $data['searchCol'][] = "trans_main.party_name";
        $data['searchCol'][] = "trans_child.item_name";
        $data['searchCol'][] = "trans_child.qty";
        $data['searchCol'][] = "trans_main.remark";

		$columns =array('','','trans_main.trans_no','trans_main.trans_date','trans_main.party_name','trans_child.item_name','trans_child.trans_status','trans_main.remark');
		if(isset($data['order'])){$data['order_by'][$columns[$data['order'][0]['column']]] = $data['order'][0]['dir'];}
		
		return $this->pagingRows($data);
    }
    
    public function getSalesEnquiry($id){
		$data['tableName'] = $this->transMain;
		$data['select'] = "trans_main.id,trans_main.trans_prefix,trans_main.trans_no,trans_main.trans_date,trans_main.party_id,trans_main.ref_by,trans_main.party_contact, party_master.party_name,party_master.contact_person,party_master.party_mobile,party_master.contact_email,party_master.party_phone,party_master.party_email,party_master.party_address,party_master.party_pincode";		
		$data['join']['party_master'] = 'party_master.id = trans_main.party_id';
		$data['where']['trans_main.id'] = $id;
		$result = $this->row($data);		
		$result->itemData = $this->getTransChild($id);
		return $result;
	} 
	
    public function getSalesEnquiryById($id){
		$data['tableName'] = $this->transMain;
		$data['select'] = "id,trans_prefix,trans_no,trans_date,party_id,party_name";
		$data['where']['id'] = $id;
		$result = $this->row($data);
		return $result;
	} 
	
    public function itemSearch(){
		$data['tableName'] = 'item_master';
		$data['select'] = 'item_name';
		$data['where']['item_type'] = 1;
		$result = $this->rows($data);
		$searchResult = array();
		foreach($result as $row){$searchResult[] = $row->item_name;}
		return  $searchResult;
    }

	public function getTransChild($id){
		$data['tableName'] = $this->transChild;
		/* $data['select'] = "id,entry_type,from_entry_type,trans_main_id,item_id,item_name,qty,unit_id,unit_name,automotive,price,item_remark,trans_status"; */
        $data['where']['trans_main_id'] = $id;
		$result = $this->rows($data);
		return $result;
	}

	public function getEnquiryTransPenddingConfirm($id){
		$data['tableName'] = $this->transChild;
		$data['where']['trans_main_id'] = $id;
		$data['where']['trans_status'] = 0;
		$result = $this->numRows($data);
		return $result;
	}

	public function getEnquiryTransConfirm($id){		
		$data['tableName'] = $this->transChild;
		$data['where']['trans_main_id'] = $id;
		$data['where']['trans_status'] = 1;
		$result = $this->numRows($data);
		return $result;
	}

    public function save($masterData,$itemData){
        try {
            $this->db->trans_begin();
			if($this->checkDuplicateEnquiry($masterData['party_id'],$masterData['trans_no'],$masterData['id']) > 0):
				$errorMessage['trans_no'] = "Enquiry No. is duplicate.";
				return ['status'=>0,'message'=>$errorMessage];
			endif;

			$salesEnquirySave = $this->store($this->transMain,$masterData);
			$transMainId = empty($masterData['id'])?$salesEnquirySave['insert_id']:$masterData['id'];	
			if(!empty($transMainId)):	
				$data = array();
				$data['select'] = "id";
				$data['where']['trans_main_id'] = $transMainId;
				$data['tableName'] = $this->transChild;
				$ptransIdArray = $this->rows($data);
				foreach($ptransIdArray as $key=>$value):
					if(!in_array($value->id,$itemData['id'])):		
						$this->trash($this->transChild,['id'=>$value->id]);
					endif;
				endforeach;
			endif;		

			//save sales enquiry Items
			foreach($itemData['item_name'] as $key=>$value):
				
				$item_id = $itemData['item_id'][$key];
				if(empty($item_id)){
					$itmInsData = [
						'id'=>'',
						'item_name'=>$value,
						'full_name'=>$value,
						'part_no'=>$itemData['batch_no'][$key],
						'item_type'=>1,
						'active'=>2
					];
					$itmResult = $this->store($this->itemMaster,$itmInsData);
					$item_id = $itmResult['insert_id'];
				}
				$transData = [
								'id' => $itemData['id'][$key],
								'entry_type' => $masterData['entry_type'],
								'from_entry_type' => $itemData['from_entry_type'][$key],
								'trans_main_id' => $transMainId,
								'item_id' => $item_id,
								'item_name' => $value,
								'item_type' => $itemData['item_type'][$key],
								'item_code' => $itemData['item_code'][$key],
								'item_desc' => $itemData['item_desc'][$key],
								'hsn_code' => $itemData['hsn_code'][$key],
								'price' => $itemData['price'][$key],
								'gst_per' => $itemData['gst_per'][$key],
								'qty' => $itemData['qty'][$key],
								'unit_id' => $itemData['unit_id'][$key],
								'unit_name' => $itemData['unit_name'][$key],
								'automotive' => $itemData['automotive'][$key],
								'drg_rev_no' => $itemData['drg_rev_no'][$key],
								'item_remark' => $itemData['item_remark'][$key],
								'rev_no' => $itemData['rev_no'][$key],
								'batch_no' => $itemData['batch_no'][$key],
								'grn_data' => $itemData['grn_data'][$key],
								'cod_date' => $itemData['cod_date'][$key],
								'job_card_id' => $itemData['job_card_id'][$key],
								'batch_qty' => $itemData['batch_qty'][$key],
								'p_or_m' => $itemData['p_or_m'][$key],
								'stock_eff' => $itemData['stock_eff'][$key],
								'automotive' => $itemData['automotive'][$key],
								'qty_kg' => $itemData['qty_kg'][$key],
								'quote_rev_no' => $itemData['quote_rev_no'][$key],
								'packing_qty' => $itemData['packing_qty'][$key],
								'dispatch_qty' => $itemData['dispatch_qty'][$key],
								'net_amount' => $itemData['net_amount'][$key],
								'created_by' => $masterData['created_by']
							];
				$this->store($this->transChild,$transData);					
			endforeach;

			$result = ['status'=>1,'message'=>'Sales Enquiry updated successfully.','url'=>base_url("salesEnquiry")];
			if ($this->db->trans_status() !== FALSE) :
				$this->db->trans_commit();
				return $result;
			endif;
		} catch (\Exception $e) {
			$this->db->trans_rollback();
			return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
		}
    }

    public function checkDuplicateEnquiry($party_id,$trans_no,$id = ""){
		$data['tableName'] = $this->transMain;
		$data['where']['party_id'] = $party_id;
		$data['where']['trans_no']  = $trans_no;
		$data['where']['entry_type']  = 1;
		if(!empty($id))
			$data['where']['id != '] = $id;		
		return $this->numRows($data);
    }

	
    public function deleteEnquiry($id){
        //enquiry transation delete
		$where['trans_main_id'] = $id;
		$this->trash($this->transChild,$where);
        
        //enquiry master delete
		return $this->trash($this->transMain,['id'=>$id],'Sales Enquiry');
    }

	public function closeEnquiry($id){
		$this->store($this->transMain,['id'=>$id,'trans_status'=>1]);
		return ['status'=>1,'message'=>'Sales Enquiry Closed Successfully.'];
	}

	public function reopenEnquiry($id){
		$this->store($this->transMain,['id'=>$id,'trans_status'=>0]);
		return ['status'=>1,'message'=>'Sales Enquiry re-open Successfully.'];
	}

	public function feasibilityRequestSave($data){
		try {
            $this->db->trans_begin();
			$data['trans_status'] = $data['status'];
			if($data['status'] == 2){
				$data['accepeted_by'] = $this->session->userdata('loginId');
				$data['accepeted_at'] = date("Y-m-d H:i:s");
			}
			unset($data['status']);
			$result = $this->store($this->transChild,$data);
			if ($this->db->trans_status() !== FALSE) :
				$this->db->trans_commit();
				return $result;
			endif;
		} catch (\Exception $e) {
			$this->db->trans_rollback();
			return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
		}
	}
    
	
	public function getNpdEnqDTRows($data){
        $data['tableName'] = $this->transChild;
        $data['select'] = 'trans_child.*, trans_main.trans_prefix,trans_main.trans_no,trans_main.trans_date,trans_main.party_name,trans_main.remark,trans_main.ref_by';
        $data['join']['trans_main'] = "trans_main.id = trans_child.trans_main_id";
		$data['where']['trans_child.entry_type'] = 1;
		if($data['status'] == 2){$data['where_in']['trans_child.trans_status'] = '2,3';}
		else{$data['where_in']['trans_child.trans_status'] = $data['status'];}
        $data['order_by']['trans_main.trans_date'] = "DESC";
        $data['order_by']['trans_main.id'] = "DESC";
         $data['searchCol'][] = "CONCAT('/',trans_main.trans_no)";
        $data['searchCol'][] = "DATE_FORMAT(trans_main.trans_date,'%d-%m-%Y')";
        $data['searchCol'][] = "trans_main.party_name";
        $data['searchCol'][] = "trans_child.item_name";
        $data['searchCol'][] = "trans_child.qty";
        $data['searchCol'][] = "trans_main.remark";

		$columns =array('','','trans_main.trans_no','trans_main.trans_date','trans_main.party_name','trans_child.item_name','trans_child.trans_status','trans_main.remark');
		if(isset($data['order'])){$data['order_by'][$columns[$data['order'][0]['column']]] = $data['order'][0]['dir'];}
		
		return $this->pagingRows($data);
    }

	public function getEnquiryTrans($id){
		$data['tableName'] = $this->transChild;
		$data['select'] ="trans_child.*,employee_master.emp_name as feasibility_by_name,trans_main.trans_prefix,trans_main.trans_no,trans_main.trans_date,trans_main.party_name,trans_main.remark,trans_main.ref_by";
		$data['join']['trans_main'] = "trans_main.id = trans_child.trans_main_id";
		$data['leftJoin']['employee_master'] = "employee_master.id = trans_child.feasibility_by";
        $data['where']['trans_child.id'] = $id;
		$result = $this->row($data);
		return $result;
	}

	public function saveFeasibility($data){
		try {
            $this->db->trans_begin();
			$result = $this->store($this->transChild,$data);
			if ($this->db->trans_status() !== FALSE) :
				$this->db->trans_commit();
				return $result;
			endif;
		} catch (\Exception $e) {
			$this->db->trans_rollback();
			return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
		}	
	}

	
	public function saveCFT($data){
		try {
            $this->db->trans_begin();
			$result = $this->store($this->npdParts,$data);
			if ($this->db->trans_status() !== FALSE) :
				$this->db->trans_commit();
				return $result;
			endif;
		} catch (\Exception $e) {
			$this->db->trans_rollback();
			return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
		}	
	}
	public function getEmployeeResponsibility($enq_id){
		$data['tableName'] = $this->npdParts;
		$data['select'] ="npd_parts.*,employee_master.emp_name";
		$data['leftJoin']['employee_master'] = "employee_master.id = npd_parts.emp_id";
        $data['where']['npd_parts.enq_id'] = $enq_id;
		$result = $this->rows($data);
		return $result;
	}

	public function getResponsibilityDetail($id){
		$data['tableName'] = $this->npdParts;
		$data['select'] ="npd_parts.*,employee_master.emp_name";
		$data['leftJoin']['employee_master'] = "employee_master.id = npd_parts.emp_id";
        $data['where']['npd_parts.id'] = $id;
		$result = $this->row($data);
		return $result;
	}

	public function deleteResponsibility($id){
		try {
            $this->db->trans_begin();
			$result = $this->trash($this->npdParts,['id'=>$id]);
			if ($this->db->trans_status() !== FALSE) :
				$this->db->trans_commit();
				return $result;
			endif;
		} catch (\Exception $e) {
			$this->db->trans_rollback();
			return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
		}	
	}

	public function initiateRTS($data){
		try {
            $this->db->trans_begin();
			$result = $this->store($this->transChild,$data);
			$questionList = $this->rtsQuestion->getQuestions();
			if(empty($questionList)){
				return ['status' => 2, 'message' => "Add RTS Questions. "];
			}
			foreach($questionList as $row ){
				$questionData =[
					'id'=>'',
					'enq_id'=>$data['id'],
					'question_id'=>$row->id,
				];
				$this->store($this->rtsTransaction,$questionData);
			}
			
			if ($this->db->trans_status() !== FALSE) :
				$this->db->trans_commit();
				return $result;
			endif;
		} catch (\Exception $e) {
			$this->db->trans_rollback();
			return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
		}	
	}

	public function getRTSPOints($enq_id){
		$queryData['tableName'] = $this->rtsTransaction;
        $queryData['select'] = 'rts_transaction.*,rts_quest_master.description,heading.description as heading';
        $queryData['leftJoin']['rts_quest_master'] ="rts_quest_master.id = rts_transaction.question_id";
        $queryData['leftJoin']['rts_quest_master as heading'] ="heading.id = rts_quest_master.ref_id";
        $questionList = $this->rows($queryData);

		$groupedArray = array();
		foreach($questionList as $rts){
			$groupedArray[$rts->heading][] = $rts;
		}
        return ['resultSet'=>$questionList,'groupQuestions'=>$groupedArray];
	}

	public function saveRTSQuestions($data){
		try {
            $this->db->trans_begin();
			$result = $this->store($this->rtsTransaction,$data);
			if ($this->db->trans_status() !== FALSE) :
				$this->db->trans_commit();
				return $result;
			endif;
		} catch (\Exception $e) {
			$this->db->trans_rollback();
			return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
		}	
	}

	public function getEmptyRtsData($enq_id){
		$queryData['tableName'] = $this->rtsTransaction;
       	$queryData['where']['enq_id']=$enq_id;
       	$queryData['where']['q_status']=0;
        return $this->rows($queryData);
	}
}
?>