<?php $this->load->view('includes/header'); ?>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
					    <div class="row" >
                            <div class="col-md-12">
                                <h4 class="card-title text-center pageHeader"><?=$pageHeader?></h4>
                            </div>
                            <hr style="width:100%;pedding:0px;">
						    <div class="col-md-3 form-group">
						        <label for="party_id">Supplier</label>
                                <select name="party_id" id="party_id" class="form-control single-select">
                                    <option value="">Select ALL</option>
                                    <?php foreach($partyData as $row):
                                    		echo "<option value='".$row->id."'>".$row->party_name."</option>";
                                    	endforeach; ?>
                                </select>
                           	</div>
                           	<div class="col-md-3 form-group">
						        <label for="item_type">Item Type</label>
								<select name="item_type" id="item_type" class="form-control single-select">
									<option value="">Select ALL</option>
									<?php
										foreach($itemTypeData as $row):
										    if($row->id != 1):
											    echo '<option value="'.$row->id.'">'.$row->group_name.'</option>';
											endif;
										endforeach;
									?>
								</select>
							</div>
							<div class="col-md-3 form-group">
						        <label for="item_id">Item</label>
                        		<select name="item_id" id="item_id" class="form-control single-select">
									<option value="">Select ALL</option>
								</select>
                           	</div>
                           	
							<div class="col-md-3 form-group">
						        <label for="status">Order Status</label>
                                <select name="status" id="status"  class="form-control single-select">
                                    <option value="0">ALL</option>
									<option value="1">Pending</option>
                                    <option value="2">Complete</option>
                                </select>
                            </div>
                            
							<div class="col-md-3 form-group">
						        <label for="from_date">From Date</label>
                            	<input type="date" name="from_date" id="from_date" class="form-control" max="<?=date('Y-m-d')?>" value="<?=date('Y-m-01')?>" />
                            	<div class="error fromDate"></div>
                            </div>
                            
							<div class="col-md-3 form-group">
						        <label for="to_date">To Date</label>
                                <div class="input-group">
                                    <input type="date" name="to_date" id="to_date" class="form-control" value="<?=date('Y-m-d')?>" />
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
                            <table id='reportTable' class="table table-bordered">
    							<thead class="thead-info" id="theadData">
    								<tr class="text-center">
    									<th>#</th>
    									<th style="min-width:80px;">Order No.</th>
    									<th style="min-width:100px;">Order Date</th>
    									<th style="min-width:100px;">Supplier</th>
    									<th style="min-width:80px;">Item Name</th>
    									<th style="min-width:50px;">Rate</th>
                                        <th style="min-width:50px;">Order Qty</th>
                                        <th style="min-width:50px;">Received Qty</th>
                                        <th style="min-width:50px;">Pending Qty</th>
    									<th style="min-width:80px;">Delivery Date</th>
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
	
	$(document).on('change','#item_type', function(e){
		var item_type = $(this).val();
		if(item_type){
			$.ajax({
                url: base_url + controller + '/getItemList',
                data: {item_type:item_type},
				type: "POST",
				dataType:'json',
				success:function(data){
					$("#item_id").html("");
					$("#item_id").html(data.itemData);
					$("#item_id").comboSelect();
                }
            });
		}
	});

	
    $(document).on('click','.loaddata',function(e){
		$(".error").html("");
		var valid = 1;
		var party_id = $('#party_id').val();
		var item_type = $('#item_type').val();
		var item_id = $('#item_id').val();
		var status = $('#status').val();
		var from_date = $('#from_date').val();
		var to_date = $('#to_date').val();
		//if($("#party_id").val() == ""){$(".party_id").html();valid=0;}
		//if($("#item_id").val() == ""){$(".item_id").html();valid=0;}
		//if($("#status").val() == ""){$(".status").html();valid=0;}
		if($("#from_date").val() == ""){$(".fromDate").html("From Date is required.");valid=0;}
		if($("#to_date").val() == ""){$(".toDate").html("To Date is required.");valid=0;}
		if($("#to_date").val() < $("#from_date").val()){$(".toDate").html("Invalid Date.");valid=0;}
		if(valid)
		{
            $.ajax({
                url: base_url + controller + '/getPurchaseAnalysis',
                data: {party_id:party_id,item_type:item_type,item_id:item_id,status:status,from_date:from_date,to_date:to_date},
				type: "POST",
				dataType:'json',
				success:function(data){
                    $("#reportTable").dataTable().fnDestroy();
					//$("#theadData").html(data.thead);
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