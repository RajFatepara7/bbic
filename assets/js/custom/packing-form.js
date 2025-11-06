$(document).ready(function(){
    if($("#packing_type").val() == 2){
        $("#total_box").val(1).attr('readonly',true);
    }else{
        $("#total_box").val("").attr('readonly',false);
    }

    $(document).on("change","#packing_type",function(){
        $('#qty_box,#total_box,#total_box_qty,#total_qty').val("");
        $('#box_item_id,#partistion_item_id,#partistion_item_qty,#item_id,#wt_pcs,#casting_weight,#remark').val("");
        $("#batchData").html('<tr id="batchNoData"><td colspan="5" class="text-center">No data available in table</td></tr>');
        $("#tempItem").html('<tr id="noData"><td colspan="10" class="text-center">No data available in table</td></tr>');
        if($(this).val() == 2){
            $("#total_box").val(1).attr('readonly',true);
        }else{
            $("#total_box").val("").attr('readonly',false);
        }
    });

    $(document).on("change","#item_id",function(){
        var fg_id = $(this).val();
        if(fg_id != ""){            
            getProductBatchDetails(fg_id);            
        }else{
            $("#batchData").html('<tr id="batchNoData"><td colspan="5" class="text-center">No data available in table</td></tr>');
            $('#total_qty').val(0);
        }
    });

    $(document).on('keyup change','.calculateBatchQty',function(){
        var row_id = $(this).data('srno');
        var batch_qty = $(this).val();
        var stock_qty = $("#batch_stock_"+row_id).val();

        $(".batch_qty_"+row_id).html('');
        if(parseFloat(batch_qty) > parseFloat(stock_qty)){
            $(".batch_qty_"+row_id).html('Invalid Qty.');
            $(this).val("");
        }

        var batchQtyArr = $(".calculateBatchQty").map(function(){return $(this).val();}).get();;
        var batchQtySum = 0;
        $.each(batchQtyArr,function(){batchQtySum += parseFloat(this) || 0;});
        $('#total_qty').val(batchQtySum);
    });

    $(document).on('keyup change','.totalQtyNos',function(){
        var qty_box = $("#qty_box").val();
        var total_box = $("#total_box").val();
        
        qty_box = (qty_box != 0 || qty_box != "")?qty_box:0;
        total_box = (total_box != 0 || total_box != "")?total_box:0;
        
        var total_qty = parseFloat((parseFloat(qty_box) * parseFloat(total_box))).toFixed(3);
        $("#total_box_qty").val(total_qty);
    });

    $(document).on('click','.add-item',function(){
        var formData = {};
        formData.item_id = $("#item_id").val();
        formData.item_name = $("#item_id :selected").text();
        formData.box_item_id = $("#box_item_id").val();
        formData.box_item_name = $("#box_item_idc").val();
        formData.qty_box = $("#qty_box").val();
        formData.total_box = $("#total_box").val();
        formData.total_box_qty = $("#total_box_qty").val();
        formData.remark = $("#remark").val();
        formData.partistion_item_id = $("#partistion_item_id").val();
        formData.partistion_item_name = $("#partistion_item_idc").val();
        formData.partistion_item_qty = $("#partistion_item_qty").val();
        formData.wt_pcs = $("#wt_pcs").val();
        formData.casting_weight = $("#casting_weight").val();
        formData.dispatch_qty = 0;

        var batch_qty = $("input[name='batch_qty[]']").map(function(){return $(this).val();}).get();
		var batch_no = $("input[name='batch_no[]']").map(function(){return $(this).val();}).get();
		var location_id = $("input[name='location_id[]']").map(function(){return $(this).val();}).get();
		var batch_id = $("input[name='batch_id[]']").map(function(){return $(this).val();}).get();
		var location_name = $("input[name='location_name[]']").map(function(){return $(this).val();}).get();
		var material_grade = $("input[name='material_grade[]']").map(function(){return $(this).val();}).get();
        var total_batch_qty = $("#total_qty").val();        

        var valid = 1; $(".materialDetails .error").html("");
        if(formData.item_id == ""){ $(".item_id").html("Product Name is required."); valid = 0; }
        if(formData.box_item_id == ""){ $(".box_item_id").html("Packing Material is required."); valid = 0; }
        if(formData.qty_box == "" || parseFloat(formData.qty_box) == 0){ $(".box_qty").html("Qty Per Box is required."); valid = 0; }
        if(formData.total_box == "" || parseFloat(formData.total_box) == 0){ $(".total_box").html("Total Box is required."); valid = 0; }
        if(formData.total_box_qty == "" || parseFloat(formData.total_box_qty) == 0){ $(".total_box_qty").html("Total Qty is required."); valid = 0; }
        if(parseFloat(formData.total_box_qty) > 0 && parseFloat(formData.total_box_qty) != parseFloat(total_batch_qty)){
            $(".batchDetails").html("Packing Qty and Total Qty (Nos) is mismatch."); valid = 0;           
        }        

        if(valid == 1){
            var batch_detail = [];var i = 0;var index = 1;var cl_stock = 0;
            $.each(batch_qty,function(key, value){
                if(parseFloat(value) > 0){
                    batch_detail[i] = {'batch_id':batch_id[key],'batch_no':batch_no[key],'location_id':location_id[key],'location_name':location_name[key],'batch_qty':value,'material_grade':material_grade[key]};
                    cl_stock = 0;
                    cl_stock = parseFloat(parseFloat($("#batchData #batch_stock_"+index).val()) - value)
                    
                    $("#batchData #batch_qty_"+index).val("");
                    $("#batchData #batch_stock_"+index).val(cl_stock);
                    $("#batchData #closing_stock_"+index).html(cl_stock);
                    $("#total_qty").val("0");
                    i++;
                }index++;
            });
            formData.batch_detail = JSON.stringify(batch_detail);

            formData.trans_id = "";
            AddRow(formData);

            $.each(formData,function(key,value){ $("#"+key).val(""); });
            $("#box_item_id,#partistion_item_id").comboSelect();
            initModalSelect();

            if($("#packing_type").val() == 2){
                $("#box_item_id").val(formData.box_item_id).comboSelect();
                $("#total_box").val(1).attr('readonly',true);
            }

            $("#batchData").html('<tr id="batchNoData"><td colspan="5" class="text-center">No data available in table</td></tr>');            
        }
    });
});

function getProductBatchDetails(item_id){
    $.ajax({
        url: base_url + controller + '/getProductBatchDetails',
        type:'post',
        data:{item_id:item_id},
        dataType:'json',
        beforeSend: function(){
            $('#batchData').html('<tr><td colspan="5" class="text-center">Loading...</td></tr>');
        },
        success:function(data){
            $("#batchData").html("");
            $("#batchData").html(data.batchTbody);
            $('#total_qty').val(0);

            var batchDetails = $(".batchValues").map(function(){return JSON.parse($(this).val());}).get();
            $.each(batchDetails,function(key, row){
                if(parseFloat(row.batch_qty) > 0){
                    var cl_stock = $('#batchData #'+row.batch_id+' input[name="batch_stock[]"]').val();          
                    cl_stock = parseFloat(parseFloat(cl_stock) - parseFloat(row.batch_qty));
                    $('#batchData #'+row.batch_id+' input[name="batch_stock[]"]').val(cl_stock);
                    $('#batchData #'+row.batch_id+' td:nth-child(5)').html(cl_stock);
                }
            });
        }
    });
}

var itemCount = 0;
function AddRow(data){
	var tblName = "packingItems";

    //Remove blank line
    $('table#'+tblName+' tr#noData').remove();
	
	//Get the reference of the Table's TBODY element.
	var tBody = $("#"+tblName+" > TBODY")[0];
	
	//Add Row.
	row = tBody.insertRow(-1);
	
	//Add index cell
	var countRow = $('#'+tblName+' tbody tr:last').index() + 1;
	var cell = $(row.insertCell(-1));
	cell.html(countRow);
	cell.attr("style","width:5%;");	

    var idInput = $("<input/>",{type:"hidden",name:"material_data["+itemCount+"][id]",value:data.trans_id});
    var boxIdInput = $("<input/>",{type:"hidden",name:"material_data["+itemCount+"][box_item_id]",value:data.box_item_id});
    var partistionItemIdInput = $("<input/>",{type:"hidden",name:"material_data["+itemCount+"][partistion_item_id]",value:data.partistion_item_id});
    var partistionItemQtyInput = $("<input/>",{type:"hidden",name:"material_data["+itemCount+"][partistion_item_qty]",value:data.partistion_item_qty});
    var batchDataInput = $("<input/>",{type:"hidden",name:"material_data["+itemCount+"][batch_detail]",class:((data.trans_id == "")?"batchValues":""),value:data.batch_detail});
    var cell = $(row.insertCell(-1));
	cell.html(data.box_item_name);
    cell.append(idInput,boxIdInput,partistionItemIdInput,partistionItemQtyInput,batchDataInput);

    var itemIdInput = $("<input/>",{type:"hidden",name:"material_data["+itemCount+"][item_id]",value:data.item_id});    
    var wtPcsInput = $("<input/>",{type:"hidden",name:"material_data["+itemCount+"][wt_pcs]",value:data.wt_pcs});
    var castingWeightInput = $("<input/>",{type:"hidden",name:"material_data["+itemCount+"][casting_weight]",value:data.casting_weight});
    var cell = $(row.insertCell(-1));
	cell.html(data.item_name);
    cell.append(itemIdInput,wtPcsInput,castingWeightInput);

    var qtyBoxInput = $("<input/>",{type:"hidden",name:"material_data["+itemCount+"][qty_box]",value:data.qty_box});
    var cell = $(row.insertCell(-1));
	cell.html(data.qty_box);
    cell.append(qtyBoxInput);

    var totalBoxInput = $("<input/>",{type:"hidden",name:"material_data["+itemCount+"][total_box]",value:data.total_box});
    var totalBoxDiv = $("<div></div>",{class:'error total_box_'+itemCount});
    var cell = $(row.insertCell(-1));
	cell.html(data.total_box);
    cell.append(totalBoxInput,totalBoxDiv);

    var totalBoxQtyInput = $("<input/>",{type:"hidden",name:"material_data["+itemCount+"][total_box_qty]",value:data.total_box_qty});
    var cell = $(row.insertCell(-1));
	cell.html(data.total_box_qty);
    cell.append(totalBoxQtyInput);

    var cell = $(row.insertCell(-1));
	cell.html(data.partistion_item_name);

    var partistionItemQtyDiv = $("<div></div>",{class:'error partistion_item_qty_'+itemCount});
    var cell = $(row.insertCell(-1));
	cell.html(data.partistion_item_qty);
    cell.append(partistionItemQtyDiv);

    var remarkInput = $("<input/>",{type:"hidden",name:"material_data["+itemCount+"][remark]",value:data.remark});
    var cell = $(row.insertCell(-1));
	cell.html(data.remark);
    cell.append(remarkInput);

    //Add Button cell.
	cell = $(row.insertCell(-1));
	var btnRemove = $('<button><i class="ti-trash"></i></button>');
	btnRemove.attr("type", "button");
	btnRemove.attr("onclick", "Remove(this,"+data.trans_id+");");
    btnRemove.attr("style","margin-left:4px;");
	btnRemove.attr("class", "btn btn-outline-danger waves-effect waves-light");

    if(parseFloat(data.dispatch_qty) == 0){
        cell.append(btnRemove);
    }else{
        cell.html("");
    }    
	cell.attr("class","text-center");
	cell.attr("style","width:10%;");

    itemCount++;
}

function Remove(button,trans_id){
    var tblName = "packingItems";
    
    //Determine the reference of the Row using the Button.
	var row = $(button).closest("TR");
	var table = $("#"+tblName)[0];
    if(trans_id == ""){
	    table.deleteRow(row[0].rowIndex);
    }else{
        $.ajax({
            url : base_url + controller + '/deletePackingTrans',
            type : 'post',
            data : {id:trans_id},
            dataType : 'json',
        }).done(function(res){
            if(res.status==1){
                table.deleteRow(row[0].rowIndex);
            }
            console.log(res.message);
        });
    }

	$('#'+tblName+' tbody tr td:nth-child(1)').each(function(idx, ele) {
        ele.textContent = idx + 1;
    });
	var countTR = $('#'+tblName+' tbody tr:last').index() + 1;
    if(countTR == 0){
        $("#tempItem").html('<tr id="noData"><td colspan="10" class="text-center">No data available in table</td></tr>');
    }
}

function savePacking(formId){
    $("#batchData").html('<tr id="batchNoData"><td colspan="5" class="text-center">No data available in table</td></tr>');

	var fd = $('#'+formId)[0];
    var formData = new FormData(fd);

	$.ajax({
		url: base_url + controller + '/save',
		data:formData,
        processData: false,
        contentType: false,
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
            window.location = base_url + controller;
		}else{
			toastr.error(data.message, 'Error', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
		}				
	});
}