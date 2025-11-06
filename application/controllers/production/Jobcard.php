<?php
class Jobcard extends MY_Controller
{
    private $indexPage = "production/jobcard/index";
    private $jobcardForm = "production/jobcard/form";
    private $jobcardDetail = "production/jobcard/jobcard_detail";
    private $jobDetail = "production/jobcard/jobcard_detail1";
    private $material_return_form = "production/jobcard/material_return_form";
    private $updateJobForm = "production/jobcard/update_job";
    private $setup_request = "production/jobcard/setup_request";
    private $ipr_qc_form = "production/jobcard/ipr_qc_form";
    private $foundry_material_return = "production/jobcard/foundry_material_return";
    private $print_job_card = "production/jobcard/print_job_card";
    private $complete_job_form = "production/jobcard/complete_job_form";

    public function __construct()
    {
        parent::__construct();
        $this->isLoggedin();
        $this->data['headData']->pageTitle = "Jobcard";
        $this->data['headData']->controller = "production/jobcard";
    }

    public function index()
    {
        $this->data['headData']->pageUrl = "production/jobcard";
        $this->data['tableHeader'] = getProductionHeader("jobcard");
        $this->load->view($this->indexPage, $this->data);
    }

    public function getDTRows($status = 0)
    {
        $data = $this->input->post();
        $data['status'] = $status;
        $result = $this->jobcard->getDTRows($data, 0);
        $sendData = array();
        $i = 1;
        foreach ($result['data'] as $row) :
            $row->sr_no = $i++;
            $row->party_name = (!empty($row->party_name)) ? $row->party_name : "Self Stock";
            $row->party_code = (!empty($row->party_code)) ? $row->party_code : "Self Stock";
            if ($row->order_status == 0) :
                $row->order_status_label = '<span class="badge badge-pill badge-danger m-1">Pending</span>';
            elseif ($row->order_status == 1) :
                $row->order_status_label = '<span class="badge badge-pill badge-primary m-1">Start</span>';
            elseif ($row->order_status == 2) :
                $row->order_status_label = '<span class="badge badge-pill badge-warning m-1">In-Process</span>';
            elseif ($row->order_status == 3) :
                $row->order_status_label = '<span class="badge badge-pill badge-info m-1">On-Hold</span>';
            elseif ($row->order_status == 4) :
                $row->order_status_label = '<span class="badge badge-pill badge-success m-1">Complete</span>';
            elseif ($row->order_status == 7) :
                $row->order_status_label = '<span class="badge badge-pill badge-secondary m-1">In Approval</span>';
            else :
                $row->order_status_label = '<span class="badge badge-pill badge-dark m-1">Closed</span>';
            endif;

            $lastLog = $this->jobcard->getLastTrans($row->id);
            $row->last_activity = (!empty($lastLog)) ? $lastLog->updated_at : "";

            $pendingdata = $this->jobcard->getJobPendingQty($row->id);
            if (!empty($pendingdata)) {
                $row->pendingQty = $pendingdata->ok_qty - $pendingdata->total_out_qty;
            } else {
                $row->pendingQty = 0;
            }

            $row->material_status = $this->jobcard->getMaterialStatus($row->id);

            $row->controller = $this->data['headData']->controller;
            $row->loginID = $this->session->userdata('loginId');
            $sendData[] = getJobcardData($row);
        endforeach;
        $result['data'] = $sendData;
        $this->printJson($result);
    }

    public function addJobcard()
    {
        $this->data['jobPrefix'] = "JC-" . n2y(date('Y'));
        $this->data['jobNo'] = sprintf('%04d', $this->jobcard->getNextJobNo(0));
        $this->data['jobwPrefix'] = "JCW-" . $this->shortYear;
        $this->data['jobwNo'] = $this->jobcard->getNextJobNo(1);
        $this->data['customerData'] = $this->jobcard->getCustomerList();
        $this->data['productData'] = $this->item->getItemList(1);
        $this->data['machineList'] = $this->machine->getMachineList();
        $this->load->view($this->jobcardForm, $this->data);
    }

    public function save()
    {
        $data = $this->input->post(); //print_r($data);exit;
        $errorMessage = array();
        if (!empty($data['error_msg']))
            // $errorMessage['error_msg'] = "Some Details are missing...";
        if ($data['party_id'] == "")
            $errorMessage['party_id'] = "Customer is required.";
        if (empty($data['product_id']))
            $errorMessage['product_id'] = "Product is required.";
        if (empty($data['qty']) || $data['qty'] == "0.000")
            $errorMessage['qty'] = "Quantity is required.";
        if (empty($data['process']))
            $errorMessage['process'] = "Product Process is required.";
        /* if (empty($data['handover_to']))
            $errorMessage['handover_to'] = "Dispatch Location is required."; */
        if (empty($data['job_date'])) :
            $errorMessage['job_date'] = "Date is required.";
        else :
            if (($data['job_date'] < $this->startYearDate) or ($data['job_date'] > $this->endYearDate))
                $errorMessage['job_date'] = "Invalid Date";
        endif;
        $kitData = $this->item->getProductKitData($data['product_id']);
        foreach ($kitData as $kit) :
            if(isset($data['batch_no'][$kit->ref_item_id])){
                $batchNo = $data['batch_no'][$kit->ref_item_id];
                if(count(array_unique($batchNo)) > 1){
                    // $errorMessage['error_msg'] = "Multiple batch not alloweded";
                }
            }
        endforeach;
        if (!empty($errorMessage)) :
            $this->printJson(['status' => 0, 'message' => $errorMessage]);
        else :
            unset($data['error_msg']);
            $data['created_by'] = $this->session->userdata('loginId');
            $this->printJson($this->jobcard->save($data));
        endif;
    }

    public function edit()
    {
        $id = $this->input->post('id');
        $this->data['dataRow'] = $this->jobcard->getJobcard($id); // print_r($this->data['dataRow']);exit;
        $this->data['customerData'] = $this->jobcard->getCustomerList();
        $this->data['customerSalesOrder'] = $this->jobcard->getCustomerSalesOrder($this->data['dataRow']->party_id);

        $productPostData = ['sales_order_id' => $this->data['dataRow']->sales_order_id, 'product_id' => $this->data['dataRow']->product_id];
        $this->data['productData'] = $this->jobcard->getProductList($productPostData);

        $productProcessData = ['product_id' => $this->data['dataRow']->product_id];
        $this->data['productProcessAndRaw'] = $this->jobcard->getProductProcess($productProcessData, $id);

        // $this->data['allocatedMaterial'] = $this->jobcard->getAllocatedMaterial($id);

        $this->load->view($this->jobcardForm, $this->data);
    }

    public function delete()
    {
        $id = $this->input->post('id');
        if (empty($id)) :
            $this->printJson(['status' => 0, 'message' => 'Somthing went wrong...Please try again.']);
        else :
            $this->printJson($this->jobcard->delete($id));
        endif;
    }

    public function customerSalesOrderList()
    {
        $orderData = $this->jobcard->getCustomerSalesOrder($this->input->post('party_id'));
        $options = "<option value=''>Select Order No.</option>";
        foreach ($orderData as $row) :
            $options .= '<option value="' . $row->id . '">' . getPrefixNumber($row->trans_prefix, $row->trans_no) . '</option>';
        endforeach;
        $this->printJson(['status' => 1, 'options' => $options]);
    }

    public function getProductList()
    {
        $data = $this->input->post();
        $this->printJson($this->jobcard->getProductList($data));
    }

    public function getProductProcess()
    {
        $data = $this->input->post();
        $this->printJson($this->jobcard->getProductProcess($data));
    }

    public function materialRequest()
    {
        $id = $this->input->get_post('id');
        $this->data['job_id'] = $id;
        $this->data['jobCardData'] = $this->jobcard->getJobcard($id);
        /* $this->data['disptachData'] = $this->jobcard->getRequestItemData($id);
        $this->data['locationData'] = $this->store->getStoreLocationList(); */
        $this->data['allocatedMaterial'] = $this->jobcard->getAllocatedMaterial($id);
        $this->data['machineList'] = $this->machine->getMachineList();
        $this->load->view('production/jobcard/material_request', $this->data);
    }

    public function getBatchNo()
    {
        $item_id = $this->input->post('item_id');
        $location_id = $this->input->post('location_id');
        $batchData = $this->item->locationWiseBatchStock($item_id, $location_id);

        $options = '<option value="">Select Batch No.</option>';
        foreach ($batchData as $row) :
            if ($row->qty > 0) :
                $options .= '<option value="' . $row->batch_no . '"  data-stock="' . $row->qty . '">' . $row->batch_no . '</option>';
            endif;
        endforeach;
        $this->printJson(['status' => 1, 'options' => $options]);
    }

    public function saveMaterialRequest()
    {
        $data = $this->input->post();
        $errorMessage = array();
        if ($data['used_at'] == "")            
            $errorMessage['used_at'] = "Dispatch To is required.";
        if ($data['handover_to'] == '')            
            $errorMessage['handover_to'] = "Dispatch Location is required.";
        $i = 1;
        if (!empty($data['item'])) :            
            /*foreach($data['item'] as $row):                
                if(empty($row['req_qty'])):                    
                    $errorMessage['request_qty_'.$i] = "Req. Qty. is required.";                
                endif; 
                if(!empty($row['req_qty']) && $row['req_qty'] > $row['pending_qty']):                    
                    $errorMessage['request_qty_'.$i] = "Invalid Qty.";                
                endif;
                $i++;            
            endforeach;*/                        
            if (empty(array_sum(array_column($data['item'], 'req_qty')))) :                
                $errorMessage['request_qty_' . $i] = "Req. Qty. is required.";
            endif;
            foreach ($data['item'] as $row) :                               
                 if (!empty($row['req_qty']) && $row['req_qty'] > $row['pending_qty']) :                   
                    $errorMessage['request_qty_' . $i] = "Invalid Qty.";
                endif;
                $i++;
            endforeach;
        else :            $errorMessage['general_error'] = "Material is required.";
        endif;
        if (!empty($errorMessage)) :            $this->printJson(['status' => 0, 'message' => $errorMessage]);
        else :            $data['created_by'] = $this->loginId;
            $this->printJson($this->jobcard->saveMaterialRequest($data));
        endif;
    }

    public function materialReceived()
    {
        $data = $this->input->post();
        $this->printJson($this->jobcard->materialReceived($data));
    }

    public function changeJobStatus()
    {
        $data = $this->input->post();
        if (empty($data['id'])) :
            $this->printJson(['status' => 0, 'message' => 'Somthing went wrong...Please try again.']);
        else :
            $this->printJson($this->jobcard->changeJobStatus($data));
        endif;
    }

    public function view($id)
    {
        $jobCardData = $this->jobcard->getJobcard($id);

        if (empty($jobCardData->party_name)) {
            $jobCardData->party_name = "Self";
        }
        if (empty($jobCardData->party_code)) {
            $jobCardData->party_code = "Self Stock";
        }

        $process = explode(",", "0," . $jobCardData->process);
        $jobCardData->first_process_id = $process[1];
        $dataRows = array();
        $totalCompleteQty = 0;
        $totalRejectQty = 0;
        $stages = array();
        $stg = array();
        $s = 0;
        $runningStages = array();
        $totalScrapQty = 0;

        foreach ($process as $process_id) :
            $row = new stdClass;
            $jobApprovalData = $this->processMovement->getProcessWiseApprovalData($id, $process_id);
            $rej_belongs = $this->processMovement->getRejBelongsTo($id, $process_id);

            $row->process_id = $process_id;
            $row->process_name = (!empty($jobApprovalData->in_process_name)) ? $jobApprovalData->in_process_name : ((!empty($process_id)) ? $this->process->getProcess($process_id)->process_name : "Raw Material");
            $row->job_id = $id;
            $row->id = (!empty($jobApprovalData->id)) ? $jobApprovalData->id : 0;
            $row->product_id = $jobCardData->product_id;
            $row->product_code = $jobCardData->product_code;
            $row->vendor = (!empty($jobApprovalData->vendor)) ? $jobApprovalData->vendor : "";
            $row->inward_qty = (!empty($jobApprovalData->inward_qty)) ? $jobApprovalData->inward_qty : 0;
            $row->outward_qty = (!empty($jobApprovalData->outward_qty)) ? $jobApprovalData->outward_qty : 0;
            $row->in_qty = (!empty($jobApprovalData->in_qty)) ? $jobApprovalData->in_qty : 0;
            $row->ok_qty = (!empty($jobApprovalData->ok_qty)) ? $jobApprovalData->ok_qty : 0;
            $row->total_rejection_qty = (!empty($jobApprovalData->total_rejection_qty)) ? $jobApprovalData->total_rejection_qty : 0;
            $row->total_rej_belongs = (!empty($rej_belongs)) ? $rej_belongs : 0;
            $row->total_rework_qty = (!empty($jobApprovalData->total_rework_qty)) ? $jobApprovalData->total_rework_qty : 0;
            $row->total_hold_qty = (!empty($jobApprovalData->total_hold_qty)) ? $jobApprovalData->total_hold_qty : 0;
            $row->total_prod_qty = (!empty($jobApprovalData->total_prod_qty)) ? $jobApprovalData->total_prod_qty : 0;
            $row->total_out_qty = (!empty($jobApprovalData->total_out_qty)) ? $jobApprovalData->total_out_qty : 0;
            $row->output_qty = (!empty($jobApprovalData->output_qty)) ? $jobApprovalData->output_qty : 0;
            $row->ch_qty = (!empty($jobApprovalData->ch_qty)) ? $jobApprovalData->ch_qty : 0;

            $row->unaccepted_qty = ($row->inward_qty ) - ($row->in_qty-$row->ch_qty);
            // $row->accepted_qty = ($row->in_qty + $row->outward_qty) - $row->ch_qty;
            $row->accepted_qty =0;
            if(!empty($jobApprovalData)){
                if(!empty($jobApprovalData->stage_type) && $jobApprovalData->stage_type == 3 || $jobApprovalData->stage_type == 7 || $jobApprovalData->stage_type == 5){
                    $row->accepted_qty = $row->in_qty - $row->ch_qty;
                }else{
                    $row->accepted_qty = ($row->in_qty + $row->outward_qty) - $row->ch_qty;
                }
            }
            
            
            $completeQty = $row->total_prod_qty;$in_qty = ($row->in_qty * $row->output_qty);
            $row->pending_prod_qty = $in_qty - $row->total_prod_qty;
            $row->pending_prod_movement = $row->ok_qty - $row->total_out_qty;
           
            $row->scrap_qty = (!empty($jobApprovalData->pre_finished_weight)) ? round(($jobApprovalData->pre_finished_weight - $jobApprovalData->finished_weight) * $in_qty, 2) : 0;
            $totalScrapQty += $row->scrap_qty;

            $processPer = ($completeQty > 0 && $in_qty > 0) ? ($completeQty * 100 / $in_qty) : "0";
            if ($completeQty == 0) :
                $row->status = '<span class="badge badge-pill badge-danger m-1">' . round($processPer, 2) . '%</span>';
            elseif ($in_qty > $completeQty) :
                $row->status = '<span class="badge badge-pill badge-warning m-1">' . round($processPer, 2) . '%</span>';
            elseif ($in_qty == $completeQty) :
                $row->status = '<span class="badge badge-pill badge-success m-1">' . round($processPer, 2) . '%</span>';
            else :
                $row->status = '<span class="badge badge-pill badge-dark m-1">' . round($processPer, 2) . '%</span>';;
            endif;

            $row->process_approvel_data = $jobApprovalData;
            $dataRows[] = $row;

            $totalCompleteQty += $completeQty;
            $totalRejectQty += $row->total_rejection_qty;

            if ($row->inward_qty == 0 and $row->in_qty == 0 and $s > 0) :
                $stg[] = ['process_id' => $row->process_id, 'process_name' => $row->process_name, 'sequence' => ($s - 1)];
            else :
                if (!empty($row->process_id)) :
                    $runningStages[] = $row->process_id;
                endif;
            endif;
            $s++;
        endforeach;
        $completeQty = 0;
        $processPer = 0;
        $totalReworkRejectionQty = 0;

        $jobCardData->tblId = "jobStages";
        $jobProcessPer = (!empty($totalCompleteQty)) ? ($totalCompleteQty * 100 / (($jobCardData->qty * count($process)) - ($totalRejectQty + $totalReworkRejectionQty))) : "0";
        $jobCardData->jobPer = round($jobProcessPer, 2);
        $jobCardData->job_order_status = $jobCardData->order_status;
        if ($jobCardData->order_status == 0) :
            $jobCardData->order_status = '<span class="badge badge-pill badge-danger m-1">Pending</span>';
        elseif ($jobCardData->order_status == 1) :
            $jobCardData->order_status = '<span class="badge badge-pill badge-primary m-1">Start</span>';
        elseif ($jobCardData->order_status == 2) :
            $jobCardData->tblId = "jobStages2";
            $jobCardData->order_status = '<span class="badge badge-pill badge-warning m-1">In-Process</span>';
        elseif ($jobCardData->order_status == 3) :
            $jobCardData->order_status = '<span class="badge badge-pill badge-info m-1">On-Hold</span>';
        elseif ($jobCardData->order_status == 4) :
            $jobCardData->tblId = "jobStages4";
            $jobCardData->order_status = '<span class="badge badge-pill badge-success m-1">Complete</span>';
        else :
            $jobCardData->tblId = "jobStages5";
            $jobCardData->order_status = '<span class="badge badge-pill badge-dark m-1">Closed</span>';
        endif;

        $stages['stages'] = $stg;
        $stages['rnStages'] = $runningStages;
        $jobCardData->processData = $dataRows;
        $this->data['dataRow'] = $jobCardData;
        $this->data['stageData'] = $stages;
        $this->data['totalScrapQty'] = $totalScrapQty;
        $this->data['processDataList'] = $this->process->getProcessList();
        $this->data['jobBom'] = $this->jobcard->getProcessWiseRequiredMaterials($jobCardData)['result'];
        $reqMaterials = $this->jobcard->getMaterialIssueData($jobCardData);
        $this->data['reqMaterials'] = (!empty($reqMaterials['resultData'])) ? $reqMaterials['resultData'] : '';
        $this->load->view($this->jobcardDetail, $this->data);
    }

    public function jobDetail($id)
    {
        $jobCardData = $this->jobcard->getJobcard($id);

        if (empty($jobCardData->party_name)) {
            $jobCardData->party_name = "Self Stock";
        }

        $process = explode(",", $jobCardData->process);
        $jobApprovalData = array();
        if ($jobCardData->order_status == 0) // If Job card has not Started
        {
            foreach ($process as $process_id) {
                $prData = new Stdclass();
                if (!empty($process_id)) :
                    $prData = $this->process->getProcess($process_id);
                endif;
                $jobApprovalData['in_process_id'] = $process_id;
                $jobApprovalData['process_name'] = ((!empty($prData)) ? $prData->process_name : "Raw Material");
            }
        } else // If Job card Started
        {
            $jobApprovalData = $this->processMovement->getApprovalDataByJob($id, 1);
        }

        $jobCardData->first_process_id = $process[1];
        $dataRows = array();

        $jobCardData->tblId = "jobStages";
        $jobProcessPer = (!empty($totalCompleteQty)) ? ($totalCompleteQty * 100 / (($jobCardData->qty * count($process)) - ($totalRejectQty + $totalReworkRejectionQty))) : "0";
        $jobCardData->jobPer = round($jobProcessPer, 2);
        $jobCardData->job_order_status = $jobCardData->order_status;
        if ($jobCardData->order_status == 0) :
            $jobCardData->order_status = '<span class="badge badge-pill badge-danger m-1">Pending</span>';
        elseif ($jobCardData->order_status == 1) :
            $jobCardData->order_status = '<span class="badge badge-pill badge-primary m-1">Start</span>';
        elseif ($jobCardData->order_status == 2) :
            $jobCardData->tblId = "jobStages2";
            $jobCardData->order_status = '<span class="badge badge-pill badge-warning m-1">In-Process</span>';
        elseif ($jobCardData->order_status == 3) :
            $jobCardData->order_status = '<span class="badge badge-pill badge-info m-1">On-Hold</span>';
        elseif ($jobCardData->order_status == 4) :
            $jobCardData->tblId = "jobStages4";
            $jobCardData->order_status = '<span class="badge badge-pill badge-success m-1">Complete</span>';
        else :
            $jobCardData->tblId = "jobStages5";
            $jobCardData->order_status = '<span class="badge badge-pill badge-dark m-1">Closed</span>';
        endif;

        $jobApprovalData1 = $jobApprovalData;
        $jobApprovalData = array();
        $rej_belongs = $this->processMovement->getRejBelongsToStages($id);
        foreach ($jobApprovalData1 as $jaRow) {
            foreach ($rej_belongs as $rjRow) {
                if (!empty($rjRow->process_id) and $jaRow->in_process_id == $rjRow->process_id) {
                    $jaRow->total_rej_belongs = $rjRow->total_rej_belongs;
                } else {
                    $jaRow->total_rej_belongs = 0;
                }
            }
            $jobApprovalData[] = $jaRow;
        }

        $jobCardData->processData = $dataRows;
        $this->data['dataRow'] = $jobCardData;
        $this->data['jobApprovalData'] = $jobApprovalData;
        $this->data['jobBom'] = $this->jobcard->getProcessWiseRequiredMaterials($jobCardData)['result'];
        $reqMaterials = $this->jobcard->getMaterialIssueDataNew($jobCardData);
        $this->data['reqMaterials'] = (!empty($reqMaterials['resultData'])) ? $reqMaterials['resultData'] : '';
        $this->data['reqMaterialsRows'] = (!empty($reqMaterials['result'])) ? $reqMaterials['result'] : '';
        //print_r($jobApprovalData);exit;
        $this->load->view($this->jobDetail, $this->data);
    }

    public function getLastActivitLog()
    {
        $trans_id = $this->input->post('trans_id');
        $transData = $this->jobcard->getLastActivitLog($trans_id);

        $tbody = '';
        $i = 1;
        $activity = '';
        if (!empty($transData)) {
            foreach ($transData as $row) :
                $created_at = date("Y-m-d H:i", strtotime($row->created_at));
                $updated_at = date("Y-m-d H:i", strtotime($row->updated_at));
                if ($created_at == $updated_at) {
                    $activity = 'Created';
                } else {
                    $activity = 'Updated';
                }
                $empData = $this->employee->getEmp($row->created_by);
                $tbody .= '<tr>
                    <td>' . $i . '</td>
                    <td>' . formatDate($row->entry_date) . '</td>
                    <td>' . $row->qty . '</td>
                    <td>' . $row->production_time . '</td>
                    <td>' . $empData->emp_name . '</td>
                    <td>' . $activity . '</td>
                </tr>';
                $i++;
            endforeach;
        } else {
            $tbody .= '<tr>
                <td class="text-center" colspan="8">No Data Found</td>
            </tr>';
        }

        $this->printJson(['status' => 1, 'tbody' => $tbody]);
    }

    public function updateJobProcessSequance()
    {
        if (empty($this->input->post('id')) or empty($this->input->post('process_id'))) :
            $this->printJson(['status' => 0, 'message' => 'Somthing went wrong...Please try again.']);
        else :
            $stageRows = $this->jobcard->updateJobProcessSequance($this->input->post());
            $this->printJson(['status' => 1, 'stageRows' => $stageRows[0], 'pOptions' => $stageRows[1]]);
        endif;
    }

    public function removeJobStage()
    {
        if (empty($this->input->post('id')) or empty($this->input->post('process_id'))) :
            $this->printJson(['status' => 0, 'message' => 'Somthing went wrong...Please try again.']);
        else :
            $stageRows = $this->jobcard->removeJobStage($this->input->post());
            $this->printJson(['status' => 1, 'stageRows' => $stageRows[0], 'pOptions' => $stageRows[1]]);
        endif;
    }
    
    public function addJobStage()
    {
        if (empty($this->input->post('id')) or empty($this->input->post('process_id'))) :
            $this->printJson(['status' => 0, 'message' => 'Somthing went wrong...Please try again.']);
        else :
            $data = $this->input->post();
            $data['created_by'] = $this->session->userdata('loginId');
            $stageRows = $this->jobcard->addJobStage($data);
            $this->printJson(['status' => 1, 'stageRows' => $stageRows[0], 'pOptions' => $stageRows[1]]);
        endif;
    }

    /* Process identification tag Print Data */
    public function printProcessIdentification($id)
    {
        $jobData = $this->processMovement->getOutwardTransPrint($id);
        $batchData = $this->jobcard->getBatchHeatByJobId($jobData->job_card_id);
        $partyName = '';
        $title = 'Process Tag';
        $process_name = '';
        $next_process = '';
        $vendor_mc = '';
        $crnt_prs_vendor_mc = '';
        $process_name = (!empty($jobData->process_name)) ? $jobData->process_name : "Raw Material";
        $next_process = (!empty($jobData->next_process)) ? $jobData->next_process : "Final Inspection";

        if ($jobData->send_to == 0) {
            $vendor_mc = (!empty($jobData->mc_name)) ? $jobData->mc_name : "IN HOUSE";
        }
        if ($jobData->send_to == 1) {
            $vendor_mc = (!empty($jobData->party_name)) ? $jobData->party_name : "VENDOR";
        }
        if ($jobData->send_to == 2) {
            $vendor_mc = (!empty($jobData->store_location)) ? $jobData->store_location : "STORE";
            $next_process = 'STORE';
        }
        if ($jobData->send_to == 3) {
            $process = $this->process->getProcess($jobData->location_id);
            $vendor_mc = 'Other Process';
            $next_process = $process->process_name;
        }

        $logData = $this->processMovement->getProcessMachineAndVendorList(['process_id' => $jobData->in_process_id, 'job_card_id' => $jobData->job_card_id]);
        $machine_vendor = [];
        if (!empty($logData)) {
            foreach ($logData as $log) {
                if (!empty($log->machine_id)) {
                    $machine_vendor[] = '[' . $log->machine_code . '] ' . $log->machine_name;
                }
                if (!empty($log->vendor_id)) {
                    $machine_vendor[] = $log->party_name;
                }
            }
            $crnt_prs_vendor_mc = !empty($machine_vendor) ? implode(", ", array_unique($machine_vendor)) : '';
        }
        $crnt_process_no = '';
        $nxt_process_no = '';
        if (!empty($jobData->in_process_id)) {
            $crntprdProcess = $this->item->getPrdProcessDataProductProcessWise(['process_id' => $jobData->in_process_id, 'item_id' => $jobData->product_id]);
            if(!empty($this->CONTROL_PLAN)){
                $pfcData = $this->controlPlan->getPfcForProcess($crntprdProcess->pfc_process);
                $crnt_process_no = implode(",", array_column($pfcData, 'process_no'));
            }
            
        }
        if (!empty($jobData->out_process_id)) {
            $nxtPrdProcess = $this->item->getPrdProcessDataProductProcessWise(['process_id' => $jobData->out_process_id, 'item_id' => $jobData->product_id]);
            if(!empty($this->CONTROL_PLAN)){
                $nxtPfcData = $this->controlPlan->getPfcForProcess($nxtPrdProcess->pfc_process);
                $nxt_process_no = implode(",", array_column($nxtPfcData, 'process_no'));
            }
        }

        if (!empty($jobData->next_process)) {
            $mtitle = 'Process Tag';
            $revno = date('d.m.Y <br> h:i:s A');
        } else {
            $mtitle = 'Final Inspection	OK Material';
            $revno = 'F QA 25<br>(01/01.10.2021)';
        }

        $logo = base_url('assets/images/logo.png');


        $topSectionO = '<table class="table">
                                <tr>
                                    <td style="width:20%;"><img src="' . $logo . '" style="height:40px;"></td>
                                    <td class="org_title text-center" style="font-size:1rem;width:50%;">' . $title . '</td>
                                    <td style="width:30%;" class="text-right"><span style="font-size:0.8rem;">' . $revno . '</td>
                                </tr>
                            </table>';

        $itemList = '<table class="table tag_print_table">
					<tr class="text-center">
						<td style="width:70px;"><b>Job No</b></td>
						<td><b>Date</b></td>
						<td><b>Job Qty</b></td>
						<td><b>Batch No.</b></td>
						<td><b>Heat No.</b></td>
					</tr>
					<tr class="text-center">
						<td>' . $jobData->job_number . '</td>
						<td>' . formatDate($jobData->entry_date) . '</td>
						<td>' . floatVal($jobData->total_job_qty) . '</td>
						<td>' . $batchData['batch_no'] . '</td>
						<td>' . $batchData['heat_no'] . '</td>
					</tr>
					<tr class="bg-light">
						<td><b>Part</b></td>
						<td colspan="4">' . $jobData->full_name . '</td>
					</tr>
				</table>
				<table class="table tag_print_table">
					<tr>
						<td style="width:100px;"><b>Compl. Process</b></td>
						<td colspan="3">' . $process_name . (!empty($crnt_process_no) ? ' [' . $crnt_process_no . ']' : '') . '</td>
					</tr>
                    <tr>
						<td><b>Mc/Vendor</b></td>
						<td colspan="3">' . $crnt_prs_vendor_mc . '</td>
					</tr>
					<tr>
						<td><b>Qty.</b></td>
						<td colspan="3">' . floatVal($jobData->qty) . '</td>
					</tr>
					<tr>
						<td><b>Next Process</b></td>
						<td colspan="3">' . $next_process . (!empty($nxt_process_no) ? ' [' . $nxt_process_no . ']' : '') . '</td>
					</tr>
					<tr>
						<td><b>Mc/Vendor</b></td>
						<td colspan="3">' . $vendor_mc . '</td>
					</tr>
				</table>';
        $originalCopy = '<div style="text-align:center;float:left;padding:0mm 0.7mm;">' . $topSectionO . $itemList . '</div>';

        $pdfData = $originalCopy;
        $mpdf = new \Mpdf\Mpdf(['mode' => 'utf-8', 'format' => [100, 70]]);
        $pdfFileName = $mtitle . '.pdf';
        $stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
        $mpdf->WriteHTML($stylesheet, 1);
        $mpdf->SetDisplayMode('fullpage');
        $mpdf->AddPage('P', '', '', '', '', 0, 0, 2, 2, 1, 1);
        $mpdf->WriteHTML($pdfData);
        $mpdf->Output($pdfFileName, 'I');
    }

    public function printTag($tag_type, $id)
    {
        $tagData = $this->jobcard->getTagData($id);
        $rejData = $this->processMovement->getRejCFTData(['job_trans_id' => $tagData->id, 'entry_type' => 1]);

        $vendorName = (!empty($tagData->party_name)) ? $tagData->party_name : $tagData->operator_name;
        $title = "";
        $mtitle = "";
        $revno = "";
        $qtyLabel = "";
        $qty = 0;
        if ($tag_type == "REJ") :
            $mtitle = 'Rejection at M/c';
            $revno = 'R-QC-65 (00/01.10.22)';
            $qtyLabel = "Rej Qty";
            $qty = $rejData->rej_qty;
        elseif ($tag_type == "REW") :
            $mtitle = 'Rework at M/c';
            $revno = 'R-QC-66 (00/01.10.22)';
            $qtyLabel = "RW Qty";
            $qty = $rejData->rw_qty;
        elseif ($tag_type == "SUSP") :
            $mtitle = 'Suspected At M/c';
            $revno = 'R-QC-67 (00/01.10.22)';
            $qtyLabel = "Susp. Qty";
            $qty = $rejData->hold_qty;
        endif;

        $logo = base_url('assets/images/logo.png');


        $topSection = '<table class="table">
            <tr>
                <td style="width:20%;"><img src="' . $logo . '" style="height:40px;"></td>
                <td class="org_title text-center" style="font-size:1rem;width:50%;">' . $mtitle . ' <br><small><span class="text-dark">' . $title . '</span></small></td>
                <td style="width:30%;" class="text-right"><span style="font-size:0.8rem;">' . $revno . '</td>
            </tr>
        </table>';

        $itemList = '<table class="table table-bordered vendor_challan_table">
			<tr>
				<td style="font-size:0.7rem;"><b>Job No</b></td>
				<td style="font-size:0.7rem;">' . $tagData->job_number . '</td>
				<td style="font-size:0.7rem;"><b>Date</b></td>
				<td style="font-size:0.7rem;">' . formatDate($tagData->entry_date) . '</td>
			</tr>
			<tr>
				<td style="font-size:0.7rem;"><b>Part</b></td>
				<td style="font-size:0.7rem;" colspan="3">' . $tagData->full_name . '</td>
			</tr>
			<tr>
				<td style="font-size:0.7rem;"><b>Prod Qty</b></td>
				<td style="font-size:0.7rem;">' . ($tagData->qty + $rejData->rej_qty + $rejData->rw_qty + $rejData->hold_qty) . '</td>
				<td style="font-size:0.7rem;"><b>' . $qtyLabel . '</b></td>
				<td style="font-size:0.7rem;">' . $qty . '</td>
			</tr>
			<tr>
				<td style="font-size:0.7rem;"><b>Vendor/Ope.</b></td>
				<td style="font-size:0.7rem;">' . $vendorName . '</td>
				<td style="font-size:0.7rem;"><b>M/c No</b></td>
				<td style="font-size:0.7rem;">[' . $tagData->machine_code . '] ' . $tagData->machine_name . '</td>
			</tr>
			<tr>
				<td style="font-size:0.7rem;"><b>Issue By</b></td>
				<td style="font-size:0.7rem;" colspan="3">' . $tagData->emp_name . '</td>
			</tr>
		</table>';
        $pdfData = '<div style="width:97mm;height:50mm;text-align:center;float:left;padding:0mm 0.7mm;">' . $topSection . $itemList . '</div>';

        $mpdf = new \Mpdf\Mpdf(['mode' => 'utf-8', 'format' => [100, 60]]);
        $pdfFileName = str_replace(" ", "_", str_replace("/", " ", $mtitle)) . '.pdf';
        $stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
        $mpdf->WriteHTML($stylesheet, 1);
        $mpdf->SetDisplayMode('fullpage');
        $mpdf->AddPage('P', '', '', '', '', 0, 0, 2, 2, 2, 2);
        $mpdf->WriteHTML($pdfData);
        $mpdf->Output($pdfFileName, 'I');
    }

    function printDetailedRouteCard($id)
    {
        $this->data['jobData'] = $this->jobcard->getJobcard($id);
        $jobCardData = $this->data['jobData'];
        $this->data['companyData'] = $this->jobcard->getCompanyInfo();

        
        $this->data['materialDetail'] = $this->jobMaterialIssue->getMaterialIssueData(['job_card_id'=>$id,'batch_no'=>(($jobCardData->stock_type == 1)?'batch_no':'')]);
        $this->data['inhouseProduction'] = $this->processMovement->getMovementTransactions($id, 0);
        $this->data['vendorProduction'] = $this->processMovement->getMovementTransactions($id, 4);
        $response = "";
        $logo = base_url('assets/images/logo.png');
        $this->data['letter_head'] = base_url('assets/images/letterhead-top.png');
        $this->data['letter_footer'] = base_url('assets/images/lh-footer.png');


        $process = explode(",", $jobCardData->process);
        $dataRows = array();
        $totalCompleteQty = 0;
        $totalRejectQty = 0;

        foreach ($process as $key => $value) :
            $row = new stdClass;
            $jobProcessData = $this->processMovement->getProcessWiseApprovalData($id, $value);
            $row->process_name =  (!empty($jobProcessData->in_process_name)) ? $jobProcessData->in_process_name : 'Raw Material';
            
            $operation = array();
            //$prdProcess = $this->item->getPrdProcessDataProductProcessWise(['process_id' => $value, 'item_id' => $jobCardData->product_id]);
            /*if(!empty($this->CONTROL_PLAN)){
                $pfcData = $this->controlPlan->getPfcForProcess($prdProcess->pfc_process);
                
                if (!empty($pfcData)) {
                    foreach ($pfcData as $pfc) {
                        $operation[] = '[' . $pfc->process_no . '] ' . $pfc->parameter . '';
                    }
                }
            }*/
            
            $row->operation = implode("<hr style='width:100%;margin:5px;'>", $operation);
            $row->process_id = $value;
            $row->job_id = $id;
            $row->regular_in_qty = (!empty($jobProcessData->in_qty)) ? $jobProcessData->in_qty : 0;
            $row->in_qty = (!empty($jobProcessData->in_qty)) ? $jobProcessData->in_qty : 0;
            $row->ok_qty = (!empty($jobProcessData->ok_qty)) ? $jobProcessData->ok_qty : 0;
            $row->total_rework_qty = (!empty($jobProcessData->total_rework_qty)) ? $jobProcessData->total_rework_qty : 0;
            $row->total_rejection_qty = (!empty($jobProcessData->total_rejection_qty)) ? $jobProcessData->total_rejection_qty : 0;
            $row->total_prod_qty = (!empty($jobProcessData->total_prod_qty)) ? $jobProcessData->total_prod_qty : 0;
            
            $row->pending_prod_qty = ($row->in_qty*$jobProcessData->output_qty) - $row->total_prod_qty;
            $row->start_time = $jobProcessData->start_time;
            $row->end_time = $jobProcessData->end_time;
            $row->qc_qty = (!empty($jobProcessData->qc_qty)) ? $jobProcessData->qc_qty : 0;
            $totalCompleteQty += $row->total_prod_qty;
            $dataRows[] = $row;
        endforeach;
        $this->data['processDetail'] = $dataRows;

        $pdfData = $this->load->view('production/jobcard/view', $this->data, true);
        
        $htmlHeader = '<img src="' . $this->data['letter_head'] . '" class="img">';

        $mpdf = $this->m_pdf->load();
        $pdfFileName = 'DC-REG-' . $id . '.pdf';
        $stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
        $mpdf->WriteHTML($stylesheet, 1);
        $mpdf->SetDisplayMode('fullpage');
        $mpdf->SetHTMLHeader($htmlHeader);

        $mpdf->AddPage('P', '', '', '', '', 5, 5, 35, 20, 4, 4, '', '', '', '', '', '', '', '', '', 'A4-P');
        $mpdf->WriteHTML($pdfData);
        $mpdf->Output($pdfFileName, 'I');
    }

    /* Material Return , Scrap , Used in Job */
    public function materialReturn()
    {
        $data = $this->input->post();
        $this->data['dataRow'] = $data;
        $this->data['locationData'] = $this->stockTransac->getStoreLocationList(['store_type'=>'0,15,4','group_store_opt'=>1,'final_location'=>1])['storeGroupedArray']; ;
        $this->data['batchData'] = $this->jobMaterialIssue->getMaterialIssueData(['job_card_id'=>$data['job_card_id'],'group_by'=>'batch_no']);
        $issueMtrData = $this->jobMaterialIssue->getJobRmData(['job_card_id'=>$data['job_card_id']]);
        $this->data['dataRow']['pendingQty'] = $issueMtrData->allocated_qty - ($issueMtrData->used_qty+$issueMtrData->return_qty);
        $this->data['jobData'] = $this->jobcard->getJobcard($data['job_card_id']);

        if($data['stock_type'] == 1)
        {
            $this->data['transData'] = $this->jobcard->getMaterialReturnTrans(['job_card_id' => $data['job_card_id'], 'item_id' => $data['item_id']])['resultHtml'];
            $this->load->view($this->material_return_form, $this->data);
        }
        else
        {
            $this->data['inwardData'] = $this->jobcard->getJobMaterialIssueForInward($data);
            $this->load->view($this->foundry_material_return, $this->data);
        }
    }

    public function saveMaterialReturn()
    {
        $data = $this->input->post(); 
        $data['created_by'] = $this->session->userdata('loginId');
       
        if (empty($data['qty'])){
            $errorMessage['qty'] = "Qty is required.";
        }
        if($data['stock_type'] == 2){
            if (empty($data['job_issue_id'])){
                $errorMessage['job_issue_id'] = "Foundry Inward No. is required.";
            }
            if (empty($data['batch_no'])){
                $errorMessage['batch_no'] = "Batch No is required.";
            }
            if ($data['qty'] > ($data['received_qty'] - ( $data['used_qty'] + $data['return_qty']))) {
                $errorMessage['qty'] = "Qty not available.";
            }else{
                $JobIssueData = $this->jobMaterialIssue->getMaterialIssueDetail(['id'=>$data['job_issue_id']]);
                $heatData = $this->processMovement->getHeatData(['job_card_id'=>$data['job_card_id'],'batch_no'=>$data['batch_no'],'single_row'=>1]);
                if($data['qty'] > ($heatData->in_qty-($heatData->out_qty+$heatData->rej_qty+$heatData->return_qty))){
                    $errorMessage['qty'] = "Qty not available...";
                }
            }
        }
        else{
            if (empty($data['ref_type']))
                $errorMessage['ref_type'] = "Return Type is required.";
            if ($data['ref_type'] == 10) {
                if (empty($data['location_id']))
                    $errorMessage['location_id'] = "Location is required.";
                if (empty($data['batch_no']))
                    $errorMessage['batch_no'] = "Batch No is required.";
            }
            if ($data['ref_type'] == 18) {
                if (empty($data['location_id']))
                    $errorMessage['location_id'] = "Location is required.";
            }
        }
        if (!empty($errorMessage)) {
            $this->printJson(['status' => 0, 'message' => $errorMessage]);
        } else {
            if($data['stock_type'] == 2){
                $result = $this->jobcard->saveInwardMaterialReturn($data);
            }
            else{
                $result = $this->jobcard->saveMaterialReturn($data);
            }
            $this->printJson($result);
        }
    }

    public function deleteMaterialReturn()
    {
        $data = $this->input->post();
        $result = $this->jobcard->deleteMaterialReturn($data['id']);
        $this->printJson($result);
    }

    public function updateJobQty()
    {
        $this->data['job_card_id'] = $this->input->post('id');
        $this->data['logData'] = $this->jobcard->getJobLogData($this->data['job_card_id']);
        $this->load->view($this->updateJobForm, $this->data);
    }

    public function saveJobQty()
    {
        $data = $this->input->post();
        $errorMessage = array();
        if ($data['log_type'] == -1) :
            $jobdata = $this->jobcard->getJobPendingQty($data['job_card_id']);
            $pendingQty = $jobdata->ok_qty - $jobdata->total_out_qty;
            if ($pendingQty < $data['qty']) :
                $errorMessage['qty'] = "Invalid Qty.";
            endif;
        endif;
        if (!empty($errorMessage)) :
            $this->printJson(['status' => 0, 'message' => $errorMessage]);
        else :
            $data['created_by'] = $this->session->userdata('loginId');
            $result = $this->jobcard->saveJobQty($data);
            $tbody = '';
            $i = 1;
            if (!empty($result)) :
                foreach ($result as $row) :
                    $deleteParam = $row->id . ",'Jobcard Log'";
                    $logType = ($row->log_type == 1) ? '(+) Add' : '(-) Reduce';
                    $tbody .= '<tr>
                        <td>' . $i++ . '</td>
                        <td>' . formatDate($row->log_date) . '</td>
                        <td>' . $logType . '</td>
                        <td>' . $row->qty . '</td>
                        <td><a class="btn btn-sm btn-outline-danger btn-delete permission-remove" href="javascript:void(0)" onclick="trashJobUpdateQty(' . $deleteParam . ');" datatip="Remove" flow="left"><i class="ti-trash"></i></a></td>
                    </tr>';
                endforeach;
            endif;
            $this->printJson(['status' => 1, 'tbody' => $tbody]);
        endif;
    }

    public function deleteJobUpdateQty()
    {
        $id = $this->input->post('id');
        $logdata = $this->jobcard->getJobLog($id);
        $errorMessage = '';
        if ($logdata->log_type == 1) :
            $jobdata = $this->jobcard->getJobPendingQty($logdata->job_card_id);
            $pendingQty = $jobdata->in_qty - $jobdata->out_qty;
            if ($pendingQty < $logdata->qty) :
                $errorMessage = "Sorry...! You can't delete this jobcard log because This Qty. moved to next process.";
            endif;
        endif;

        if (!empty($errorMessage)) :
            $this->printJson(['status' => 0, 'message' => $errorMessage]);
        else :
            $result = $this->jobcard->deleteJobUpdateQty($id);

            $tbody = '';
            $i = 1;
            if (!empty($result)) :
                foreach ($result as $row) :
                    $deleteParam = $row->id . ",'Jobcard Log'";
                    $logType = ($row->log_type == 1) ? '(+) Add' : '(-) Reduce';
                    $tbody .= '<tr>
                        <td>' . $i++ . '</td>
                        <td>' . formatDate($row->log_date) . '</td>
                        <td>' . $logType . '</td>
                        <td>' . $row->qty . '</td>
                        <td><a class="btn btn-sm btn-outline-danger btn-delete permission-remove" href="javascript:void(0)" onclick="trashJobUpdateQty(' . $deleteParam . ');" datatip="Remove" flow="left"><i class="ti-trash"></i></a></td>
                    </tr>';
                endforeach;
            endif;
            $this->printJson(['status' => 1, 'tbody' => $tbody]);
        endif;
    }

    public function getHandoverData()
    {
        $used_at = $this->input->post('used_at');
        $handover = '<option value="">Select</option>';
        if (empty($used_at)) :
            $empData = $this->machine->getMachineList();
            $handover .= '<option value="0">Department</option>';
            foreach ($empData as $row) :
                $handover .= "<option value='" . $row->id . "'   data-row='" . json_encode($row) . "'>[" . $row->item_code . "] " . $row->item_name . " </option>";
            endforeach;
        elseif ($used_at == 1) :
            $partyData = $this->party->getVendorList();
            foreach ($partyData as $row) :
                $handover .= "<option value='" . $row->id . "' data-row='" . json_encode($row) . "'>[" . $row->party_code . "] " . $row->party_name . " </option>";
            endforeach;
        elseif ($used_at == 2) :
            $locationData = $this->stockTransac->getStoreLocationList(['store_type'=>'0,15,2','group_store_opt'=>1,'final_location'=>1])['storeGroupedArray']; 
            if(!empty($locationData)):
                foreach ($locationData as $key=>$option) :
                    $handover .= '<optgroup label="' . $key . '">';
                    foreach ($option as $row) :
                        $handover .= '<option value="' . $row->id . '">' . $row->location . ' </option>';
                    endforeach;
                    $handover .= '</optgroup>';
                endforeach;
            endif;
        elseif ($used_at == 3) :
            $processData = $this->process->getOtherProcessList(); 
            if(!empty($processData)):
                foreach ($processData as $row) :
                    $handover .= '<option value="' . $row->id . '">' . $row->process_name . ' </option>';
                endforeach;
                   
            endif;
        endif;

        $this->printJson(['status' => 1, 'handover' => $handover]);
    }

    public function setupRequest()
    {
        $id = $this->input->post('id');
        $this->data['approvalData'] = $approvalData = $this->processMovement->getApprovalData($id);
        $this->data['machine'] = $this->processMovement->getCurrentProcessMachine(['job_card_id' => $approvalData->job_card_id, 'process_id' => $approvalData->in_process_id]);
        $this->data['machineList'] = $this->machine->getMachineList();
        $this->data['setterList'] = $this->employee->getSetterList();
        $this->data['inspectorList'] = $this->employee->getSetterInspectorList();
        $this->data['htmlData'] = $this->setupReqtransView($id);
        $this->load->view($this->setup_request, $this->data);
    }

    public function setupRequestSave()
    {
        $data = $this->input->post();
        $errorMessage = array();
        if (empty($data['machine_id']))
            $errorMessage['machine_id'] = "Machine is required.";

        if (empty($data['setter_id']))
            $errorMessage['setter_id'] = "Setter is required.";

        if (!empty($errorMessage)) :
            $this->printJson(['status' => 0, 'message' => $errorMessage]);
        else :
            $data['created_by'] = $this->session->userdata('loginId');
            $data['created_at'] = date("Y-m-d H:i:s");
            $result = $this->jobcard->setupRequestSave($data);
            $result['htmlData'] = $this->setupReqtransView($data['job_approval_id']);
            $this->printJson($result);
        endif;
    }

    public function setupReqtransView($job_approval_id)
    {
        $setupData = $this->productSetup->getSetupRequestJobApprovalWise($job_approval_id); //print_r($setupData);print_r($this->db->last_query());
        $html = "";
        if (!empty($setupData)) {
            $i = 1;
            foreach ($setupData as $row) {

                $btn = '';
                $status = "";
                if ($row->status == 0) {
                    $status = 'Pending';
                    $btn = "<button type='button' onclick='trashSetupReq(" . $row->id . "," . $row->job_approval_id . ");' class='btn btn-sm btn-outline-danger waves-effect waves-light permission-remove' title='Delete'><i class='ti-trash'></i></button>";
                }
                if ($row->status == 1) {
                    $status = ' In Process';
                }
                if ($row->status == 2) {
                    $status = ' Finish By Setter';
                }
                if ($row->status == 3) {
                    $status = 'Approved';
                }
                if ($row->status == 4) {
                    $status = 'Send For Reset up';
                }
                if ($row->status == 5) {
                    $status = ' On Hold';
                }
                if ($row->status == 6) {
                    $status = 'Accept By Inspector';
                }

                $html .= '<tr>
                    <td>' . $i++ . '</td>
                    <td>' . formatDate($row->created_at) . '</td>
                    <td>' . sprintf($row->req_prefix . "%03d", $row->req_no) . '</td>
                    <td>' . $row->emp_name . '</td>
                    <td>' . ((!empty($row->machine_code) ? '[' . $row->machine_code . '] ' : '') . $row->machine_name) . '</td>
                    <td>' . $row->qc_inspector . '</td>
                    <td>' . $status . '</td>
                    <td>' . $btn . '</td>
                </tr>';
            }
        }
        return $html;
    }

    public function trashSetupReq()
    {
        $data = $this->input->post();
        if (empty($data['id'])) :
            $this->printJson(['status' => 0, 'message' => 'Somthing went wrong...Please try again.']);
        else :
            $result = $this->jobcard->trashSetupReq($data);
            $result['htmlData'] = $this->setupReqtransView($data['job_approval_id']);
            $this->printJson($result);
        endif;
    }

    public function getProcessListForOutsource(){
        $data = $this->input->post();
        $approvalData = $this->processMovement->getApprovalData($data['job_approval_id']);
        $jobData = $this->jobcard->getJobcard($approvalData->job_card_id);
        $process = explode(",",$jobData->process);
        $nextProcessKey = array_search($approvalData->out_process_id,$process);

        $processList = '';
        foreach($process as $key => $pid):
            if($nextProcessKey <= $key):
                //$disabled = ($nextProcessKey != $key)?"disabled":"";
                $processData = $this->process->getProcess($pid);
                $processList .= '<option value="'.$pid.'">'.$processData->process_name.'</option>';
            endif;
        endforeach;

        $this->printJson(['status'=>1,'processList'=>$processList,'nextProcessKey'=>$process]);
    }
    
    public function iprQc()
    {
        $id = $this->input->post('id');
        $this->data['approvalData'] = $approvalData = $this->processMovement->getApprovalData($id);
        $this->data['machineList'] = $this->machine->getMachineList();
        $this->data['inspectorList'] = $this->employee->getLineInspectorList();
        $this->data['htmlData'] = $this->iprQcTransHtml($id);
        $this->load->view($this->ipr_qc_form, $this->data);
    }
    
    public function iprQcTransHtml($job_approval_id)
    {
        $qcData = $this->jobcard->getIprQcTransactionData(['job_approval_id'=>$job_approval_id]); 
        $html = "";
        if (!empty($qcData)) {
            $i = 1;
            foreach ($qcData as $row) {

                $btn = '';
                $btn = "<button type='button' onclick='trashIprQc(" . $row->id . "," . $row->job_approval_id . ");' class='btn btn-sm btn-outline-danger waves-effect waves-light permission-remove' title='Delete'><i class='ti-trash'></i></button>";


                $html .= '<tr>
                    <td>' . $i++ . '</td>
                    <td>' . date("d-m-Y H:i",strtotime($row->inspected_at)) . '</td>
                    <td>' . $row->emp_name . '</td>
                    <td>' . ((!empty($row->machine_id))?(((!empty($row->machine_code) ? '[' . $row->machine_code . '] ' : '') . $row->machine_name)):'NA') . '</td>
                    <td>' . floatval($row->lot_qty) . '</td>
                    <td>' . floatval($row->qc_qty) . '</td>
                    <td>' . $row->remark . '</td>
                    <td>' . $btn . '</td>
                </tr>';
            }
        }else{
            $html = '<tr><th colspan="8" class="text-center">No Data available.</th></tr>';
        }
        return $html;
    }
    
    public function saveIprQc()
    {
        $data = $this->input->post();
        $errorMessage = array();
        if ($data['machine_id'] == ""){ $errorMessage['machine_id'] = "Machine is required."; }
        
        if (empty($data['inspected_by'])){ $errorMessage['inspected_by'] = "Inspector is required."; }
        
        if (empty($data['inspected_at'])){ $errorMessage['inspected_at'] = "Inspected At is required."; }
        
        if (empty($data['lot_qty'])){ $errorMessage['lot_qty'] = "Lot Qty is required."; }
        
        if (empty($data['qc_qty'])){
            $errorMessage['qc_qty'] = "Qc Qty is required."; 
        }else{
            if($data['qc_qty'] > $data['lot_qty']){
                $errorMessage['qc_qty'] = "Qc Qty is invalid.";
            }
        }
        
        if (!empty($errorMessage)) :
            $this->printJson(['status' => 0, 'message' => $errorMessage]);
        else :
            $data['created_by'] = $this->session->userdata('loginId');
            $data['created_at'] = date("Y-m-d H:i:s");
            $result = $this->jobcard->saveIprQc($data);
            $result['htmlData'] = $this->iprQcTransHtml($data['job_approval_id']);
            $this->printJson($result);
        endif;
    }
    
    public function deleteIprQc()
    {
        $data = $this->input->post();
        if (empty($data['id'])) :
            $this->printJson(['status' => 0, 'message' => 'Somthing went wrong...Please try again.']);
        else :
            $result = $this->jobcard->deleteIprQc($data);
            $result['htmlData'] = $this->iprQcTransHtml($data['job_approval_id']);
            $this->printJson($result);
        endif;
    }
    
    function iprQcPrint($id)
    {
        $this->data['jobData']=$jobCardData = $this->jobcard->getJobcard($id);
        $this->data['companyData'] = $this->jobcard->getCompanyInfo();
        $this->data['qcData'] = $this->jobcard->getIprQcTransactionData(['job_card_id'=>$id]); 
        $logo = base_url('assets/images/logo.png');
        $this->data['letter_head'] = base_url('assets/images/letterhead-top.png');
        $this->data['letter_footer'] = base_url('assets/images/lh-footer.png');

        $pdfData = $this->load->view('production/jobcard/ipr_qc_print', $this->data, true);
        
        $htmlHeader = '<img src="' . $this->data['letter_head'] . '" class="img">';

        $mpdf = $this->m_pdf->load();
        $pdfFileName ='IPR-QC' . $id . '.pdf';
        $stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
        $mpdf->WriteHTML($stylesheet, 1);
        $mpdf->SetDisplayMode('fullpage');
        $mpdf->SetHTMLHeader($htmlHeader);
        $mpdf->AddPage('P', '', '', '', '', 5, 5, 35, 5, 4, 4, '', '', '', '', '', '', '', '', '', 'A4-P');
        $mpdf->WriteHTML($pdfData);
        $mpdf->Output($pdfFileName, 'I');
    }
    
    /* Created By :- Sweta @11/07/2023 */
    function printBlankMrc($id){
        $this->data['jobData'] = $this->jobcard->getJobcard($id,'Y'); // Param 1 = Job Card Id, 2 = Scrap Group Data Required
        $jobCardData = $this->data['jobData'];
        $this->data['companyData'] = $this->jobcard->getCompanyInfo();

        $this->data['materialDetail'] = $this->jobMaterialIssue->getMaterialIssueData(['job_card_id'=>$id,'batch_no'=>(($jobCardData->stock_type == 1)?'batch_no':'')]);
        $response = "";
        $logo = base_url('assets/images/logo.png');
        $icon = base_url('assets/images/favicon.png');
        $logo_text = base_url('assets/images/bb_text_logo.png');
        $this->data['letter_head'] = base_url('assets/images/letterhead-top.png');
        $this->data['letter_footer'] = base_url('assets/images/lh-footer.png');


        $process = explode(",", $jobCardData->process);
        $dataRows = array();
        foreach ($process as $key => $value) :
            $row = new stdClass;
            $jobProcessData = $this->processMovement->getProcessWiseApprovalData($id, $value);
            $row->process_name =  (!empty($jobProcessData->in_process_name)) ? $jobProcessData->in_process_name : 'Raw Material';
            $row->process_id = $value;
            $dataRows[] = $row;
        endforeach;
        $this->data['processDetail'] = $dataRows;

        $pdfData = $this->load->view('production/jobcard/blank_mrc_print', $this->data, true);
        $pdfData1 = $this->load->view('production/jobcard/blank_ipr_print', $this->data, true);
        
        $htmlHeader = '<table class="table">
                            <tr>
                                <td style="width:20%;"><img src="' . $icon . '" class="img" style="height:80px;"></td>
                                <th style="width:60%;color:#E11F26;font-size:2.5em;text-align:center;"><img src="' . $logo_text . '" class="img" style="height:65px;"></th>
                                <th style="width:20%;color:#4798E8;font-size:3.5em;text-align:right;">'.$this->data['jobData']->scrap_code.'</th>
                            </tr>
                        </table>';

        $mpdf = $this->m_pdf->load();
        $pdfFileName = 'DC-REG-' . $id . '.pdf';
        $stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
        $mpdf->WriteHTML($stylesheet, 1);
        $mpdf->SetDisplayMode('fullpage');
        $mpdf->SetHTMLHeader($htmlHeader);
        $mpdf->AddPage('P', '', '', '', '', 5, 5, 27, 5, 4, 4, '', '', '', '', '', '', '', '', '', 'A4-P');
        $mpdf->WriteHTML($pdfData);
        $mpdf->AddPage('P', '', '', '', '', 5, 5, 27, 5, 4, 4, '', '', '', '', '', '', '', '', '', 'A4-P');
        $mpdf->WriteHTML($pdfData1);
        $mpdf->Output($pdfFileName, 'I');
    }

    public function printJobcard(){
        $job_card_id = $this->input->post('id');
        $this->data['job_card_id'] = $job_card_id;
        $jobData = $this->jobcard->getJobcard($job_card_id);        
        $this->data['processData'] = $this->jobcard->getJobApprovalData(['process_id'=>$jobData->process,'job_card_id'=>$job_card_id]);
        $this->load->view($this->print_job_card, $this->data);
    }

    public function printPir($id,$sample_qty=10){
        $this->data['approvalData'] = $approvalData = $this->processMovement->getApprovalData($id);    
        $pfcProcess = $this->item->getPrdProcessDataProductProcessWise(['item_id' =>$approvalData->product_id, 'process_id' => $approvalData->in_process_id]);
        $this->data['paramData']=$paramData = $this->controlPlan->getCPDimenstion(['item_id'=>$approvalData->product_id,'control_method'=>'Production','pfc_id'=>$pfcProcess->pfc_process]);

        $logo = base_url('assets/images/logo.png');
        
        $party_code = (!empty($approvalData->party_code) ? "[".$approvalData->party_code."] " : "");
        $drg_no = (!empty($approvalData->drawing_no) ? $approvalData->drawing_no : "");
        $part_no = (!empty($approvalData->part_no) ? $approvalData->part_no : "");
        $drg_part = ((!empty($drg_no) && !empty($part_no)) ? "/" : "");


        $prepare = $this->employee->getEmp($approvalData->created_by);
        $prepareBy = $prepare->emp_name.' <br>('.formatDate($approvalData->created_at).')';

        $htmlHeader  = '<table class="table item-list-bb">
                    <tr>
                        <td style="width:20%;"><img src="' . $logo . '" style="max-height:50px;"></td>
                        <td class="org_title text-center" style="font-size:1.5rem;">INPROCESS INSPECTION REPORT</td>
                        <td style="width:20%;letter-spacing:0.1rem;" class="text-center"><b>MC/FO/02<br>(01/11.12.2023)</b></td>
                    </tr>
                </table>';

        $htmlFooter = '<table class="table top-table" style="margin-top:5px;">
            <tr>
                <th style="width:34%; border-top:1px solid #000;">Inspected By</th>
                <th style="width:33%; border-top:1px solid #000;">Approved By</th>
            </tr>
            <tr>
                <td colspan="2" style="text-align:right;">Page No. {PAGENO}/{nbpg}</td>
            </tr>
        </table>';
        $mpdf = new \Mpdf\Mpdf();  
        $pdfFileName = 'pir_' . $id . '.pdf';     
        $stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
        $mpdf->WriteHTML($stylesheet,1);
        $mpdf->SetDisplayMode('fullpage');
        $mpdf->SetWatermarkImage(base_url('assets/images/icon.png'),0.03,array(100,100));
        $mpdf->showWatermarkImage = true;        
      
        $pageCount = ceil($sample_qty/10);
        $i = 1;
        for($page = 1;$page<=$pageCount;$page++){
            $colspan = ($page == $pageCount && (($sample_qty - ($pageCount-1)*10) > 0))?($sample_qty - ($pageCount-1)*10):10;
            $pdfData='<table class="table item-list-bb">
                    <tr class="text-left">
                        <th style="width:15%" class="bg-light">Cust Code</th>
                        <td style="width:25%">'.(!empty($approvalData->party_name) ? $party_code.$approvalData->party_name : "").'</td>    
                        <th style="width:15%" class="bg-light">Drg No./Part No.</th>
                        <td style="width:15%">'.$drg_no.$drg_part.$part_no.'</td>
                        <th style="width:15%" class="bg-light">MRC No.</th>
                        <td style="width:15%">'.(!empty($approvalData->job_number) ? $approvalData->job_number : "").'</td>
                    </tr>
                    <tr class="text-left">
                        <th class="bg-light">Die No.</th>
                        <td>'.(!empty($approvalData->product_code) ? "[".$approvalData->product_code."] ".$approvalData->product_name : "").'</td>
                        <th class="bg-light">PIR Date</th>
                        <td></td>
                        <th class="bg-light">PIR No</th>
                        <td></td>
                    </tr>
                    <tr class="text-left">
                        <th class="bg-light">Job Qty.</th>
                        <td>'.(!empty($approvalData->job_qty) ? floatval($approvalData->job_qty) : "").'</td>
                        <th class="bg-light">Metal</th>
                        <td>'.(!empty($approvalData->material_grade) ? $approvalData->material_grade : "").'</td>
                        <th class="bg-light">Pattern No.</th>
                        <td></td>
                    </tr>
                    <tr class="text-left">
                        <th class="bg-light">Machine No.</th>
                        <td></td>
                        <th class="bg-light">PO No.</th>
                        <td>'.(!empty($approvalData->po_no) ? $approvalData->po_no : "").'</td>
                        <th class="bg-light">Setup No.</th>
                        <td>'.(!empty($approvalData->in_process_name) ? $approvalData->in_process_name : "").'</td>
                    </tr>
                    <tr class="text-left">	
                        <th class="bg-light">PO Line</th>
                        <td>'.(!empty($approvalData->po_line) ? $approvalData->po_line : "").'</td>	
                        <th class="bg-light">Description</th>
                        <td colspan="3"></td>		
                    </tr>
                </table>
                <table class="table item-list-bb" style="margin-top:4px">
                            <thead>
                                <tr class="bg-light">
                                    <th rowspan="2">Sr. No.</th>
                                    <th rowspan="2">Oper. No</th>
                                    <th rowspan="2">Product Characteristic</th>
                                    <th colspan="2" >Product Specif. <br> Tolerance</th>
                                    <th rowspan="2">Evaluation <br> Measur. Tech.</th>
                                    <th rowspan="2">Size</th>
                                    <th rowspan="2">Freq.</th>
                                    <th colspan="'.$colspan.'">Observation</th>
                                </tr>
                                <tr class="bg-light">
                                    <th>Min</th>
                                    <th>Max</th>';
                                for ($j = $i; $j < ($colspan+$i); $j++) {
                                    $pdfData.= '<th style="width:5%;">' . $j . '</th>';
                                }
            $pdfData.=  '</tr>
                            </thead>
                            <tbody>';
                                foreach ($paramData as $param) :
                                    $char_class=''; if(!empty($param->char_class)){ $char_class='<img src="' . base_url('assets/images/symbols/'.$param->char_class.'.png') . '" style="width:20px;display:inline-block;vertical-align:middle;" />'; }
                                    $other_req = (!empty($param->other_req) ? $param->other_req : '');
                            $pdfData.=  '<tr>
                                            <td >'.$param->drg_balloon_no.'</td>
                                            <td> '.$param->process_no.' '.$char_class.'</td>
                                            <td>'.$param->product_param.' '.(($param->requirement == 4) ? $other_req : '').'</td>
                                            <td>'.(($param->requirement == 1 || $param->requirement == 2) ? $param->min_req : '') .'</td>
                                            <td>'.(($param->requirement == 1 || $param->requirement == 3) ? $param->max_req : '') .'</td>
                                            <td>'. $param->ipr_measur_tech .'</td>
                                            <td>'. $param->ipr_size .'</td>
                                            <td>'. $param->ipr_freq_text .'</td>';
                                        for ($j = $i; $j < ($colspan+$i); $j++) {
                                            $pdfData.= '<td></td>';
                                        }
                                        $pdfData.=  '</tr>';
                                endforeach;
                $pdfData.=  '</tbody>
                        </table>';
            
            $mpdf->SetHTMLHeader($htmlHeader);
            $mpdf->SetHTMLFooter($htmlFooter);      
            $mpdf->AddPage('L','','','','',5,5,27,20,10,5,'','','','','','','','','','A4-L');
            $mpdf->WriteHTML($pdfData);   
            $i =$i+10;
        }
        
        $mpdf->Output($pdfFileName,'I');
    }

    public function printFir($id,$sample_qty=10){
        $this->data['approvalData'] = $approvalData = $this->processMovement->getApprovalData($id);        
        $pfcProcess = $this->item->getPrdProcessDataProductProcessWise(['item_id' =>$approvalData->product_id, 'process_id' => $approvalData->in_process_id]);
        $paramData = $this->controlPlan->getCPDimenstion(['item_id'=>$approvalData->product_id,'control_method'=>'FIR','pfc_id'=>$pfcProcess->pfc_process]);

        $logo = base_url('assets/images/logo.png');
        
        $prepare = $this->employee->getEmp($approvalData->created_by);
        $prepareBy = $prepare->emp_name.' <br>('.formatDate($approvalData->created_at).')';

        $htmlHeader  = '<table class="table">
                    <tr>
                        <td style="width:15%;"><img src="' . $logo . '" style="max-height:40px;"></td>
                        <td class="org_title text-center" style="font-size:1.5rem;">FINAL INSPECTION REPORT</td>
                        <td style="width:15%;"></td>
                    </tr>
                </table>';

        $htmlFooter = '<table class="table top-table" style="margin-top:5px;">
                <tr>
                  
                    <th style="width:34%; border-top:1px solid #000;">Inspected By</th>
                    <th style="width:33%; border-top:1px solid #000;">Approved By</th>
                </tr>
                <tr>
                    <td colspan="2" style="text-align:right;">Page No. {PAGENO}/{nbpg}</td>
                </tr>
            </table>';

        $mpdf = new \Mpdf\Mpdf();   
        $pdfFileName = 'fir_' . $id . '.pdf';     
        $stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
        $mpdf->WriteHTML($stylesheet,1);
        $mpdf->SetDisplayMode('fullpage');
        $mpdf->SetWatermarkImage(base_url('assets/images/icon.png'),0.03,array(100,100));
        $mpdf->showWatermarkImage = true;   
        
        $pageCount = ceil($sample_qty/10);
        $i = 1;
        for($page = 1;$page<=$pageCount;$page++){
            $colspan = ($page == $pageCount && (($sample_qty - ($pageCount-1)*10) > 0))?($sample_qty - ($pageCount-1)*10):10;
            $pdfData='
                <table class="table item-list-bb">
                    <tr class="text-left">
                        <th style="width:15%" class="bg-light">Part Description</th>
                        <td style="width:20%">'.(!empty($approvalData->product_name) ? $approvalData->product_name : "").'</td>
                        <th style="width:10%" class="bg-light">P.O. No.</th>
                        <td style="width:15%">'.(!empty($approvalData->po_no) ? $approvalData->po_no : "").'</td>      
                        <th style="width:10%" class="bg-light">Material Spec.</th>
                        <td style="width:10%">'.(!empty($approvalData->material_grade) ? $approvalData->material_grade : "").'</td>
                        <th style="width:10%" class="bg-light">Date</th>
                        <td style="width:10%"></td>
                    </tr>
                    <tr class="text-left">
                        <th class="bg-light">Drg No.</th>
                        <td>'.(!empty($approvalData->drawing_no) ? $approvalData->drawing_no : "").'</td>         
                        <th class="bg-light">Rev. No.</th>
                        <td></td>
                        <th class="bg-light">P.O. Qty.</th>
                        <td>'.(!empty($approvalData->po_qty) ? floatval($approvalData->po_qty) : "").'</td>
                        <th class="bg-light">PO Line</th>
                        <td>'.(!empty($approvalData->po_line) ? $approvalData->po_line : "").'</td>                        
                    </tr>
                    <tr class="text-left">
                        <th class="bg-light">FIR Number</th>
                        <td>'.(!empty($approvalData->fir_number) ? $approvalData->fir_number : "").'</td>
                        <th class="bg-light">Die/ Pattern No.</th>
                        <td>'.(!empty($approvalData->product_code) ? $approvalData->product_code : "").'</td>
                        <th class="bg-light">Inspected Qty.</th>
                        <td></td>
                        <th class="bg-light">Accepted Qty.</th>
                        <td></td>
                    </tr>
                </table>

                <table class="table item-list-bb" style="margin-top:5px;">
                    <thead>
                        <tr class="bg-light">
                            <th rowspan="2">Balloon <br> No.</th>
                            <th rowspan="2">Drawing Dimension</th>
                            <th rowspan="2">Min.</th>
                            <th rowspan="2">Max.</th>
                            <th colspan="'.$colspan.'">Actual Dimension</th>
                            <th rowspan="2">Measuring Instrument</th>
                            <th rowspan="2">Remarks</th>
                        </tr>
                        <tr class="bg-light">';
                            for ($j = $i; $j < ($colspan+$i); $j++) {
                                $pdfData.= '<th style="width:5%;">' . $j . '</th>';
                            }
                $pdfData.=  '</tr>
                                </thead>
                                <tbody>';

                                    foreach ($paramData as $param) :
                                        $other_req = (!empty($param->other_req) ? $param->other_req : '');
                                $pdfData.=  '<tr>
                                                <td >'.$param->drg_balloon_no.'</td>
                                                <td>'.$param->product_param.' '.(($param->requirement == 4) ? $other_req : '').'</td>
                                                <td>'.(($param->requirement == 1 || $param->requirement == 2) ? $param->min_req : '') .'</td>
                                                <td>'.(($param->requirement == 1 || $param->requirement == 3) ? $param->max_req : '') .'</td>';
                                            for ($j = $i; $j < ($colspan+$i); $j++) {
                                                $pdfData.= '<td></td>';
                                            }
                                            $pdfData.=  '<td>'.$param->fir_measur_tech.'</td> <td></td>';
                                            $pdfData.=  '</tr>';
                                    endforeach;
                
                $pdfData.=  '</tbody>
                        </table>';

            $mpdf->SetHTMLHeader($htmlHeader);
            $mpdf->SetHTMLFooter($htmlFooter);      
            $mpdf->AddPage('L','','','','',5,5,27,20,10,5,'','','','','','','','','','A4-L');
            $mpdf->WriteHTML($pdfData);   
            $i =$i+10;
        }        
        
        $mpdf->Output($pdfFileName,'I');
    }

    public function completJobcard()
    {
        $id = $this->input->post('id');
        $this->data['job_card_id'] = $id;
        $this->load->view($this->complete_job_form, $this->data);
    }

    public function saveCompletedJobcard()
    {
        $data = $this->input->post();
        $errorMessage = array();
        if (empty(trim($data['fir_remark']))){
            $errorMessage['fir_remark'] = "Remark is required.";
        }
        if($_FILES['fir_file']['name'] != null || !empty($_FILES['fir_file']['name'])):
            $this->load->library('upload');
            $_FILES['userfile']['name']     = $_FILES['fir_file']['name'];
            $_FILES['userfile']['type']     = $_FILES['fir_file']['type'];
            $_FILES['userfile']['tmp_name'] = $_FILES['fir_file']['tmp_name'];
            $_FILES['userfile']['error']    = $_FILES['fir_file']['error'];
            $_FILES['userfile']['size']     = $_FILES['fir_file']['size'];
            
            $imagePath = realpath(APPPATH . '../assets/uploads/fir_file/');
            $config = ['file_name' => time()."fir_file_".$data['id']."_".$_FILES['userfile']['name'],'allowed_types' => '*','max_size' => 10240,'overwrite' => FALSE, 'upload_path'	=>$imagePath];

            $this->upload->initialize($config);
            if (!$this->upload->do_upload()):
                $errorMessage['fir_file'] = $this->upload->display_errors();
                $this->printJson(["status"=>0,"message"=>$errorMessage]);
            else:
                $uploadData = $this->upload->data();
                $data['fir_file'] = $uploadData['file_name'];
            endif;
        else:
            $errorMessage['fir_file'] = "File is required.";
        endif; 
        if (!empty($errorMessage)) :
            $this->printJson(['status' => 0, 'message' => $errorMessage]);
        else :
            $data['order_status'] = 4;
            $result = $this->jobcard->changeJobStatus($data);
            
            $this->printJson($result);
        endif;
    }
}