<?php
class WeekOffModel extends MasterModel{
    private $weekOff = "week_off";
	
    public function getDTRows($data){
        $data['tableName'] = $this->weekOff;
        $data['searchCol'][] = "";
        $data['searchCol'][] = "";
        $data['searchCol'][] = "DATE_FORMAT(wo_date,'%d-%m-%Y')";
        $data['serachCol'][] = "week_off.remark";
		$columns =array('','','week_off.wo_date','week_off.remark');
		if(isset($data['order'])){$data['order_by'][$columns[$data['order'][0]['column']]] = $data['order'][0]['dir'];}
		return $this->pagingRows($data);
    }

    public function getWeekOff($postData = []){
        $data['tableName'] = $this->weekOff;
        if(!empty($postData['id'])){ $data['where']['id'] = $postData['id']; }
        return $this->row($data);
    }

    public function save($data){
        return $this->store($this->weekOff,$data,'Week Off');
    }

    public function delete($id){
        return $this->trash($this->weekOff,['id'=>$id],'Week Off');
    }
}
?>