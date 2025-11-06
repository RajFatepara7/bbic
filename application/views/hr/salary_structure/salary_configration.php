<?php $this->load->view('includes/header'); ?>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="card-title">Salary Configuration</h4>
                            </div>
                            <div class="col-md-6">
                                
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form id="addMasterOptions">
                            <div class="col-md-12">
                                <div class="row">
                                    <input type="hidden" name="id" value="<?= (!empty($dataRow->id)) ? $dataRow->id : ""; ?>" />
                                    <input type="hidden" name="type" id="type" value="1" />
                                    <div class="col-md-3 form-group">
                                        <label for="pf_per">PF(%)</label>
                                        <input name="pf_per" id="pf_per" class="form-control floatOnly req" value="<?= (!empty($dataRow->pf_per)) ? $dataRow->pf_per : "" ?>">
                                    </div>
                                    
                                    <div class="col-md-3 form-group">
                                        <label for="gratuity_per">Gratuity (%)</label>
                                        <input name="gratuity_per" id="gratuity_per" class="form-control floatOnly req" value="<?= (!empty($dataRow->gratuity_per)) ? $dataRow->gratuity_per : "" ?>">
                                    </div>

                                    <div class="col-md-3 form-group">
                                        <label for="bonus_per">Bonus (%)</label>
                                        <input name="bonus_per" id="bonus_per" class="form-control floatOnly req" value="<?= (!empty($dataRow->bonus_per)) ? $dataRow->bonus_per : "" ?>">
                                    </div>

                                    <div class="col-md-3 form-group">
                                        <label for="max_bonus_limit">Bonus Limit</label>
                                        <input name="max_bonus_limit" id="max_bonus_limit" class="form-control floatOnly req" value="<?= (!empty($dataRow->max_bonus_limit)) ? $dataRow->max_bonus_limit : "" ?>">
                                    </div>

                                    <div class="col-md-2 form-group">
                                        <label for="bf_charge">Breakfast Charge</label>
                                        <input name="bf_charge" id="bf_charge" class="form-control floatOnly req" value="<?= (!empty($dataRow->bf_charge)) ? $dataRow->bf_charge : "" ?>">
                                    </div>

                                    <div class="col-md-2 form-group">
                                        <label for="cl_charge">Lunch Charge</label>
                                        <input name="cl_charge" id="cl_charge" class="form-control floatOnly req" value="<?= (!empty($dataRow->cl_charge)) ? $dataRow->cl_charge : "" ?>">
                                    </div>

                                    <div class="col-md-2 form-group">
                                        <label for="cd_charge">Dinner Charge</label>
                                        <input name="cd_charge" id="cd_charge" class="form-control floatOnly req" value="<?= (!empty($dataRow->cd_charge)) ? $dataRow->cd_charge : "" ?>">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer">
                        <button type="button" class="btn waves-effect waves-light btn-success btn-save float-right save-form permission-write" onclick="saveSalaryConfig('addMasterOptions','save');"><i class="fa fa-check"></i> Save</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('includes/footer'); ?>
<script>
function saveSalaryConfig(formId,fnsave){
	setPlaceHolder();
	if(fnsave == "" || fnsave == null){fnsave="save";}
	var form = $('#'+formId)[0];
	var fd = new FormData(form);
	$.ajax({
		url: base_url + controller + '/' + fnsave,
		data:fd,
		type: "POST",
		processData:false,
		contentType:false,
		dataType:"json",
	}).done(function(data){
		if(data.status===0){
			$(".error").html("");
			$.each( data.message, function( key, value ) {$("."+key).html(value);});
		}else if(data.status==1){
			toastr.success(data.message, 'Success', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
		}else{
			toastr.error(data.message, 'Error', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
		}
				
	});
}
</script>