<div class="row">
	<div class="col-12">	
        <table class="table top-table-border">
			<tr>
				<td rowspan="2" style="width:55%;vertical-align:top;">
					<b>M/S. </b><?=(!empty($challanData->party_name) ? $challanData->party_name : '')?><br>
					<?=(!empty($challanData->party_address) ? $challanData->party_address : '')?><br>
					<b>Kind. Atte. : </b><?=(!empty($challanData->contact_person) ? $challanData->contact_person : '')?><br>
					<b>Mo.: </b><?=(!empty($challanData->party_phone) ? $challanData->party_phone : '')?><br>
					<b>E-mail: </b><?=(!empty($challanData->party_email) ? $challanData->party_email : '')?><br><br>
					<b>GSTIN: </b><?=(!empty($challanData->gstin) ? $challanData->gstin : '')?>
				</td>
				<th style="width:20%;vertical-align:top;">Ch. No.</th>
				<td style="width:25%;vertical-align:top;"><?=((!empty($challanData->challan_prefix) && !empty($challanData->challan_no)) ? $challanData->challan_prefix.$challanData->challan_no : '')?></td>
			</tr>
			<tr>
				<th style="width:20%;vertical-align:top;">Ch. Date</th>
                <td style="width:20%;vertical-align:top;">
                    <?=(!empty($challanData->challan_date) ? date('d/m/Y', strtotime($challanData->challan_date)) : '')?>
                </td>
			</tr>
		</table>
		
		<table class="table item-list-bb" style="margin-top:10px;">
            <thead>
                <tr class="text-center">
                    <th style="width:10%;">Sr.No.</th>
                    <th style="width:70%;">Item Name</th>
                    <th style="width:20%;">Qty</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $i=1; $total_qty=0;
                    if(!empty($challanData->itemData)):
                        foreach($challanData->itemData as $row):
                            echo '<tr class="text-center">
                                <td>'.$i.'</td>
                                <td>'.(!empty($row->item_name) ? $row->item_name : '').'</td>
                                <td>'.(!empty($row->qty) ? sprintf('%0.2f', $row->qty) : 0).'</td>
                            </tr>';

                            $total_qty += $row->qty;
                            $i++;
                        endforeach;

                        echo '<tr>
                            <th class="text-right" colspan="2">Total Qty</th>
                            <th>'.sprintf('%0.2f', $total_qty).'</th>
                        </tr>';

                        echo '<tr>
                            <td colspan="3"><b>Notes : </b>'.(!empty($challanData->remark) ? $challanData->remark : '').'</td>
                        </tr>';
                    endif;
                ?>
			</tbody>
		</table>		
	</div>
</div>