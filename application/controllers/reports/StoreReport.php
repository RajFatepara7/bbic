<?php
class StoreReport extends MY_Controller
{
    private $indexPage = "report/store_report/index";
    private $issue_register = "report/store_report/issue_register";
    private $stock_register = "report/store_report/stock_register";
    private $inventory_monitor = "report/store_report/inventory_monitor";
    private $consumable_report = "report/store_report/consumable_report";
    private $fgstock_report = "report/store_report/fgstock_report";
    private $item_history = "report/store_report/item_history";

    public function __construct(){
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "Store Report";
		$this->data['headData']->controller = "reports/storeReport";
		$this->data['floatingMenu'] = '';//$this->load->view('report/store_report/floating_menu',[],true);
        $this->data['refTypes'] = [1=>'GRN', 2=>'Purchase Invoice', 3=>'Material Issue', 4=>'Delivery Challan', 5=>'Sales Invoice', 6=>'Manual Manage Stock', 7=>' Production Finish', 8 =>' Visual Inspection', 9 =>' Store Transfer', 10=>'Return Stock From Production', 11=>'In Challan', 12=>'Out Challan', 13=>'Job card Scrape', 14 =>'Final Inspection', 15 =>' Packing Area' , 16 =>' Req. Material Issue' , 17 =>' Req. Material Return', 18 =>' JW OUT' , 19 =>' JW IN ', 20=>'Move to Allocation RM Store' , 21=>' Move To Received RM Store' , 22=>' Move To Ready For FI', 23 =>' Return Insp. Material', 24 =>' Production Material move to hold Area',25 =>' Move To PDI Store',26 =>' Stock Minus From First Box', 27 =>' Stock Minus From Packing Lot',28 =>' Stock Plus in Ready to dispatch store from first box',29 =>' Stock Plus in Ready to dispatch store from Pending packing lot',30 =>' Store form pending packing to packing,31 - Regrinding Challan',32 => 'Receive Regrinding Challan',33 => 'Regrinding Item Conversion', 34 =>'CFT Rejection Scrap', 35 =>' Foundry Inward', 36 =>' FG Stock Transaction', 37 =>' NPD Jobcard'];

	}
	
	public function index(){
		$this->data['pageHeader'] = 'STORE REPORT';
        $this->load->view($this->indexPage,$this->data);
    }
    
    public function stockDetails(){
        $this->db->where('type',1);       
        $this->db->order_by('inv_date,received_no',"ASC");
        $stockData = $this->db->get("temp_stock")->result();
        $this->data['stockData'] = $stockData;
        $this->load->view('stock_details',$this->data);
    }

    public function billDetails(){
        $this->db->where('type',2);       
        $this->db->order_by('inv_date,number',"ASC");
        $stockData = $this->db->get("temp_stock")->result();
        $this->data['stockData'] = $stockData;
        $this->data['reportType'] = 2;
        $this->load->view('dispatch_detail',$this->data);
    }

    public function batchDetails(){  
        $this->db->select("temp_dispatch.*,temp_dispatch.bill_date as inv_date");   
        $this->db->order_by('bill_date,number',"ASC");
        $stockData = $this->db->get("temp_dispatch")->result();
        $this->data['stockData'] = $stockData;
        $this->data['reportType'] = 3;
        $this->load->view('dispatch_detail',$this->data);
    }
 
    /* ISSUE REGISTER (CONSUMABLE) REPORT */
    public function issueRegister(){
        $this->data['pageHeader'] = 'ISSUE REGISTER (CONSUMABLE) REPORT';
        $this->load->view($this->issue_register,$this->data);
    }

    public function getIssueRegister(){
        $data = $this->input->post();
        $errorMessage = array();
		if($data['to_date'] < $data['from_date'])
			$errorMessage['toDate'] = "Invalid date.";

        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $issueData = $this->storeReportModel->getIssueRegister($data);
            $tbody="";$i=1;
            foreach($issueData as $row):
                //$issueItemPrice = $this->storeReportModel->getIssueItemPrice($row->dispatch_id);
                //$total = (floatVal($row->qty) * floatval($issueItemPrice->itemprice));
                $tbody .= '<tr>
                    <td>'.$i++.'</td>
                    <td>'.formatDate($row->ref_date).'</td>
                    <td>'.$row->item_name.'</td>
                    <td>'.abs($row->qty).'</td>
                    <td>'.$row->collected_by.'</td>
                    <td>'.$row->remark.'</td>
                    <td></td>
                    <td></td>
                </tr>';/* '.floatval($issueItemPrice->itemprice).' '.$total.' */
            endforeach;
            $this->printJson(['status'=>1, 'tbody'=>$tbody]);
        endif;
    }

    /* STOCK REGISTER (CONSUMABLE) REPORT */
    public function stockRegister(){
        $this->data['pageHeader'] = 'STOCK REGISTER (CONSUMABLE) REPORT';
        $this->load->view($this->stock_register,$this->data);
    }

    public function getStockRegister(){
        $data = $this->input->post();
        $errorMessage = array();
		if($data['to_date'] < $data['from_date'])
			$errorMessage['toDate'] = "Invalid date.";

        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $itemData = $this->storeReportModel->getConsumable();
            $tbody="";$i=1;$receiptQty=0;$issuedQty=0;
            foreach($itemData as $row):
                $data['item_id'] = $row->id;
                $receiptQty = $this->storeReportModel->getStockReceiptQty($data)->rqty;
                $issuedQty = $this->storeReportModel->getStockIssuedQty($data)->iqty;
                $balanceQty = floatVal($receiptQty) - abs(floatVal($issuedQty));
                $tbody .= '<tr>
                    <td>'.$i++.'</td>
                    <td>'.$row->item_name.'</td>
                    <td>'.floatVal($receiptQty).'</td>
                    <td>'.abs(floatVal($issuedQty)).'</td>
                    <td>'.floatVal($balanceQty).'</td>
                    <td></td>
                </tr>';
            endforeach;
            $this->printJson(['status'=>1, 'tbody'=>$tbody]);
        endif;
    }

    /* INVENTORY MONITORING REPORT */
    public function inventoryMonitor(){
        $this->data['pageHeader'] = 'INVENTORY MONITORING REPORT';
        $this->data['itemGroup'] = $this->storeReportModel->getItemGroup();
        $this->load->view($this->inventory_monitor,$this->data);
    }

    public function getInventoryMonitor(){
        $data = $this->input->post();
        $errorMessage = array();
		if($data['to_date'] < $data['from_date'])
			$errorMessage['toDate'] = "Invalid date.";

        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            // $rawMaterialData = $this->storeReportModel->getRawMaterialReport();
            $itemData = $this->storeReportModel->getItemsByGroup($data);
            $tbody="";$i=1;$opningStock=0;$closingStock=0;$monthlyInward=0;$monthlyCons=0;$inventory=0;$amount=0;$total=0;$totalInventory=0;$totalValue=0;$totalUP=0;
            foreach($itemData as $row):
                $data['item_id'] = $row->id;
                $opningStock = $this->storeReportModel->getOpningStockQty($data)->osqty;
                $monthlyInward = $this->storeReportModel->getStockReceiptQty($data)->rqty;
                $monthlyCons = abs($this->storeReportModel->getStockIssuedQty($data)->iqty);
                if($data['item_type'] == 1):
                    $untPrice = $this->item->getItemBySelect($data['item_id'],'price')->price;
                else:
                    $amount = $this->storeReportModel->getItemPrice($data)->amount;
                    $untPrice = ($monthlyInward > 0)?round(($amount / $monthlyInward), 2):0;
                endif;
                $closingStock = ($opningStock + ($monthlyInward - $monthlyCons));
                $inventory = ($closingStock - $row->min_qty);
                
                $total = round(($inventory * $untPrice), 2);
                $tbody .= '<tr>
                    <td>'.$i++.'</td>
                    <td>'.$row->item_name.'</td>
                    <td>'.$row->size.'</td>
                    <td>'.floatVal($opningStock).'</td>
                    <td>'.floatVal(round($monthlyInward,2)).'</td>
                    <td>'.floatVal(round($closingStock,2)).'</td>
                    <td>'.floatVal(round($monthlyCons,2)).'</td>
                    <td>'.floatVal($row->min_qty).'</td>
                    <td>'.floatVal($row->max_qty).'</td>
                    <td>'.floatVal(round($inventory,2)).'</td>
                    <td>'.sprintf('%0.2f',$untPrice).'</td>
                    <td>'.sprintf('%0.2f',$total).'</td>
                </tr>';
                $totalInventory += round($inventory,2);
                $totalValue += $total;
            endforeach;
            $totalUP = round(($totalValue / $totalInventory),2);
            $this->printJson(['status'=>1, 'tbody'=>$tbody, 'totalInventory'=>sprintf('%0.2f',$totalInventory), 'totalUP'=>sprintf('%0.2f',$totalUP), 'totalValue'=>sprintf('%0.2f',$totalValue)]);
        endif;
    }

    /* Consumable Report */
    public function consumableReport(){
        $this->data['pageHeader'] = 'CONSUMABLES REPORT';
        $this->data['consumableData'] = $this->storeReportModel->getConsumable();
        $this->load->view($this->consumable_report,$this->data);
    }

    /* Stock Statement finish producct */
    public function fgStockReport(){
        $this->data['pageHeader'] = 'STOCK STATEMENT REPORT';
        $this->load->view($this->fgstock_report,$this->data);
    }

    public function getFgStockReport(){
        $data = $this->input->post();
        $errorMessage = array();
		if($data['to_date'] < $data['from_date'])
			$errorMessage['toDate'] = "Invalid date.";

        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $fgData = $this->storeReportModel->getFinishProduct();
            $tbody="";$i=1;
            foreach($fgData as $row):
                $data['item_id'] = $row->id;
                $cqty = $this->storeReportModel->getClosingStockQty($data)->csqty;
                $tbody .= '<tr>
                    <td>'.$i++.'</td>
                    <td>'.$row->item_code.'</td>
                    <td>'.$row->item_name.'</td>
                    <td>'.$row->party_name.'</td>
                    <td>'.$row->drawing_no.'</td>
                    <td>'.$row->rev_no.'</td>
                    <td>'.abs($cqty).'</td>
                </tr>';
            endforeach;
            $this->printJson(['status'=>1, 'tbody'=>$tbody]);
        endif;
    }
    
     /* ITEM HISTORY Report */
    public function itemHistory(){
        $this->data['pageHeader'] = 'ITEM HISTORY REPORT';
        $this->data['itemTypeData'] = $this->item->getItemGroup();
        $this->load->view($this->item_history, $this->data);
    }

    public function getItemList(){
        $item_type = $this->input->post('item_type');
        $itemData = $this->item->getItemList($item_type);

        $item="";
        $item.='<option value="">Select Item</option>';
        foreach($itemData as $row):

            $item.= '<option value="'.$row->id.'"> '.((!empty($row->item_code)) ? "[".$row->item_code."] ".$row->item_name : $row->item_name).'</option>';
        endforeach;
        $this->printJson(['status' => 1, 'itemData' => $item]);
    }

    public function getItemHistory(){
        $item_id = $this->input->post('item_id');
        $item_type = $this->input->post('item_type');

        $itemData = $this->storeReportModel->getItemHistory($item_id,$item_type);

        $i=1; $tbody =""; $tfoot=""; $credit=0;$debit=0; $tcredit=0;$tdebit=0; $tbalance=0;
        foreach($itemData as $row):
            $credit=0;$debit=0;
            
            $row->ref_no = (empty($row->ref_no) && $row->ref_type >= 0)? $this->data['refTypes'][$row->ref_type] : $row->ref_no;
            $row->ref_no = (empty($row->ref_no)) ? "Opening Stock" : $row->ref_no;
            
            $transType = "";
            if($row->trans_type == 1){ 
                $credit = abs($row->qty);
                //$tbalance +=abs($row->qty); 
                $transType = 'Inward To '.$row->location; 
            } else { 
                $debit = abs($row->qty);
                //$tbalance -=abs($row->qty); 
                $transType = 'Out from '.$row->location;
            }
            $tbalance += $row->qty;
            
            if($transType == 'Material Issue'){$row->ref_no = $row->batch_no;}

            $tbody .= '<tr>
                <td>' . $i++ . '</td>
                <td>'.((!empty($row->item_code)) ? "[".$row->item_code."] ".$row->item_name : $row->item_name).'</td>
                <td>'.$transType.'</td>
                <td>'.$row->ref_no.'</td>
                <td>'.formatDate($row->created_at).'</td>
                <td>'.$credit.'</td>
                <td>'.$debit.'</td>
                <td>'.$tbalance.'</td>
            </tr>';
            $tcredit += $credit; $tdebit += $debit; 
        endforeach;
        $tfoot .= '<tr class="thead-info">
                <th colspan="5" class="text-right">Total</th>
                <th>' .floatVal($tcredit). '</th>
                <th>' .floatVal($tdebit). '</th>
                <th>' .floatVal($tbalance). '</th>
            </tr>';

        $this->printJson(['status' => 1, 'tbody' => $tbody, 'tfoot' => $tfoot]);

    }
}
?>