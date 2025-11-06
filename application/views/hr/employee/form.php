<form autocomplete="off">
    <div class="col-md-12">
        <div class="row">
            <input type="hidden" name="id" id="id" value="<?=(!empty($dataRow->id))?$dataRow->id:""; ?>" />

            <div class="col-md-4 form-group">
                <div class="input-group">
                    <label for="emp_category" style="width:50%">Emp Category</label>   
                    <label for="emp_code" style="width:50%">Emp Code</label>
                </div>
                <div class="input-group">
                    <select name="emp_category" id="emp_category" class="form-control single-select req"  style="width:50%">
                        <option value="">Select Category</option>
                        <?php
                            foreach($categoryData as $row):
                                $selected = (!empty($dataRow->emp_category) && $row->id == $dataRow->emp_category)?"selected":"";
                                echo '<option value="'.$row->id.'" '.$selected.'>'.$row->category.'</option>';
                            endforeach;
                        ?>
                    </select> 
                    <input type="text" name="emp_code" id="emp_code" class="form-control req" value="<?=(!empty($dataRow->emp_code))?$dataRow->emp_code:""?>" <?=(!empty($dataRow->device_id)) ? "readonly" : "readonly" ?>  style="width:50%" />
                </div>
            </div>

            <div class="col-md-5 form-group">
                <label for="emp_name">Employee Name</label>
                <input type="text" name="emp_name" class="form-control text-capitalize req" value="<?=(!empty($dataRow->emp_name))?$dataRow->emp_name:""; ?>" />
            </div>
            
            <div class="col-md-3 form-group">
                <label for="emp_type">Employee Type</label>
                <select name="emp_type" id="emp_type" class="form-control single-select req">
                    <option value="">Select Type</option>
                    <option value="1" <?=(!empty($dataRow->emp_type) && $dataRow->emp_type == "1")?"selected":""?>>Permanent (Fix)</option>
                    <option value="2" <?=(!empty($dataRow->emp_type) && $dataRow->emp_type == "2")?"selected":""?>>Permanent (Hourly)</option>
                    <option value="3" <?=(!empty($dataRow->emp_type) && $dataRow->emp_type == "3")?"selected":""?>>Temporary</option>
                </select>
            </div>

            <div class="col-md-4 form-group">
                <div class="input-group">
                    <label for="emp_contact" style="width:50%">Phone No.</label>
                    <label for="emp_alt_contact" style="width:50%">Alternate Phone</label>
                </div>
                <div class="input-group">
                    <input type="text" name="emp_contact" class="form-control numericOnly req" value="<?=(!empty($dataRow->emp_contact))?$dataRow->emp_contact:""?>" style="width:50%" />
                    <input type="text" name="emp_alt_contact" class="form-control numericOnly" value="<?=(!empty($dataRow->emp_alt_contact))?$dataRow->emp_alt_contact:""?>" style="width:50%" />
                </div>
            </div>
            
            <div class="col-md-4 form-group">
                <label for="emp_email">Email ID</label>
                <input type="text" name="emp_email" class="form-control" value="<?=(!empty($dataRow->emp_email))?$dataRow->emp_email:""?>" />
            </div>

            <div class="col-md-4">
                <div class="input-group">
                    <label for="emp_birthdate" style="width:50%">Date of Birth</label>
                    <label for="emp_joining_date" style="width:50%">Joining Date</label>
                </div>
                <div class="input-group">
                    <input type="date" name="emp_birthdate" id="emp_birthdate" class="form-control" value="<?=(!empty($dataRow->emp_birthdate))?$dataRow->emp_birthdate:date("Y-m-d")?>" max="<?=(!empty($dataRow->emp_birthdate))?$dataRow->emp_birthdate:date("Y-m-d")?>" style="width:50%" />
                    <input type="date" name="emp_joining_date" id="emp_joining_date" class="form-control"  value="<?=(!empty($dataRow->emp_joining_date))?$dataRow->emp_joining_date:date("Y-m-d")?>" max="<?=(!empty($dataRow->emp_joining_date))?$dataRow->emp_joining_date:date("Y-m-d")?>" style="width:50%" />
                </div>
            </div>

            <div class="col-md-2 form-group">
                <label for="emp_experience">Exp. (In Months)</label>
                <input type="text" name="emp_experience" class="form-control numericOnly" value="<?=(!empty($dataRow->emp_experience))?$dataRow->emp_experience:""?>" />
            </div>
            
            <div class="col-md-2 form-group">
                <label for="marital_status">Marital Status</label>
                <select name="marital_status" id="marital_status" class="form-control single-select">
                    <option value="Married" <?=(!empty($dataRow->marital_status) && $dataRow->marital_status == "Married")?"selected":""?>>Married</option>
                    <option value="UnMarried" <?=(!empty($dataRow->marital_status) && $dataRow->marital_status == "UnMarried")?"selected":""?>>UnMarried</option>
                    <option value="Widow" <?=(!empty($dataRow->marital_status) && $dataRow->marital_status == "Widow")?"selected":""?>>Widow</option>
                </select>
            </div>
            <div class="col-md-2 form-group">
                <label for="emp_gender">Gender</label>
                <select name="emp_gender" id="emp_gender" class="form-control single-select">
                    <option value="">Select Gender</option>
                    <?php
                        foreach($genderData as $value):
                            $selected = (!empty($dataRow->emp_gender) && $value == $dataRow->emp_gender)?"selected":"";
                            echo '<option value="'.$value.'" '.$selected.'>'.$value.'</option>';
                        endforeach;
                    ?>
                </select>
            </div>
            <div class="col-md-2 form-group">
                <label for="attendance_type">Attendance</label>
                <select name="attendance_type" id="attendance_type" class="form-control single-select ">
                    <option value="1" <?=(!empty($dataRow->attendance_type) && $dataRow->attendance_type == 1)?"selected":""?>>Yes</option>
                    <option value="0" <?=(!empty($dataRow) && $dataRow->attendance_type == 0)?"selected":""?>>No</option>
                </select>
            </div>
            <div class="col-md-2 form-group">
                <label for="ot_applicable">OT Applicable?</label>
                <select name="ot_applicable" id="ot_applicable" class="form-control single-select">
					<option value="0" <?=(!empty($dataRow) && $dataRow->ot_applicable == "0")?"selected":""?>>No</option>
                    <option value="1" <?=(!empty($dataRow->ot_applicable) && $dataRow->ot_applicable == "1")?"selected":""?>>Yes</option>
                </select>
            </div>
            <div class="col-md-2 form-group">
                <label for="canteen">Canteen?</label>
                <select name="canteen" id="canteen" class="form-control single-select ">
                    <option value="1" <?=(!empty($dataRow->canteen) && $dataRow->canteen == 1)?"selected":""?>>Yes</option>
                    <option value="0" <?=(!empty($dataRow) && $dataRow->canteen == 0)?"selected":""?>>No</option>
                </select>
            </div>
            
            <div class="col-md-3 form-group">
                <label for="shift_id">Shift</label>
                <select name="shift_id" id="shift_id" class="form-control single-select ">
                    <option value="">Select Shift</option>
                    <?php
                        foreach($shiftData as $row):
                            $selected = (!empty($dataRow->shift_id) && $row->id == $dataRow->shift_id)?"selected":"";
                            echo '<option value="'.$row->id.'" '.$selected.'>'.$row->shift_name.'</option>';
                        endforeach;
                    ?>
                </select>
            </div>
            
            <div class="col-md-3 form-group">
                <label for="emp_dept_id">Department</label>
                <select name="emp_dept_id" id="emp_dept_id" class="form-control single-select req">
                    <option value="">Select Department</option>
                    <?php
                        foreach($deptRows as $row):
                            $selected = (!empty($dataRow->emp_dept_id) && $row->id == $dataRow->emp_dept_id)?"selected":"";
                            echo '<option value="'.$row->id.'" '.$selected.'>'.$row->name.'</option>';
                        endforeach;
                    ?>
                </select>
            </div>

            <div class="col-md-3 from-group">
                <label for="emp_designation">Designation</label>
                <select name="emp_designation" id="emp_designation" class="form-control single-select req"
                    tabindex="-1">
                    <option value="">Select Designation</option>
                    <?php
                        foreach($descRows as $row):
                            $selected = (!empty($dataRow->emp_designation) && $row->id == $dataRow->emp_designation)?"selected":"";
                            echo '<option value="'.$row->id.'" '.$selected.'>'.$row->title.'</option>';
                        endforeach;
                    ?>
                </select>
                <input type="hidden" id="designationTitle" name="designationTitle" value="" />
            </div>

            <div class="col-md-3 form-group">
                <label for="emp_sys_desc_id">System Designation</label>
                <select name="sysdescSelect" id="sysdescSelect" data-input_id="emp_sys_desc_id"
                    class="form-control jp_multiselect" multiple="multiple">
                    <?php
                        foreach($systemDesignation as $key=>$value) : 
                        $selected= $emp_sys_desc_idArr = (!empty($dataRow->emp_sys_desc_id)) ? explode(',',$dataRow->emp_sys_desc_id) : array();
                        if(!empty($dataRow->emp_sys_desc_id) && in_array($key,$emp_sys_desc_idArr)){$selected = "selected";}else{ $selected=''; }
                        echo '<option value="' . $key . '" ' . $selected . '>' . $value . '</option>';
                    endforeach;
                    ?>
                    <input type="hidden" id="emp_sys_desc_id" name="emp_sys_desc_id" value="" />
                </select>
            </div>
            
            <div class="col-md-4 form-group">
                <div class="input-group">
                    <label for="quarter" style="width:40%">Quarter?</label>
                    <label for="quarter_charge" style="width:60%">Charge</label>
                </div>
                <div class="input-group">
                    <select name="quarter" id="quarter" class="form-control single-select " style="width:40%">
                        <option value="0" <?=(!empty($dataRow->quarter) && $dataRow->quarter == 0)?"selected":""?>>No</option>
                        <option value="1" <?=(!empty($dataRow->quarter) && $dataRow->quarter == 1)?"selected":""?>>Yes</option>
                    </select>
                    <input type="text" name="quarter_charge" class="form-control req" value="<?=(!empty($dataRow->quarter_charge))?$dataRow->quarter_charge:""?>" style="width:60%" />
                </div>
            </div>
            <div class="col-md-4 form-group">
                <div class="input-group">
                    <label for="diameter" style="width:40%">PF Applicable?</label>
                    <label for="length" style="width:60%">PF Number</label>
                </div>
                <div class="input-group">
                    <select name="pf_applicable" id="pf_applicable" class="form-control single-select " style="width:40%">
                        <option value="0" <?=(!empty($dataRow->pf_applicable) && $dataRow->pf_applicable == "0")?"selected":""?>>No</option>
                    <option value="1" <?=(!empty($dataRow->pf_applicable) && $dataRow->pf_applicable == "1")?"selected":""?>>Yes</option>
                    </select>
                    <input type="text" name="pf_no" class="form-control" value="<?=(!empty($dataRow->pf_no))?$dataRow->pf_no:""?>" style="width:60%" />
                </div>
            </div>

            <div class="col-md-2 form-group">
                <label for="uan_no">UAN Number</label>
                <input type="text" name="uan_no" class="form-control" value="<?=(!empty($dataRow->uan_no))?$dataRow->uan_no:""?>" />
            </div>

            <div class="col-md-2 form-group">
                <label for="sal_pay_mode">Payment Mode</label>
                <select name="sal_pay_mode" id="sal_pay_mode" class="form-control single-select">
                    <option value="BANK"<?=((!empty($dataRow->sal_pay_mode) && $dataRow->sal_pay_mode == 'BANK')?'selected':'')?>>BANK</option>
                    <option value="CASH" <?=((!empty($dataRow->sal_pay_mode) && $dataRow->sal_pay_mode == 'CASH')?'selected':'')?>>CASH</option>
                    <option value="CB" <?=((!empty($dataRow->sal_pay_mode) && $dataRow->sal_pay_mode == 'CB')?'selected':'')?>>CASH/BANK</option>
                </select>
            </div>

            <div class="col-md-2 form-group">
                <label for="bank_name">Bank Name</label>
                <input type="text" name="bank_name" class="form-control req" value="<?=(!empty($dataRow->bank_name))?$dataRow->bank_name:""?>" />
            </div>

            <div class="col-md-3 form-group">
                <label for="ename_bank">EMP Name(Bank)</label>
                <input type="text" name="ename_bank" class="form-control req" value="<?=(!empty($dataRow->ename_bank))?$dataRow->ename_bank:""?>" />
            </div>

            <div class="col-md-3 form-group">
                <label for="bank_branch">Bank Branch</label>
                <input type="text" name="bank_branch" class="form-control req" value="<?=(!empty($dataRow->bank_branch))?$dataRow->bank_branch:""?>" />
            </div>
            
            <div class="col-md-4 form-group">
                <div class="input-group">
                    <label for="diameter" style="width:50%">Account No.</label>
                    <label for="length" style="width:50%">IFSC Code</label>
                </div>
                <div class="input-group">
                    <input type="text" name="account_no" class="form-control req" value="<?=(!empty($dataRow->account_no))?$dataRow->account_no:""?>" style="width:50%" />
                    <input type="text" name="ifsc_code" class="form-control req" value="<?=(!empty($dataRow->ifsc_code))?$dataRow->ifsc_code:""?>" style="width:50%" />
                </div>
            </div>

            <div class="col-md-6 form-group">
                <label for="emp_address">Address</label>
                <textarea name="emp_address" class="form-control" placeholder="Address" style="resize:none;" rows="2"><?=(!empty($dataRow->emp_address))?$dataRow->emp_address:""?></textarea>
            </div>

            <div class="col-md-6 form-group">
                <label for="permenant_address">Permenant Address</label>
                <textarea name="permenant_address" class="form-control" placeholder="Permenant Address" style="resize:none;" rows="2"><?=(!empty($dataRow->permenant_address))?$dataRow->permenant_address:""?></textarea>
            </div>
        </div>
    </div>
</form>

<script>
$(document).ready(function() {
    $(document).on('keyup', '#emp_designationc', function() {
        $('#designationTitle').val($(this).val());
    });

    $(document).on('change', '#emp_category', function() {
        var emp_id = $('#id').val();
        var emp_cat = $('#emp_category :selected').val();
        $.ajax({
            url: base_url + controller + '/getNewEmpCode',
            type: 'post',
            data: {
                emp_cat: emp_cat
            },
            dataType: 'json',
            success: function(data) {
                $("#emp_code").val(data);
            }
        });
    });
});
</script>