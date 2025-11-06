<?php
class PdiModel extends MasterModel
{
    private $ic_inspection = "ic_inspection";
    private $fir_master = "fir_master";
  
   
    public function getDTRows($data)
    {
        $data['tableName'] = $this->ic_inspection;
        $data['select'] = "ic_inspection.*,item_master.item_name,item_master.full_name,item_master.item_code,employee_master.emp_name,";

        $data['leftJoin']['employee_master'] = "ic_inspection.created_by = employee_master.id";
        $data['leftJoin']['item_master'] = "item_master.id = ic_inspection.item_id";
        $data['where']['ic_inspection.trans_type'] = 3;
        $data['where']['ic_inspection.status'] = $data['status'];
        $data['order_by']['ic_inspection.created_at'] = "DESC";
        $data['order_by']['ic_inspection.id'] = "DESC";

        $data['searchCol'][] = "DATE_FORMAT(ic_inspection.created_at,'%d-%m-%Y')";
        $data['searchCol'][] = "ic_inspection.trans_no";
        $data['searchCol'][] = "item_master.item_code";
        $data['searchCol'][] = "item_master.full_name";
        $data['searchCol'][] = "ic_inspection.remark";
        $data['searchCol'][] = "employee_master.emp_name";

        $columns = array('', '', 'ic_inspection.created_at', 'ic_inspection.batch_no', "item_master.item_code", 'item_master.full_name', 'ic_inspection.remark', 'employee_master.emp_name');
        if (isset($data['order'])) {
            $data['order_by'][$columns[$data['order'][0]['column']]] = $data['order'][0]['dir'];
        }
        $result = $this->pagingRows($data);
        return $result;
    }

    public function getNextPDINo($postData){
        $data['tableName'] = $this->ic_inspection;
        $data['select'] = "MAX(trans_no) as trans_no";
        $data['where']['trans_type'] = $postData['trans_type'];
        $data['where']['item_id'] = $postData['item_id'];
        $data['where']['YEAR(created_at)'] = date("Y");
        $data['where']['MONTH(created_at)'] = date("m");
        $maxNo = $this->specificRow($data)->trans_no;
		$nextIIRNo = (!empty($maxNo))?($maxNo + 1):1;
		return $nextIIRNo;
    }

    public function getPendingPDIQty($postData){
        $data['tableName'] = $this->fir_master;
        $data['select'] = "fir_master.*";
        $data['where']['fir_master.item_id'] = $postData['item_id'] ;
        // $data['customWhere'][] = "(fir_master.total_ok_qty-fir_master.pdi_qty) > 0" ;
        return $this->rows($data);
    }

    public function save($data){
        try{
			$this->db->trans_begin();
            
            $pdiData = [
                'id'=>$data['id'],
                'trans_type'=>3,
                'trans_date'=>$data['trans_date'],
                'item_id'=>$data['item_id'],
                'observation_sample'=>$data['observation_sample'],
                'param_count'=>$data['param_count'],
                'created_by'=>$data['created_by'],
                'parameter_ids'=>$data['parameter_ids'],
                'lot_qty'=>array_sum($data['batch_quantity']),
                'remark'=>$data['remark'],
                'created_at'=>date("Y-m-d H:i:s"),
            ];
            if(empty($data['id'])){ 
                $year = n2y(date('Y'));
                $month = n2m(date('m'));
                $pdiData['trans_no']=$this->pdi->getNextPDINo(['item_id'=>$data['item_id'],'trans_type'=>3]);
                $pdiData['batch_no']='PDI-'.$year.$month.sprintf("%02d",$pdiData['trans_no']); 
            }else{
                $pdiStock = $this->getPDIStock($data['id']);
                foreach($pdiStock as $row){
                    $setData = array();
                    $setData['tableName'] = $this->fir_master;
                    $setData['where']['id'] = $row->trans_ref_id;
                    $setData['set']['pdi_qty'] = 'pdi_qty, - '.$row->qty;
                    $this->setValue($setData);

                    $this->remove('stock_transaction',['id'=>$row->id]);
                }
                $pdiData['batch_no'] = $data['batch_no'];
            }
			$result = $this->store($this->ic_inspection,$pdiData);
            $pdi_id = !empty($data['id'])?$data['id']:$result['insert_id'];
            foreach($data['fir_id'] as $key=>$value){
                if($data['batch_quantity'][$key] > 0){
                    $stockData = [
                        'id' => '',
                        'location_id' => $this->PDI_STORE->id,
                        'batch_no' => $data['batch_number'][$key],
                        'trans_type' => 1,
                        'item_id' => $data['item_id'],
                        'qty' => $data['batch_quantity'][$key],
                        'ref_type' => 25,
                        'ref_id' => $pdi_id,
                        'trans_ref_id' =>$value,
                        'ref_no' => $pdiData['batch_no'],
                        'ref_date' => date("Y-m-d"),
                        'stock_type' => "FRESH",
                        'created_by' => $this->loginId,
                        'stock_effect'=>0
                    ];            
                    $this->store('stock_transaction', $stockData);
                    $setData = array();
                    $setData['tableName'] = $this->fir_master;
                    $setData['where']['id'] = $value;
                    $setData['set']['pdi_qty'] = 'pdi_qty, + '.$data['batch_quantity'][$key];
                    $this->setValue($setData);
                }
            }
			$result['url']='pdi';
			if ($this->db->trans_status() !== FALSE):
				$this->db->trans_commit();
				return $result;
			endif;
		}catch(\Exception $e){
			$this->db->trans_rollback();
			return ['status'=>2,'message'=>"somthing is wrong. Error : ".$e->getMessage()];
		}	
    }
   
    public function getPDIData($id){
		$data['tableName'] = $this->ic_inspection;
        $data['select'] = "ic_inspection.*,item_master.item_name,item_master.full_name,item_master.item_code,item_master.drawing_no,item_master.rev_no,employee_master.emp_name,job_card.job_number,job_card.process,process_master.process_name,mc.item_name as machine_name,mc.item_code as machine_code,party_master.party_name";
        $data['leftJoin']['employee_master'] = "ic_inspection.created_by = employee_master.id";
        $data['leftJoin']['job_card'] = "job_card.id = ic_inspection.mir_id";
        $data['leftJoin']['item_master'] = "item_master.id = ic_inspection.item_id";
        $data['leftJoin']['party_master'] = "party_master.id = item_master.party_id";
        $data['leftJoin']['item_master as mc'] = "mc.id = ic_inspection.party_id";
        $data['leftJoin']['process_master'] = "process_master.id = ic_inspection.mir_trans_id";
		$data['where']['ic_inspection.id'] = $id;    
		return $this->row($data);
	}

    public function getPDIStock($pdi_id){
        $queryData = array();
        $queryData['tableName'] = "stock_transaction";
        $queryData['where']['ref_id'] = $pdi_id;
        $queryData['where']['ref_type'] = 25;
        $queryData['where']['trans_type'] = 1;
        return $this->rows($queryData);
    }

    public function delete($id){
        try{
			$this->db->trans_begin();
            $pdiStock = $this->getPDIStock($id);
            foreach($pdiStock as $row){
                $setData = array();
                $setData['tableName'] = $this->fir_master;
                $setData['where']['id'] = $row->trans_ref_id;
                $setData['set']['pdi_qty'] = 'pdi_qty, - '.$row->qty;
                $this->setValue($setData);

                $this->remove('stock_transaction',['id'=>$row->id]);
            }
			$result = $this->trash($this->ic_inspection,['id'=>$id]);
			if ($this->db->trans_status() !== FALSE):
				$this->db->trans_commit();
				return $result;
			endif;
		}catch(\Exception $e){
			$this->db->trans_rollback();
			return ['status'=>2,'message'=>"somthing is wrong. Error : ".$e->getMessage()];
		}	
    }

    
    // * PDI STATUS * Created By Meghavi @24/11/2022
    public function changeStatus($data)
    {
        $this->store($this->ic_inspection, $data);
        $msg = "";
        if ($data['status'] == 1) {
            $msg = "Complete";
        } 
        return ['status' => 1, 'message' => "Pdi" . $msg . " successfully."];
    }

    public function getPendingPDIItemList(){
        $data['tableName'] = $this->fir_master;
        $data['select'] = "item_master.*";
        $data['leftJoin']['item_master'] = "item_master.id = fir_master.item_id";
        $data['group_by'][] = "fir_master.item_id";
        return $this->rows($data);
    }
}
