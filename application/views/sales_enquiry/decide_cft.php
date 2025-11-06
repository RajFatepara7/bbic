<form>
    <div class="col-md-12">
        <div class="row">
            <input type="hidden" id="enq_id" name="enq_id" value="<?=$enqData->id?>">
            <input type="hidden" name="id" id="id"  value="" />
            <div class="col-md-6 form-group">
                <label for="emp_id">Employee</label>
                <select name="emp_id" id="emp_id" class="form-control single-select req">
                    <option value="">Select Employee</option>
                    <?php
                    if(!empty($empList)){
                        foreach($empList as $row){
                            ?>
                            <option value="<?=$row->id?>"><?=$row->emp_name?></option>
                            <?php
                        }
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-6">  
                <label for="responsibility">Responsibility</label>
                <div class="input-group">
                    <select id="renspSelect" class="form-control jp_multiselect req" data-input_id="responsibility" multiple="multiple" style="width:80%">
                    <?php
                    if(!empty($responsibilityList)){
                        foreach($responsibilityList as $row){
                            ?>
                            <option value="<?=$row->id?>"><?=$row->remark?></option>
                            <?php
                        }
                    }
                    ?>
                    </select>
                    <input type="hidden" id="responsibility" name="responsibility">
                    <div class="input-group-append">
                        <button type="button" class="btn waves-effect waves-light btn-success ml-3 float-right saveCFt" onclick="saveCFT('decideCFT')" title=Save">Save</button>
                    </div>
                </div>
            </div> 
            <div class="col-md-12">
            <div class="table-responsive">
				<table class="table jpExcelTable" id="respTable">
                    <thead style="background:#eee;"> 
                        <th>#</th>
                        <th>Employee</th>
                        <th>Responsibility</th>
                        <th>Action</th>
                    </thead>
                    <tbody id="cftTbodyData">
                        <?php
                        if(!empty($html)){
                            echo $html;
                        }else{
                            echo '<tr><th colspan="4" class="text-center"> No data available.</th></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            </div>   
        </div>
    </div>
</form>
<script>
    
    function deleteResponsibility(id,enq_id,name = 'Record') {
        var send_data = { id: id,enq_id:enq_id  };
        $.confirm({
            title: 'Confirm!',
            content: 'Are you sure want to Remove this Record?',
            type: 'red',
            buttons: {
                ok: {
                    text: "ok!",
                    btnClass: 'btn waves-effect waves-light btn-outline-success',
                    keys: ['enter'],
                    action: function() {
                        $.ajax({
                            url: base_url + controller + '/deleteResponsibility',
                            data: send_data,
                            type: "POST",
                            dataType: "json",
                            success: function(data) {
                                if (data.status == 0) {
                                    toastr.error(data.message, 'Sorry...!', {
                                        "showMethod": "slideDown",
                                        "hideMethod": "slideUp",
                                        "closeButton": true,
                                        positionClass: 'toastr toast-bottom-center',
                                        containerId: 'toast-bottom-center',
                                        "progressBar": true
                                    });
                                } else {
                                    initTable(0);
                                    toastr.success(data.message, 'Success', {
                                        "showMethod": "slideDown",
                                        "hideMethod": "slideUp",
                                        "closeButton": true,
                                        positionClass: 'toastr toast-bottom-center',
                                        containerId: 'toast-bottom-center',
                                        "progressBar": true
                                    });
                                    $("#cftTbodyData").html(data.html);
                                }
                            }
                        });
                    }
                },
                cancel: {
                    btnClass: 'btn waves-effect waves-light btn-outline-secondary',
                    action: function() {

                    }
                }
            }
        });
    }

    function editResponsibility(id,button){
        if(id){
            $.ajax({
                url: base_url + controller + '/editResponsibility',
                data: {id:id},
                type: "POST",
                dataType:'json',
                success:function(data){
                    $("#id").val(data.id);
                    $("#enq_id").val(data.enq_id);
                    $("#emp_id").val(data.emp_id);
                   
                    $("#renspSelect").html("");
                    $("#renspSelect").html(data.respOptions);
                    reInitMultiSelect();
                    $("#responsibility").val(data.responsibility);
                    $(".single-select").comboSelect();

                    var row = $(button).closest("TR");  
                    var table = $("#respTable")[0];
                    table.deleteRow(row[0].rowIndex);
                    $('#cftTbodyData tbody tr td:nth-child(1)').each(function(idx, ele) {
                        ele.textContent = idx + 1;
                    });
                }
            });
        }
    }
</script>