<table class="table" style="border-radius:0px;box-shadow: 1px 2px 2px 0 rgb(0 0 0 / 70%);left:0;top:0px;position:absolute;">
    <tbody>
        <tr class="in_process_id">
            <th class="text-center text-white" style="background:#aeaeae;padding:0.25rem 0.5rem;border-top-left-radius:0px;border-bottom-left-radius:0px;border:0px;">Job No.</th>
            <th class="text-left" style="background:#f3f2f2;padding:0.25rem 0.5rem;">
                <?= (!empty($jobData->job_number)) ? $jobData->job_number : "" ?>
            </th>
            <th class="text-center text-white" style="background:#aeaeae;padding:0.25rem 0.5rem;">Product</th>
            <th class="text-left" style="background:#f3f2f2;padding:0.25rem 0.5rem;">
                <?= (!empty($jobData->product_code)) ? $jobData->product_code : "" ?>
            </th>
          
        </tr>
    </tbody>
</table>
<form style="padding-top:35px;">
    <!-- Comman Hidden Field -->
    <div class="col-md-12">
        <input type="hidden" id="entry_type" name="entry_type" value="4">
        <input type="hidden" id="trans_type" name="trans_type" value="">
        <input type="hidden" id="job_card_id" name="job_card_id" value="<?= (!empty($jobData->id)) ? $jobData->id : "" ?>">
        <input type="hidden" name="product_id" id="product_id" value="<?= (!empty($jobData->product_id)) ? $jobData->product_id : "" ?>" />
        <input type="hidden" name="cycle_time" id="cycle_time" class="form-control floatOnly" value="0">
        <input type="hidden" name="load_unload_time" id="load_unload_time" class="form-control floatOnly" value="0">
    </div>
    <div class="col-md-12">
        <div class="row">
            <div class=" col-md-3 form-group">
                <label for="entry_date">Receive Date</label>
                <input type="date" name="entry_date" id="entry_date" class="form-control" value="<?= $maxDate ?>" min="<?= $startYearDate ?>" max="<?= $maxDate ?>">
            </div>
            <div class="form-group col-md-3">
                <label for="in_challan_no">In Challan No</label>
                <input type="text" name="in_challan_no" id="in_challan_no" class="form-control">
            </div>
            <div class="col-md-12">
                <div class="error general_error col-md-12"></div>
                <div class="table-responsive">
                    <table class="table jpExcelTable">
                        <thead class="text-center" style="background:#eee;">
                            <tr>
                                <th style="width:10%">Process</th>
                                <th style="width:5%">Qty</th>
                                <th style="width:5%">Available</th>
                                <th style="width:5%">Pending</th>
                                <th style="width:5%">Ok</th>
                                <th style="width:10%">Heat No For Rej.</th>
                                <th style="width:10%">Rejection</th>
                                <th style="width:10%">Rework</th>
                                <th style="width:10%">Suspected </th>
                                <th style="width:10%">Without Process </th>
                                <th style="width:15%"> Remark</th>
                                <th style="width:5%">Action</th>
                            </tr>
                        </thead>
                        <tbody id="chTbody">
                            <?= $transData ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</form>
