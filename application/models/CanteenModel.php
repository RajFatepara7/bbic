<?php
class CanteenModel extends MasterModel{
    
    private $canteen_trans = "canteen_trans";
    
    public function getMealCount($postData){
        $queryData['tableName']=$this->canteen_trans;
        $queryData['select'] = 'SUM(CASE WHEN trans_type = 1 THEN no_person ELSE 0 END) AS lunch_count,SUM(CASE WHEN trans_type = 2 THEN no_person ELSE 0 END) AS dinner_count';
        $queryData['customWhere'][] = "DATE(canteen_trans.created_at) BETWEEN '".$postData['from_date']."' AND '".$postData['to_date']."'";
        return $this->row($queryData);
	}

    public function getMealCountMonthly(){
        $queryData['tableName']=$this->canteen_trans;
        $queryData['select'] = 'SUM(CASE WHEN trans_type = 1 AND MONTH(created_at) = 1 THEN no_person ELSE 0 END) AS jan_lunch_count,
                                SUM(CASE WHEN trans_type = 2 AND MONTH(created_at) = 1 THEN no_person ELSE 0 END) AS jan_dinner_count,
                                SUM(CASE WHEN trans_type = 1 AND MONTH(created_at) = 2 THEN no_person ELSE 0 END) AS feb_lunch_count,
                                SUM(CASE WHEN trans_type = 2 AND MONTH(created_at) = 2 THEN no_person ELSE 0 END) AS feb_dinner_count,
                                SUM(CASE WHEN trans_type = 1 AND MONTH(created_at) = 3 THEN no_person ELSE 0 END) AS mar_lunch_count,
                                SUM(CASE WHEN trans_type = 2 AND MONTH(created_at) = 3 THEN no_person ELSE 0 END) AS mar_dinner_count,
                                SUM(CASE WHEN trans_type = 1 AND MONTH(created_at) = 4 THEN no_person ELSE 0 END) AS apr_lunch_count,
                                SUM(CASE WHEN trans_type = 2 AND MONTH(created_at) = 4 THEN no_person ELSE 0 END) AS apr_dinner_count,
                                SUM(CASE WHEN trans_type = 1 AND MONTH(created_at) = 5 THEN no_person ELSE 0 END) AS may_lunch_count,
                                SUM(CASE WHEN trans_type = 2 AND MONTH(created_at) = 5 THEN no_person ELSE 0 END) AS may_dinner_count,
                                SUM(CASE WHEN trans_type = 1 AND MONTH(created_at) = 6 THEN no_person ELSE 0 END) AS jun_lunch_count,
                                SUM(CASE WHEN trans_type = 2 AND MONTH(created_at) = 6 THEN no_person ELSE 0 END) AS jun_dinner_count,
                                SUM(CASE WHEN trans_type = 1 AND MONTH(created_at) = 7 THEN no_person ELSE 0 END) AS jul_lunch_count,
                                SUM(CASE WHEN trans_type = 2 AND MONTH(created_at) = 7 THEN no_person ELSE 0 END) AS jul_dinner_count,
                                SUM(CASE WHEN trans_type = 1 AND MONTH(created_at) = 8 THEN no_person ELSE 0 END) AS aug_lunch_count,
                                SUM(CASE WHEN trans_type = 2 AND MONTH(created_at) = 8 THEN no_person ELSE 0 END) AS aug_dinner_count,
                                SUM(CASE WHEN trans_type = 1 AND MONTH(created_at) = 9 THEN no_person ELSE 0 END) AS sep_lunch_count,
                                SUM(CASE WHEN trans_type = 2 AND MONTH(created_at) = 9 THEN no_person ELSE 0 END) AS sep_dinner_count,
                                SUM(CASE WHEN trans_type = 1 AND MONTH(created_at) = 10 THEN no_person ELSE 0 END) AS oct_lunch_count,
                                SUM(CASE WHEN trans_type = 2 AND MONTH(created_at) = 10 THEN no_person ELSE 0 END) AS oct_dinner_count,
                                SUM(CASE WHEN trans_type = 1 AND MONTH(created_at) = 11 THEN no_person ELSE 0 END) AS nov_lunch_count,
                                SUM(CASE WHEN trans_type = 2 AND MONTH(created_at) = 11 THEN no_person ELSE 0 END) AS nov_dinner_count,
                                SUM(CASE WHEN trans_type = 1 AND MONTH(created_at) = 12 THEN no_person ELSE 0 END) AS dec_lunch_count,
                                SUM(CASE WHEN trans_type = 2 AND MONTH(created_at) = 12 THEN no_person ELSE 0 END) AS dec_dinner_count';
        $queryData['where']['YEAR(created_at)'] = date("Y");
        return $this->row($queryData);
	}
	
}
?>