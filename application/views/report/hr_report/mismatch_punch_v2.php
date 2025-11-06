<?php 
	$this->load->view('includes/header'); 	
?>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-3">
                                <h4 class="card-title">Employee Punches</h4>
                                <div class="error sasp"></div>
                            </div> 
                            <div class="col-md-9"> 
								<div class="input-group mb-3">
								    <select name="dept_id" id="dept_id" class="form-control single-select" style="width:25%;margin-bottom:0px;">
										<option value="">Select All Department</option>
										<?php
											foreach($deptList as $row):
												echo '<option value="'.$row->id.'" >'.$row->name.'</option>';
											endforeach;
										?>
									</select>
								    <select name="biomatric_id" id="biomatric_id" class="form-control single-select req" style="width:25%;margin-bottom:0px;">
                                        <option value=""> Select Employee </option>
                                        <?php
                                            foreach($empList as $row):
                                                if(!empty($row->biomatric_id)):
                                                    echo '<option value="'.$row->biomatric_id.'">['.$row->emp_code.'] '.$row->emp_name.'</option>';
                                                endif;
                                            endforeach;
                                        ?>
                                    </select>
									<input type="date" id="from_date" name="from_date" class="form-control" value="<?=date("Y-m-d")?>" max=<?=date('Y-m-d')?> style="width:10%;margin-bottom:0px;">
                                    <input type="date" id="to_date" name="to_date" class="form-control" value="<?=date("Y-m-d")?>" style="width:10%;margin-bottom:0px;">
									<button class="btn btn-info getEmployeePunches" type="button" style="width:10%;padding: 0.3rem 0px;border-top-left-radius:0px;border-bottom-left-radius:0px;">Go!</button>

									<a href="#" class="manualAttendance btn btn-success" data-button="close" data-empid="" data-adate="" data-button="both" data-modal_id="modal-lg" data-function="addManualAttendance" data-form_title="Add Manual Attendance"> Add Punch </a>
								</div>
                            </div>                       
                        </div>                                         
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
								<table id='employeeAttendanceTable' class="table table-striped table-bordered jdt">
									<thead class="thead-info">
										<tr class="clonTR">
                                            <th>Code</th>
											<th>Emp Name</th>
											<th>Department</th>
											<th>Punch Dates</th>
											<th>Punches</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody class="employee-attendance"></tbody>
								</table>
							</div>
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
	// setTimeout(function(){$('.getDailyAttendance').trigger('click') }, 10);
	employeeAttendanceTable();
	$('.jdt thead .clonTR').clone(true).insertAfter( '.jdt thead .clonTR' );
    $('.jdt thead tr:eq(1) th').each( function (i) {
        var title = $(this).text(); //placeholder="'+title+'"
		$(this).html( '<input type="text" style="width:100%;"/>' );
	});

	$(document).on('change',"#dept_id",function(){
        var dept_id = $(this).val();
		$.ajax({ 
            type: "POST",   
            url: base_url + 'reports/attendanceReport/getEmployeeList',   
            data: {dept_id:dept_id},
			dataType:"json",
        }).done(function(response){
            $('#biomatric_id').html("");
			$('#biomatric_id').html(response.option);
			$('#biomatric_id').comboSelect();
        });
    });

	$(document).on('click',".getEmployeePunches",function(){
        var biomatric_id = $("#biomatric_id").val();
        var from_date = $("#from_date").val();
        var to_date = $("#to_date").val();
        var dept_id = $("#dept_id").val();
		$.ajax({ 
            type: "POST",   
            url: base_url + 'reports/attendanceReport/getEmployeePunches',   
            data: {dept_id:dept_id,biomatric_id:biomatric_id, from_date:from_date, to_date:to_date},
			dataType:"json",
        }).done(function(response){
            $('#employeeAttendanceTable').DataTable().clear().destroy();
			$('.employee-attendance').html(response.tbody);
			employeeAttendanceTable();
        });
    });

	$(document).on('click',".manualAttendance",function(e){
	    e.stopImmediatePropagation();
		var functionName = $(this).data("function");
		var modalId = $(this).data('modal_id');
		var button = $(this).data('button');
		var title = $(this).data('form_title');
		var emp_id = $(this).data('empid');
		var attendance_date = $(this).data('adate');
		var formId = functionName.split('/')[0];
		var fnsave = $(this).data("fnsave");if(fnsave == "" || fnsave == null){fnsave="save";}
		$.ajax({ 
			type: "POST",   
			url: base_url + 'hr/manualAttendance/' + functionName,   
			data: {emp_id:emp_id,attendance_date:attendance_date,status:1}
		}).done(function(response){
			$("#"+modalId).modal({show:true});
			$("#"+modalId+' .modal-title').html(title);
			$("#"+modalId+' .modal-body').html("");
			$("#"+modalId+' .modal-body').html(response);
			$("#"+modalId+" .modal-body form").attr('id',formId);
			$("#"+modalId+" .modal-footer .btn-save").attr('onclick',"storeWithController('"+formId+"','"+fnsave+"','hr/manualAttendance/');");
			if(button == "close"){
				$("#"+modalId+" .modal-footer .btn-close").show();
				$("#"+modalId+" .modal-footer .btn-save").hide();
			}else if(button == "save"){
				$("#"+modalId+" .modal-footer .btn-close").hide();
				$("#"+modalId+" .modal-footer .btn-save").show();
			}else{
				$("#"+modalId+" .modal-footer .btn-close").show();
				$("#"+modalId+" .modal-footer .btn-save").show();
			}
			$('#emp_id').val(emp_id); 
			$('#punch_date').val(attendance_date);
			$(".single-select").comboSelect();
			$("#processDiv").hide();
			$("#"+modalId+" .scrollable").perfectScrollbar({suppressScrollX: true});
			setTimeout(function(){ initMultiSelect();setPlaceHolder(); $('.loadtrans').trigger('change'); }, 5);
		});
	});
    
    // Auto Shift Start/End Punch By JP@19.03.2024
	$(document).on('click',".setAutoShiftPunch",function(e){
	    e.stopImmediatePropagation();
	    var emp_id = $(this).data('emp_id');
	    var emp_code = $(this).data('emp_code');
	    var attendance_date = $(this).data('adate');
	    var shift_start = $(this).data('shift_start');
    	var send_data = { emp_id:emp_id, emp_code:emp_code, attendance_date:attendance_date, shift_start:shift_start };
    	
    	$.confirm({
    		title: 'Confirm!',
    		content: 'Are you sure want to Set Auto Punch ?',
    		type: 'red',
    		buttons: {   
    			ok: {
    				text: "ok!",
    				btnClass: 'btn waves-effect waves-light btn-outline-success',
    				keys: ['enter'],
    				action: function(){
    				    $.ajax({ 
                			type: "POST",   
                			url: base_url + 'hr/manualAttendance/setAutoShiftPunch',   
                			data: send_data,
                		}).done(function(response){ setTimeout(function(){ $('.getEmployeePunches').trigger('click'); }, 5);} );
    				}
    			},
    			cancel: {
                    btnClass: 'btn waves-effect waves-light btn-outline-secondary',
                    action: function(){
    
    				}
                }
    		}
    	});
	});
	

});


function employeeAttendanceTable()
{
	var employeeAttendanceTable = $('#employeeAttendanceTable').DataTable( 
	{
		responsive: true,
		//'stateSave':true,
		"autoWidth" : false,
		order:[],
		"columnDefs": 	[
							{ type: 'natural', targets: 0 },
							{ orderable: false, targets: "_all" }, 
							{ className: "text-left", targets: [0,1] }, 
							{ className: "text-center", "targets": "_all" } 
						],
		pageLength:25,
		language: { search: "" },
		lengthMenu: [
            [ 10, 25, 50, 100, -1 ],[ '10 rows', '25 rows', '50 rows', '100 rows', 'Show all' ]
        ],
		dom: "<'row'<'col-sm-7'B><'col-sm-5'f>>" +"<'row'<'col-sm-12't>>" + "<'row'<'col-sm-5'i><'col-sm-7'p>>",
		buttons: [ 'pageLength', 'excel']
	});
	employeeAttendanceTable.buttons().container().appendTo( '#employeeAttendanceTable_wrapper toolbar' );
	$('#employeeAttendanceTable_filter .form-control-sm').css("width","97%");
	$('#employeeAttendanceTable_filter .form-control-sm').attr("placeholder","Search.....");
	$('.dataTables_filter').css("text-align","left");
	$('#employeeAttendanceTable_filter label').css("display","block");
	$('.btn-group>.btn:first-child').css("border-top-right-radius","0");
	$('.btn-group>.btn:first-child').css("border-bottom-right-radius","0");

	//Datatable Column Filter
    $('.jdt thead tr:eq(1) th').each( function (i) {
		$( 'input', this ).on( 'keyup change', function () {
			if ( employeeAttendanceTable.column(i).search() !== this.value ) {employeeAttendanceTable.column(i).search( this.value ).draw();}
		});
	} );
	return employeeAttendanceTable;
}
</script>