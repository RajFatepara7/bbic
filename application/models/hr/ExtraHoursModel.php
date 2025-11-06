<?php
class ExtraHoursModel extends MasterModel{
    private $empAttendance = "attendance_log";

    public function getDTRows($data){
        $data['tableName'] = $this->empAttendance;
        $data['select'] = "attendance_log.*,employee_master.emp_name";
        $data['join']['employee_master'] = "employee_master.id = attendance_log.emp_id";
        $data['where']['attendance_log.punch_type'] =3;
        $data['order_by']['attendance_log.punch_date'] = 'DESC';
        $data['order_by']['attendance_log.id'] = 'DESC';
        
        $data['searchCol'][] = "employee_master.emp_name";
        $data['searchCol'][] = "attendance_log.emp_code";
        $data['searchCol'][] = "attendance_log.punch_date";
        $data['searchCol'][] = "attendance_log.remark";
		$columns =array('','','emp_name','emp_code','punch_date','remark');
		if(isset($data['order'])){$data['order_by'][$columns[$data['order'][0]['column']]] = $data['order'][0]['dir'];}
		return $this->pagingRows($data);
    }

    public function getExtraHours($id){
        $data['where']['id'] = $id;
        $data['tableName'] = $this->empAttendance;
        return $this->row($data);
    }

    public function save($data){
        $attendanceData = $this->attendance->getAlogSummaryByDate(['attendance_date'=>$data['attendance_date'],'emp_id'=>$data['emp_id']]);
        if(empty($attendanceData)):
            return ['status'=>2,'message'=>'Somthing is worng. Employee Attedance not found.'];
        endif;

        if(!empty($data['id'])):
            $extraHoursData = $this->getExtraHours($data['id']);
            $oldExHr = str_pad($extraHoursData->ex_hours,2,"0",STR_PAD_LEFT).":".str_pad($extraHoursData->ex_mins,2,"0",STR_PAD_LEFT);
            $oldExSec = timeToSeconds($oldExHr);
            $oldExSec = ($oldExSec * $extraHoursData->xtype * -1);

            $setData = [];
            $setData['tableName'] = "alog_summary";
            $setData['where']['attendance_date'] = $extraHoursData->attendance_date;
            $setData['where']['emp_id'] = $extraHoursData->emp_id;
            $setData['set']['ex_mins'] = 'ex_mins, + '.$oldExSec;
            $this->setValue($setData);
        endif;

        $result = $this->store($this->empAttendance,$data,'Extra Hours');

        $exHr = str_pad($data['ex_hours'],2,"0",STR_PAD_LEFT).":".str_pad($data['ex_mins'],2,"0",STR_PAD_LEFT);
        $exSec = timeToSeconds($exHr);
        $exSec = ($exSec * $data['xtype']);

        $setData = [];
        $setData['tableName'] = "alog_summary";
        $setData['where']['attendance_date'] = $data['attendance_date'];
        $setData['where']['emp_id'] = $data['emp_id'];
        $setData['set']['ex_mins'] = 'ex_mins, + '.$exSec;
        $this->setValue($setData);

        return $result;
    }

    public function delete($id){
        $extraHoursData = $this->getExtraHours($id);
        $oldExHr = str_pad($extraHoursData->ex_hours,2,"0",STR_PAD_LEFT).":".str_pad($extraHoursData->ex_mins,2,"0",STR_PAD_LEFT);
        $oldExSec = timeToSeconds($oldExHr);
        $oldExSec = ($oldExSec * $extraHoursData->xtype * -1);

        $setData = [];
        $setData['tableName'] = "alog_summary";
        $setData['where']['attendance_date'] = $extraHoursData->attendance_date;
        $setData['where']['emp_id'] = $extraHoursData->emp_id;
        $setData['set']['ex_mins'] = 'ex_mins, + '.$oldExSec;
        $this->setValue($setData);

        return $this->trash($this->empAttendance,['id'=>$id],'Extra Hours');
    }
}
?>