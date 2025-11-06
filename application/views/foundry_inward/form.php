<?php $this->load->view('includes/header'); ?>

<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header text-center">
                        <h4><u>Foundry Inward</u></h4>
                    </div>
                    <div class="card-body">
                        <form autocomplete="off" id="saveInward">
                            <div class="col-md-12">
								<input type="hidden" name="trans_prefix" value="<?=(!empty($dataRow[0]->trans_prefix))?$dataRow[0]->trans_prefix:$trans_prefix?>" />
								<input type="hidden" name="trans_no" class="form-control req" value="<?=(!empty($dataRow[0]->trans_no))?$dataRow[0]->trans_no:$nextNo?>"  />

								<div class="row">
									<div class="col-md-3 form-group">
										<label for="trans_number">Inward No.</label>
										<input type="text" name="trans_number" class="form-control req" value="<?=(!empty($dataRow[0]->trans_number))?$dataRow[0]->trans_number:$trans_prefix.sprintf("%03d",$nextNo)?>" readonly />
									</div>
									<div class="col-md-3">
                                        <label for="entry_method">Entry Type</label>
                                        <select name="entry_method" id="entry_method" class="form-control   req" >
                                            <option value="1">Manual</option>
                                            <option value="2">Excel</option>
                                        </select>   
                                    </div>
                                    <div class="col-md-6 form-group uploadExcelDiv">
										<label for="fi_excel">Upload Excel</label>
										<div class="input-group">
											<input type="file" class="form-control-file" name="fi_excel" id="fi_excel" accept=".xlsx, .xls" style="width:80%;">
											<div class="input-group-append">
												<button class="btn btn-outline-secondary" onclick="readButton();" type="button">Read Excel</button>
											</div>
										</div>
									</div>
									
								</div>
							</div>
							<hr>
							<div class="col-md-12 orderItemForm " >
                                <div class="row form-group">
                                    <input type="hidden" name="trans_id" id="trans_id" value="" />
                                    <input type="hidden" name="item_name" id="item_name" value="" />
                                    <input type="hidden" name="item_code" id="item_code" value="" />
                                    <input type="hidden" name="row_index" id="row_index" value="" />
                    
									<div class="col-md-2 form-group">
										<label for="m_outward_no">M. Otward No</label>
										<input type="text" class="form-control" id="m_outward_no" name="m_outward_no">
									</div>
									<div class="col-md-2 form-group">
										<label for="mo_date">M.O. Date</label>
										<input type="date" class="form-control numericOnly" id="mo_date" name="mo_date" value="<?=date("Y-m-d")?>">
									</div>
                                    <div class="col-md-2 form-group">
                                        <label for="item_id">Item Code</label>
										<div for="item_id1" class="float-right">
											<span class="dropdown float-right">
												<a class="addNewMaster text-primary font-bold waves-effect waves-dark" href="javascript:void(0)" data-button="both" data-modal_id="modal-xl" data-function="addItem/3" data-controller="items" data-class_name="itemOptions" data-form_title="Add Raw Material">+ Raw Material</a>
											</span>
										</div>
                                        <select name="item_id" id="item_id" class="form-control single-select itemOptions req">
                                            <option value="">Select Item Code</option>
											<?php
											if(!empty($itemList)){
												foreach($itemList as $row){
													?>
													<option value="<?=$row->id?>" data-row='<?=json_encode($row)?>'><?=$row->item_code?></option>
													<?php
												}
											}
											?>
                                        </select>
                                        <div class="error item_id"></div>
                                    </div>
									<div class="col-md-3 form-group">
										<label for="item_description">Item Name</label>
										<input type="text" id="item_description" name="item_description" class="form-control" value="">
									</div>
									<div class="col-md-3 form-group">
										<label for="material_grade">Material Grade</label>
										<div for="mtGrade_id1" class="float-right">
											<span class="dropdown float-right">
												<a class="addNewMaster text-primary font-bold waves-effect waves-dark" href="javascript:void(0)" data-button="both" data-modal_id="modal-md" data-function="addMaterialGrade" data-controller="materialGrade" data-class_name="mtGradeOptions" data-form_title="Add Material Grade">+ Material Grade</a>
											</span>
										</div>
										<select id="material_grade" name="material_grade" class="form-control single-select mtGradeOptions">
											<option value="">Select Material Grade</option>
											<?php												
												foreach($materialGrades as $row):
													?>
													<option value="<?=$row->material_grade?>" data-row='<?=json_encode($row)?>'><?=$row->material_grade?></option>
													<?php		
												endforeach;
											?>
										</select>
									</div>
									<div class="col-md-2 form-group">
										<label for="party_code">Party Code</label>
										<input type="text" class="form-control" id="party_code" name="party_code">
									</div>
									<div class="col-md-2 form-group">
										<label for="part_no">Part No</label>
										<input type="text" class="form-control" id="part_no" name="part_no">
									</div>
									
									<div class="col-md-2 form-group">
										<label for="pattern_no">Pattern No</label>
										<input type="text" class="form-control" id="pattern_no" name="pattern_no">
									</div>
									
									<div class="col-md-2 form-group">
										<label for="po_no">PO No</label>
										<input type="text" class="form-control" id="po_no" name="po_no">
									</div>
									<div class="col-md-2 form-group">
										<label for="po_line">PO Line</label>
										<input type="text" class="form-control" id="po_line" name="po_line">
									</div>
									<div class="col-md-2 form-group">
										<label for="po_qty">PO Qty</label>
										<input type="text" class="form-control floatOnly" id="po_qty" name="po_qty">
									</div>
									<div class="col-md-2 form-group">
										<label for="prc_no">PRC No</label>
										<input type="text" class="form-control" id="prc_no" name="prc_no">
									</div>
									
									<div class="col-md-2">
										<label for="mc_drw_no">MC Drw. No</label>
										<input type="text" name="mc_drw_no" id="mc_drw_no" class="form-control" value="" />
									</div>
									<div class="col-md-2">
										<label for="oa_no">OA No</label>
										<input type="text" name="oa_no" id="oa_no" class="form-control" value="" />
									</div>
									<div class="col-md-2 form-group">
										<label for="location_id">Location</label>
										<select name="location_id" id="location_id" class="form-control single-select req">
											<option value="">Select Location</option>
											<?php
											if(!empty($locationData)):
												foreach($locationData as $key=>$option): ?>
													<optgroup label="<?= $key; ?>">
													<?php foreach($option as $val):
															$selected = ($val->id == $this->GIR_STORE->id)?'selected':''
														?>

															<option value="<?= $val->id; ?>" <?=$selected?> data-location_name = "<?='['.$val->store_name.']'.$val->location?>"><?= $val->location; ?></option>
														<?php endforeach; ?>
													</optgroup>
											<?php   endforeach; 
											endif;
											?>
										</select>
										<input type="hidden" name="location_name" id="location_name" value="<?='['.$this->GIR_STORE->store_name.']'.$this->GIR_STORE->location?>" />
									</div>
									<div class="col-md-2">
										<label for="batch_no">Batch/Heat No.</label>
										<input type="text" name="batch_no" id="batch_no" class="form-control" value="" />
									</div>
									<div class="col-md-2 form-group">
										<label for="qty">Quantity</label>
										<input type="text" name="qty" id="qty" class="form-control floatOnly req" value="0">
									</div>
									<div class="col-md-2 form-group">
										<label for="wt_pcs">Wt/Pc</label>
										<input type="text" class="form-control floatOnly" id="wt_pcs" name="wt_pcs">
									</div>
									<div class="col-md-2 form-group">
										<label for="del_date">Delivery Date</label>
										<input type="date" class="form-control" id="del_date" name="del_date" value="<?=date("Y-m-d")?>">
									</div>
									<div class="col-md-8 form-group">
										<label for="item_remark">Spl Note</label>
										<div class="input-group">
											<input type="text" name="item_remark" id="item_remark" class="form-control mr-2">
											<button type="button" class="btn btn-outline-success waves-effect float-right saveItem"><i class="fa fa-plus"></i> Add Item</button>
										</div>
									</div>
									
                                </div>
                            </div>
							<div class="col-md-12 row">
                                <div class="col-md-6"><h4>Item Details : </h4></div>
                                
                            </div>
							<div class="col-md-12 mt-3">
								<div class="row form-group">
									<div class="error general_error"></div>
									<div class="table-responsive ">
										<table id="inwardItems" class="table jpExcelTable table-bordered">
											<thead class="thead-info">
												<tr>
													<th style="width:5%;">#</th>
													<th>M. Otward No</th>
													<th>M.O. Date</th>
													<th>Item Name</th>
													<th>Part No</th>
													<th>Metal</th>
													<th>Qty.</th>
													<th>Location</th>
													<th>Batch/Heat No.</th>	
													<th>MC Drw. No</th>
													<th>OA No</th>
													<th>PO No</th>
													<th>PO Line</th>
													<th>PO Qty</th>
													<th>PRC No</th>
													<th>Pattern No</th>
													<th>Remarks</th>
													<th class="text-center" style="width:10%;">Action</th>
												</tr>
											</thead>
											<tbody id="tempItem" class="temp_item">
												
											</tbody>
										</table>
									</div>
								</div>
							</div>
                        </form>
                    </div>
                    <div class="card-footer">
                        <div class="col-md-12">
                            <button type="button" class="btn waves-effect waves-light btn-outline-success float-right save-form" onclick="saveInward('saveInward');" ><i class="fa fa-check"></i> Save</button>
                            <a href="<?=base_url($headData->controller)?>" class="btn waves-effect waves-light btn-outline-secondary float-right save-form" style="margin-right:10px;"><i class="fa fa-times"></i> Cancel</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>        
    </div>
</div>


<?php $this->load->view('includes/footer'); ?>
<script src="<?php echo base_url();?>assets/js/custom/foundry_inward.js?v=<?=time()?>"></script>
<script src="<?php echo base_url();?>assets/js/custom/master-form.js?v=<?=time()?>"></script>
<script src="<?php echo base_url(); ?>assets/js/xlsx.full.min.js?v=<?=time()?>"></script>
<?php
	if(!empty($dataRow)):
		foreach($dataRow as $row):
			$row->trans_id = $row->id;
			$row->row_index = '';
		
			echo '<script>AddRow('.json_encode($row).');</script>';
		endforeach;
	endif;
?>
