<form autocomplete="off">
    <div class="col-md-12">
        <div class="row">
            <input type="hidden" name="id" value="<?=(!empty($dataRow->id))?$dataRow->id:""; ?>" />
            <input type="hidden" name="emp_code" value="<?=(!empty($dataRow->emp_code))?$dataRow->emp_code:""; ?>" />

            <div class="col-md-12 form-group">
                <label for="emp_id">Employee Name</label>
                <select name="emp_id" id="emp_id" class="form-control single-select req">
                    <option value="">Select Employee</option>
                    <?php
                        foreach($empList as $row):
                            $selected = (!empty($dataRow->emp_id) && $row->id == ($dataRow->emp_id)?"selected":"");
                            echo '<option value="'.$row->id.'" '.$selected.'>['.$row->emp_code.'] '.$row->emp_name.'</option>';
                        endforeach;
                    ?>
                </select>
            </div>  

            <div class="col-md-6 form-group">
                <label for="month">Month</label>
                <select name="month" id="month" class="form-control single-select req">
                    <option value="">Select Month</option>
                    <?php
                        foreach($monthArr as $key=>$value): 
                            $selected = (!empty($dataRow->month) && $value == date("d-m-Y",strtotime($dataRow->month))?"selected":"");
                            echo '<option value="'.$value.'" '.$selected.'>'.$key.'</option>';
                        endforeach;
                    ?>
                </select>
            </div>   
            <div class="col-md-6 form-group">
                <label for="amount">Amount</label>
                <input type="text" name="amount" class="form-control req numericOnly" value="<?=(!empty($dataRow->amount))?$dataRow->amount:""?>" />
            </div>
        </div>
    </div>
</form>
