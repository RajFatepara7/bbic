<div class="row">
    <div class="col-12">
        
        <?php
        $smplingQty = 10;
        ?>
        <table class="table item-list-bb">
            <tr class="text-left">
                <th style="width:15%" class="bg-light">Part Description</th>
                <td style="width:20%"><?=(!empty($approvalData->product_name) ? $approvalData->product_name : "")?></td>
                <th style="width:10%" class="bg-light">P.O. No.</th>
                <td style="width:15%"><?=(!empty($approvalData->po_no) ? $approvalData->po_no : "")?></td>      
                <th style="width:10%" class="bg-light">Material Spec.</th>
                <td style="width:10%"><?=(!empty($approvalData->material_grade) ? $approvalData->material_grade : "")?></td>
                <th style="width:10%" class="bg-light">Date</th>
                <td style="width:10%"></td>
            </tr>
            <tr class="text-left">
                <th class="bg-light">Drg No.</th>
                <td><?=(!empty($approvalData->drawing_no) ? $approvalData->drawing_no : "")?></td>         
                <th class="bg-light">Rev. No.</th>
                <td></td>
                <th class="bg-light">P.O. Qty.</th>
                <td><?=(!empty($approvalData->po_qty) ? floatval($approvalData->po_qty) : "")?></td>
                <th class="bg-light">PO Line</th>
                <td><?=(!empty($approvalData->po_line) ? $approvalData->po_line : "")?></td>
                
            </tr>
            <tr class="text-left">
                <th class="bg-light">FIR Number</th>
                <td><?=(!empty($approvalData->fir_number) ? $approvalData->fir_number : "")?></td>
                <th class="bg-light">Die/ Pattern No.</th>
                <td><?=(!empty($approvalData->product_code) ? $approvalData->product_code : "")?></td>
                <th class="bg-light">Inspected Qty.</th>
                <td></td>
                <th class="bg-light">Accepted Qty.</th>
                <td></td>
            </tr>
        </table>

        <table class="table item-list-bb" style="margin-top:5px;">
            <thead>
                <tr class="bg-light">
                    <th rowspan="2" style="width:5%">Balloon No.</th>
                    <th rowspan="2" style="width:15%">Drawing Dimension</th>
                    <th rowspan="2" style="width:5%">Min.</th>
                    <th rowspan="2" style="width:5%">Max.</th>
					<th colspan="<?= floatval($smplingQty) ?>">Actual Dimension</th>
                    <th rowspan="2" style="width:8%">Measuring Instrument</th>
                    <th rowspan="2" style="width:10%">Remarks</th>
                </tr>
                <tr class="bg-light">
                    <?php
                    for ($j = 0; $j < $smplingQty; $j++) {
						echo '<th style="width:6%">' . ($j+1) . '</th>';
					}
                    ?>
                </tr>
            </thead>
            <tbody>
                <?php
                if(!empty($paramData)):
                    $i=1;
                    foreach($paramData as $row):
                        $other_req = (!empty($row->other_req) ? $row->other_req : ''); $i++;
                        echo '<tr>
                            <td class="text-center">'.$row->drg_balloon_no.'</td>
                            <td>'.$row->product_param.' '.(($row->requirement == 4) ? $other_req : '').'</td>
                            <td>'.(($row->requirement == 1 || $row->requirement == 2) ? $row->min_req : '').'</td>
                            <td>'.(($row->requirement == 1 || $row->requirement == 3) ? $row->max_req : '').'</td>';
                            for ($k = 0; $k < $smplingQty; $k++) {
                                echo '<td></td>';
                            }
                        echo '<td>'.$row->fir_measur_tech.'</td>
                              <td></td>
                        </tr>';
                    endforeach;
                endif;
                $blankRows = 0;
				if(count($paramData) >= 18){
					$blankRows = 36 - count($paramData);
				}else{
					$blankRows = 18 - count($paramData);
				}
				for($j=1; $j<=$blankRows; $j++){
					echo '<tr>
						<td>&nbsp;</td>
						<td></td>
						<td></td>
						<td></td>';
						for ($k = 0; $k < $smplingQty; $k++) {
							echo '<td></td>';
						}
						echo '<td></td>
						<td></td>
					</tr>';
				}
                ?>
            </tbody>
        </table>

        <table class="table item-list-bb" style="margin-top:5px;">
            <tr>
                <th style="width:50%">Inspected By</th>
                <th style="width:50%">Approved By</th>
            </tr>
            <tr class="text-center">
                <td>&nbsp;</td>
                <td></td>
            </tr>
        </table>

    </div>
</div>