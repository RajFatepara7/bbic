<?php $this->load->view('includes/header'); ?>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="card-title pageHeader"><?=$pageHeader?></h4>
                            </div> 
							<div class="col-md-6 form-group">
							    <div class="input-group-append">
    							     <select name="status" id="status" class="form-control single-select" style="width:70%;">
                                        <option value="">Select All</option>
    									<option value="0">New Inward</option>
    									<option value="1">Active</option>
    									<option value="2">In Use</option>
    									<option value="3">In Calibration</option>
    									<option value="4">Rejected</option>
    									<option value="5">Due Calibration</option>
    								</select>
    								<div class="input-group-append">
    									<button type="button" class="btn waves-effect waves-light btn-success float-right loaddata" title="Load Data">
    										<i class="fas fa-sync-alt"></i> Load
    									</button>
    								</div>
    							</div>
                            </div>            
                        </div>                                         
                    </div>
                    <div class="card-body reportDiv" style="min-height:75vh">
                        <div class="table-responsive">
                            <table id='reportTable' class="table table-bordered">
								<thead class="thead-info" id="theadData">
									<tr class="text-center">
										<th style="width:3%">Sr.No</th>
										<th style="width:21%">Description</th>
										<th style="width:7%">Range MM/INCH</th>
										<th style="width:7%">Gauge Type</th>
										<th style="width:7%">Least Count</th>
										<th style="width:10%">Make</th>
										<th style="width:7%">Identification</th>
										<th style="width:7%">Dept./Location</th>
										<th style="width:7%">Certificate No.</th>
										<th style="width:7%">Acceptance Criteria</th>
										<th style="width:5%">Calibration Date</th>
										<th style="width:5%">Calibration Due Date</th>
										<th style="width:5%">Calibration Type</th>
										<th style="width:5%">Calibration Agency</th>
										<th style="width:5%">Traceability</th>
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
<?=$floatingMenu?>
<script>
$(document).ready(function(){
	reportTable();
	$(document).on('click','.loaddata',function(e){
		$('.error').html("");
		var valid = 1;
		var status = $("#status").val();
		if(valid){
			$.ajax({
				url: base_url + controller + '/getMeasuringThreadData',
				data: {status:status,type:2},
				type: 'POST',
				dataType: 'json',
				success:function(data){
					console.log(data);
					$('#reportTable').dataTable().fnDestroy();
					$("#tbodyData").html(data.tbody);
					reportTable();
				}
			});
		} 
	});
});
function reportTable()
{
	var reportTable = $('#reportTable').DataTable( 
	{
		responsive: true,
		//'stateSave':true,
		"autoWidth" : false,
		order:[],
		"columnDefs": 	[
							{ type: 'natural', targets: 0 },
							{ orderable: false, targets: "_all" }, 
							{ className: "text-left", targets: [0,2] }, 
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