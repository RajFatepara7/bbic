<form id="addProcessDocuments" enctype="multipart/form-data">
    <div class="col-md-12">
        <div class="row">   
            <input type="hidden" id="id" name="id" value="" />
            <input type="hidden" id="item_id" name="item_id" value="<?=$item_id?>" />  
            <input type="hidden" id="file_type" name="file_type" value="<?=$file_type?>" />  

            <div class="col-md-3 form-group">
                <label for="doc_type">Document Type</label>
                <select name="doc_type" id="doc_type" class="form-control single-select req">
                    <option value="">Select Type</option>
                    <?php if($file_type == 1){ ?>
                    
                        <option value="1">Process Drawing</option>
                        <option value="2">Machine Program</option>
                        <option value="5">Setup Sheet</option>
                        <option value="6">Program Model</option>
                        <option value="7">QC CMM Program</option>
                        
                    <?php }else{ ?>
                    
                        <option value="3">Machine Drawing</option>
                        <option value="4">Casting Drawing</option>
                    
                    <?php } ?>
                </select>
            </div>     
            <?php if($file_type == 1){ ?>
            <div class="col-md-3 form-group">
                <label for="process_id">Production Process</label>
                <select name="process_id" id="process_id" class="form-control single-select req">
                    <option value="">Select Production Process</option>
                    <?php
                    if(!empty($processData)){
                        foreach ($processData as $row) :
                            echo '<option value="' . $row->process_id . '">' . $row->process_name . '</option>';
                        endforeach;
                    }
                    ?>
                </select>
            </div>   
            <?php } ?>
            <div class="col-md-3 form-group">
                <label for="prd_drg_no">Program/Drawing No.</label>
                <input type="text" name="prd_drg_no" id="prd_drg_no" class="form-control req" >
            </div>       
            <div class="col-md-3 form-group">
                <label for="prd_rev_no">Program/Drawing Rev. No.</label>
                <input type="text" name="prd_rev_no" id="prd_rev_no" class="form-control" >
            </div>        
            <div class="col-md-3 form-group">
                <label for="file_upload">Choose File</label>
                <input type="file" name="file_upload[]" id="file_upload" class="form-control-file req" multiple="multiple">
            </div>       
            <div class="col-md-7 form-group">
                <label for="remark">Remark</label>
                <input type="text" name="remark" id="remark" class="form-control" >
            </div>      
            <div class="col-md-2 form-group">
                <label>&nbsp;</label>
                <button type="button" class="btn btn-outline-success btn-save float-right btn-block" onclick="saveProcessDocuments('addProcessDocuments','saveProcessDocuments');"><i class="fa fa-check"></i> Save</button>
            </div>
        </div>
    </div>
</form>
<div class="col-md-12">
    <div class="row table-responsive">
		<?= (!empty($processDocBody['tbodyData']) ? '<div class="scrollable" style="height:20vh;">' : '') ?>
        <table id="prod_process_tbl" class="table excel_table table-bordered">
            <thead class="thead-info">
                <tr class="text-center">
                    <th style="width:5%;">#</th>
                    <th style="width:10%;">Document Type</th>
                    <?php if($file_type == 1): ?>
                    <th style="width:20%;">Product Process</th>
                    <?php endif; ?>
                    <th style="width:10%;">Program/Drawing No.</th>
                    <th style="width:10%;">Program/Revision No.</th>
                    <th style="width:10%;">Remark</th>
                    <th style="width:10%;">File</th>
                    <th style="width:10%;">Status</th>
                    <th style="width:10%;">Action</th>
                </tr>
            </thead>
            <tbody id="processDocBody">
                <?= (!empty($processDocBody['tbodyData']) ? $processDocBody['tbodyData'] : '<tr><td colspan="9" style="text-align:center;">No Data Found</td></tr>') ?>
            </tbody>
        </table>
        <?= (!empty($processDocBody['tbodyData']) ? '</div>' : '') ?>
    </div>
</div>

<script>
function saveProcessDocuments(){
    setPlaceHolder();
    var formId = 'addProcessDocuments';
	var form = $('#'+formId)[0];
	var fd = new FormData(form); 

    valid = 1;
    if(valid){
        $.ajax({
            url: base_url + controller + '/saveProcessDocuments',
            data:fd,
            type: "POST",
            processData:false,
            contentType:false,
            dataType:"json",
            success:function(data){
                if(data.status===0){
                    $(".error").html("");
                    $.each( data.message, function( key, value ) {$("."+key).html(value);});
                }else{
					$('#processDocBody').html("");
                    $("#processDocBody").html(data.tbodyData);
                    $("#doc_type").val("");
			        $("#doc_type").comboSelect();
                    $("#process_id").val("");
			        $("#process_id").comboSelect();
                    $("#prd_drg_no").val("");
                    $("#prd_rev_no").val("");
                    $("#file_upload").val("");
                    $("#remark").val("");
                    toastr.success(data.message, 'Success', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
                }
            }
        });
    }
}

function trashProcessDocuments(id,item_id,file_type,name='Record'){
	var send_data = { id:id, item_id:item_id,file_type:file_type };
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
						url: base_url + controller + '/deleteProcessDocuments',
						data: send_data,
						type: "POST",
						dataType:"json",
						success:function(data)
						{
							if(data.status==0)
							{
								toastr.error(data.message, 'Sorry...!', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
							}else
                            {
                                $('#processDocBody').html("");
                                $("#processDocBody").html(data.tbodyData);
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

function approveProcessDocuments(id,item_id,file_type,name='Record'){
	var send_data = { id:id, item_id:item_id,file_type:file_type };
	$.confirm({
		title: 'Confirm!',
		content: 'Are you sure want to Approve this '+name+'?',
		type: 'green',
		buttons: {   
			ok: {
				text: "ok!",
				btnClass: 'btn waves-effect waves-light btn-outline-success',
				keys: ['enter'],
				action: function(){
					$.ajax({
						url: base_url + controller + '/approveProcessDocuments',
						data: send_data,
						type: "POST",
						dataType:"json",
						success:function(data)
						{
							if(data.status==0)
							{
								toastr.error(data.message, 'Sorry...!', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
							}else
                            {
                                $('#processDocBody').html("");
                                $("#processDocBody").html(data.tbodyData);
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