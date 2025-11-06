<?php
class JobWorkOrderModel extends MasterModel{
    private $jobworkOrder = "jobwork_order";
    private $jobworkOrderTrans = "jobwork_order_trans";

    public function getNextOrderNo(){
        $data['tableName'] = $this->jobworkOrder;
        $data['select'] = "MAX(trans_no) as jobOrderNo";
        $jobOrderNo = $this->specificRow($data)->jobOrderNo;
		$nextOrderNo = (!empty($jobOrderNo))?($jobOrderNo + 1):1;
		return $nextOrderNo;
    }

    public function getDTRows($data){
        $data['tableName'] = $this->jobworkOrder;
        $data['select'] = "jobwork_order.*,party_master.party_code,party_master.party_name,job_card.job_number,outsource_challan.trans_number AS challan_no,item_master.item_code,item_master.item_name,GROUP_CONCAT(process_master.process_name) AS process_name";
        $data['leftJoin']['party_master'] = "party_master.id = jobwork_order.vendor_id";
        $data['leftJoin']['job_card'] = "job_card.id = jobwork_order.job_card_id";
        $data['leftJoin']['outsource_challan'] = "outsource_challan.id = jobwork_order.challan_id";
        $data['leftJoin']['item_master'] = "item_master.id = jobwork_order.item_id";
        $data['leftJoin']['process_master'] = "FIND_IN_SET(process_master.id,jobwork_order.process_id) > 0";
        $data['group_by'][]="jobwork_order.id";
      
        $data['searchCol'][] = "";
        $data['searchCol'][] = "";
        $data['searchCol'][] = "DATE_FORMAT(jobwork_order.order_date,'%d-%m-%Y')";
        $data['searchCol'][] = "jobwork_order.trans_no";
        $data['searchCol'][] = "party_master.party_name"; 
        $data['searchCol'][] = "outsource_challan.trans_number";
        $data['searchCol'][] = "job_card.job_number";
        $data['searchCol'][] = "item_master.item_code";
        $data['searchCol'][] = "item_master.item_name";
        $data['searchCol'][] = "process_master.process_name";
        $data['searchCol'][] = "jobwork_order.qty";

		$columns =array('','','jobwork_order.order_date','jobwork_order.trans_no','party_master.party_name',"outsource_challan.trans_number","job_card.job_number","item_master.item_code","item_master.item_name","process_master.process_name","jobwork_order.qty");
		if(isset($data['order'])){$data['order_by'][$columns[$data['order'][0]['column']]] = $data['order'][0]['dir'];}
        return $this->pagingRows($data);
    }
    
    
    public function getJobWorkOrder($trans_no,$party_id){
        $data['tableName'] = $this->jobworkOrder;
		$data['select'] = "jobwork_order.*,job_card.job_no,job_card.job_prefix,job_card.job_number,party_master.party_name,party_master.party_address,party_master.contact_person,party_master.party_mobile,party_master.contact_email,party_master.gstin,item_master.item_code,item_master.item_name,unit_master.unit_name";
		$data['leftJoin']['job_card'] = "jobwork_order.job_card_id = job_card.id";
		$data['leftJoin']['party_master'] = "party_master.id = jobwork_order.vendor_id";
        $data['leftJoin']['item_master'] = "jobwork_order.item_id = item_master.id";
        $data['leftJoin']['unit_master'] = "unit_master.id = item_master.unit_id";
        $data['where']['jobwork_order.trans_no'] = $trans_no;
		$data['where']['jobwork_order.vendor_id'] = $party_id;
        $data['group_by'][] = 'jobwork_order.id';
        return $this->rows($data);
    }
}
?>