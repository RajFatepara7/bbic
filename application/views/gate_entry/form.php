<?php $this->load->view('includes/header'); ?>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header text-center">
                        <h4><u>Gate Entry Register</u></h4>
                    </div>
                    <div class="card-body">
                        <form autocomplete="off" id="saveGateEntry">
                            <div class="col-md-12">
                                <div class="row">
                                    <input type="hidden" name="is_edit" value="<?=(!empty($is_edit))?$is_edit:0?>">
                                    <div class="col-md-3 form-group">
                                        <label for="trans_no">GE No.</label>
                                        <div class="input-group">
                                            <input type="text" name="trans_prefix" id="trans_prefix" class="form-control" value="<?=(!empty($dataRow->trans_prefix))?$dataRow->trans_prefix:$trans_prefix?>" readonly>
                                            <input type="text" name="trans_no" id="trans_no" class="form-control" value="<?=(!empty($dataRow->trans_no))?$dataRow->trans_no:$next_no?>" readonly>
                                        </div>
                                    </div>

                                    <div class="col-md-3 form-group">
                                        <label for="trans_date">GE Date</label>
                                        <input type="datetime-local" name="trans_date" id="trans_date" class="form-control" value="<?=(!empty($dataRow->trans_date))?$dataRow->trans_date:date("Y-m-d H:i:s")?>">
                                    </div>

                                    <div class="col-md-3 form-group">
                                        <label for="driver_name">Driver Name</label>
                                        <input type="text" name="driver_name" id="driver_name" class="form-control req" value="<?=(!empty($dataRow->driver_name))?$dataRow->driver_name:""?>">
                                    </div>

                                    <div class="col-md-3 form-group">
                                        <label for="driver_name">Driver Contact No.</label>
                                        <input type="text" name="driver_contact" id="driver_contact" class="form-control numericOnly req" value="<?=(!empty($dataRow->driver_contact))?$dataRow->driver_contact:""?>">
                                    </div>

                                    <div class="col-md-4 form-group">
                                        <label for="transporter">Transport Name</label>
                                        <select name="transporter" id="transporter" class="form-control single-select">
                                            <option value="">Select Transport Name</option>
                                            <?php
                                                foreach($transportList as $row):
                                                    $selected = (!empty($dataRow->transporter) && $dataRow->transporter == $row->id)?"selected":"";
                                                    echo '<option value="'.$row->id.'" '.$selected.'>'.$row->transport_name.'</option>';
                                                endforeach;
                                            ?>
                                        </select>
                                    </div>

                                    <div class="col-md-4 form-group">
                                        <label for="vehicle_type">Vehicle Type</label>
                                        <select name="vehicle_type" id="vehicle_type" class="form-control single-select req">
                                            <option value="">Select Transport Name</option>
                                            <?php
                                                foreach($vehicleTypeList as $row):
                                                    $selected = (!empty($dataRow->vehicle_type) && $dataRow->vehicle_type == $row->id)?"selected":"";
                                                    echo '<option value="'.$row->id.'" '.$selected.'>'.$row->vehicle_type.'</option>';
                                                endforeach;
                                            ?>
                                        </select>
                                    </div>

                                    <div class="col-md-4 form-group">
                                        <label for="vehicle_no">Vehicle No.</label>
                                        <input type="text" name="vehicle_no" id="vehicle_no" class="form-control req" value="<?=(!empty($dataRow->vehicle_no))?$dataRow->vehicle_no:""?>">
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-md-6"><h4>Item Details</h4></div>
                                    <div class="col-md-6">
                                        <button type="button" class="btn btn-outline-success waves-light waves-effect float-right addItem"><i class="fa fa-plus"></i> Add</button>
                                    </div>
                                    <div class="table-responsive mt-2">
                                        <div class="error items"></div>
                                        <table id="geItems" class="table table-bordered">
                                            <thead class="thead-info">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Party Name</th>
                                                    <th>Item Name</th>
                                                    <th>Inv No.</th>
                                                    <th>Inv Date</th>
                                                    <th>CH. No.</th>
                                                    <th>CH. Date</th>
                                                    <th>Qty</th>
                                                    <th>LR</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tempItem">
                                                <tr id="noData">
													<td colspan="10" class="text-center">No data available in table</td>
												</tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer">
                        <div class="col-md-12">
                            <button type="button" class="btn waves-effect waves-light btn-outline-success float-right save-form" onclick="save('saveGateEntry');" ><i class="fa fa-check"></i> Save</button>
                            <a href="<?=base_url($headData->controller)?>" class="btn waves-effect waves-light btn-outline-secondary float-right save-form" style="margin-right:10px;"><i class="fa fa-times"></i> Cancel</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>        
    </div>
</div>

<div class="modal fade" id="itemModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel1" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" role="document">
        <div class="modal-content animated slideDown">
            <div class="modal-header">
                <h4 class="modal-title">Add or Update Item</h4>
                <button type="button" class="close btn-close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <form id="geItemForm">
                    <div class="col-md-12">
                        <div class="row form-group">
                            <input type="hidden" name="row_index" id="row_index" value="">
                            <input type="hidden" name="trans_id" id="trans_id" value="">
                            <input type="hidden" name="item_name" id="item_name">
                            <div class="col-md-12 form-group">
                                <label for="party_id">Party Name</label>
                                <select name="party_id" id="party_id" class="form-control single-select req">
                                    <option value="">Select Party Name</option>
                                    <?php
                                        foreach($partyList as $row):
                                            echo '<option value="'.$row->id.'">'.$row->party_name.'</option>';
                                        endforeach;
                                    ?>
                                </select>
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="inv_no">Invoice No.</label>
                                <input type="text" name="inv_no" id="inv_no" class="form-control req text-uppercase" value="">
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="inv_date">Invoice Date</label>
                                <input type="date" name="inv_date" id="inv_date" class="form-control req" value="" >
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="doc_no">Challan No.</label>
                                <input type="text" name="doc_no" id="doc_no" class="form-control req text-uppercase" value="">
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="doc_date">Challan Date</label>
                                <input type="date" name="doc_date" id="doc_date" class="form-control req" value="">
                            </div>
                            
                            <div class="col-md-12 form-group">
                                <label for="item_id">Item Name</label>
                                <select name="item_id" id="item_id" class="form-control large-select2 req" data-item_type="" data-category_id="" data-family_id="" autocomplete="off" data-default_id="<?= (!empty($dataRow->item_id)) ? $dataRow->item_id : "" ?>" data-default_text="<?= (!empty($dataRow->full_name)) ? $dataRow->full_name : "" ?>" data-url="items/getDynamicItemList">
									<option value="">Select Item</option>
								</select>
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="qty">Qty</label>
                                <input type="text" name="qty" id="qty" class="form-control floatOnly req" value="">
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="lr">LR</label>
                                <input type="text" name="lr" id="lr" class="form-control" value="">
                            </div>
                            <div class="col-md-12 form-group">
                                <label for="item_remark">Item Remark</label>
                                <input type="text" name="item_remark" id="item_remark" class="form-control" value="">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn waves-effect waves-light btn-outline-success saveItem btn-save" data-fn="save"><i class="fa fa-check"></i> Save</button>
                <button type="button" class="btn waves-effect waves-light btn-outline-warning saveItem btn-save-close" data-fn="save_close"><i class="fa fa-check"></i> Save & Close</button>
                <button type="button" class="btn waves-effect waves-light btn-outline-secondary btn-close" data-dismiss="modal"><i class="fa fa-times"></i> Close</button>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('includes/footer'); ?>
<script src="<?php echo base_url();?>assets/js/custom/gate-entry-form.js?v=<?=time()?>"></script>
<?php
    if(!empty($dataRow->itemData)):
        foreach($dataRow->itemData as $row):
            $row->row_index = "";
            $row->trans_id = $row->id;
            $row->inv_date = (!empty($row->inv_date))?$row->inv_date:"";
            $row->doc_date = (!empty($row->doc_date))?$row->doc_date:"";
            echo "<script>AddRow(".json_encode($row).")</script>";
        endforeach;
    endif;
?>