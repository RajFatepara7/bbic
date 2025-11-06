<form>
    <div class="col-md-12">
        <div class="row">
            <input type="hidden" name="id" value="<?= (!empty($dataRow->id)) ? $dataRow->id : ""; ?>" />
            <div class="col-md-12 form-group">
                <label for="wo_date">Week Off</label>
                <input type="date" name="wo_date" id="wo_date" class="form-control req" value="<?= (!empty($dataRow->wo_date)) ? $dataRow->wo_date : "" ?>">
            </div>
            <div class="col-md-12 form-group">
                <label for="remark">Remark</label>
                <textarea name="remark" id="remark" class="form-control" rows="2"><?= (!empty($dataRow->remark)) ? $dataRow->remark : "" ?></textarea>
            </div>
        </div>
    </div>
</form>