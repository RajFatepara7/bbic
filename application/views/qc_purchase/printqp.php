<div class="row">
	<div class="col-12">
		<table class="table top-table-border" style="margin-top:2px;">
		    <tr>
		        <th colspan="3" class="text-center" style="letter-spacing: 2px;font-size:17px;">PURCHASE ORDER</th>
		    </tr>
			<tr>
				<td rowspan="4" style="width:65%;vertical-align:top;">
					<b>M/S. <?=$poData->party_name?></b> <br>
					<small><?=$poData->party_address?></small><br><br>
					Kind. Attn. : <?=$poData->contact_person?><br>
					Contact No. : <?=$poData->party_mobile?><br>
					Email : <?=$poData->contact_email?><br>
					GSTIN : <?=$poData->gstin ?>
				</td>
				<th style="width:15%;vertical-align:top;">PO No.</th>
				<td style="width:20%;vertical-align:top;"><?=getPrefixNumber($poData->po_prefix,$poData->po_no)?></td>
			</tr>
			<tr>
				<th>PO Date</th><td><?=formatDate($poData->po_date)?></td>
			</tr>
			<tr>
				<th>Qtn. No.</th><td><?=$poData->quotation_no?></td>
			</tr>
			<tr>
				<th>Qtn. Date</th><td><?=(!empty($poData->quotation_date)) ? formatDate($poData->quotation_date) : ""?></td>
			</tr>
		</table>
		
		<!-- Terms & Conditions -->
		<?php
		    $discCol = '<th style="width:50px;">Disc%</th><th style="width:50px;">Net Rate</th>';
			$footCol = 4; $tblCol = 9;
			$xtd='<td>&nbsp;</td>';
			if($poData->discStatus == 0){$discCol = '';$footCol = 2;$tblCol=7;$xtd='';}
			
		    $termsCondition = '';
			if(!empty($poData->terms_conditions)):
			    $termsCondition .='<tr><td colspan="'.$tblCol.'" style="vertical-align:top;"><div class="fs-16"><b>Terms & Conditions :-</b></div>';
			    $termsCondition .= '<table class="table top-table" style="margin-top:10px;">';
				$terms = json_decode($poData->terms_conditions);
				foreach($terms as $row):
					$termsCondition .= '<tr>';
						$termsCondition .= '<th class="text-left fs-11" style="width:140px;">'.$row->term_title.'</th>';
						$termsCondition .= '<td class=" fs-11"> : '.$row->condition.'</td>';
					$termsCondition .= '</tr>';
				endforeach;
			    $termsCondition .= '</table></td></tr>';
			endif;
		?>
		
		<table class="table item-list-bb" style="margin-top:8px;">
			<tr>
				<th style="width:40px;">No.</th>
				<th class="text-left">Item Description</th>
				<th style="width:90px;">HSN/SAC</th>
				<th style="width:80px;">Qty</th>
				<th style="width:50px;">UOM</th>
				<th style="width:60px;">Rate</th>
				<?= $discCol ?>
				<th style="width:110px;">Amount</th>
			</tr>
			<?php
				$i=1;$totalQty = 0;$migst=0;$mcgst=0;$msgst=0;$linesPerPage = 7;
				if(!empty($poData->itemData)):
					foreach($poData->itemData as $row):
						$itemDesc = '['.$row->category_code.'] '.$row->category_name.'<br>';
						if(!empty($row->size)){$itemDesc .= '<b>SIZE : </b>'.$row->size;}
						if(!empty($row->size) AND !empty($row->make)){$itemDesc .= ' | ';}
						if(!empty($row->make)){$itemDesc .= '<b>MAKE : </b>'.$row->make;}
						$itemDesc .= (!empty($row->delivery_date)) ? '<br><small>Delivery Date :'.formatDate($row->delivery_date).'</small>' : '';
						
						echo '<tr>';
							echo '<td class="text-center" height="35">'.$i++.'</td>';
							echo '<td>'.$itemDesc.'</td>';
							echo '<td class="text-center">'.$row->hsn_code.'</td>';
							echo '<td class="text-center">'.floatval($row->qty).'</td>';
							echo '<td class="text-center">'.$row->unit_name.'</td>';
							echo '<td class="text-right">'.$row->price.'</td>';
							if($poData->discStatus > 0){ 
								$disc_rate = 0;
								
								if($row->disc_per > 0){
									$disc_rate = (($row->disc_per * $row->price) / 100);
								}
								$net_rate = round(($row->price - $disc_rate),2);
								echo '<td class="text-center">' . floatval($row->disc_per) . '</td>';
								echo '<td class="text-center">' . sprintf('%.2f',$net_rate) . '</td>';
							}
							echo '<td class="text-right">'.$row->amount.'</td>';
						echo '</tr>';
						$totalQty += $row->qty;
						if($row->igst > $migst){$migst=$row->igst;$mcgst=$row->cgst;$msgst=$row->sgst;}
					endforeach;
				endif;
				
				if($i<$linesPerPage){
				    for($x=$i;$x<=$linesPerPage;$x++){ 
				        if($poData->discStatus > 0){ 
				            echo '<tr><td height="35">&nbsp;</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>';
				        }else{
				            echo '<tr><td height="35">&nbsp;</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>';
				        }
				    }
				}
				
				$rwspan = 3;
				$gstRow='<tr>
				            <td colspan="4" rowspan="2" class="text-left"><b>GST Amount :</b> '.numToWordEnglish($poData->igst_amt).'</td>
            				<th colspan="'.$footCol.'" class="text-right">CGST @'.$mcgst.'%</th>
            				<td class="text-right">'.sprintf('%.2f',$poData->cgst_amt).'</td>
            			</tr>';
				$gstRow.='<tr>
            				<th colspan="'.$footCol.'" class="text-right">SGST @'.$msgst.'%</th>
            				<td class="text-right">'.sprintf('%.2f',$poData->sgst_amt).'</td>
            			</tr>';
				
				$party_gstin = (!empty($poData->gstin)) ? $poData->gstin : '';
        		$party_stateCode = (!empty($poData->gstin)) ? substr($poData->gstin, 0, 2) : '';
        		
        		if(!empty($party_gstin))
        		{
        			if($party_stateCode!="24")
        			{
        				$gstRow='<tr>
        				        <td colspan="4" class="text-left"><b>GST Amount :</b> '.numToWordEnglish($poData->igst_amt).'</td>
                				<th colspan="'.$footCol.'" class="text-right">IGST @'.$migst.'%</th>
                				<td class="text-right">'.sprintf('%.2f',$poData->igst_amt).'</td>
                			</tr>'; $rwspan = 2;
        			}
        		}
			?>
			<tr>
				<th colspan="3" class="text-right">Total Qty.</th>
				<th class="text-center"><?=floatval($totalQty)?></th>
				<th colspan="<?=$footCol?>" class="text-right">Sub Total</th>
				<th class="text-right"><?=sprintf('%.2f',$poData->amount)?></th>
			</tr>
			<tr>
			    <td colspan="4" rowspan="3" class="text-left"><b>Notes :</b> <?=$poData->remark?></td>
				<th colspan="<?=$footCol?>" class="text-right">P & F</th>
				<td class="text-right"><?=sprintf('%.2f',$poData->packing_charge)?></td>
			</tr>
			<tr>
				<th colspan="<?=$footCol?>" class="text-right">Freight</th>
				<th class="text-right"><?=sprintf('%.2f',$poData->freight_amt)?></th>
			</tr>
			<tr>
				<th colspan="<?=$footCol?>" class="text-right">Assessable Value</th>
				<th class="text-right"><?=sprintf('%.2f',$poData->taxableAmt)?></th>
			</tr>
			<?php 
			    if($poData->gst_type == 1 OR $poData->gst_type == 2):
			        echo $gstRow;
			    endif;
		    ?>
			<tr>
				<th colspan="4" rowspan="2" class="text-left">Rupees : <?=numToWordEnglish($poData->net_amount)?></th>
				<th colspan="<?=$footCol?>" class="text-right">Round Off</th>
				<td class="text-right"><?=sprintf('%.2f',$poData->round_off)?></td>
			</tr>
			<tr>
				<th colspan="<?=$footCol?>" class="text-right">Grand Total</th>
				<th class="text-right"><?=sprintf('%.2f',$poData->net_amount)?></th>
			</tr>
			<?=$termsCondition?>
		</table>
	</div>
</div>