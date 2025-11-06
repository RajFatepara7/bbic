<form>
    <div class="col-md-12">
        <div class="row">

            <div class="error general_error"></div>

            <input type="hidden" name="id" id="id" value="<?=(!empty($dataRow->id))?$dataRow->id:""; ?>" />
            <input type="hidden" name="emp_category" id="emp_category" value="<?=(!empty($dataRow->emp_category))?$dataRow->emp_category:"0"; ?>" />
                
            <div class="col-md-8 form-group">
                <label for="shift_name">Shift Name</label>
                <input type="text" name="shift_name" class="form-control req" value="<?=(!empty($dataRow->shift_name))?$dataRow->shift_name:""; ?>" />
            </div>
            <!--<div class="col-md-12 form-group">
                <label for="emp_category">Emp Category</label>
                <select name="emp_category" id="emp_category" class="form-control single-select req">
                    <option value="">Select Category</option>
                    <?php
                        /*foreach($categoryData as $key=>$value):
                            $selected = (!empty($dataRow) && $key == $dataRow->emp_category)?"selected":"";
                            echo '<option value="'.$key.'" '.$selected.'>'.$value.'</option>';
                        endforeach;*/
                    ?>
                </select>
            </div>-->
            <div class="col-md-4 form-group">
                <label for="lunch">Lunch</label>
                <select name="lunch" id="lunch" class="form-control single-select ">
                    <option value="0" <?=(!empty($dataRow->lunch) && $dataRow->lunch == 0)?"selected":""?>>No</option>
                    <option value="1" <?=(!empty($dataRow->lunch) && $dataRow->lunch == 1)?"selected":""?>>Yes</option>
                </select>
            </div>
            <div class="col-md-6 form-group">
                <label for="shift_start">Shift Start Time</label>
                <input type="time" name="shift_start" class="form-control req" value="<?=(!empty($dataRow->shift_start))?$dataRow->shift_start:""; ?>" />
            </div>
            <div class="col-md-6 form-group">
                <label for="shift_end">Shift End Time</label>
                <input type="time" name="shift_end" class="form-control req" value="<?=(!empty($dataRow->shift_end))?$dataRow->shift_end:""; ?>" />
            </div>
            <div class="col-md-6 form-group">
                <label for="lunch_start">Lunch Start Time</label>
                <input type="time" name="lunch_start" class="form-control req" value="<?=(!empty($dataRow->lunch_start))?$dataRow->lunch_start:""; ?>" />
            </div>
            <div class="col-md-6 form-group">
                <label for="lunch_end">Lunch End Time</label>
                <input type="time" name="lunch_end" class="form-control req" value="<?=(!empty($dataRow->lunch_end))?$dataRow->lunch_end:""; ?>" />
            </div>
            
            <div class="col-md-12 form-group req sizeDiv" style="">
                <div class="input-group">
                    <label for="ru_in_time" style="width:50%">Round Up <small>(Early In Minutes)</small></label>
                    <label for="rd_in_time" style="width:50%">Round Down <small>(Late In Minutes)</small></label>
                </div>
                <div class="input-group">
                    <input type="text" name="ru_in_time" class="form-control numericOnly req" value="<?=(!empty($dataRow->ru_in_time))?$dataRow->ru_in_time:"0"; ?>" maxlength="3" />
                    <input type="text" name="rd_in_time" class="form-control numericOnly req" value="<?=(!empty($dataRow->rd_in_time))?$dataRow->rd_in_time:"0"; ?>" maxlength="3" />
                </div>            
            </div>
            <div class="col-md-12 form-group req sizeDiv" style="">
                <div class="input-group">
                    <label for="ru_out_time" style="width:50%">Round Up <small>(Early Out Minutes)</small></label>
                    <label for="rd_out_time" style="width:50%">Round Down <small>(Late Out Minutes)</small></label>
                </div>
                <div class="input-group">
                    <input type="text" name="ru_out_time" class="form-control numericOnly req" value="<?=(!empty($dataRow->ru_out_time))?$dataRow->ru_out_time:"0"; ?>" maxlength="3" />
                    <input type="text" name="rd_out_time" class="form-control numericOnly req" value="<?=(!empty($dataRow->rd_out_time))?$dataRow->rd_out_time:"0"; ?>" maxlength="3" />
                </div>            
            </div>
            <div class="col-md-12 form-group req sizeDiv" style="">
                <div class="input-group">
                    <label for="ru_lout_time" style="width:50%">Round Up <small>(Lunch Out Minutes)</small></label>
                    <label for="rd_lin_time" style="width:50%">Round Down <small>(Lunch In Minutes)</small></label>
                </div>
                <div class="input-group">
                    <input type="text" name="ru_lout_time" class="form-control numericOnly req" value="<?=(!empty($dataRow->ru_lout_time))?$dataRow->ru_lout_time:"0"; ?>" maxlength="3" />
                    <input type="text" name="rd_lin_time" class="form-control numericOnly req" value="<?=(!empty($dataRow->rd_lin_time))?$dataRow->rd_lin_time:"0"; ?>" maxlength="3" />
                </div>            
            </div>
        </div>
    </div>
</form>