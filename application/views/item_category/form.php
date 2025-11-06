<form>
    <div class="col-md-12">
        <div class="row">
            <input type="hidden" name="id" value="<?=(!empty($dataRow->id))?$dataRow->id:""; ?>" />
            <input type="hidden" name="maincate_level" id="maincate_level" value="" />
            <input type="hidden" name="category_type" id="category_type" value="<?=(!empty($dataRow->category_type))?$dataRow->category_type:""; ?>" />
			<div class="col-md-8 form-group">
                <label for="category_name">Category Name</label>
                <input type="text" name="category_name" class="form-control req" value="<?=(!empty($dataRow->category_name))?$dataRow->category_name:""?>" />
            </div>
            <div class="col-md-4 form-group">
                <label for="final_category">Final Category</label>
                <select name="final_category" id="final_category" class="form-control single-select">
                    <option value="0" <?=(!empty($dataRow) && $dataRow->final_category == 0) ? "selected" : "";?>>No</option>
                    <option value="1" <?=(!empty($dataRow) && $dataRow->final_category == 1) ? "selected" : "";?>>Yes</option>
                </select>
            </div>
			<div class="col-md-8 form-group">
                <label for="ref_id">Main Category</label>
                <select name="ref_id" id="ref_id" class="form-control select2 req">
                    <option value="0">Select</option>
                    <?php
                        foreach ($mainCategory as $row) :
                            if($row->id != $dataRow->id):
                                $selected = (!empty($dataRow->ref_id) && $dataRow->ref_id == $row->id) ? "selected" : "";
                                echo '<option value="' . $row->id . '" class="level_'.$row->category_level.'" data-level="'.$row->category_level.'" data-category_type="'.$row->category_type.'" ' . $selected . '>' . $row->category_name . '</option>';
                            endif;
                        endforeach;
                    ?>
                </select>
            </div>
            <div class="col-md-4 form-group otherCat">
                <label for="is_return">Returnable</label>
                <select name="is_return" id="is_return" class="form-control single-select">
                    <option value="0" <?=(!empty($dataRow) && $dataRow->is_return == 0) ? "selected" : "";?>>No</option>
                    <option value="1" <?=(!empty($dataRow) && $dataRow->is_return == 1) ? "selected" : "";?>>Yes</option>
                </select>
            </div>
            <div class="col-md-4 form-group qcCat">
                <label for="category_code">Code</label>
                <input type="text" name="category_code" class="form-control req" value="<?=(!empty($dataRow->category_code))?$dataRow->category_code:""?>" />
                <input type="hidden" name="is_return" id="is_return" value="<?=(!empty($dataRow->is_return)) ? $dataRow->is_return : 1;?>" />
            </div>
            <div class="col-md-2 form-group qcCat">
                <label for="cal_required">Cal. Required</label>
                <select name="cal_required" id="cal_required" class="form-control single-select req" >
                    <option value="Yes" <?=(!empty($dataRow->cal_required) && $dataRow->cal_required == "Yes")?"selected":""?>>Yes</option>
                    <option value="No" <?=(!empty($dataRow->cal_required) && $dataRow->cal_required == "No")?"selected":""?>>No</option>
                </select>
            </div>
            <div class="col-md-5 form-group qcCat">
                <div class="input-group">
                    <label for="cal_freq" style="width: 50%;">Freq. <small>(Months)</small></label>
                    <label for="cal_reminder">Reminder <small>(Days)</small></label>
                </div>
                <div class="input-group">
                    <input type="text" name="cal_freq" class="form-control floatOnly"  value="<?=(!empty($dataRow->cal_freq))?$dataRow->cal_freq:""?>" />
                    <input type="text" name="cal_reminder" class="form-control floatOnly" value="<?=(!empty($dataRow->cal_reminder))?$dataRow->cal_reminder:""?>" />
                </div>
            </div>
            <div class="col-md-5 form-group qcCat">
                <div class="input-group">
                    <label for="cal_freq_nos" style="width: 50%;">Freq. <small>(Volume)</small></label>
                    <label for="cal_reminder_nos">Reminder <small>(Volume)</small></label>
                </div>
                <div class="input-group">
                    <input type="text" name="cal_freq_nos" class="form-control floatOnly"  value="<?=(!empty($dataRow->cal_freq_nos))?$dataRow->cal_freq_nos:""?>" />
                    <input type="text" name="cal_reminder_nos" class="form-control floatOnly" value="<?=(!empty($dataRow->cal_reminder_nos))?$dataRow->cal_reminder_nos:""?>" />
                </div>
            </div>
            <div class="col-md-12 form-group">
                <label for="remark">Remark</label>
                <input type="text" name="remark" class="form-control"  value="<?=(!empty($dataRow->remark))?$dataRow->remark:"";?>" />
                <!--<textarea name="remark" class="form-control" rows="3" ><?=(!empty($dataRow->remark))?$dataRow->remark:"";?></textarea>-->
            </div>
            <div class="col-md-12 form-group">
				<label for="auth_detail">Authorized Person</label>
                <select  id="emp" data-input_id="auth_detail" class="form-control jp_multiselect" multiple="multiple">
                    <option value="1" selected>Admin</option>
                    <?php
                        foreach ($empData as $row) :
                            $selected='';$empArr = (!empty($dataRow->auth_detail)) ? explode(',',$dataRow->auth_detail) : array();
                            if(!empty($dataRow->auth_detail) && in_array($row->id,$empArr)){$selected = "selected";}else{ $selected=''; }
                            echo '<option value="' . $row->id . '" ' . $selected . '>['.$row->emp_code.'] ' . $row->emp_name . '</option>';
                        endforeach;
                    ?>
                </select>
			    <input type="hidden" name="auth_detail" id="auth_detail" value="<?=(!empty($dataRow->auth_detail))?$dataRow->auth_detail:"1" ?>" />
			</div>
        </div>
    </div>
</form>
<!-- Create By : Karmi  -->
<script type="text/javascript">
$(document).ready(function(){
    var ctype = $('#category_type').val();
    if(ctype == 6 || ctype == 7){
        $('.qcCat').show();
        $('.otherCat').hide();
    }else{
	    $('.otherCat').show();
	    $('.qcCat').hide();
	}
	
    $(document).on('change','#ref_id',function(){
		var ref_id = $(this).val();
		var level = $('#ref_id :selected').data('level'); 
		var category_type = $('#ref_id :selected').data('category_type'); 
        $('#maincate_level').val(level);
		$('#category_type').val(category_type);
		
		if(category_type == 6 || category_type == 7){
		    $('.qcCat').show();
		    $('.otherCat').hide();
		}else{
		    $('.otherCat').show();
		    $('.qcCat').hide();
		}
	});
});
</script>


