<form enctype="multpart/form-data">
    <div class="col-md-12">
        <div class="row">
            <?php
            $itype = 1;
            $itype = (!empty($dataRow->item_type)) ? $dataRow->item_type : $item_type;
            ?>
            <input type="hidden" name="id" value="<?= (!empty($dataRow->id)) ? $dataRow->id : ""; ?>" />
            <input type="hidden" name="item_type" value="<?= $itype ?>" />

            <div class="col-md-3 form-group">
                <label for="item_code">Item Code</label>
                <input type="text" name="item_code" class="form-control" value="<?= (!empty($dataRow->item_code)) ? $dataRow->item_code : ""; ?>" />
            </div>
            <div class="col-md-3 form-group">
                <label for="item_name">Item Name</label>
                <input type="text" name="item_name" class="form-control req" value="<?= htmlentities((!empty($dataRow->item_name)) ? $dataRow->item_name : "") ?>" />
                <input type="hidden" name="full_name" class="form-control " value="" />
            </div>
            <div class="col-md-2 form-group">
                <label for="part_no">Item No.</label>
                <input type="text" name="part_no" class="form-control req" value="<?= htmlentities((!empty($dataRow->part_no)) ? $dataRow->part_no : "") ?>" />
            </div>
            <div class="col-md-2">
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
            <div class="col-md-2 form-group">
                <label for="price">Price</label>
                <input type="text" name="price" class="form-control floatOnly" value="<?=htmlentities((!empty($dataRow->price)) ? $dataRow->price : "")?>" />
            </div>
            <div class="col-md-3 form-group">
                <label for="category_id">Category</label>
                <select name="category_id" id="category_id" class="form-control single-select req">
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
                <label for="item_image">Item Image</label>
                <input type="file" name="item_image" class="form-control-file" accept="image/*" />
            </div>
            <div class="col-md-6 form-group">
                <label for="note">Product Description</label>
                <textarea name="note" id="note" class="form-control" rows="1"><?= (!empty($dataRow->note)) ? $dataRow->note : "" ?></textarea>
            </div>

            <div class="col-md-4 form-group">
                <label for="material_grade">Material Grade</label>
                <select id="multi_mtr_grade" data-input_id="material_grade" class="form-control jp_multiselect" multiple="multiple">
                    <!-- <option value="">Select Grade</option> -->
                    <?php
                    foreach ($materialGrades as $row) :
                        $selected = (!empty($dataRow->material_grade) && (in_array($row->id,explode(",",$dataRow->material_grade))))?"selected":"";
                        echo '<option value="' . $row->id . '" ' . $selected . '>' . $row->material_grade . '</option>';
                    endforeach;
                    ?>
                </select>
                <input type="hidden" name="material_grade" id="material_grade" value="" />
            </div>

            <div class="col-md-3 form-group">
                <label for="batch_stock">Stock Type</label>
                <select name="batch_stock" id="batch_stock" class="form-control">
                    <option value="0" <?= (!empty($dataRow->batch_stock) && $dataRow->batch_stock == 0) ? "selected" : "" ?>>None</option>
                    <option value="1" <?= (!empty($dataRow->batch_stock) && $dataRow->batch_stock == 1) ? "selected" : "" ?>>Batchwise</option>
                    <option value="2" <?= (!empty($dataRow->batch_stock) && $dataRow->batch_stock == 2) ? "selected" : "" ?>>Serial No Stock</option>
                </select>
            </div>

            <div class="col-md-2 form-group">
                <label for="wkg">Weight in Kg </label>
                <input type="text" name="wkg" class="form-control floatOnly" value="<?= (!empty($dataRow->wkg)) ? $dataRow->wkg : "" ?>" />
            </div>

            <div class="col-md-3 form-group">
                <label for="min_qty">Stock Qty(%) </label>
                <div class="input-group">
                    <input type="text" name="min_qty" class="form-control floatOnly" placeholder="Min Stock" value="<?= (!empty($dataRow->min_qty)) ? $dataRow->min_qty : "" ?>" />
                    <input type="text" name="max_qty" class="form-control floatOnly" placeholder="Max Stock" value="<?= (!empty($dataRow->max_qty)) ? $dataRow->max_qty : "" ?>" />
                </div>
            </div>

            <div class="col-md-6 form-group">
                <label for="hsn_code">HSN Code</label>
                <select name="hsn_code" id="hsn_code" class="form-control single-select req">
                    <option value="">Select HSN Code</option>
                    <?php
                    foreach ($hsnData as $row) :
                        $selected = (!empty($dataRow->hsn_code) && $dataRow->hsn_code == $row->hsn) ? "selected" : "";
                        $desc = '';
                        if (!empty($row->description)) {
                            $desc = ' - ' . $row->description;
                        }
                        echo '<option value="' . floatVal($row->hsn) . '" ' . $selected . '>' . floatVal($row->hsn) . $desc . '</option>';
                    endforeach;
                    ?>
                </select>
            </div>
            <div class="col-md-6 form-group">
                <label for="description">Remark</label>
                <textarea name="description" id="description" class="form-control" rows="1"><?= (!empty($dataRow->description)) ? $dataRow->description : "" ?></textarea>
            </div>

        </div>
    </div>
</form>
<script src="<?php echo base_url(); ?>assets/js/custom/master-form.js?v=<?= time() ?>"></script>