$(document).ready(function(){
    $(".newItem").hide();
	$(".newItem input").attr("disabled","disabled");
	$(".existingItem input").removeAttr("disabled");
	$(".existingItem select").removeAttr("disabled");
	$(".existingItem").show();
	$(document).on('change','#item_id',function(){
		if($(this).val() == ""){
			$("#item_type").val("");
			$("#item_code").val("");
			$("#item_name").val("");
			$("#hsn_code").val("");
			$("#gst_per").val("");
			$("#price").val("");
			$("#unit_name").val("");
			$("#unit_id").val("");
		}else{
			var itemData = $(this).find(":selected").data('row');
			console.log(itemData);
			$("#item_type").val(itemData.item_type);
			$("#item_code").val(itemData.item_code);
			$("#item_name").val(itemData.item_name);
			$("#batch_no").val(itemData.part_no);
			$("#drg_rev_no").val(itemData.drawing_no);
			$("#rev_no").val(itemData.rev_no);
			$("#job_card_id").val(itemData.application_industry);
			$("#hsn_code").val(itemData.hsn_code);
			$("#gst_per").val(itemData.gst_per);
			$("#price").val(itemData.price);
			$("#unit_name").val(itemData.unit_name);
			$("#unit_id").val(itemData.unit_id);
			$("#job_card_id").comboSelect();
		}		
	});
	$(document).on('keyup',"#item_idc",function(){
		$("#item_name").val($("#item_idc").val());
	});

    $(document).on('change keyup','#unit_id',function(){
        $("#unit_name").val($('#unit_idc').val());
    });

    $(document).on('change keyup','#party_id',function(){
		if($(this).val() != "" || $(this).val() != "0"){
			var partyData = $(this).find(":selected").data('row');
			var party_id = $(this).val();
			$("#party_name").val(partyData.party_name); 
			$.ajax({
				type: "POST",
				url: base_url + controller+'/getContactDetail',
				data: {
					party_id: party_id
				},
				dataType: 'json',
			}).done(function(response) {
				console.log(response);
				$("#contact_person").html("");
				$("#contact_person").html(response.contactOptions);
				$("#contact_person").comboSelect();
				
			});

		}else{
			$("#contact_person").val("");
			$("#contact_no").val("");
			$("#contact_email").val("");
			$("#party_phone").val("");
			$("#party_email").val("");
			$("#party_address").val("");
			$("#party_pincode").val("");
			$("#sales_executive").val("");
			$("#party_name").val(""); 
		}		
	});

	$(document).on('change','#contact_person',function(){
		if($(this).val() != "" || $(this).val() != "0"){
			var contactData = $(this).find(":selected").data('row');
			$("#contact_no").val(contactData.contact_phone);
			$("#contact_email").val(contactData.contact_email);
			$("#party_phone").val(contactData.contact_mobile);

		}else{
			$("#contact_person").val("");
			$("#contact_no").val("");
			$("#contact_email").val("");
			$("#party_phone").val("");
			$("#party_email").val("");
			
		}		
	});

    $(document).on('change keyup','#party_idc',function(){$("#party_name").val($('#party_idc').val()); });

    $(document).on('click','.saveItem',function(){
        var fd = $('#enquiryItemForm').serializeArray();
        var formData = {};
        $.each(fd,function(i, v) {
            formData[v.name] = v.value;
        });
        $(".item_name").html("");
		$(".qty").html("");
        $(".unit_id").html("");
		$(".item_name").html("");
        if(formData.item_name == ""){
			$(".item_name").html("Item Name is required.");
		}else{
			var item_names = $("input[name='item_name[]']").map(function(){return $(this).val();}).get();
			/* if ($.inArray(formData.item_name,item_names) >= 0) {
				$(".item_name").html("Item already added.");
			}else { */
			
				if(formData.qty == "" || formData.qty == "0"){
					if(formData.qty == "" || formData.qty == "0"){
						$(".qty").html("Qty is required.");
					}
				
				}else{
					formData.qty = parseFloat(formData.qty).toFixed(2);
					AddRow(formData);
                    $('#enquiryItemForm')[0].reset();
                    if($(this).data('fn') == "save"){
                        $("#item_idc").focus();
						if($("#enq_type").val() == 1){
                        	$("#item_id").comboSelect();
							$("#unit_id").comboSelect();
						}
                    }else if($(this).data('fn') == "save_close"){
                        $("#itemModel").modal('hide');
						if($("#enq_type").val() == 1){
                        	$("#item_id").comboSelect();
							$("#unit_id").comboSelect();
						}
                    }   
				}
			//}
		}
    });  
    
	$(document).on('click','.add-item',function(){
		$(".btn-close").show();
    	$(".btn-save").show();	
		$("#row_index").val("");
	});
    
    $(document).on('click','.btn-efclose',function(){
        $('#enquiryItemForm')[0].reset();
        $("#unit_id").comboSelect();
		$("#item_id").comboSelect();
		$('#enquiryItemForm .error').html('');	
    });	$("#item_name").attr("autocomplete","off");
	
	/* $('#item_name').typeahead({
		source: function(query, result)
		{
			$.ajax({
				url:base_url + controller + '/itemSearch',
				method:"POST",
				global:false,
				data:{query:query},
				dataType:"json",
				success:function(data){result($.map(data, function(item){return item;}));}
			});
		}
	 }); */

	$(document).on('change','#enq_type',function(){
		var enq_type = $(this).val();
		if(enq_type ==1){
			$(".newItem").hide();
			$(".newItem input").attr("disabled","disabled");
			$(".existingItem input").removeAttr("disabled");
			$(".existingItem select").removeAttr("disabled");
			$(".existingItem").show();
		}else{
			$(".newItem").show();
			$(".newItem input").removeAttr("disabled");
			$(".existingItem").hide();
			$(".existingItem input").attr("disabled","disabled");
			$(".existingItem select").attr("disabled","disabled");
		}
	});
});

function AddRow(data) {
	$('table#salesEnqItems tr#noData').remove();
	//Get the reference of the Table's TBODY element.
	var tblName = "salesEnqItems";
	
	var tBody = $("#"+tblName+" > TBODY")[0];
	
	
	
	//Add index cell
	//Add Row.
	if(data.row_index != ""){
		var trRow = data.row_index;
		//$("tr").eq(trRow).remove();
		$("#"+tblName+" tbody tr:eq("+trRow+")").remove();
	}
	var ind = (data.row_index == "")?-1:data.row_index;
	row = tBody.insertRow(ind);
	
	//Add index cell
	var countRow = (data.row_index == "")?($('#'+tblName+' tbody tr:last').index() + 1):(parseInt(data.row_index) + 1);
	var cell = $(row.insertCell(-1));
	cell.html(countRow);
	cell.attr("style","width:5%;");	
	
	var itemIdInput = $("<input/>",{type:"hidden",name:"item_id[]",value:data.item_id});
	var itemNameInput = $("<input/>",{type:"hidden",name:"item_name[]",value:data.item_name});
	var transIdInput = $("<input/>",{type:"hidden",name:"trans_id[]",value:data.trans_id});
	var partNoInput = $("<input/>",{type:"hidden",name:"batch_no[]",value:data.batch_no});
	
	var formEntryTypeInput = $("<input/>",{type:"hidden",name:"from_entry_type[]",value:data.from_entry_type});
	var itemTypeInput = $("<input/>",{type:"hidden",name:"item_type[]",value:data.item_type});
	var itemCodeInput = $("<input/>",{type:"hidden",name:"item_code[]",value:data.item_code});
	var drgRevNoInput = $("<input/>",{type:"hidden",name:"drg_rev_no[]",value:data.drg_rev_no});
	var revNoInput = $("<input/>",{type:"hidden",name:"rev_no[]",value:data.rev_no});
	var codDateInput = $("<input/>",{type:"hidden",name:"cod_date[]",value:data.cod_date});
	var industryInput = $("<input/>",{type:"hidden",name:"job_card_id[]",value:data.job_card_id});
	var projectNameInput = $("<input/>",{type:"hidden",name:"batch_qty[]",value:data.batch_qty});
	var itemDescInput = $("<input/>",{type:"hidden",name:"item_desc[]",value:data.item_desc});	
	var itemRemarkInput = $("<input/>",{type:"hidden",name:"item_remark[]",value:data.item_remark});
	var file3DInput = $("<input/>",{type:"hidden",name:"p_or_m[]",value:data.p_or_m});
	var draRcvInput = $("<input/>",{type:"hidden",name:"stock_eff[]",value:data.stock_eff});
	var qtyInput = $("<input/>",{type:"hidden",name:"qty[]",value:data.qty});
	var mfgRouteInput = $("<input/>",{type:"hidden",name:"automotive[]",value:data.automotive});
	var quoteReqInput = $("<input/>",{type:"hidden",name:"quote_rev_no[]",value:data.quote_rev_no});
	var fgWtInput = $("<input/>",{type:"hidden",name:"qty_kg[]",value:data.qty_kg});
	var surfaceAreaInput = $("<input/>",{type:"hidden",name:"packing_qty[]",value:data.packing_qty});
	var rmWtInput = $("<input/>",{type:"hidden",name:"dispatch_qty[]",value:data.dispatch_qty});
	var yearVolumInput = $("<input/>",{type:"hidden",name:"net_amount[]",value:data.net_amount});
	var prodDisInput = $("<input/>",{type:"hidden",name:"grn_data[]",value:data.grn_data});
	var hsnCodeInput = $("<input/>",{type:"hidden",name:"hsn_code[]",value:data.hsn_code});
	var gstPerInput = $("<input/>",{type:"hidden",name:"gst_per[]",value:data.gst_per});
	var priceInput = $("<input/>",{type:"hidden",name:"price[]",value:data.price});
	var unitIdInput = $("<input/>",{type:"hidden",name:"unit_id[]",value:data.unit_id});
	var unitNameInput = $("<input/>",{type:"hidden",name:"unit_name[]",value:data.unit_name});
	cell = $(row.insertCell(-1));
	cell.html("[ "+data.item_code+" ] "+data.item_name);
	cell.append(itemIdInput);
	cell.append(itemNameInput);
	cell.append(transIdInput);
	cell.append(mfgRouteInput);
	cell.append(formEntryTypeInput);
	cell.append(itemTypeInput);
	cell.append(itemCodeInput);
	cell.append(itemDescInput);
	cell.append(hsnCodeInput);
	cell.append(gstPerInput);
	cell.append(priceInput);
	cell.append(partNoInput);
	cell.append(drgRevNoInput);
	cell.append(revNoInput);
	cell.append(codDateInput);
	cell.append(industryInput);
	cell.append(projectNameInput);
	cell.append(itemRemarkInput);
	cell.append(file3DInput);
	cell.append(draRcvInput);
	cell.append(qtyInput);
	cell.append(mfgRouteInput);
	cell.append(quoteReqInput);
	cell.append(fgWtInput);
	cell.append(surfaceAreaInput);
	cell.append(rmWtInput);
	cell.append(yearVolumInput);
	cell.append(prodDisInput);
	cell.append(unitIdInput);
	cell.append(unitNameInput);
	
	cell = $(row.insertCell(-1));
	cell.html(data.batch_no);

	
	cell = $(row.insertCell(-1));
	cell.html(data.item_desc);

	cell = $(row.insertCell(-1));
	cell.html(data.item_remark);

	cell = $(row.insertCell(-1));
	cell.html(data.grn_data);

	cell = $(row.insertCell(-1));
	cell.html(((data.automotive == 1)?'Proto':'Regular'));

	cell = $(row.insertCell(-1));
	cell.html(((data.quote_rev_no == 1)?'Estimated':'Detail'));

	cell = $(row.insertCell(-1));
	cell.html(data.qty);



	
	//Add Button cell.
	cell = $(row.insertCell(-1));
	var btnRemove = $('<button><i class="ti-trash"></i></button>');
	btnRemove.attr("type", "button");
	btnRemove.attr("onclick", "Remove(this);");
    btnRemove.attr("style","margin-left:4px;");
	btnRemove.attr("class", "btn btn-outline-danger waves-effect waves-light");

    var btnEdit = $('<button><i class="ti-pencil-alt"></i></button>');
    btnEdit.attr("type", "button");
    btnEdit.attr("onclick", "Edit("+JSON.stringify(data)+",this);");
    btnEdit.attr("class", "btn btn-outline-warning waves-effect waves-light");

    cell.append(btnEdit);
	cell.append(btnRemove);
	cell.attr("class","text-center");
	cell.attr("style","width:10%;");
};

function Edit(data,button){
	console.log(data);
	var row_index = $(button).closest("tr").index();
    $("#itemModel").modal();
    $(".btn-close").hide();
    $(".btn-save").hide();
	var item_id = "";
	var item_name = "";
	if(data.item_id ==''){ $("#enq_type").val(2); }else{ $("#enq_type").val(1);}
	$("#enq_type").trigger('change');
    $.each(data,function(key, value) {
		if(key == "item_id"){item_id = value;} 
		if(key == "item_name"){item_name = value;} 
		$("#"+key).val(value);
	});  
	if(data.item_id ==''){$("#new_item_name").val(item_name);}else{ $("#item_id").comboSelect()}
	$("#row_index").val(row_index);	
	$("#automotive").comboSelect();
	$("#unit_id").comboSelect();
	
   
}

function Remove(button) {
	//Determine the reference of the Row using the Button.
	var row = $(button).closest("TR");
	var table = $("#salesEnqItems")[0];
	table.deleteRow(row[0].rowIndex);
	$('#salesEnqItems tbody tr td:nth-child(1)').each(function(idx, ele) {
        ele.textContent = idx + 1;
    });
	var countTR = $('#salesEnqItems tbody tr:last').index() + 1;
	if(countTR == 0){
		$("#tempItem").html('<tr id="noData"><td colspan="7" align="center">No data available in table</td></tr>');
	}	
};

function saveEnquiry(formId){
	var fd = $('#'+formId).serialize();
	$.ajax({
		url: base_url + controller + '/save',
		data:fd,
		type: "POST",
		dataType:"json",
	}).done(function(data){
		if(data.status===0){
			$(".error").html("");
			$.each( data.message, function( key, value ) {
				$("."+key).html(value);
			});
		}else if(data.status==1){
			toastr.success(data.message, 'Success', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
            window.location = data.url;
		}else{
			toastr.error(data.message, 'Error', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
		}				
	});
}