<div class="row">
    <div class="col-12">
        <?php
            $smplingQty = ($approvalData->sampling_qty > 0) ? $approvalData->sampling_qty : 5;
            $party_code = (!empty($approvalData->party_code) ? "[".$approvalData->party_code."] " : "");
            $drg_no = (!empty($approvalData->drawing_no) ? $approvalData->drawing_no : "");
            $part_no = (!empty($approvalData->part_no) ? $approvalData->part_no : "");
    		$drg_part = ((!empty($drg_no) && !empty($part_no)) ? "/" : "");
        ?>
        <table class="table item-list-bb">
            <tr class="text-left">
                <th style="width:15%" class="bg-light">Cust Code</th>
                <td style="width:25%"><?=(!empty($approvalData->party_name) ? $party_code.$approvalData->party_name : "")?></td>    
                <th style="width:15%" class="bg-light">Drg No./Part No.</th>
                <td style="width:15%"><?=$drg_no.$drg_part.$part_no?></td>
                <th style="width:15%" class="bg-light">MRC No.</th>
                <td style="width:15%"><?=(!empty($approvalData->job_number) ? $approvalData->job_number : "")?></td>
            </tr>
            <tr class="text-left">
                <th class="bg-light">Die No.</th>
                <td><?=(!empty($approvalData->product_code) ? "[".$approvalData->product_code."] ".$approvalData->product_name : "")?></td>
				<th class="bg-light">PIR Date</th>
				<td></td>
				<th class="bg-light">PIR No</th>
				<td></td>
            </tr>
            <tr class="text-left">
                <th class="bg-light">Job Qty.</th>
                <td><?=(!empty($approvalData->job_qty) ? floatval($approvalData->job_qty) : "")?></td>
                <th class="bg-light">Metal</th>
                <td><?=(!empty($approvalData->material_grade) ? $approvalData->material_grade : "")?></td>
                <th class="bg-light">Pattern No.</th>
                <td></td>
            </tr>
            <tr class="text-left">
                <th class="bg-light">Machine No.</th>
                <td></td>
                <th class="bg-light">PO No.</th>
                <td><?=(!empty($approvalData->po_no) ? $approvalData->po_no : "")?></td>
                <th class="bg-light">Setup No.</th>
                <td><?=(!empty($approvalData->in_process_name) ? $approvalData->in_process_name : "")?></td>
            </tr>
			<tr class="text-left">	
                <th class="bg-light">PO Line</th>
                <td><?=(!empty($approvalData->po_line) ? $approvalData->po_line : "")?></td>	
                <th class="bg-light">Description</th>
                <td colspan="3"></td>		
			</tr>
        </table>

        <table class="table item-list-bb" style="margin-top:4px;">
			<thead>
				<tr class="bg-light">
					<th rowspan="2" style="width:5%">Sr. No.</th>
					<th rowspan="2" style="width:10%">Operation No</th>
					<th rowspan="2" style="width:10%">Product Characteristic</th>
					<th colspan="2">Product Specification / Tolerance</th>
					<th rowspan="2" style="width:10%">Evaluation / Measurement Technique</th>
					<th rowspan="2" style="width:5%">Size</th>
					<th rowspan="2" style="width:5%">Freq.</th>
					<th colspan="<?= floatval($smplingQty) ?>">Observation</th>
				</tr>
				<tr class="bg-light">
					<th style="width:5%">Min</th>
					<th style="width:5%">Max</th>
					<?php
					$reportTime = !empty($approvalData->result)?explode(',',$approvalData->result):[];
					for ($i = 0; $i < $smplingQty; $i++) {
						echo '<th>' . ($i+1) . '</th>';
					}
					?>
				</tr>
			</thead>
			<tbody>
				<?php
				$i = 1;
				foreach ($paramData as $param) :
                    $char_class=''; if(!empty($param->char_class)){ $char_class='<img src="' . base_url('assets/images/symbols/'.$param->char_class.'.png') . '" style="width:20px;display:inline-block;vertical-align:middle;" />'; }
                    $other_req = (!empty($param->other_req) ? $param->other_req : '');
				?>
                    <tr>
                        <td><?= $i ?></td>
                        <td><?=$param->process_no.' '.$char_class?></td>
                        <td><?= $param->product_param.' '.(($param->requirement == 4) ? $other_req : '')?></td>
                        <td><?= (($param->requirement == 1 || $param->requirement == 2) ? $param->min_req : '') ?></td>
                        <td><?= (($param->requirement == 1 || $param->requirement == 3) ? $param->max_req : '') ?></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <?php
                        for ($j = 0; $j < $smplingQty; $j++) {
                        ?><td></td>
                        <?php
                        }
                        ?>
                    </tr>
				<?php
                    $i++;
				endforeach;
                $blankRows = 0;
				if(count($paramData) >= 13){
					$blankRows = 26 - count($paramData);
				}else{
					$blankRows = 13 - count($paramData);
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
						<td></td>
						<td></td>
					</tr>';
				}
				?>
			</tbody>
		</table>
    </div>
</div>