<div class="modal fade" id="returnItem" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel1" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content animated slideDown">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLabel1">Receive Item</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="col-md-12 row">
                        <input type="hidden" name="id" id="id" value="" />
                        <input type="hidden" name="ref_id" id="ref_id" value="" />

                        <div class="col-md-3 form-group">
                            <label for="return_date">Date</label>
                            <input type="date" name="return_date" id="return_date" class="form-control req" value="<?=date("Y-m-d")?>">
                        </div>

                        <div class="col-md-4 form-group">
                            <label for="challan_trans_id">Item Name</label>
                            <select name="challan_trans_id" id="challan_trans_id" class="form-control single-select req">
                                <option value="">Select</option>
                            </select>
                        </div>

                        <div class="col-md-3 form-group">
                            <label for="qty">Qty.</label>
                            <input type="number" name="qty" id="qty" class="form-control floatOnly req" value="" />
                        </div>

                        <div class="col-md-2 form-group">
                            <label for="">&nbsp;</label>
                            <button type="button" class="btn waves-effect waves-light btn-outline-success btn-block save-form" onclick="saveReceiveItem(this.form)"><i class="fa fa-check"></i> Save</button>
                        </div>
                    </div>
                </form>
                <hr>
                <div class="col-md-12">
                    <div class="table-responsive">
                        <table id="receiveItemTable" class="table table-bordered align-items-center">
                            <thead class="thead-info">
                                <tr>
                                    <th style="width:5%;">#</th>
                                    <th>Item Name</th>
                                    <th>Date</th>
                                    <th>Qty</th>
                                    <th class="text-center" style="width:10%;">Action</th>
                                </tr>
                            </thead>
                            <tbody id="receiveItemTableData">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn waves-effect waves-light btn-outline-secondary" data-dismiss="modal"><i class="fa fa-times"></i> Close</button>
            </div>
        </div>
    </div>
</div>