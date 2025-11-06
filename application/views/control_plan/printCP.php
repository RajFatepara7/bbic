<div class="row">
	<div class="col-12">
		<table class="table item-list-bb text-left" style="margin-top:2px;">
			<tr>
				<th>Material</th>
				<td><?=$cpData->material_grade?></td>
				<th>Part Description</th>
				<td><?= (!empty($cpData->item_name)) ? $cpData->item_name : "" ?></td>
				<th>Cust. Rev. & Part No.</th>
				<td><?= (!empty($cpData->part_no) ? $cpData->part_no : "") . '/' . (!empty($cpData->rev_no) ? $cpData->rev_no : '')   ?></td>
			</tr>
			<tr>
				<th>Cust. Rev. Date & ECO No.</th>
				<td></td>
				<th>Control Plan Number</th>
				<td><?= (!empty($cpData->trans_number)) ? $cpData->trans_number : "" ?></td>
				<th>CP Revision No. & Date</th>
                <td><?= ((!empty($cpData->app_rev_no) AND $cpData->app_rev_no != '')) ? sprintf('%02d', $cpData->app_rev_no) . '/' . formatDate($cpData->app_rev_date) : "" ?></td>
			</tr>
			<tr>
				<th>Customer Engg. Approval /<br> Date (If Req.)</th>
				<td></td>
				<th>Customer Quality Approval /<br> Date (If Req.)</th>
				<td></td>
				<th>Customer Other Approval / <br>Date  (If Req.)</th>
				<td></td>
			</tr>
		
		
		</table>
		<table class="table item-list-bb text-left" style="margin-top:2px;">
			
		</table>
		<table class="table item-list-bb" style="margin-top:10px;" >
		    <thead>
				<tr>
					<th rowspan="2">Sr. No.</th>
					<th rowspan="2">Drg Ballooning No</th>
					<th rowspan="2">Product</th>
					<th rowspan="2">Process</th>
					<th rowspan="2">Special Char. Class</th>
					<!-- <th rowspan="2">Product / Process,Specification / Tolerance</th> -->
					<th rowspan="2">Min.</th>
					<th rowspan="2">Max.</th>
					<th rowspan="2">Other</th>
					<th colspan="3">Operator</th>
					<th colspan="3">Inspector</th>
					<th rowspan="2">Control Method</th>
				
				</tr>
				<tr>
					<th>Measur. Tech.</th>
					<th>Size</th>	
					<th>Freq Text</th>

					<th>Measur. Tech.</th>
					<th>Size</th>	
					<th>Freq Text</th>
				</tr>
			</thead>
			<tbody>
			<?php
			if (!empty($cpTrans)) {
				$i = 1; $style="style='margin:2px auto;important!'";
				foreach ($cpTrans as $row) {

			?>
					<tr>
						<td ><?= $i++ ?></td>
						<td ><?= $row->drg_balloon_no ?></td>
						<td ><?=nl2br($row->product_param) ?></td>
						<td ><?=nl2br($row->process_param)?></td>
						<td >
						<?php if(!empty($row->char_class)){ ?><img style="width:25px;display:inline-block;vertical-align:middle;" src="<?= base_url('assets/images/symbols/'.$row->char_class.'.png')?>"><?php } ?>
						</td>
						<td ><?= (($row->requirement == 1 || $row->requirement == 2) ? $row->min_req : '') ?></td>
						<td ><?= (($row->requirement == 1 || $row->requirement == 3) ? $row->max_req : '') ?></td>
						<td ><?= (($row->requirement == 4) ? $row->other_req : '') ?></td>
						<td><?=$row->opr_measur_tech?></td>
						<td><?=$row->opr_size?></td>
						<td><?=$row->opr_freq_text?></td>

						<td >
							<?php
							$measurTechArray = array();$sizeArray = array();$freqArray = array();$controlMethod = array();
							if(!empty($row->iir_measur_tech)){
								$measurTechArray[]=$row->iir_measur_tech;
								$sizeArray[] = !empty($row->iir_size)?$row->iir_size:0;
								$freqArray[] = !empty($row->iir_freq_text)?$row->iir_freq_text:'-';
								$controlMethod[] = 'IIR';
							}
							if(!empty($row->ipr_measur_tech)){
								$measurTechArray[]=$row->ipr_measur_tech;
								$sizeArray[] = (!empty($row->ipr_size)?$row->ipr_size:'-');
								$freqArray[] = (!empty($row->ipr_freq_text)?$row->ipr_freq_text:'-');
								$controlMethod[] = 'IPR';
							}
							if(!empty($row->sar_measur_tech)){
								$measurTechArray[]=$row->sar_measur_tech;
								$sizeArray[] = (!empty($row->sar_size)?$row->sar_size:'-');
								$freqArray[] = (!empty($row->sar_freq_text)?$row->sar_freq_text:'-');
								$controlMethod[] = 'SAR';
							}

							if(!empty($row->spc_measur_tech)){
								$measurTechArray[]=$row->spc_measur_tech;
								$sizeArray[] = (!empty($row->spc_size)?$row->spc_size:'-');
								$freqArray[] = (!empty($row->spc_freq_text)?$row->spc_freq_text:'-');
								$controlMethod[] = 'SPC';
							}

							if(!empty($row->fir_measur_tech)){
								$measurTechArray[]=$row->fir_measur_tech;
								$sizeArray[] = (!empty($row->fir_size)?$row->fir_size:'-');
								$freqArray[] = (!empty($row->fir_freq_text)?$row->fir_freq_text:'-');
								$controlMethod[] = 'FIR';
							}

							?>
							<?=implode('<hr '.$style.'>',$measurTechArray)?>
						</td>
						
						<td><?=implode('<hr '.$style.'>',$sizeArray)?></td>
						<td><?=implode('<hr '.$style.'>',$freqArray)?></td>
						<td><?=implode('<hr '.$style.'>',$controlMethod)?></td>
					</tr>
				<?php
				}
			}
				?>
			</tbody>
		</table>
		<table class="table item-list-bb" style="margin-top:2px;">
			<tr>
				<td rowspan="4">
					<b>Abbvriation</b>

				</td>
				<td colspan="3">OPR : Operator / SET : Setter / ICP : Incharge - Production / ICQ : Incharge Quality </td>
				<td> FPA-First Piece Approval Process. Round Marked Indicate For FPA In PIR Report</td>
				<th rowspan="2"> Prepared By :</th>
			</tr>
			<tr>
				<td colspan="3">INQ : Inspector - Quality / ICML : Incharge - Metallurgical Laboratry</td>
				<td>01) Product Parameters (Numbering System : 01,02,..) and Process Parameters (Numbering System : A,B,C,...)</td>
			</tr>
			<tr>
				<td colspan="3">ICM : Incharge - Maintenance / WI : Work Instruction</td>
				<td>
					02) No Recoding Will Be Done For Inspection Activities Caried Out By Operator During The Process.
				</td>

				<th rowspan="2">Approved By : </th>
			</tr>
			<tr>
				<td><img style="width:25px;display:inline-block;vertical-align:middle;" src="<?= base_url('assets/images/symbols/critical.png') ?>"> <span style="">Critical Characteristic </span> </td>
				<td><img style="width:25px;display:inline-block;vertical-align:middle;" src="<?= base_url('assets/images/symbols/major.png') ?>"> <span style="">Major </span></td>
				<td><img style="width:25px;display:inline-block;vertical-align:middle;" src="<?= base_url('assets/images/symbols/minor.png') ?>"> <span style="">Minor</span></td>
				<td>Process Drawing Required :- Yes / No, If Yes Refer Process Drawing</td>
			</tr>
		</table>
	</div>
</div>