<?php $this->load->view('includes/header'); ?>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header text-center">
                        <h4><u>Hardness Test Report</u></h4>
                    </div>
                    <div class="card-body">
                        <form id="saveTestReport">
                            <div class="col-md-12">
                                <div class="row">
                                    <input type="hidden" name="id" id="id" value="<?=!empty($mainData->id)?$mainData->id:""?>" />
                                    <input type="hidden" name="entry_type" id="entry_type" value="<?=!empty($mainData->entry_type)?$mainData->entry_type:1?>" />

									<div class="col-md-2 form-group">
                                        <label for="report_number">Report No.</label>
                                        <input type="text" name="report_number" id="report_number" class="form-control req" value="<?=!empty($mainData->report_number)?$mainData->report_number:sprintf("%04d",$nextReportNo)?>" readonly />
                                        <input type="hidden" name="report_no" id="report_no" value="<?=!empty($mainData->report_no)?$mainData->report_no:$nextReportNo?>" />
									</div>

									<div class="col-md-2 form-group">
										<label for="report_date">Report Date</label>
                                        <input type="date" id="report_date" name="report_date" class=" form-control" value="<?=!empty($mainData->report_date)?$mainData->report_date:date("Y-m-d")?>" />	
									</div>

									<div class="col-md-3 form-group">
										<label for="party_id">Customer</label>
										<select name="party_id" id="party_id" class="form-control single-select req">
											<option value="">Select Customer</option>
											<?php
												foreach($customerData as $row):
													$selected = (!empty($mainData->party_id) && $mainData->party_id == $row->id)?"selected":"";
													echo "<option value='".$row->id."' ".$selected.">".(!empty($row->party_code)?'['.$row->party_code.'] ':'').$row->party_name."</option>";
												endforeach;
											?>
										</select>
									</div>

                                    <div class="col-md-3 form-group">
										<label for="item_id">Product</label>
										<select name="item_id" id="item_id" class="form-control single-select req">
											<option value="">Select Product</option>
											<?php
												foreach($itemData as $row):
													$selected = (!empty($mainData->item_id) && $mainData->item_id == $row->id)?"selected":"";
													echo "<option value='".$row->id."' ".$selected.">".(!empty($row->full_name)?$row->full_name:$row->item_code." ".$row->item_name)."</option>";
												endforeach;
											?>
										</select>
									</div>

									<div class="col-md-2 form-group">
										<label for="job_card_id">Job Card</label>
										<select name="job_card_id" id="job_card_id" class="form-control single-select req">
											<option value="">Select Job Card</option>
											<?php
												if(!empty($options)){
													echo $options;
												}
											?>
										</select>
									</div>

                                    <div class="col-md-2 form-group">
										<label for="testing_date">Testing Date</label>
                                        <input type="date" id="testing_date" name="testing_date" class=" form-control" value="<?=!empty($mainData->testing_date)?$mainData->testing_date:date("Y-m-d")?>" />	
									</div>

									<div class="col-md-2 form-group">
										<label for="po_no">PO No.</label>
										<input type="text" name="po_no" id="po_no" class="form-control" value="<?=!empty($mainData->po_no)?$mainData->po_no:""?>" />
									</div>

									<div class="col-md-2 form-group">
										<label for="po_qty">PO Qty.</label>
										<input type="text" name="po_qty" id="po_qty" class="form-control floatOnly req" value="<?=!empty($mainData->po_qty)?$mainData->po_qty:""?>" />
									</div>

                                    <div class="col-md-2 form-group">
										<label for="dispatch_qty">Dispatch Qty.</label>
										<input type="text" name="dispatch_qty" id="dispatch_qty" class="form-control floatOnly" value="<?=!empty($mainData->dispatch_qty)?$mainData->dispatch_qty:""?>" />
									</div>
									
                                    <div class="col-md-4 form-group">
										<label for="instrument">Instrumet Utilized</label>
										<input type="text" name="instrument" id="instrument" class="form-control" value="<?=!empty($mainData->instrument)?$mainData->instrument:""?>" />
									</div>

                                    <div class="col-md-3 form-group">
										<label for="calibration_status">Calibration Status</label>
										<input type="text" name="calibration_status" id="calibration_status" class="form-control" value="<?=!empty($mainData->calibration_status)?$mainData->calibration_status:""?>" />
									</div>

                                    <div class="col-md-3 form-group">
										<label for="test_method">Test Method</label>
										<input type="text" name="test_method" id="test_method" class="form-control" value="<?=!empty($mainData->test_method)?$mainData->test_method:""?>" />
									</div>

                                    <div class="col-md-4 form-group">
										<label for="tested_by">Tested By</label>
										<select name="tested_by" id="tested_by" class="form-control single-select req">
											<option value="">Select Employee</option>
											<?php
												foreach($empData as $row):
													$selected = (!empty($mainData->tested_by) && $mainData->tested_by == $row->id)?"selected":"";
													echo "<option value='".$row->id."' ".$selected.">".$row->emp_name."</option>";
												endforeach;
											?>
										</select>
									</div>

                                    <div class="col-md-2 form-group">
										<button type="button" class="btn waves-effect btn-outline-info mt-30 addReport"><i class="fa fa-plus"></i> Add Report</button>
									</div>

									<?php
									if(!empty($transData)){
										?>
										<div class="col-md-12 form-group">
											<hr>
											<table class="table table-bordered">
												<thead>
													<tr class="text-center thead-info">
														<th colspan="3">TESTING RESULT</th>
													</tr>
													<tr class="text-center thead-info">
														<th style="width:20%">Sample Location</th>
														<th style="width:40%">Hardness<br>HRC / HB</th>
														<th style="width:40%">Requirement Hardness HRC / HB</th>
													</tr>
												</thead>
												<tbody id="tbodyData">
													<?php
													$i=1;
													foreach($transData as $row){
														echo '<tr class="text-center">
																<td>'.$i.'</td>
																<td>
																	<input type="text" name="hardness[]" id="hardness" class="form-control text-center floatOnly" value="'.(!empty($row->hardness)?$row->hardness:"").'" />
																</td>';
																if($i==1){
																echo '<td rowspan="'.count($transData).'">
																		<input type="text" name="req_hardness" id="req_hardness" class="form-control text-center" value="'.(!empty($mainData->req_hardness)?$mainData->req_hardness:"").'" />
																	</td>';
																}
														echo '</tr>';
														$i++;
													}
													echo '<tr>
															<th class="text-center">Remarks : </th>
															<td colspan="2">
																<input type="text" name="remark" id="remark" class="form-control" value="'.(!empty($mainData->remark)?$mainData->remark:"").'" />
															</td>
														</tr>';
													?>
												</tbody>
											</table>
										</div>
										<?php
									}
									?>
                                    <div class="col-md-12 form-group reportData">
                                        <hr>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr class="text-center thead-info">
                                                    <th colspan="3">TESTING RESULT</th>
                                                </tr>
                                                <tr class="text-center thead-info">
                                                    <th style="width:20%">Sample Location</th>
                                                    <th style="width:40%">Hardness<br>HRC / HB</th>
                                                    <th style="width:40%">Requirement Hardness HRC / HB</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tbodyData">

                                            </tbody>
                                        </table>
                                    </div>
								
								</div>
							</div>
                        </form>
                    </div>
                    <div class="card-footer">
                        <div class="col-md-12">
                            <button type="button" class="btn waves-effect waves-light btn-outline-success float-right save-form" onclick="saveTestReport('saveTestReport');" ><i class="fa fa-check"></i> Save</button>
                            <a href="<?=base_url($headData->controller)?>" class="btn waves-effect waves-light btn-outline-secondary float-right save-form" style="margin-right:10px;"><i class="fa fa-times"></i> Cancel</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>        
    </div>
</div>

<?php $this->load->view('includes/footer'); ?>

<script>
$(document).ready(function(){
    $(".reportData").hide();
    $(document).on('click','.addReport',function(){
        var po_qty = $("#po_qty").val();
        if (po_qty == "" || po_qty == "0") {
            $(".po_qty").html("PO qty is required.");            
        }else{
            $.ajax({
                url: base_url + controller + '/getReportData',
                data: { po_qty:po_qty },
                type: "POST",
                dataType: 'json',
                success: function(data) {
                    $(".reportData").show();
                    $("#tbodyData").html(data.tbodyData);
                }
            });
        }
    });

	$(document).on('change','#item_id',function(){
		var item_id = $(this).val();
		$.ajax({
			url: base_url + controller + '/getJobCardList',
			data: { item_id:item_id },
			type: "POST",
			dataType: 'json',
			success: function(data) {
				$("#job_card_id").html("");
				$("#job_card_id").html(data.options);
				$("#job_card_id").comboSelect();
			}
		});
	});
});

function saveTestReport(formId){
	var fd = $('#'+formId).serialize();
	$.ajax({
		url: base_url + controller + '/save',
		data:fd,
		type: "POST",
		dataType:"json",
	}).done(function(data){
		if(data.status===0){
			$(".error").html("");
			$.each( data.message, function( key, value ) {
				$("."+key).html(value);
			});
		}else if(data.status==1){
			toastr.success(data.message, 'Success', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
            window.location = data.url;
		}else{
			toastr.error(data.message, 'Error', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
		}				
	});
}
</script>