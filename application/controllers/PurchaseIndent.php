<?php
class PurchaseIndent extends MY_Controller
{
    private $indexPage = "purchase_indent/index";
    private $form = "purchase_indent/form";
    private $packingIndent = "purchase_indent/packing_index";

    public function __construct()
    {
        parent::__construct();
        $this->isLoggedin();
        $this->data['headData']->pageTitle = "PurchaseIndent";
        $this->data['headData']->controller = "purchaseIndent";
        $this->data['headData']->pageUrl = "purchaseIndent";
    }

    public function index()
    {
        $this->data['tableHeader'] = getPurchaseDtHeader($this->data['headData']->controller);
        $this->load->view($this->indexPage, $this->data);
    }

    public function getDTRows($status = 2)
    {
        $data = $this->input->post();
        $data['status'] = $status;
        $result = $this->purchaseIndent->getDTRows($data);
        $sendData = array();
        $i = 1;
        $count = 0;
        foreach ($result['data'] as $row) :
            $row->sr_no = $i++;
            $qtyArray = (!empty($row->schedule_qty)) ? explode(",", $row->schedule_qty) : '';
            $dateArray = (!empty($row->schedule_date)) ? explode(",", $row->schedule_date) : '';

            $qtyStr = "";
            if (!empty($qtyArray)) :
                for ($j = 0; $j < count($qtyArray); $j++) :
                    if ($j != 0) {
                        $qtyStr .= ", ";
                    }
                    $qtyStr .= $qtyArray[$j] . '[' . $dateArray[$j] . ']';
                endfor;
            endif;
            $row->sc_qty = $qtyStr;
            if ($row->order_status == 0) :
                $row->order_status_label = '<span class="badge badge-pill badge-danger m-1">Pending</span>';
            elseif ($row->order_status == 1) :
                $row->order_status_label = '<span class="badge badge-pill badge-success m-1">Complete</span>';
            elseif ($row->order_status == 2) :
                $row->order_status_label = '<span class="badge badge-pill badge-info m-1">Accepted</span>';
            elseif ($row->order_status == 3) :
                $row->order_status_label = '<span class="badge badge-pill badge-dark m-1">Reject</span>';
            endif;

            $sendData[] = getPurchaseIndentData($row);
        endforeach;
        $result['data'] = $sendData;
        $this->printJson($result);
    }

    public function approvePreq()
    {
        $data = $this->input->post();

        if (empty($data['id'])) :
            $this->printJson(['status' => 0, 'message' => 'Something went wrong...Please try again.']);
        else :
            $this->printJson($this->purchaseIndent->approvePreq($data)); // 14-02-2024
        endif;
    }

    public function closePreq()
    {
        $data = $this->input->post();

        if (empty($data['id'])) :
            $this->printJson(['status' => 0, 'message' => 'Something went wrong...Please try again.']);
        else :
            $this->printJson($this->purchaseIndent->closePreq($data)); // 14-02-2024
        endif;
    }

    /*  Created By : Avruti @7-12-2021 04:00 PM
        update by : 
        note : po
    */
    public function getPurchaseOrder()
    {
        $data = $this->input->post();
        $this->printJson($this->purchaseRequest->getPurchaseOrder());
    }

    // 14-02-2024
    public function edit()
    {
        $data = $this->input->post();
        $this->data['packing'] = 1;
        $this->data['itemTypeList'] = $this->itemCategory->mainCategoryList();
        $this->data['categoryList'] = $this->itemCategory->getCategoryList(9);
        $this->data['dataRow'] = $this->purchaseIndent->getPurchaseIndent($data['id']);
        $itemData = $this->item->getItem($this->data['dataRow']->req_item_id);
        $this->data['dataRow']->unit_id = $itemData->unit_id;
        $this->data['dataRow']->item_description = $itemData->description;
        $this->data['dataRow']->min_qty = $itemData->min_qty;
        $this->data['dataRow']->max_qty = $itemData->max_qty;
        $this->data['dataRow']->make_brand = $itemData->make_brand;
        $this->data['dataRow']->lead_time = $itemData->lead_time;
        $this->load->view($this->form, $this->data);
    }

    public function viewPurchaseReq()
    {
        $data = $this->input->post();
        $this->data['dataRow'] = $this->purchaseIndent->getPurchaseIndent($data['id']);
        $itemData = $this->item->getItem($this->data['dataRow']->req_item_id);
        $this->data['dataRow']->unit_id = $itemData->unit_id;
        $this->data['dataRow']->item_description = $itemData->description;
        $this->data['dataRow']->min_qty = $itemData->min_qty;
        $this->data['dataRow']->max_qty = $itemData->max_qty;
        $this->data['dataRow']->make_brand = $itemData->make_brand;
        $this->data['dataRow']->lead_time = $itemData->lead_time;
        $this->data['dataRow']->drawing_no = $itemData->drawing_no;
        $this->data['dataRow']->item_image = $itemData->item_image;
        $this->load->view("purchase_request/purchase_req_view", $this->data);
    }

    // 14-02-2024
    public function packingIndex()
    {
        $this->data['headData']->pageUrl = "purchaseIndent/packingIndex";
        $this->data['tableHeader'] = getPurchaseDtHeader("packingIndex"); 
        $this->load->view($this->packingIndent, $this->data);
    }

    public function getPackingIndentDTRows($status=0)
    {
        $data = $this->input->post(); $data['status'] = $status;
        $result = $this->purchaseIndent->getPackingIndentDTRows($data);
        $sendData = array();$i = 1;
        foreach ($result['data'] as $row) :
            $row->sr_no = $i++;
            $sendData[] = getPackingIndentData($row);
        endforeach;
        $result['data'] = $sendData;
        $this->printJson($result);
    }

    public function generateIndent()
    {
        $this->data['packing'] = 1;
        $this->data['itemTypeList'] = $this->itemCategory->mainCategoryList();
        $this->data['indentNo'] = $this->purchaseIndent->nextIndentNo();
        $this->load->view($this->form, $this->data);
    }

    public function save()
    {
        $data = $this->input->post();
        $errorMessage = array();

        if (empty($data['req_item_id']))
            $errorMessage['req_item_id'] = "Item Name is required.";

        if (empty($data['req_qty']))
            $errorMessage['req_qty'] = "Qty. is required.";
            
        if (!empty($errorMessage)) :
            $this->printJson(['status' => 0, 'message' => $errorMessage]);
        else :
            $data['approved_by'] = $this->loginId;
            $data['approved_at'] = date("Y-m-d H:i:s");
            $data['created_by']  = $this->session->userdata('loginId');
            
            unset($data['approve_type']);
            $this->printJson($this->purchaseIndent->save($data));
        endif;
    }

    public function delete()
    {
        $id = $this->input->post('id');
		if(empty($id)):
			$this->printJson(['status'=>0,'message'=>'Something went wrong...Please try again.']);
		else:
			$this->printJson($this->purchaseIndent->delete($id));
		endif;
    }
}
?>