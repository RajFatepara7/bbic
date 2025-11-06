<?php $this->load->view('includes/header'); ?>
<style>
	.countSalary{width:100px;}
</style>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header text-center">
                        <h4><u>Payroll Entry</u></h4>
                    </div>
                    <div class="card-body">
                        <form autocomplete="off" id="savePayRoll">
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label for="dept_id">Department</label>
                                    <select name="dept_id" id="dept_id" class="form-control single-select req">
                                        <option value="0">ALL Department</option>
                                        <?php
                                            foreach($deptRows as $row):
                                                $selected = (!empty($salaryData) && $salaryData[0]->dept_id == $row->id)?"selected":"";
                                                echo '<option value="'.$row->id.'" '.$selected.'>'.$row->name.'</option>';
                                            endforeach;
                                        ?>
                                    </select>
                                    <div class="error dept_id"></div>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label for="month">Month</label>
                                    <select name="month" id="month" class="form-control single-select req">
                                        <option value="">Select Month</option>
                                        <?php
                                            foreach($monthList as $row):
                                                $selected = (!empty($salaryData) && $salaryData[0]->month == $row)?"selected":((!empty($month) && $row == $month)?"selected":"");
                                                echo '<option value="'.$row.'" '.$selected.'>'.date("F-Y",strtotime($row)).'</option>';
                                            endforeach;
                                        ?>
                                    </select>
                                    <div class="error month"></div>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label for="ledger_id">Select Ledger</label>
                                    <select name="ledger_id" id="ledger_id" class="form-control single-select req" tabindex="-1">
                                        <option value="1" selected>CASH IN HAND</option>
                                    </select>
                                    <div class="error ledger_id"></div>
                                </div>
                                <div class="col-md-2 form-group">
                                    <label>&nbsp;</label>
                                    <button type="button" class="btn waves-effect waves-light btn-success btn-block loadSalaryData"  > Load</button>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-12 form-group">
                                    <div class="row form-group">
                                        <div class="table-responsive ">
                                            <table id="empSalary" class="table table-striped jpExcelTable">
                                                <thead class="thead-info" id="empSalaryHead">
                                                    <tr class="text-center">
                            						<th>Emp Code</th>
                            						<th>Emp Name</th>
                            						<th>Working<br>Days</th>
                            						<th>Present</th>
                            						<th>Absent</th>
                            						<th>Hours</th>
                            						<th>Wages/Day</th>
                            						<th>Total<br>Earning</th>
                            						<th>OT</th>
                            						<th>OT<br>Rate</th>
                            						<th>OT<br>Amount</th>
                            						<th>Other<br>Allowances</th>
                            						<th>Night<br>Allowance 1</th>
                            						<th>Night<br>Allowance 2</th>
                            						<th>Gross Salary</th>
                            						<th>Other<br>Deduction</th>
                            						<th>Advance</th>
                            						<th>Loan EMI</th>
                            						<th>Canteen</th>
                            						<th>PF</th>
                            						<th>PT</th>
                            						<th>Net Salary</th>
                            					</tr>
                                                </thead>
                                                <tbody id="empSalaryData"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="hidden_inputs"></div>
                        </form>
                    </div>
                    <div class="card-footer">
                        <div class="col-md-2 float-right form-group">
                            <!--<button type="button" class=" btn waves-effect waves-light btn-outline-success btn-block save-form" onclick="savePayRoll('savePayRoll');" ><i class="fa fa-check"></i> Save</button>-->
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
       
        var dept_id = $("#dept_id :selected").val();
        var format_id = $("#format_id :selected").val();
        var month = $("#month :selected").val();
        var valid = 1;

        if(dept_id == ""){ $(".dept_id").html("Department is required."); valid = 0; }
        if(format_id == ""){ $(".format_id").html("CTC Format is required."); valid = 0; }
        if(month == ""){ $(".month").html("Month is required."); valid = 0; }

        if(valid == 1){
            $.ajax({
                url:base_url + controller + '/getEmployeeSalaryData',
                type: 'post',
                data : {dept_id:dept_id, format_id:format_id, month:month,view:0},
                dataType:'json',
                success:function(data){
                    $('#empSalary').DataTable().clear().destroy();
                    $("#empSalaryHead").html("");
                    $("#empSalaryHead").html(data.emp_salary_head);
                    $("#empSalaryData").html("");
                    $("#empSalaryData").html(data.emp_salary_html); 
                    $(".hidden_inputs").html(data.hidden_inputs); 
                    viewDataTable("empSalary");
                }
            });
        }
    });
    $(document).on('keyup change','.calcNetPay',function(){
        var id = $(this).data('id');
        var basic_salary = $("#basic_salary"+id).val() || 0;
        var ot_sal = $("#ot_sal"+id).val() || 0;
        var other_all = $("#other_all_"+id).val() || 0;
        var night_all_1 = $("#night_all_1"+id).val() || 0;
        var night_all_2 = $("#night_all_2"+id).val() || 0;
        var gross_sal = $("#gross_sal"+id).val() || 0;
        var other_deduction = $("#other_deduction_"+id).val() || 0;
        var advance_salary = $("#advance_salary"+id).val() || 0;
        var loan_emi = $("#loan_emi"+id).val() || 0;
        var canteen_charge = $("#canteen_charge"+id).val() || 0;
        var emp_pf = $("#emp_pf"+id).val() || 0;
        var pt = $("#pt"+id).val() || 0;
        var net_sal = $("#net_sal"+id).val() || 0;
        
        var totalEarn = (parseFloat(basic_salary) + parseFloat(ot_sal) + parseFloat(other_all) + parseFloat(night_all_1) + parseFloat(night_all_2)).toFixed(0);
        var pt = 0;
        if(totalEarn >= 12000){pt = 200;}
        var totalDeduction = (parseFloat(other_deduction) + parseFloat(advance_salary) + parseFloat(loan_emi) + parseFloat(canteen_charge) + parseFloat(emp_pf) + pt).toFixed(0);
        var netSalary = totalEarn - totalDeduction;
        
        $("#gross_sal"+id).val(totalEarn);$(".gross_sal"+id).html(totalEarn);
        $("#other_all"+id).val(other_all);
        $("#other_deduction"+id).val(other_deduction);
        $("#net_sal"+id).val(netSalary);$(".net_sal"+id).html(netSalary);
    });
    
});

function Edit(row_index = "",salaryCode = ""){
    var formData = $("#empSalaryData #"+row_index+" :input").serializeArray();
    formData.push({ name: "key_value", value: row_index });
    formData.push({ name: "month", value: $("#month :selected").val() });
    formData.push({ name: "dept_id", value: $("#dept_id :selected").val() });
    formData.push({ name: "format_id", value: $("#format_id :selected").val() });

    var modal_id = "modal-md";
    $.ajax({ 
		url: base_url + controller + "/editEmployeeSalaryData",
        type: "POST",		
		data: formData,
	}).done(function(response){
        $("#"+modal_id).modal();
		$("#"+modal_id+' .modal-title').html("Update Employee Salary ["+salaryCode+"]");
        $("#"+modal_id+' .modal-body').html('');
		$("#"+modal_id+' .modal-body').html(response);
		$("#"+modal_id+" .modal-body form").attr('id',"editEmployeeSalary");
		$("#"+modal_id+" .modal-footer .btn-save").attr('onclick',"saveEmpSalary('editEmployeeSalary','saveEmployeeSalaryData');");
		$("#"+modal_id+" .modal-footer .btn-close").attr('data-modal_id',"editEmployeeSalary");

		$("#"+modal_id+" .modal-footer .btn-close").show();
        $("#"+modal_id+" .modal-footer .btn-save").show();
        $("#"+modal_id+" .modal-footer .btn-save-close").hide();
		
		$("#"+modal_id+" .scrollable").perfectScrollbar({suppressScrollX: true});
		initModalSelect();initMultiSelect();setPlaceHolder();
	});
}

function saveEmpSalary(formId,fnSave){
    var fd = $('#'+formId)[0];
    var formData = new FormData(fd);
	$.ajax({
		url: base_url + controller + '/' + fnSave,
		data:formData,
        processData: false,
        contentType: false,
		type: "POST",
		dataType:"json",
	}).done(function(data){
        var row_index = $("#row_index").val();
        $('#'+formId)[0].reset();$(".modal").modal('hide');
        $('#empSalary').DataTable().destroy();
        $("#"+row_index).html(data.salary_data);
        viewDataTable("empSalary");
	});
}

function savePayRoll(formId){
	
	var fd = $('#'+formId)[0];
    var formData = new FormData(fd);
	$.ajax({
		url: base_url + controller + '/save',
		data:formData,
        processData: false,
        contentType: false,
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
            window.location = base_url + controller;
		}else{
			toastr.error(data.message, 'Error', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
		}				
	});
}

function viewDataTable(tableId){
	var table = $('#'+tableId).DataTable( {
		lengthChange: false,
		responsive: true,
		'stateSave':false,
		retrieve: true,
		paging: false,
		//buttons: [ {text: 'PDF',action: function ( e, dt, node, config ) {exportData('pdf');}}, {text: 'Excel 1',action: function ( e, dt, node, config ) {exportData('excel');}},{text: 'Excel 2',action: function ( e, dt, node, config ) {exportData('excel2');}}]
	});
	table.buttons().container().appendTo( '#'+tableId+'_wrapper .col-md-6:eq(0)' );
	return table;
};
</script>