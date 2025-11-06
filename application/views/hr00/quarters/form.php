<form>
    <div class="col-md-12">
        <div class="row">
            <input type="hidden" name="id" value="<?=(!empty($dataRow->id))?$dataRow->id:""; ?>" />

            <div class="col-md-6 form-group">
                <label for="quarter_no">Quarter No.</label>
                <input type="text" name="quarter_no" class="form-control req numericOnly"  value="<?=(!empty($dataRow->quarter_no))?$dataRow->quarter_no:""?>" />
            </div>
            <div class="col-md-6 form-group">
                <label for="category">Category</label>
                <select name="category" id="category" class="form-control single-select">
                    <option value="">Select Category</option>
                    <?php
                        foreach($categoryData as $value):
                            $selected = (!empty($dataRow->category) && $value == $dataRow->category)?"selected":"";
                            echo '<option value="'.$value.'" '.$selected.'>'.$value.'</option>';
                        endforeach;
                    ?>
                </select>
            </div> 
            <div class="col-md-6 form-group">
                <label for="capacity">Capacity</label>
                <input type="text" name="capacity" class="form-control req numericOnly" value="<?=(!empty($dataRow->capacity))?$dataRow->capacity:""?>" />
            </div>
            <div class="col-md-6 form-group">
                <label for="rent">Rent</label>
                <input type="text" name="rent" class="form-control req numericOnly" value="<?=(!empty($dataRow->rent))?$dataRow->rent:""?>" />
            </div>
            <div class="col-md-12 form-group">
                <label for="remark">Remark</label>
                <textarea name="remark" id="remark" class="form-control"><?=(!empty($dataRow->remark))?$dataRow->remark:""?></textarea>
            </div>
        </div>
    </div>
</form>