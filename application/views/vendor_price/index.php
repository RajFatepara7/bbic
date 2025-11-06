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
                                    <li class="nav-item"> <button onclick="statusTab('vendorPriceTbl',0);" class=" btn waves-effect waves-light btn-outline-info active mr-1" style="outline:0px" data-toggle="tab" aria-expanded="false">Pending</button> </li>
                                    <li class="nav-item"> <button onclick="statusTab('vendorPriceTbl',1);" class=" btn waves-effect waves-light btn-outline-info mr-1" style="outline:0px" data-toggle="tab" aria-expanded="false"> Approved </button> </li>
                                    <li class="nav-item"> <button onclick="statusTab('vendorPriceTbl',2);" class=" btn waves-effect waves-light btn-outline-info" style="outline:0px" data-toggle="tab" aria-expanded="false"> Rejected </button> </li>
                                </ul>
                            </div>
                            <div class="col-md-4">
                                <h4 class="card-title text-center">Vendor Price</h4>
                            </div>
                            <div class="col-md-4">
                                <button type="button" class="btn waves-effect waves-light btn-outline-primary float-right addNewPrice permission-write" data-button="both" data-modal_id="modal-lg" data-function="addVendorPrice" data-form_title="Add Price"><i class="fa fa-plus"></i> Add Price</button>
                            </div>                             
                        </div>                                         
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id='vendorPriceTbl' class="table table-bordered ssTable" data-url='/getDTRows'></table>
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

        $(document).on('click',".addNewPrice",function(){		
            var functionName = $(this).data("function");
            var controllerName = controller;
            var appendClassName = $(this).data('class_name');
            var modalId = $(this).data('modal_id');
            var button = $(this).data('button');
            var title = $(this).data('form_title');
            var formId = functionName.split('/')[0];
            var fnSave = $(this).data("fnsave");if(fnSave == "" || fnSave == null){fnSave="save";}
           
            
            $.ajax({ 
                type: "GET",   
                url: base_url + controller + '/' + functionName,   
                data: {}
            }).done(function(response){
                $("#"+modalId).modal();
                //$("#"+modalId).attr("class","modal fade master-form");
                $("#"+modalId+' .modal-title').html(title);
                $("#"+modalId+' .modal-body').html("");
                $("#"+modalId+' .modal-body').html(response);
                $("#"+modalId+" .modal-body form").attr('id',formId);
                $("#"+modalId+" .modal-footer .btn-save").attr('onclick',"storePrice('"+formId+"','"+fnSave+"','"+modalId+"');");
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
               
               
                $("#"+modalId+" .modal-body .single-select").comboSelect();
                $("#"+modalId+" .scrollable").perfectScrollbar({suppressScrollX: true});
                $('.model-select2').select2({ dropdownParent: $('.model-select2').parent() });
                initMultiSelect();setPlaceHolder();
            });
        });


        $(document).on('change','#item_id',function(){
            $("#vendor_id").val("");
            $("#processSelect").html("");
            $("#priceTbody").html("");
            reInitMultiSelect();
            $("#vendor_id").comboSelect();
        });
        $(document).on('change','#vendor_id',function(){
            var vendor_id = $("#vendor_id").val();
            var item_id = $("#item_id").val();
          
            $("#processSelect").html("");
            $("#priceTbody").html("");
            reInitMultiSelect();
            if(item_id && vendor_id){
                $.ajax({
                    url: base_url + controller + '/getProductProcessData',
                    data: {vendor_id:vendor_id,item_id:item_id},
                    type: "POST",
                    dataType:'json',
                    success:function(data){
                        $("#processSelect").html("");
                        $("#processSelect").html(data.processOption);
                        reInitMultiSelect();

                        $("#priceTbody").html(data.tbodyData);
                    }
                });
            }	
        });

        $(document).on('change','#grade_id',function(){
            var material_grade = $('#grade_id :selected').data('material_grade');
            $("#grade").val(material_grade);
        });
    });


    function approvePrice(id,name='Record'){
        var send_data = { id:id };
        $.confirm({
            title: 'Confirm!',
            content: 'Are you sure want to Approve this Price?',
            type: 'red',
            buttons: {   
                ok: {
                    text: "ok!",
                    btnClass: 'btn waves-effect waves-light btn-outline-success',
                    keys: ['enter'],
                    action: function(){
                        $.ajax({
                            url: base_url + controller + '/approvePrice',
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

    function rejectPrice(id,name='Record'){
        var send_data = { id:id };
        $.confirm({
            title: 'Confirm!',
            content: 'Are you sure want to Reject this Price?',
            type: 'red',
            buttons: {   
                ok: {
                    text: "ok!",
                    btnClass: 'btn waves-effect waves-light btn-outline-success',
                    keys: ['enter'],
                    action: function(){
                        $.ajax({
                            url: base_url + controller + '/rejectPrice',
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

    function storePrice(formId,fnsave,modalId){
        // var fd = $('#'+formId).serialize();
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
                $("#priceTbody").html(data.tbodyData);

                initTable(0); 
                $("#id").val("");
                $("#grade_id").val("");
                $("#rate").val("");
                $("#rate_unit").val("");
                $("#cycle_time").val("");
                $("#remark").val("");
                $("#rate_unit").comboSelect();
                $('.model-select2').select2({ dropdownParent: $('.model-select2').parent() });
                toastr.success(data.message, 'Success', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
            }else{
                initTable(); $('#'+formId)[0].reset();
                toastr.error(data.message, 'Error', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
            }
                    
        });
    }

    function editPrice(data){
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
            $("#"+data.modal_id+" .modal-footer .btn-save").attr('onclick',"storePrice('"+data.form_id+"','"+fnsave+"');");
            $("#"+data.modal_id+" .modal-footer .btn-save-close").attr('onclick',"storePrice('"+data.form_id+"','"+fnsave+"','save_close');");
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
            }
            initModalSelect();
            $(".single-select").comboSelect();
            $('.model-select2').select2({ dropdownParent: $('.model-select2').parent() });
            $("#"+data.modal_id+" .scrollable").perfectScrollbar({suppressScrollX: true});
            initMultiSelect();setPlaceHolder();
        });
    }

</script>