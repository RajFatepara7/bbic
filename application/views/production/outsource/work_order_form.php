<form>
    <input type="hidden" name="challan_id" value="<?=$challanData->id?>">
    <input type="hidden" name="vendor_id" value="<?=$challanData->vendor_id?>">
    <input type="hidden" name="challan_date" value="<?=$challanData->trans_date?>">

    <div class="row">
        <div class="col-md-12 form-group">
            <table id='outsourceTransTable' class="table table-bordered-dark ">
                <tr class="text-center">
                    <th class="text-center bg-light-grey" style="width:10%">Challan Date</th>
                    <td class="text-left"><?=formatDate($challanData->trans_date)?></td>
                    <th class="text-center bg-light-grey"  style="width:10%">Challan No</th>
                    <td class="text-left"><?=$challanData->trans_number?></td>
                    <th class="text-center bg-light-grey" style="width:10%">Vendor</th>
                    <td class="text-left"><?=$challanData->party_name?></td>
                </tr>
            </table>
        </div>
        <div class="col-md-12 form-group">
            <table id='outsourceTransTable' class="table table-bordered jpDataTable">
                <thead class="thead-info">
                    <tr class="text-center">
                        <th class="text-center" style="width:5%;">#</th>
                        <th class="text-center" style="width:30%;">Product</th>
                        <th class="text-center" style="width:10%;">Job Number</th>
                        <th class="text-center" style="width:25%;">Process</th>
                        <th  style="width:10%;">Challan Qty.</th>
                        <th  style="width:10%;">Price</th>
                        <th  style="width:10%;">HSN Code</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    if (!empty($challanTransData)) {
                        $i=1;
                        foreach ($challanTransData as $row) :
                            // if($row->price <=0 || !empty($row->hsn_code)){
                                ?>
                                <tr>
                                    <td><?= $i?></td>
                                    <td><?=$row->item_code.'  '.$row->item_name?><p><small>[Batch No : <?=$row->batch_no?>]</small></p></td>
                                    <td class="text-center"><?=$row->job_number?></td>
                                    <td><?=$row->process_name ?></td>
                                    <td class="text-center"><?=((!empty($row->qty)) ? sprintf('%0.0f', $row->qty) : '')?></td>
                                    <td class="text-center">
                                        <input type="hidden" name="ref_id[]" value="<?=$row->ref_id?>">
                                        <input type="hidden" name="ch_qty[]" value="<?=$row->qty?>">
                                        <input type="text" class="form-control floatOnly" name="price[]" value="<?=(!empty($row->price) ? $row->price : $row->rate)?>">
                                        <div class="error price<?=$i?>"></div>
                                    </td>
                                    <td class="text-center">
                                        <input type="text" class="form-control floatOnly" name="hsn_code[]" value="<?=$row->hsn_code?>">
                                        <div class="error hsn_code<?=$i?>"></div>
                                    </td>
                                </tr>
                                <?php
                                $i++;
                            // }
                        endforeach;
                    }
                ?>
                </tbody>
            </table>
           
        </div>
        
    </div>
</form>