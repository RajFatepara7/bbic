$(document).ready(function () {
    $(".uploadExcelDiv").hide();
	$(document).on('change', '#entry_method', function () {
        var entry_method = $(this).val();
        if(entry_method == 1){
            //$(".orderItemForm").show();
            //$(".itemDetails").show();
            $(".uploadExcelDiv").hide();
        }else{
            $(".uploadExcelDiv").show();
            //$(".orderItemForm").hide();
            //$(".itemDetails").hide();
        }
    });

    $(document).on("change", "#item_id", function () {
        var itemId = $(this).val();
        $(".item_id").html("");
        if (itemId == "") {
            $(".item_id").html("Please Select Item.");
        } else {
            var itemData = $("#item_id :selected").data('row');
            $("#item_name").val(itemData.item_name);
            $("#item_description").val(itemData.item_name);
            $("#item_code").val(itemData.item_code);
           
        }
    });

    $(document).on('click', '.saveItem', function () {
        var fd = $('.orderItemForm').find('input,select,textarea').serializeArray();
        var formData = {};
        $.each(fd, function (i, v) {
            formData[v.name] = v.value;
        });
        $(".error").html("");
        
        var valid =1;
        
        if (formData.item_id == "") {
            $(".item_id").html("Item Name is required..");
            valid =0;
        }
        if (formData.location_id == "") {
            $(".location_id").html("location is required..");
            valid =0;
        }
        if (formData.batch_no == "") {
            $(".batch_no").html("Batch No/Heat No is required..");
            valid =0;
        }
        if (formData.qty == "" || parseFloat(formData.qty) <=0) {
            $(".qty").html("Qty is required.");
            valid =0;
        }
        if(valid){
            formData.location_name = $("#location_id :selected").data('location_name');
            AddRow(formData);
        
            resetFormByClass('orderItemForm');
            $("#item_id").focus();
            $("#item_id").comboSelect();
            $("#location_id").comboSelect();
        }
    });
});

function readButton() {
	var fileInput = document.getElementById('fi_excel');
	var file = fileInput.files[0];
	console.log(file);
	var reader = new FileReader();
	reader.onload = function(e) {
		var data = new Uint8Array(e.target.result);
		var workbook = XLSX.read(data, { type: 'array',cellText:false,cellDates:true });

		var sheetName = workbook.SheetNames[0]; // Assuming the first sheet
		var worksheet = workbook.Sheets[sheetName];

		var jsonData = XLSX.utils.sheet_to_json(worksheet, { header: 1,raw:false,dateNF:'dd-mm-yyyy' });

		// Process the data or display it in the table

		//Remove blank line.
		$('table#salesOrderBomItems > TBODY').html("");

		$.each(jsonData,function(ind,row){ 
			if(ind > 0){
				var item_id = "";
				if(row[1]){
					row[9] = row[9] || -1;
					$.ajax({
						url : base_url + controller + '/getItemDetails',
						type : 'post',
						data : { item_code : row[9], part_no : row[12] },
						global:false ,
						dataType:'json',
					}).done(function(res){
						item_id = "";
						var formData = {};
						if(res != ""){
							var itemDetail = res.data.itemDetail;
							if(itemDetail != null){
								item_id = itemDetail.id;
								formData.item_id = item_id;
								formData.item_code = itemDetail.item_code;
								formData.item_name = row[10];
							}                            
						}
						row[9] = (row[9] != -1)?row[9]:"";
						row.push(item_id);
						
						formData.row_index = '';
						formData.trans_id = '';
						formData.m_outward_no = row[0];
						
						formData.mo_date = row[1];
						formData.oa_no = row[2];
                        formData.party_code = row[3];
						formData.po_no = row[4];
						formData.po_line = row[5];
						formData.po_qty = row[6];
						formData.item_description = row[10];
						formData.item_remark = row[7];
						formData.prc_no = row[8];
						formData.pattern_no = row[11];
						formData.part_no = row[12];
						formData.mc_drw_no = row[13];
						formData.material_grade = row[14];
						formData.batch_no = row[15];
						formData.wt_pcs = row[16];
						formData.qty = row[17];
						formData.location_id = 32;
						formData.location_name = "[General GIR] GIR Store";

						AddRow(formData);
					});
				} 
			} 
		});
	};
	reader.readAsArrayBuffer(file);      

	$("#fi_excel").val('');
}

function AddRow(data) {
    $('table#inwardItems tr#noData').remove();
	//Get the reference of the Table's TBODY element.
	var tblName = "inwardItems";
	
	var tBody = $("#"+tblName+" > TBODY")[0];
	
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


    var mOutInput = $("<input/>", { type: "hidden", name: "m_outward_no[]", value: data.m_outward_no });
	var mOutErrorDiv = $("<div></div>",{class:"error m_outward_no"+countRow});
    cell = $(row.insertCell(-1));
    cell.html(data.m_outward_no);
    cell.append(mOutInput);
    cell.append(mOutErrorDiv);

    var moDateInput = $("<input/>", { type: "hidden", name: "mo_date[]", value: data.mo_date });
    cell = $(row.insertCell(-1));
    cell.html(data.mo_date);
    cell.append(moDateInput);

    var itemIdInput = $("<input/>", { type: "hidden", name: "item_id[]", value: data.item_id });
    var itemCodeInput = $("<input/>", { type: "hidden", name: "item_code[]", value: data.item_code });
    var itemDescInput = $("<input/>", { type: "hidden", name: "item_description[]", value: data.item_description });
    var transIdInput = $("<input/>", { type: "hidden", name: "trans_id[]", value: data.trans_id });
	var itemErrorDiv = $("<div></div>",{class:"error item_id"+countRow});
    cell = $(row.insertCell(-1));
    cell.html(data.item_description);
    cell.append(itemIdInput);
    cell.append(itemCodeInput);
    cell.append(itemDescInput);
    cell.append(transIdInput);
    cell.append(itemErrorDiv);
  
    var partNoInput = $("<input/>", { type: "hidden", name: "part_no[]", value: data.part_no });
    cell = $(row.insertCell(-1));
    cell.html(data.part_no);
    cell.append(partNoInput);

    var gradeErrorDiv = $("<div></div>",{class:"error material_grade"+countRow});
    var materialGradeInput = $("<input/>", { type: "hidden", name: "material_grade[]", value: data.material_grade });
    cell = $(row.insertCell(-1));
    cell.html(data.material_grade);
    cell.append(materialGradeInput);
    cell.append(gradeErrorDiv);
 
    var qtyInput = $("<input/>", { type: "hidden", name: "qty[]", value: data.qty });
    var wtPcsInput = $("<input/>", { type: "hidden", name: "wt_pcs[]", value: data.wt_pcs });
    cell = $(row.insertCell(-1));
    cell.html(data.qty);
    cell.append(qtyInput);
    cell.append(wtPcsInput);

    var locationIdInput = $("<input/>", { type: "hidden", name: "location_id[]", value: data.location_id });
    cell = $(row.insertCell(-1));
    cell.html(data.location_name);
    cell.append(locationIdInput);

    var batchInput = $("<input/>", { type: "hidden", name: "batch_no[]", value: data.batch_no });
    cell = $(row.insertCell(-1));
    cell.html(data.batch_no);
    cell.append(batchInput);

    var mcDrwNoInput = $("<input/>", { type: "hidden", name: "mc_drw_no[]", value: data.mc_drw_no });
    cell = $(row.insertCell(-1));
    cell.html(data.mc_drw_no);
    cell.append(mcDrwNoInput);

    var oa_noInput = $("<input/>", { type: "hidden", name: "oa_no[]", value: data.oa_no });
    var pCodeInput = $("<input/>", { type: "hidden", name: "party_code[]", value: data.party_code });
    cell = $(row.insertCell(-1));
    cell.html(data.oa_no);
    cell.append(oa_noInput);
    cell.append(pCodeInput);

    var poNoInput = $("<input/>", { type: "hidden", name: "po_no[]", value: data.po_no });
    cell = $(row.insertCell(-1));
    cell.html(data.po_no);
    cell.append(poNoInput);

    var poLineInput = $("<input/>", { type: "hidden", name: "po_line[]", value: data.po_line });
    cell = $(row.insertCell(-1));
    cell.html(data.po_line);
    cell.append(poLineInput);

    var poQtyInput = $("<input/>", { type: "hidden", name: "po_qty[]", value: data.po_qty });
    cell = $(row.insertCell(-1));
    cell.html(data.po_qty);
    cell.append(poQtyInput);

    var prcNoInput = $("<input/>", { type: "hidden", name: "prc_no[]", value: data.prc_no });
    cell = $(row.insertCell(-1));
    cell.html(data.prc_no);
    cell.append(prcNoInput);

    var patternInput = $("<input/>", { type: "hidden", name: "pattern_no[]", value: data.pattern_no });
    cell = $(row.insertCell(-1));
    cell.html(data.pattern_no);
    cell.append(patternInput);

    var remarksInput = $("<input/>", { type: "hidden", name: "item_remark[]", value: data.item_remark });
  
    cell = $(row.insertCell(-1));
    cell.html(data.item_remark);
    cell.append(remarksInput);
 
    //Add Button cell.
    cell = $(row.insertCell(-1));
    if(data.status !=1){
        var btnRemove = $('<button><i class="ti-trash"></i></button>');
        btnRemove.attr("type", "button");
        btnRemove.attr("onclick", "Remove(this);");
        btnRemove.attr("style", "margin-left:4px;");
        btnRemove.attr("class", "btn btn-outline-danger waves-effect waves-light");
        var btnEdit = $('<button><i class="ti-pencil-alt"></i></button>');
        btnEdit.attr("type", "button");
        btnEdit.attr("onclick", "Edit(" + JSON.stringify(data) + ",this);");
        btnEdit.attr("class", "btn btn-outline-warning waves-effect waves-light");
        cell.append(btnEdit);
        cell.append(btnRemove);
        cell.attr("class", "text-center");
        cell.attr("style", "width:10%;");
    }
};

function saveInward(formId) {
    var fd = $('#'+formId)[0];
    var formData = new FormData(fd);
    $.ajax({
        url: base_url + controller + '/save',
        data:formData,
        processData: false,
        contentType: false,
		type: "POST",
		dataType:"json",
    }).done(function (data) {
        if (data.status === 0) {
            $(".error").html("");
            $.each(data.message, function (key, value) {
                $("." + key).html(value);
            });
        } else if (data.status == 1) {
            toastr.success(data.message, 'Success', {
                "showMethod": "slideDown",
                "hideMethod": "slideUp",
                "closeButton": true,
                positionClass: 'toastr toast-bottom-center',
                containerId: 'toast-bottom-center',
                "progressBar": true
            });
            var url = base_url + controller
            window.location = url;
        } else {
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

function Edit(data,button){
	var row_index = $(button).closest("tr").index();
    $("#itemModel").modal();
    var fnm = "";
	$.each(data, function (key, value) {
        $("#" + key).val(value);
    });
    $("#item_id").comboSelect();
    $("#material_grade").comboSelect();
    $("#location_id").comboSelect();
    $("#row_index").val(row_index);	
}

function Remove(button) {
    //Determine the reference of the Row using the Button.
    var row = $(button).closest("TR");
    var table = $("#inwardItems")[0];
    table.deleteRow(row[0].rowIndex);
    $('#inwardItems tbody tr td:nth-child(1)').each(function (idx, ele) {
        ele.textContent = idx + 1;
    });
	$('#inwardItems tbody tr td:nth-child(2) div').each(function(idx, ele) {
		let newIdx = idx + 1;
		$(this).attr('class','error');
		$(this).addClass('m_outward_no'+newIdx);
	});
	$('#inwardItems tbody tr td:nth-child(4) div').each(function(idx, ele) {
		let newIdx = idx + 1;
		$(this).attr('class','error');
		$(this).addClass('item_id'+newIdx);
	});
    $('#inwardItems tbody tr td:nth-child(6) div').each(function(idx, ele) {
		let newIdx = idx + 1;
		$(this).attr('class','error');
		$(this).addClass('material_grade'+newIdx);
	});
		
    var countTR = $('#inwardItems tbody tr:last').index() + 1;
    if (countTR == 0) {
		$("#tempItem").html('<tr id="noData"><td colspan="18" align="center">No data available in table</td></tr>');
    }
};

function resetFormByClass(cls) {
    $('.' + cls + " input").each(function(){
		if($(this).data('resetval')){$(this).val($(this).data('resetval'));}else{$(this).val('');}
	});
    $('.' + cls).find('select').val('');
    $('.' + cls).find('textarea').val('');
    $(".single-select").comboSelect();
}