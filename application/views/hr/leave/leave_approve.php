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
                                    <li class="nav-item"> <button onclick="statusTab('leaveApproveTable',0);" class=" btn waves-effect waves-light btn-outline-info active" style="outline:0px" data-toggle="tab" aria-expanded="false">Pending</button> </li>
                                    <li class="nav-item"> <button onclick="statusTab('leaveApproveTable',1);" class=" btn waves-effect waves-light btn-outline-primary" style="outline:0px" data-toggle="tab" aria-expanded="false">Final</button> </li>
                                    <li class="nav-item"> <button onclick="statusTab('leaveApproveTable',2);" class=" btn waves-effect waves-light btn-outline-success" style="outline:0px" data-toggle="tab" aria-expanded="false">Approved</button> </li>
                                    <li class="nav-item"> <button onclick="statusTab('leaveApproveTable',3);" class=" btn waves-effect waves-light btn-outline-danger" style="outline:0px" data-toggle="tab" aria-expanded="false">Rejected</button> </li>
                                </ul>
                            </div>
                            <div class="col-md-4">
                                <h4 class="card-title text-center">Leave Approve</h4>
                            </div> 
                        </div>                                         
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
							<table id="leaveApproveTable" class="table table-bordered ssTable" data-url="/getDTRows"></table>
                        </div>
                    </div>
                </div>
            </div>
        </div>        
    </div>
</div>

<div class="modal fade" id="approveLeaveModal" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" role="document">
        <div class="modal-content animated slideDown">
            <div class="modal-header">
                <h4 class="modal-title">Leave Action</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
				<form id="approveLeaveForm" autocomplete="off">
					<div class="col-md-12">
						<div class="row">
							<input type="hidden" name="id" id="id" value="" />
                       
                            <div class="col-md-12 form-group">
                                <label for="approve_status">Status</label>
                                <select name="approve_status" id="approve_status" class="form-control single-select req" >
                                    <option value="">Select Type</option>
                                </select>
                            </div>
						
							<div class="col-md-12 form-group">
								<label for="decision_comments">Decision Comments</label>
								<textarea rows="2" name="decision_comments" class="form-control" placeholder="Dicision Comments" ></textarea>
							</div>
							<div class="col-md-12 form-group">
                				<span class="badge badge-pill badge-primary max-leave font-14 font-medium"></span>
                				<span class="badge badge-pill badge-danger used-leave font-14 font-medium"></span>
                				<span class="badge badge-pill badge-success remain-leave font-14 font-medium"></span>
                			</div>
						</div>
					</div>
				</form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn waves-effect waves-light btn-outline-secondary btn-close" data-dismiss="modal"><i class="fa fa-times"></i> Close</button>
                <button type="button" class="btn waves-effect waves-light btn-outline-success btn-approveLeave"><i class="fa fa-check"></i> Save</button>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('includes/footer'); ?>
<script src="<?php echo base_url();?>assets/js/custom/leave-approve.js?v=<?=time()?>"></script>