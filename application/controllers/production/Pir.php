<?php
class Pir extends MY_Controller
{
    private $indexPage = "production/pir/index";
    private $penfingIndexPage = "production/pir/pending_pir_index";
    private $formPage = "production/pir/form";
    private $print_form = "production/pir/print_form";

    public function __construct()
    {
        parent::__construct();
        $this->isLoggedin();
        $this->data['headData']->pageTitle = "PIR Report";
        $this->data['headData']->controller = "production/pir";
    }

    public function index()
    {
        $this->data['tableHeader'] = getProductionHeader("pendingPir");
        $this->load->view($this->penfingIndexPage, $this->data);
    }
    public function getPendingPirDTRows($status=0)
    {
        $data = $this->input->post();
        $data['status'] = $status;
        $result = $this->pir->getPendingPirDTRows($data);
        $sendData = array();
        $i = 1;
        foreach ($result['data'] as $row) :
            $row->sr_no = $i++;
            $row->controller = $this->data['headData']->controller;
            $sendData[] = getPendingPIRData($row);
        endforeach;
        $result['data'] = $sendData;
        $this->printJson($result);
    }

    public function pirIndex()
    {
        $this->data['tableHeader'] = getProductionHeader("pir");
        $this->load->view($this->indexPage, $this->data);
    }

    public function getDTRows($status=0)
    {
        $data = $this->input->post();
        $data['status'] = $status;
        $result = $this->pir->getDTRows($data);
        $sendData = array();
        $i = 1;
        foreach ($result['data'] as $row) :
            $row->sr_no = $i++;
            $row->controller = $this->data['headData']->controller;
            $sendData[] = getPIRData($row);
        endforeach;
        $result['data'] = $sendData;
        $this->printJson($result);
    }

    public function addPirReport($job_card_id,$process_id,$machine_id)
    {
        $jobData = $this->jobcard->getJobcard($job_card_id);
        $prsData = $this->process->getProcess($process_id);
        $mcData = $this->item->getItem($machine_id);
        $this->data['job_card_id'] = $job_card_id;
        $this->data['process_id'] = $process_id;
        $this->data['process_name'] = $prsData->process_name;
        $this->data['machine_id'] = $machine_id;
        $this->data['machine_name'] = $mcData->item_name;
        $this->data['machine_code'] = $mcData->item_code;
        $this->data['jobData'] = $jobData;
        $pirData  = $this->pir->getPIRReports(['job_card_id'=>$job_card_id,'process_id'=>$process_id,'machine_id'=>$machine_id,'item_id'=>$jobData->product_id,'singleRow'=>1]);
        
        if(!empty($pirData)){
            $this->data['dataRow']=$pirData;	
        }
        $pfcProcess = $this->item->getPrdProcessDataProductProcessWise(['item_id' =>$jobData->product_id, 'process_id' => $process_id]);
        $this->data['paramData'] =  $this->controlPlan->getCPDimenstion(['item_id'=>$jobData->product_id,'control_method'=>'Production','pfc_id'=>$pfcProcess->pfc_process]);
		
        $this->load->view($this->formPage, $this->data);
    }

    public function save(){
        $data = $this->input->post();
        $errorMessage = Array();

		if(empty($data['item_id']))
            $errorMessage['item_id'] = "Item is required.";
        if(empty($data['mir_id']))
            $errorMessage['mir_id'] = "Jobcard is required.";
        if(empty($data['mir_trans_id']))
            $errorMessage['mir_trans_id'] = "Process No is required.";
        if(empty($data['party_id']))
            $errorMessage['party_id'] = "Machine is required.";
            
        $pfcProcess = $this->item->getPrdProcessDataProductProcessWise(['item_id' => $data['item_id'], 'process_id' => $data['mir_trans_id']]);
        $insParamData =  $this->controlPlan->getCPDimenstion(['item_id'=>$data['item_id'],'pfc_id'=>$pfcProcess->pfc_process,'control_method'=>'Production']);
        if(count($insParamData) <= 0)
            $errorMessage['general'] = "Item Parameter is required.";
		if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            if(count($insParamData) <= 0)
                $errorMessage['general'] = "Item Parameter is required.";

            $pre_inspection = Array();$param_ids = Array();$data['observation_sample'] = '';$reportTime =[];
            if(!empty($insParamData)):
                $sample_size = $insParamData[0]->ipr_size;
                foreach($insParamData as $row):
                    $param = Array();
                    for($j = 1; $j <=$data['sampling_qty']; $j++):
                        $param[] = $data['sample'.$j.'_'.$row->id];
                        unset($data['sample'.$j.'_'.$row->id]);
                    endfor;
                    $pre_inspection[$row->id] = $param;
                    $param_ids[] = $row->id;
                endforeach;
            endif;
            unset($data['sample_size'],$data['report_time']);
            $data['parameter_ids'] = implode(',',$param_ids);
            $data['observation_sample'] = json_encode($pre_inspection);
            $data['param_count'] = count($insParamData);
            $data['result'] = !empty($reportTime)?implode(',',$reportTime):'';
            $data['created_by'] = $this->session->userdata('loginId');
            $this->printJson($this->pir->save($data));
        endif;
    }

    public function edit($id){
        $this->data['dataRow']=$pirData = $this->pir->getPirData($id);	
        $pfcProcess = $this->item->getPrdProcessDataProductProcessWise(['item_id' =>$pirData->item_id ,'process_id' =>$pirData->mir_trans_id]);
        $this->data['paramData'] =  $this->controlPlan->getCPDimenstion(['item_id'=>$pirData->item_id,'pfc_id'=>$pfcProcess->pfc_process,'control_method'=>'Production']);
		$this->data['companyData'] = $this->purchaseOrder->getCompanyInfo();
		
        $this->load->view($this->formPage, $this->data);
    }
    
    /* Updated By :- Sweta @29-03-2024 */
    public function pir_pdf($id,$highlight=0){
        $pirData = $this->pir->getPirData($id);		
        $pfcProcess = $this->item->getPrdProcessDataProductProcessWise(['item_id' =>$pirData->item_id ,'process_id' =>$pirData->mir_trans_id]);
		$paramData =  $this->controlPlan->getCPDimenstion(['item_id'=>$pirData->item_id,'pfc_id'=>$pfcProcess->pfc_process,'control_method'=>'Production']);
		$companyData = $this->purchaseOrder->getCompanyInfo();
		$logo=base_url('assets/images/logo.png');

        $pramIds = explode(',', $pirData->parameter_ids);
		$sample_qty = ($pirData->sampling_qty > 0) ? $pirData->sampling_qty : 5;
		$party_code = (!empty($pirData->party_code) ? "[".$pirData->party_code."] " : "");
        $drg_no = (!empty($pirData->drawing_no) ? $pirData->drawing_no : "");
        $part_no = (!empty($pirData->part_no) ? $pirData->part_no : "");
		$drg_part = ((!empty($drg_no) && !empty($part_no)) ? "/" : "");
		
		$htmlHeader = '<table class="table">
							<tr>
								<td style="width:25%;"><img src="'.$logo.'" style="height:50px;"></td>
								<td class="org_title text-center" style="font-size:1.4rem;width:50%">INPROCESS INSPECTION REPORT</td>
								<td style="width:25%;" class="text-right"><span style="font-size:0.8rem;">R-PROD-16 (00/01.10.17)</td>
							</tr>
						</table>';

        $htmlFooter = '<table class="table top-table" style="margin-top:5px;">
                            <tr class="text-center">
                                <td>'.formatDate($pirData->created_at).'</td>
                                <td>'.$pirData->emp_name.'</td>
                                <td>'.$pirData->approved_by.'</td>
                            </tr>
                            <tr>
                                <th style="width:33%; border-top:1px solid #000;">Inspection Date</th>
                                <th style="width:34%; border-top:1px solid #000;">Inspected By</th>
                                <th style="width:33%; border-top:1px solid #000;">Reviewed By</th>
                            </tr>
                            <tr>
                                <td colspan="3" style="text-align:right;">Page No. {PAGENO}/{nbpg}</td>
                            </tr>
                        </table>';          

		$mpdf = new \Mpdf\Mpdf();
		$pdfFileName='pir_'.$id.'.pdf';
		$stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
		$mpdf->WriteHTML($stylesheet,1);
		$mpdf->SetDisplayMode('fullpage');
		$pageCount = ceil($sample_qty/10);
        $i = 1;
        for($page = 1;$page<=$pageCount;$page++){
            $colspan = ($page == $pageCount && (($sample_qty - ($pageCount-1)*10) > 0))?($sample_qty - ($pageCount-1)*10):10;
            $pdfData='
                <table class="table item-list-bb">
                    <tr class="text-left">
                        <th style="width:15%" class="bg-light">Cust Code</th>
                        <td style="width:25%">'.(!empty($pirData->party_name) ? $party_code.$pirData->party_name : "").'</td>    
                        <th style="width:15%" class="bg-light">Drg No./Part No.</th>
                        <td style="width:15%">'.$drg_no.$drg_part.$part_no.'</td>
                        <th style="width:15%" class="bg-light">MRC No.</th>
                        <td style="width:15%">'.(!empty($pirData->job_number) ? $pirData->job_number : "").'</td>
                    </tr>
                    <tr class="text-left">
                        <th class="bg-light">Die No.</th>
                        <td>'.(!empty($pirData->item_code) ? "[".$pirData->item_code."] ".$pirData->item_name : "").'</td>
                        <th class="bg-light">PIR Date</th>
                        <td>'.((!empty($pirData->trans_date)) ? date("d-m-Y H:i:s",strtotime($pirData->trans_date)) : "").'</td>
                        <th class="bg-light">PIR No</th>
                        <td>'.((!empty($pirData->trans_no)) ? $pirData->trans_no : "").'</td>
                    </tr>
                    <tr class="text-left">
                        <th class="bg-light">Job Qty.</th>
                        <td>'.(!empty($pirData->job_qty) ? floatval($pirData->job_qty) : "").'</td>
                        <th class="bg-light">Metal</th>
                        <td>'.(!empty($pirData->material_grade) ? $pirData->material_grade : "").'</td>
                        <th class="bg-light">Pattern No.</th>
                        <td></td>
                    </tr>
                    <tr class="text-left">
                        <th class="bg-light">Machine No.</th>
                        <td>'.((!empty($pirData->machine_code)) ? '['.$pirData->machine_code.'] ' : "").$pirData->machine_name.'</td>
                        <th class="bg-light">PO No.</th>
                        <td>'.(!empty($pirData->po_no) ? $pirData->po_no : "").'</td>
                        <th class="bg-light">Setup No.</th>
                        <td>'.(!empty($pirData->process_name) ? $pirData->process_name : "").'</td>
                    </tr>
                    <tr class="text-left">	
                        <th class="bg-light">PO Line</th>
                        <td>'.(!empty($pirData->po_line) ? $pirData->po_line : "").'</td>	
                        <th class="bg-light">Description</th>
                        <td colspan="3"></td>		
                    </tr>
                </table>

                <table class="table item-list-bb" style="margin-top:4px;">
                    <thead>
                        <tr class="bg-light">
                            <th rowspan="2">Balloon No</th>
                            <th rowspan="2">Operation No</th>
                            <th rowspan="2">Product Characteristic</th>
                            <th rowspan="2">Min</th>
                            <th rowspan="2">Max</th>
                            <th rowspan="2">Evaluation / Measurement Technique</th>
                            <th rowspan="2">Size</th>
                            <th rowspan="2">Freq.</th>
                            <th colspan="'.$colspan.'">Observation</th>
                        </tr>
                        <tr class="bg-light">';
                            for ($j = $i; $j < ($colspan+$i); $j++) {
                                $pdfData.= '<th>' . $j . '</th>';
                            }
            $pdfData.=  '</tr>
                    </thead>
                    <tbody>';
                        foreach ($paramData as $param) :
                            if (in_array($param->id, $pramIds)) :
                                $os = json_decode($pirData->observation_sample);
                                $char_class=''; if(!empty($param->char_class)){ $char_class='<img src="' . base_url('assets/images/symbols/'.$param->char_class.'.png') . '" style="width:20px;display:inline-block;vertical-align:middle;" />'; }
                                $other_req = (!empty($param->other_req) ? $param->other_req : '');

                                $pdfData.=  '<tr>
                                        <td>'. $param->drg_balloon_no .'</td>
                                        <td>'. $param->process_no.' '.$char_class .'</td>
                                        <td>'. $param->product_param.' '.(($param->requirement == 4) ? $other_req : '') .'</td>
                                        <td>'. (($param->requirement == 1 || $param->requirement == 2) ? $param->min_req : '') .'</td>
                                        <td>'. (($param->requirement == 1 || $param->requirement == 3) ? $param->max_req : '') .'</td>
                                        <td>'. $param->ipr_measur_tech .'</td>
                                        <td>'. $param->ipr_size .'</td>
                                        <td>'. $param->ipr_freq_text .'</td>';
                                        $cls='';
                                        for ($j = $i; $j < ($colspan+$i); $j++) {
                                            
                                            if($param->requirement==1){ 
                                                if(($param->max_req >= $os->{$param->id}[$j-1] && $param->min_req <= $os->{$param->id}[$j-1]) || $os->{$param->id}[$j-1] == ""){
                                                    $cls = "" ;
                                                } 
                                                else{
                                                    $cls = ($highlight == 1) ? "bg-danger" : "";
                                                }
                                            }
                                            if($param->requirement==2){ 
                                                if(($param->min_req <= $os->{$param->id}[$j-1]) || $os->{$param->id}[$j-1] == ""){
                                                    $cls = "" ;
                                                } 
                                                else{
                                                    $cls = ($highlight == 1) ? "bg-danger" : "";
                                                }
                                            }
                                            if($param->requirement==3){ 
                                                if(($param->max_req >= $os->{$param->id}[$j-1]) || $os->{$param->id}[$j-1] == ""){
                                                    $cls = "" ;
                                                }
                                                else{
                                                    $cls = ($highlight == 1) ? "bg-danger" : "";
                                                } 
                                            }
                                $pdfData.= '<td class="'.$cls.' text-center">'.$os->{$param->id}[$j-1].'</td>';
                                        }
                                $pdfData.= '</tr>';
                            endif;
                        endforeach;
            $pdfData.=  '<tr>
                            <th colspan="2">Comment</th>
                            <td colspan="'.($colspan+3).'">'.((!empty($pirData->remark)) ? $pirData->remark : "").'</td>
                            <td colspan="3">First Piece Approval Symbol</td>
                        </tr>
                    </tbody>
                </table>';
            
            $mpdf->SetHTMLHeader($htmlHeader);
            $mpdf->SetHTMLFooter($htmlFooter);      
            $mpdf->AddPage('L','','','','',5,5,27,20,10,5,'','','','','','','','','','A4-L');
            $mpdf->WriteHTML($pdfData);   
            $i =$i+10;
        }
        
        $mpdf->Output($pdfFileName,'I');	
    }

    public function delete(){
        $id = $this->input->post('id');
        if(empty($id)):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:
            $this->printJson($this->pir->delete($id));
        endif;
    }
    
    public function getPirDimensionData(){
        $data = $this->input->post();
        $pfcProcess = $this->item->getPrdProcessDataProductProcessWise(['item_id' =>$data['item_id'], 'process_id' => $data['process_id']]);
        $paramData =  $this->controlPlan->getCPDimenstion(['item_id'=>$data['item_id'],'control_method'=>'Production','pfc_id'=>$pfcProcess->pfc_process]);
        
        $tbodyData = ""; $i = 1; $tbcnt=1;
        
        $theadData ='<tr style="text-align:center;">
                <th rowspan="2" style="min-width:50px;">#</th>
                <th rowspan="2" style="min-width:50px;">Balloon No.</th>
                <th rowspan="2" style="min-width:50px;">Operation No</th>
                <th rowspan="2" style="min-width:50px;">Product/Process Char.</th>
                <th rowspan="2" style="min-width:50px;">Min.</th>
                <th rowspan="2" style="min-width:50px;">Max.</th>
                <th rowspan="2" style="min-width:50px;">Other</th>
                <th rowspan="2" style="min-width:50px;">Measurement Tech.</th>
                <th rowspan="2" style="min-width:50px;">Size</th>
                <th rowspan="2" style="min-width:50px;">Freq.</th>
                <th colspan="'.$data['sampling_qty'].'">Observation on Samples</th>
            </tr>
            <tr style="text-align:center>';
                for ($c = 0; $c <= $data['sampling_qty']; $c++) :
                    $theadData .='<th style="min-width:200px;">'.($c).'</th>';
                endfor;
        $theadData .='</tr>';
        
        if (!empty($paramData)) :
            foreach ($paramData as $row) :
                $obj = new StdClass;
                $cls = "";
                if (!empty($row->lower_limit) or !empty($row->upper_limit)) :
                    $cls = "floatOnly";
                endif;
                if (!empty($dataRow)) :
                    $obj = json_decode($dataRow->observation_sample);
                endif;
                $char_class=''; if(!empty($row->char_class)){ $char_class='<img src="' . base_url('assets/images/symbols/'.$row->char_class.'.png') . '" style="width:20px;display:inline-block;vertical-align:middle;" />'; }

                $tbodyData .= '<tr>
                                <td style="text-align:center;">' . $i++ . '</td>
                                <td>' . $row->drg_balloon_no . '</td>
                                <td>' . $row->process_no.' '.$char_class . '</td>
                                <td>' . $row->product_param . '</td>
                                <td>' . (($row->requirement == 1 || $row->requirement == 2) ? $row->min_req : '') . '</td>
                                <td>' . (($row->requirement == 1 || $row->requirement == 3) ? $row->max_req : '') . '</td>
                                <td>' . (($row->requirement == 4) ? $row->other_req : '')  . '</td>
                                <td>' . $row->ipr_measur_tech . '</td>
                                <td>' . $row->ipr_size . '</td>
                                <td>' . $row->ipr_freq_text . '</td>';
                for ($c = 0; $c < $data['sampling_qty']; $c++) :
                    if (!empty($obj->{$row->id})) :
                        $tbodyData .= '<td><input type="text" tabindex="'.(($c*10)+$tbcnt).'" name="sample' . ($c + 1) . '_' . $row->id . '" id="sample' . ($c + 1) . '_' . $i . '" class="form-control text-center parameter_limit' . $cls . '" value="' . $obj->{$row->id}[$c] . '" data-min="' . $row->min_req . '" data-max="' . $row->max_req . '" data-requirement="' . $row->requirement . '" data-row_id ="' . $i . '" ></td>';
                    else :
                        $tbodyData .= '<td><input type="text" tabindex="'.(($c*10)+$tbcnt).'" name="sample' . ($c + 1) . '_' . $row->id . '" id="sample' . ($c + 1) . '_' . $i . '" class="form-control text-center parameter_limit' . $cls . '" value=""  data-min="' . $row->min_req . '" data-max="' . $row->max_req . '" data-requirement="' . $row->requirement . '" data-row_id ="' . $i . '"></td>';
                    endif;
                endfor;
            endforeach;
        endif;
        $tbcnt++;
        $this->printJson(['status'=>1,'tbodyData'=>$tbodyData,'theadData'=>$theadData]);
    }
    
    public function approvePir(){
		$data = $this->input->post();
		$this->printJson($this->pir->approvePir($data));
	}

    public function printForm(){
		$data = $this->input->post();
        $this->data['id'] = $data['id'];
        $this->load->view($this->print_form, $this->data);
	}
}
