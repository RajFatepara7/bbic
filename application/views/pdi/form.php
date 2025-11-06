<?php $this->load->view('includes/header'); ?>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header text-center">
                        <h4><u>Pre Dispatch Inspection Report</u></h4>
                    </div>
                    <div class="card-body">
                        <form autocomplete="off" id="pir_form">
                            <?php $sample_size=5 ;?>
                            <div class="col-md-12">
                                <input type="hidden" name="id" value="<?= (!empty($dataRow->id)) ? $dataRow->id : "" ?>" />
                                <div class="row">
                                    <div class="col-md-2 form-group">
                                        <label for="batch_no">PDI No.</label>
                                        <input type="text" id="batch_no" name="batch_no" readOnly value="<?=!empty($dataRow->batch_no)?$dataRow->batch_no:''?>" class="form-control">
                                    </div>
                                    <div class="col-md-2 form-group">
                                        <label for="trans_date">PDI Date</label>
                                        <input type="date" id="trans_date" name="trans_date"  value="<?=!empty($dataRow->trans_date)?$dataRow->trans_date:date("Y-m-d")?>" class="form-control">
                                    </div>
                                    <div class="col-md-3 form-group">
                                        <label for="item_id">Item</label>
                                        <select name="item_id" id="item_id" class="form-control single-select">
                                            <option value="">Select Item</option>
                                            <?php
                                            if (!empty($productData)) {
                                                foreach ($productData as $row) :
                                                    $selected = (!empty($dataRow->item_id) && $dataRow->item_id == $row->id) ? "selected" : "";
                                                    echo '<option value="' . $row->id . '"  ' . $selected . '>' . $row->full_name . '</option>';
                                                endforeach;
                                            }
                                            ?>
                                        </select>
                                        <div class="error item_id"></div>
                                    </div>
                                    <div class="col-md-5  form-group">
                                        <label for="remark">Remark</label>
                                        <input type="text" id="remark" name="remark"  value="<?=!empty($dataRow->remark)?$dataRow->remark:''?>" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <hr>

                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table  excelTable">
                                        <thead >
                                            <tr>
                                                <th>#</th>
                                                <th>FIR No</th>
                                                <th>FG Batch No</th>
                                                <th>FIR Stock</th>
                                                <th>Qty</th>
                                            </tr>
                                        </thead>
                                        <tbody id="pdiStockTbody">
                                            <?php
                                            if(!empty($firStockHtml)){
                                                echo $firStockHtml;
                                            }else{
                                            ?>
                                            <tr>
                                                <th colspan="5" class="text-center">No data available.</th>
                                            </tr>
                                            <?php
                                            }
                                            ?>
                                        </tbody>

                                    </table>
                                </div>
                            </div>
                            <hr>
                            
                            <div class="error general_error"></div>
                            <div class="col-md-12 mt-3">
                                <div class="row form-group">
                                    <div class="table-responsive">
                                        <table id="pirTable" class="table excelTable">
                                            <thead  id="theadData" style="">
                                                <tr style="text-align:center;background:#eee;">
                                                    <th rowspan="2" style="width:5%;">#</th>
                                                    <th rowspan="2" style="width:5%;">Operation No</th>
                                                    <th rowspan="2">Product/Process Char.</th>
                                                    <th rowspan="2">Specification</th>
                                                    <th rowspan="2">Measurement Tech.</th>
                                                    <th rowspan="2">Size</th>
                                                    <th rowspan="2">Freq.</th>
                                                    <th colspan="<?= $sample_size ?>">Observation on Samples</th>
                                                </tr>
                                                <tr style="text-align:center; background:#eee;">
                                                    <?php
                                                    for ($c = 0; $c < $sample_size; $c++) :
                                                    ?>
                                                        <th><?= $c + 1 ?></th>
                                                    <?php
                                                    endfor;
                                                    ?>

                                                </tr>
                                            </thead>
                                            <tbody id="tbodyData">
                                                <?php
                                                $tbodyData = "";
                                                $i = 1;

                                                if (!empty($paramData)) :
                                                    foreach ($paramData as $row) :
                                                        $obj = new StdClass;
                                                        $cls = "";
                                                        if (!empty($row->lower_limit) or !empty($row->upper_limit)) :
                                                            $cls = "floatOnly";
                                                        endif;
                                                        $diamention = '';
                                                        if ($row->requirement == 1) {
                                                            $diamention = $row->min_req . '/' . $row->max_req;
                                                        }
                                                        if ($row->requirement == 2) {
                                                            $diamention = $row->min_req . ' ' . $row->other_req;
                                                        }
                                                        if ($row->requirement == 3) {
                                                            $diamention = $row->max_req . ' ' . $row->other_req;
                                                        }
                                                        if ($row->requirement == 4) {
                                                            $diamention = $row->other_req;
                                                        }
                                                        if (!empty($dataRow)) :
                                                            $obj = json_decode($dataRow->observation_sample);
                                                        endif;
                                                        $char_class = '';
                                                        if (!empty($row->char_class)) {
                                                            $char_class = '<img src="' . base_url('assets/images/symbols/' . $row->char_class . '.png') . '" style="width:20px;display:inline-block;vertical-align:middle;" />';
                                                        }

                                                        $tbodyData .= '<tr>
                                                                        <td style="text-align:center;">' . $i++ . '</td>
                                                                        <td>' . $row->process_no . ' ' . $char_class . '</td>
                                                                        <td>' . $row->parameter . '</td>
                                                                        <td>' . $diamention . '</td>
                                                                        <td>' . $row->category_name . '</td>
                                                                        <td>' . $row->sev . '</td>
                                                                        <td>' . $row->potential_cause . '</td>';
                                                        for ($c = 0; $c < $sample_size; $c++) :
                                                            if (!empty($obj->{$row->id})) :
                                                                $tbodyData .= '<td><input type="text" name="sample' . ($c + 1) . '_' . $row->id . '" id="sample' . ($c + 1) . '_' . $i . '" class="form-control text-center parameter_limit' . $cls . '" value="' . $obj->{$row->id}[$c] . '" data-min="' . $row->min_req . '" data-max="' . $row->max_req . '" data-requirement="' . $row->requirement . '" data-row_id ="' . $i . '" ></td>';
                                                            else :
                                                                $tbodyData .= '<td><input type="text" name="sample' . ($c + 1) . '_' . $row->id . '" id="sample' . ($c + 1) . '_' . $i . '" class="form-control text-center parameter_limit' . $cls . '" value=""  data-min="' . $row->min_req . '" data-max="' . $row->max_req . '" data-requirement="' . $row->requirement . '" data-row_id ="' . $i . '"></td>';
                                                            endif;
                                                        endfor;

                                                    endforeach;
                                                else:
                                                    $tbodyData = "<tr><th colspan='8' class='text-center'>No data available.</th></tr>";
                                                endif;
                                                echo $tbodyData;
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer">
                        <div class="col-md-12">
                            <button type="button" class="btn waves-effect waves-light btn-outline-success float-right save-form" onclick="saveReport('pir_form');"><i class="fa fa-check"></i> Save</button>
                            <a href="<?= base_url('pdi') ?>" class="btn waves-effect waves-light btn-outline-secondary float-right save-form" style="margin-right:10px;"><i class="fa fa-times"></i> Cancel</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('includes/footer'); ?>
<script>
    $(document).ready(function() {
        $(document).on("change","#item_id",function(){
            var item_id = $(this).val();
            if(item_id == ""){
                $(".item_id").html("Please select product name.");
            }else{
                $.ajax({
                    url:base_url + controller + "/getPDIDimension",
                    type:'post',
                    data:{item_id:item_id},
                    dataType:'json',
                    success:function(data){
                        $("#tbodyData").html("");
                        $("#tbodyData").html(data.tbodyData);
                        $("#pdi_no").val(data.pdiNo);
                        $("#pdiStockTbody").html("");
                        $("#pdiStockTbody").html(data.batchWiseStock);
                    }
                });
            }
	    });

        $(document).on("keyup", ".batchQty", function() {
            var id = $(this).data('rowid');
            var qty = $(this).val();
            var pending_qty = $(this).data('pending_qty');
            if (parseFloat(qty) > parseFloat(pending_qty)) {
                $(this).val('0');
            }
        });
    });

    function saveReport(formId) {
        var fd = $('#' + formId)[0];
        var formData = new FormData(fd);
        $.ajax({
            url: base_url + controller + '/save',
            data: formData,
            processData: false,
            contentType: false,
            type: "POST",
            dataType: "json",
        }).done(function(data) {
            if (data.status === 0) {
                $(".error").html("");
                $.each(data.message, function(key, value) {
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
                window.location = base_url + controller ;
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
</script>