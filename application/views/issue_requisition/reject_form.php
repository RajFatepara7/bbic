<form>
    <div class="col-md-12">
        <div class="row">
            <input type="hidden" name="id" id="id" value="<?=(!empty($id))?$id:""; ?>" />
            <input type="hidden" name="order_status" id="order_status" value="2">
           
            <div class="col-md-12 form-group">
                <label for="reason">Reason</label>
                <textarea name="reason" id="reason" class="form-control req" rows="2"></textarea>
            </div>
        </div>
    </div>
</form>