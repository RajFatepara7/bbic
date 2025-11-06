<div class="row">
	<div class="col-12">
		<?php
		$pramIds = explode(',', $pirData->parameter_ids);
		$smplingQty = ($pirData->sampling_qty > 0) ? $pirData->sampling_qty : 5;
		$party_code = (!empty($pirData->party_code) ? "[".$pirData->party_code."] " : "");
        $drg_no = (!empty($pirData->drawing_no) ? $pirData->drawing_no : "");
        $part_no = (!empty($pirData->part_no) ? $pirData->part_no : "");
		$drg_part = ((!empty($drg_no) && !empty($part_no)) ? "/" : "");
		?>

		<table class="table item-list-bb">
            <tr class="text-left">
                <th style="width:15%" class="bg-light">Cust Code</th>
                <td style="width:25%"><?=(!empty($pirData->party_name) ? $party_code.$pirData->party_name : "")?></td>    
                <th style="width:15%" class="bg-light">Drg No./Part No.</th>
                <td style="width:15%"><?=$drg_no.$drg_part.$part_no?></td>
                <th style="width:15%" class="bg-light">MRC No.</th>
                <td style="width:15%"><?=(!empty($pirData->job_number) ? $pirData->job_number : "")?></td>
            </tr>
            <tr class="text-left">
                <th class="bg-light">Die No.</th>
                <td><?=(!empty($pirData->item_code) ? "[".$pirData->item_code."] ".$pirData->item_name : "")?></td>
				<th class="bg-light">PIR Date</th>
				<td><?=((!empty($pirData->trans_date)) ? date("d-m-Y H:i:s",strtotime($pirData->trans_date)) : "")?></td>
				<th class="bg-light">PIR No</th>
				<td><?=((!empty($pirData->trans_no)) ? $pirData->trans_no : "")?></td>
            </tr>
            <tr class="text-left">
                <th class="bg-light">Job Qty.</th>
                <td><?=(!empty($pirData->job_qty) ? floatval($pirData->job_qty) : "")?></td>
                <th class="bg-light">Metal</th>
                <td><?=(!empty($pirData->material_grade) ? $pirData->material_grade : "")?></td>
                <th class="bg-light">Pattern No.</th>
                <td></td>
            </tr>
            <tr class="text-left">
                <th class="bg-light">Machine No.</th>
                <td><?=((!empty($pirData->machine_code)) ? '['.$pirData->machine_code.'] ' : "").$pirData->machine_name?></td>
                <th class="bg-light">PO No.</th>
                <td><?=(!empty($pirData->po_no) ? $pirData->po_no : "")?></td>
                <th class="bg-light">Setup No.</th>
                <td><?=(!empty($pirData->process_name) ? $pirData->process_name : "")?></td>
            </tr>
			<tr class="text-left">	
                <th class="bg-light">PO Line</th>
                <td><?=(!empty($pirData->po_line) ? $pirData->po_line : "")?></td>	
                <th class="bg-light">Description</th>
                <td colspan="3"></td>		
			</tr>
        </table>

		<table class="table item-list-bb" style="margin-top:4px;">
			<thead>
				<tr class="bg-light">
					<th rowspan="2" style="width:2%">Sr. No.</th>
					<th rowspan="2" style="width:3%">Balloon No</th>
					<th rowspan="2" style="width:3%">Operation No</th>
					<th rowspan="2" style="width:7%">Product Characteristic</th>
					<th rowspan="2" style="width:5%">Min</th>
					<th rowspan="2" style="width:5%">Max</th>
					<th rowspan="2" style="width:5%">Evaluation / Measurement Technique</th>
					<th rowspan="2" style="width:5%">Size</th>
					<th rowspan="2" style="width:5%">Freq.</th>
					<th colspan="<?= $smplingQty ?>">Observation</th>
				</tr>
				<tr class="bg-light">
					<?php
					$reportTime = !empty($pirData->result)?explode(',',$pirData->result):[];
					for ($i = 0; $i < $smplingQty; $i++) {
						echo '<th style="width:6%">' . ($i+1) . '</th>';
					}
					?>
				</tr>
			</thead>
			<tbody>
				<?php
				$i = 1; $sample = array();
				foreach ($paramData as $param) :
					if (in_array($param->id, $pramIds)) :
						$os = json_decode($pirData->observation_sample);
						$char_class=''; if(!empty($param->char_class)){ $char_class='<img src="' . base_url('assets/images/symbols/'.$param->char_class.'.png') . '" style="width:20px;display:inline-block;vertical-align:middle;" />'; }
                        $other_req = (!empty($param->other_req) ? $param->other_req : '');

				?>
						<tr>
							<td><?= $i ?></td>
							<td><?= $param->drg_balloon_no ?></td>
							<td><?=$param->process_no.' '.$char_class?></td>
							<td><?= $param->product_param.' '.(($param->requirement == 4) ? $other_req : '') ?></td>
							<td><?= (($param->requirement == 1 || $param->requirement == 2) ? $param->min_req : '') ?></td>
							<td><?= (($param->requirement == 1 || $param->requirement == 3) ? $param->max_req : '') ?></td>
							<td><?= $param->ipr_measur_tech ?></td>
							<td><?= $param->ipr_size ?></td>
							<td><?= $param->ipr_freq_text ?></td>
							<?php
							$cls='';
							for ($j = 0; $j < $smplingQty; $j++) {
								
								if($param->requirement==1){ 
									if($param->max_req >= $os->{$param->id}[$j] && $param->min_req <= $os->{$param->id}[$j]){
										$cls = "" ;
									} 
									else{
										$cls = "bg-danger" ;
									}
								}
								if($param->requirement==2){ 
									if($param->min_req <= $os->{$param->id}[$j]){
										$cls = "" ;
									} 
									else{
										$cls = "bg-danger" ;
									}
								}
								if($param->requirement==3){ 
									if($param->max_req >= $os->{$param->id}[$j]){
										$cls = "" ;
									}
									else{
										$cls = "bg-danger" ;
									} 
								}
							?><td class="<?=$cls?> text-center"><?= $os->{$param->id}[$j] ?></td>
							<?php
							}
							?>
						</tr>
				<?php
						$i++;
					endif;
				endforeach;
				?>
				<tr>
					<th>Comment</th>
					<td colspan="<?=$pirData->sampling_qty+5?>"><?= ((!empty($pirData->remark)) ? $pirData->remark : "") ?></td>
					<td colspan="3">First Piece Approval Symbol</td>
				</tr>
			</tbody>
		</table>

	</div>
</div>