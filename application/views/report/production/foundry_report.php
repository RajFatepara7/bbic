<?php $this->load->view('includes/header'); ?>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                    <div class="row">
                            <div class="col-md-12">
                                <h4 class="card-title pageHeader text-center"><?=$pageHeader?></h4><hr>
                            </div>     
                            <div class="col-md-2">
                                 <select name="item_id" id="item_id" class="form-control select2">
										<option value="">Select All Die No.</option>
										<?php   
											foreach($dieNoList as $row): 
												echo '<option value="'.$row->id.'">'.$row->item_code.'</option>';
											endforeach; 
										?>
								</select>
								<div class="error item_id"></div>
                            </div>    
                            <div class="col-md-2">
                                 <select name="material_grade" id="material_grade" class="form-control select2">
										<option value="">Select All Grade</option>
										<?php   
											foreach($gradeList as $row): 
												echo '<option value="'.$row->material_grade.'">'.$row->material_grade.'</option>';
											endforeach; 
										?>
								</select>
								<div class="error material_grade"></div>
                            </div>    
                            <div class="col-md-2">
                                 <select name="party_code" id="party_code" class="form-control select2">
										<option value="">Select All Party Code</option>
										<?php   
											foreach($partyCodeList as $row): 
												echo '<option value="'.$row->party_code.'">'.$row->party_code.'</option>';
											endforeach; 
										?>
								</select>
								<div class="error party_code"></div>
                            </div>    
                            <div class="col-md-2">
                                 <select name="batch_no" id="batch_no" class="form-control select2">
										<option value="">Select All Heat No.</option>
										<?php   
											foreach($batchNoList as $row): 
												echo '<option value="'.$row->batch_no.'">'.$row->batch_no.'</option>';
											endforeach; 
										?>
								</select>
								<div class="error batch_no"></div>
                            </div>
                            <div class="col-md-2">   
                                <input type="date" name="from_date" id="from_date" class="form-control" max="<?=date('Y-m-d')?>" value="<?=date('Y-m-d')?>" />
                                <div class="error fromDate"></div>
                            </div>     
                            <div class="col-md-2">  
                                <div class="input-group">
                                    <input type="date" name="to_date" id="to_date" class="form-control" value="<?=date('Y-m-d')?>"/>
                                    <div class="input-group-append">
                                        <button type="button" class="btn waves-effect waves-light btn-success float-right loaddata" title="Load Data">
									        <i class="fas fa-sync-alt"></i> Load
								        </button>
                                    </div>
                                </div>
                                <div class="error toDate"></div>
                            </div>               
                        </div>                                      
                    </div>
                    <div class="card-body reportDiv" style="min-height:75vh">
                        <div class="table-responsive">
                            <table id='reportTable' class="table table-bordered ">
								<thead class="thead-info" id="theadData">
                                    <tr class="text-center">
                                            <th colspan="24">Foundry Stock Register Report</th>
                                    </tr>
                                    <tr>
                                        <th>#</th>
                                        <th>Inward No.</th>
                                        <th>Inward Date</th>
                                        <th>M. Otward No</th>
                                        <th>M.O. Date</th>
                                        <th>OA No</th>
                                        <th>Cust Code</th>
                                        <th>PO No</th>
                                        <th>PO Line</th>
                                        <th>PO Qty.</th>
                                        <th>Spl Note</th>
                                        <th>PRC No</th>
                                        <th>Die No</th>
                                        <th>Description</th>
                                        <th>Pattern No</th>
                                        <th>Part No</th>
                                        <th>M/C Drg No</th>
                                        <th>Metal</th>
                                        <th>Heat No</th>
                                        <th>Wt/Pc</th>
                                        <th>M/C Qty</th>
                                        <th>OK Qty</th>
                                        <th>Short Qty</th>
                                        <th>Rej Qty</th>
                                    </tr>
								</thead>									
								<tbody id="tbodyData"></tbody>
								<tfoot id="tfootData" class="thead-info">
                                    <tr>
                                        <th colspan="19">Total</th>
                                        <th>0</th>
                                        <th>0</th>
                                        <th>0</th>
                                        <th>0</th>
                                        <th>0</th>
                                    </tr>
                                </tfoot>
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

	$('.jdt thead .clonTR').clone(true).insertAfter( '.jdt thead .clonTR' );
    $('.jdt thead tr:eq(1) th').each( function (i) {
        var title = $(this).text();
		if($(this).index()!=0){$(this).html( '<input type="text" style="width:100%;"/>' );}else{$(this).html('');}
	});

	$(document).on('click','.loaddata',function(e){
		$(".error").html("");
		var valid = 1;
		var item_id = $('#item_id').val();     
		var material_grade = $('#material_grade').val();     
		var party_code = $('#party_code').val();     
		var batch_no = $('#batch_no').val();     
		var from_date = $('#from_date').val();
		var to_date = $('#to_date').val();
		if($("#vendor_id").val() == ""){$(".vendor_id").html("Vendor is required.");valid=0;}
		if($("#from_date").val() == ""){$(".fromDate").html("From Date is required.");valid=0;}
		if($("#to_date").val() == ""){$(".toDate").html("To Date is required.");valid=0;}
		if(valid)
		{
			$.ajax({
				url: base_url + controller + '/getFoundryReport',
				data: {item_id:item_id, material_grade:material_grade, party_code:party_code, batch_no:batch_no, from_date:from_date, to_date:to_date},
				type: "POST",
				dataType:'json',
				success:function(data){
					$("#reportTable").dataTable().fnDestroy();
					$("#tbodyData").html(data.tbody);
					$("#tfootData").html(data.tfoot);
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
		// order:[],
		"columnDefs": 	[
							{ type: 'natural', targets: 0 },
							// { orderable: false, targets: "_all" }, 
							{ className: "text-left", targets: [0,1] }, 
							{ className: "text-center", "targets": "_all" } 
						],
		pageLength:25,
		language: { search: "" },
		lengthMenu: [
            [ 10, 25, 50, 100, -1 ],[ '10 rows', '25 rows', '50 rows', '100 rows', 'Show all' ]
        ],
		dom: "<'row'<'col-sm-7'B><'col-sm-5'f>>" +"<'row'<'col-sm-12't>>" + "<'row'<'col-sm-5'i><'col-sm-7'p>>",
		buttons: [ 'pageLength', 'excel','colvis']
	});
	reportTable.buttons().container().appendTo( '#reportTable_wrapper toolbar' );
	$('.dataTables_filter .form-control-sm').css("width","151%");
	$('.dataTables_filter .form-control-sm').attr("placeholder","Search.....");
	$('.dataTables_filter').css("text-align","left");
	$('.dataTables_filter label').css("display","block");
	$('.btn-group>.btn:first-child').css("border-top-right-radius","0");
	$('.btn-group>.btn:first-child').css("border-bottom-right-radius","0");
	
	//Datatable Column Filter
    $('.jdt thead tr:eq(1) th').each( function (i) {
		if($(this).index()!=0)
		{
			$( 'input', this ).on( 'keyup change', function () {
				if ( reportTable.column(i).search() !== this.value ) {reportTable.column(i).search( this.value ).draw();}
			});
		}else{$(this).html('');}
	} );
}
</script>