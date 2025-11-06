<?php $this->load->view('includes/header'); ?>

<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-5">
                                <h4 class="card-title">Approve OT</h4>
                            </div>
                            <div class="col-md-7">
                                <div class="input-group">
                                    <select name="emp_dept_id" id="emp_dept_id" class="form-control single-select" style="width:30%;">
                                        <option value="">Select All Department</option>
                                        <?php
                                            foreach($deptRows as $row):
                                                echo '<option value="'.$row->id.'">'.$row->name.'</option>';
                                            endforeach;
                                        ?>
                                    </select>
									<select name="ot_type" id="ot_type" class="form-control single-select" style="width:30%;">
										<option value="">All</option>
										<option value="1">Pending</option>
										<option value="2">Approved</option>
									</select>
                                    <input type="date" name="attendance_date" id="attendance_date" class="form-control" max="<?=date("Y-m-d")?>" value="<?=date("Y-m-d")?>">
                                    <div class="input-group-append">
                                        <button type="button" class="btn waves-effect waves-light btn-success float-right loadData" title="Load Data">
									        <i class="fas fa-sync-alt"></i> Load
								        </button>
                                    </div>
                                </div>
                            </div>
						</div>                                         
                    </div>
                    <div class="card-body" style="min-height:50vh;">
                        <div class="table-responsive">
							<table id="empOtTable" class="table table-bordered jpDataTable">
								<thead class="thead-info">
									<tr>
										<th>Action</th>
										<th>
											<input type="checkbox" id="bulkApprove" class="filled-in chk-col-success">
											<label for="bulkApprove">#</label>
										</th>
										<th>Emp Code</th>
										<th>Emp Name</th>
										<th>Shift</th>
										<th>Date</th>
										<th>OT</th>
										<th>AOT</th>
										<th>Adj. From</th>
										<th>Adj. To</th>
										<th>All Punches</th>
									</tr>
								</thead>
								<tbody id="empOtTabledata">
								
								</tbody>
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
    reportTable('empOtTable');
    
    $(document).on('click','.loadData',function(){
        $(".error").html("");
		var valid = 1;    
		var attendance_date = $('#attendance_date').val();
		var ot_type = $('#ot_type').val();
		var emp_dept_id = $('#emp_dept_id').val();
		if(attendance_date == ""){$(".fromDate").html("Date is required.");valid=0;}
		if(valid)
		{
			$.ajax({
				url: base_url + controller + '/getEmployeeAttendanceData',
				data: {from_date:attendance_date,to_date:attendance_date,ot_type:ot_type,dept_id:emp_dept_id},
				type: "POST",
				dataType:'json',
				success:function(data){
				    $('#empOtTable').DataTable().clear().destroy();
					$("#empOtTabledata").html(data.tbody);
					reportTable('empOtTable');
				}
			});
		}
    });

	// Select all checkboxes when master checkbox is checked
    $(document).on('click', '#bulkApprove', function() {
        $('#empOtTable tbody .bulkApprove').prop('checked', this.checked);
    });

    // Uncheck master checkbox if any checkbox is unchecked
    $(document).on('change', '#empOtTable tbody .bulkApprove', function() {
        if (!this.checked) {
            $('#bulkApprove').prop('checked', false);
        } else if ($('#empOtTable tbody .bulkApprove:checked').length === $('#empOtTable tbody .bulkApprove').length) {
            $('#bulkApprove').prop('checked', true);
        }
    });
});

function approveOT(data){
	var button = data.button;if(button == "" || button == null){button="both";};
	var fnEdit = data.fnedit;if(fnEdit == "" || fnEdit == null){fnEdit="edit";}
	var fnsave = data.fnsave;if(fnsave == "" || fnsave == null){fnsave="save";}
	var savebtn_text = data.savebtn_text;if(savebtn_text == "" || savebtn_text == null){savebtn_text="Save";}
	
	var sendData = {id:data.id,ot:data.ot};
	$.ajax({ 
		type: "POST",   
		url: base_url + controller + '/' + fnEdit,   
		data: sendData,
	}).done(function(response){
		$("#"+data.modal_id).modal();
		$("#"+data.modal_id+' .modal-body').html('');
		$("#"+data.modal_id+' .modal-title').html(data.title);
		$("#"+data.modal_id+' .modal-body').html(response);
		$("#"+data.modal_id+" .modal-body form").attr('id',data.form_id);
		//$("#"+data.modal_id+" .modal-footer .btn-save").html(savebtn_text);
		$("#"+data.modal_id+" .modal-footer .btn-save").attr('onclick',"saveApproveOT('"+data.form_id+"','"+fnsave+"');");
		$("#"+data.modal_id+" .modal-footer .btn-save-close").attr('onclick',"store('"+data.form_id+"','"+fnsave+"','save_close');");
		$("#"+data.modal_id+" .modal-footer .btn-close").attr('data-modal_id',data.form_id);
		if(button == "close"){
			$("#"+data.modal_id+" .modal-footer .btn-close").show();
			$("#"+data.modal_id+" .modal-footer .btn-save").hide();
			$("#"+data.modalId+" .modal-footer .btn-save-close").hide();
		}else if(button == "save"){
			$("#"+data.modal_id+" .modal-footer .btn-close").hide();
			$("#"+data.modal_id+" .modal-footer .btn-save").show();
            $("#"+data.modalId+" .modal-footer .btn-save-close").show();
		}else{
			$("#"+data.modal_id+" .modal-footer .btn-close").show();
			$("#"+data.modal_id+" .modal-footer .btn-save").show();
            $("#"+data.modalId+" .modal-footer .btn-save-close").show();
		}
		initModalSelect();
		$(".single-select").comboSelect();
		$('.model-select2').select2({ dropdownParent: $('.model-select2').parent() });
		$("#"+data.modal_id+" .scrollable").perfectScrollbar({suppressScrollX: true});
		initMultiSelect();setPlaceHolder();
	});
}

function saveApproveOT(formId,fnsave){
    setPlaceHolder();
	if(fnsave == "" || fnsave == null){fnsave="save";}
	var form = $('#'+formId)[0];
	var fd = new FormData(form);
	$.ajax({
		url: base_url + controller + '/' + fnsave,
		data:fd,
		type: "POST",
		processData:false,
		contentType:false,
		dataType:"json",
	}).done(function(data){
    	if(data.status===0){
    		$(".error").html("");
    		$.each( data.message, function( key, value ) {$("."+key).html(value);});
    	}else if(data.status==1){
    		$('#'+formId)[0].reset();$(".modal").modal('hide');$(".loadData").trigger('click');
    		toastr.success(data.message, 'Success', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
    	}else{
    		toastr.error(data.message, 'Error', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
    	}
	});
}

function reportTable(tableId){
	$('#bulkApprove').prop('checked', false);

	var reportTable = $('#'+tableId).DataTable({
		responsive: true,
		//'stateSave':true,
		"autoWidth" : false,
		order:[],
		"columnDefs": 	[
			{ type: 'natural', targets: 0 },
			{ orderable: false, targets: [0,1] }, 
			{ className: "text-left", targets: [0,1] }, 
			{ className: "text-center", "targets": "_all" } 
		],
		pageLength:25,
		language: { search: "" },
		lengthMenu: [
			[ 10, 25, 50, 100, -1 ],[ '10 rows', '25 rows', '50 rows', '100 rows', 'Show all' ]
		],
		dom: "<'row'<'col-sm-7'B><'col-sm-5'f>>" +"<'row'<'col-sm-12't>>" + "<'row'<'col-sm-5'i><'col-sm-7'p>>",
		buttons: [ 
			'pageLength', 
			'excel',
			{
				text : 'Bulk Approve',
				className : 'bulk-approve',
				action: function (e, dt, node, config) {
					// Fetch selected rows with checkboxes (assuming there's a column with checkboxes)
					var selectedRows = [];
					$('#'+tableId+' tbody input.bulkApprove:checked').each(function() {
						selectedRows.push({id:$(this).val(), ot:$(this).data('ot')}); // Assuming checkboxes have value
					});

					if (selectedRows.length === 0) {
						toastr.error('No rows selected!', 'Error', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
						return;
					}

					saveBulkApprove(selectedRows);
					console.log('Bulk Approve IDs:', selectedRows); // Perform action on selected rows
				}
			}
		]
	});
	reportTable.buttons().container().appendTo( '#'+tableId+'_wrapper toolbar' );
	$('.dataTables_filter .form-control-sm').css("width","97%");
	$('.dataTables_filter .form-control-sm').attr("placeholder","Search.....");
	$('.dataTables_filter').css("text-align","left");
	$('.dataTables_filter label').css("display","block");
	$('.btn-group>.btn:first-child').css("border-top-right-radius","0");
	$('.btn-group>.btn:first-child').css("border-bottom-right-radius","0");
}

function saveBulkApprove(postData){
	$.confirm({
		title: 'Confirm!',
		content: 'Are you sure want to bulk approve?',
		type: 'red',
		buttons: {   
			ok: {
				text: "ok!",
				btnClass: 'btn waves-effect waves-light btn-outline-success',
				keys: ['enter'],
				action: function(){
					$.ajax({
						url : base_url + controller + '/saveBulkOtApprove',
						type : 'post',
						data : {approval_data : postData},
						dataType : 'json'
					}).done(function(data){
						if(data.status==1){
							toastr.success(data.message, 'Success', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
							$(".loadData").trigger('click');
						}else{
							toastr.error(data.message, 'Error', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
						}
					});
				}
			},
			cancel: {
                btnClass: 'btn waves-effect waves-light btn-outline-secondary',
                action: function(){

				}
            }
		}
	});
}

</script>