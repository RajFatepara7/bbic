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
                                    <li class="nav-item"> <button onclick="statusTabChange('salesEnquiryTable',1);" class="nav-link btn waves-effect waves-light btn-outline-info active" data-toggle="tab" aria-expanded="false">Pending</button> </li>
                                    <li class="nav-item"> <button onclick="statusTabChange('salesEnquiryTable',2);" class="nav-link btn waves-effect waves-light btn-outline-info" data-toggle="tab" aria-expanded="false">In Process</button> </li>
                                    <li class="nav-item"> <button onclick="statusTabChange('salesEnquiryTable',5);" class="nav-link btn waves-effect waves-light btn-outline-info" data-toggle="tab" aria-expanded="false">Completed</button> </li>
                                </ul>
                            </div>
                            <div class="col-md-4">
                                <h4 class="card-title">Sales Enquiry</h4>
                            </div>
                                                 
                        </div>                                         
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id='salesEnquiryTable' class="table table-bordered ssTable" data-url='/getNpdEnqDTRows'></table>
                        </div>
                    </div>
                </div>
            </div>
        </div>        
    </div>
</div>
<?php $this->load->view('includes/footer'); ?>
<script src="<?php echo base_url();?>assets/js/custom/sales-quotation.js?v=<?=time()?>"></script>
<script>
    $(document).ready(function () {
		$(document).on('click',".decideCFT",function(){
			var functionName = $(this).data("function");
			var modalId = $(this).data('modal_id');
			var button = $(this).data('button');
			var title = $(this).data('form_title');
			var id = $(this).data('enq_id');
			var formId = functionName.split('/')[0];console.log(formId);
			var fnsave = $(this).data("fnsave");if(fnsave == "" || fnsave == null){fnsave="save";}
			$.ajax({ 
				type: "POST",   
				url: base_url + controller + '/' + functionName,   
				data: {id:id}
			}).done(function(response){
				$("#"+modalId).modal({show:true});
				$("#"+modalId+' .modal-title').html(title);
				$("#"+modalId+' .modal-body').html("");
				$("#"+modalId+' .modal-body').html(response);
				$("#"+modalId+" .modal-body form").attr('id',formId);
				$("#"+modalId+" .modal-footer .btn-save").attr('onclick',"store('"+formId+"','"+fnsave+"');");
					
				if(button == "close"){
					$("#"+modalId+" .modal-footer .btn-close").show();
					$("#"+modalId+" .modal-footer .btn-save").hide();
				}else if(button == "save"){
					$("#"+modalId+" .modal-footer .btn-close").hide();
					$("#"+modalId+" .modal-footer .btn-save").show();
				}else{
					$("#"+modalId+" .modal-footer .btn-close").show();
					$("#"+modalId+" .modal-footer .btn-save").show();
				}
				initModalSelect();
				$(".single-select").comboSelect();
				$('.model-select2').select2({ dropdownParent: $('.model-select2').parent() });
				$("#processDiv").hide();
				$("#"+modalId+" .scrollable").perfectScrollbar({suppressScrollX: true});
				setTimeout(function(){ initMultiSelect();setPlaceHolder(); }, 5);
			});
		});
   
		$(document).on('click',".initiateRTS",function(){
			var enquiry_id = $(this).data('enq_id');
			var send_data = { id:enquiry_id };
			$.confirm({
				title: 'Confirm!',
				content: 'Are you sure you want to Initiate RTS',
				type: 'red',
				buttons: {   
					ok: {
						text: "ok!",
						btnClass: 'btn waves-effect waves-light btn-outline-success',
						keys: ['enter'],
						action: function(){
							$.ajax({
								url: base_url + controller + '/initiateRTS',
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
										initTable(); initMultiSelect();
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

    function statusTabChange(tableId,status,srnoPosition=1){
        $("#"+tableId).attr("data-url",'/getNpdEnqDTRows/'+status);
        ssTable.state.clear();initTable(srnoPosition);
    }
    function feasibilityRequest(id,status){
        var send_data = { id:id,status:status };
        $.confirm({
            title: 'Confirm!',
            content: 'Are you sure you want to Accept this Request',
            type: 'red',
            buttons: {   
                ok: {
                    text: "ok!",
                    btnClass: 'btn waves-effect waves-light btn-outline-success',
                    keys: ['enter'],
                    action: function(){
                        $.ajax({
                            url: base_url + controller + '/feasibilityRequest',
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
                                    initTable(); initMultiSelect();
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

    function sendMail(data){
        var button = data.button;if(button == "" || button == null){button="both";};
        var fnEdit = data.fnedit;if(fnEdit == "" || fnEdit == null){fnEdit="edit";}
        var fnsave = data.fnsave;if(fnsave == "" || fnsave == null){fnsave="save";}
        var savebtn_text = data.savebtn_text;if(savebtn_text == "" || savebtn_text == null){savebtn_text="Save";}
        var sendData = {id:data.id};
        if(data.approve_type){sendData = {id:data.id,approve_type:data.approve_type};}
        $.ajax({ 
            type: "POST",   
            url: base_url + controller + '/' + fnEdit,   
            data: sendData,
        }).done(function(response){
            $("#"+data.modal_id).modal();
            $("#"+data.modal_id+' .modal-body').html('');
            $("#"+data.modal_id+' .modal-title').html(data.title);
            $("#"+data.modal_id+' .modal-body').html(response);
            $("#"+data.modal_id+" .modal-body form").attr('id',data.form_id);
            //$("#"+data.modal_id+" .modal-footer .btn-save").html(savebtn_text);
            $("#"+data.modal_id+" .modal-footer .btn-save").attr('onclick',"store('"+data.form_id+"','"+fnsave+"');");
            $("#"+data.modal_id+" .modal-footer .btn-save-close").attr('onclick',"store('"+data.form_id+"','"+fnsave+"','save_close');");
            $("#"+data.modal_id+" .modal-footer .btn-close").attr('data-modal_id',data.form_id);
            if(button == "close"){
                $("#"+data.modal_id+" .modal-footer .btn-close").show();
                $("#"+data.modal_id+" .modal-footer .btn-save").hide();
                $("#"+data.modalId+" .modal-footer .btn-save-close").hide();
            }else if(button == "save"){
                $("#"+data.modal_id+" .modal-footer .btn-close").hide();
                $("#"+data.modal_id+" .modal-footer .btn-save").show();
                $("#"+data.modalId+" .modal-footer .btn-save-close").show();
            }else{
                $("#"+data.modal_id+" .modal-footer .btn-close").show();
                $("#"+data.modal_id+" .modal-footer .btn-save").show();
                $("#"+data.modalId+" .modal-footer .btn-save-close").show();
                $("#"+data.modal_id+" .modal-footer .btn-save").html("Send Mail");
            }
            initModalSelect();
            $(".single-select").comboSelect();
            $('.model-select2').select2({ dropdownParent: $('.model-select2').parent() });
            $("#"+data.modal_id+" .scrollable").perfectScrollbar({suppressScrollX: true});
            initMultiSelect();setPlaceHolder();
        });
    }

    function saveCFT(formId) {
        // var fd = $('#'+formId).serialize();
        setPlaceHolder();

        var form = $('#' + formId)[0];
        var fd = new FormData(form);
        $.ajax({
            url: base_url + controller + '/saveCFT',
            data: fd,
            type: "POST",
            processData: false,
            contentType: false,
            dataType: "json",
        }).done(function(data) {
            if (data.status === 0) {
                $(".error").html("");
                $.each(data.message, function(key, value) {
                    $("." + key).html(value);
                });
            } else if (data.status == 1) {
                initTable(0);
                // $('#' + formId)[0].reset(); //$(".modal").modal('hide');   
                toastr.success(data.message, 'Success', {
                    "showMethod": "slideDown",
                    "hideMethod": "slideUp",
                    "closeButton": true,
                    positionClass: 'toastr toast-bottom-center',
                    containerId: 'toast-bottom-center',
                    "progressBar": true
                });
                $("#cftTbodyData").html(data.html);
                $("#emp_id").val('');
                $("#renspSelect").val('');
                $(".single-select").comboSelect();
                reInitMultiSelect();
            } else {
                initTable(0);
                $('#' + formId)[0].reset();
                

                $(".modal").modal('hide');
                toastr.error(data.message, 'Error', {
                    "showMethod": "slideDown",
                    "hideMethod": "slideUp",
                    "closeButton": true,
                    positionClass: 'toastr toast-bottom-center',
                    containerId: 'toast-bottom-center',
                    "progressBar": true
                });
            }

        });
    }

    function feasibleMailSend(data){
        var button = data.button;if(button == "" || button == null){button="both";};
        var fnEdit = data.fnedit;if(fnEdit == "" || fnEdit == null){fnEdit="edit";}
        var fnsave = data.fnsave;if(fnsave == "" || fnsave == null){fnsave="save";}
        var savebtn_text = data.savebtn_text;if(savebtn_text == "" || savebtn_text == null){savebtn_text="Save";}
        var sendData = {id:data.id};
        if(data.approve_type){sendData = {id:data.id,approve_type:data.approve_type};}
        $.ajax({ 
            type: "POST",   
            url: base_url + controller + '/' + fnEdit,   
            data: sendData,
        }).done(function(response){
            $("#"+data.modal_id).modal();
            $("#"+data.modal_id+' .modal-body').html('');
            $("#"+data.modal_id+' .modal-title').html(data.title);
            $("#"+data.modal_id+' .modal-body').html(response);
            $("#"+data.modal_id+" .modal-body form").attr('id',data.form_id);
            //$("#"+data.modal_id+" .modal-footer .btn-save").html(savebtn_text);
            $("#"+data.modal_id+" .modal-footer .btn-save").attr('onclick',"saveFeasiblityMail('"+data.form_id+"','"+fnsave+"');");
            $("#"+data.modal_id+" .modal-footer .btn-save-close").attr('onclick',"saveFeasiblityMail('"+data.form_id+"','"+fnsave+"','save_close');");
            $("#"+data.modal_id+" .modal-footer .btn-close").attr('data-modal_id',data.form_id);
            if(button == "close"){
                $("#"+data.modal_id+" .modal-footer .btn-close").show();
                $("#"+data.modal_id+" .modal-footer .btn-save").hide();
                $("#"+data.modalId+" .modal-footer .btn-save-close").hide();
            }else if(button == "save"){
                $("#"+data.modal_id+" .modal-footer .btn-close").hide();
                $("#"+data.modal_id+" .modal-footer .btn-save").show();
                $("#"+data.modalId+" .modal-footer .btn-save-close").show();
            }else{
                $("#"+data.modal_id+" .modal-footer .btn-close").show();
                $("#"+data.modal_id+" .modal-footer .btn-save").show();
                $("#"+data.modalId+" .modal-footer .btn-save-close").show();
                $(".modal-footer .submitNMail").remove();
                var mailBtn = '<a id="mailBtn" class="btn btn-outline-info submitNMail btn-edit permission-modify"  data-val="2" data-msg=" Submit & Mail"  href="javascript:void(0)" datatip=" Submit & Mail" flow="down"><i class="mdi mdi-email-outline"></i> Submit & Mail</a>';
                $(".modal-footer").append(mailBtn);
                $("#"+data.modal_id+" .modal-footer .submitNMail").attr('onclick',"saveFeasiblityMail('"+data.form_id+"','"+fnsave+"','1');");

            }
            initModalSelect();
            $(".single-select").comboSelect();
            $('.model-select2').select2({ dropdownParent: $('.model-select2').parent() });
            $("#"+data.modal_id+" .scrollable").perfectScrollbar({suppressScrollX: true});
            initMultiSelect();setPlaceHolder();
        });
    }

    function saveFeasiblityMail(formId,fnsave,mail=0){
	// var fd = $('#'+formId).serialize();
	setPlaceHolder();
	if(fnsave == "" || fnsave == null){fnsave="save";}
	var form = $('#'+formId)[0];
	var fd = new FormData(form);
    fd.append('mail_status',mail);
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
			initTable(); $('#'+formId)[0].reset();$(".modal").modal('hide');
			toastr.success(data.message, 'Success', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
		}else{
			initTable(); $('#'+formId)[0].reset();$(".modal").modal('hide');
			toastr.error(data.message, 'Error', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
		}
				
	});
}

</script>