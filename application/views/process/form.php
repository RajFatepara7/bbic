<form>
    <div class="col-md-12">
        <div class="row">
            <input type="hidden" name="id" value="<?=(!empty($dataRow->id))?$dataRow->id:""; ?>" />
            <div class="col-md-12 form-group">
                <label for="process_name">Process Name</label>
                <input type="text" name="process_name" class="form-control req" value="<?=(!empty($dataRow->process_name))?$dataRow->process_name:"";?>" />
            </div>
            <div class="col-md-6 form-group">
                <label for="process_type">Process Type</label>
                <select name="process_type" id="process_type" class="form-control single-select req">
                    <option value="">Select Process Type</option>
                    <?php
                        foreach($processTypes as $key=>$val):
                            $selected = (!empty($dataRow->process_type) && $key == $dataRow->process_type)?"selected":"";
                            echo '<option value="'.$key.'" '.$selected.'>'.$val.'</option>';
                        endforeach;
                    ?>
                </select>
            </div>
            <div class="col-md-6 form-group">
                <label for="ipr_req">IPR Required?</label>
                <select name="ipr_req" id="ipr_req" class="form-control single-select req">
                    <option value="0" <?=((!empty($dataRow) AND $dataRow->ipr_req==0)?"selected":"")?> >No</option>
                    <option value="1" <?=((!empty($dataRow) AND $dataRow->ipr_req==1)?"selected":"")?> >Yes</option>
                </select>
            </div>
            <div class="col-md-12 form-group">
                <label for="dept_id">Department</label>
                <select name="dept_id" id="dept_id" class="form-control single-select req">
                    <option value="">Select Department</option>
                    <?php
                        foreach($deptRows as $row):
                            $selected = (!empty($dataRow->dept_id) && $row->id == $dataRow->dept_id)?"selected":"";
                            echo '<option value="'.$row->id.'" '.$selected.'>'.$row->name.'</option>';
                        endforeach;
                    ?>
                </select>
            </div>
            <div class="col-md-12 form-group">
                <label for="remark">Remark</label>
                <textarea name="remark" id="remark" class="form-control"><?=(!empty($dataRow->remark))?$dataRow->remark:""?></textarea>
            </div>
        </div>
    </div>
</form>