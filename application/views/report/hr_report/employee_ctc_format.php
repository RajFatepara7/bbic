<?php $this->load->view('includes/header'); ?>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <h4 class="card-title"><?=$pageHeader?></h4>
                            </div>
                        </div>
                        <hr>
						<div class="row reportFilter">
							<div class="col-md-12">
                                <div class="input-group">
                                    <input type="hidden" name="payroll_type" id="payroll_type" value="">
                                    <select name="emp_category" id="emp_category" class="form-control single-select" style="width:13%;margin-bottom:0px;">
										<option value="0">ALL Category</option>
										<?php
											foreach($categoryData as $row):
												echo '<option value="'.$row->id.'">'.$row->category.'</option>';
											endforeach;
										?>
									</select>
                                    <select name="emp_type" id="emp_type" class="form-control single-select req " style="width:13%;margin-bottom:0px;">
                                        <option value="0">All</option>
                                        <option value="1">Permanent</option>
                                        <option value="2">Trainee/Temporary</option>
                                    </select>
                                    <select name="on_role_type" id="on_role_type" class="form-control single-select" style="width:13%;margin-bottom:0px;">
										<option value="0">ALL</option>
										<option value="1">ON ROLE</option>
										<option value="2">OFF ROLE</option>
									</select>	
                                    <select name="dept_id" id="dept_id" class="form-control single-select req" style="width:18%;margin-bottom:0px;">
                                        <option value="0">All Department</option>
                                        <?php
                                            foreach($deptRows as $row):
                                                echo '<option value="'.$row->id.'" >'.$row->name.'</option>';
                                            endforeach;
                                        ?>
                                    </select>									
                                    <select name="format_id" id="format_id" class="form-control single-select req " style="width:18%;margin-bottom:0px;">
                                        <option value="">Select Type</option>
                                        <?php
                                            foreach($ctcFormat as $row):
                                                echo '<option value="'.$row->id.'" >'.$row->format_name.'</option>';
                                            endforeach;
                                        ?>
                                    </select>		
                                    
                                    <button type="button" class="btn waves-effect waves-light btn-success loadSalaryData" data-payroll_type="2">Load (Actual)</button>
                                    <button type="button" class="btn waves-effect waves-light btn-info loadSalaryData" data-payroll_type="1">Load (On Paper)</button>
								</div>
                            </div>      
						</div>                                
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id='reportTable' class="table table-striped table-bordered">
								<thead class="thead-info" id="theadData">
									<tr>
                                        <th style="width:30px;">Employee Code</th>
                                        <th style="width:150px;">Employee Name</th>
                                        <th style="width:100px;">Total Days</th>
                                        <th style="width:100px;">Gross Salary</th>
                                        <th style="width:100px;">Grand Total - CTC</th>
                                        <th style="width:100px;">Net Salary</th>
									</tr>
								</thead>
								<tbody id="tbodyData"></tbody>
							</table>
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
    reportTable("reportTable");
    $(document).on('click','.loadSalaryData',function(){
        var payroll_type = $(this).data('payroll_type'); $("#payroll_type").val(payroll_type);
        var emp_category = $("#emp_category :selected").val();
        var emp_type = $("#emp_type :selected").val();
        var on_role_type = $("#on_role_type :selected").val();
        var dept_id = $("#dept_id :selected").val();
        var format_id = $("#format_id :selected").val();
        var valid = 1;

        if(valid == 1){
            $.ajax({
                url:base_url + controller + '/getEmployeeCTCFormat',
                type: 'post',
                data : {payroll_type:payroll_type, emp_category:emp_category, emp_type:emp_type, on_role_type:on_role_type, dept_id:dept_id, format_id:format_id},
                dataType:'json',
                success:function(data){
                    $('#reportTable').DataTable().clear().destroy();
                    $("#theadData").html("");
                    $("#theadData").html(data.emp_salary_head);
                    $("#tbodyData").html("");
                    $("#tbodyData").html(data.emp_salary_html);    
                    reportTable("reportTable");
                }
            });
        }
    });
});

function reportTable(){
	var reportTable = $('#reportTable').DataTable({
		responsive: true,
		//'stateSave':true,
		"autoWidth" : false,
		order:[],
		pageLength:25,
		language: { search: "" },
		lengthMenu: [
            [ 10, 25, 50, 100, -1 ],[ '10 rows', '25 rows', '50 rows', '100 rows', 'Show all' ]
        ],
		dom: "<'row'<'col-sm-7'B><'col-sm-5'f>>" +"<'row'<'col-sm-12't>>" + "<'row'<'col-sm-5'i><'col-sm-7'p>>",
		buttons: [ 'pageLength', 'excel', {text: 'Refresh',action: function ( e, dt, node, config ) {$(".loadSalaryData").trigger('click');}}]
	});
	reportTable.buttons().container().appendTo( '#reportTable_wrapper toolbar' );
	$('#reportTable_filter .form-control-sm').css("width","97%");
	$('#reportTable_filter .form-control-sm').attr("placeholder","Search.....");
	$('.dataTables_filter').css("text-align","left");
	$('#reportTable_filter label').css("display","block");
	$('.btn-group>.btn:first-child').css("border-top-right-radius","0");
	$('.btn-group>.btn:first-child').css("border-bottom-right-radius","0");

	return reportTable;
}
</script>