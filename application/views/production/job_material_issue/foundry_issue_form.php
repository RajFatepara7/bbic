<form>
    <div class="col-md-12">
        <div class="row">
            <input type="hidden" name="id" id="id" value="" />
            <input type="hidden" name="job_card_id" id="job_card_id" value="<?=$jobData->id?>" />
            <input type="hidden" name="stock_type" id="stock_type" value="<?=$jobData->stock_type?>" />
            <input type="hidden" id="wt_pcs" name="wt_pcs" class="form-control" value="1"  />

            <div class="col-md-3 form-group">
                <label for="trans_date">Issue Date</label>
                <input type="date" name="trans_date" id="trans_date" class="form-control" min="<?=(!empty($jobData))?$jobData->job_date:$this->startYearDate?>" max="<?=date("Y-m-d")?>" value="<?=date("Y-m-d")?>">
            </div>

            <div class="col-md-9 form-group">
                <label for="remark">Remark</label>
                <input type="text" name="remark" id="remark" class="form-control" value="<?=(!empty($dataRow->remark))?$dataRow->remark:""?>">
            </div>
        </div>
        <div class="row"> 
            <div class="col-md-12">
                <div class="table-responsive">
                    <div class="error stock_error"></div>
                    <table class="table jpExcelTable">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width:5%;">#</th>
                                    <th>M. Otward No</th>
                                    <th>M.O. Date</th>
                                    <th>Item Code</th>
                                    <th>Item Description</th>
                                    <th>Material Grade</th>
                                    <th>Part No</th>
                                    <th>MC Drw. No</th>
                                    <th>Location</th>
                                    <th>Batch/Heat No.</th>	
                                    <th>PRC No</th>
                                    <th>Pattern No</th>
                                    <th>Qty.</th>
                                    <th>Stock Qty.</th>
                                    <th class="text-center" style="width:10%;">Issue Qty</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyData">
                                <?=$foundryStock?>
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
                                    <th style="width:5%;">#</th>
                                    <th>Issue Date</th>
                                    <th>Item Code</th>
                                    <th>Item Description</th>
                                    <th>Material Grade</th>
                                    <th>M Outward No</th>
                                    <th class="text-center" style="width:10%;">Issue Qty</th>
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
                                            <td><?=$row->item_code?></td>
                                            <td><?=$row->item_description?></td>
                                            <td><?=$row->material_grade?></td>
                                            <td><?=$row->m_outward_no?></td>
                                            <td><?=$row->issue_qty?></td>
                                        </tr>
                                        <?php
                                    }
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
