<?php
class Pdi extends MY_Controller
{
    private $indexPage = "pdi/index";
    private $formPage = "pdi/form";


    public function __construct()
    {
        parent::__construct();
        $this->isLoggedin();
        $this->data['headData']->pageTitle = "PDI Report";
        $this->data['headData']->controller = "pdi";
    }

    public function index()
    {
        $this->data['tableHeader'] = getQualityDtHeader("pdi");
        $this->load->view($this->indexPage, $this->data);
    }

    public function getDTRows($status = 0)
    {
        $data = $this->input->post();
        $data['status'] = $status;
        $result = $this->pdi->getDTRows($data);
        $sendData = array();
        $i = 1;
        foreach ($result['data'] as $row) :
            $row->sr_no = $i++;
            $row->controller = $this->data['headData']->controller;
            $sendData[] = getPDIData($row);
        endforeach;
        $result['data'] = $sendData;
        $this->printJson($result);
    }

    public function addPdiReport()
    {
        $year = n2y(date('Y'));
        $month = n2m(date('m'));
        $this->data['pdi_no'] = 'PDI-' . $year . $month;
        $this->data['productData'] = $this->pdi->getPendingPDIItemList();
        $this->load->view($this->formPage, $this->data);
    }

    public function getPDIDimension()
    {
        $data = $this->input->post();
        $paramData = $this->controlPlan->getCPDimenstion(['item_id' => $data['item_id'], 'stage_type' => 4]);
        $tbodyData = "";
        $i = 1;
        if (!empty($paramData)) :
            foreach ($paramData as $row) :
                $cls = "";
                if (!empty($row->lower_limit) or !empty($row->upper_limit)) :
                    $cls = "floatOnly";
                endif;
                $diamention = '';
                if ($row->requirement == 1) {
                    $diamention = $row->min_req . '/' . $row->max_req;
                }
                if ($row->requirement == 2) {
                    $diamention = $row->min_req . ' ' . $row->other_req;
                }
                if ($row->requirement == 3) {
                    $diamention = $row->max_req . ' ' . $row->other_req;
                }
                if ($row->requirement == 4) {
                    $diamention = $row->other_req;
                }
                $char_class = '';
                if (!empty($row->char_class)) {
                    $char_class = '<img src="' . base_url('assets/images/symbols/' . $row->char_class . '.png') . '" style="width:20px;display:inline-block;vertical-align:middle;" />';
                }

                $tbodyData .= '<tr>
                                <td style="text-align:center;">' . $i++ . '</td>
                                <td>' . $row->process_no . ' ' . $char_class . '</td>
                                <td>' . $row->parameter . '</td>
                                <td>' . $diamention . '</td>
                                <td>' . $row->category_name . '</td>
                                <td>' . $row->sev . '</td>
                                <td>' . $row->potential_cause . '</td>';
                for ($c = 0; $c < 5; $c++) :
                    $tbodyData .= '<td><input type="text" name="sample' . ($c + 1) . '_' . $row->id . '" id="sample' . ($c + 1) . '_' . $i . '" class="form-control text-center parameter_limit' . $cls . '" value=""  data-min="' . $row->min_req . '" data-max="' . $row->max_req . '" data-requirement="' . $row->requirement . '" data-row_id ="' . $i . '"></td>';
                endfor;

            endforeach;
        endif;

        $year = n2y(date('Y'));
        $month = n2m(date('m'));
        $pdiNo = $this->pdi->getNextPDINo(['item_id' => $data['item_id'], 'trans_type' => 3]);
        $pdi_number = 'PDI-' . $year . $month . sprintf("%02d", $pdiNo);

        $firBatchHtml = $this->getFIRStockHtml($data);
        $this->printJson(['status' => 1, 'tbodyData' => $tbodyData, 'pdiNo' => $pdi_number, 'batchWiseStock' => $firBatchHtml]);
    }

    public function getFIRStockHtml($data)
    {
        $firBatchList = $this->pdi->getPendingPDIQty(['item_id' => $data['item_id']]);
        $firBatchHtml = "";
        if (!empty($firBatchList)) {
            $i = 1;
            $batch_no = (!empty($data['batch_no']))?explode(",",$data['batch_no']):[];
            $batch_qty = (!empty($data['batch_qty']))?explode(",",$data['batch_qty']):[];
            foreach ($firBatchList as $row) {

                $pendingQty = $row->total_ok_qty - $row->pdi_qty;
                if ($pendingQty > 0 || !empty($batch_no) && in_array($row->fg_batch_no,$batch_no)) {
                    if(!empty($batch_no) && in_array($row->fg_batch_no,$batch_no)):
                        $arrayKey = array_search($row->fg_batch_no,$batch_no);
                        $qty = $batch_qty[$arrayKey];
                        $cl_stock = floatVal($pendingQty + $batch_qty[$arrayKey]);
                    else:
                        $qty = "";
                        $cl_stock = floatVal($pendingQty);
                    endif;                                
                    
                    $firBatchHtml .= '<tr>
                    <td>' . $i . '</td>
                    <td>' . $row->fir_number . '</td>
                    <td>' . $row->fg_batch_no . '</td>
                    <td>' . $pendingQty . '</td>
                    <td>
                        <input type="text" name="batch_quantity[]" class="form-control floatOnly batchQty" data-rowid="' . $i . '" data-pending_qty="' .$cl_stock . '" min="0" value="'.$qty.'" />
                        <input type="hidden" name="batch_number[]" id="batch_number' . $i . '" value="' . $row->fg_batch_no . '" />
                        <input type="hidden" name="fir_id[]" value="' . $row->id . '">
                        <div class="error batch_qty' . $i . '"></div>
                    </td>
                </tr>';
                    $i++;
                }
            }
        } else {
            $firBatchHtml .= '<tr><th colspan="5">No stock available.</th></tr>';
        }
        return $firBatchHtml;
    }
    public function save()
    {
        $data = $this->input->post();
        $errorMessage = array();

        if (empty($data['item_id']))
            $errorMessage['item_id'] = "Item is required.";

        if (!isset($data['batch_quantity'])) :
            $errorMessage['general_error'] = "Please Enter PDI Qty ";
        else :
            $totalQty = array_sum($data['batch_quantity']);
            if (empty($totalQty)) {
                $errorMessage['general_error'] = "Quantity is required";
            }
        endif;
        if (!empty($errorMessage)) :
            $this->printJson(['status' => 0, 'message' => $errorMessage]);
        else :
            $insParamData = $this->controlPlan->getCPDimenstion(['item_id' => $data['item_id'], 'stage_type' => 4]);

            if (count($insParamData) <= 0){
                $errorMessage['general'] = "Item Parameter is required.";
                $this->printJson(['status' => 0, 'message' => $errorMessage]);
            }

            $pre_inspection = array();
            $param_ids = array();
            $data['observation_sample'] = '';
            if (!empty($insParamData)) :
                foreach ($insParamData as $row) :
                    $param = array();
                    for ($j = 1; $j <= 5; $j++) :
                        $param[] = $data['sample' . $j . '_' . $row->id];
                        unset($data['sample' . $j . '_' . $row->id]);
                    endfor;
                    $pre_inspection[$row->id] = $param;
                    $param_ids[] = $row->id;
                endforeach;
            endif;
            unset($data['sample_size']);
            $data['parameter_ids'] = implode(',', $param_ids);
            $data['observation_sample'] = json_encode($pre_inspection);
            $data['param_count'] = count($insParamData);
            $data['created_by'] = $this->session->userdata('loginId');
            $this->printJson($this->pdi->save($data));
        endif;
    }

    public function edit($id)
    {
        $this->data['dataRow'] = $pdiData = $this->pdi->getPdiData($id);
        $this->data['productData'] = $this->pdi->getPendingPDIItemList();
        $this->data['paramData'] =  $this->controlPlan->getCPDimenstion(['item_id' => $pdiData->item_id, 'stage_type' => '4']);
        $stockData = $this->pdi->getPDIStock($id);
        $batch_no = implode(",",array_column($stockData,'batch_no'));
        $batch_qty = implode(",",array_column($stockData,'qty'));
        $this->data['firStockHtml']=$this->getFIRStockHtml(['item_id'=>$pdiData->item_id,'batch_qty'=>$batch_qty,'batch_no'=>$batch_no]);
        $this->load->view($this->formPage, $this->data);
    }

    public function delete(){
        $id = $this->input->post('id');
        if(empty($id)):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:
            $this->printJson($this->pdi->delete($id));
        endif;
    }


    
    function printPDI($id){
        $this->data['pdiData'] = $pdiData = $this->pdi->getPdiData($id);
        $this->data['paramData'] =  $this->controlPlan->getCPDimenstion(['item_id' => $pdiData->item_id, 'stage_type' => '4']);
 
		$this->data['companyData'] = $this->purchaseOrder->getCompanyInfo();
		$logo=base_url('assets/images/logo.png'); 
        
		$this->data['letter_head']=base_url('assets/images/letterhead_top.png');
		
		$pdfData = $this->load->view('pdi/printPdi',$this->data,true);
		// print_r($pdfData);exit;
		
        $htmlHeader = '<table class="table">
                        <tr>
                            <td style="width:25%;"><img src="'.$logo.'" style="height:50px;"></td>
                            <td class="org_title text-center" style="font-size:1rem;width:50%">Pre-Dispatch Inspection Report </td>
                            <td style="width:25%;" class="text-right"><span style="font-size:0.8rem;">R-QC-05 (00/01.10.17)</td>
                        </tr>
                    </table><hr>';
        $htmlFooter = '
                    <table class="table top-table" style="margin-top:10px;">
                        <tr>
                            <td style="width:25%;"></td>
                            <td style="width:25%;text-align:right;">Page No. {PAGENO}/{nbpg}</td>
                        </tr>
                    </table>';
		$mpdf = $this->m_pdf->load();
		$pdfFileName='PDI_'.$pdiData->trans_no.'-.pdf';
		$stylesheet = file_get_contents(base_url('assets/extra-libs/datatables.net-bs4/css/dataTables.bootstrap4.css'));
		$stylesheet = file_get_contents(base_url('assets/css/style.css?v='.time()));
		$stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
		$mpdf->WriteHTML($stylesheet,1);
		$mpdf->SetDisplayMode('fullpage');
		
		 
		$mpdf->SetProtection(array('print'));
		
		$mpdf->SetHTMLHeader($htmlHeader);
		$mpdf->SetHTMLFooter($htmlFooter);
		$mpdf->AddPage('L','','','','',5,5,39,10,5,5,'','','','','','','','','','A4-L');
		$mpdf->WriteHTML($pdfData);
		$mpdf->Output($pdfFileName,'I');
	}


    // * PDI STATUS * Created By Meghavi @24/11/2022
    public function changeStatus(){
        $data = $this->input->post();
        if(empty($data['id'])):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:
            $this->printJson($this->pdi->changeStatus($data));
        endif;
    }
}
