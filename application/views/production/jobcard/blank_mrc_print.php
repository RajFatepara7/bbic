<link href="<?= base_url(); ?>assets/extra-libs/datatables.net-bs4/css/dataTables.bootstrap4.css" rel="stylesheet">
<link href="<?= base_url(); ?>assets/css/style.css?v=<?= time() ?>" rel="stylesheet">
<div class="row">
	<div class="col-12">
		<table class="table" style="border-bottom:1px solid #000000;">
			<tr>
				<td class="text-uppercase text-center" style="font-size:1.3rem;font-weight:bold;width:40%;border-top:1px solid #000000;">MACHINING ROUTE CARD</td>
			</tr>
		</table>
		<table class="table itemList pad5 tbl-fs-11">
		    <tr class="text-center">
				<th style="width:15%">MRC Number</th>
				<th style="width:15%">MRC Date</th>
				<th style="width:15%">Cust. Code</th>
				<th style="width:15%">Order Qty.</th>
				<th style="width:15%">MRC Qty.</th>
				<th style="width:15%">Cast Wt.</th>
				<th style="width:15%">Del. Date</th>
			</tr>
			<tr class="text-center">
				<td><?= (!empty($jobData->job_number) ? $jobData->job_number : '') ?></td>
				<td><?= (!empty($jobData->job_date) ? formatDate($jobData->job_date) : '') ?></td>
				<td><?= (!empty($jobData->party_code) ? $jobData->party_code : '') ?></td>
				<td><?= (!empty($jobData->po_qty) ? floatval($jobData->po_qty) : '') ?></td>
				<td><?= (!empty($jobData->qty) ? floatval($jobData->qty) : '') ?></td>
				<td><?= (!empty($materialDetail[0]->cast_wt) ? $materialDetail[0]->cast_wt : '') ?> Kgs</td>
				<td><?= (!empty($materialDetail[0]->del_date) ? formatDate($materialDetail[0]->del_date) : '') ?></td>
			</tr>
		</table>
		<h4 class="row-title">Material Detail:</h4>
        <!--- Purchase Stock Detail -->
		<?php
		    if($jobData->stock_type ==1){
		        ?>
		        <table class="table itemList DD tbl-fs-11">
        			<tr class="thead-gray">
        				<th>Item Description</th>
        				<th class="text-center">Batch No</th>
        				<th class="text-center" style="width:15%;">Issued Qty</th>
        			</tr>
        			<?php
        			if (!empty($materialDetail)) :
        				$i=0;
        				foreach ($materialDetail as $row) :
        						echo '<tr>';
        						echo '<td>' . (!empty($row->item_name) ? $row->item_name : '') . '</td>';
        						echo '<td class="text-center">' . (!empty($row->batch_no) ? $row->batch_no : '') . '</td>';
        						echo '<td class="text-center">' . (!empty($row->issue_qty) ? floatVal($row->issue_qty) : '') . '</td>';
        						echo '</tr>';
        						$i++;
        				endforeach;
        			else :
        				echo '<tr><th class="text-center" colspan="4">Record Not Found !</th></tr>';
        			endif;
        			?>
        		</table>
		        <?php
		    }else{
		        ?>
		        <!--- Foundry Stock Detail -->
		        <table class="table itemList DD tbl-fs-11">
        			<tr class="thead-gray text-center">
        			    <th>O.A. No</th>
        			    <th>P.O. No</th>
        				<th>Die No</th>
        				<th>Description</th>
        				<th>Metal</th>
        				<th>M/C Drg. No.</th>
        				<th class="text-center">Batch No</th>
        				<th class="text-center" style="width:10%;">Issued Qty</th>
        			</tr>
        			<?php
        			if (!empty($materialDetail)) :
        				$i=0; $transData=''; $heat_no=[]; $totalQty=0;
        				
        				foreach ($materialDetail as $row) :
        				    if($i==0):		
        				        $transData .= '<td>' . (!empty($row->oa_no) ? $row->oa_no : '') . '</td>';
        				        $transData .= '<td>' . (!empty($row->po_no) ? $row->po_no : '') . '</td>';
        						$transData .= '<td>' . (!empty($row->item_code) ? $row->item_code : '') . '</td>';
        						$transData .= '<td>' . (!empty($row->item_description) ? $row->item_description : '') . '</td>';
        						$transData .= '<td>' . (!empty($row->material_grade) ? $row->material_grade : '') . '</td>';
        						$transData .= '<td>' . (!empty($row->mc_drw_no) ? $row->mc_drw_no : '') . '</td>';
        					endif;
    						$heat_no[] = (!empty($row->batch_no) ? $row->batch_no : '');
    						$totalQty += (!empty($row->issue_qty) ? floatVal($row->issue_qty) : 0);
    						$i++;
        				endforeach;
        				
        				echo '<tr>';
        				    echo $transData;
        				    echo '<td class="text-center">' . implode(', ',$heat_no) . '</td>';
    						echo '<td class="text-center">' . floatVal($totalQty) . '</td>';
        				echo '</tr>';
        			else :
        				echo '<tr><th class="text-center" colspan="4">Record Not Found !</th></tr>';
        			endif;
        			?>
        		</table>
		        <?php
		    }
		?>
        <h4 class="row-title">Special Requirement:</h4>
		<table class="table itemList DD tbl-fs-11">
			<tr>
                <td height="50;">
                    <?php  
                        if($jobData->stock_type == 2 && (!empty($materialDetail)))
                        {
                            $splNote = implode('<br>',array_column($materialDetail,'spl_note'));
                            $splNote = array_column($materialDetail,'spl_note');
                            echo ((!empty($splNote[0])) ? $splNote[0] : '');
                        }
                    ?>
                </td>
			</tr>
		</table>
        <br>
		<!-- Process Detail: -->
		<table class="table itemList pad5 tbl-fs-11">
			<tr class="text-center thead-gray">
				<th style="width:5%;">No.</th>
				<th>Process Detail</th>
				<th style="width:8%;">Received Date</th>
				<th style="width:8%;">Received Qty</th>
				<th style="width:8%;">Rejection Qty</th>
				<th style="width:8%;">Outward Qty</th>
				<th style="width:8%;">Outward Date</th>
				<th style="width:8%;">Operator</th>
				<th style="width:8%;">Supervisor Sign</th>
				<th style="width:8%;">Remarks</th>
			</tr>
			<?php
			if (!empty($processDetail)) :
				$i = 1;
				foreach ($processDetail as $row) :
					echo '<tr>';
					echo '<td class="text-center" height="35">' . $i++ . '</td>';
					echo '<td class="text-left">' . (!empty($row->process_name) ? $row->process_name : '') . '</td>';
					echo '<td class="text-center"></td>';
					echo '<td class="text-center"></td>';
					echo '<td class="text-center"></td>';
					echo '<td class="text-center"></td>';
					echo '<td class="text-center"></td>';
					echo '<td class="text-center"></td>';
					echo '<td class="text-center"></td>';
					echo '<td class="text-center"></td>';
					echo '</tr>';
				endforeach;
			else :
				echo '<tr><th class="text-center" colspan="10">Record Not Found !</th></tr>';
			endif;
			?>
            <tr>
                <th colspan="10" height="50" style="vertical-align:top;">NOTE:</th>
            </tr>
		</table>
	</div>
</div>