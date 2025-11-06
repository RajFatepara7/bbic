<?php
class PurchaseReport extends MY_Controller
{
    private $indexPage = "report/purchase_report/index";
    private $raw_material = "report/purchase_report/raw_material";
    private $purchase_monitoring = "report/purchase_report/purchase_monitoring";  
    private $purchase_analysis = "report/purchase_report/purchase_analysis";
    private $purchase_inward = "report/purchase_report/purchase_inward";

    public function __construct(){
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "Purchase Report";
		$this->data['headData']->controller = "reports/purchaseReport";
		$this->data['floatingMenu'] = '';//$this->load->view('report/purchase_report/floating_menu',[],true);
	}
	
	public function index(){
		$this->data['pageHeader'] = 'PURCHASE REPORT';
        $this->load->view($this->indexPage,$this->data);
    }

    /* RawMaterial Report */
	public function rawMaterialReport(){
        $this->data['pageHeader'] = 'RAW MATERIAL REPORT';
        $this->data['rawMaterialData'] = $this->storeReportModel->getrawMaterialReport();
        $this->load->view($this->raw_material,$this->data);
    }

    /* Purchase Monitoring Report */
    public function purchaseMonitoring(){
        $this->data['pageHeader'] = 'PURCHASE MONITORING REGISTER REPORT';
        $this->data['itemTypeData'] = $this->item->getItemGroup();
        $this->data['supplierData'] = $this->party->getSupplierList();
        $this->load->view($this->purchase_monitoring,$this->data);
    }

    public function getPurchaseMonitoring(){
        $data = $this->input->post();
        $errorMessage = array();
		if($data['to_date'] < $data['from_date'])
			$errorMessage['toDate'] = "Invalid date.";

        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $purchaseData = $this->purchaseReport->getPurchaseMonitoring($data);
            $tbody="";$i=1;
            $blankInTd='<td>-</td><td>-</td><td>-</td><td>-</td><td>-</td><td>-</td><td>-</td><td>-</td>';
            foreach($purchaseData as $row):
				$data['item_id'] = $row->item_id; $data['grn_trans_id'] = $row->id;
				$receiptData = $this->purchaseReport->getPurchaseReceipt($data);
				$receiptCount = count($receiptData);
				$rspn = 1;
				$balanceQty = floatval($row->qty);
				
				$tbody .= '<tr>
					<td class="text-center" rowspan="'.$rspn.'">'.$i++.'</td>
					<td rowspan="'.$rspn.'">'.($row->po_prefix.$row->po_no).'</td>
					<td rowspan="'.$rspn.'">'.formatDate($row->po_date).'</td>
					<td rowspan="'.$rspn.'">'.$row->party_name.'</td>
					<td rowspan="'.$rspn.'">'.(!empty($row->full_name)?$row->full_name:$row->item_name).'</td>
					<td rowspan="'.$rspn.'">'.floatval($row->qty).'</td>
					<td rowspan="'.$rspn.'">'.round($row->price,2).'</td>
					<td rowspan="'.$rspn.'">'.formatDate($row->delivery_date).'</td>';
					if($receiptCount > 0):
						$j=1;
						foreach($receiptData as $recRow):
							$balanceQty -= floatval($recRow->qty);
							
							//$invQty = $recRow->qty - $recRow->pinv_qty;
							//$invStatus = ($invQty > 0)? '<span class="text-danger" datatip="Invoice Pending">'.$gi_no.'</span>' : '<span class="text-success" datatip="Invoice Done">'.$gi_no.'</span>' ;
				
							$totalAmt = $recRow->qty * $row->price;
							
							$ge_no = (!empty($recRow->ge_no))?$recRow->ge_prefix.sprintf("%04d",$recRow->ge_no):'';
							$gi_no = (!empty($recRow->trans_no))?$recRow->trans_prefix.sprintf("%04d",$recRow->trans_no):'';
							
							$tbody.='<td>'.formatDate($recRow->trans_date).'</td>
										<td>'.$ge_no.'</td>
										<td>'.$gi_no.'</td>
										<td>'.$recRow->gedoc_no.'</td>
										<td>'.$recRow->geinv_no.'</td>
										<td>'.floatval($recRow->qty).'</td>
										<td>'.$balanceQty.'</td>
										<td>'.floatval($row->price).'</td>
										<td>'.floatval($totalAmt).'</td>';
							if($j != $receiptCount){$tbody.='</tr><tr>'.$blankInTd; }
							$j++;
						endforeach;
					else:
						$tbody.='<td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td> <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td> <td>&nbsp;</td>';
					endif;
				$tbody.='</tr>';
            endforeach;
            $this->printJson(['status'=>1, 'tbody'=>$tbody]);
        endif;
    }
    
    /* Purchase Analysis Report */
    public function purchaseAnalysis(){
        $this->data['pageHeader'] = 'PURCHASE ANALYSIS REPORT';
        $this->data['partyData'] = $this->party->getSupplierList();
        $this->data['itemTypeData'] = $this->item->getItemGroup();
        $this->load->view($this->purchase_analysis,$this->data);
    }
    
    public function getItemList(){
        $itemData = $this->item->getItemList($this->input->post('item_type'));
        $item ='<option value="">Select ALL</option>';
        foreach($itemData as $row):
            $item_name = (!empty($row->item_code))? '['.$row->item_code.'] '.$row->item_name : $row->item_name;
            $item.= '<option value="'.$row->id.'">'.$item_name.'</option>';
        endforeach;
        $this->printJson(['status' => 1, 'itemData' => $item]);
    }
    
    public function getPurchaseAnalysis(){
        $data = $this->input->post();
        $errorMessage = array();

        if($data['to_date'] < $data['from_date'])
            $errorMessage['toDate'] = "Invalid date.";

        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $purchaseData = $this->purchaseReport->getPurchaseAnalysis($data);
            $tbody="";$i=1;
            foreach($purchaseData as $row):
                $pq = $row->qty - $row->rec_qty;    
                $row->pending_qty = ($pq >=0 ) ? $pq : 0;

                    $data['item_id'] = $row->item_id;
                    $tbody .= '<tr>
                        <td class="text-center">'.$i++.'</td>
                        <td>'.getPrefixNumber($row->po_prefix,$row->po_no).'</td>
                        <td>'.formatDate($row->po_date).'</td>
                        <td>'.$row->party_name.'</td>
                        <td>'.$row->item_name.'</td>
                        <td>'.$row->price.'</td>
                        <td>'.round($row->qty,2).'</td>
                        <td>'.round($row->rec_qty,2).'</td>
                        <td>'.round($row->pending_qty,2).'</td>
                        <td>'.formatDate($row->delivery_date).'</td>';
                        $tbody.='</tr>';
            endforeach;
            $this->printJson(['status'=>1, 'tbody'=>$tbody]);
        endif;
    }

    /* Purchase Inward Report */
    public function purchaseInward(){
        $this->data['pageHeader'] = 'PURCHASE INWARD REPORT';
        $this->data['itemTypeData'] = $this->item->getItemGroup();
        $this->load->view($this->purchase_inward,$this->data);
    }

    public function getPurchaseInward(){
        $data = $this->input->post();
        $inwardData = $this->purchaseReport->getPurchaseInward($data);
        $i=1; $tbody=''; $totalAmt=0; $poNo=''; $tfoot = ''; $totalQty=0; $totalItemPrice=0; $total=0;
        if(!empty($inwardData)){
            foreach($inwardData as $row):
                $totalAmt = ($row->qty * $row->rate);
                if(!empty($row->po_prefix) && !empty($row->po_no)){
                    $poNo = getPrefixNumber($row->po_prefix,$row->po_no);
                }
                $tbody .= '<tr>
                    <td>'.$i++.'</td>
                    <td>'.$row->trans_prefix.sprintf("%04d",$row->trans_no).'</td>
                    <td>'.formatDate($row->trans_date).'</td>
                    <td>'.$poNo.'</td>
                    <td>'.formatDate($row->po_date).'</td>
                    <td>'.$row->party_name.'</td>
                    <td>'.$row->item_name.'</td>
                    <td>'.$row->qty.'</td>
                    <td>'.$row->rate.'</td>
                    <td>'.$totalAmt.'</td>
                </tr>';
                $totalQty += $row->qty; $totalItemPrice += $row->rate; $total += $totalAmt;
            endforeach;
        } 
        $tfoot = '<tr>
                <th colspan="7">Total</th>
                <th>'.(!empty($totalQty) ? round($totalQty) : '').'</th>
                <th>'.(!empty($totalItemPrice) ? round($totalItemPrice, 2) : '').'</th>
                <th>'.(!empty($total) ? round($total, 2) : '').'</th>
            </tr>';
        $this->printJson(['status'=>1, 'tbody'=>$tbody, 'tfoot'=>$tfoot]);
    }
}
?>