<?php $this->load->view('includes/header'); ?>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header text-center">
                        <h4><u>Outsource</u></h4>
                    </div>
                    <div class="card-body">
                        <form id="vendorChallanForm">
                            <input type="hidden" name="challan_id" id="challan_id" value="0" />
                            <div class="row">
								<div class="col-md-2">
                                    <label for="trans_date">Challan Date</label>
                                    <input type="date" name="trans_date" id="trans_date" class="form-control float-right req" value="<?= date('Y-m-d') ?>">
                                </div>
								<div class="col-md-4">
                                    <label for="vendor_id">Vendor</label>
                                    <select name="vendor_id" id="vendor_id" class="form-control single-select req">
                                        <option value="">Select Vendor</option>
                                        <?php
                                        if(!empty($vendorList)){
                                            foreach($vendorList as $row){
                                                $selected = (!empty($vendor_id) && $vendor_id== $row->id)?'selected':'';
                                                ?>
                                                <option value="<?=$row->id?>" <?=$selected?>><?=$row->party_name?></option>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-2 form-group">
                                    <label for="lr_no">L.R No.</label>
                                    <input type="text" name="lr_no" id="lr_no" class="form-control" value="<?=(!empty($dataRow->lr_no)) ? $dataRow->lr_no : '' ?>" />
                                </div>
                                <div class="col-md-2 form-group">
                                    <label for="lr_date">L.R. Date</label>
                                    <input type="date" name="lr_date" id="lr_date" class="form-control req" value="<?= !empty($dataRow->lr_date) ? $dataRow->lr_date : date("Y-m-d") ?>">
                                </div>
                                <div class="col-md-2 form-group">
                                    <label for="nature_of_process">Nature Of Process</label>
                                    <input type="text" name="nature_of_process" id="nature_of_process" class="form-control" value="<?=(!empty($dataRow->nature_of_process)) ? $dataRow->nature_of_process : '' ?>" />
                                </div>
                                
                                <div class="col-md-2 form-group">
                                    <label for="driver_name">Drive</label>
                                    <input type="text" name="driver_name" id="driver_name" class="form-control" value="<?=(!empty($dataRow->driver_name)) ? $dataRow->driver_name : '' ?>" />
                                </div>
                                <div class="col-md-2 form-group">
                                    <label for="transporter">Transporter</label>
                                    <input type="text" name="transporter" id="transporter" class="form-control" value="<?=(!empty($dataRow->transporter)) ? $dataRow->transporter : '' ?>" />
                                </div>
                                <div class="col-md-2 form-group">
                                    <label for="vehicle_no">Vehicle No.</label>
                                    <input type="text" name="vehicle_no" id="vehicle_no" class="form-control" value="<?=(!empty($dataRow->vehicle_no)) ? $dataRow->vehicle_no : '' ?>" />
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="remark">Remark</label>
                                    <input type="text" name="remark" id="remark" class="form-control" value="">
                                </div>
                               
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <div class="error orderError"></div><br>
                                        <table id='outsourceTransTable' class="table table-bordered jpDataTable colSearch">
                                            <thead class="thead-info">
                                                <tr class="text-center">
                                                    <th class="text-center" style="width:5%;">#</th>
                                                    <th class="text-center" style="width:10%;">Job No.</th>
                                                    <th class="text-center" style="width:10%;">Job Date</th>
                                                    <th class="text-center" style="width:15%;">Product</th>
                                                    <th class="text-center" style="width:15%;">Process</th>
                                                    <!-- <th class="text-center" style="width:5%;">Batch No</th> -->
                                                    <th class="text-center" style="width:5%;">Ok Qty.</th>
                                                    <th class="text-center" style="width:5%;">Pending Qty.</th>
                                                    <th style="width:12%;">Challan Qty.</th>
                                                    <th style="width:5%;">Casting Price</th>
                                                    <th style="width:10%;">HSN Code</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if (!empty($resultData)) {
                                                    $i=1;
                                                    foreach ($resultData as $row) {
                                                        echo '<tr>
                                                        <td class="text-center">
                                                            <input type="checkbox" id="md_checkbox_' . $i . '" name="id[]" class="filled-in chk-col-success challanCheck" data-rowid="' . $i . '" value="' . $row->id . '"  ><label for="md_checkbox_' . $i . '" class="mr-3"></label>
                                                        </td>
                                                        <td class="text-center">' . $row->job_number . '</td>
                                                        <td class="text-cente">' . formatDate($row->job_date) . '</td>
                                                        <td class="text-center">' . $row->item_code.' '.$row->item_name . '</td>
                                                        <td class="text-center">' . $row->outsource_process_name . '</td>
                                                        
                                                        <td class="text-center">' . floatVal($row->qty) . '</td>
                                                        <td class="text-center">' . $row->pending_qty . '</td>
                                                        <td class="text-center">
                                                            <input type="hidden" id="pending_qty' . $row->id . '" value="' . floatVal($row->pending_qty) . '">                   
                                                           
                                                            
                                                            <div class="input-group-append">
                                                                <input type="text" id="ch_qty' . $row->id . '" name="ch_qty[]" data-rowid="'.$i.'" class="form-control challanQty floatOnly checkRow'.$i.'" value="0" disabled readonly>
                                                                <button type="button" class="btn btn-success addBatchData checkRow'.$i.'" data-job_card_id="'.$row->job_card_id.'" data-btn_id="'.$row->id.'" disabled>
                                                                    <i class="fas fa-plus"></i>
                                                                </button>
                                                                <input type="hidden" name="ch_batch_qty[]" id="ch_batch_qty'.$row->id.'" class="checkRow'.$i.'" data-rowid="'.$i.'" disabled>
                                                                <input type="hidden" name="ch_batch_no[]" id="ch_batch_no'.$row->id.'" class="checkRow'.$i.'" data-rowid="'.$i.'" disabled>
                                                            </div>
                                                            <div class="error chQty' . $row->id . '"></div>
                                                        </td>
														<td class="text-center">
                                                            <input type="text" id="ch_price' . $i . '" name="ch_price[]" data-rowid="'.$i.'" class="form-control chPrice floatOnly checkRow'.$i.'" value="0" disabled>
                                                            <div class="error chPrice' . $row->id . '"></div>
                                                        </td>
                                                        <td class="text-center">
                                                            <input type="text" id="hsn_code' . $i . '" name="hsn_code[]" data-rowid="'.$i.'" class="form-control numericOnly checkRow'.$i.'" value="'.(!empty($row->hsn_code) ? $row->hsn_code : '').'" disabled>
                                                            <div class="error hsn_code' . $row->id . '"></div>
                                                        </td>
                                                    </tr>';
                                                        $i++;
                                                    }
                                                } else {
                                                ?>
                                                    <tr>
                                                        <td colspan="9" class="text-center">No data available in table</td>
                                                    </tr>
                                                <?php
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer">
						<div class="row">
							<div class="col-md-12">
								<button type="button" class="btn waves-effect waves-light btn-outline-success float-right save-form" onclick="saveChallan('vendorChallanForm');"><i class="fa fa-check"></i> Save</button>
								<a href="<?= base_url('production/outsource/pendingForChallan') ?>" class="btn waves-effect waves-light btn-outline-secondary float-right save-form" style="margin-right:10px;"><i class="fa fa-times"></i> Cancel</a>
							</div>
						</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="challanodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel1" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content animated slideDown">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLabel1">Add Challan Qty</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">

                <input type="hidden" id="batch_ref_id" value="">
                <div class="col-md-12 form-group">
                    <div class="table-responsive">
                        <div class="error batchError"></div>
                        <table class="table table-bordered jpDataTable">
                            <thead class="thead-info">
                                <tr class="text-center">
                                    <th class="text-center" style="width:5%;">#</th>
                                    <th>Batch No</th>
                                    <th>Batch Qty</th>
                                    <th>Challan Qty(Nos).</th>
                                </tr>
                            </thead>
                            <tbody id="outsourceTransData">
                            </tbody>
                        </table>
                    </div>
                </div>
               
            </div>
            <div class="modal-footer">
                <button type="button" class="btn waves-effect waves-light btn-outline-secondary" data-dismiss="modal"><i class="fa fa-times"></i> Close</button>
                <button type="button" class="btn waves-effect waves-light btn-outline-success btn-convert " onclick="setChallanQty()" ><i class="fa fa-check"></i> Save</button>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('includes/footer'); ?>
<script>
    $(document).ready(function() {
        $(document).on('click','.addBatchData',function(){
        
            
            var job_card_id = $(this).data('job_card_id');
            var job_trans_id = $(this).data('btn_id');
            $("#outsourceTransData").html("");
            $('#batch_ref_id').val("");
            if (job_card_id) {
                $.ajax({
                    url: base_url + controller + '/getJobMaterilIssueData',
                    data: {
                        job_card_id: job_card_id,
                        job_trans_id: job_trans_id,
                    },
                    type: "POST",
                    dataType: 'json',
                    success: function(data) {
                        $("#outsourceTransData").html(data.tbodyData);
                        $('#batch_ref_id').val(job_trans_id);
                        $("#challanodal").modal(); 	
                    }
                });
            }
        });

        $(document).on("click", ".challanCheck", function() {
            var id = $(this).data('rowid');
            $(".error").html("");
            if (this.checked) {
                $(".checkRow" + id).removeAttr('disabled');
            } else {
                $(".checkRow" + id).attr('disabled', 'disabled');
            }
        });

        
        $(document).on("keyup", ".challanQty", function() {
            var id = $(this).data('rowid');
            var ch_qty = $("#ch_qty" + id).val();
            var out_qty = $("#pending_qty" + id).val();
            if (parseFloat(ch_qty) > parseFloat(out_qty)) {
                $("#ch_qty" + id).val('0');
            }
        });

    });

    function setChallanQty(){
        var job_trans_id = $("#batch_ref_id").val();
        var batchNos = $("input[name='batch_no[]']").map(function(){return $(this).val();}).get();
        var batchQtys = $("input[name='batch_qty[]']").map(function(){return $(this).val();}).get();
        var batch_no = batchNos.join(',');
        var batch_qty = batchQtys.join(',');
       
        var chQty = 0
        $.each(batchQtys,function(){chQty += parseFloat(this) || 0;});
        var pending_qty = $("#pending_qty"+job_trans_id).val();
        if(chQty > pending_qty){
            $(".batchError").html("Qty is invalid");
        }else{
            $("#outsourceTransData").html("");
            $('#batch_ref_id').val("");
            $("#ch_batch_qty"+job_trans_id).val(batch_qty);
            $("#ch_batch_no"+job_trans_id).val(batch_no);
            $("#ch_qty"+job_trans_id).val(chQty);
            $("#challanodal").modal('hide');
        }  
    }

    
    function saveChallan(formId) {
        var fd = $('#' + formId)[0];
        var formData = new FormData(fd);
        $.ajax({
            url: base_url + controller + '/save',
            data: formData,
            processData: false,
            contentType: false,
            type: "POST",
            dataType: "json",
        }).done(function(data) {
            if (data.status === 0) {
                $(".error").html("");
                $.each(data.message, function(key, value) {
                    $("." + key).html(value);
                });
            } else if (data.status == 1) {
                toastr.success(data.message, 'Success', {
                    "showMethod": "slideDown",
                    "hideMethod": "slideUp",
                    "closeButton": true,
                    positionClass: 'toastr toast-bottom-center',
                    containerId: 'toast-bottom-center',
                    "progressBar": true
                });
                window.location = base_url + controller;
            } else {
                toastr.error(data.message, 'Error', {
                    "showMethod": "slideDown",
                    "hideMethod": "slideUp",
                    "closeButton": true,
                    positionClass: 'toastr toast-bottom-center',
                    containerId: 'toast-bottom-center',
                    "progressBar": true
                });
            }
        });
    }
</script>