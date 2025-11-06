<?php
class QuartersModel extends MasterModel{
    private $quartersMaster = "quarters";
    private $quarters_trans = "quarters_trans";

    public function getDTRows($data){
        $data['tableName'] = $this->quartersMaster;
        $data['searchCol'][] = "quarter_no ";
        $data['searchCol'][] = "category";
        $data['searchCol'][] = "capacity";
        $data['searchCol'][] = "rent";
        $data['searchCol'][] = "remark";
		$columns =array('','','quarter_no','category','capacity','rent','remark');
		if(isset($data['order'])){$data['order_by'][$columns[$data['order'][0]['column']]] = $data['order'][0]['dir'];}
        return $this->pagingRows($data);
    }

    public function getQuarters($id){
        $data['tableName'] = $this->quartersMaster;
        $data['where']['id'] = $id;
        return $this->row($data);
    }

    public function save($data){
		return $this->store($this->quartersMaster,$data);
	}

    public function delete($id){
		
        return $this->trash($this->quartersMaster,['id'=>$id]);
    }

    public function getQuarterTrans($quarter_id){
        $data['tableName'] = $this->quarters_trans;
        $data['select'] = "quarters_trans.*,employee_master.emp_name";
        $data['leftJoin']['employee_master'] = "quarters_trans.emp_id = employee_master.id";
        $data['where']['quarter_id'] = $quarter_id;

        $data['searchCol'][] = "";
        $data['searchCol'][] = "";
        $data['searchCol'][] = "employee_master.emp_name";

        $columns =array('','','employee_master.emp_name');
        return $this->rows($data);
    }

    public function saveQuarter($data){
        $setData = array();
        $setData['tableName'] = $this->quartersMaster;
        $setData['where']['id'] = $data['quarter_id'];
        $setData['set']['availability'] = "availability, +1";
        $qryresult = $this->setValue($setData);
        return $this->store($this->quarters_trans,$data);
    }

    public function deleteQuarter($id,$quarter_id){    
        $data['tableName'] = $this->quartersMaster;
        $data['where']['id'] = $quarter_id;
        $data['set']['availability'] = "availability, -1";
        $qryresult = $this->setValue($data);

        $data = array();
        $data['id'] = $id;
        $data['check_out'] = date("Y-m-d");
        return $this->store($this->quarters_trans,$data);
    }

      
}