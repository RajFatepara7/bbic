<form>
    <div class="col-md-12">
        <div class="row">
            <div class="col-md-12 form-group">
                <label for="from_id">From User :</label>
                <select name="from_id" id="from_id" class="form-control single-select">
                    <option value="">Select Employee</option>
                    <?php
                        foreach($fromList as $row):
                            echo '<option value="'.$row->id.'">'.$row->emp_name.'</option>';
                        endforeach;
                    ?>
                </select>
            </div>  
            <div class="col-md-12 form-group">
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
            <div class="col-md-12 form-group">
                <label for="to_id">To User :</label>
                <select id="to_id" data-input_id="emp_to_id" class="form-control jp_multiselect req" multiple="multiple">
                </select>
                <input type="hidden" name="emp_to_id" id="emp_to_id" value="" />
                <div class="error emp_to_id"></div>
            </div>
        </div>
    </div>
</form>  
<script>
$(document).ready(function(){
    $(document).on('change','#emp_dept_id',function(){
        var emp_dept_id = $(this).val();
        $.ajax({
            url : base_url + controller + '/getDeptWiseEmpList',
            type: 'post',
            data:{emp_dept_id:emp_dept_id},
            dataType:'json',
            success:function(data){
                $("#to_id").html("");
                $("#to_id").html(data.options);
                reInitMultiSelect();
            }
        });
    });
});
</script>