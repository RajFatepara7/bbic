<form>
    <div class="col-md-12">
        <div class="row">
            <input type="hidden" id="id" name="id" value="" />
            <input type="hidden" id="quarter_id" name="quarter_id" value="<?= $quarter_id?>" />
            <div class="col-md-3 form-group">
                <label for="check_in">Check In Date</label>
                <input type="date" name="check_in" id="check_in" class="form-control req"
                    value="<?=(!empty($dataRow->check_in))?$dataRow->check_in:date("Y-m-d")?>" />
            </div>
            <div class="col-md-7 form-group">
                <label for="emp_id">Employee Name</label>
                <select name="emp_id" id="emp_id" class="form-control single-select req">
                    <option value="">Select Employee Name</option>
                    <?php
                    foreach($empData as $row):
                        $selected = (!empty($dataRow->emp_id) && $row->id == $dataRow->emp_id)?"selected":"";
                        echo '<option value="'.$row->id.'" '.$selected.'>'.$row->emp_name.'</option>';
                    endforeach;
                ?>
                </select>
                <div class="error emp_id"></div>
            </div>
            <div class="col-md-2 form-group">
                <button type="button" class="btn waves-effect waves-light btn-outline-success save-form float-right mt-30"
                        onclick="saveQuarter('quarterDetail,saveQuarter');"><i class="fa fa-check"></i> Save</button>
                </div>
        </div>
    </div>
</form>

<div class="error generalerror"></div>

<div class="col-md-12 mt-3">
<div class="row">
    <div class="table-responsive">
        <table id="quartertbl" class="table table-bordered align-items-center">
            <thead class="thead-info">
                <tr>
                    <th style="width:5%;">#</th>
                    <th>Check In Date</th>
                    <th>Check Out Date</th>
                    <th>Employee Name</th>
                    <th class="text-center" style="width:10%;">Action</th>
                </tr>
            </thead>
            <tbody id="quarterBody">
                <?php
                    if (!empty($result)) :
                        $i = 1;
                        foreach ($result as $row) :
                            $btn = "";
                            if(!empty($row->check_out)){
                                $btn = '<span class="badge badge-pill badge-success m-1">Check Out</span>';
                            }else{
                                $btn = '<button type="button" onclick="deleteQuarter('.$row->id.','.$row->quarter_id.');" class="btn btn-outline-warning waves-effect waves-light btn-delete permission-remove" data-tip="Check Out"><i class="ti-close"></i></button>';
                            }
                            echo '<tr>
                                <td>' . $i++ . '</td>
                                <td>' . (formatDate($row->check_in)) . '</td>
                                <td>' . (!empty($row->check_out)?(formatDate($row->check_out)):'') . '</td>
                                <td>' . $row->emp_name . ' </td>
                                <td class="text-center">'.$btn.'</td>
                            </tr>';
                        endforeach;
                    else:
                        echo '<tr><td colspan="5" style="text-align:center;">No Data Found</td></tr>';
                    endif;
                ?>
            </tbody>
        </table>
    </div>
</div>
</div>
<script>
function saveQuarter(formId, fnsave) {
    setPlaceHolder();
    if (fnsave == "" || fnsave == null) {
        fnsave = "save";
    }
    var form = $('#' + formId)[0];
    var fd = new FormData(form);
    $.ajax({
        url: base_url + controller + '/saveQuarter',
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
            initTable();  
            toastr.success(data.message, 'Success', {
                "showMethod": "slideDown",
                "hideMethod": "slideUp",
                "closeButton": true,
                positionClass: 'toastr toast-bottom-center',
                containerId: 'toast-bottom-center',
                "progressBar": true
            });
            $("#quarterBody").html(data.tbodyData);
            $("#check_in").val("");
            $("#emp_id").val("");
        } else {
            initTable();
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

function deleteQuarter(id, quarter_id, name = 'Employee') {
    var send_data = {
        id: id,
        quarter_id: quarter_id
    };
    $.confirm({
        title: 'Confirm!',
        content: 'Are you sure want to Check Out this ' + name + '?',
        type: 'red',
        buttons: {
            ok: {
                text: "ok!",
                btnClass: 'btn waves-effect waves-light btn-outline-success',
                keys: ['enter'],
                action: function() {
                    $.ajax({
                        url: base_url + controller + '/deleteQuarter',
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
                                initTable();
                                toastr.success(data.message, 'Success', {
                                    "showMethod": "slideDown",
                                    "hideMethod": "slideUp",
                                    "closeButton": true,
                                    positionClass: 'toastr toast-bottom-center',
                                    containerId: 'toast-bottom-center',
                                    "progressBar": true
                                });
                                $("#quarterBody").html(data.tbodyData);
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
</script>