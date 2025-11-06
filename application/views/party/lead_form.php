<form>
    <div class="col-md-12">
        <div class="row">
            <input type="hidden" name="id" id="id" value="<?=(!empty($dataRow->id))?$dataRow->id:""; ?>" />
			<input type="hidden" name="party_type" class="form-control floatOnly" value="<?=(!empty($dataRow->party_type))?$dataRow->party_type:$party_type; ?>" />
			<input type="hidden" name="party_category" class="form-control floatOnly" value="<?=(!empty($dataRow->party_category))?$dataRow->party_category:$party_category; ?>" />
            
            
            <div class="col-md-6 form-group">
                <label for="party_name">Party Name</label>
                <input type="text" name="party_name" id="party_name" class="form-control text-capitalize req" value="<?=(!empty($dataRow->party_name))?$dataRow->party_name:""; ?>" />
            </div>
            <div class="col-md-6 form-group">
                <label for="ledger_name">Billing Name</label>
                <input type="text" name="ledger_name" id="ledger_name" class="form-control text-capitalize req" value="<?=(!empty($dataRow->ledger_name))?$dataRow->ledger_name:""; ?>" />
            </div>
            <div class="col-md-3 form-group">
                <label for="contact_person">Contact Person</label>
                <input type="text" name="contact_person" id="contact_person" class="form-control req" value="<?=(!empty($dataRow->contact_person))?$dataRow->contact_person:""?>" />
            </div>
            <div class="col-md-3 form-group">
                <label for="contact_dsgn">Designation</label>
                <input type="text" name="contact_dsgn" id="contact_dsgn" class="form-control" value="<?=(!empty($dataRow->contact_dsgn))?$dataRow->contact_dsgn:""?>" />
            </div>
            <div class="col-md-3 form-group">
                <label for="contact_phone">Phone No.</label>
                <input type="text" name="contact_phone" id="contact_phone" class="form-control floatOnly" value="<?=(!empty($dataRow->contact_phone))?$dataRow->contact_phone:""?>" />
            </div>
            <div class="col-md-3 form-group">
                <label for="contact_mobile">Mobile No.</label>
                <input type="text" name="contact_mobile" id="contact_mobile" class="form-control floatOnly" value="<?=(!empty($dataRow->contact_mobile))?$dataRow->contact_mobile:""?>" />
            </div>
             <div class="col-md-3 form-group">
                <label for="contact_email">Email ID</label>
                <input type="text" name="contact_email" id="contact_email" class="form-control" value="<?=(!empty($dataRow->contact_email))?$dataRow->contact_email:""?>" />
            </div>
           
        </div>
    </div>
</form>
<script>
$(document).ready(function(){
    $(document).on('keyup','#city_idc',function(){ $('#ctname').val($(this).val());});
    $(document).on('keyup','#state_idc',function(){$('#statename').val($(this).val());});
    $(document).on('keyup','#party_name',function(){$('#ledger_name').val($(this).val());console.log($(this).val());});
});
</script>
