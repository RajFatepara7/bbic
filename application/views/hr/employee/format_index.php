<?php $this->load->view('includes/header'); ?>
<div class="page-wrapper" form>
    <div class="container-fluid bg-container">
        <div class="row "  >
            <div class="col-12">
                <div class="card">
				<div class="card-header">
                        <div class="row">
                            <div class="col-md-12">
                                <h4 class="card-title text-center">Employee Formats</h4>
                            </div>                            
                        </div>                                         
                    </div>
                    <div class="card-body">
						<div class="row">
							<div class="col-md-3 form-group"></div>
							<div class="col-md-6 form-group">
								<label for="emp_id">Employee</label>
								<select id="emp_id" name="emp_id" class="single-select" >
									<option value="">Select Employee</option>
									<?php
										foreach($empData as $row): 
											echo '<option value="'.$row->id.'"> '.$row->emp_name.'</option>';
										endforeach;
									?>
								</select>
							</div>
							<div class="col-md-3 form-group"></div>
						</div>
						<div class="row">
							<div class="col-md-12 form-group" style="text-align:center;">
								<div class="btn-group"> 
									<button type="button" class="btn btn-dribbble btn-edit permission-approve" datatip="PDF" flow="down" onclick="printRelievingLetter();"><i class="fa fa-file-pdf"></i> <b>Relieving Letter </b> </button>&nbsp;&nbsp;

									<button type="button" class="btn btn-facebook btn-edit permission-approve" datatip="PDF" flow="down" onclick="printResignationLetter();"><i class="fa fa-file-pdf"></i><b> Resignation Letter </b></button>&nbsp;&nbsp;
									
									<button type="button" class="btn btn-success btn-edit permission-approve" datatip="PDF" flow="down" onclick="empPrint();"><i class="fa fa-file-pdf"></i> <b>Bank Acc. Application </b></button>&nbsp;&nbsp;

									<button type="button" class="btn btn-dark btn-edit permission-approve" datatip="PDF" flow="down" onclick="empRecruitmentForm();"><i class="fa fa-file-pdf"></i> <b>Recruitment Form </b></button>&nbsp;&nbsp;

									<button type="button" class="btn btn-warning btn-edit permission-approve" datatip="PDF" flow="down" onclick="printCertificate();"><i class="fa fa-file-pdf"></i> <b>Experience Certificate </b> </button>
								</div>
							</div>
                        </div>                                         
                    </div>
                </div>
            </div>
			
        </div>    
		
    </div>
</div>

<div class="modal fade" id="print_dialog" data-backdrop="static" data-keyboard="false">
	<div class="modal-dialog" style="min-width:30%;">
		<div class="modal-content animated zoomIn border-light">
			<div class="modal-header bg-light">
                <h5 class="modal-title text-dark"><i class="fa fa-print"></i> Print Experience Certificate</h5>
				<button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<form id="printModel" method="post" action="<?=base_url($headData->controller.'/printExperienceCertificate')?>" target="_blank">
				<div class="modal-body">
                <div class="col-md-12">
                    <div class="row">
                        <input type="hidden" name="id" id="id" value="" />
                        <div class="col-md-12 form-group">
                            <label for="new_exp_responsibilities">Experience Responsibilities </label>
                            <textarea name="new_exp_responsibilities" id="new_exp_responsibilities" class="form-control" style="resize:none;" rows="3" value="" ></textarea>
                        </div>
                     </div>
                    </div>
				</div>
				<div class="modal-footer">
					<a href="#" data-dismiss="modal" class="btn btn-secondary"><i class="fa fa-times"></i> Close</a>
					<button type="submit" class="btn btn-success" onclick="closeModal('print_dialog');"><i class="fa fa-print"></i> Print</button>
				</div>
			</form>
		</div>
	</div>
</div>

<?php $this->load->view('includes/footer'); ?>
<script src="<?php echo base_url();?>assets/js/custom/employee.js?v=<?=time()?>"></script>
<script>
	function closeModal(modalId)
	{
		$("#"+ modalId).modal('hide');
		
		<?php if(!empty($printID)): ?>
			window.location = base_url + controller;
		<?php endif; ?>
	}		

	// Created by Meghavi @17/01/2024
	function printRelievingLetter()
	{ 
		$(".error").html("");
		var valid = 1;
		var emp_id = $("#emp_id").val();
		
		if($("#emp_id").val() == ""){$(".emp_id").html("Employee is required.");valid=0;}
		if(valid){
			window.open(base_url + 'hr/formatMaster/printRelievingLetter/'+emp_id, '_blank').focus();
		}   
	}

	function printResignationLetter()
	{ 
		$(".error").html("");
		var valid = 1;
		var emp_id = $("#emp_id").val();

		if($("#emp_id").val() == ""){$(".emp_id").html("Employee is required.");valid=0;}
		if(valid){
			window.open(base_url + 'hr/formatMaster/printResignationLetter/'+emp_id, '_blank').focus();
		}
	}

	function empPrint()
	{ 
		$(".error").html("");
		var valid = 1;
		var emp_id = $("#emp_id").val();

		if($("#emp_id").val() == ""){$(".emp_id").html("Employee is required.");valid=0;}
		if(valid){
			window.open(base_url + 'hr/employees/empPrint/'+emp_id, '_blank').focus();
		}
	}

	function empRecruitmentForm()
	{ 
		$(".error").html("");
		var valid = 1;
		var emp_id = $("#emp_id").val();
		if($("#emp_id").val() == ""){$(".emp_id").html("Employee is required.");valid=0;}
		if(valid){
			window.open(base_url + 'hr/formatMaster/empRecruitmentForm/'+emp_id, '_blank').focus();
		}
	}

	function printCertificate()
	{ 
		$(".error").html("");
		var valid = 1;
		var emp_id = $("#emp_id").val(); 

		if($("#emp_id").val() == ""){$(".emp_id").html("Employee is required.");valid=0;}
		if(valid){

			<?php if(!empty($printID)): ?>
			$("#printModel").attr('action',base_url + controller + '/printExperienceCertificate');
			$("#printsid").val(<?=$printID?>);
			$("#print_dialog").modal();
			<?php endif; ?>
			
			$("#printModel").attr('action',base_url + controller + '/printExperienceCertificate');
			// $("#id").val($(this).data('id'));
			var emp_id = $("#emp_id").val();
			$("#id").val(emp_id);
			$("#print_dialog").modal();
		}
	}
</script>