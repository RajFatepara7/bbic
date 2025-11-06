<?php $this->load->view('includes/header'); ?>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <!-- <div class="col-md-4">
								<a href="<?= base_url($headData->controller . "/index") ?>" class="btn waves-effect waves-light btn-outline-primary permission-write">Advance</a>
								<a href="<?= base_url($headData->controller . "/indexPenalty") ?>" class="btn waves-effect waves-light btn-outline-primary permission-write">Penalty</a>
								<a href="<?= base_url($headData->controller . "/indexFacility") ?>" class="btn waves-effect waves-light btn-outline-primary permission-write active">Facility</a>
                            </div> -->
                            <div class="col-md-6 "><h4 class="card-title">Facility</h4></div>
                            <div class="col-md-6">
                                <button type="button" class="btn waves-effect waves-light btn-outline-primary float-right addNew permission-write" data-button="both" data-fnsave="saveFacility" data-modal_id="modal-lg" data-function="addFacility" data-form_title="Add Facility"><i class="fa fa-plus"></i> Add Facility</button>
                            </div>                              
                        </div>                                         
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id='advanceSalaryTable' class="table table-bordered ssTable" data-url="/getDTRowsForFacility"></table>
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
    $(document).on('click',".returnFacility",function(){
		var id = $(this).data('id');
		var val = $(this).data('val');
        var msg= $(this).data('msg');
		$.confirm({
			title: 'Confirm!',
			content: 'Are you sure want to '+ msg +' this Facility?',
			type: 'red',
			buttons: {   
				ok: {
					text: "ok!",
					btnClass: 'btn waves-effect waves-light btn-outline-success',
					keys: ['enter'],
					action: function(){
						$.ajax({
							url: base_url + controller + '/returnFacility',
							data: {id:id,val:val,msg:msg},
							type: "POST",
							dataType:"json",
							success:function(data)
							{
								if(data.status==0)
								{
									toastr.error(data.message, 'Sorry...!', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
								}
								else
								{
                                    initTable(); 
									toastr.success(data.message, 'Success', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
								}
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
	});
});
function deleteFacility(id,name='Record'){
    var send_data = { id:id };
    $.confirm({
        title: 'Confirm!',
        content: 'Are you sure want to delete this '+name+'?',
        type: 'red',
        buttons: {   
            ok: {
                text: "ok!",
                btnClass: 'btn waves-effect waves-light btn-outline-success',
                keys: ['enter'],
                action: function(){
                    $.ajax({
                        url: base_url + controller + '/deleteFacility',
                        data: send_data,
                        type: "POST",
                        dataType:"json",
                        success:function(data)
                        {
                            if(data.status==0)
                            {
                                toastr.error(data.message, 'Sorry...!', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
                            }
                            else
                            {
                                initTable(); 
                                toastr.success(data.message, 'Success', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
                            }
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