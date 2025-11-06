<form>
    <div class="col-md-12">
        <div class="row">
            <input type="hidden" name="id" value="<?=(!empty($dataRow->id))?$dataRow->id:""; ?>" />
            <div class="col-md-12 form-group">
                <label for="feasible">Feasibility Days</label>
                <input type="text" name="feasible" class="form-control floatOnly req"  value="<?=(!empty($dataRow->feasible))?$dataRow->feasible:"";?>">
            </div>
            <div class="col-md-12 form-group">
                <label for="quote_days">Quotation Days</label>
                <input type="text" name="quote_days" class="form-control floatOnly req" value="<?=(!empty($dataRow->quote_days))?$dataRow->quote_days:"";?>">
            </div>
            <div class="col-md-12 form-group">
                <label for="rfq_days">RFQ Days</label>
                <input type="text" name="rfq_days" class="form-control floatOnly" value="<?=(!empty($dataRow->rfq_days))?$dataRow->rfq_days:"";?>" >
            </div>
        </div>
    </div>
</form>