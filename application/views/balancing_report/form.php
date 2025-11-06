<?php $this->load->view('includes/header'); ?>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header text-center">
                        <h4><u>Balancing Report</u></h4>
                    </div>
                    <div class="card-body">
                        <form id="saveTestReport">
                            <div class="col-md-12">
                                <div class="row">
                                    <input type="hidden" name="id" id="id" value="<?=!empty($dataRow->id) ? $dataRow->id : ""?>" />
                                    <input type="hidden" name="job_trans_id" id="job_trans_id" value="<?=!empty($dataRow->job_trans_id) ? $dataRow->job_trans_id : $job_trans_id?>" />
                                    <input type="hidden" name="entry_type" id="entry_type" value="<?=!empty($dataRow->entry_type) ? $dataRow->entry_type : 2?>" />

									<div class="col-md-2 form-group">
                                        <label for="report_number">Report No.</label>
                                        <input type="text" name="report_number" id="report_number" class="form-control req" value="<?=!empty($dataRow->report_number) ? $dataRow->report_number : sprintf("%04d",$nextReportNo)?>" readonly />
                                        <input type="hidden" name="report_no" id="report_no" value="<?=!empty($dataRow->report_no) ? $dataRow->report_no : $nextReportNo?>" readonly />
									</div>

									<div class="col-md-2 form-group">
										<label for="report_date">Issue Date</label>
                                        <input type="date" id="report_date" name="report_date" class=" form-control" value="<?=!empty($dataRow->report_date) ? ($dataRow->report_date) : date("Y-m-d")?>" />	
									</div>

									<div class="col-md-4 form-group">
										<label for="party_id">Customer</label>
										<select name="party_id" id="party_id" class="form-control single-select req">
											<option value="">Select Customer</option>
											<?php
												foreach($customerData as $row):
													$selected = ((!empty($dataRow->party_id) && $dataRow->party_id == $row->id) ? "selected" : "");
													echo "<option value='".$row->id."' ".$selected.">".(!empty($row->party_code)?'['.$row->party_code.'] ':'').$row->party_name."</option>";
												endforeach;
											?>
										</select>
									</div>

                                    <div class="col-md-4 form-group">
										<label for="item_id">Component Description</label>
										<input type="text" id="item_name" class="form-control req" value="<?=(!empty($itemData->full_name)?$itemData->full_name:$itemData->item_code." ".$itemData->item_name)?>" readOnly />
										<input type="hidden" name="item_id" id="item_id" value="<?=!empty($dataRow->item_id) ? $dataRow->item_id : $itemData->id?>">
									</div>

									<div class="col-md-2 form-group">
										<label for="rev_no">Rev No.</label>
										<input type="text" name="rev_no" id="rev_no" class="form-control" value="<?=!empty($dataRow->rev_no) ? $dataRow->rev_no : ""?>" />
									</div>

									<div class="col-md-2 form-group">
										<label for="testing_date">Rev Date</label>
										<input type="date" id="testing_date" name="testing_date" class=" form-control" value="<?=!empty($dataRow->testing_date) ? ($dataRow->testing_date) : date("Y-m-d")?>" />	
									</div>

									<div class="col-md-2 form-group">
										<label for="po_no">PO No.</label>
										<input type="text" name="po_no" id="po_no" class="form-control" value="<?=!empty($dataRow->po_no) ? $dataRow->po_no : $jobTransData->po_no?>" readOnly />
									</div>

                                    <div class="col-md-2 form-group">
										<label for="instrument">PO Line</label>
                                        <input type="text" id="instrument" name="instrument" class="form-control" value="<?=!empty($dataRow->instrument) ? ($dataRow->instrument) : $jobTransData->po_line?>" readOnly />	
									</div>

									<div class="col-md-4 form-group">
										<label for="calibration_status">Component Wt. (kg)</label>
                                        <input type="text" id="calibration_status" name="calibration_status" class="form-control floatOnly" value="<?=!empty($dataRow->calibration_status) ? ($dataRow->calibration_status) : ""?>" />	
									</div>

									<div class="col-md-4 form-group">
										<label for="test_method">Balancing done at Speed (RPM)</label>
                                        <input type="text" id="test_method" name="test_method" class="form-control floatOnly" value="<?=!empty($dataRow->test_method) ? ($dataRow->test_method) : ""?>" />	
									</div>

									<div class="col-md-4 form-group">
										<label for="req_hardness">Diameter</label>
                                        <input type="text" id="req_hardness" name="req_hardness" class="form-control floatOnly" value="<?=!empty($dataRow->req_hardness) ? ($dataRow->req_hardness) : ""?>" />	
									</div>

									<div class="col-md-4 form-group">
										<label for="tested_by">Inspected By</label>
										<select name="tested_by" id="tested_by" class="form-control single-select req">
											<option value="">Select Employee</option>
											<?php
												foreach($empData as $row):
													$selected = ((!empty($dataRow->tested_by) && $dataRow->tested_by == $row->id) ? "selected" : "");
													echo "<option value='".$row->id."' ".$selected.">".$row->emp_name."</option>";
												endforeach;
											?>
										</select>
									</div>

									<div class="col-md-12 form-group">
										<hr>
										<table class="table item-list-bb">
											<tr class="thead-info text-center">
												<th style="width:10%">SR. No.</th>
												<th style="width:25%">Component Sr. No.</th>
												<th style="width:15%">Residual Unbalance</th>
												<th style="width:25%">Operator Sign.</th>
												<th style="width:25%">Supervisor Sign.</th>
											</tr>
											<?php
											if(!empty($qty)){
												if(empty($transData)){
													for($i=1; $i<=$qty; $i++){	
														?>
														<tr>
															<td class="text-center"><?=$i?></td>
															<td><input type="hidden" name="trans_id[]" id="trans_id" class="form-control text-center" value="">
																<input type="text" name="hardness[]" id="hardness" class="form-control text-center floatOnly" value="">
															</td>
															<td><input type="text" name="res_unbalance[]" id="res_unbalance" class="form-control text-center" value=""></td>
															<td>
																<select name="operator[]" id="operator" class="form-control single-select req">
																	<option value="">Select Operator</option>
																	<?php
																		foreach($empData as $row):
																			//$selected = ((!empty($dataRow->operator) && $dataRow->operator == $row->id) ? "selected" : "");
																			echo "<option value='".$row->id."'>".$row->emp_name."</option>";
																		endforeach;
																	?>
																</select>
															</td>
															<td>
																<select name="supervisor[]" id="supervisor" class="form-control single-select req">
																	<option value="">Select Supervisor</option>
																	<?php
																		foreach($empData as $row):
																		//	$selected = ((!empty($dataRow->supervisor) && $dataRow->supervisor == $row->id) ? "selected" : "");
																			echo "<option value='".$row->id."'>".$row->emp_name."</option>";
																		endforeach;
																	?>
																</select>
															</td>
														</tr>
														<?php
													}
												}elseif(!empty($transData)){
													$j =1;
												foreach($transData as $row){
													?>
													<tr>
														<td class="text-center"><?=$j++?></td>
														<td>
															<input type="hidden" name="trans_id[]" id="trans_id" class="form-control text-center" value="<?=$row->id?>">
															<input type="text" name="hardness[]" id="hardness" class="form-control text-center floatOnly" value="<?=$row->hardness?>">
														</td>
														<td><input type="text" name="res_unbalance[]" id="res_unbalance" class="form-control text-center" value="<?=$row->res_unbalance?>"></td>
														<td>
															<select name="operator[]" id="operator" class="form-control single-select req">
																<option value="">Select Operator</option>
																<?php
																	foreach($empData as $emp):
																		$selected = ((!empty($row->operator) && $row->operator == $emp->id) ? "selected" : "");
																		echo "<option value='".$emp->id."' ".$selected.">".$emp->emp_name."</option>";
																	endforeach;
																?>
															</select>
														</td>
														<td>
															<select name="supervisor[]" id="supervisor" class="form-control single-select req">
																<option value="">Select Supervisor</option>
																<?php
																	foreach($empData as $emp):
																		$selected = ((!empty($row->supervisor) && $row->supervisor == $emp->id) ? "selected" : "");
																		echo "<option value='".$emp->id."' ".$selected.">".$emp->emp_name."</option>";
																	endforeach;
																?>
															</select>
														</td>
													</tr>
												<?php
												}
											}
										}
											?>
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