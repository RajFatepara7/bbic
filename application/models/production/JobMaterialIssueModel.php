<?php
class JobMaterialIssueModel extends MasterModel{

    private $job_card = "job_card";
    private $jobBom = "job_bom";
    private $job_material_issue = "job_material_issue";
    private $foundry_inward = "foundry_inward";
  
    public function getDTRows($data){
        $data['tableName'] = $this->job_card;
        $data['select'] = "job_card.*,item_master.item_code,item_master.item_name";
        $data['leftJoin']['item_master'] =  "job_card.product_id = item_master.id";
        $data['leftJoin']['job_approval'] =  "job_approval.job_card_id = job_card.id AND job_approval.in_process_id = 0";
        $data['where']['job_card.stock_type'] = $data['stock_type'];
        $data['where']['job_card.job_category != '] = 2;
        $data['where']['job_card.order_status != '] = 6;
        $data['customWhere'][] = "(job_card.order_status IN (0,7) || ((job_approval.in_qty - total_out_qty) > 0))";

        $data['searchCol'][] = "";
        $data['searchCol'][] = "";
        $data['searchCol'][] = "job_card.job_number";
        $data['searchCol'][] = "DATE_FORMAT(job_card.job_date,'%d-%m-%Y')";
        $data['searchCol'][] = "CONCAT(item_master.item_code,' ',item_master.item_name)";
        $data['searchCol'][] = "job_card.qty";

        $columns =array('','','job_card.job_number','job_card.job_date','CONCAT(item_master.item_code," ",item_master.item_name)','job_card.qty');
	    if(isset($data['order'])):
            $data['order_by'][$columns[$data['order'][0]['column']]] = $data['order'][0]['dir'];
        endif;            
       
        return $this->pagingRows($data);
    }

    /**** Foundry Material Issue */
    public function saveFoundryMT($data){
        try {
            $this->db->trans_begin();
            $jobData = $this->jobcard->getJobcard($data['job_card_id']);
            $job_bom_id = "";
            if($jobData->md_status == 0){
                $jobBomArray = [
                    'id'=>'',
                    'item_id'=>$jobData->product_id,
                    'job_card_id'=>$jobData->id,
                    'ref_item_id'=>$data['rm_item_id'],
                    'qty'=>$data['wt_pcs'],
                    'created_by' => $data['created_by'],
                ];
                $jobBomSave = $this->store($this->jobBom, $jobBomArray, 'Job BOM');
                $job_bom_id = $jobBomSave['insert_id'];
                $this->edit($this->job_card,['id'=>$data['job_card_id']],['md_status'=>2,'material_grade'=>$data['material_grade'][0]]);

            }else{
                $bomData = $this->getJobRmData(['job_card_id'=>$data['job_card_id'],'rm_item_id'=>$data['rm_item_id']]);
                $job_bom_id = $bomData->id;
            }

            $totalIssueQty = 0;
            foreach($data['fi_id'] as $key=>$fi_id){
                $mtIssueArray = [
                    'id'=>'',
                    'stock_type'=>2,
                    'trans_date'=>$data['trans_date'],
                    'job_card_id'=>$jobData->id,
                    'product_id'=>$jobData->product_id,
                    'job_bom_id'=>$job_bom_id,
                    'rm_item_id'=>$data['rm_item_id'],
                    'wt_pcs'=>$data['wt_pcs'],
                    'fi_id'=>$fi_id,
                    'issue_qty'=>$data['batch_qty'][$key],
                    'batch_no'=>$data['batch_no'][$key],
                    'created_by' => $data['created_by'],
                ];
                $this->store($this->job_material_issue, $mtIssueArray);

                $setData = array();
                $setData['tableName'] = $this->foundry_inward;
                $setData['where']['id'] = $fi_id;
                $setData['set']['issue_qty'] = 'issue_qty, + ' . $data['batch_qty'][$key];
                $qryresult = $this->setValue($setData);

                $totalIssueQty += $data['batch_qty'][$key];
            }
            
            if($jobData->job_category == 2){
                $this->store($this->job_card, ['id' => $data['job_card_id'], 'order_status' => 1]);
            }
            
            $setData = array();
            $setData['tableName'] = $this->jobBom;
            $setData['where']['id'] = $job_bom_id;
            $setData['set']['allocated_qty'] = 'allocated_qty, + ' . $totalIssueQty;
            $qryresult = $this->setValue($setData);

            if ($this->db->trans_status() !== FALSE) :
                $this->db->trans_commit();
                return ['status' => 1, 'message' => 'Material Issue suucessfully.'];
            endif;
        } catch (\Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
        }
    }

    public function getJobRmData($postData){
        $queryData['tableName'] = $this->jobBom;
        $queryData['where']['job_card_id'] = $postData['job_card_id'];
        if(!empty($postData['ref_item_id'])){ $queryData['where']['ref_item_id'] = $postData['ref_item_id']; }
        $bomData = $this->row($queryData);
        return $bomData ;
    }

    /**** Purchase Material Issue */
    public function savePurchaseMT($data){
        try {
            $this->db->trans_begin();
            $jobData = $this->jobcard->getJobcard($data['job_card_id']);
            $job_bom_id = "";
            if($jobData->md_status == 0){
                $jobBomArray = [
                    'id'=>'',
                    'item_id'=>$jobData->product_id,
                    'job_card_id'=>$jobData->id,
                    'ref_item_id'=>$data['rm_item_id'],
                    'qty'=>$data['wt_pcs'],
                    'created_by' => $data['created_by'],
                ];
                $jobBomSave = $this->store($this->jobBom, $jobBomArray, 'Job BOM');
                $job_bom_id = $jobBomSave['insert_id'];
                $itemData = $this->item->getItem($data['rm_item_id']);
                $this->edit($this->job_card,['id'=>$data['job_card_id']],['md_status'=>2,'material_grade'=>$itemData->material_grade]);

            }else{
                $bomData = $this->getJobRmData(['job_card_id'=>$data['job_card_id'],'rm_item_id'=>$data['rm_item_id']]);
                $job_bom_id = $bomData->id;
            }

            

            $totalIssueQty = 0;
            foreach($data['batch_no'] as $key=>$batch_no){
                $mtIssueArray = [
                    'id'=>'',
                    'stock_type'=>1,
                    'trans_date'=>$data['trans_date'],
                    'job_card_id'=>$jobData->id,
                    'product_id'=>$jobData->product_id,
                    'job_bom_id'=>$job_bom_id,
                    'rm_item_id'=>$data['rm_item_id'],
                    'wt_pcs'=>$data['wt_pcs'],
                    'issue_qty'=>$data['batch_qty'][$key],
                    'created_by' => $data['created_by'],
                    'batch_no' => $batch_no,
                ];
                $materialIssue = $this->store($this->job_material_issue, $mtIssueArray);

                $bookItemQuery = [
                    'id' => '',
                    'location_id' => $data['location_id'][$key],
                    'batch_no' => $batch_no,
                    'trans_type' => 2,
                    'item_id' => $data['rm_item_id'],
                    'qty' => '-'.$data['batch_qty'][$key],
                    'ref_type' => 3,
                    'ref_id' => $data['job_card_id'],
                    'trans_ref_id' => $materialIssue['insert_id'],
                    'ref_no' => $jobData->job_number,
                    'ref_date' => date("Y-m-d"),
                    'created_by' => $data['created_by'],
                ];            
                $this->store('stock_transaction', $bookItemQuery);
                $totalIssueQty += $data['batch_qty'][$key];
            }
            
            if($jobData->job_category == 2){
                $this->store($this->job_card, ['id' => $data['job_card_id'], 'order_status' => 1]);
            }
            
            $setData = array();
            $setData['tableName'] = $this->jobBom;
            $setData['where']['id'] = $job_bom_id;
            $setData['set']['allocated_qty'] = 'allocated_qty, + ' . $totalIssueQty;
            $qryresult = $this->setValue($setData);

            if ($this->db->trans_status() !== FALSE) :
                $this->db->trans_commit();
                return ['status' => 1, 'message' => 'Material Issue suucessfully.'];
            endif;
        } catch (\Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
        }
    }


    public function getMaterialIssueData($postData){
        $data['tableName'] = $this->job_material_issue;
        $data['leftJoin']['item_master'] =  "job_material_issue.rm_item_id = item_master.id";
        $data['leftJoin']['foundry_inward'] =  "job_material_issue.fi_id = foundry_inward.id";
        $data['leftJoin']['unit_master'] =  "unit_master.id = item_master.unit_id";
        $data['leftJoin']['job_card'] =  "job_card.id = job_material_issue.job_card_id";
        $data['leftJoin']['material_master'] =  "material_master.material_grade = job_card.material_grade";
        $data['leftJoin']['item_master scr'] =  "scr.id = material_master.scrap_group";
        $data['where']['job_material_issue.job_card_id'] =$postData['job_card_id'];
        if(!empty($postData['group_by'])){
            $data['select'] = "job_material_issue.*,SUM(job_material_issue.issue_qty - job_material_issue.return_qty) as total_issue_qty,item_master.item_name,item_master.full_name,item_master.item_code,foundry_inward.item_code,foundry_inward.item_description,foundry_inward.m_outward_no,foundry_inward.material_grade,scr.item_code as scrap_code,unit_master.unit_name";
            $data['group_by'][] = $postData['group_by'];
        }else{
        $data['select'] = "job_material_issue.*,SUM(job_material_issue.issue_qty) as issue_qty,item_master.item_name,item_master.full_name,item_master.item_code,foundry_inward.item_code,foundry_inward.item_description,foundry_inward.m_outward_no,foundry_inward.material_grade,foundry_inward.mc_drw_no,foundry_inward.oa_no,foundry_inward.po_no,foundry_inward.wt_pcs as cast_wt,foundry_inward.item_remark as spl_note,foundry_inward.del_date,scr.item_code as scrap_code";
            $data['group_by'][] = 'foundry_inward.item_code';
            $data['group_by'][] = 'foundry_inward.material_grade';
            $data['group_by'][] = 'foundry_inward.mc_drw_no';
            $data['group_by'][] = 'job_material_issue.batch_no';
        }
        return $this->rows($data);
    }

    public function getMaterialIssueDetail($postData){
        $data['tableName'] = $this->job_material_issue;
        $data['leftJoin']['item_master'] =  "job_material_issue.rm_item_id = item_master.id";
        $data['leftJoin']['foundry_inward'] =  "job_material_issue.fi_id = foundry_inward.id";
        $data['leftJoin']['job_card'] =  "job_card.id = job_material_issue.job_card_id";
        $data['leftJoin']['material_master'] =  "material_master.material_grade = job_card.material_grade";
        $data['leftJoin']['item_master scr'] =  "scr.id = material_master.scrap_group";
        if(!empty($postData['id'])){$data['where']['job_material_issue.id'] =$postData['id'];}
       
        return $this->row($data);
    }
}
?>