<form id="iprQcReport">
    <div class="col-md-12">
        <div class="row">
            <input type="hidden" name="job_card_id" id="job_card_id" value="<?= $approvalData->job_card_id ?>">
            <input type="hidden" name="job_approval_id" id="job_approval_id" value="<?= $approvalData->id ?>">
            <input type="hidden" name="process_id" id="process_id" value="<?= $approvalData->in_process_id ?>" />
            <input type="hidden" name="item_id" id="item_id" value="<?= $approvalData->product_id ?>">
            <input type="hidden" name="id" id="id" value="">
            
            
            <div class="col-md-4 form-group">
                <label for="inspected_at">Inspector</label>
                <input type="datetime-local" name="inspected_at" id="inspected_at" class="form-control req" value="<?=date("Y-m-d\TH:i")?>">
            </div>
            <div class="col-md-4 form-group">
                <label for="inspected_by">Inspector</label>
                <select name="inspected_by" id="inspected_by" class="form-control single-select req">
                    <option value="">Select Inspector</option>
                    <?php
                    if (!empty($inspectorList)) {
                        foreach ($inspectorList as $row) {
                    ?>
                            <option value="<?= $row->id ?>"><?= $row->emp_name ?></option>
                    <?php
                        }
                    }
                    ?>
                </select>
                <div class="error inspected_by"></div>
            </div>
            <div class="col-md-4 form-group">
                <label for="machine_id">Machine</label>
                <select name="machine_id" id="machine_id" class="form-control single-select req">
                    <option value="">Select Machine</option>
                    <?php
                    if (!empty($machineList)) {
                        foreach ($machineList as $row) { ?>
                            <option value="<?= $row->id ?>" ><?= (!empty($row->item_code) ? '[' . $row->item_code . '] ' : '') . $row->item_name ?></option>
                    <?php
                        }
                    } ?>
                    <option value="0">NA</option>
                </select>
                <div class="error machine_id"></div>
            </div>
            <div class="col-md-2 form-group">
                <label for="lot_qty">Lot Qty.</label>
                <input type="text" name="lot_qty" id="lot_qty" class="form-control floatOnly req" value="">
            </div>
            <div class="col-md-2 form-group">
                <label for="qc_qty">Qc Qty.</label>
                <input type="text" name="qc_qty" id="qc_qty" class="form-control floatOnly req" value="">
            </div>
            <div class="col-md-8 form-group">
                <label for="remark">Remark</label>
                <div class="input-group">
                    <input type="text" name="remark" id="remark" class="form-control" >
                    <div class="input-append">
                        <?php $disabled = ($approvalData->status == 0 || $approvalData->status == 1) ? '' : 'disabled'; ?>
                        <button type="button" class="btn btn-success " <?= $disabled ?> id="setupSaveBtn" onclick="saveIprQc('iprQcReport','saveIprQc')"><i class="fa fa-check"></i> Save</button>
                    </div>
                </div>
            </div>
           
        </div>
    </div>
</form>
<div class="row">
    <div class="col-md-12">
        <h5>Qc Data : </h5>
        <table class="table jpExcelTable " id="iptTable">
            <thead class="thead-info">
                <tr>
                    <th>#</th>
                    <th>Inspected At</th>
                    <th>Inspected By</th>
                    <th>Machine</th>
                    <th>Lot Qty</th>
                    <th>Qc Qty</th>
                    <th>Remark</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="iprTbody">
                <?= (!empty($htmlData)) ? $htmlData : '' ?>
            </tbody>
        </table>
    </div>

</div>