<form>
    <div class="col-md-12">
        <div class="row">

            <input type="hidden" id="id" name="id" value="<?=(!empty($id) ? $id : "") ?>" />
            <input type="hidden" id="trans_status" name="trans_status" value="4" />

            <div class="col-md-12 form-group">
                <label for="close_reason">Close Reason</label>
                <textarea id="close_reason" name="close_reason" class="form-control req" style="resize:none;"></textarea>
            </div>

        </div>
    </div>
</form>