<?php $this->load->view('includes/header'); ?>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-5">
                                <h4 class="card-title pageHeader"><?=$pageHeader?></h4>
                            </div>   
							<div class="col-md-3"> 
								   <select name="emp_id" id="emp_id" class="form-control single-select " style="width: 100%;">
										<option value="">Select All employee</option>
										<?php   
											foreach($empList as $row): 
												echo '<option value="'.$row->id.'">['.$row->emp_code.'] '.$row->emp_name.'</option>';
											endforeach; 
										?>
								   </select>
							   </div>  
							   <div class="col-md-3"> 
								   <select name="device_id" id="device_id" class="form-control single-select " style="width: 100%;">
										<option value="">Select All Device</option>
										<?php   
											foreach($deviceList as $row): 
												echo '<option value="'.$row->id.'">'.$row->device_location.'</option>';
											endforeach; 
										?>
										<option value="-1">Not Added</option>
								   </select>
							   </div>  
							    <div class="input-group-append ml-1">
                                        <button type="button" class="btn waves-effect waves-light btn-success float-right loaddata" data-type="0" title="Load Data">
									        <i class="fas fa-sync-alt"></i> Load
								        </button>
							    </div>            
                        </div>                                         
                    </div>
                    <div class="card-body reportDiv" style="min-height:75vh">
                        <div class="table-responsive">
                            <table id='reportTable' class="table table-bordered">
								<thead class="thead-info" id="theadData">
									<tr>
										<th>#</th>
										<th>Name of Employee</th>
										<th>Employee Code</th>
										<th>Department</th>
										<th>Designation</th>
										<th>Device Location</th>
										<th>Device SR.NO.</th>
									</tr>
								</thead>
								<tbody id="tbodyData"> </tbody>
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
	reportTable();
    $(document).on('click','.loaddata',function(e){
		$(".error").html("");
		var emp_id = $('#emp_id').val();
		var device_id = $('#device_id').val();

		$.ajax({
			url: base_url + controller + '/getDeviceData',
			data: {emp_id:emp_id,device_id:device_id},
			type: "POST",
			dataType:'json',
			success:function(data){
				$("#reportTable").dataTable().fnDestroy();
				// $("#theadData").html(data.thead);
				$("#tbodyData").html(data.tbody);
				reportTable();
			}
		});
    });   
});

function reportTable(){
	var reportTable = $('#reportTable').DataTable({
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
		buttons: [ 'pageLength', 'excel', {text: 'Refresh',action: function ( e, dt, node, config ) {loadAttendanceSheet();}}]
	});
	reportTable.buttons().container().appendTo( '#reportTable_wrapper toolbar' );
	$('.dataTables_filter .form-control-sm').css("width","97%");
	$('.dataTables_filter .form-control-sm').attr("placeholder","Search.....");
	$('.dataTables_filter').css("text-align","left");
	$('.dataTables_filter label').css("display","block");
	$('.btn-group>.btn:first-child').css("border-top-right-radius","0");
	$('.btn-group>.btn:first-child').css("border-bottom-right-radius","0");
	return reportTable;
}
</script>