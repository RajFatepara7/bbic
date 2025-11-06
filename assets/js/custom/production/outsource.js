$(document).ready(function() {
    $(document).on('click',".createVendorChallan",function(){
        var modalId = 'modal-xl';
        var button = 'both';
        var party_id = $('#party_id').val();
        var party_name = $('#party_idc').val();
        var title ='Create Challan For : '+party_name;
        var formId = 'vendorChallanForm';
        var fnsave = $(this).data("fnsave");if(fnsave == "" || fnsave == null){fnsave="save";}
        $.ajax({ 
            type: "POST",   
            url: base_url + controller + '/createOutsourceChallan',   
            data: {party_id :party_id}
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

    $(document).on("click", ".challanCheck", function() {
        var id = $(this).data('rowid');
        $(".error").html("");
        if (this.checked) {
            $("#ch_qty" + id).removeAttr('disabled');
        } else {
            $("#ch_qty" + id).attr('disabled', 'disabled');
        }
    });

    $(document).on("keyup", ".challanQty", function() {
        var id = $(this).data('rowid');
        var ch_qty = $("#ch_qty" + id).val();
        var out_qty = $("#out_qty" + id).val();
        if (parseFloat(ch_qty) > parseFloat(out_qty)) {
            $("#ch_qty" + id).val('0');
        }
    });
});


function vendorMaterialReturn(data){
    var button = data.button;
    $.ajax({ 
        type: "POST",   
        url: base_url +controller+ '/vendorInward',   
        data: {challan_id:data.challan_id,job_trans_id:data.job_trans_id,ref_id:data.ref_id,job_card_id:data.job_card_id}
    }).done(function(response){
        $("#"+data.modal_id).modal();
        $("#"+data.modal_id+' .modal-title').html(data.title);
        $("#"+data.modal_id+' .modal-body').html(response);
        $("#"+data.modal_id+" .modal-body form").attr('id',data.form_id);
        $("#"+data.modal_id+" .modal-footer .btn-save").attr('onclick',"store('"+data.form_id+"');");
        if(data.button == "close"){
            $("#"+data.modal_id+" .modal-footer .btn-close").show();
            $("#"+data.modal_id+" .modal-footer .btn-save").hide();
        }else if(data.button == "save"){
            $("#"+data.modal_id+" .modal-footer .btn-close").hide();
            $("#"+data.modal_id+" .modal-footer .btn-save").show();
        }else{
            $("#"+data.modal_id+" .modal-footer .btn-close").show();
            $("#"+data.modal_id+" .modal-footer .btn-save").show();
        }
        $(".single-select").comboSelect();
        setPlaceHolder();
        initMultiSelect();
    });
}


function bulkMaterialReturn(data){
    var button = data.button;
    $.ajax({ 
        type: "POST",   
        url: base_url +controller+ '/bulkReceive',   
        data: {challan_id:data.challan_id,job_trans_id:data.job_trans_id,ref_id:data.ref_id,job_card_id:data.job_card_id}
    }).done(function(response){
        $("#"+data.modal_id).modal();
        $("#"+data.modal_id+' .modal-title').html(data.title);
        $("#"+data.modal_id+' .modal-body').html(response);
        $("#"+data.modal_id+" .modal-body form").attr('id',data.form_id);
        $("#"+data.modal_id+" .modal-footer .btn-save").attr('onclick',"storeWithController('"+data.form_id+"','saveBulkReceive','"+controller+"');");
        if(data.button == "close"){
            $("#"+data.modal_id+" .modal-footer .btn-close").show();
            $("#"+data.modal_id+" .modal-footer .btn-save").hide();
        }else if(data.button == "save"){
            $("#"+data.modal_id+" .modal-footer .btn-close").hide();
            $("#"+data.modal_id+" .modal-footer .btn-save").show();
        }else{
            $("#"+data.modal_id+" .modal-footer .btn-close").show();
            $("#"+data.modal_id+" .modal-footer .btn-save").show();
        }
        $(".single-select").comboSelect();
        setPlaceHolder();
        initMultiSelect();
    });
}


function createVendorChallan(data) { 
    var modalId = 'modal-xl';
    var button = 'both';
    var party_id = data.party_id;
    var party_name = data.party_name;
    var title ='Create Challan For : '+party_name;
    var formId = 'vendorChallanForm';
    var fnsave = $(this).data("fnsave");if(fnsave == "" || fnsave == null){fnsave="save";}
    $.ajax({
        url: base_url + controller + '/createOutsourceChallan',
        type: 'post',
        data: { party_id: data.party_id },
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

}

function saveVendorReceive(row_id){
    var job_card_id = $("#job_card_id").val();
    var product_id = $("#product_id").val();
    var entry_date = $("#entry_date").val();
    var in_challan_no = $("#in_challan_no").val();
    var job_ref_id = $("#job_ref_id_"+row_id).val();
    var challan_id = $("#challan_id_"+row_id).val();
    var out_qty = $("#out_qty_"+row_id).val();
    var batch_no = $("#batch_no_"+row_id).val();
    var rej_qty = $("#rej_qty_"+row_id).val();
    var rw_qty = $("#rw_qty_"+row_id).val();
    var hold_qty = $("#hold_qty_"+row_id).val();
    var without_prs_qty = $("#without_prs_qty_"+row_id).val();
    var vendor_id = $("#vendor_id_"+row_id).val();
    var job_approval_id = $("#job_approval_id_"+row_id).val();
    var in_process_id = $("#in_process_id_"+row_id).val();
    var out_process_id = $("#out_process_id_"+row_id).val();
    var ref_id = $("#ref_id_"+row_id).val();
    var remark = $("#remark_"+row_id).val();
    var fd = {
        job_card_id:job_card_id,
        product_id:product_id,
        entry_date:entry_date,
        in_challan_no:in_challan_no,
        out_qty:out_qty,
        batch_no:batch_no,
        rej_qty:rej_qty,
        rw_qty:rw_qty,
        hold_qty:hold_qty,
        without_prs_qty:without_prs_qty,
        vendor_id:vendor_id,
        job_approval_id:job_approval_id,
        in_process_id:in_process_id,
        out_process_id:out_process_id,
        ref_id:ref_id,
        job_ref_id:job_ref_id,
        challan_id:challan_id,
        remark:remark,
    };
    $.ajax({
		url: base_url + 'production/outsource/saveVendorReceive',
		data:fd,
		type: "POST",
		dataType:"json",
	}).done(function(data){
		if(data.status===0){
			$(".error").html("");
			$.each( data.message, function( key, value ) {$("."+key).html(value);});
		}else if(data.status==1){
			$("#chTbody").html("");
			$("#chTbody").html(data.transData);

			toastr.success(data.message, 'Success', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
		}else{
			toastr.error(data.message, 'Error', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
		}				
	});
}

function returnTrans(data){
    var button = data.button;
    $.ajax({ 
        type: "POST",   
        url: base_url +controller+ '/receiveChallanTrans',   
        data: {id:data.job_approval_id,job_trans_id:data.job_trans_id}
    }).done(function(response){
        $("#"+data.modal_id).modal();
        $("#"+data.modal_id+' .modal-title').html(data.title);
        $("#"+data.modal_id+' .modal-body').html(response);
        $("#"+data.modal_id+" .modal-body form").attr('id',data.form_id);
        $("#"+data.modal_id+" .modal-footer .btn-save").attr('onclick',"store('"+data.form_id+"');");
        if(data.button == "close"){
            $("#"+data.modal_id+" .modal-footer .btn-close").show();
            $("#"+data.modal_id+" .modal-footer .btn-save").hide();
        }else if(data.button == "save"){
            $("#"+data.modal_id+" .modal-footer .btn-close").hide();
            $("#"+data.modal_id+" .modal-footer .btn-save").show();
        }else{
            $("#"+data.modal_id+" .modal-footer .btn-close").show();
            $("#"+data.modal_id+" .modal-footer .btn-save").show();
        }
        $(".single-select").comboSelect();
        setPlaceHolder();
        initMultiSelect();
    });
}

