<?php $this->load->view('includes/header'); ?>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header text-center">
                        <h4><u>FIR</u></h4>
                    </div>
                    <div class="card-body">
                        <form autocomplete="off" id="pir_form">
                            <div class="col-md-12">
                                <?php $sample_size = $firData->qty; ?>
                                <div class="row">
                                    
                                    <input type="hidden" name="id" id="id" value="<?= (!empty($dataRow->id) ? $dataRow->id : '') ?>">
                                    <input type="hidden" id="fir_id" name="fir_id" value="<?= (!empty($dataRow->fir_id) ? $dataRow->fir_id : $firData->id) ?>">
                                    
                                    <div class="col-md-2 form-group">
                                        <label for="trans_date">Date</label>
                                        <input type="date" name="trans_date" id="trans_date" class="form-control" value="<?= (!empty($dataRow->trans_date)) ? $dataRow->trans_date : date("Y-m-d") ?>">
                                    </div>

                                    <div class="col-md-3 form-group">
                                        <label for="inspector_id">Inspected By</label>
                                        <select name="inspector_id" id="inspector_id" class="form-control single-select req">
                                            <option value="">Select Inspector</option>
                                            <?php
                                            if(!empty($empData)){
                                                foreach($empData as $row){
                                                    $selected = (!empty($dataRow->inspector_id) && $dataRow->inspector_id == $row->id) ? "selected" : "";
                                                    echo '<option value="'.$row->id.'" '.$selected.'>'.$row->emp_name.'</option>';
                                                }
                                            }
                                            ?>
                                        </select>
                                        <div class="error inspector_id"></div>
                                    </div>

                                    <div class="col-md-5 form-group">
                                        <label for="remark">Remark</label>
                                        <input type="text" name="remark" id="remark" class="form-control" value="<?= (!empty($dataRow->remark)) ? $dataRow->remark : '' ?>">
                                    </div>

                                    <div class="col-md-2 form-group">
                                        <label for="sample_qty">Sample</label>
                                        <div class="input-group-append">
                                            <input type="text" name="sample_qty" id="sample_qty" class="form-control" value="<?= $sample_size ?>" style="width:60%" <?=(!empty($dataRow->id) ? 'readOnly' : '')?>>
                                            <button type="button" class="btn btn-outline-primary loadSample" style="width:40%"> Load</button>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <hr>
                            <div class="col-md-12">
                                <div class="error general"></div>
                            </div>
                            <div class="col-md-12 mt-3">
                                <div class="row form-group">
                                    <div class="table-responsive">
                                        <table id="pirTable" class="table table-bordered generalTable">
                                            <thead class="thead-info" id="theadData">
                                                <tr style="text-align:center;">
                                                    <th rowspan="2" style="min-width:5px;">#</th>
                                                    <th rowspan="2" style="min-width:20px;">Balloon No.</th>
                                                    <th rowspan="2" style="min-width:100px;">Drawing Dimension</th>
                                                    <th rowspan="2" style="min-width:80px;">Min.</th>
                                                    <th rowspan="2" style="min-width:80px;">Max.</th>
                                                    <th rowspan="2" style="min-width:80px;">Other</th>
                                                    <th colspan="<?= $sample_size ?>">Observation on Samples</th>
                                                    <th rowspan="2" style="min-width:150px;">Measurement Tech.</th>
                                                    <th rowspan="2" style="min-width:200px;">Remarks</th>
                                                </tr>
                                                <tr style="text-align:center;">
                                                <?php $reportTime = !empty($dataRow->result)?explode(',',$dataRow->result):[];
                                                    for ($c = 1; $c <= $sample_size; $c++) : ?>
                                                        <th style="min-width:80px;"><?=$c?></th></th>
                                                <?php endfor; ?>
                                                </tr>
                                            </thead>
                                            <tbody id="tbodyData">
                                            <?php
                                                $tbodyData=""; $i=1; $tbcnt=1;
                                                if(!empty($paramData)) :
                                                    foreach ($paramData as $row) :
                                                            $obj = new StdClass; $cls = "";
                                                            if (!empty($row->lower_limit) or !empty($row->upper_limit)) :
                                                                $cls = "floatOnly";
                                                            endif;
                                                            if (!empty($dataRow)) :
                                                                $obj = json_decode($dataRow->observation_sample); 
                                                            endif;
                                                            $char_class=''; if(!empty($row->char_class)){ $char_class='<img src="' . base_url('assets/images/symbols/'.$row->char_class.'.png') . '" style="width:20px;display:inline-block;vertical-align:middle;" />'; }

                                                            echo  '<tr>
                                                                <td style="text-align:center;">' . $i++ . '</td>
                                                                <td>' . $row->drg_balloon_no . '</td>
                                                                <td>' . $row->product_param . '</td>
                                                                <td>' . (($row->requirement == 1 || $row->requirement == 2) ? $row->min_req : '') . '</td>
                                                                <td>' . (($row->requirement == 1 || $row->requirement == 3) ? $row->max_req : '') . '</td>
                                                                <td>' . (($row->requirement == 4) ? $row->other_req : '')  . '</td>';
                                                                
                                                            for ($c = 0; $c < $sample_size; $c++) :
                                                                if (!empty($obj->{$row->dimension_id})) :
                                                                   echo '<td><input type="text" tabindex="'.(($c*10)+$tbcnt).'" name="sample' . ($c + 1) . '_' . $row->dimension_id . '" id="sample' . ($c + 1) . '_' . $i . '" class="form-control text-center parameter_limit' . $cls . '" value="' . (!empty($obj->{$row->dimension_id}[$c]) ? $obj->{$row->dimension_id}[$c]:'') . '" data-min="' . $row->min_req . '" data-max="' . $row->max_req . '" data-requirement="' . $row->requirement . '" data-row_id ="' . $i . '" ></td>';
                                                                else :
                                                                    echo '<td><input type="text" tabindex="'.(($c*10)+$tbcnt).'" name="sample' . ($c + 1) . '_' . $row->dimension_id . '" id="sample' . ($c + 1) . '_' . $i . '" class="form-control text-center parameter_limit' . $cls . '" value=""  data-min="' . $row->min_req . '" data-max="' . $row->max_req . '" data-requirement="' . $row->requirement . '" data-row_id ="' . $i . '"></td>';
                                                                endif;
                                                            endfor;
                                                            
                                                            ?>
                                                                <td><?=$row->fir_measur_tech?></td>
                                                                <td>
                                                                    <input type="text" name="remark_<?=$row->dimension_id?>" id="remark_<?= $row->id ?>" class="form-control" value="<?=(!empty($obj->{$row->dimension_id}[$c + 1]) ? $obj->{$row->dimension_id}[$c + 1] : "")?>">
                                                                </td>
                                                            </tr>
                                                            <?php
                                                    endforeach;
                                                endif; $tbcnt++;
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
                            <a href="<?= base_url('fir/firIndex/0') ?>" class="btn waves-effect waves-light btn-outline-secondary float-right save-form" style="margin-right:10px;"><i class="fa fa-times"></i> Cancel</a>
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
        $("input").attr('tabindex',function(i) {
          return  i + 1;
        });
        setTimeout(function(){ $('.parameter_limit').trigger('change'); }, 5);

        $(document).on('click', '.loadSample', function(e) {
            var fir_id = $('#fir_id').val();
            var sample_qty = $("#sample_qty").val();
            if (sample_qty) {
                $.ajax({
                    url: base_url + controller + '/getFirDimensionData',
                    data: { fir_id: fir_id, sample_qty:sample_qty },
                    type: "POST",
                    dataType: 'json',
                    success: function(data) {
                        $("#theadData").html(data.theadData);
                        $("#tbodyData").html(data.tbodyData);
                        $(".empData").comboSelect();
                        
                        $("input").attr('tabindex',function(i) {
                            return  i + 1;
                        });
                    }
                });
            }
        });

        $(document).on('keyup change','.parameter_limit',function(){
            var requirement = $(this).data('requirement');
            var min = $(this).data('min');
            var max = $(this).data('max');
            var row_id = $(this).data('row_id');
            var parameter_value = $(this).val();       
            var sample_qty = $("#sample_qty").val();
            var valid = true;
            for(var i=1;i<=sample_qty;i++)
            {
                var sample_value = $("#sample"+i+"_"+row_id).val();
                var ele = $("#sample"+i+"_"+row_id);
                if(parseFloat(requirement) == 1){
                    if(parseFloat(max) >= parseFloat(sample_value) && parseFloat(min) <= parseFloat(sample_value)){
                        ele.removeClass('bg-danger');
                    }else{
                        if(parseFloat(sample_value) > 0){ele.addClass('bg-danger');}else{ele.removeClass('bg-danger');}
                        valid=false;  
                    }					
                }
                if(parseFloat(requirement) == 2){
                    if(parseFloat(min) <= parseFloat(sample_value)){
                        ele.removeClass('bg-danger');
                    }else{
                        if(parseFloat(sample_value) > 0){ele.addClass('bg-danger');}else{ele.removeClass('bg-danger');}
                        valid=false; 						
                    }
                }

                if(parseFloat(requirement) == 3){
                    if(parseFloat(max) >= parseFloat(sample_value)){
                        ele.removeClass('bg-danger');
                    }else{
                        if(parseFloat(sample_value) > 0){ele.addClass('bg-danger');}else{ele.removeClass('bg-danger');}
                        valid=false;
                    }
                }
                if(valid){$("#result_"+row_id).val("Accepted");}else{$("#result_"+row_id).val("Rejection");}	
            }

        });

    });

    function saveReport(formId) {
        var fd = $('#' + formId)[0];
        var formData = new FormData(fd);
        $.ajax({
            url: base_url + controller + '/saveFirReading',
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
                window.location = base_url + controller+'/firIndex';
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