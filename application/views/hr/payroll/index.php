<?php $this->load->view('includes/header'); ?>
<style>
#payrollTable hr{
    margin : 0px !important;
}
</style>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-2">
                                <h4 class="card-title">Payroll</h4>
                            </div>
                            <div class="col-md-10">                                
                                <a href="<?=base_url($headData->controller."/loadSalaryForm")?>" class="btn waves-effect waves-light btn-outline-primary float-right permission-write"><i class="fa fa-plus"></i> Make Salary</a>
                                <a href="<?=base_url($headData->controller."/viewSalary")?>" class="btn waves-effect waves-light btn-outline-success float-right permission-write"><i class="fa fa-eye"></i> View Salary</a>

                                <?php
                                    if(in_array($this->loginId,[1,396,79])):
                                        echo '<button type="button" class="btn btn-outline-info waves-effect float-right .print_dialog" data-toggle="modal" data-target="#print_dialog"><i class="fa fa-print"></i> Collection PDF</button>';

                                        $attendParam = "{'id' : 0, 'modal_id' : 'modal-lg', 'form_id' : 'manualAttendance', 'title' : 'Manual Attendance', 'fnedit' : 'manualAttendance', 'fnsave' : 'saveManualAttendance'}";

                                        echo '<a href="javascript:void(0);" class="btn btn-outline-dark waves-effect waves-light float-right" onclick="edit('.$attendParam.');"><i class="fa fa-plus"></i> Manual Attendance</a>';                                       
                                    endif;
                                ?>
                            </div>                             
                        </div>                                         
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id='payrollTable' class="table table-bordered ssTable bt-switch1" data-url="/getDTRows"></table>
                        </div>
                    </div>
                </div>
            </div>
        </div>        
    </div>
</div>

<div class="modal fade" id="print_dialog" data-backdrop="static" data-keyboard="false">
	<div class="modal-dialog" style="min-width:30%;">
		<div class="modal-content animated zoomIn border-light">
			<div class="modal-header bg-light">
				<h5 class="modal-title text-dark"><i class="fa fa-print"></i> Print Options</h5>
				<button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<form id="printModel" method="post" action="<?=base_url($headData->controller.'/pointCollectionPDF')?>">
				<div class="modal-body">
					<div class="col-md-12">
						<div class="row">

                            <div class="col-md-6 form-group">
                                <label for="file_type">File Type</label>
                                <select name="file_type" id="file_type" class="form-control single-select req">
                                    <option value="pdf">PDF</option>
                                    <option value="excel">EXCEL</option>
                                </select>
                                <div class="error file_type"></div>
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="report_type">Report Type</label>
                                <select name="report_type" id="report_type" class="form-control single-select req">
                                    <option value="">Select Type</option>
                                    <option value="3">Summary</option>
                                    <option value="5">Cover Print (Paid List)</option>
                                </select>
                                <div class="error report_type"></div>
                            </div>

                            <div class="col-md-6 form-group" id="empCategory">
                                <label for="emp_category">Category</label>
                                <select name="emp_category" id="emp_category" class="form-control single-select req">
                                    <option value="0">ALL Category</option>
                                    <?php
                                        foreach($categoryData as $row):
                                            echo '<option value="'.$row->id.'">'.$row->category.'</option>';
                                        endforeach;
                                    ?>
                                </select>
                                <div class="error emp_category"></div>
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="month">Month</label>
                                <select name="month" id="month" class="form-control single-select req">
                                    <option value="">Select Month</option>
                                    <?php
                                        foreach($monthList as $row):
                                            $selected = (!empty($month) && $row == $month)?"selected":"";
                                            echo '<option value="'.$row.'" '.$selected.'>'.date("F-Y",strtotime($row)).'</option>';
                                        endforeach;
                                    ?>
                                </select>
                                <div class="error month"></div>
                            </div>                            

						</div>
					</div>
				</div>
				<div class="modal-footer">
					<a href="#" data-dismiss="modal" class="btn btn-secondary"><i class="fa fa-times"></i> Close</a>
					<button type="button" class="btn btn-success" id="print"><i class="fa fa-print"></i> Print</button>
				</div>
			</form>
		</div>
	</div>
</div>

<?php $this->load->view('includes/footer'); ?>

<script>
$(document).ready(function(){
    $(document).on('click','.print_dialog',function(){ $("#printModel #file_type").trigger('change'); });
    $(document).on('change',"#printModel #file_type",function(){
        var html = '<option value="">Select Type</option>';
        if($(this).val() == "pdf"){
            html += '<option value="3">Summary</option>';
            html += '<option value="5">Cover Print</option>';
            $("#empCategory").show();
        }else{
            html += '<option value="2">Salary Sheet</option>';
            html += '<option value="3">PAYMENT - BANK</option>';
            html += '<option value="4">PAYMENT - BANK BY CASH</option>';
            html += '<option value="5">PAYMENT - CASH</option>';
            $("#empCategory").hide();
        }

        $("#printModel #report_type").html("");
        $("#printModel #report_type").html(html);
        $("#printModel #report_type").comboSelect();
    });

    $(document).on("click","#print",function () {
        $("#printModel .error").html("");

        if($("#printModel #file_type").val() == ""){ $("#printModel .file_type").html("Please Select File Type."); }
        if($("#printModel #month").val() == ""){ $("#printModel .month").html("Please Select Month."); }
        if($("#printModel #report_type").val() == ""){ $("#printModel .report_type").html("Please Select Print Type."); }

        var errorCount = $('#printModel .error:not(:empty)').length;
        if(errorCount == 0){
            // Clone the form and submit it in a new tab
            var form = $('<form action="'+$("#printModel").attr('action')+'" method="POST" target="_blank">');
            form.append($('<input type="hidden" name="month" value="' + $("#printModel #month").val() + '">'));
            form.append($('<input type="hidden" name="emp_category" value="' + $("#printModel #emp_category").val() + '">'));
            form.append($('<input type="hidden" name="category_name" value="' + $("#printModel #emp_category :selected").text() + '">'));
            form.append($('<input type="hidden" name="report_type" value="' + $("#printModel #report_type").val() + '">'));
            form.append($('<input type="hidden" name="file_type" value="' + $("#printModel #file_type").val() + '">'));
            form.appendTo("body");
            form.submit();

            $('#printModel')[0].reset();
            $('#printModel .single-select').comboSelect();
            $("#printModel .error").html("");
            $("#print_dialog").modal('hide');
        }
    });
});
</script>
