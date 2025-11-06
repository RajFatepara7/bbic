<?php 
	$this->load->view('includes/header'); 	
?>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row"><div class="col-md-12"><h4 class="card-title">Attendance Log</h4></div>  </div>                                         
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
								<table id='attendanceSummaryTable' class="table table-striped table-bordered jdt">
									<thead class="thead-info">
										<tr>
											<th style="width:80px;">Emp Code</th>
											<th>Employee</th>
											<th>Department</th>
											<th>Shift</th>
											<th>Day</th>
											<th>Punch Date</th>
											<th>Status</th>
											<th>WH</th>
											<th>Lunch</th>
											<th>Ex.Hrs</th>
											<th>OT</th>
											<th>AOT</th>
											<th>Adj. Time</th>
											<th>TWH</th>
											<th>ATWH</th>
											<th>All Pucnhes</th>
											<th>Actual Punch</th>
										</tr>
									</thead>
									<tbody class="attendance-summary"><?=$empTable?></tbody>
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
	attendanceSummaryTable();
	$('.jdt thead .clonTR').clone(true).insertAfter( '.jdt thead .clonTR' );
    $('.jdt thead tr:eq(1) th').each( function (i) {
        var title = $(this).text(); //placeholder="'+title+'"
		$(this).html( '<input type="text" style="width:100%;"/>' );
	});

	$(document).on('click',".getAllPunches",function(){
        var report_date = $("#report_date").val();
        var punch_status = $("#punch_status").val();
		$.ajax({ 
            type: "POST",   
            url: base_url + 'reports/attendanceReport/getAllPunches',   
            data: {report_date : report_date,punch_status : punch_status},
			dataType:"json",
        }).done(function(response){
            $('#attendanceSummaryTable').DataTable().clear().destroy();
			$('.attendance-summary').html(response.tbody);
			
			attendanceSummaryTable();
        });
    });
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
		buttons: [ 'pageLength', 'excel']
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