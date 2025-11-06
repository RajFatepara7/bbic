<form enctype="multpart/form-data">
    <div class="col-md-12">
        <div class="row">
            <input type="hidden" name="id" value="<?= (!empty($dataRow->id)) ? $dataRow->id : ""; ?>" />
            <input type="hidden" name="item_type" value="<?= (!empty($dataRow->item_type)) ? $dataRow->item_type : 1; ?>" />

            <div class="col-md-3 form-group">
                <label for="item_code">Item Code</label>
                <input type="text" name="item_code" class="form-control" value="<?= (!empty($dataRow->item_code)) ? $dataRow->item_code : ""; ?>" />
            </div>
            <div class="col-md-3 form-group">
                <label for="item_name">Item Name</label>
                <input type="text" name="item_name" class="form-control req" value="<?=htmlentities((!empty($dataRow->item_name)) ? $dataRow->item_name : "")?>" />
                <input type="hidden" name="full_name" class="form-control " value="" />
            </div>
            <div class="col-md-3 form-group">
                <label for="part_no">Item No.</label>
                <input type="text" name="part_no" class="form-control" value="<?=htmlentities((!empty($dataRow->part_no)) ? $dataRow->part_no : "")?>" />
            </div>
            <div class="col-md-3 form-group">
                <label for="party_code">Party Code</label>
                <input type="text" name="party_code" class="form-control" value="<?=htmlentities((!empty($dataRow->party_code)) ? $dataRow->party_code : "")?>" />
            </div>

            <div class="col-md-3">
                <label for="unit_id">Unit</label>
                <select name="unit_id" id="unit_id" class="form-control single-select req">
                    <option value="0">--</option>
                    <?php
                    foreach ($unitData as $row) :
                        $selected = (!empty($dataRow->unit_id) && $dataRow->unit_id == $row->id) ? "selected" : "";
                        echo '<option value="' . $row->id . '" ' . $selected . '>[' . $row->unit_name . '] ' . $row->description . '</option>';
                    endforeach;
                    ?>
                </select>
            </div>

            <div class="col-md-3 form-group">
                <label for="category_id">Category</label>
                <select name="category_id" id="category_id" class="form-control single-select">
                    <option value="0">Select</option>
                    <?php
                        foreach ($categoryList as $row) :
                            $selected = (!empty($dataRow->category_id) && $dataRow->category_id == $row->id) ? "selected" : "";
                            echo '<option value="' . $row->id . '" ' . $selected . '>' . $row->category_name . '</option>';
                        endforeach;
                    ?>
                </select>
            </div>
            
            <div class="col-md-3 form-group">
                <label for="hsn_code">HSN Code</label>
                <select name="hsn_code" id="hsn_code" class="form-control single-select">
                    <option value="">Select HSN Code</option>
                    <?php
                        foreach ($hsnData as $row) :
                            $selected = (!empty($dataRow->hsn_code) && $dataRow->hsn_code == $row->hsn) ? "selected" : "";
                            echo '<option value="' . floatVal($row->hsn) . '" ' . $selected . '>' . floatVal($row->hsn) . '</option>';
                        endforeach;
                    ?>
                </select>
            </div>
            <div class="col-md-3 form-group">
                <label for="material_grade">Material Grade</label>
                <select id="multi_mtr_grade" data-input_id="material_grade" class="form-control jp_multiselect" multiple="multiple">
                    <?php
                        
                        foreach($materialGrades as $row):
                            $selected = (!empty($dataRow->material_grade) && (in_array($row->id,explode(",",$dataRow->material_grade))))?"selected":"";
                            echo "<option value='".$row->id."' ".$selected.">".$row->material_grade."</option>";			
                        endforeach;
                    ?>
                </select>
                <input type="hidden" name="material_grade" id="material_grade" value="<?=!empty($dataRow->material_grade)?$dataRow->material_grade:''?>" />
            </div>

            <div class="col-md-3 form-group">
                <label for="drawing_no">Drawing No</label>
                <input type="text" name="drawing_no" class="form-control" value="<?= (!empty($dataRow->drawing_no)) ? $dataRow->drawing_no : "" ?>" />
            </div>

            <div class="col-md-3 form-group">
                <label for="rev_no">Revision No</label>
                <input type="text" name="rev_no" class="form-control" value="<?= (!empty($dataRow->rev_no)) ? $dataRow->rev_no : "" ?>" />
            </div>
            <div class="col-md-3 form-group">
                <label for="item_image">Item Image</label>
                <input type="file" name="item_image" class="form-control-file" />
            </div>

            <div class="col-md-3 form-group">
                <label for="wkg">Weight in Kg </label>
                <input type="text" name="wkg" class="form-control floatOnly" value="<?= (!empty($dataRow->wkg)) ? $dataRow->wkg : "" ?>" />
            </div>
            <div class="col-md-6 form-group">
                <label for="description">Product Description</label>
                <textarea name="note" id="note" class="form-control" rows="1"><?=(!empty($dataRow->note))?$dataRow->note:""?></textarea>
            </div>
           
           <div class="col-md-2 form-group">
                <label for="min_qty">Minimum Stock Qty.</label>
                <input type="text" name="min_qty" class="form-control floatOnly" value="<?= (!empty($dataRow->min_qty)) ? $dataRow->min_qty : "" ?>" />
            </div>
            
            <div class="col-md-2 form-group">
                <label for="max_qty">Maximum Stock Qty.</label>
                <input type="text" name="max_qty" class="form-control floatOnly" value="<?= (!empty($dataRow->max_qty)) ? $dataRow->max_qty : "" ?>" />
            </div>    
            
            <div class="col-md-2 form-group">
                <label for="generate_rm">Generate RM ?</label>
                <select name="generate_rm" id="generate_rm" class="form-control single-select">
                    <option value="0" <?= (!empty($dataRow) && $dataRow->generate_rm == 0) ? "selected" : "" ?>>No</option>
					<option value="1" <?= (!empty($dataRow) && $dataRow->generate_rm == 1) ? "selected" : "" ?>>Yes</option>
                </select>
            </div>          
        </div>
    </div>
</form>
<script src="<?php echo base_url();?>assets/js/custom/master-form.js?v=<?=time()?>"></script>