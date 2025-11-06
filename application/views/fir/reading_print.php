<div class="row">
	<div class="col-12">
		<?php 
		
	    $smplingQty = ($dataRow->sample_qty > 10) ? floatval($dataRow->sample_qty) : 10; 
		
		if(empty($merge_pdf)){ ?>
		
			<table class="table item-list-bb">
				<tr class="text-left">
					<th style="width:14%;" class="bg-light">Part Description</th>
					<td style="width:20%" colspan="3"><?=(!empty($dataRow->item_name) ? $dataRow->item_name : "")?></td>   
					
					<th style="width:14%">Material Spec.</th>
					<td style="width:10%"><?=(!empty($dataRow->material_grade) ? $dataRow->material_grade : "")?></td>
					
					<th style="width:14%">Drg No.</th>
					<td style="width:14%"><?=(!empty($dataRow->drawing_no) ? $dataRow->drawing_no : "")?></td>   
				</tr>
				<tr class="text-left">
				    <th style="width:14%;">P.O. No.</th>
					<td></td> 
					      
					<th style="width:14%;">Date</th>
					<td style="width:10%"></td>
					
					<th style="width:14%;">PO Qty.</th>
					<td><?=(!empty($firData->po_qty) ? $firData->po_qty : "")?></td>
					
					<th style="width:14%;">PO Line</th>
					<td><?=(!empty($firData->po_line) ? $firData->po_line : "")?></td>
				</tr>
				<tr class="text-left">
					<th style="width:14%;">Die/ Pattern No.</th>
					<td><?=(!empty($dataRow->item_code) ? $dataRow->item_code : "")?></td>
					
					<th style="width:14%;">Rev. No.</th>
					<td></td>
					
					<th style="width:14%;">Inspected Qty.</th>
					<td></td>
					
					<th style="width:14%;">Dispatched Qty.</th>
					<td></td>
				</tr>
			</table>
			
	<?php }else{ ?>
	
			<table class="table">
				<tr><td class="fs-18 text-center" style="letter-spacing: 2px;font-weight:bold;padding:0px !important;">FIR Readings</td></tr>
			</table>
			
	<?php } ?>
		
		<table class="table item-list-bb" style="margin-top:4px;">
			<thead>
				<tr>
                    <th rowspan="2" style="width:3%">Sr. No.</th>
                    <th rowspan="2" style="width:7%">Balloon No</th>
                    <th rowspan="2" style="width:10%">Drawing Dimension</th>
                    <th rowspan="2" style="width:5%">Min.</th>
                    <th rowspan="2" style="width:5%">Max.</th>
					<th colspan="<?= floatval($smplingQty) ?>">Actual Dimension</th>
                    <th rowspan="2" style="width:10%">Measuring Instrument</th>
                    <th rowspan="2" style="width:14%">Inspected By</th>
                    <th rowspan="2" style="width:10%">Remarks</th>
                </tr>
                <tr>
                    <?php
                        for ($j = 0; $j < $smplingQty; $j++) {
    						echo '<th style="width:3%">' . ($j+1) . '</th>';
    					}
                    ?>
                </tr>
			</thead>
			<tbody>
			<?php $i = 1; $sample = array();
				foreach ($paramData as $param) :
					$char_class='';
					if(!empty($dataRow->observation_sample)){
						$os = json_decode($dataRow->observation_sample);
					} 
					if(!empty($param->char_class)){ 
					    $char_class='<img src="' . base_url('assets/images/symbols/'.$param->char_class.'.png') . '" style="width:20px;display:inline-block;vertical-align:middle;" />'; 
					}
				    $other_req = (!empty($param->other_req) ? $param->other_req : '');
				?>
				    <tr>
						<td class="text-center"><?= $i ?></td>
						<td><?= $param->drg_balloon_no ?></td>
						<td><?= $param->product_param.' '.(($param->requirement == 4) ? $other_req : '') ?></td>
						<td><?= (($param->requirement == 1 || $param->requirement == 2) ? $param->min_req : '') ?></td>
						<td><?= (($param->requirement == 1 || $param->requirement == 3) ? $param->max_req : '') ?></td>
						<?php
    						for ($j = 0; $j < $smplingQty; $j++) {
    							$cls='';
    							if($param->requirement==1){ 
    								if($param->max_req >= $os->{$param->dimension_id}[$j] && $param->min_req <= $os->{$param->dimension_id}[$j])
    								{$cls = "" ;}else{ $cls = "bg-danger" ; }
    							}
    							if($param->requirement==2){ 
    								if($param->min_req <= $os->{$param->dimension_id}[$j])
    								{$cls = "" ;}else{ $cls = "bg-danger"; }
    							}
    							if($param->requirement==3){ 
    								if($param->max_req >= $os->{$param->dimension_id}[$j])
    								{$cls = "" ;}else{$cls = "bg-danger";} 
    							}
    					?>
    					    <td class="<?=$cls?> text-center"><?= !empty($os->{$param->dimension_id}[$j])?$os->{$param->dimension_id}[$j]:'' ?></td>
    					<?php } ?>
						<td class="text-center"><?=$param->fir_measur_tech?></td>
						<td><?=$param->inspector_name?></td>
						<td class="text-center"></td>
					</tr>
				<?php						
					$i++;
				endforeach;
				$blankRows = 0;
				if(count($paramData) >= 19){ $blankRows = 19 - count($paramData);}
				else{ $blankRows = 19 - count($paramData);$char_class=''; }
				
				for($j=1; $j<=$blankRows; $j++){
					echo '<tr>
						<td>&nbsp;</td>
						<td></td>
						<td></td>';
						for ($k = 0; $k < $smplingQty; $k++) { echo '<td></td>'; }
					echo '<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
					</tr>';
				}
				?>
			</tbody>
		</table>
		<table class="table item-list-bb">
            <tr class="text-left">
                <th style="width:50%">Inspected By: <?=(!empty($firData->inspector) ? $firData->inspector : "")?></th>
                <th style="width:50%">Approved By: <?=(!empty($dataRow->emp_name) ? $dataRow->emp_name : "")?></th>
            </tr>
        </table>
	</div>
</div>