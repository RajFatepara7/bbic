z<?php $this->load->view('includes/header'); ?>
<style>
	.countSalary{width:100px;}
</style>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header text-center">
                        <h4><u>Payroll View</u></h4>
                    </div>
                    <div class="card-body">
                        <form autocomplete="off" id="savePayRoll">
                            <div class="row">
                                <input type="hidden" name="payroll_type" id="payroll_type" value="">
                                <div class="col-md-2 form-group">
                                    <label for="emp_category">Category</label>
                                    <select name="emp_category" id="emp_category" class="form-control single-select">
                                        <option value="0">ALL Category</option>
                                        <?php
                                            foreach($categoryData as $row):
                                                echo '<option value="'.$row->id.'">'.$row->category.'</option>';
                                            endforeach;
                                        ?>
                                    </select>
                                    <div class="error dept_id"></div>
                                </div>
                                <div class="col-md-2 form-group">
                                    <label for="emp_type">Emp. Type</label>
                                    <select name="emp_type" id="emp_type" class="form-control single-select">
                                        <option value="0">All</option>
                                        <option value="1">Permanent</option>
                                        <option value="2">Trainee/Temporary</option>
                                    </select>
                                </div>
                                <div class="col-md-2 form-group">
                                    <label for="on_role_type">Emp. Status</label>
                                    <select name="on_role_type" id="on_role_type" class="form-control single-select">
										<option value="0">ALL</option>
										<option value="1">ON ROLE</option>
										<option value="2">OFF ROLE</option>
									</select>	
                                </div>
                                <div class="col-md-2 form-group">
                                    <label for="dept_id">Department</label>
                                    <select name="dept_id" id="dept_id" class="form-control single-select">
                                        <option value="0">ALL Department</option>
                                        <?php
                                            foreach($deptRows as $row):
                                                echo '<option value="'.$row->id.'">'.$row->name.'</option>';
                                            endforeach;
                                        ?>
                                    </select>
                                    <div class="error dept_id"></div>
                                </div>
                                <div class="col-md-2 form-group">
                                    <label for="format_id">CTC Format</label>
                                    <select name="format_id" id="format_id" class="form-control single-select req " >
                                        <option value="">Select Type</option>
                                        <?php
                                            foreach($ctcFormat as $row):
                                                echo '<option value="'.$row->id.'">'.$row->format_name.'</option>';
                                            endforeach;
                                        ?>
                                    </select>
                                    <div class="error format_id"></div>
                                </div>
                                <div class="col-md-2 form-group">
                                    <label for="month">Month</label>
                                    <select name="month" id="month" class="form-control single-select req">
                                        <option value="">Select Month</option>
                                        <?php
                                            foreach($monthList as $row):
                                                $selected = ((!empty($month) && $row == $month)?"selected":"");
                                                echo '<option value="'.$row.'" '.$selected.'>'.date("F-Y",strtotime($row)).'</option>';
                                            endforeach;
                                        ?>
                                    </select>
                                    <div class="error month"></div>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label for="pla_id">Primary Approver</label>
                                    <select name="pla_id" id="pla_id" class="form-control single-select">
										<?php
										    echo '<option value="0">ALL</option>';
										    if(in_array($this->userRole,[-1,1,7])):
    											foreach($empList as $row):
    												if(!empty($row->id)):
    												    $selected='';
    												    if(!in_array($this->userRole,[-1,1,7])):
                                                            $selected = ($this->loginId == $row->id)?'selected':''; 
                                                        endif;
    													echo '<option value="'.$row->id.'" '.$selected.'>['.$row->emp_code.'] '.$row->emp_name.'</option>';
    												endif;
    											endforeach;
										    endif;
										?>
									</select>									
                                </div>
                                <div class="col-md-3 form-group">
                                    <label for="fla_id">Final Approver</label>
                                    <select name="fla_id" id="fla_id" class="form-control single-select">
										<?php
										    echo '<option value="0">ALL</option>';
										    if(in_array($this->userRole,[-1,1,7])):
    											foreach($empList as $row):
    												if(!empty($row->id)):
    												    $selected='';
    												    if(!in_array($this->userRole,[-1,1,7])):
                                                            $selected = ($this->loginId == $row->id)?'selected':''; 
                                                        endif;
    													echo '<option value="'.$row->id.'" '.$selected.'>['.$row->emp_code.'] '.$row->emp_name.'</option>';
    												endif;
    											endforeach;
										    endif;
										?>
									</select>
                                </div>
                                <div class="col-md-2 form-group">
                                    <label for="ledger_id">Select Ledger</label>
                                    <select name="ledger_id" id="ledger_id" class="form-control single-select req" tabindex="-1">
                                        <option value="1" selected>CASH</option>
                                        <!-- <option value="2">BANK</option> -->
                                    </select>
                                    <div class="error ledger_id"></div>
                                </div>
                                <div class="col-md-2 form-group">
                                    <label>&nbsp;</label>
                                    <button type="button" class="btn waves-effect waves-light btn-success btn-block loadSalaryData" data-payroll_type="2">Load</button>
                                </div>
                                <!-- <div class="col-md-2 form-group">
                                    <label>&nbsp;</label>
                                    <button type="button" class="btn waves-effect waves-light btn-info btn-block loadSalaryData" data-payroll_type="1">Load (On Paper)</button>
                                </div> -->
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-12 form-group">
                                    <div class="row form-group">
                                        <div class="error approved_emp_id"></div>
                                        <div class="table-responsive ">
                                            <table id="empSalary" class="table table-striped jpExcelTable jpDataTable ">
                                                <thead class="thead-info" id="empSalaryHead">
                                                    <tr>
                                                        <th style="width:30px;">#</th>
                                                        <th>Employee Name</th>
                                                        <!-- <th style="width:100px;">Total Days</th> -->
                                                        <th style="width:100px;">Pay Days</th>
                                                        <th style="width:100px;">Present <br> Days</th>
                                                        <th style="width:100px;">Absent <br> Days</th>
                                                        <th style="width:100px;">Week Off</th>
                                                        <th style="width:100px;">Gross Salary</th>
                                                        <th style="width:100px;">Advance</th>
                                                        <th style="width:100px;">Loan</th>
                                                        <th style="width:100px;">Net Salary</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="empSalaryData">
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer">
                        <div class="col-md-4 float-right form-group">
                            <button type="button" class=" btn waves-effect waves-light btn-outline-success float-right save-form" onclick="savePayRollApproval();" ><i class="fa fa-check"></i> Approve</button>
                            <a href="<?= base_url($headData->controller) ?>" class="btn waves-effect waves-light btn-outline-secondary float-right save-form" style="margin-right:10px;"><i class="fa fa-arrow-left"></i> Go Back</a>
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
    viewDataTable("empSalary");
    $(document).on('click','.loadSalaryData',function(){
        var payroll_type = $(this).data('payroll_type'); $("#payroll_type").val(payroll_type);
        var emp_category = $("#emp_category :selected").val();
        var emp_type = $("#emp_type :selected").val();
        var on_role_type = $("#on_role_type :selected").val();
        var dept_id = $("#dept_id :selected").val();
        var format_id = $("#format_id :selected").val();
        var month = $("#month :selected").val();
        var pla_id = $("#pla_id :selected").val();
        var fla_id = $("#fla_id :selected").val();
        var valid = 1;

        if(dept_id == ""){ $(".dept_id").html("Department is required."); valid = 0; }
        if(format_id == ""){ $(".format_id").html("CTC Format is required."); valid = 0; }
        if(month == ""){ $(".month").html("Month is required."); valid = 0; }

        if(valid == 1){
            $.ajax({
                url:base_url + controller + '/getEmployeeSalaryData',
                type: 'post',
                data : {payroll_type:payroll_type, emp_category:emp_category, emp_type:emp_type, on_role_type:on_role_type, dept_id:dept_id, format_id:format_id, month:month, pla_id:pla_id, fla_id:fla_id, view:1},
                dataType:'json',
                success:function(data){
                    $('#empSalary').DataTable().clear().destroy();
                    $("#empSalaryHead").html("");
                    $("#empSalaryHead").html(data.emp_salary_head);
                    $("#empSalaryData").html("");
                    $("#empSalaryData").html(data.emp_salary_html);    
                    viewDataTable("empSalary");

                    var totalCheckBox = $('.approval:checkbox').length;
                    var selectedCheckBox = $('.approval:checkbox:checked').length;
                    if(totalCheckBox == selectedCheckBox){
                        $(".masterApproval").prop('checked',true);
                    }else{
                        $(".masterApproval").prop('checked',false);
                    }
                }
            });
        }
    });

    $(document).on('click','.masterApproval',function(){
        if($(this).prop('checked') == true){
            $(".approval").prop('checked',true);
        }else{
            $(".approval").prop('checked',false);
        }
    });

    $(document).on('click','.approval',function(){
        var totalCheckBox = $('.approval:checkbox').length;
        var selectedCheckBox = $('.approval:checkbox:checked').length;
        if(totalCheckBox == selectedCheckBox){
            $(".masterApproval").prop('checked',true);
        }else{
            $(".masterApproval").prop('checked',false);
        }
    });
});

function savePayRollApproval(){
    var format_id = $("#format_id :selected").val();
    var month = $("#month :selected").val();
    var approved_emp_id = $(".approval:checkbox:checked").map(function () { return $(this).val(); }).get();
    var unapproved_emp_id = $(".approval:checkbox:not(:checked)").map(function () { return $(this).val(); }).get() | "";

    var formData = {format_id:format_id,month:month,approved_emp_id:approved_emp_id,unapproved_emp_id:unapproved_emp_id};

    $.ajax({
		url: base_url + controller + '/savePayrollApproval',
		data:formData,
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
            //window.location = base_url + controller;
		}else{
			toastr.error(data.message, 'Error', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
		}				
	});
}

function exportData(file_type="pdf"){
    var payroll_type = $("#payroll_type").val();
    var dept_id = $("#dept_id :selected").val();
    var format_id = $("#format_id :selected").val();
    var month = $("#month :selected").val();
    var emp_category = $("#emp_category :selected").val();
    var emp_type = $("#emp_type :selected").val();
    var on_role_type = $("#on_role_type :selected").val();
    var pla_id = $("#pla_id :selected").val();
    var fla_id = $("#fla_id :selected").val();
    var valid = 1;

    if(dept_id == ""){ $(".dept_id").html("Department is required."); valid = 0; }
    if(format_id == ""){ $(".format_id").html("CTC Format is required."); valid = 0; }
    if(month == ""){ $(".month").html("Month is required."); valid = 0; }

    if(valid == 1){
        var postData = {payroll_type: payroll_type, emp_category:emp_category, emp_type:emp_type, on_role_type:on_role_type, dept_id:dept_id, format_id:format_id, month:month, pla_id:pla_id, fla_id:fla_id,file_type:file_type};

        window.open(base_url + controller + '/getEmployeeSalaryData/' + encodeURIComponent(window.btoa(JSON.stringify(postData))), '_blank').focus();

        /* if(file_type == 'excel2'){
            var postData = {payroll_type: payroll_type, emp_category:emp_category, emp_type:emp_type, on_role_type:on_role_type, dept_id:dept_id, format_id:format_id, month:month, file_type:file_type};

            window.open(base_url + controller + '/getEmployeeActualSalaryData/' + encodeURIComponent(window.btoa(JSON.stringify(postData))), '_blank').focus();
        }else{
            var postData = {payroll_type: 1, emp_category:emp_category, emp_type:emp_type, on_role_type:on_role_type, dept_id:dept_id, format_id:format_id, month:month, file_type:"excel"};

            window.open(base_url + controller + '/getEmployeeSalaryData/' + encodeURIComponent(window.btoa(JSON.stringify(postData))), '_blank').focus();
        } */
    }
}

function viewDataTable(tableId){
	var table = $('#'+tableId).DataTable( {
		lengthChange: false,
		responsive: true,
		'stateSave':false,
		retrieve: true,
		//pageLength: 100,
        paging: false,
        order:[],
        "columnDefs": [
            { orderable: false, targets: [0] }							
        ],
		buttons: [ 
            //'pageLength', 
            {text: 'PDF',action: function ( e, dt, node, config ) {exportData('pdf');}}, 
            {text: 'Excel',action: function ( e, dt, node, config ) {exportData('excel');}},
            //{text: 'Excel 2',action: function ( e, dt, node, config ) {exportData('excel2');}}
        ]
	});
	table.buttons().container().appendTo( '#'+tableId+'_wrapper .col-md-6:eq(0)' );
	return table;
};
</script>
