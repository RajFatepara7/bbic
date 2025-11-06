<?php
class ProcessMovementModel extends MasterModel
{
    private $jobApproval = "job_approval";
    private $jobTrans = "job_transaction";
    private $jobCard = "job_card";
    private $jobBom = "job_bom";
    private $stockTransaction = "stock_transaction";
    private $rejRWManage = "rej_rw_management";
    private $other_process_production = "other_process_production";
    private $job_heat_trans = "job_heat_trans";

    public function getProcessWiseApprovalData($job_card_id, $process_id, $type = 1, $ref_id = '')
    {
        $data['tableName'] = $this->jobApproval;
        $data['select'] = "job_approval.*,(CASE WHEN job_approval.in_process_id = 0 THEN 'Raw Material' ELSE ipm.process_name END) as in_process_name,ipm.process_type,ipm.ipr_req";
        $data['leftJoin']['process_master as ipm'] = "job_approval.in_process_id = ipm.id";
        $data['where']['job_approval.job_card_id'] = $job_card_id;
        $data['where']['job_approval.in_process_id'] = $process_id;
        $data['where']['job_approval.trans_type'] = $type;
        if (!empty($ref_id)) {
            $data['where']['job_approval.ref_id'] = $ref_id;
        }
        $result = $this->row($data);

        if (!empty($result)) :
            $vendorData = array();
            $vendorData['tableName'] = $this->jobTrans;
            $vendorData['select'] = "job_transaction.vendor_id,(CASE WHEN job_transaction.vendor_id = 0 THEN 'In House' ELSE party_master.party_name END) as party_name";
            $vendorData['leftJoin']['party_master'] = "party_master.id = job_transaction.vendor_id";
            $vendorData['leftJoin']['job_approval'] = "job_approval.id = job_transaction.job_approval_id";
            $vendorData['where']['job_transaction.job_card_id'] = $job_card_id;
            $vendorData['where']['job_transaction.process_id'] = $process_id;
            $vendorData['where']['job_transaction.entry_type'] = 3;
            $vendorData['where']['job_approval.trans_type'] = $type;
            $vendorData['group_by'][] = ['job_transaction.vendor_id'];
            $vndData = $this->rows($vendorData);

            $result->vendor = (!empty($vndData)) ? implode(",<br> ", array_unique(array_column($vndData, 'party_name'))) : "In House";
        endif;
        return $result;
    }
    
	/*************************************************************************************
	* Get Job Approval Data By Job Card ID
	*
	* @param	Required	Int	$job_card_id : JOB CARD ID (Primary Key Of Job Card Table)
	* @param	Required	Int	$type : Approval Type (Regular/Rework)
	* @param	Optional	Int	$ref_id : Ref Id of Rework From (Job Approval ID)
	*
	* @return 	Object : Data object of Job Approval
	*
	* @CreatedBy : Jaldeep Patel => 01-10-2022
	* @UpdatedBy :  => 
	* @UsedAt : Jobcard->jobDetail
	*************************************************************************************/
	public function getApprovalDataByJob($job_card_id,$type,$ref_id='')
    {
        $data['tableName'] = $this->jobApproval;
        $data['select'] = "job_approval.*,(CASE WHEN job_approval.in_process_id = 0 THEN 'Raw Material' ELSE ipm.process_name END) as process_name";
        $data['leftJoin']['process_master as ipm'] = "job_approval.in_process_id = ipm.id";
        $data['where']['job_approval.job_card_id'] = $job_card_id;
        $data['where']['job_approval.trans_type'] = $type;
        if (!empty($ref_id)) {$data['where']['job_approval.ref_id'] = $ref_id;}
        $result = $this->rows($data);
        return $result;
    }

    public function getSendTo($job_id){
        $queryData = array();
        $queryData['tableName'] = "requisition_log";
        $queryData['where']['log_type'] = 1;
        $queryData['where']['reqn_type'] = 3;
        $queryData['where']['req_from'] = $job_id;
        $queryData['limit'] = 1;
        $requisitionLogData = $this->row($queryData);
        return  $requisitionLogData;
    }

    public function getProcessMovementTrans($approval_id,$ref_id=''){
        $queryData = array();
        $queryData['tableName'] = $this->jobTrans;
        $queryData['select'] = "job_transaction.*,item_master.item_code,item_master.item_name,party_master.party_code,party_master.party_name,location_master.store_name,location_master.location,process_master.process_name as other_process_name";
        $queryData['leftJoin']['item_master'] = "item_master.id = job_transaction.machine_id";
        $queryData['leftJoin']['party_master'] = "party_master.id = job_transaction.vendor_id";
        $queryData['leftJoin']['location_master'] = "location_master.id = job_transaction.location_id";
        $queryData['leftJoin']['process_master'] = "process_master.id = job_transaction.location_id";
        $queryData['where_in']['job_transaction.entry_type'] = [6,7,10];
        $queryData['where']['job_transaction.job_approval_id'] = $approval_id;
        if(!empty($ref_id)){$queryData['where']['job_transaction.ref_id'] = $ref_id;}
        $result = $this->rows($queryData);
        return $result;
    }

    public function saveProcessMovement($data){

        try {
            $this->db->trans_begin();
            $entry_from_vendor = (!empty($data['entry_from_vendor'])?$data['entry_from_vendor']:'');unset($data['entry_from_vendor']);
            $aprvData = $this->getApprovalData($data['job_approval_id']);
            $jobData = $this->jobcard->getJobcard($aprvData->job_card_id);
            $bomData = $this->jobMaterialIssue->getJobRmData(['job_card_id'=>$aprvData->job_card_id]);
            $issueQty = $data['qty'];
            /*if(empty($aprvData->in_process_id)){
                $issueQty = $bomData->qty * $data['qty'];
            }else{
                $issueQty = $data['qty'];
            }
            if($aprvData->trans_type == 1 && $data['send_to'] != 3){            
                $heatData = $this->processMovement->getHeatData(['job_approval_id'=>$data['job_approval_id'],'batch_no'=>$data['batch_no'],'single_row'=>1]);
                $pendingQty = $heatData->in_qty - ($heatData->out_qty+$heatData->rej_qty);
                
                if(round($issueQty,2) > round($pendingQty,2)){
                    $errorMessage['qty'] = "Qty not avalible for movement.".round($issueQty,2).'>'.round($pendingQty,2);
                    return ['status'=>0,'message'=>$errorMessage];
                }
            }*/

            $data['process_id'] = $aprvData->out_process_id;
            $data['job_card_id'] = $aprvData->job_card_id;
            $data['product_id'] = $aprvData->product_id;
            /** Get Next process stage */
            $queryData = array();
            $queryData['tableName'] = $this->jobApproval;
            $queryData['select'] ='stage_type';
            $queryData['where']['job_card_id'] = $aprvData->job_card_id;
            $queryData['where']['in_process_id'] = $aprvData->out_process_id;
            $nextAprvData = $this->row($queryData);
            $data['stage_type'] = $nextAprvData->stage_type;
            $result = $this->store($this->jobTrans, $data,'Movement');

            /*** Update out qty & rejection qty in current process ***/
            $setData = array();
            $setData['tableName'] = $this->jobApproval;
            $setData['where']['id'] = $data['job_approval_id'];
            $setData['where']['trans_type'] = $aprvData->trans_type;
            $setData['set']['total_out_qty'] = 'total_out_qty, + ' . $data['qty'];
            $this->setValue($setData);

            /*** Update Out Qty in Job Heat Trans table */
            /*if($data['send_to'] != 3  && $data['send_to'] != 2){
                $setData = array();
                $setData['tableName'] = $this->job_heat_trans;
                $setData['where']['job_approval_id'] = $data['job_approval_id'];
                $setData['where']['batch_no'] = $data['batch_no'];
                $setData['set']['out_qty'] = 'out_qty, + ' . $issueQty;
                $this->setValue($setData);
            }*/


            /*** If Next Process then Add in qty ***/
            if(!empty($aprvData->out_process_id) && $data['send_to'] != 2 && $data['send_to'] != 3) :
                $this->edit($this->jobApproval,['in_process_id'=>$aprvData->out_process_id,'job_card_id'=>$aprvData->job_card_id,'start_time'=>null],['start_time'=>date("Y-m-d H:i:s")]);
                $setData = array();
                $setData['tableName'] = $this->jobApproval;
                $setData['where']['in_process_id'] = $aprvData->out_process_id;
                $setData['where']['job_card_id'] = $aprvData->job_card_id;
                $setData['where']['trans_type'] = ($aprvData->trans_type == 2)?(($aprvData->out_process_id == $aprvData->process_ref_id)?1:2):1;
                if($data['send_to'] == 0):
                    $nextApproval = $this->getJobApprovalDetail(['process_id'=>$aprvData->out_process_id,'job_card_id'=>$aprvData->job_card_id]);
                    if($nextApproval->stage_type != 3){
                        $setData['set']['in_qty'] = 'in_qty, + ' . $data['qty'];
                    }
                    $setData['set']['inward_qty'] = 'inward_qty, + ' . $data['qty'];
                else:
                    $setData['set']['outward_qty'] = 'outward_qty, + ' . $data['qty'];
                    
                    /*** If MOvement Auto From Vendor Multi Process Inward */
                    if(!empty($entry_from_vendor)){
                        $setData['set']['ch_qty'] = 'ch_qty, + ' . $data['qty'];
                        $setData['set']['in_qty'] = 'in_qty, + ' . $data['qty'];
                    }
                endif;
                $this->setValue($setData);

                /*** Update In Qty in Job Heat Trans table For Next Process */
                /*$nxtAprvData = $this->getProcessWiseApprovalData($aprvData->job_card_id,$aprvData->out_process_id);
                $setData = array();
                $setData['tableName'] = $this->job_heat_trans;
                $setData['where']['job_approval_id'] = $nxtAprvData->id;
                $setData['where']['batch_no'] = $data['batch_no'];
                $setData['set']['in_qty'] = 'in_qty, + ' . $data['qty'];
                $this->setValue($setData);*/

                if(empty($aprvData->in_process_id) && $data['send_to'] != 3){
                    /* Update Used Stock in Job Material Used */
                    $jobBomData =  $this->jobcard->getJobBomData($jobData->id, $jobData->product_id);
                    foreach($jobBomData as $bom){
                       if(($data['qty'] * $bom->qty) > ($bom->received_qty - ($bom->used_qty+$bom->return_qty))){
                           $errorMessage = array();
                           $errorMessage['qty']="Material not available for this out qty.";
                           return ['status'=>0,'message'=>$errorMessage];
                       }
                    }
                    $setData = array();
                    $setData['tableName'] = $this->jobBom;
                    $setData['where']['job_card_id'] = $data['job_card_id'];
                    $setData['set']['used_qty'] = 'used_qty, + (' . $data['qty'] . ' * qty)';
                    $this->setValue($setData);
               }

            endif;

            
            if($data['send_to'] == 2):
                $storeMaterial = [
                    'id' => '',
                    'location_id' => $data['location_id'],
                    'batch_no' => $jobData->job_number,
                    'trans_type' => 1,
                    'item_id' => $jobData->product_id,
                    'qty' => $data['qty'],
                    'ref_type' => 24,
                    'ref_id' => $jobData->id,
                    'trans_ref_id' => $result['insert_id'],
                    'ref_no' => $data['job_approval_id'],
                    'ref_batch' => "",
                    'ref_date' => $data['entry_date'],
                    'stock_type' => "FRESH",
                    'created_by' => $data['created_by'],
                    'stock_effect'=>0
                ];            
                $this->store('stock_transaction', $storeMaterial);
            endif;
            if($data['send_to'] == 3):
                $otherProcess = [
                    'id' => '',
                    'job_trans_id' => $result['insert_id'],
                    'trans_type' => 1,
                    'trans_date' =>$data['entry_date'],
                    'item_id' => $jobData->product_id,
                    'qty' => $data['qty'],
                    'job_approval_id' => $data['job_approval_id'],
                    'process_id' => $data['location_id'],
                    'created_by' => $data['created_by'],
                ];            
                $this->store('other_process_production', $otherProcess);
            endif;
            if(!empty($aprvData->stage_type) && $aprvData->stage_type == 3){
                $setData = array();
                $setData['tableName'] = 'fir_master';
                $setData['where']['id'] = $data['ref_id'];
                $setData['set']['movement_qty'] = 'movement_qty, + ' . $data['qty'];
                $this->setValue($setData);
            }
            if(!empty($aprvData->stage_type) && $aprvData->stage_type == 7){
                $setData = array();
                $setData['tableName'] = 'ic_inspection';
                $setData['where']['id'] = $data['ref_id'];
                $setData['set']['movement_qty'] = 'movement_qty, + ' . $data['qty'];
                $this->setValue($setData);
                $rqcData = $this->rqc->getRQCReport(['id'=>$data['ref_id']]);
                if($rqcData->movement_qty >= $rqcData->lot_qty){
                    $this->store('ic_inspection', ['id'=>$data['ref_id'],'status'=>2]);
                }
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

    public function deleteMovement($id){
        try {
            $this->db->trans_begin(); 

            $queryData = array();
            $queryData['tableName'] = $this->jobTrans;
            $queryData['where']['id'] = $id;
            $transData = $this->row($queryData);

            if(!empty($transData)):

                /*$bomData =  $this->jobMaterialIssue->getJobRmData(['job_card_id'=>$transData->job_card_id]);
                $rmQty = $transData->qty;
                if(empty($aprvData->in_process_id)){
                    $rmQty = $transData->qty*$bomData->qty;
                }*/
            

                $queryData = array();
                $queryData['tableName'] = $this->jobApproval;
                $queryData['where']['job_card_id'] = $transData->job_card_id;
                $queryData['where']['in_process_id'] = $transData->process_id;
                $queryData['where']['trans_type'] = 1;
                $nextApproval = $this->row($queryData);

                $inwardQty = ($transData->send_to == 0)?(($nextApproval->in_qty * $nextApproval->output_qty)-($nextApproval->ch_qty * $nextApproval->output_qty) - ($nextApproval->ih_prod_qty)):($nextApproval->outward_qty-$nextApproval->ch_qty);
                
                if($transData->send_to == 1 && $transData->ref_id > 0 ){
                    $inwardQty =($nextApproval->ch_qty - $nextApproval->v_prod_qty);
                }
                if(!empty($nextApproval) && $inwardQty < $transData->qty):
                    return ['status' => 2, 'message' => "You can't delete this movement because This movement accepted to next process."];
                endif;

                $aprvData = $this->getApprovalData($transData->job_approval_id);

                /*** Update out qty in current process ***/
                $setData = array();
                $setData['tableName'] = $this->jobApproval;
                $setData['where']['id'] = $transData->job_approval_id;
                $setData['where']['trans_type'] = 1;
                $setData['set']['total_out_qty'] = 'total_out_qty, - ' . $transData->qty;
                $this->setValue($setData);

                /*$setData = array();
                $setData['tableName'] = $this->job_heat_trans;
                $setData['where']['job_approval_id'] = $transData->job_approval_id;
                $setData['where']['batch_no'] = $transData->batch_no;
                $setData['set']['out_qty'] = 'out_qty, - ' . $rmQty;
                $this->setValue($setData);*/

                if($transData->send_to  == 3): 
                    $this->trash('other_process_production', ['job_trans_id'=>$id]);
                endif;

                /*** If Next Process then Remove in qty ***/
                if (!empty($aprvData->out_process_id) && $transData->send_to != 3) :
                    $setData = array();
                    $setData['tableName'] = $this->jobApproval;
                    $setData['where']['in_process_id'] = $aprvData->out_process_id;
                    $setData['where']['job_card_id'] = $aprvData->job_card_id;
                    $setData['where']['trans_type'] = 1;
                    if($transData->send_to == 0):
                        $setData['set']['in_qty'] = 'in_qty, - ' . $transData->qty;
                        $setData['set']['inward_qty'] = 'inward_qty, - ' . $transData->qty;
                    else:
                        $setData['set']['outward_qty'] = 'outward_qty, - ' . $transData->qty;
                        /*** If MOvement Auto From Vendor Multi Process Inward */
                        if(!empty($transData->ref_id)){
                            $setData['set']['ch_qty'] = 'ch_qty, - ' . $transData->qty;
                            $setData['set']['in_qty'] = 'in_qty, - ' . $transData->qty;
                        }
                    endif;
                    $this->setValue($setData);
                    
                   
                    if(empty($aprvData->in_process_id)){
                        $setData = array();
                        $setData['tableName'] = $this->jobBom;
                        $setData['where']['job_card_id'] = $transData->job_card_id;
                        $setData['set']['used_qty'] = 'used_qty, - (' . $transData->qty . ' * qty)';
                        $this->setValue($setData);
                    }
                    
                    /*$nxtAprvData = $this->getProcessWiseApprovalData($aprvData->job_card_id,$aprvData->out_process_id);
                    $setData = array();
                    $setData['tableName'] = $this->job_heat_trans;
                    $setData['where']['job_approval_id'] = $nxtAprvData->id;
                    $setData['where']['batch_no'] = $transData->batch_no;
                    $setData['set']['in_qty'] = 'in_qty, - ' . $transData->qty;
                    $this->setValue($setData);*/
                   
                    


                endif;
                if(!empty($aprvData->stage_type) && $aprvData->stage_type == 3){
                    if(!empty($transData->ref_id)){
                        $setData = array();
                        $setData['tableName'] = 'fir_master';
                        $setData['where']['id'] = $transData->ref_id;
                        $setData['set']['movement_qty'] = 'movement_qty, - ' . $transData->qty;
                        $this->setValue($setData);

                        
                    }
                }
                if(!empty($transData->ref_id)){
                    $this->delete($transData->ref_id);
                }
                $ref_id = '';
                if(!empty($aprvData->stage_type) && $aprvData->stage_type == 7){
                    if(!empty($transData->ref_id)){
                        $setData = array();
                        $setData['tableName'] = 'ic_inspection';
                        $setData['where']['id'] = $transData->ref_id;
                        $setData['set']['movement_qty'] = 'movement_qty, - ' .  $transData->qty;
                        $this->setValue($setData);
                        $this->store('ic_inspection', ['id'=>$transData->ref_id,'status'=>1]); 
                        $ref_id = $transData->ref_id;
                    }
                    
                }
                $result = $this->trash($this->jobTrans,['id'=>$id],'Movement');
                $result['job_approval_id'] = $aprvData->id;
                $result['ref_id'] =$ref_id;//$transData->ref_id;


            else:
                return ['status' => 2, 'message' => "somthing is wrong. Error : Data already deleted."];
            endif;

            if ($this->db->trans_status() !== FALSE) :
                $this->db->trans_commit();
                return $result;
            endif;
        } catch (\Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
        }
    }

    public function saveReceiveStoredMaterial($data){
        try {
            $this->db->trans_begin();

            foreach($data['items'] as $row):
                $storeMaterial = [
                    'id' => '',
                    'location_id' => $row['location_id'],
                    'batch_no' => $row['batch_no'],
                    'trans_type' => 2,
                    'item_id' => $row['item_id'],
                    'qty' => ($row['qty'] * -1),
                    'ref_type' => 24,
                    'ref_id' => $row['ref_id'],
                    'ref_no' => $row['ref_no'],
                    'ref_date' => date("Y-m-d"),
                    'stock_type' => "FRESH",
                    'created_by' => $this->loginId,
                    'stock_effect'=>0
                ];            
                $this->store('stock_transaction', $storeMaterial);

                /*** Update out qty & rejection qty in current process ***/
                $setData = array();
                $setData['tableName'] = $this->jobApproval;
                $setData['where']['id'] = $row['ref_no'];
                $setData['set']['total_out_qty'] = 'total_out_qty, - ' . $row['qty'];
                $this->setValue($setData);
            endforeach;

            $result = ['status'=>1,'message'=>'Material Received successfully.'];

            if ($this->db->trans_status() !== FALSE) :
                $this->db->trans_commit();
                return $result;
            endif;
        } catch (\Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
        }
    }

    public function saveAcceptedQty($data){
        try{
            $this->db->trans_begin(); 

            /*** Update In qty in current process ***/
            $setData = array();
            $setData['tableName'] = $this->jobApproval;
            $setData['where']['id'] = $data['job_approval_id'];
            $setData['where']['trans_type'] = $data['trans_type'];
            //$setData['set']['inward_qty'] = 'inward_qty, - ' . $data['in_qty'];
            $setData['set']['in_qty'] = 'in_qty, + ' . $data['in_qty'];
            $this->setValue($setData);

            $result = ['status'=>1,'message'=>'Inward Qty accepted successfully.'];

            if ($this->db->trans_status() !== FALSE) :
                $this->db->trans_commit();
                return $result;
            endif;
        } catch (\Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
        }
    }
    
    public function getApprovalDataold($id)
    {
        $data['tableName'] = $this->jobApproval;
        $data['select'] = "job_approval.*,job_card.job_date,job_card.job_no,job_card.job_prefix,job_card.job_number,job_card.delivery_date,item_master.item_name as product_name,item_master.item_code as product_code,(CASE WHEN job_approval.in_process_id = 0 THEN 'Raw Material' ELSE ipm.process_name END) as in_process_name, opm.process_name as out_process_name,product_process.finished_weight,item_master.full_name,ipm.process_type,job_card.qty";
        $data['leftJoin']['job_card'] = "job_approval.job_card_id = job_card.id";
        $data['leftJoin']['item_master'] = "job_approval.product_id = item_master.id";
        $data['leftJoin']['process_master AS ipm'] = "job_approval.in_process_id = ipm.id";
        $data['leftJoin']['process_master AS opm'] = "job_approval.out_process_id = opm.id";
        $data['leftJoin']['product_process'] = "product_process.item_id = job_approval.product_id AND product_process.process_id = job_approval.in_process_id";
        $data['where']['job_approval.id'] = $id;
        return $this->row($data);
    }

   public function getApprovalData($id)
    {
        $data['tableName'] = $this->jobApproval;
        $data['select'] = "job_approval.*,job_card.job_date,job_card.job_no,job_card.job_prefix,job_card.job_number,job_card.delivery_date,item_master.item_name as product_name,item_master.item_code as product_code,(CASE WHEN job_approval.in_process_id = 0 THEN 'Raw Material' ELSE ipm.process_name END) as in_process_name, opm.process_name as out_process_name,product_process.finished_weight,item_master.full_name,ipm.process_type,item_master.drawing_no,item_master.part_no,job_card.qty as job_qty,party_master.party_code,party_master.party_name,ic_inspection.sampling_qty,job_card.material_grade,foundry_inward.po_no,foundry_inward.po_qty,foundry_inward.po_line";
        $data['leftJoin']['job_card'] = "job_approval.job_card_id = job_card.id";
        $data['leftJoin']['item_master'] = "job_approval.product_id = item_master.id";
        $data['leftJoin']['process_master AS ipm'] = "job_approval.in_process_id = ipm.id";
        $data['leftJoin']['process_master AS opm'] = "job_approval.out_process_id = opm.id";
        $data['leftJoin']['product_process'] = "product_process.item_id = job_approval.product_id AND product_process.process_id = job_approval.in_process_id";
        $data['leftJoin']['party_master'] = "job_card.party_id = party_master.id";
        $data['leftJoin']['ic_inspection'] = "job_card.id = ic_inspection.mir_id";
        $data['leftJoin']['job_material_issue'] =  "job_material_issue.job_card_id = job_card.id";
        $data['leftJoin']['foundry_inward'] =  "job_material_issue.fi_id = foundry_inward.id";
        $data['where']['job_approval.id'] = $id;
        return $this->row($data);
    }
    
    public function save($movementData){
        try {
            $this->db->trans_begin();
            $aprvData = $this->getApprovalData($movementData['job_approval_id']);
            $totalProdQty = $movementData['rej_qty'] + $movementData['rw_qty'] + $movementData['hold_qty'] + $movementData['qty'];
            $totalRejQty = $movementData['rej_qty'];
            $totalRWQty = $movementData['rw_qty'];
            $totalHoldQty = $movementData['hold_qty'];
            $withoutPrsQty = (!empty($movementData['without_prs_qty'])?$movementData['without_prs_qty']:0);
            $transType = $movementData['trans_type'];
            unset($movementData['rej_qty'], $movementData['rw_qty'], $movementData['hold_qty'],$movementData['trans_type']);
            $heatQty=0;
            if(!empty($movementData['batch_no'])){
                $bomData = $this->jobMaterialIssue->getJobRmData(['job_card_id'=>$movementData['job_card_id']]);

                $heatData = $this->processMovement->getHeatData(['job_card_id'=>$movementData['job_card_id'],'batch_no'=>$movementData['batch_no'],'single_row'=>1]);
                $pendingQty = $heatData->in_qty - ($heatData->out_qty+$heatData->rej_qty);
                $heatQty = ($totalRejQty+$totalRWQty+$totalHoldQty) * $bomData->qty;
                if(round($heatQty,2) > round($pendingQty,3)){
                    $errorMessage['batch_no'] = "Qty not avalible for movement.".round($heatQty,2).'>'.round($pendingQty,2);
                    return ['status'=>0,'message'=>$errorMessage];
                }
            }
          

            /*** Save Movement */
            if (!empty($movementData)) {
                $saveInward = $this->store($this->jobTrans, $movementData);
            }
            
            if(!empty( $movementData['batch_no'])){
                $setData = array();
                $setData['tableName'] = $this->job_heat_trans;
                $setData['where']['job_card_id'] = $movementData['job_card_id'];
                $setData['where']['batch_no'] = $movementData['batch_no'];
                $setData['set']['rej_qty'] = 'rej_qty, + ' . $heatQty;
                $this->setValue($setData);
            }
           

            /*** Save Rejection Log */
            if (!empty($totalRejQty)) {
                $rejData = [
                    'id' => '',
                    'entry_type' => 1,
                    'operation_type' => 1,
                    'entry_date' => $movementData['entry_date'],
                    'job_card_id' => $movementData['job_card_id'],
                    'remark' => !empty($movementData['remark'])?$movementData['remark']:'',
                    'job_trans_id' => $saveInward['insert_id'],
                    'qty' => $totalRejQty,
                    'created_by' => $movementData['created_by'],
                    'batch_no' => !empty($movementData['batch_no'])?$movementData['batch_no']:'',
                ];
                $this->store($this->rejRWManage, $rejData);
            }
            if (!empty($totalRWQty)) {
                $rwData = [
                    'id' => '',
                    'entry_type' => 1,
                    'operation_type' => 2,
                    'entry_date' => $movementData['entry_date'],
                    'job_card_id' => $movementData['job_card_id'],
                    'job_trans_id' => $saveInward['insert_id'],
                    'qty' => $totalRWQty,
                    'created_by' => $movementData['created_by'],
                    'batch_no' => !empty($movementData['batch_no'])?$movementData['batch_no']:'',
                ];
                $this->store($this->rejRWManage, $rwData);
            }
            if (!empty($totalHoldQty)) {
                $holdData = [
                    'id' => '',
                    'entry_type' => 1,
                    'operation_type' => 3,
                    'entry_date' => $movementData['entry_date'],
                    'job_card_id' => $movementData['job_card_id'],
                    'job_trans_id' => $saveInward['insert_id'],
                    'qty' => $totalHoldQty,
                    'created_by' => $movementData['created_by'],
                    'batch_no' => !empty($movementData['batch_no'])?$movementData['batch_no']:'',
                ];
                $this->store($this->rejRWManage, $holdData);
            }
            /*** Update out qty & rejection qty in current process ***/
            $setData = array();
            $setData['tableName'] = $this->jobApproval;
            $setData['where']['id'] = $movementData['job_approval_id'];
            $setData['where']['trans_type'] = $transType;
            
            if(!empty($movementData['vendor_id'])):
                $setData['set']['v_prod_qty'] = 'v_prod_qty, + ' . $totalProdQty;
            else:
                $setData['set']['ih_prod_qty'] = 'ih_prod_qty, + ' . $totalProdQty;
            endif;
            $setData['set']['ok_qty'] = 'ok_qty, + ' . $movementData['qty'];
            $setData['set']['total_rejection_qty'] = 'total_rejection_qty, + ' . $totalRejQty;
            $setData['set']['total_rework_qty'] = 'total_rework_qty, + ' . $totalRWQty;
            $setData['set']['total_hold_qty'] = 'total_hold_qty, + ' . $totalHoldQty;
            $setData['set']['total_prod_qty'] = 'total_prod_qty, + ' . $totalProdQty;

            /*** With Vendor Receive Without Process */
            if($withoutPrsQty > 0):
                $setData['set']['outward_qty'] = 'outward_qty, - ' . $withoutPrsQty;
                $setData['set']['in_qty'] = 'in_qty, - ' . $withoutPrsQty;
                $setData['set']['ch_qty'] = 'ch_qty, - ' . $withoutPrsQty;
                $setData['set']['inward_qty'] = 'inward_qty, + ' . $withoutPrsQty;
            endif;
            $this->setValue($setData);
            // print_r($this->db->last_query());
            /** Set Qty REJ RW MANAGEMENT  */
            if($aprvData->out_process_id == $aprvData->process_ref_id && $transType == 2) :
                $setData = array();
                $setData['tableName'] = $this->rejRWManage;
                $setData['where']['id'] = $aprvData->ref_id;
                $setData['set']['cft_qty'] = 'cft_qty, + ' . ($movementData['qty']+$totalRejQty+$totalRWQty+$totalHoldQty);
                $this->setValue($setData);
            endif;

            $jobData = $this->jobcard->getJobcard($movementData['job_card_id']);

            $jobProcesses = explode(",", $jobData->process);
            /*** If First Process then Maintain Batchwise Rowmaterial ***/
            if ($aprvData->in_process_id == $jobProcesses[0] && $transType == 1) :
                $this->edit($this->jobCard, ['id' => $movementData['job_card_id']], ['order_status' => 2]);
            endif;
            /*** If Lst Process then Maintain Unstored Qty ***/
            if ($jobProcesses[count($jobProcesses) - 1] == $aprvData->in_process_id) :
                $setData = array();
                $setData['tableName'] = $this->jobCard;
                $setData['where']['id'] = $movementData['job_card_id'];
                $setData['set']['unstored_qty'] = 'unstored_qty, + ' . ($movementData['qty'] * $aprvData->output_qty);
                $this->setValue($setData);
            endif;

            $jobApproveData = $this->getApprovalData($movementData['job_approval_id']);
            /***If Entry type 4 Vendor inward ****/
            if ($movementData['entry_type'] == 4) {
                $transData = $this->processMovement->getOutwardTransPrint($movementData['ref_id']);
                $setData = array();
                $setData['tableName'] = $this->jobTrans;
                $setData['where']['id'] = $movementData['ref_id'];
                $setData['set']['outsource_qty'] = 'outsource_qty, + ' . ($movementData['qty'] + $totalRejQty + $totalRWQty + $totalHoldQty+$withoutPrsQty);
                $this->setValue($setData);
                if(!empty($transData->out_process_ids)){
                    $setData = array();
                    $setData['tableName'] = $this->jobTrans;
                    $setData['where']['challan_id'] = $transData->challan_id;
                    $setData['where']['process_id'] = $transData->out_process_ids;
                    $setData['where']['job_card_id'] = $transData->job_card_id;
                    $setData['where']['entry_type'] = 3;
                    $setData['set']['available_qty'] = 'available_qty, + ' . ($movementData['qty']);
                    $this->setValue($setData);
                     /*** Auto Movement  */
                    $autoMovementData = [
                        'id' =>'', 
                        'ref_id' => $saveInward['insert_id'],
                        'job_approval_id' => $movementData['job_approval_id'],
                        'process_id' => $movementData['process_id'],
                        'entry_date'=>$movementData['entry_date'],
                        'send_to'=>1 ,
                        'qty'=>$movementData['qty'],
                        'outsource_qty'=>$movementData['qty'],
                        'batch_no'=>$movementData['batch_no'],
                        'remark'=>'',
                        'machine_id'=>'',
                        'vendor_id'=>$movementData['vendor_id'],
                        'location_id'=>'',
                        'entry_type'=>6,
                        'created_by'=>$movementData['created_by'],
                        'entry_from_vendor'=>1
                    ];
                    
                    $this->saveProcessMovement($autoMovementData);
                }
               

                $transData = $this->processMovement->getOutwardTransPrint($movementData['ref_id']);
                $pendingQty = ($transData->available_qty * $aprvData->output_qty) - $transData->outsource_qty;
            } else {
                // $pendingQty = $jobApproveData->in_qty - $jobApproveData->outward_qty - $jobApproveData->total_prod_qty;

                $pendingQty =($jobApproveData->in_qty * $jobApproveData->output_qty)-($jobApproveData->ch_qty * $jobApproveData->output_qty) - ($jobApproveData->ih_prod_qty);
            }

            /*** Entry Type = 9  THEN Change Status of RQC */
            if($movementData['entry_type'] == 9){
               $this->store('ic_inspection',['id'=>$movementData['ref_id'],'status'=>1]);
            }

            /** If Next Process is FIR Then Auto Movement */
            if(!empty($jobApproveData->out_process_id)){
                $nextApproval = $this->getJobApprovalDetail(['process_id'=>$jobApproveData->out_process_id,'job_card_id'=>$jobApproveData->job_card_id]);
                if($nextApproval->stage_type == 3){
                    $autoMovementData = [
                        'id' =>'', 
                        'ref_id' => '',
                        'job_approval_id' => $movementData['job_approval_id'],
                        'process_id' => $movementData['process_id'],
                        'entry_date'=>$movementData['entry_date'],
                        'send_to'=>0 ,
                        'qty'=>$movementData['qty'],
                        'remark'=>'',
                        'machine_id'=>'',
                        'vendor_id'=>$movementData['vendor_id'],
                        'location_id'=>'',
                        'entry_type'=>6,
                        'created_by'=>$movementData['created_by']
                    ];
                    
                    $this->saveProcessMovement($autoMovementData);
                  
                }
            }
            
            $aprvData = $this->getApprovalData($movementData['job_approval_id']);
            if($aprvData->in_qty == $aprvData->total_prod_qty && $movementData['qty'] > 0):
                $this->edit($this->jobApproval,['id'=>$aprvData->id],['end_time'=>date("Y-m-d H:i:s")]);
            endif;
            $result = ['status' => 1, 'message' => 'Outward saved successfully.', 'outwardTrans' => $this->getOutwardTrans($movementData['job_approval_id'], $movementData['entry_type'])['htmlData'], 'insert_id' => $saveInward['insert_id'], 'pending_qty' => $pendingQty];

            if ($this->db->trans_status() !== FALSE) :
                $this->db->trans_commit();
                return $result;
            endif;
        } catch (\Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
        }
    }

    public function getOutwardTrans($id, $entry_type = 0)
    {
        $data['tableName'] = $this->jobTrans;
        $data['select'] = "job_transaction.*,(CASE WHEN job_transaction.send_to = 0 THEN 'In House' ELSE party_master.party_name END) as vendor_name,employee_master.emp_name,mc.item_name as machine_name,mc.item_code as machine_code,shift_master.shift_name,job_approval.trans_type";
        $data['leftJoin']['job_approval'] = "job_transaction.job_approval_id	 = job_approval.id";
        $data['leftJoin']['party_master'] = "job_transaction.send_to = party_master.id";
        $data['leftJoin']['employee_master'] = "job_transaction.operator_id = employee_master.id";
        $data['leftJoin']['shift_master'] = "shift_master.id = job_transaction.shift_id";
        $data['leftJoin']['item_master as mc'] = "mc.id = job_transaction.machine_id";
        // $data['leftJoin']['rej_rw_management as jt'] = 'jt.job_trans_id = job_transaction.id AND jt.entry_type=1';
        // $data['where']['jt.entry_type'] = 1;
        $data['where']['job_transaction.job_approval_id'] = $id;
        $data['where']['job_transaction.rej_rw_manag_id'] = 0;
        $data['where_in']['job_transaction.entry_type'] = $entry_type;
        $result = $this->rows($data);
        // print_r($this->db->last_query());
        $masterOption = $this->getMasterOptions();
        $dataRow = array();
        $html = "";
        if (!empty($result)) :
            $i = 1;
            foreach ($result as $row) :
                if (!empty($row->id)) :
                    $transDate = date("d-m-Y", strtotime($row->entry_date));

                    $rejData = $this->getRejCFTData(['job_trans_id'=>$row->id,'entry_type'=>1]);
                    $transType = ($row->entry_type == 1) ? "Regular" : "";
                    $deleteBtn = '';
                    if (empty($row->accepted_by)) :
                        $printBtn = '';
                        if($rejData->rej_qty > 0):
                            $printBtn .= '<a href="' . base_url('production/jobcard/printTag/REJ/' . $row->id) . '" target="_blank" class="btn btn-sm btn-outline-dark waves-effect waves-light mr-1" title="Rejection Tag"><i class="fas fa-print"></i></a>';
                        endif;
                        if($rejData->rw_qty > 0):
                            $printBtn .= '<a href="' . base_url('production/jobcard/printTag/REW/' . $row->id) . '" target="_blank" class="btn btn-sm btn-outline-info waves-effect waves-light mr-1" title="Rework Tag"><i class="fas fa-print"></i></a>';
                        endif;
                        if($rejData->hold_qty > 0):
                            $printBtn .= '<a href="' . base_url('production/jobcard/printTag/SUSP/' . $row->id) . '" target="_blank" class="btn btn-sm btn-outline-warning waves-effect waves-light mr-1" title="Suspected Tag"><i class="fas fa-print"></i></a>';
                        endif;

                        $functionName = '"delete"';
                        $deleteBtn = "<button type='button' onclick='trashOutward(" . $row->id . "," . $functionName . ");' class='btn btn-sm btn-outline-danger waves-effect waves-light permission-remove' title='Delete'><i class='ti-trash'></i></button>";
                    endif;
                    $html .= '<tr class="text-center">
                            <td>' . $i++ . '</td>
                            <td>' . $transDate . '</td>';
         
                    $td='';
                    if($entry_type == 4){
                        $html .= '<td class="text-left">' . $row->in_challan_no . '</td>';
                        $td='<td>' . floatval($row->without_prs_qty) . '</td>';
                    }else{
                        $machineName = (!empty($row->machine_code) ? '[' . $row->machine_code . '] ' : "") . $row->machine_name;
                        $html .= '<td class="text-left">' . $machineName . '</td>
                        <td class="text-left">' . $row->emp_name . '</td>
                        <td>' . $row->shift_name . '</td>';
                    }
                    
                    $html .= '<td>' . floatval($row->qty) . '</td>
                            <td>' . floatval($rejData->rej_qty) . '</td>
                            <td>' . floatval($rejData->rw_qty) . '</td>
                            <td>' . floatval($rejData->hold_qty) . '</td>
                            '.$td.'
                            <td>' . $row->remark . '</td>
                            <td class="text-center">' . $printBtn . $deleteBtn . '</td>
                        </tr>';
                    $dataRow[] = $row;
                endif;
            endforeach;
        else :
            $html = '<td colspan="' . ((!empty($masterOption->op_mc_shift)  && $masterOption->op_mc_shift == 1) ? 12 : 11) . '" class="text-center">No Data Found.</td>';
        endif;
        return ['htmlData' => $html, 'outwardTrans' => $dataRow];
    }

    public function delete($id)
    {
        try {
           
            $this->db->trans_begin();
            $data['tableName'] = $this->jobTrans;
            $data['where']['id'] = $id;
            $inwardData = $this->row($data);
            // print_r($inwardData);exit;

            $rejQuery['tableName'] = $this->rejRWManage;
            $rejQuery['select'] = "ifnull(SUM(CASE WHEN entry_type = 1 AND operation_type = 1 THEN qty END),0) as rej_qty,ifnull(SUM(CASE WHEN entry_type = 1 AND operation_type = 2  THEN qty END),0) as rw_qty,ifnull(SUM(CASE WHEN entry_type = 1 AND operation_type = 3 THEN qty END),0) as hold_qty";
            $rejQuery['where']['job_trans_id'] = $id;
            $rejData = $this->row($rejQuery);

            if(!empty($rejData)){
                $bomData = $this->jobMaterialIssue->getJobRmData(['job_card_id'=>$inwardData->job_card_id]);

                $setData = array();
                $setData['tableName'] = $this->job_heat_trans;
                $setData['where']['job_card_id'] = $inwardData->job_card_id;
                $setData['where']['batch_no'] = $inwardData->batch_no;
                $setData['set']['rej_qty'] = 'rej_qty, - ' . ( ($rejData->rej_qty + $rejData->rw_qty + $rejData->hold_qty)*$bomData->qty);
                $this->setValue($setData);
            }

            $jobData = $this->jobcard->getJobcard($inwardData->job_card_id);
            $processApproval = $this->getApprovalData($inwardData->job_approval_id);

            if (empty($processApproval->out_process_id) && $inwardData->qty > $jobData->unstored_qty) :
                return ['status' => 0, 'message' => "You can't delete this outward because This outward is Stored"];
            elseif(!empty($processApproval->out_process_id)) :
                $pendingQty = $processApproval->ok_qty - $processApproval->total_out_qty;
                $cftData = $this->getCftQtyFromRejectionTble($id);
                if ($inwardData->qty > $pendingQty || !empty($cftData->cft_qty)) :
                    return ['status' => 0, 'message' => "You can't delete this outward because This outward moved to next process."];
                endif;
            endif;
            $totalProdQty = $inwardData->qty + $rejData->rej_qty+$rejData->rw_qty+$rejData->hold_qty;
            $setData = array();
            $setData['tableName'] = $this->jobApproval;
            $setData['where']['id'] = $inwardData->job_approval_id;
            if(!empty($inwardData->vendor_id)):
                $setData['set']['v_prod_qty'] = 'v_prod_qty, - ' . $totalProdQty;
            else:
                $setData['set']['ih_prod_qty'] = 'ih_prod_qty, - ' . $totalProdQty;
            endif;
            $setData['set']['ok_qty'] = 'ok_qty, - ' . $inwardData->qty;
            $setData['set']['total_rejection_qty'] = 'total_rejection_qty, - ' . $rejData->rej_qty;
            $setData['set']['total_rework_qty'] = 'total_rework_qty, - ' . $rejData->rw_qty;
            $setData['set']['total_hold_qty'] = 'total_hold_qty, - ' . $rejData->hold_qty;
            $setData['set']['total_prod_qty'] = 'total_prod_qty, - ' . ($inwardData->qty + $rejData->rej_qty + $rejData->rw_qty + $rejData->hold_qty);

            if($inwardData->without_prs_qty > 0){
                $setData['set']['inward_qty'] = 'inward_qty, - ' . $inwardData->without_prs_qty;
                $setData['set']['in_qty'] = 'in_qty, + ' . $inwardData->without_prs_qty;
                $setData['set']['outward_qty'] = 'outward_qty, + ' . $inwardData->without_prs_qty;
                $setData['set']['ch_qty'] = 'ch_qty, + ' . $inwardData->without_prs_qty;
            }
            $this->setValue($setData);

            /** Set Qty REj RW MANAGEMENT  */
            if($processApproval->out_process_id == $processApproval->process_ref_id && $processApproval->trans_type == 2) :
                $setData = array();
                $setData['tableName'] = $this->rejRWManage;
                $setData['where']['id'] =  $processApproval->ref_id;
                $setData['set']['cft_qty'] = 'cft_qty, + ' . $inwardData->qty;
                $this->setValue($setData);
            endif;

            /*** If First Process then Maintain Batchwise Rowmaterial ***/
            $jobProcesses = explode(",", $jobData->process);
            if ($inwardData->process_id == $jobProcesses[0]  && $processApproval->trans_type == 1) :
                /* Update Used Stock in Job Material Used */
                $setData = array();
                $setData['tableName'] = $this->jobBom;
                $setData['where']['job_card_id'] = $inwardData->job_card_id;
                $setData['set']['used_qty'] = 'used_qty, - (' . ($inwardData->qty + $rejData->rej_qty + $rejData->rw_qty + $rejData->hold_qty) . '* qty)';
                $qryresult = $this->setValue($setData);
                $this->remove($this->stockTransaction, ['trans_type' => 2, 'trans_ref_id' => $id, 'ref_type' => 21, 'ref_id' => $inwardData->job_card_id]);
            endif;

            if ($jobProcesses[count($jobProcesses) - 1] == $inwardData->process_id) :
                $setData = array();
                $setData['tableName'] = $this->jobCard;
                $setData['where']['id'] = $inwardData->job_card_id;
                $setData['set']['unstored_qty'] = 'unstored_qty, - ' . ($inwardData->qty * $processApproval->output_qty);
                $this->setValue($setData);
            endif;

            // $this->trash($this->jobTrans, ['ref_id' => $id,'entry_type'=>1]);
            $this->trash($this->rejRWManage, ['job_trans_id' => $id, 'entry_type' => 1, 'operation_type' => 1], 'Rejection');
            $this->trash($this->rejRWManage, ['job_trans_id' => $id, 'entry_type' => 1, 'operation_type' => 2], 'Rework');
            $this->trash($this->rejRWManage, ['job_trans_id' => $id, 'entry_type' => 1, 'operation_type' => 3], 'Hold');
            $result = $this->trash($this->jobTrans, ['id' => $id], 'Outward');

            $result['outwardTrans'] = $this->getOutwardTrans($inwardData->job_approval_id,$inwardData->entry_type)['htmlData'];
            $result['job_approval_id'] = $inwardData->job_approval_id;
            if ($inwardData->entry_type == 4) {
                $transData = $this->processMovement->getOutwardTransPrint($inwardData->ref_id);
                $setData = array();
                $setData['tableName'] = $this->jobTrans;
                $setData['where']['id'] = $inwardData->ref_id;
                $setData['set']['outsource_qty'] = 'outsource_qty, - ' . ($inwardData->qty + $rejData->rej_qty + $rejData->rw_qty + $rejData->hold_qty+$inwardData->without_prs_qty);
                $this->setValue($setData);

                if(!empty($transData->out_process_ids)){
                    $setData = array();
                    $setData['tableName'] = $this->jobTrans;
                    $setData['where']['challan_id'] = $transData->challan_id;
                    $setData['where']['process_id'] = $transData->out_process_ids;
                    $setData['where']['job_card_id'] = $transData->job_card_id;
                    $setData['where']['entry_type'] = 3;
                    $setData['set']['available_qty'] = 'available_qty, - ' . ($inwardData->qty);
                    $this->setValue($setData);
                }
                
                $transData = $this->processMovement->getOutwardTransPrint($inwardData->ref_id);
                $pendingQty = ($transData->available_qty * $processApproval->output_qty) - $transData->outsource_qty;
            } else {
                $jobApproveData = $this->getApprovalData($inwardData->job_approval_id);
                $pendingQty = $jobApproveData->in_qty - $jobApproveData->outward_qty - $jobApproveData->total_prod_qty;
            }

            $result['pending_qty'] = $pendingQty;
            if ($this->db->trans_status() !== FALSE) :
                $this->db->trans_commit();
                return $result;
            endif;
        } catch (\Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
        }
    }

    public function getStoreLocationTrans($id,$ref_batch = NULL,$remark='')
    {
        $queryData['tableName'] = $this->stockTransaction;
        $queryData['select'] = "stock_transaction.*,location_master.store_name,location_master.location,CONCAT(item_master.item_code,".' '."item_master.item_name) as full_name";
        $queryData['leftJoin']['location_master'] = "stock_transaction.location_id = location_master.id";
        $queryData['leftJoin']['item_master'] = "item_master.id = stock_transaction.item_id";
        $queryData['where']['stock_transaction.ref_type'] = 7;
        $queryData['where']['stock_transaction.ref_id'] = $id;
        $queryData['where']['stock_transaction.trans_type'] = 1;
        if(!empty($ref_batch)){$queryData['where']['stock_transaction.ref_batch'] = $ref_batch;}
        if(!empty($remark)){$queryData['where']['stock_transaction.remark'] = $remark;}
        $stockTrans = $this->rows($queryData);
        //$this->printQuery();exit;
        $html = '';
        if (!empty($stockTrans)) :
            $i = 1;
            foreach ($stockTrans as $row) :
                $stockData = $this->store->getItemStockBatchWise(['location_id'=>$row->location_id,'item_id'=>$row->item_id,'batch_no'=>$row->batch_no,'single_row'=>1]);
                $deleteBtn = "";
                if($row->qty <= $stockData->qty){
                    $deleteBtn = '<button type="button" onclick="trashStockTrans(' . $row->id . ');" class="btn btn-outline-danger waves-effect waves-light"><i class="ti-trash"></i></button>';
                }
                
                $html .= '<tr>
                            <td class="text-center" style="width: 5%;">' . $i++ . '</td>
                            <td class="text-center">' . $row->full_name . '</td>
                            <td class="text-center">' . $row->batch_no . '</td>
                            <td class="text-center">[ ' . $row->store_name . ' ] ' . $row->location . '</td>
                            <td class="text-center">' . $row->qty . '</td>
                            <td class="text-center" style="width: 8%;">' . $deleteBtn . '</td>
                        </tr>';
            endforeach;
        else :
            $html .= '<tr>
                        <td class="text-center" colspan="6">No Data Found.</td>
                    </tr>';
        endif;
        return ['status' => 1, 'htmlData' => $html, 'result' => $stockTrans];
    }

    public function saveStoreLocation($data)
    {
        try {
            $this->db->trans_begin();
            $jobData = $this->jobcard->getJobcard($data['job_id']);
            $bomData = $this->jobMaterialIssue->getJobRmData(['job_card_id'=>$data['job_id']]);
            $heatData = $this->processMovement->getHeatData(['job_card_id'=>$data['job_id'],'batch_no'=>$data['batch_no'],'single_row'=>1]);
            $pendingQty = $heatData->in_qty - ($heatData->out_qty+$heatData->rej_qty);
            $storedQty = $data['qty'] * $bomData->qty;
            if(round($storedQty,3) > round($pendingQty,3)){
                $errorMessage['qty'] = "Qty not avalible in this batch.";
                return ['status'=>0,'message'=>$errorMessage];
            }
            $stockTrans = [
                'id' => "",
                'location_id' => $this->RTD_STORE->id,
                'batch_no' => $jobData->job_number.'~'.$data['batch_no'],
                'trans_type' => 1,
                'item_id' => $data['product_id'],
                'qty' => $data['qty'],
                'ref_type' => 7,
                'ref_id' => $data['job_id'],
                'ref_no' => $jobData->job_number,
                'material_grade' => $jobData->material_grade,
                'trans_ref_id' => $data['ref_id'],
                'ref_batch' => !empty($data['ref_batch'])?$data['ref_batch']:'', // IF Store From Final Inspection/RQC
                'remark' => !empty($data['remark'])?$data['remark']:'', // IF Store From Final Inspection/RQC
                'ref_date' => $data['trans_date'],
                'created_by' => $data['created_by']
            ];
            $this->store($this->stockTransaction, $stockTrans);
            
            $setData = array();
            $setData['tableName'] = $this->jobCard;
            $setData['where']['id'] = $data['job_id'];
            $setData['set']['unstored_qty'] = 'unstored_qty, - ' . $data['qty'];
            $this->setValue($setData);

            $setData = array();
            $setData['tableName'] = $this->jobApproval;
            $setData['where']['id'] =  $data['ref_id'];
            $setData['set']['total_out_qty'] = 'total_out_qty, + ' . $data['qty'];
            $this->setValue($setData);

            $setData = array();
            $setData['tableName'] = $this->job_heat_trans;
            $setData['where']['job_card_id'] =  $data['job_id'];
            $setData['where']['batch_no'] =  $data['batch_no'];
            $setData['set']['out_qty'] = 'out_qty, + ' . $storedQty;
            $this->setValue($setData);

            $queryData = array();
            $queryData['tableName'] = $this->jobApproval;
            $queryData['where']['id'] = $data['ref_id'];
            $approvalData = $this->row($queryData);

            $queryData = array();
            $queryData['tableName'] = $this->jobApproval;
            $queryData['select'] = "SUM(total_rejection_qty) as total_rejection_qty";
            $queryData['where']['job_card_id'] = $data['job_id'];
            $rejData = $this->row($queryData);

            if(!empty($data['ref_batch']) && $data['remark']='FIR'){
                $setData = array();
                $setData['tableName'] = 'fir_master';
                $setData['where']['id'] = $data['ref_batch'];
                $setData['set']['movement_qty'] = 'movement_qty, + ' . $data['qty'];
                $this->setValue($setData);
            }

            if(!empty($data['ref_batch']) && $data['remark']='RQC'){
                $setData = array();
                $setData['tableName'] = 'ic_inspection';
                $setData['where']['id'] = $data['ref_batch'];
                $setData['set']['movement_qty'] = 'movement_qty, + ' . $data['qty'];
                $this->setValue($setData);
                $rqcData = $this->rqc->getRQCReport(['id'=>$data['ref_batch']]);
                if($rqcData->movement_qty >= $rqcData->lot_qty){
                    $this->store('ic_inspection', ['id'=>$data['ref_batch'],'status'=>2]);
                }
            }
            $jobCardData = $this->jobcard->getJobCard($data['job_id']);
            $totalQty = $rejData->total_rejection_qty + $approvalData->total_out_qty;
            $totalOutQty = $approvalData->total_out_qty - $approvalData->total_rejection_qty - $approvalData->total_hold_qty;
            $totalIQty = (($approvalData->inward_qty + $approvalData->outward_qty)*$approvalData->output_qty);
            if ($totalQty >= ($jobCardData->qty*$approvalData->output_qty)):
                $this->store($this->jobCard, ['id' => $jobCardData->id, 'order_status' => 4]);
            endif;

            $result = ['status' => 1, 'message' => "Stock Transfer successfully.", 'htmlData' => $this->getStoreLocationTrans($data['job_id'],(!empty($data['ref_batch'])?$data['ref_batch']:''),$data['remark'])['htmlData'], 'unstored_qty' => $jobCardData->unstored_qty];
            if ($this->db->trans_status() !== FALSE) :
                $this->db->trans_commit();
                return $result;
            endif;
        } catch (\Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
        }
    }

    public function deleteStoreLocationTrans($id)
    {
        try {
            $this->db->trans_begin();
            $queryData['tableName'] = $this->stockTransaction;
            $queryData['where']['id'] = $id;
            $stockTrans = $this->row($queryData);
            if (!empty($stockTrans)) :
                $setData = array();
                $setData['tableName'] = $this->jobCard;
                $setData['where']['id'] = $stockTrans->ref_id;
                $setData['set']['unstored_qty'] = 'unstored_qty, + ' . $stockTrans->qty;
                $this->setValue($setData);

                $jobCardData = $this->jobcard->getJobCard($stockTrans->ref_id);

                $this->store($this->jobCard, ['id' => $jobCardData->id, 'order_status' => 2]);

                $setData = array();
                $setData['tableName'] = $this->jobApproval;
                $setData['where']['id'] =  $stockTrans->trans_ref_id;
                $setData['set']['total_out_qty'] = 'total_out_qty, - ' . $stockTrans->qty;
                $this->setValue($setData);

                if(!empty($stockTrans->ref_batch) && $stockTrans->remark =='FIR'){
                    $setData = array();
                    $setData['tableName'] = 'fir_master';
                    $setData['where']['id'] = $stockTrans->ref_batch;
                    $setData['set']['movement_qty'] = 'movement_qty, - ' . $stockTrans->qty;
                    $this->setValue($setData);
                }
                if(!empty($stockTrans->ref_batch) && $stockTrans->remark =='RQC'){
                    $setData = array();
                    $setData['tableName'] = 'ic_inspection';
                    $setData['where']['id'] = $stockTrans->ref_batch;
                    $setData['set']['movement_qty'] = 'movement_qty, - ' . $stockTrans->qty;
                    $this->setValue($setData);
                    $this->store('ic_inspection', ['id'=>$stockTrans->ref_batch,'status'=>1]);
                }


                $batchData = explode('~',$stockTrans->batch_no);
                
                if(!empty($batchData[1])){
                    $setData = array();
                    $setData['tableName'] = $this->job_heat_trans;
                    $setData['where']['job_card_id'] =  $stockTrans->ref_id;
                    $setData['where']['batch_no'] = $batchData[1];
                    $setData['set']['out_qty'] = 'out_qty, - ' .  $stockTrans->qty;
                    $this->setValue($setData);
                }

                $this->remove($this->stockTransaction, ['id' => $id]);


                $result = ['status' => 1, 'message' => 'Stock Transaction deleted successfully.', 'htmlData' => $this->getStoreLocationTrans($stockTrans->ref_id,$stockTrans->ref_batch,$stockTrans->remark)['htmlData'], 'unstored_qty' => $jobCardData->unstored_qty, 'ref_id' => $stockTrans->ref_id];
            else :
                $result = ['status' => 0, 'message' => 'Stock transaction already deleted.'];
            endif;
            if ($this->db->trans_status() !== FALSE) :
                $this->db->trans_commit();
                return $result;
            endif;
        } catch (\Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
        }
    }

    public function getRejRWBy($data)
    {
        $queryData['tableName'] = "job_transaction";
        $queryData['select'] = "job_transaction.vendor_id,party_master.party_name";
        $queryData['leftJoin']['party_master'] = "party_master.id = job_transaction.vendor_id";
        $queryData['where']['job_transaction.product_id'] = $data['part_id'];
        $queryData['where']['job_transaction.process_id'] = $data['process_id'];
        $queryData['where']['job_transaction.job_card_id'] = $data['job_card_id'];
        $queryData['group_by'][] = ['job_transaction.vendor_id'];
        return $this->rows($queryData);
    }

    public function getOutwardTransPrint($id)
    {
        $data['tableName'] = $this->jobTrans;
        $data['select'] = "job_transaction.*,party_master.party_name,job_card.qty as total_job_qty,job_card.job_no, job_card.job_prefix,job_card.job_number,job_card.material_grade,item_master.full_name,item_master.item_name, item_master.item_code,process_master.process_name,process.process_name as next_process , department_master.name as dept_name,job_approval.out_process_id,job_approval.in_process_id,CONCAT(location_master.store_name,' => ',location_master.location) as store_location,mc.full_name as mc_name,item_master.gst_per,material_master.id as grade_id";
        $data['leftJoin']['job_approval'] = "job_transaction.job_approval_id = job_approval.id";
        $data['leftJoin']['party_master'] = "job_transaction.vendor_id = party_master.id";
        $data['leftJoin']['job_card'] = "job_card.id = job_transaction.job_card_id";
        $data['leftJoin']['item_master'] = "item_master.id = job_transaction.product_id";
        $data['leftJoin']['process_master as process'] = "process.id = job_approval.out_process_id";
        $data['leftJoin']['process_master'] = "process_master.id = job_approval.in_process_id";
        $data['leftJoin']['location_master'] = "location_master.id = job_transaction.location_id";
        $data['leftJoin']['department_master'] = "department_master.id = process_master.dept_id";
        $data['leftJoin']['item_master mc'] = "mc.id = job_transaction.machine_id";
        $data['leftJoin']['material_master'] = "material_master.material_grade = job_card.material_grade AND material_master.is_delete = 0";
      
        // $data['leftJoin']['job_material_dispatch'] = "job_material_dispatch.ref_id = job_transaction.job_card_id";
        // $data['where']['job_material_dispatch.issue_type'] =1;
        $data['where']['job_transaction.id'] = $id;
        $result = $this->row($data);
        return $result;
    }

    public function getRejBelongsToStages($job_card_id)
    {
        $data['tableName'] = $this->jobTrans;
        $data['select'] = "product_process.process_id,SUM(job_transaction.qty) as total_rej_belongs";
        $data['leftJoin']['product_process'] = 'FIND_IN_SET(job_transaction.rr_stage, product_process.pfc_process)';
        $data['where']['job_transaction.entry_type'] = 1;
        $data['where']['job_transaction.job_card_id'] = $job_card_id;
        $data['group_by'][] = 'product_process.process_id';
        return $this->rows($data);
    }
	
    public function getRejBelongsTo($job_card_id, $process_id)
    {
        $data['tableName'] = $this->jobTrans;
        $data['select'] = "SUM(qty) as qty";
        $data['leftJoin']['product_process'] = 'FIND_IN_SET(job_transaction.rr_stage, product_process.pfc_process)';
        $data['where']['job_transaction.entry_type'] = 1;
        $data['where']['job_transaction.job_card_id'] = $job_card_id;
        $data['where']['product_process.process_id'] = $process_id;
        return $this->row($data)->qty;
    }

    public function getReworkDTRow($data)
    {
        $data['tableName'] = $this->rejRWManage;
        $data['select'] = "rej_rw_management.*,(rej_rw_management.qty-rej_rw_management.cft_qty) as pending_qty,process_master.process_name,itm.item_code as product_name,itm.full_name,job_card.job_no,job_card.job_prefix,job_card.job_number,rejection_comment.remark as rejection_reason,rejection_comment.code as reason_code,party_master.party_name";
        $data['leftJoin']['job_card'] = "job_card.id = rej_rw_management.job_card_id";
        $data['leftJoin']['job_transaction'] = "job_transaction.id = rej_rw_management.job_trans_id";
        $data['leftJoin']['rejection_comment'] = "rejection_comment.id = rej_rw_management.rr_reason";
        $data['leftJoin']['pfc_trans'] = "pfc_trans.id = rej_rw_management.rr_stage";
        $data['leftJoin']['party_master'] = "party_master.id = rej_rw_management.rr_by";
        $data['leftJoin']['process_master'] = "process_master.id = job_transaction.process_id";
        $data['leftJoin']['item_master itm'] = "itm.id = job_card.product_id";
        $data['where_in']['rej_rw_management.entry_type'] = 3;
        $data['where_in']['rej_rw_management.operation_type'] = 2;
        $data['where']['job_card.job_date >= '] = $this->startYearDate;
        $data['where']['job_card.job_date <= '] = $this->endYearDate;
        if (empty($data['status'])) {
            $data['customWhere'][] = '( rej_rw_management.qty - rej_rw_management.cft_qty) > 0';
        } else {
            $data['customWhere'][] = 'rej_rw_management.cft_qty >= rej_rw_management.qty';
        }

        $data['searchCol'][] = "";
        $data['searchCol'][] = "";
        $data['searchCol'][] = "DATE_FORMAT(rej_rw_management.entry_date,'%d-%m-%Y')";
        $data['searchCol'][] = "CONCAT(rej_rw_management.tag_prefix,rej_rw_management.tag_no)";
        $data['searchCol'][] = "job_card.job_number";
        $data['searchCol'][] = "itm.item_code";
        $data['searchCol'][] = "process_master.process_name";
        $data['searchCol'][] = "rej_rw_management.qty";
        $data['searchCol'][] = "rejection_comment.remark";
        $data['searchCol'][] = "";
        $data['searchCol'][] = "party_master.party_name";

        $columns = array('', '', 'rej_rw_management.entry_date', 'rej_rw_management.tag_no', 'job_card.job_no', 'itm.item_code', 'process_master.process_name', 'rej_rw_management.qty', 'rejection_comment.remark', '', 'party_master.party_name');
        if (isset($data['order'])) {
            $data['order_by'][$columns[$data['order'][0]['column']]] = $data['order'][0]['dir'];
        } else {
            $data['order_by']['rej_rw_management.entry_date'] = 'DESC';
            $data['order_by']['rej_rw_management.id'] = 'DESC';
        }
        return $this->pagingRows($data);
    }    

    public function getCftQtyFromRejectionTble($id)
    {
        $cftQuery['tableName'] = $this->rejRWManage;
        $cftQuery['select'] = "MAX(cft_qty) as cft_qty";
        $cftQuery['where']['job_trans_id'] = $id;
        $cftQuery['where']['entry_type'] = 1;
        $cftData = $this->row($cftQuery);
        return $cftData;
    }

    public function getRejCFTData($data){
        $queryData['tableName'] = $this->rejRWManage;
        $queryData['select']='ifnull(SUM(CASE WHEN rej_rw_management.operation_type = 1 THEN rej_rw_management.qty END),0) as rej_qty,ifnull(SUM(CASE WHEN  rej_rw_management.operation_type = 2  THEN rej_rw_management.qty END),0) as rw_qty,ifnull(SUM(CASE WHEN  rej_rw_management.operation_type = 3 THEN rej_rw_management.qty END),0) as hold_qty';
        $queryData['where']['rej_rw_management.job_trans_id'] = $data['job_trans_id'];
        $queryData['where_in']['rej_rw_management.entry_type'] = $data['entry_type'];
        return $this->row($queryData);
    }

    public function getMovementTransactions($id,$entry_type){
        $data['tableName'] = $this->jobTrans;
        $data['select'] = "job_transaction.*,(CASE WHEN job_transaction.send_to = 0 THEN 'In House' ELSE party_master.party_name END) as vendor_name,,(CASE WHEN job_transaction.vendor_id = 0 THEN 'In House' ELSE vendor.party_name END) as party_name,employee_master.emp_name,mc.item_name as machine_name,mc.item_code as machine_code,shift_master.shift_name,job_approval.trans_type,process_master.process_name";
        $data['leftJoin']['job_approval'] = "job_transaction.job_approval_id	 = job_approval.id";
        $data['leftJoin']['party_master'] = "job_transaction.send_to = party_master.id";
        $data['leftJoin']['party_master as vendor'] = "job_transaction.vendor_id = vendor.id";
        $data['leftJoin']['employee_master'] = "job_transaction.operator_id = employee_master.id";
        $data['leftJoin']['shift_master'] = "shift_master.id = job_transaction.shift_id";
        $data['leftJoin']['item_master as mc'] = "mc.id = job_transaction.machine_id";
        $data['leftJoin']['process_master'] = "process_master.id = job_transaction.process_id";
        $data['where']['job_transaction.job_card_id'] = $id;
        $data['where']['job_transaction.rej_rw_manag_id'] = 0;
        $data['where_in']['job_transaction.entry_type'] = $entry_type;
        $result = $this->rows($data);
        $resultData = array();
        if (!empty($result)) :
            $i = 1;
            foreach ($result as $row) :
                $rejData = $this->getRejCFTData(['job_trans_id'=>$row->id,'entry_type'=>1]);
                $row->rej_qty = $rejData->rej_qty ;
                $row->rw_qty =$rejData->rw_qty; 
                $row->hold_qty =  $rejData->hold_qty;
                $resultData[] =$row;
            endforeach;
        endif;
        return $resultData;
    }

    public function saveRework($movementData)
    {

        try {
            $this->db->trans_begin();
            $aprvData = $this->getApprovalData($movementData['job_approval_id']); //print_r($aprvData);exit;
            $totalRejQty = $movementData['rej_qty'];
            $totalRWQty = $movementData['rw_qty'];
            $totalHoldQty = $movementData['hold_qty'];
            unset($movementData['rej_qty'], $movementData['rw_qty'], $movementData['hold_qty']);
            // Save Movement 
            if (!empty($movementData)) {
                $saveInward = $this->store($this->jobTrans, $movementData);
            }
            // Save Rejection Log 
            if (!empty($totalRejQty)) {
                $rejData = [
                    'id' => '',
                    'entry_type' => 1,
                    'operation_type' => 1,
                    'entry_date' => $movementData['entry_date'],
                    'job_card_id' => $movementData['job_card_id'],
                    'job_trans_id' => $saveInward['insert_id'],
                    'qty' => $totalRejQty,
                    'created_by' => $movementData['created_by'],
                ];
                $this->store($this->rejRWManage, $rejData);
            }
            if (!empty($totalRWQty)) {
                $rwData = [
                    'id' => '',
                    'entry_type' => 1,
                    'operation_type' => 2,
                    'entry_date' => $movementData['entry_date'],
                    'job_card_id' => $movementData['job_card_id'],
                    'job_trans_id' => $saveInward['insert_id'],
                    'qty' => $totalRWQty,
                    'created_by' => $movementData['created_by'],
                ];
                $this->store($this->rejRWManage, $rwData);
            }
            if (!empty($totalHoldQty)) {
                $holdData = [
                    'id' => '',
                    'entry_type' => 1,
                    'operation_type' => 3,
                    'entry_date' => $movementData['entry_date'],
                    'job_card_id' => $movementData['job_card_id'],
                    'job_trans_id' => $saveInward['insert_id'],
                    'qty' => $totalHoldQty,
                    'created_by' => $movementData['created_by'],
                ];
                $this->store($this->rejRWManage, $holdData);
            }
            /*** Update out qty & rejection qty in current process ***/
            $setData = array();
            $setData['tableName'] = $this->jobApproval;
            $setData['where']['id'] = $movementData['job_approval_id'];
            $setData['where']['trans_type'] = 2;
            if(!empty($movementData['vendor_id'])):
                $setData['set']['outward_qty'] = 'outward_qty, - ' . $movementData['qty'];
            else:
                // $setData['set']['inward_qty'] = 'inward_qty, - ' . $movementData['qty'];
            endif;
            $setData['set']['ok_qty'] = 'ok_qty, + ' . $movementData['qty'];
            $setData['set']['total_rejection_qty'] = 'total_rejection_qty, + ' . $totalRejQty;
            $setData['set']['total_rework_qty'] = 'total_rework_qty, + ' . $totalRWQty;
            $setData['set']['total_hold_qty'] = 'total_hold_qty, + ' . $totalHoldQty;
            $this->setValue($setData);

            /** Set Qty REj RW MANAGEMENT  */
            if ($aprvData->out_process_id == $aprvData->process_ref_id) :
                $setData = array();
                $setData['tableName'] = $this->rejRWManage;
                $setData['where']['id'] = $aprvData->ref_id;
                $setData['set']['cft_qty'] = 'cft_qty, + ' . ($movementData['qty']+$totalRejQty+$totalRWQty+$totalHoldQty);
                $this->setValue($setData);
            endif;

            
            $jobApproveData = $this->getApprovalData($movementData['job_approval_id']);
            $pendingQty = $jobApproveData->in_qty - $jobApproveData->outward_qty - $jobApproveData->total_prod_qty;

            $result = ['status' => 1, 'message' => 'Outward saved successfully.', 'outwardTrans' => $this->getOutwardTrans($movementData['job_approval_id'], $movementData['entry_type'])['htmlData'], 'insert_id' => $saveInward['insert_id'], 'pending_qty' => $pendingQty];

            if ($this->db->trans_status() !== FALSE) :
                $this->db->trans_commit();
                return $result;
            endif;
        } catch (\Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
        }
    }

    public function deleteRework($id)
    {
        try {
            $this->db->trans_begin();
            $data['tableName'] = $this->jobTrans;
            $data['where']['id'] = $id;
            $inwardData = $this->row($data);

            $rejQuery['tableName'] = $this->rejRWManage;
            $rejQuery['select'] = "ifnull(SUM(CASE WHEN entry_type = 1 AND operation_type = 1 THEN qty END),0) as rej_qty,ifnull(SUM(CASE WHEN entry_type = 1 AND operation_type = 2  THEN qty END),0) as rw_qty,ifnull(SUM(CASE WHEN entry_type = 1 AND operation_type = 3 THEN qty END),0) as hold_qty";
            $rejQuery['where']['job_trans_id'] = $id;
            $rejData = $this->row($rejQuery);


            $jobData = $this->jobcard->getJobcard($inwardData->job_card_id);
            $processApproval = $this->getApprovalData($inwardData->job_approval_id);

            if (empty($processApproval->out_process_id) && $inwardData->qty > $jobData->unstored_qty) :
                return ['status' => 0, 'message' => "You can't delete this outward because This outward is Stored"];
            elseif(!empty($processApproval->out_process_id)):
                $pendingQty = $processApproval->ok_qty - $processApproval->total_out_qty;
                if (!empty($processApproval->out_process_id) && $inwardData->qty > $pendingQty ) :
                    return ['status' => 0, 'message' => "You can't delete this outward because This outward moved to next process."];
                endif;
            endif;
            
            //update out qty
            $setData = array();
            $setData['tableName'] = $this->jobApproval;
            $setData['where']['id'] = $inwardData->job_approval_id;
            if(!empty($inwardData->vendor_id)):
                $setData['set']['outward_qty'] = 'outward_qty, + ' . $inwardData->qty;
            else:
                $setData['set']['inward_qty'] = 'inward_qty, + ' . $inwardData->qty;
            endif;
            $setData['set']['ok_qty'] = 'ok_qty, - ' . $inwardData->qty;
            $setData['set']['total_rejection_qty'] = 'total_rejection_qty, - ' . $rejData->rej_qty;
            $setData['set']['total_rework_qty'] = 'total_rework_qty, - ' . $rejData->rw_qty;
            $setData['set']['total_hold_qty'] = 'total_hold_qty, - ' . $rejData->hold_qty;
            $this->setValue($setData);

            /** Set Qty REj RW MANAGEMENT  */
            if($processApproval->out_process_id == $processApproval->process_ref_id) :
                $setData = array();
                $setData['tableName'] = $this->rejRWManage;
                $setData['where']['id'] =  $processApproval->ref_id;
                $setData['set']['cft_qty'] = 'cft_qty, + ' . $inwardData->qty;
                $this->setValue($setData);
            endif;


            $this->trash($this->rejRWManage, ['job_trans_id' => $id, 'entry_type' => 1, 'operation_type' => 1], 'Rejection');
            $this->trash($this->rejRWManage, ['job_trans_id' => $id, 'entry_type' => 1, 'operation_type' => 2], 'Rework');
            $this->trash($this->rejRWManage, ['job_trans_id' => $id, 'entry_type' => 1, 'operation_type' => 3], 'Hold');
            $result = $this->trash($this->jobTrans, ['id' => $id], 'Outward');

            $result['outwardTrans'] = $this->getOutwardTrans($inwardData->job_approval_id)['htmlData'];
            $result['job_approval_id'] = $inwardData->job_approval_id;

            $jobApproveData = $this->getApprovalData($inwardData->job_approval_id);
            $pendingQty = $jobApproveData->in_qty - $jobApproveData->outward_qty - $jobApproveData->total_prod_qty;


            $result['pending_qty'] = $pendingQty;
            if ($this->db->trans_status() !== FALSE) :
                $this->db->trans_commit();
                return $result;
            endif;
        } catch (\Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
        }
    }

    public function getCurrentProcessMachine($postData){
        $data['tableName'] = $this->jobTrans;
        $data['select'] = "job_transaction.*";
        $data['leftJoin']['job_approval'] = "job_transaction.job_approval_id = job_approval.id";
        $data['where']['job_transaction.job_card_id'] = $postData['job_card_id'];
        $data['where']['job_transaction.machine_id !='] = '';
        $data['where']['job_approval.out_process_id'] = $postData['process_id'];
        $data['where']['job_transaction.entry_type'] = 6;
        $data['order_by']['job_transaction.id'] = 'DESC';
        $result = $this->row($data);
        return $result;
    }

    
    public function getProcessMachineAndVendorList($postData){
        $data['tableName'] = $this->jobTrans;
        $data['select'] = "job_transaction.*,item_master.item_code as machine_code,item_master.item_name as machine_name,party_master.party_name";
        $data['leftJoin']['job_approval'] = "job_transaction.job_approval_id = job_approval.id";
        $data['leftJoin']['item_master'] = "item_master.id = job_transaction.machine_id";
        $data['leftJoin']['party_master'] = "job_transaction.vendor_id = party_master.id";
        $data['where']['job_transaction.job_card_id'] = $postData['job_card_id'];
        $data['where']['job_approval.out_process_id'] = $postData['process_id'];
        $data['where']['job_transaction.entry_type'] = 6;
        $result = $this->rows($data);
        // print_r($result);exit;
        return $result;
    }

    public function getMovement($id)
    {
        $data['tableName'] = $this->jobTrans;
        $data['select'] = "job_transaction.*,job_card.job_number,item_master.full_name";
        $data['leftJoin']['job_card'] = "job_card.id = job_transaction.job_card_id";
        $data['leftJoin']['item_master'] = "item_master.id = job_transaction.product_id";
        $data['where']['job_transaction.id'] = $id;
        $result = $this->row($data);
        return $result;
    }

    public function getJobTransMovement($postData){
        $data['tableName'] = $this->jobTrans;
        $data['select'] = "job_transaction.*,job_card.job_number,item_master.full_name,next_approval.id as next_approval_id,job_approval.output_qty";
        $data['leftJoin']['job_card'] = "job_card.id = job_transaction.job_card_id";
        $data['leftJoin']['job_approval'] = "job_approval.id = job_transaction.job_approval_id";
        $data['leftJoin']['job_approval as next_approval'] = "next_approval.in_process_id = job_approval.out_process_id AND next_approval.job_card_id=job_approval.job_card_id";
        $data['leftJoin']['item_master'] = "item_master.id = job_transaction.product_id";
        $data['where']['job_transaction.id'] = $postData['id'];
        $result = $this->row($data);
        return $result;
    }

    public function getJobApprovalDetail($postData){
        $data['tableName'] = $this->jobApproval;
        $data['select'] = "job_approval.*,job_card.job_date,job_card.job_no,job_card.job_prefix,job_card.job_number,job_card.delivery_date,item_master.item_name as product_name,item_master.item_code as product_code,(CASE WHEN job_approval.in_process_id = 0 THEN 'Raw Material' ELSE ipm.process_name END) as in_process_name, opm.process_name as out_process_name,product_process.finished_weight,item_master.full_name,ipm.process_type";
        $data['leftJoin']['job_card'] = "job_approval.job_card_id = job_card.id";
        $data['leftJoin']['item_master'] = "job_approval.product_id = item_master.id";
        $data['leftJoin']['process_master AS ipm'] = "job_approval.in_process_id = ipm.id";
        $data['leftJoin']['process_master AS opm'] = "job_approval.out_process_id = opm.id";
        $data['leftJoin']['product_process'] = "product_process.item_id = job_approval.product_id AND product_process.process_id = job_approval.in_process_id";
        $data['where']['job_approval.in_process_id'] = $postData['process_id'];
        $data['where']['job_approval.job_card_id'] = $postData['job_card_id'];
        return $this->row($data);
    }

    public function getOtherProcessDetail($postData){
        $data['tableName'] = $this->other_process_production;
        $data['select'] = "other_process_production.*,process_master.process_name";
        $data['leftJoin']['process_master'] = "other_process_production.process_id = process_master.id";
        if(!empty($postData['id'])){ $data['where']['other_process_production.id'] = $postData['id'];}
        if(!empty($postData['trans_type'])){ $data['where']['other_process_production.trans_type'] = $postData['trans_type'];}
        if(!empty($postData['job_approval_id'])){ $data['where']['other_process_production.job_approval_id'] = $postData['job_approval_id'];}
        if(isset($postData['stock_required'])){
            $data['where']['(other_process_production.qty - other_process_production.receive_qty) > '] =0;
        }
        if(isset($postData['single_row'])){
            return $this->row($data);
        }else{
            return $this->rows($data);
        }
    }


    public function saveQtyFromOtherProcess($data){
        try {
            $this->db->trans_begin();

            foreach($data['id'] as $key=>$id):
                if($data['qty'][$key] > 0){
                    $storeMaterial = [
                        'id' => '',
                        'process_id' => $data['process_id'][$key],
                        'ref_id' => $id,
                        'trans_type' => 2,
                        'trans_date' => date("Y-m-d"),
                        'item_id' => $data['item_id'][$key],
                        'job_card_id' => $data['job_card_id'][$key],
                        'job_trans_id' => $data['job_trans_id'][$key],
                        'job_approval_id' => $data['job_approval_id'][$key],
                        'qty' =>$data['qty'][$key] ,
                        'created_by' => $this->loginId,
                    ];            
                    $this->store($this->other_process_production, $storeMaterial);

                    $setData = array();
                    $setData['tableName'] = $this->other_process_production;
                    $setData['where']['id'] = $id;
                    $setData['set']['receive_qty'] = 'receive_qty, + ' . $data['qty'][$key];
                    $this->setValue($setData);

                    /*** Update out qty & rejection qty in current process ***/
                    $setData = array();
                    $setData['tableName'] = $this->jobApproval;
                    $setData['where']['id'] = $data['job_approval_id'][$key];
                    $setData['set']['total_out_qty'] = 'total_out_qty, - ' .$data['qty'][$key];
                    $this->setValue($setData);
                }
                

               
            endforeach;

            $result = ['status'=>1,'message'=>'Material Received successfully.'];

            if ($this->db->trans_status() !== FALSE) :
                $this->db->trans_commit();
                return $result;
            endif;
        } catch (\Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
        }
    }

    
    public function getHeatData($postData){
        $queryData = array();
        $queryData['tableName'] = $this->job_heat_trans;
        $queryData['select'] = "job_heat_trans.*";
        if(!empty($postData['job_card_id'])){$queryData['where']['job_heat_trans.job_card_id'] = $postData['job_card_id'];}
        if(!empty($postData['job_approval_id'])){$queryData['where']['job_heat_trans.job_approval_id'] = $postData['job_approval_id'];}
        if(!empty($postData['batch_no'])){$queryData['where']['job_heat_trans.batch_no'] = $postData['batch_no'];}
        if(!empty($postData['tc_no'])){$queryData['where']['job_heat_trans.tc_no'] = $postData['tc_no'];}
        if(isset($postData['single_row'])){
            $result = $this->row($queryData);
        }else{
            $result = $this->rows($queryData);
        }
        return $result;
    }
    
    public function getJobTransaction($id)
    {
        $data['tableName'] = $this->jobTrans;
        $data['select'] = "job_transaction.*,job_card.job_number,item_master.full_name,item_master.id as item_id,foundry_inward.po_no,foundry_inward.po_qty,foundry_inward.po_line";
        $data['leftJoin']['job_card'] = "job_card.id = job_transaction.job_card_id";
        $data['leftJoin']['item_master'] = "item_master.id = job_transaction.product_id";
        $data['leftJoin']['job_material_issue'] =  "job_material_issue.job_card_id = job_card.id";
        $data['leftJoin']['foundry_inward'] =  "job_material_issue.fi_id = foundry_inward.id";
        $data['where']['job_transaction.id'] = $id;
        $result = $this->row($data);
        return $result;
    }

}
