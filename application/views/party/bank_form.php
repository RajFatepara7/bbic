<div class="col-md-12">
    <form id="bankDetail">
        <div class="row">
            <input type="hidden" name="id" id="id" value="<?= (!empty($dataRow->id)) ? $dataRow->id :""; ?>" />
            <input type="hidden" name="party_id" id="party_id" value="<?= (!empty($dataRow->party_id)) ? $dataRow->party_id : $party_id; ?>" />
            <div class="col-md-6 form-group">
                <label for="bank_name">Bank Name</label>
                <input type="text" name="bank_name" id="bank_name" class="form-control req" value="<?= (!empty($dataRow->bank_name)) ? $dataRow->bank_name :$party_id; ?>" />
            </div>
            <div class="col-md-6 form-group">
                <label for="bank_branch_name">Branch </label>
                <input type="text" name="bank_branch_name" id="bank_branch_name" class="form-control req" value="<?= (!empty($dataRow->bank_branch_name)) ? $dataRow->bank_branch_name :""; ?>" />
            </div>
            <div class="col-md-6 form-group">
                <label for="bank_branch_code">Branch Code</label>
                <input type="text" name="bank_branch_code" id="bank_branch_code" class="form-control req" value="<?= (!empty($dataRow->bank_branch_code)) ? $dataRow->bank_branch_code :""; ?>" />
            </div>
            
            <div class="col-md-6 form-group">
                <label for="bank_phone">Branch Phone No.</label>
                <input type="text" name="bank_phone" id="bank_phone" class="form-control floatOnly req" value="<?= (!empty($dataRow->bank_phone)) ? $dataRow->bank_phone :""; ?> "/>
            </div>
            <div class="col-md-6 form-group">
                <label for="bank_ac_no">Account No.</label>
                <input type="text" name="bank_ac_no" id="bank_ac_no" class="form-control floatOnly req" value="<?= (!empty($dataRow->bank_ac_no)) ? $dataRow->bank_ac_no :""; ?>" />
            </div>


            <div class="col-md-6 form-group">                                                  
                <label for="bank_ac_type">Account Type</label>
                <select name="bank_ac_type" id="bank_ac_type" class="form-control single-select">
                    <option value="">Select Account Type</option>
                    <?php if(!empty($acTypeList)):
                        foreach($acTypeList as $key=>$value):
                            $selected = (!empty($dataRow->bank_ac_type) && $dataRow->bank_ac_type == $value)?"selected":"";
                            echo '<option value="'.$value.'" '.$selected.'>'.$value.'</option>';
                        endforeach;
                    endif;?>
                </select>
                <input type="hidden" name="actypename" id="actypename" value="" />
            </div>
            <div class="col-md-4 form-group">
                <label for="bank_micr_code">MICR Code</label>
                <input type="text" name="bank_micr_code" id="bank_micr_code" class="form-control floatOnly req" value="<?= (!empty($dataRow->bank_micr_code)) ? $dataRow->bank_micr_code :""; ?>" />
            </div>
            <div class="col-md-4 form-group">
                <label for="bank_ifsc_code">IFSC Code</label>
                <input type="text" name="bank_ifsc_code" id="bank_ifsc_code" class="form-control req" value="<?= (!empty($dataRow->bank_ifsc_code)) ? $dataRow->bank_ifsc_code :""; ?>"/>
            </div>
            <div class="col-md-4 form-group">
                <label for="swift_code">SWIFT Code</label>
                <input type="text" name="swift_code" id="swift_code" class="form-control req" value="<?= (!empty($dataRow->swift_code)) ? $dataRow->swift_code :""; ?>"/>
            </div>

            <div class="col-md-6 form-group">
                <label for="payment_email">Payment Update Mail ID</label>
                <select name="payment_email" id="payment_email" class="form-control single-select">
                    <option value="">Select Mail ID</option>
                    <?php if(!empty($contactData)):
                        foreach($contactData as $row):
                            if(!empty($row->contact_email)){
                                $selected = (!empty($dataRow->payment_email) && $dataRow->payment_email == $row->contact_email)?"selected":"";
                                echo '<option value="'.$row->contact_email.'" '.$selected.'>'.$row->contact_email.'</option>';
                            }
                        endforeach;
                    endif;?>
                </select>
                <!-- <input type="text" name="payment_email" id="payment_email" class="form-control req" value="<?= (!empty($dataRow->payment_email)) ? $dataRow->payment_email :""; ?>" /> -->
            </div>

            <div class="col-md-6 form-group">
                <label for="payment_phone">Payment Update Phone</label>
                <select name="payment_phone" id="payment_phone" class="form-control single-select">
                    <option value="">Select Phone No.</option>
                    <?php if(!empty($contactData)):
                        foreach($contactData as $row):
                            if(!empty($row->contact_phone)){
                                $selected = (!empty($dataRow->payment_phone) && $dataRow->payment_phone == $row->contact_phone)?"selected":"";
                                echo '<option value="'.$row->contact_phone.'" '.$selected.'>'.$row->contact_phone.'</option>';
                            }
                            if(!empty($row->contact_mobile)){
                                $selected = (!empty($dataRow->payment_phone) && $dataRow->payment_phone == $row->contact_mobile)?"selected":"";
                                echo '<option value="'.$row->contact_mobile.'" '.$selected.'>'.$row->contact_mobile.'</option>';
                            }
                        endforeach;
                    endif;?>
                </select>
                <!-- <input type="text" name="payment_phone" id="payment_phone" class="form-control req" value="<?= (!empty($dataRow->payment_phone)) ? $dataRow->payment_phone :""; ?>" /> -->
            </div>
            <div class="col-md-12 form-group">
                <label for="bank_address">Branch Address</label>
                <textarea name="bank_address" id="bank_address" class="form-control"><?=(!empty($dataRow->bank_address))?$dataRow->bank_address:""?></textarea>
            </div>
           
        </div>
    </form>
</div>
<script>
$(document).ready(function(){
    $(document).on('keyup','#bank_ac_typec',function(){
        $('#actypename').val($(this).val());
    });
});
</script>
    
