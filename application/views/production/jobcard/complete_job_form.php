<form enctype="multipart/form-data">
    <div class="col-md-12">
        <div class="row">
            <input type="hidden" id="id" name="id" value="<?=$job_card_id?>" />
            <div class="col-md-12 form-group">
                <label for="fir_file">Fir Report</label>
                <input type="file" id="fir_file" name="fir_file" class="form-control-file req" autocomplete="off">
            </div>
            <div class="col-md-12 form-group">
                <label for="fir_remark">Remark</label>
                <textarea id="fir_remark" name="fir_remark" class="form-control req"></textarea>
            </div>
        </div>
    </div>
</form>
