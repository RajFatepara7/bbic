<table class="table" style="border-radius:15px;box-shadow: 1px 2px 2px 0 rgb(0 0 0 / 70%);">
    <tr class="">
        <th class="text-center text-white" style="background:#aeaeae;width:10%;padding:0.25rem 0.5rem;border-top-left-radius:15px;border-bottom-left-radius:15px;border:0px;">Material Name</th>
        <th class="text-left" style="background:#f3f2f2;width:25%;padding:0.25rem 0.5rem;" id="materialName"><?= $dataRow['item_name'] ?></th>
        <th class="text-center text-white" style="background:#aeaeae;width:10%;padding:0.25rem 0.5rem;border:0px;">Pending</th>
        <th class="text-left" style="background:#f3f2f2;width:15%;padding:0.25rem 0.5rem;border-top-right-radius:15px; border-bottom-right-radius:15px;border:0px;" id="pendingQty"><?= round($dataRow['pendingQty'] ,3)?></th>
    </tr>
</table>
<form>
    <div class="col-md-12 mt-3">
        <input type="hidden" name="item_id" id="item_id" value="<?= $dataRow['item_id'] ?>" />
        <input type="hidden" name="job_card_id" id="job_card_id" value="<?= $dataRow['job_card_id'] ?>" />
        <input type="hidden" name="wp_qty" id="wp_qty" value="<?=$dataRow['wp_qty']?>">
        <input type="hidden" name="return_qty" id="return_qty" value="<?=$dataRow['return_qty']?>">
        <input type="hidden" name="used_qty" id="used_qty" value="<?=$dataRow['used_qty']?>">
        <input type="hidden" name="received_qty" id="received_qty" value="<?=$dataRow['received_qty']?>">
    </div>
    <div class="col-md-12">
        <div class="row">
            <input type="hidden" name="stock_type" id="stock_type" value="2">
            <div class="col-md-7 form-group">
                <label for="job_issue_id">Foundry Inward No.</label>
                <select id="job_issue_id" name="job_issue_id" class="form-control single-select req inwardData">
                    <option value="">Select Inward No.</option>
                    <?php
                        if(!empty($inwardData)): $i=1;
                            foreach($inwardData as $row):
                                echo '<option value="'.$row->id.'" data-batch_no="'.$row->batch_no.'" data-issue_qty="'.$row->issue_qty.'" data-fi_id="'.$row->fi_id.'" >'.$i++.'. Inward No : '.$row->trans_number.' | M. Outward No : '.$row->m_outward_no.' | Batch No : '.$row->batch_no.' | Issue Qty : '.$row->issue_qty.'</option>';
                            endforeach;
                        endif;
                    ?>
                </select>
                <input type="hidden" id="fi_id" name="fi_id" value="">
            </div>
            <div class="col-md-3 form-group">
                <label for="batch_no">Batch No.</label>
                <input type="text" id="batch_no" name="batch_no" class="form-control req" value="" readOnly />
            </div>
            <div class="col-md-2 form-group">
                <label for="qty">Qty.</label>
                <input type="text" name="qty" id="qty" class="form-control floatOnly req inwardQty" placeholder="Enter Quantity" value="0" min="0" />
                <div class="error qty"></div>
            </div>
            <!-- <div class="col-md-2 form-group">
                <label>&nbsp;</label>
                <button type="button" class="btn btn-primary waves-effect waves-light btn-block" onclick="saveInwardMaterialReturn();"><i class="fa fa-check"></i> Save</button>
            </div> -->
        </div>
    </div>
</form>