<form>
    <div class="col-md-12">
        <div class="row">
            <input type="hidden" name="id" value="<?=(!empty($dataRow->id))?$dataRow->id:""; ?>" />
            <input type="hidden" name="type" value="<?=(!empty($dataRow->type))?$dataRow->type:$type; ?>" />
			<div class="col-md-12 form-group">
                <label for="type">Type</label>
                <select type="text" name="type" class="form-control single-select req" placeholder="Reason">
					<option value="7" <?=(!empty($dataRow) && $dataRow->type == 7)?"selected":""?>>Manual Attendance</option>
                    <option value="8" <?=(!empty($dataRow) && $dataRow->type == 8)?"selected":""?>>Extra Hours</option>
				</select>
            </div>
            <div class="col-md-12 form-group">
                <label for="remark">Reason</label>
                <input type="text" name="remark" class="form-control req" placeholder="Reason" value="<?=(!empty($dataRow->remark))?$dataRow->remark:"";?>" />
            </div>
        </div>
    </div>
</form>