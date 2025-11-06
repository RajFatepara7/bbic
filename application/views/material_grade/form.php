<form>
    <div class="col-md-12">
        <div class="row">
            <input type="hidden" name="id" value="<?= (!empty($dataRow->id)) ? $dataRow->id : ""; ?>" />
            <div class="col-md-12 form-group">
                <label for="material_grade">Material Grade</label>
                <input type="text" name="material_grade" id="material_grade" class="form-control req" value="<?= (!empty($dataRow->material_grade)) ? $dataRow->material_grade : "" ?>">
            </div>
            <div class="col-md-6 form-group">
                <label for="standard">Standard</label>
                <select name="standard" id="standard" class="form-control single-select req" tabindex="-1">
                    <option value="">Select Standard</option>
                    <?php $i=1; 
                        foreach($standard as $row):
                            if(!empty($row->standard)):
                                $selected = (!empty($dataRow->standard) && $dataRow->standard == $row->standard)?"selected":"";
                                echo '<option value="'.$row->standard.'" '.$selected.'>'.$row->standard.'</option>';
                            endif;
                    endforeach; 
                    ?>
                </select>
                <input type="hidden" id="standardName" name="standardName" value="" />
            </div>

            <div class="col-md-6 form-group">
                <label for="scrap_group">Scrap Group</label>
                <select name="scrap_group" id="scrap_group" class="form-control single-select req">
                    <option value="">Select Scrap Group</option>
                    <?php
                        foreach ($scrapData as $row) :
                            $selected = (!empty($dataRow->scrap_group) && $dataRow->scrap_group == $row->id) ? "selected" : "";
                            echo '<option value="'. $row->id .'" '.$selected.'>['.$row->item_code.'] '.$row->item_name.'</option>';
                        endforeach;
                    ?>
                </select>
            </div>
    
            <div class="col-md-6 form-group">
                <label for="metal_type">Metal Type</label>
                <select name="metal_type" id="metal_type" class="form-control single-select req">
                    <option value="">Select</option>
                    <?php
                        foreach ($metalTypeData as $row) :
                            $selected = (!empty($dataRow->metal_type) && $dataRow->metal_type == $row->id) ? "selected" : "";
                            echo '<option value="'. $row->id .'" '.$selected.'>'.$row->title.'</option>';
                        endforeach;
                    ?>
                </select>
            </div>
            
            <div class="col-md-6 form-group">
                <label for="metal_category">Metal Category</label>
                <select name="metal_category" id="metal_category" class="form-control single-select req">
                    <option value="">Select</option>
                    <?php
                        foreach ($metalCategoryData as $row) :
                            $selected = (!empty($dataRow->metal_category) && $dataRow->metal_category == $row->id) ? "selected" : "";
                            echo '<option value="'. $row->id .'" '.$selected.'>'.$row->title.'</option>';
                        endforeach;
                    ?>
                </select>
            </div>
            
            <div class="col-md-6 form-group">
                <label for="hsn_code">HSN Code</label>
                <select name="hsn_code" id="hsn_code" class="form-control single-select req">
                    <option value="">Select</option>
                    <?php
                        foreach ($hsnData as $row) :
                            $selected = (!empty($dataRow->hsn_code) && $dataRow->hsn_code == $row->hsn) ? "selected" : "";
                            echo '<option value="'. $row->hsn .'" '.$selected.'>'.$row->hsn.'</option>';
                        endforeach;
                    ?>
                </select>
            </div>
            
            <div class="col-md-6 form-group">
                <label for="metal_price">Metal Price(K.G.)</label>
                <input type="text" name="metal_price" id="metal_price" class="form-control floatOnly" value="<?=(!empty($dataRow->metal_price))?$dataRow->metal_price:""?>" />
            </div>
        </div>
    </div>
</form>
<script>
$(document).ready(function(){
    $(document).on('keyup','#standardc',function(){
        $('#standardName').val($(this).val());
    });
});
</script>