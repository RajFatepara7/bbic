<form>
    <div class="col-md-12">
        <div class="row">
            <input type="hidden" name="id" id="id" value="<?= (!empty($dataRow->id)) ? $dataRow->id : ""; ?>" />
            
            <div class="col-md-6 form-group">
                <label for="item_id">Part</label>
                <select class="form-control single-select req processData" name="item_id" id="item_id">
                    <option value="">Select</option>
                    <?php
                    if(!empty($productList)){                        
                        foreach($productList as $row){
                            $selected = (!empty($dataRow->item_id) && ($dataRow->item_id == $row->id)) ? "selected" : "";
                            echo '<option value="' . $row->id . '" ' . $selected . '>' . $row->item_code.' '.$row->item_name. '</option>';
                        }
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-6 form-group">
                <label for="vendor_id">Vendor</label>
                <select class="form-control single-select req processData" name="vendor_id" id="vendor_id">
                    <option value="">Select</option>
                    <?php
                    if(!empty($vendorList)){
                        foreach($vendorList as $row){
                            $selected = (!empty($dataRow->vendor_id) && ($dataRow->vendor_id == $row->id)) ? "selected" : "";
                            echo '<option value="' . $row->id . '" ' . $selected . '>' . $row->party_name. '</option>';
                        }
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-6 form-group">
                <label for="process_id">Process</label>
                <select name="processSelect" id="processSelect" data-input_id="process_id" class="form-control jp_multiselect req" multiple="multiple">
                    <?php
                    if(!empty($processData)){
                        foreach ($processData as $row) {
                            $selected = (!empty($dataRow->process_id) && in_array($row->id, explode(",", $dataRow->process_id))) ? 'selected' : '';
                            echo '<option value="' . $row->id . '" ' . $selected . '>' . $row->process_name. '</option>';
                        }
                    }
                    ?>
                </select>
                <input type="hidden" name="process_id" id="process_id" value="<?=(!empty($dataRow->process_id) ? $dataRow->process_id : '')?>" />
                <div class="error process_id"></div>
            </div>
             <div class="col-md-6 form-group">
                <label for="grade_id">Material Grade</label>
                <select name="metalSelect" id="metalSelect" data-input_id="grade_id" class="form-control jp_multiselect req" multiple="multiple">
                    <?php
                    if(!empty($gradeList)){
                        foreach ($gradeList as $row) {
                            $selected = (!empty($dataRow->grade_id) && in_array($row->id, explode(",", $dataRow->grade_id))) ? 'selected' : '';
                            echo '<option value="' . $row->id . '" ' . $selected . '>' . $row->material_grade. '</option>';
                        }
                    }
                    ?>
                </select>
                <input type="hidden" name="grade_id" id="grade_id" value="<?=(!empty($dataRow->grade_id) ? $dataRow->grade_id : '')?>" />
            </div>
            <div class="col-md-4 form-group">
                <label for="rate">Rate</label>
                <input type="text" name="rate" id="rate" class="form-control req" value="<?=(!empty($dataRow->rate) ? $dataRow->rate : '')?>">
            </div>
            <div class="col-md-4 form-group">
                <label for="rate_unit">Rate Unit</label>
                <select name="rate_unit" id="rate_unit" class="form-control single-select req countRate">
                    <option value="">Select Rate Unit</option> 
                    <option value="1"  <?=(!empty($dataRow->rate_unit) && $dataRow->rate_unit == "1")?"selected":""?>>Per Pcs.</option>
                    <option value="2"  <?=(!empty($dataRow->rate_unit) && $dataRow->rate_unit == "2")?"selected":""?>>Per Kg.</option>
                </select>
            </div>
            <div class="col-md-4 form-group">
                <label for="cycle_time">Cycle Time(In Sec)</label>
                <input type="text" name="cycle_time" id="cycle_time" class="form-control numericOnly" value="<?=(!empty($dataRow->cycle_time) ? $dataRow->cycle_time : '')?>">
            </div>
             <div class="col-md-12 form-group">
                <label for="remark">Remark</label>
                <div class="input-group">
                    <input type="text" name="remark" id="remark" class="form-control" value="<?=(!empty($dataRow->remark) ? $dataRow->remark : '')?>">
                    <div class="input-append">
                        <button type="button" class="btn waves-effect waves-light btn-success ml-2 loaddata">Price Comparison</button>
                    </div>
                </div>
            </div>
        </div>
        
        <hr>
        
        <div class="col-md-12">
            <div class="table-responsive">
                <div class="general_error error"></div>
                <table class="table jpExcelTable">
                    <thead class="thead-info">
                        <tr class="text-center">
                            <th style="width:25%;">Vendor</th>
                            <th style="width:25%;">Price</th>
                            <th style="width:25%;">Approved By</th>
                            <th style="width:25%;">Approved At</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyData">
                        <tr class="text-center"><td colspan="4">No Data Available.</td></tr>
                    </tbody>
                </table>
            </div>
        </div>


        <hr>
        
        <div class="col-md-12">
            <h4>Vendor Price Detail :</h4>
            <div class="table-responsive">
                <div class="general_error error"></div>
                <table class="table jpExcelTable">
                    <thead class="thead-info">
                        <tr class="text-center">
                            <th style="width:25%;">Process</th>
                            <th style="width:25%;">Material Grade</th>
                            <th style="width:10%;">Rate</th>
                            <th style="width:20%;">Rate Unit</th>
                            <th style="width:20%;">Cycle Time</th>
                        </tr>
                    </thead>
                    <tbody id="priceTbody">
                        <?php
                        if(!empty($tbodyData)){
                            echo $tbodyData;
                        }else{
                            echo '<tr class="text-center"><td colspan="5">No Data Available.</td></tr>';
                        }
                        ?>
                        
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</form>
<script>
    $(document).ready(function(){
        $(document).on('click','.loaddata',function(e){
            $(".error").html("");
            var valid = 1;
            var item_id = $('#item_id').val();
            var vendor_id = $('#vendor_id').val();
            var process_id = $('#process_id').val();
            if(item_id == ""){$(".item_id").html("Part is required.");valid=0;}
            if(vendor_id == ""){$(".vendor_id").html("Party is required.");valid=0;}
            if(process_id == ""){$(".process_id").html("Process is required.");valid=0;}

            if(valid)
            {
                $.ajax({
                    url: base_url + controller + '/getPriceComparison',
                    data: {item_id:item_id, vendor_id:vendor_id, process_id:process_id},
                    type: "POST",
                    dataType:'json',
                    success:function(data){
                        // $("#tbodyData").html("");
                        $("#tbodyData").html(data.tbodyData);
                    }
                });
            }
        });   
    });
</script>