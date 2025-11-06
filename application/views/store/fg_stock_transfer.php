<form id="fgStockTransfer">
    <div class="col-md-12">
        <div class="row">
            <input type="hidden" name="location_id" id="location_id" value="<?=$dataRow['location_id']?>">
            <input type="hidden" name="batch_no" id="batch_no" value="<?=$dataRow['batch_no']?>">
            <input type="hidden" name="item_id" id="item_id" value="<?=$dataRow['item_id']?>">
            <input type="hidden" name="grade" id="grade" value="<?=$dataRow['material_grade']?>">
            <input type="hidden" name="qty" id="qty" value="<?=$dataRow['stock_qty']?>">

            <table id="fgStockTransfer" class="table excel_table table-bordered">
                <thead class="thead-info">
                    <tr class="text-center">
                        <th style="width:5%;">#</th>
                        <th>Store</th>
                        <th>Location</th>
                        <th>Batch</th>
                        <th>Old Material Grade</th>
                        <th>Current Stock</th>
                        <th>Material Grade</th>
                    </tr>
                </thead>
                <tbody id="fgBodyData">
                    <?php
                    $i=1;
                    if (!empty($dataRow)) :    
                    ?>                
                        <tr class="text-center">
                            <td><?=$i++?></td>
                            <td><?=$locationData->store_name?></td>
                            <td><?=$locationData->location?></td>
                            <td><?=$dataRow['batch_no']?></td>
                            <td><?=$dataRow['material_grade']?></td>
                            <td><?=$dataRow['stock_qty']?></td>
                            <td>
                                <select name="material_grade" id="material_grade" class="form-control model-select2 req">
                                    <option value="">Select Grade</option>
                                    <?php
                                        if(!empty($materialGrade)):
                                            foreach($materialGrade as $row): ?>
                                                <option value="<?= $row->material_grade; ?>"><?= $row->material_grade; ?></option>
                                    <?php   endforeach; 
                                        endif;
                                    ?>
                                </select>
                            </td>
                        </tr>
                    <?php else : ?>
                        <tr><td colspan="6" class="text-center">No Data Found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</form>