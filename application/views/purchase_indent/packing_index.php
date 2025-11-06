<?php $this->load->view('includes/header'); ?>
<div class="page-wrapper">
	<div class="container-fluid bg-container">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<div class="row">
							<div class="col-md-4">
								<ul class="nav nav-pills">
                                    <li class="nav-item"> <button onclick="packingTab('packingIndentTbl',0);" class="nav-link btn waves-effect waves-light btn-outline-info active" data-toggle="tab" aria-expanded="false">Pending</button> </li>
                                    <li class="nav-item"> <button onclick="packingTab('packingIndentTbl',1);" class="nav-link btn waves-effect waves-light btn-outline-success" data-toggle="tab" aria-expanded="false">Completed</button> </li>
                                    <li class="nav-item"> <button onclick="packingTab('packingIndentTbl',3);" class="nav-link btn waves-effect waves-light btn-outline-primary" data-toggle="tab" aria-expanded="false">Close</button> </li>
								</ul>
							</div>
							<div class="col-md-4">
								<h4 class="card-title text-center">Packing Indent</h4>
							</div>
                            <div class="col-md-4">
                                <button type="button" class="btn waves-effect waves-light btn-outline-primary float-right addNew" data-button="both" data-modal_id="modal-xl" data-function="generateIndent" data-form_title="Add Indent"><i class="fa fa-plus"></i> Add Indent</button>
                            </div>      
						</div>
					</div>
					<div class="card-body">
						<div class="table-responsive">
							<table id='packingIndentTbl' class="table table-bordered ssTable" data-url='/getPackingIndentDTRows'></table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php $this->load->view('includes/footer'); ?>
<script>
function packingTab(tableId,status,srnoPosition=1){
    $("#"+tableId).attr("data-url",'/getPackingIndentDTRows/'+status);
    ssTable.state.clear();initTable(srnoPosition);
}
</script>