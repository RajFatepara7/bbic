<?php 
	$this->load->view('includes/header'); 
	$today = new DateTime();
	$today->modify('first day of this month');$first_day = date('Y-m-d');
	$today->modify('last day of this month');$last_day = date("t",strtotime($today->format('Y-m-d')));
	$monthArr = ['April'=>'04','May'=>'05','June'=>'06','July'=>'07','August'=>'08','September'=>'09','October'=>'10','November'=>'11','December'=>'12','January'=>'01','February'=>'02','March'=>'03'];
	
?>
<style>
	.ml-auto .label{min-width:150px;}.progress{background-color:#FFFFFF;}
	.tableFixed thead th {position: sticky;top:0;}
	.tableFixed thead {position: sticky;top: 0;}
	.tableFixed tbody {height: 200px;overflow:scroll;}
</style>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6"><h4 class="card-title">Attendance</h4>
								<small class="text-success font-bold">Last Synced at <span class="lastSyncedAt"><?=$lastSyncedAt?></span></small></div>
                            <div class="col-md-6">
								<div class="input-group mb-3">
								    <?php if(in_array($this->userRole,[-1,1,7])){ ?>
									    <button href="#" class="btn btn-light-green pulse syncDevicePunches"><i class="fas fa-sync"></i> Sync</button>
									<?php } ?>
									<button type="button" class="btn waves-effect waves-light btn-info showBasicModal" data-button="close" data-modal_id="modal-lg" data-function="getDeviceStatus" data-form_title="Device Status"><i class="fas fa-wifi"></i> Status</button>
									<select name="shift_type" id="shift_type" class="form-control single-select" style="width:30%;">
										<option value="">All Shift</option>
										<option value="1">Day</option>
										<option value="2">Night</option>
									</select>
									<input type="date" id="report_date" name="report_date" class="form-control" value="<?=date("Y-m-d")?>" max=<?=date('Y-m-d')?> style="width:30%;">
									<div class="input-group-append">
										<button class="btn btn-info getAttendanceSummary" type="button">Go!</button>
									</div>
								</div>
                            </div>                       
                        </div>                                         
                    </div>
                    <div class="card-body">
						<div class="row">
							<div class="col-md-8">
								<div class="card earning-widget">
									<div class="table-responsive">
										<table class="table table-bordered attendanceSummaryTable tableFixed">
											<thead class="thead-info">
												<tr class="text-center">
													<th class="text-left">Department</th>
													<th style="width:10%;">Total</th>
													<th style="width:10%;">Present</th>
													<th style="width:10%;">Late</th>
													<th style="width:10%;">On Leave</th>
													<th style="width:10%;">Absent</th>
												</tr>
											</thead>
											<tbody></table>
									</div>
								</div>
							</div>
							<div class="col-md-4">
								<div class="card">
									<div class="card-body1 analytics-info">
										<div class="card-header bg-light" style="padding:0.5rem 0.8rem;">
											<h4 class="m-b-0 m-t-0 card-title">Attendance Summary</h4>
										</div>
										<div id="attSummaryChart" style="height:400px;"></div>
									</div>
								</div>
							</div>
						</div>
					</div>
                </div>
            </div>
        </div>        
    </div>
</div>
<?php $this->load->view('includes/footer'); ?>
<script src="<?php echo base_url();?>assets/js/custom/month-attendance.js?v=<?=time()?>"></script>
<!-- This Page JS -->
<script src="<?php echo base_url();?>assets/libs/echarts/dist/echarts-en.min.js"></script>
<script>
$(document).on('click',".getAttendanceSummary",function(){
	var report_date = $("#report_date").val();
	var shift_type = $("#shift_type").val();
	$.ajax({ 
		type: "POST",   
		url: base_url + 'reports/attendanceReport/getAttendanceSummary',   
		data: {report_date : report_date,shift_type:shift_type},
		dataType:"json",
	}).done(function(response){
		$('.attendanceSummaryTable thead').html(response.thead);
		$('.attendanceSummaryTable tbody').html(response.tbody);
		
		var basicpieChart = echarts.init(document.getElementById('attSummaryChart'));
		var option = {
				tooltip: {
					trigger: 'item',
					formatter: "{a} <br/>{b}: {c} ({d}%)"
				},
				legend: {
					orient: 'horizontal',
					x: 'center',
					//y: 'bottom',
					data: ['Present', 'Late', 'Absent', 'On 	Leave']
				},
				color: ['#0f9d58', '#ffbb00', '#2f82fc', '#fd3550'],
				calculable: true,
				series: [{
					name: 'Attendance',
					type: 'pie',
					radius: '70%',
					center: ['50%', '57.5%'],
					data: [
						{value: response.present, name: 'Present'},
						{value: response.late, name: 'Late'},
						{value: response.absent, name: 'Absent'},
						{value: response.onleave, name: 'On Leave'}
					]
				}]
		};

		basicpieChart.setOption(option);
	});
});

$(document).on('click','.getAbsentReport',function(){
    var report_date = $('#report_date').val();
    window.open(base_url + 'reports/attendanceReport/getAbsentReport/' + report_date, '_blank');
});

function attendanceSummaryTable()
{
	var attendanceSummaryTable = $('#attendanceSummaryTable').DataTable( 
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
		buttons: [ 'pageLength', 'excel', {text: 'Refresh',action: function ( e, dt, node, config ) {loadAttendanceSheet();}}]
	});
	attendanceSummaryTable.buttons().container().appendTo( '#attendanceSummaryTable_wrapper toolbar' );
	$('#attendanceSummaryTable_filter .form-control-sm').css("width","97%");
	$('#attendanceSummaryTable_filter .form-control-sm').attr("placeholder","Search.....");
	$('.dataTables_filter').css("text-align","left");
	$('#attendanceSummaryTable_filter label').css("display","block");
	$('.btn-group>.btn:first-child').css("border-top-right-radius","0");
	$('.btn-group>.btn:first-child').css("border-bottom-right-radius","0");

	//Datatable Column Filter
    $('.jdt thead tr:eq(1) th').each( function (i) {
		$( 'input', this ).on( 'keyup change', function () {
			if ( attendanceSummaryTable.column(i).search() !== this.value ) {attendanceSummaryTable.column(i).search( this.value ).draw();}
		});
	} );
	return attendanceSummaryTable;
}
</script>