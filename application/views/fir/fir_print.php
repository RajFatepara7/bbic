<form id="firLotForm">
    <div class="row">
        <!-- Column -->
        <table class="table table-bordered-dark item-list-bb text-left" style="margin-top:2px;">
            <tr>
                <th style="width:16%;" class="bg-light">Part Description</th>
                <td style="width:25%;"><?= !empty($dataRow->full_name) ? $dataRow->full_name : '' ?></td>
                
                <th style="width:10%;" class="bg-light">Part Code</th>
                <td style="width:19%;"><?= !empty($dataRow->item_code) ? $dataRow->item_code : '' ?></td>
                
                <th style="width:10%;" class="bg-light">Part No.</th>
                <td style="width:20%;"><?= !empty($dataRow->part_no) ? $dataRow->part_no : '' ?></td>
            </tr>
            <tr>
                <th style="width:16%;" class="bg-light">Jobcard No </th>
                <td style="width:25%;"><?= !empty($dataRow->job_number) ? $dataRow->job_number : '' ?></td>
                
                <th style="width:10%;" class="bg-light">FIR No.</th>
                <td style="width:19%;"><?= !empty($dataRow->fir_number) ? $dataRow->fir_number : '' ?></td>
                
                <th style="width:10%;" class="bg-light">FIR Date</th>
                <td style="width:20%;"><?= !empty($dataRow->fir_date) ? formatDate($dataRow->fir_date) : '' ?></td>
            </tr>
            <tr>
                <th style="width:16%;" class="bg-light">Latest Rev. Change Level</th>
                <td style="width:25%;"><?= !empty($pdiData->rev_no) ? $pdiData->rev_no : '' ?></td>
                
                <th style="width:10%;" class="bg-light">Lot No.</th>
                <td style="width:19%;"><?= !empty($dataRow->fir_no) ? $dataRow->fir_no : '' ?></td>
                
                <th style="width:10%;" class="bg-light">FIR Qty.</th>
                <td style="width:20%;"><?= floatval(!empty($dataRow->qty) ? $dataRow->qty : '') ?></td>
            </tr>
        </table>
        <input type="hidden" id="id" name="id" value="<?= !empty($dataRow->id) ? $dataRow->id : '' ?>">
        <div class="col-lg-12 col-xlg-12 col-md-12">
            <div class="table-responsive">
                <table class="table table-bordered-dark item-list-bb">
                    <thead>
                        <tr class="text-center bg-light">
                            <th rowspan="2" style="width:5%;">#</th>
                            <th rowspan="2" style="width:8%;" class="text-left">Special Char.</th>
                            <th rowspan="2" style="width:12%;" class="text-left">Product Parameter</th>
                            <th rowspan="2" style="width:12%;">Product Specification</th>
                            <th rowspan="2" style="width:12%;">Instrument</th>
                            <th rowspan="2" style="width:7%;">Sample Freq.</th>
                            <th colspan="5">Observation</th>
                        </tr>
                        <tr class="text-center bg-light">
                            <th style="width:8%;">OK</th>
                            <th style="width:8%;">Under Deviation</th>
                            <th style="width:8%;">Rejection</th>
                            <th style="width:8%;">Rework</th>
                            <th style="width:12%;">Inspected By</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($firDimensionData)) :
                            $i = 1; $totalMcRejQty =0;$totalRMRejQty =0;$totalUDQkQty =0;
                            foreach ($firDimensionData as $row) :
                                $diamention = '';
                                if ($row->requirement == 1) { $diamention = $row->min_req . '/' .  $row->max_req; }
                                if ($row->requirement == 2) {  $diamention = $row->min_req . ' ' .  $row->other_req;  }
                                if ($row->requirement == 3) { $diamention = $row->max_req . ' ' .  $row->other_req;  }
                                if ($row->requirement == 4) { $diamention = $row->other_req;  }
                                $totalUDQkQty +=$row->ud_ok_qty;
                        ?>
                                <tr class="text-center">
                                    <td><?= $i ?></td>
                                    <td class="text-left"><?php if (!empty($row->char_class)) { ?><img style="width:25px;display:inline-block;vertical-align:middle;" src="<?= base_url('assets/images/symbols/' . $row->char_class . '.png') ?>"><?php } ?></td>
                                    <td><?= $row->product_param ?></td>
                                    <td><?= $diamention ?></td>
                                    <td><?= $row->fir_measur_tech ?></td>
                                    <td><?= $row->fir_freq_text ?></td>
                                    <td><?= !empty($row->ok_qty) ? floatval($row->ok_qty) : '' ?> </td>
                                    <td><?= !empty($row->ud_ok_qty) ? floatval($row->ud_ok_qty) : '' ?></td>
                                    <td><?= !empty($row->rej_qty) ? floatval($row->rej_qty) : '' ?></td>
                                    <td><?= !empty($row->rw_qty) ? floatval($row->rw_qty) : '' ?></td>
                                    <td><?= !empty($row->emp_name) ? $row->emp_name : '' ?> </td>
                                </tr>

                            <?php $i++;
                            endforeach;
                        else : ?>
                            <tr>
                                <td colspan="12" class="text-center">No data available in table </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3"><img style="width:25px;display:inline-block;vertical-align:middle;" src="<?= base_url('assets/images/symbols/critical.png') ?>"> <span style="">Critical Characteristic </span> </td>
                            <td><img style="width:25px;display:inline-block;vertical-align:middle;" src="<?= base_url('assets/images/symbols/major.png') ?>"> <span style="">Major </span></td>
                            <td><img style="width:25px;display:inline-block;vertical-align:middle;" src="<?= base_url('assets/images/symbols/minor.png') ?>"> <span style="">Minor</span></td>
                            <th class="text-left"> Total </th>
                            <th><?= (!empty(floatval($dataRow->total_ok_qty))) ? floatval($dataRow->total_ok_qty) : 0 ?></th>
                            <th><?= (!empty(floatval($totalUDQkQty))) ? floatval($totalUDQkQty) : 0 ?></th>
                            <th><?= (!empty(floatval($dataRow->total_rej_qty))) ? floatval($dataRow->total_rej_qty) : 0 ?></th>
                            <th><?= (!empty(floatval($dataRow->total_rw_qty))) ? floatval($dataRow->total_rw_qty) : 0 ?></th>
                            <th></th>
                        </tr>
                        <tr>
							<td colspan="8"><b>Comment : </b><?= !empty($dataRow->remark) ? $dataRow->remark : '' ?></td>
							<td colspan="3" class="text-left"><b>Verified By</b></td>
						</tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</form>