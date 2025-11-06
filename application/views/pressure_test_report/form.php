<?php $this->load->view('includes/header'); ?>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header text-center">
                        <h4><u>Pressure Test Report</u></h4>
                    </div>
                    <div class="card-body">
                        <form id="saveTestReport">
                            <div class="col-md-12">
                                <div class="row">
                                    <input type="hidden" name="id" id="id" value="<?=!empty($dataRow->id) ? $dataRow->id : ""?>" />
                                    <input type="hidden" name="job_trans_id" id="job_trans_id" value="<?=!empty($dataRow->job_trans_id) ? $dataRow->job_trans_id : $jobTransData->id?>" />
                                    <input type="hidden" name="entry_type" id="entry_type" value="<?=!empty($dataRow->entry_type) ? $dataRow->entry_type : 3?>" />

									<div class="col-md-2 form-group">
                                        <label for="report_number">Report No.</label>
                                        <input type="text" name="report_number" id="report_number" class="form-control req" value="<?=!empty($dataRow->report_number) ? $dataRow->report_number : sprintf("%03d",$nextReportNo).'/'.$this->shortYear?>" readonly />
                                        <input type="hidden" name="report_no" id="report_no" value="<?=!empty($dataRow->report_no) ? $dataRow->report_no : $nextReportNo?>" readonly />
									</div>

									<div class="col-md-2 form-group">
										<label for="report_date">Report Date</label>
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
										<label for="item_id">Product</label>
										<input type="text" id="item_name" class="form-control req" value="<?=!empty($jobTransData->full_name) ? $jobTransData->full_name : ""?>" readOnly />
										<input type="hidden" name="item_id" id="item_id" value="<?=!empty($dataRow->item_id) ? $dataRow->item_id : $jobTransData->item_id?>">
									</div>

									<div class="col-md-2 form-group">
										<label for="po_no">PO No.</label>
										<input type="text" name="po_no" id="po_no" class="form-control" value="<?=!empty($dataRow->po_no) ? $dataRow->po_no : $jobTransData->item_id?>" readOnly />
									</div>

                                    <div class="col-md-2 form-group">
										<label for="testing_date">PO Date</label>
                                        <input type="date" id="testing_date" name="testing_date" class="form-control" value="<?=!empty($dataRow->testing_date) ? ($dataRow->testing_date) : date("Y-m-d")?>" />	
									</div>
									
									<div class="col-md-2 form-group">
										<label for="part_condition">Condition of Part</label>
										<select name="part_condition" id="part_condition" class="form-control single-select">
											<option value="">Select Condition</option>
											<option value="1" <?=(!empty($dataRow->part_condition) && $dataRow->part_condition == 1) ? "selected" : ""?>>Casting</option>
											<option value="2" <?=(!empty($dataRow->part_condition) && $dataRow->part_condition == 2) ? "selected" : ""?>>Machined</option>
										</select>
									</div>

									<div class="col-md-2 form-group">
										<label for="test_type">Type of Test</label>
										<select name="test_type" id="test_type" class="form-control single-select">
											<option value="">Select Type</option>
											<option value="1" <?=(!empty($dataRow->test_type) && $dataRow->test_type == 1) ? "selected" : ""?>>Hydrostatic</option>
											<option value="2" <?=(!empty($dataRow->test_type) && $dataRow->test_type == 2) ? "selected" : ""?>>Pneumatic</option>
										</select>
									</div>

									<div class="col-md-2 form-group">
										<label for="instrument">Test Pressure</label>
										<input type="text" name="instrument" id="instrument" class="form-control" value="<?=!empty($dataRow->instrument) ? $dataRow->instrument : ""?>" />
									</div>

									<div class="col-md-2 form-group">
										<label for="test_method">Test Temperature</label>
										<input type="text" name="test_method" id="test_method" class="form-control" value="<?=!empty($dataRow->test_method) ? $dataRow->test_method : ""?>" />
									</div>

									<div class="col-md-3 form-group">
										<label for="calibration_status">Medium</label>
										<input type="text" name="calibration_status" id="calibration_status" class="form-control" value="<?=!empty($dataRow->calibration_status) ? $dataRow->calibration_status : ""?>" />
									</div>

									<div class="col-md-3 form-group">
										<label for="req_hardness">Holding Time for Casing</label>
										<input type="text" name="req_hardness" id="req_hardness" class="form-control" value="<?=!empty($dataRow->req_hardness) ? $dataRow->req_hardness : ""?>" />
									</div>

									<div class="col-md-3 form-group">
										<label for="test_result">Test Results</label>
										<select name="test_result" id="test_result" class="form-control single-select">
											<option value="">Select Result</option>
											<option value="1" <?=(!empty($dataRow->test_result) && $dataRow->test_result == 1) ? "selected" : ""?>>Accepted</option>
											<option value="2" <?=(!empty($dataRow->test_result) && $dataRow->test_result == 2) ? "selected" : ""?>>Not Accepted</option>
										</select>
									</div>

									<div class="col-md-3 form-group">
										<label for="tested_by">Prepared By</label>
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
										<label for="remark">Remarks</label>
										<input type="text" name="remark" id="remark" class="form-control" value="<?=!empty($dataRow->remark) ? $dataRow->remark : ""?>" />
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