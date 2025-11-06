<?php
class OutsourceModel extends MasterModel
{
    private $jobCard = "job_card";
    private $jobTrans = "job_transaction";
    private $jobApproval = "job_approval";
    private $outsourceChallan = "outsource_challan";
    private $outsourceChallanTrans = "outsource_challan_Trans";
    private $jobwork_order = "jobwork_order";

    public function getDTRows($data)
    {
        $data['tableName'] = $this->jobTrans;
        $data['select'] = "job_transaction.*,job_card.job_date,job_card.job_no,job_card.job_prefix,job_card.job_number,party_master.party_name,item_master.item_name,item_master.item_code,item_master.full_name,process_master.process_name,(CASE WHEN available_qty > 0 THEN((  job_transaction.available_qty * job_approval.output_qty ) - job_transaction.outsource_qty) ELSE (( job_transaction.qty * job_approval.output_qty  ) -job_transaction.outsource_qty) END ) AS pending_qty,job_approval.output_qty,outsource_challan.trans_number,outsource_challan.trans_date,outsource_challan.ewb_status,outsource_challan.ewb_no,jobwork_order.trans_no,jobwork_order.trans_number as work_order,job_card.material_grade";
        
        $data['leftJoin']['job_card'] = "job_transaction.job_card_id = job_card.id";
        $data['leftJoin']['job_approval'] = "job_transaction.job_approval_id = job_approval.id";
        $data['leftJoin']['outsource_challan'] = "job_transaction.challan_id = outsource_challan.id";
        $data['leftJoin']['party_master'] = "job_transaction.vendor_id = party_master.id";
        $data['leftJoin']['item_master'] = "job_transaction.product_id = item_master.id";
        $data['leftJoin']['process_master'] = "job_transaction.process_id = process_master.id";
        $data['leftJoin']['jobwork_order'] = "job_transaction.jwo_id = jobwork_order.id";

        $data['where']['job_transaction.entry_type'] = 3;
        $data['group_by'][] = "job_transaction.id";
        
        if ($data['status'] == 0) :
            $data['customWhere'][] = '(((job_transaction.available_qty * job_approval.output_qty) - job_transaction.outsource_qty) > 0 OR job_transaction.available_qty = 0)';
        endif;
        if ($data['status'] == 1) :
            $data['customWhere'][] = '(((job_transaction.available_qty * job_approval.output_qty)-job_transaction.outsource_qty) <= 0)';
        endif;
        if (!empty($data['from_date'])) {
            $data['where']['job_card.job_date >= '] = $data['from_date'];
        }
        if (!empty($data['to_date'])) {
            $data['where']['job_card.job_date <= '] = $data['to_date'];
        }

        $data['searchCol'][] = "";
        $data['searchCol'][] = "";
        $data['searchCol'][] = "DATE_FORMAT(outsource_challan.trans_date,'%d-%m-%Y')";
        $data['searchCol'][] = "outsource_challan.trans_number";
        $data['searchCol'][] = "job_card.job_number";
        $data['searchCol'][] = "party_master.party_name";
        $data['searchCol'][] = "CONCAT(item_master.item_code,' ',item_master.item_name)";
        $data['searchCol'][] = "process_master.process_name";
        $data['searchCol'][] = "jobwork_order.trans_number";
        $data['searchCol'][] = "job_transaction.qty";
        $data['searchCol'][] = "job_transaction.available_qty";
        $data['searchCol'][] = "job_transaction.outsource_qty";
        $data['searchCol'][] = "(job_transaction.qty - job_transaction.outsource_qty)";

        $columns = array('', '', 'outsource_challan.trans_date', 'outsource_challan.trans_number', 'job_card.job_number', 'party_master.party_name', 'item_master.item_code','process_master.process_name','jobwork_order.trans_number', 'job_transaction.qty', 'job_transaction.available_qty', 'job_transaction.outsource_qty', '', '');
        if (isset($data['order'])) {
            $data['order_by'][$columns[$data['order'][0]['column']]] = $data['order'][0]['dir'];
        }else{
            $data['order_by']['job_transaction.entry_date'] = "DESC";
            $data['order_by']['job_transaction.id'] = "ASC";
        }
        $result = $this->pagingRows($data);
        return $result;
    }
	
	public function getPendingChallanDTRows($data){  
        $data['tableName'] = $this->jobTrans;
        $data['select'] = "job_transaction.*,(job_transaction.qty - job_transaction.outsource_qty) as pending_qty,job_approval.output_qty,process_master.process_name,item_master.full_name,item_master.item_code,item_master.item_name,job_card.job_no,job_card.job_prefix,job_card.job_number,party_master.party_name,job_card.job_date,GROUP_CONCAT(DISTINCT fInward.material_grade SEPARATOR ', ') as material_grade,GROUP_CONCAT(DISTINCT jobMtIssue.batch_no SEPARATOR ', ') as batch_no,jobMtIssue.fi_id";

        $data['leftJoin']['process_master'] =  "process_master.id = job_transaction.process_id";
        $data['leftJoin']['item_master'] =  "item_master.id = job_transaction.product_id";
        $data['leftJoin']['job_card'] =  "job_card.id = job_transaction.job_card_id";
        $data['leftJoin']['job_approval'] = "job_transaction.job_approval_id = job_approval.id";
        $data['leftJoin']['party_master'] = "party_master.id = job_transaction.vendor_id";
        
        $data['leftJoin']['(SELECT batch_no,job_card_id,fi_id FROM job_material_issue WHERE is_delete = 0 GROUP BY batch_no) as jobMtIssue'] = "FIND_IN_SET (jobMtIssue.job_card_id,job_card.id) > 0";
        $data['leftJoin']['(SELECT material_grade,id FROM foundry_inward WHERE is_delete = 0) as fInward'] =  "FIND_IN_SET (fInward.id,jobMtIssue.fi_id) > 0";

        $data['where_in']['job_transaction.entry_type'] = '6';
        $data['where_in']['job_transaction.send_to'] = '1';
        $data['where']['(job_transaction.qty - job_transaction.outsource_qty) > '] = 0;
        $data['group_by'][] = "job_card.id";
            
        $data['searchCol'][] = "party_master.party_name";
        $data['searchCol'][] = "job_card.job_number";
        $data['searchCol'][] = "DATE_FORMAT(job_transaction.entry_date,'%d-%m-%Y')";
        $data['searchCol'][] = "item_master.full_name";
        $data['searchCol'][] = "job_transaction.qty";

        $columns = array('', '', 'party_master.party_name', 'job_card.job_number', 'job_transaction.entry_date', 'item_master.full_name', 'job_transaction.qty', '');
        if (isset($data['order'])) { $data['order_by'][$columns[$data['order'][0]['column']]] = $data['order'][0]['dir']; }
        return $this->pagingRows($data);
    }

    public function getPendingOSTransaction($postData)
    {
        $style='style="margin:0rem;"';
        $queryData['tableName'] = $this->jobTrans;
        $queryData['select'] = "job_transaction.*,(job_transaction.qty - job_transaction.outsource_qty) as pending_qty,process_master.process_name,item_master.full_name,item_master.item_code,item_master.item_name,job_card.job_no,job_card.job_prefix,job_card.job_number,party_master.party_name,job_card.job_date, GROUP_CONCAT(outsource_process.process_name SEPARATOR '<hr ".$style.">') as outsource_process_name,item_master.hsn_code";
        $queryData['leftJoin']['process_master'] =  "process_master.id = job_transaction.process_id";
        $queryData['leftJoin']['item_master'] =  "item_master.id = job_transaction.product_id";
        $queryData['leftJoin']['job_card'] =  "job_card.id = job_transaction.job_card_id";
        $queryData['leftJoin']['party_master'] = "party_master.id = job_transaction.send_to";
        $queryData['leftJoin']['process_master as outsource_process'] = "FIND_IN_SET(outsource_process.id, job_transaction.out_process_ids) > 0";    
        // $queryData['leftJoin']['vendor_price_history'] = "vendor_price_history.process_id = job_transaction.out_process_ids AND job_card.material_grade = vendor_price_history.grade AND vendor_price_history.vendor_id = job_transaction.vendor_id  AND vendor_price_history.is_active = 1";

        $queryData['where']['job_transaction.send_to'] = '1';
        $queryData['where']['job_transaction.vendor_id'] = $postData['vendor_id'];
        $queryData['where_in']['job_transaction.entry_type'] = '6';
        $queryData['where']['(job_transaction.qty - job_transaction.outsource_qty) > '] = 0;
        $queryData['group_by'][] = 'job_transaction.id';
        $resultData = $this->rows($queryData);
        return $resultData;
    }

    public function nextChallanNo()
    {
        $data['select'] = "MAX(trans_no) as transNo";
        $data['tableName'] = $this->outsourceChallan;
        $data['where']['trans_date >= '] = '2025-04-04';//$this->startYearDate;
        $data['where']['trans_date <= '] = $this->endYearDate;
        $transNo = $this->specificRow($data)->transNo;
        $nextChallanNo = (!empty($transNo)) ? ($transNo + 1) : 1;
        return $nextChallanNo;
    }

    public function save($data){
        try {
            $this->db->trans_begin();
            $transData = [
                'id' => $data['challan_id'],
                'trans_no' => $data['trans_no'],
                'trans_prefix' => $data['trans_prefix'],
                'trans_number' => $data['trans_prefix'] . sprintf("%04d", $data['trans_no']),
                'trans_date' => date('Y-m-d', strtotime($data['trans_date'])),
                'vendor_id' => $data['vendor_id'],
                'job_trans_id' => implode(',', $data['id']),
                'lr_no' => $data['lr_no'],
                'nature_of_process' => $data['nature_of_process'],
                'lr_date' => date('Y-m-d', strtotime($data['lr_date'])),
                'transporter' => $data['transporter'],
                'vehicle_no' => $data['vehicle_no'],
                'driver_name' => $data['driver_name'],
                'remark' => $data['remark'],
                'created_by' => $data['created_by']
            ];

            $result = $this->store($this->outsourceChallan, $transData, 'Vendor Challan');
            $challan_id = (!empty($data['challan_id']) ? $data['challan_id'] : $result['insert_id']);

            $trans_prefix = "JWO/".$this->shortYear."/";
            $trans_no = $this->jobWorkOrder->getNextOrderNo();
            $trans_number = $this->getPrefixNumber($trans_prefix,$trans_no);
            foreach ($data['id'] as $key => $value) :
                $movementData = $this->processMovement->getOutwardTransPrint($value);
                $vndorPriceData = $this->vendorPrice->getVendorPriceData(['item_id'=>$movementData->product_id,'vendor_id'=>$data['vendor_id'],'process_id'=>$movementData->out_process_ids,'material_grade'=>$movementData->grade_id,'is_active'=>1]);
                $jwo_id = 0;$price = 0;
                
                if(!empty($vndorPriceData->rate) && $vndorPriceData->rate > 0){
                    $jwData=[
                        'id'=>'',
                        'trans_no'=>$trans_no,
                        'trans_prefix'=>$trans_prefix,
                        'trans_number'=>$trans_number,
                        'challan_id'=>$challan_id,
                        'vendor_id'=>$data['vendor_id'],
                        'order_date'=>$data['trans_date'],
                        'job_ref_id'=>$value,
                        'job_card_id'=>$movementData->job_card_id,
                        'item_id'=>$movementData->product_id,
                        'process_id'=>$movementData->out_process_ids,
                        'qty'=>$data['ch_qty'][$key],
                        'gst_per'=>$movementData->gst_per,
                        'remark' => $data['remark'],
                        'price' => $vndorPriceData->rate,
                        'hsn_code' => $data['hsn_code'][$key],
                        'created_by' => $data['created_by']
                    ];
                    $jwoResult = $this->store($this->jobwork_order,$jwData);
                    $jwo_id = $jwoResult['insert_id']; $price =  $vndorPriceData->rate;
                }
                
                $outProcessIds= explode(",",$movementData->out_process_ids);
                /**** Save Processwise Challan */
                $i = 0;
                foreach($outProcessIds as $id=>$process){
                    $batchNoArray = explode(",",$data['ch_batch_no'][$key]);
                    $batchQtyArray = explode(",",$data['ch_batch_qty'][$key]);
                    $batchNo="";
                    $batchQty="";
                    $j=1;
                    
                    /*** Batch Wise Challan Qty Find */
                    foreach($batchNoArray as $batch=>$batch_no){
                        if( $batchQtyArray[$batch] > 0){
                            $batchNo.=(($j>1)?',':'').$batch_no;
                            $batchQty.=(($j>1)?',':'').$batchQtyArray[$batch];
                            $j++;
                        }
                    }
                    $nextPrsData = $this->processMovement->getProcessWiseApprovalData($movementData->job_card_id, $process);
                    $jobTransData = [
                        'id' => (!empty($data['trans_id'][$key])) ? $data['trans_id'][$key] : '',
                        'entry_type' => 3,
                        'ref_id' => $value,
                        'entry_date' => date('Y-m-d', strtotime($data['trans_date'])),
                        'job_card_id' => $movementData->job_card_id,
                        'job_approval_id' => $nextPrsData->id,
                        'job_order_id' => '',
                        'vendor_id' => $data['vendor_id'],
                        'process_id' =>  $process,
                        'product_id' => $movementData->product_id,
                        'qty' => $data['ch_qty'][$key],
                        'price' => $price,
                        'ch_price' => $data['ch_price'][$key],
                        'challan_id' =>  $challan_id,
                        'out_process_ids' => (!empty($outProcessIds[$id+1])?$outProcessIds[$id+1]:''),
                        'available_qty'=>(($i==0)?$data['ch_qty'][$key]:0),
                        'created_by' => $data['created_by'],
                        'batch_no'=>$batchNo,
                        'batch_qty'=>$batchQty,
                        'jwo_id'=>$jwo_id,
                    ];
                    $outTransData = $this->store($this->jobTrans, $jobTransData);

                    $i++;
                }
                
                $curruntAprvData = $this->processMovement->getProcessWiseApprovalData($movementData->job_card_id, $movementData->out_process_id);

                $setData = array();
                $setData['tableName'] = $this->jobTrans;
                $setData['where']['id'] = $value;
                $setData['set']['outsource_qty'] = 'outsource_qty, + ' . $data['ch_qty'][$key];
                $this->setValue($setData);

                $setData = array();
                $setData['tableName'] = $this->jobApproval;
                $setData['where']['id'] = $curruntAprvData->id;
                $setData['set']['in_qty'] = 'in_qty, + ' . $data['ch_qty'][$key];
                $setData['set']['ch_qty'] = 'ch_qty, + ' . $data['ch_qty'][$key];
                $this->setValue($setData);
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

    public function delete($id)
    {
        try {
            $this->db->trans_begin();
            $transData = $this->getVendorChallanTransData($id);
            foreach ($transData as $itm) {
                if($itm->outsource_qty > 0){
                    return ['status'=>0,'message'=>'You can not delete this challan because this challan already received qty.'];
                }
                $this->trash('job_transaction', ['ref_id' => $itm->id, 'entry_type' => 4], 'Vendor Challan');

                if($itm->available_qty > 0){
                    $setData = array();
                    $setData['tableName'] = $this->jobTrans;
                    $setData['where']['id'] = $itm->ref_id;
                    $setData['set']['outsource_qty'] = 'outsource_qty, - ' . $itm->qty;
                    $this->setValue($setData);

                    $setData = array();
                    $setData['tableName'] = $this->jobApproval;
                    $setData['where']['id'] = $itm->job_approval_id;
                    $setData['set']['in_qty'] = 'in_qty, - ' . $itm->qty;
                    $setData['set']['ch_qty'] = 'ch_qty, - ' . $itm->qty;
                    $this->setValue($setData); 
                }
                              
            }
            $this->trash($this->outsourceChallan, ['id' => $id], 'Vendor Challan');
            $this->trash($this->jobwork_order, ['challan_id' => $id]);
            $result = $this->trash('job_transaction', ['challan_id' => $id, 'entry_type' => 3], 'Vendor Challan');
            if ($this->db->trans_status() !== FALSE) :
                $this->db->trans_commit();
                return $result;
            endif;
        } catch (\Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
        }
    }

    public function getVendorChallan($id){
        $queryData['tableName'] = $this->outsourceChallan;
        $queryData['select'] = "outsource_challan.*,party_master.party_name,party_master.party_address,party_master.gstin,cities.name as city_name";
        $queryData['join']['party_master'] = "party_master.id = outsource_challan.vendor_id";
        $queryData['leftJoin']['cities'] = "cities.id = party_master.city_id";
        $queryData['where']['outsource_challan.id'] = $id;
        $result = $this->row($queryData);
        //print_r($this->printQuery());
        return $result;
    }

    /*public function getVendorChallanTransData($challan_id)
    {
        $queryData['tableName'] = $this->jobTrans;
        $queryData['select'] = "job_transaction.*,job_card.job_no,job_card.job_prefix,job_card.job_number,item_master.item_code,item_master.item_name,item_master.full_name,GROUP_CONCAT(process_master.process_name SEPARATOR ', ') as process_name";
        $queryData['leftJoin']['job_card'] = "job_transaction.job_card_id = job_card.id";
        $queryData['leftJoin']['item_master'] = "job_transaction.product_id = item_master.id";
        $queryData['leftJoin']['process_master'] = "job_transaction.process_id = process_master.id";
        $queryData['where']['job_transaction.challan_id'] = $challan_id;
        $queryData['where_in']['job_transaction.entry_type'] = '3';
        $queryData['group_by'][] = 'job_transaction.ref_id';
        $resultData = $this->rows($queryData);
        return $resultData;
    }*/
    
    // Updated By Meghavi @24/08/2023
    public function getVendorChallanTransData($challan_id){
        $queryData['tableName'] = $this->jobTrans;
        $queryData['select'] = "job_transaction.*,job_card.job_no,job_card.job_prefix,job_card.job_number,item_master.item_code,item_master.item_name,jobwork_order.hsn_code,item_master.full_name,GROUP_CONCAT(DISTINCT(process_master.process_name) ORDER BY job_transaction.id ASC SEPARATOR ', ') as process_name,foundry_inward.wt_pcs,foundry_inward.item_description,foundry_inward.item_code as fitem_code,vendor_price_history.rate,foundry_inward.material_grade,jobwork_order.hsn_code as material_hsn_code,foundry_inward.mc_drw_no";
        $queryData['leftJoin']['job_card'] = "job_transaction.job_card_id = job_card.id";
        $queryData['leftJoin']['job_material_issue'] = "job_transaction.job_card_id = job_material_issue.job_card_id";
        $queryData['leftJoin']['foundry_inward'] = "foundry_inward.id = job_material_issue.fi_id";
        $queryData['leftJoin']['item_master'] = "job_transaction.product_id = item_master.id";
        $queryData['leftJoin']['process_master'] = "job_transaction.process_id = process_master.id";
        $queryData['leftJoin']['job_transaction jobTrans'] = "jobTrans.id = job_transaction.ref_id";
        $queryData['leftJoin']['jobwork_order'] = "job_transaction.jwo_id = jobwork_order.id";
        $queryData['leftJoin']['vendor_price_history'] = "vendor_price_history.process_id = jobTrans.out_process_ids AND job_card.material_grade = vendor_price_history.grade AND vendor_price_history.vendor_id = job_transaction.vendor_id  AND vendor_price_history.is_active = 1";
        $queryData['where']['job_transaction.challan_id'] = $challan_id;
        $queryData['where_in']['job_transaction.entry_type'] = '3';
        $queryData['group_by'][] = 'job_transaction.ref_id';
        $resultData = $this->rows($queryData);
        return $resultData;
    }

    public function getOutsourceTransData($challan_id){
        $queryData = array();
        $queryData['tableName'] = $this->jobTrans;
        $queryData['select'] = "job_transaction.*,process_master.process_name,ifnull(rej.qty,0) as rej_qty";
        $queryData['leftJoin']['(SELECT SUM(qty) as qty,job_trans_id FROM rej_rw_management WHERE operation_type = 1 AND entry_type = 1 AND is_delete = 0 GROUP BY job_trans_id) as rej'] = "job_transaction.id = rej.job_trans_id";
        $queryData['leftJoin']['process_master'] = "job_transaction.process_id = process_master.id";
        $queryData['where']['job_transaction.challan_id'] = $challan_id;
        $queryData['where']['job_transaction.entry_type'] = 4;
        $result = $this->rows($queryData);
        return $result;
    }

    public function saveWorkOrder($data){ 
        try {
            $this->db->trans_begin();

            $trans_prefix = "JWO/".$this->shortYear."/";
            $trans_no = $this->jobWorkOrder->getNextOrderNo();
            $trans_number = $this->getPrefixNumber($trans_prefix,$trans_no);
            foreach ($data['price'] as $key => $price) :;
                $movementData = $this->processMovement->getOutwardTransPrint($data['ref_id'][$key]);
                $jwData=[
                    'id'=>'',
                    'trans_no'=>$trans_no,
                    'trans_prefix'=>$trans_prefix,
                    'trans_number'=>$trans_number,
                    'challan_id'=>$data['challan_id'],
                    'vendor_id'=>$data['vendor_id'],
                    'order_date'=>$data['challan_date'],
                    'job_ref_id'=>$data['ref_id'][$key],
                    'job_card_id'=>$movementData->job_card_id,
                    'item_id'=>$movementData->product_id,
                    'process_id'=>$movementData->out_process_ids,
                    'qty'=>$data['ch_qty'][$key],
                    'gst_per'=>$movementData->gst_per,
                    'price' => $price,
                    'hsn_code' => $data['hsn_code'][$key],
                    'created_by' => $data['created_by']
                ];
                $jwoResult = $this->store($this->jobwork_order,$jwData);
                $jwo_id = $jwoResult['insert_id'];
                

                /**** Update Processwise Challan */
                $this->edit($this->jobTrans,['entry_type'=>3,'ref_id'=>$data['ref_id'][$key],'challan_id'=>$data['challan_id']],['jwo_id'=>$jwo_id,'price'=>$price]);
                
                
            endforeach;
            if ($this->db->trans_status() !== FALSE) :
                $this->db->trans_commit();
                return ['status'=>1,'message'=>'Work Order Saved Successfully'];
            endif;
        } catch (\Exception $e) {
            $this->db->trans_rollback();
            return ['status' => 2, 'message' => "somthing is wrong. Error : " . $e->getMessage()];
        }
    }


    public function getOutsourceData($postData){
        $queryData['tableName'] = $this->jobTrans;
        $queryData['select'] = "job_transaction.*,job_card.job_no,job_card.job_prefix,job_card.job_number,item_master.item_code,item_master.item_name,item_master.full_name,process_master.process_name,job_approval.in_process_id,job_approval.out_process_id,job_approval.output_qty";
        $queryData['leftJoin']['job_card'] = "job_transaction.job_card_id = job_card.id";
        $queryData['leftJoin']['job_approval'] = "job_transaction.job_approval_id = job_approval.id";
        $queryData['leftJoin']['item_master'] = "job_transaction.product_id = item_master.id";
        $queryData['leftJoin']['process_master'] = "job_transaction.process_id = process_master.id";
        if(!empty($postData['challan_id'])){$queryData['where']['job_transaction.challan_id'] = $postData['challan_id'];}
        if(!empty($postData['ref_id'])){$queryData['where']['job_transaction.ref_id'] = $postData['ref_id'];}
        if(!empty($postData['entry_type'])){$queryData['where']['job_transaction.entry_type'] = $postData['entry_type'];}
        $resultData = $this->rows($queryData);
        return $resultData;
    }
}
