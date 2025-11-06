<form>
    <div class="col-md-12">
        <div class="row">

            <input type="hidden" id="id" value="<?=$id?>" >

            <div class="col-md-8 form-group">
                <label for="highlight">Is Highlights ?</label>
                <select name="highlight" id="highlight" class="form-control single-select">
                    <option value="1">Yes</option>
                    <option value="0">No</option>
                </select>
            </div>
            
            <div class="col-md-4 form-group">
                <button type="button" onclick="loadPrint();" class="btn btn-outline-info btn-block waves-effect waves-light mt-30">Print</button>
            </div>

        </div>
    </div>
</form>