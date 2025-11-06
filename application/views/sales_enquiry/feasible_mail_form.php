<form>
    <div class="col-md-12">
        <div class="row">
            <input type="hidden" name="id" value="<?=(!empty($dataRow->id))?$dataRow->id:""; ?>" />
            <div class="col-md-12 form-group">
                <label for="feasibility_status">Feasible</label>
                <select name="feasibility_status" id="feasibility_status" class="form-control">
                    <option value="1" <?=(!empty($dataRow->feasibility_status) && $dataRow->feasibility_status == 1)?'selected':""; ?>>Feasible</option>
                    <option value="2" <?=(!empty($dataRow->feasibility_status) && $dataRow->feasibility_status == 2)?'selected':""; ?>>Feasible (with Minor Recommendation)</option>
                    <option value="3" <?=(!empty($dataRow->feasibility_status) && $dataRow->feasibility_status == 3)?'selected':""; ?>>Not Feasible</option>
                </select>
            </div>
            <div class="col-md-12 form-group">
                <label for="feasible_remark">Remark</label>
                <input type="text" name="feasible_remark" class="form-control req" value="<?=(!empty($dataRow->feasible_remark))?$dataRow->feasible_remark:"";?>">
            </div>
        </div>
    </div>
</form>