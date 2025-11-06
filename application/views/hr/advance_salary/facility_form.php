<form autocomplete="off">
    <div class="col-md-12">
        <div class="row">
            <input type="hidden" name="id" value="<?=(!empty($dataRow->id))?$dataRow->id:""; ?>" />

            <div class="col-md-4 form-group">
                <label for="issue_date">Issue Date</label>
                <input type="date" name="issue_date" id="issue_date" class="form-control req" value="<?=(!empty($dataRow->issue_date))?$dataRow->issue_date:date('Y-m-d'); ?>">
            </div>
            <div class="col-md-4 form-group">
                <label for="emp_id">Employee</label>
                <select name="emp_id" id="emp_id" class="form-control single-select req">
                    <option value="">Select Employee</option>
                    <?php
                        foreach($empData as $row):
                            $selected = (!empty($dataRow->emp_id) && $row->id == $dataRow->emp_id)?"selected":"";
                            echo '<option value="'.$row->id.'" '.$selected.'>['.$row->emp_code.'] '.$row->emp_name.'</option>';
                        endforeach;
                    ?>
                </select>
            </div>
            <div class="col-md-4 form-group">
                <label for="facility_id">Facility Type</label>
                <select name="facility_id" id="facility_id" class="form-control single-select req">
                    <option value="">Select Type</option>
                    <?php
                        foreach($typeData as $row):
                            $selected = (!empty($dataRow->facility_id) && $row->id == $dataRow->facility_id)?"selected":"";
                            echo '<option value="'.$row->id.'" '.$selected.'>'.$row->ficility_type.'</option>';
                        endforeach;
                    ?>
                </select>
            </div>
            <div class="col-md-4 form-group">
                <label for="amount">Amount</label>
                <input type="number" name="amount" class="form-control numericOnly" value="<?=(!empty($dataRow->amount))?$dataRow->amount:""?>" />
            </div>
            <div class="col-md-8 form-group">
                <label for="remark">Specification/Size</label>
                <input type="text" id="remark" name="remark"  class="form-control " value="<?=(!empty($dataRow->remark))?$dataRow->remark:""?>" />
            </div>
    
        </div>
    </div>
</form>