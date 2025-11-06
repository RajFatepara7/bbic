<?php
class QualityReport extends MY_Controller
{
    private $qc_report_page = "report/qc_report/index";
    private $batch_tracability = "report/qc_report/batch_tracability";
    private $batch_history = "report/qc_report/batch_history";
	private $supplier_rating = "report/qc_report/supplier_rating";
	private $vendor_rating = "report/qc_report/vendor_rating";
	private $measuring_thread = "report/qc_report/measuring_thread";
	private $measuring_instrument = "report/qc_report/measuring_instrument";

    public function __construct(){
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "Quality Report";
		$this->data['headData']->controller = "reports/qualityReport";
		$this->data['floatingMenu'] = '';//$this->load->view('report/qc_report/floating_menu',[],true);
		$this->data['refTypes'] = array('','GRN','Purchase Invoice','Material Issue','Delivery Challan','Sales Invoice','Manual Manage Stock','Production Finish','Visual Inspection','Store Transfer','Return Stock From Production');
	}
	
	public function index(){
		$this->data['pageHeader'] = 'QUALITY REPORT';
        $this->load->view($this->qc_report_page,$this->data);
    }

	/* Batch History */
	public function batchHistory(){
        $this->data['pageHeader'] = 'BATCH WISE HISTORY REPORT';
		$this->data['batchData'] = $this->qualityReports->getBatchNoListForHistory();
        $this->load->view($this->batch_history,$this->data);
    }

	public function getBatchHistory(){
        $data = $this->input->post();
        $batchTracData = $this->qualityReports->getBatchHistory($data);
		$tbodyData=""; $tfootData="";$i=1;$stockQty=0;
		foreach($batchTracData as $row):
			$refType = ($row->ref_type > 0)?$this->data['refTypes'][$row->ref_type] : "General Issue";
			$tbodyData .= '<tr>
				<td class="text-center">'.$i++.'</td>
				<td>'.formatDate($row->ref_date).'</td>
                <td>'.$row->ref_no.'</td>
				<td>'.$refType.'</td>
				<td>'.$row->item_name.'</td>
				<td>'.(($row->trans_type == 1)?floatVal($row->qty):"").'</td>
				<td>'.(($row->trans_type == 2)?abs(floatVal($row->qty)):"").'</td>';
			$tbodyData .='</tr>';
			$stockQty += floatVal($row->qty);
		endforeach;
		$tfootData .= '<tr class="thead-info">
					<th colspan="5" style="text-align:right !important;">Current Stock</th>
					<th colspan="2">'.round($stockQty,2).'</th>
					</tr>';
		$this->printJson(['status'=>1,"tbodyData"=>$tbodyData,"tfootData"=>$tfootData]);
	}

	/* Batch Tracability Report */
	public function batchTracability(){
        $this->data['pageHeader'] = 'BATCH TRACABILITY REPORT';
		$this->data['batchData'] = $this->qualityReports->getBatchList();
        $this->load->view($this->batch_tracability,$this->data);
    }

	public function getBatchItemList(){
		$data = $this->input->post();
		$itemData = $this->qualityReports->getBatchItemList($data['batch_no']);
		$itemList="<option value=''>Select Item</option>";
		foreach($itemData as $row):
			$itemList.='<option value="'.$row->item_id.'">'.$row->item_name.'</option>';
		endforeach;
		$this->printJson(['status'=>1,"itemList"=>$itemList]);
	}

	public function getBatchTracability(){
        $data = $this->input->post();
        $batchTracData = $this->qualityReports->getBatchTracability($data);
		$tbodyData=""; $tfootData="";$i=1;$stockQty=0;
		foreach($batchTracData as $row):
			$refType = ($row->ref_type > 0)?$this->data['refTypes'][$row->ref_type] : "General Issue";
			$reference="Purchase Material Arrived";
			if($row->ref_type==3)
			{
				$refData = $this->qualityReports->getMIfgName($row->ref_id);
				if(!empty($refData)){ $reference = $refData->item_name.' ('.$refData->job_prefix.$refData->job_no.')'; } 
				else { $reference = "General Issue"; }
			}
			if($row->ref_type==10)
			{
				$returnData = $this->qualityReports->getReturnfgName($row->ref_id);
				$reference = $returnData->item_name.' ('.$returnData->job_prefix.$returnData->job_no.')';
			}
			$tbodyData .= '<tr>
				<td class="text-center">'.$i++.'</td>
				<td>'.formatDate($row->ref_date).'</td>
                <td>'.$row->ref_no.'</td>
				<td>'.$refType.'</td>
				<td>'.$reference.'</td>
				<td>'.(($row->trans_type == 1)?floatVal($row->qty):"").'</td>
				<td>'.(($row->trans_type == 2)?abs(floatVal($row->qty)):"").'</td>';
			$tbodyData .='</tr>';
			$stockQty += floatVal($row->qty);
		endforeach;
		$tfootData .= '<tr class="thead-info">
					<th colspan="5" style="text-align:right !important;">Current Stock</th>
					<th colspan="2">'.round($stockQty,2).'</th>
					</tr>';
		$this->printJson(['status'=>1,"tbodyData"=>$tbodyData,"tfootData"=>$tfootData]);
	}

	/* Supplier Rating Report */
	public function supplierRating(){
        $this->data['pageHeader'] = 'SUPPLIER RATING REPORT';
		$this->data['supplierData'] = $this->party->getSupplierList();
        $this->load->view($this->supplier_rating,$this->data);
    }

	public function getSupplierRating(){
		$data = $this->input->post();
		$errorMessage = array();

		if($data['to_date'] < $data['from_date'])
			$errorMessage['to_date'] = "Invalid date.";

		$supplierItems = $this->qualityReports->getSupplierRatingItems($data);

		$tbodyData=""; $tfootData="";$i=1; 

		foreach($supplierItems as $items):
			$data['item_id']=$items->id;
			$qtyData = $this->qualityReports->getInspectedMaterialGBJ($data);
						
			$supplierData = $this->qualityReports->getSupplierRating($data);
			$qty=0; $t1=0; $t2=0; $t3=0; $remark="";$wdate ="";

			foreach($supplierData as $row):
				$qty+= $row->qty;
				$wdate = date('Y-m-d',strtotime("+7 day", strtotime($row->delivery_date)));
				
				if($row->grn_date <= $row->delivery_date){$t1 += $row->qty;}
				elseif($row->grn_date <= $wdate){$t2 += $row->qty;}
				else{$t3 += $row->qty;}
				
				$remark=$row->remark;
			endforeach;

				$tbodyData .= '<tr>
					<td class="text-center">'.$i++.'</td>
					<td>'.$items->item_name.'</td>
					<td>'.$qty.'</td>
					<td>'.$qtyData->insQty.'</td>
					<td>'.$qtyData->aQty.'</td>
					<td>'.$qtyData->udQty.'</td>
					<td>'.$qtyData->rQty.'</td>
					<td>'.$t1.'</td>
					<td>'.$t2.'</td>
					<td>'.$t3.'</td>
					<td></td>
					<td>'.$remark.'</td>';
				$tbodyData .='</tr>';
		endforeach;

		if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
			$this->printJson(['status'=>1,"tbodyData"=>$tbodyData,"tfootData"=>$tfootData]);
		endif;
	}

	/* Vendor Rating report  */
	public function vendorRating(){
		$this->data['pageHeader'] = 'VENDOR RATING REPORT';
		$this->data['vendorData'] = $this->party->getVendorList();
        $this->load->view($this->vendor_rating,$this->data);
	}

    /* Measuring Thread Data */
	public function measuringThread(){
		$this->data['pageHeader'] = ' MEASURING GAUGES REPORT';
        $this->load->view($this->measuring_thread,$this->data);
	}

	/* Measuring Instrument Data */
	public function measuringInstrument(){
		$this->data['pageHeader'] = ' MEASURING INSTRUMENTS/EQUIPMENTS REPORT';
		$this->load->view($this->measuring_instrument,$this->data);
	}

	/* Measuring Thread and Instrument Data */
	/* Updated By :- Sweta @29-03-2024 */
	public function getMeasuringThreadData(){
		$data = $this->input->post();
		$tbody = ""; $i=1;
		$threadData = $this->qualityReports->getMeasuringDevice($data);
		if(!empty($threadData)):
		foreach($threadData as $row):
			$lcd = (!empty($row->last_cal_date)) ? date('d-m-Y',strtotime($row->last_cal_date)) : '';
			$ncd = (!empty($row->next_cal_date)) ? date('d-m-Y',strtotime($row->next_cal_date)) : '';
			if(!empty($ncd) AND (strtotime($ncd) <= strtotime(date('d-m-Y')))){$ncd = '<strong class="text-danger">'.$ncd.'</strong>';}

			$tbody .= '<tr>
				<td>'.$i++.'</td>
				<td>'.$row->item_name.'</td>
				<td>'.(!empty($row->instrument_range)?$row->instrument_range:$row->size).'</td>
				<td>'.$row->category_name.'</td>
				<td>'.$row->least_count.'</td>
				<td>'.$row->make_brand.'</td>
				<td>'.$row->item_code.'</td>
				<td>'.$row->location_name.'</td>
				<td>'.$row->cal_certi_no.'</td>
				<td>'.$row->permissible_error.'</td>
				<td>'.$lcd.'</td>
				<td>'.$ncd.'</td>
				<td></td>
				<td>'.$row->cal_agency_name.'</td>
				<td></td>
			</tr>';
		endforeach;	
			$this->printJson(['status'=>1,'tbody'=>$tbody]);
		endif;
	}
}
?>