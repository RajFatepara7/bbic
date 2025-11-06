<form>
    <div class="col-md-12">
        <div class="row">
            <input type="hidden" name="id" value="<?=$dataRow->id?>">
            <table class="table">
                <tr>
                    
                    <th>M.O. Date </th>
                    <td>: <?= date("d-m-Y", strtotime($dataRow->mo_date)) ?></td>
                    <th>M.Outward No </th>
                    <td >: <?= $dataRow->m_outward_no ?></td>   
                    <th>Item </th>
                    <td>: <?= $dataRow->full_name ?></td>                                 
                </tr>
                <tr>
                    <th>Inward Qty </th>
                    <td>: <?= $dataRow->qty ?></td>
                    <th> Heat No / Batch no </th>
                    <td>: <?= $dataRow->batch_no ?></td>
                    <th></th>
                    <td></td>
                </tr>                        
            </table>
        </div>  
    </div>
    <div class="col-md-12">
        <div class="row">
           <div class="col-md-3 form-group">
                <label for="location_id">Location</label>
                <select name="location_id" id="location_id" class="form-control single-select req">
                    <option value="">Select Location</option>
                    <?php
                    if(!empty($locationData)):
                        foreach($locationData as $key=>$option): ?>
                            <optgroup label="<?= $key; ?>">
                            <?php foreach($option as $val):
                                    $selected = ($val->id == $dataRow->location_id)?'selected':''
                                ?>

                                    <option value="<?= $val->id; ?>" <?=$selected?> data-location_name = "<?='['.$val->store_name.']'.$val->location?>"><?= $val->location; ?></option>
                                <?php endforeach; ?>
                            </optgroup>
                    <?php   endforeach; 
                    endif;
                    ?>
                </select>
           </div>
           <div class="col-md-3 form-group">
                <label for="ok_qty">Ok Qty</label>
                <input type="text" name="ok_qty" class="form-control floatOnly" value="">
           </div>
           <div class="col-md-3 form-group">
                <label for="short_qty">Short Qty</label>
                <input type="text" name="short_qty" class="form-control floatOnly" value="">
           </div>
           <div class="col-md-3 form-group">
                <label for="rej_qty">Rej Qty</label>
                <input type="text" name="rej_qty" class="form-control floatOnly" value="">
           </div>
        </div>
    </div>
</form>