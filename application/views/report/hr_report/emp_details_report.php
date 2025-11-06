<?php $this->load->view('includes/header'); ?>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-12">
                                <h4 class="card-title pageHeader"><?php $pageHeader?></h4>
                            </div>             
                        </div>                                         
                    </div>
                    <div class="card-body reportDiv" style="min-height:75vh">
                        <div class="table-responsive">
                            <table id='reportTable' class="table table-bordered">
								<thead class="thead-info" id="theadData">
									<tr>
										<th>#</th>
										<th>Employee Code</th>
										<th>Employee Name</th>
										<th>Father Name</th>
										<th>Mother Name</th>
										<th>Alias Name</th>
										<th>Phone No. </th>
										<th>Alternate Phone</th>
										<th>Gender</th>
                                        <th>Marital Status</th>
                                        <th>PF Applicable</th>
                                        <th>PF Number</th>
                                        <th>UAN Number</th>
                                        <th>Aadhar Number</th>
                                        <th>Date of Birth</th>
                                        <th>Emp Email</th>
                                        <th>Mark of Identification</th>
                                        <th>Address</th>
                                        <th>Permenant Address</th>
                                        <th>Department </th>
                                        <th>Designation </th>
                                        <th>Employee Type </th>
                                        <th>Joining Date</th>
                                        <th>Payment Mode</th>
                                        <th>Bank Name</th>
                                        <th>Emp. Name(Bank)</th>
                                        <th>Bank Branch</th>
										<th>Account No</th>
                                        <th>Ifsc Code</th>
									</tr>
								</thead>
								<tbody>
									<?php echo $empDetails ?>							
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
<?=$floatingMenu?>
<script>
$(document).ready(function(){
	reportTable();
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