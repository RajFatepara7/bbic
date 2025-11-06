<form>
    <div class="col-md-12">
        <div class="row">
            <input type="hidden" name="id" id="id" value="" />
            <input type="hidden" name="job_card_id" id="job_card_id" value="<?=$jobData->id?>" />
            <input type="hidden" name="stock_type" id="stock_type" value="<?=$jobData->stock_type?>" />

            <div class="col-md-4 form-group">
                <label for="trans_date">Issue Date</label>
                <input type="date" name="trans_date" id="trans_date" class="form-control" min="<?=(!empty($jobData))?$jobData->job_date:$this->startYearDate?>" max="<?=date("Y-m-d")?>" value="<?=date("Y-m-d")?>">
            </div>

            <div class="col-md-6 form-group">
                <label for="rm_item_id">Issue Item Name</label>
                <select name="rm_item_id" id="rm_item_id" class="form-control single-select req">
                    <option value="">Select Item Name</option>
                    <?php                    
                        foreach($itemBomData as $row):
                            $selected = (!empty($jobBomData) && $jobBomData->ref_item_id == $row->ref_item_id)?'':'';
                            $disabled = (!empty($jobBomData) && $jobBomData->ref_item_id != $row->ref_item_id)?'disabled':'';
                            ?>
                            <option value="<?=$row->ref_item_id?>" data-wt_pcs="<?=$row->qty?>" <?=$disabled?> <?=$selected?>> <?=$row->item_name?></option>
                            <?php                  
                        endforeach;
                    ?>
                </select>                
            </div>
            <div class="col-md-2 form-group">
                <label for="wt_pcs">Wt/Pcs</label>
                <input type="text" id="wt_pcs" name="wt_pcs" class="form-control" value="" readonly />
            </div>
            <div class="col-md-12 form-group">
                <label for="remark">Remark</label>
                <input type="text" name="remark" id="remark" class="form-control" value="<?=(!empty($dataRow->remark))?$dataRow->remark:""?>">
            </div>
        </div>
        <div class="row"> 
            <div class="col-md-12">
            <div class="table-responsive">
                <div class="error stock_error"></div>
                <table class="table jpExcelTable ">
                        <thead class="bg-light">
                            <tr>
                                <th></th>
                                <th>Location</th>
                                <th>Store</th>
                                <th>Batch</th>
                                <th>Stock</th>
                                <th>Issue Qty</th>
                            </tr>
                        </thead>
                        <tbody id="tbodyData">
                            <tr>
                                <th colspan="6">No data available.</th>
                            </tr>
                        </tbody>
                </table>
            </div>
            </div>
           
        </div>

        <div class="row"> 
            <div class="col-md-12">
                <h5>Material Issue Detail</h5>
                <div class="table-responsive">
                    <table class="table  jpExcelTable">
                            <thead class="bg-light">
                                <tr>
                                <tr>
                                    <th style="width:5%;">#</th>
                                    <th>Issue Date</th>
                                    <th>Item Code</th>
                                    <th class="text-center" style="width:10%;">Issue Qty</th>
                                </tr>
                                </tr>
                            </thead>
                            <tbody >
                                <?php
                                if(!empty($issueData)){
                                    $i=1;
                                    foreach($issueData as $row){
                                        ?>
                                        <tr>
                                            <td><?=$i++?></td>
                                            <td><?=formatDate($row->trans_date)?></td>
                                            <td><?=$row->full_name?></td>
                                            <td><?=$row->issue_qty?></td>
                                        </tr>
                                        <?php
                                    }
                                }else{
                                    ?>
                                    <tr>
                                        <th colspan="4">No data available.</th>
                                    </tr>
                                    <?php
                                }
                                ?>
                            </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</form>
<script>
$(document).ready(function(){
	$('.model-select2').select2({
		dropdownParent: $('.model-select2').parent()
	});

    
});
</script>