<?php
class DashboardModel extends MasterModel{
    
    public function getDashboardPermissions(){
        $data['tableName'] = "dashboard_permission";
        $data['select'] = 'GROUP_CONCAT(dashboard_permission.sys_class) AS widget_class';
        $data['where']['dashboard_permission.emp_id'] = $this->loginId;
        $data['where']['dashboard_permission.is_read'] = 1;
        $result = $this->row($data);
        return $result;
    }
    
    public function getDuePurchaseData(){
        $data['tableName'] = "purchase_order_trans";
        $data['select'] = "purchase_order_trans.*,purchase_order_master.po_no,purchase_order_master.po_prefix,purchase_order_master.po_date,purchase_order_master.party_id ,party_master.party_name,item_master.item_name";
        $data['leftJoin']['purchase_order_master'] = "purchase_order_master.id = purchase_order_trans.order_id";
        $data['leftJoin']['party_master'] = "purchase_order_master.party_id = party_master.id";
        $data['leftJoin']['item_master'] = "item_master.id = purchase_order_trans.item_id";
        $data['where']['purchase_order_trans.delivery_date <= '] = date("Y-m-d");
        $data['where']['purchase_order_trans.order_status'] = 0;
        $data['where']['purchase_order_master.order_status'] = 0;
        $data['where']['purchase_order_trans.order_type'] = 0;
        $data['customWhere'][] = '(purchase_order_trans.qty - purchase_order_trans.rec_qty) > 0';
        return $this->rows($data);
    }
}
?>