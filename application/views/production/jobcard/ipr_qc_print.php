<link href="<?= base_url(); ?>assets/extra-libs/datatables.net-bs4/css/dataTables.bootstrap4.css" rel="stylesheet">
<link href="<?= base_url(); ?>assets/css/style.css?v=<?= time() ?>" rel="stylesheet">
<div class="row">
	<div class="col-12">
		<table class="table" style="border-bottom:1px solid #000000;">
			<tr>
				<td class="text-uppercase text-center" style="font-size:1.3rem;font-weight:bold;width:40%;border-top:1px solid #000000;">INPROCESS INSPECTION REPORT</td>
			</tr>
		</table>
		<table class="table itemList pad5 tbl-fs-11">
		    <tr class="text-center">
				<th style="width:15%">MRC Number</th>
				<th style="width:15%">MRC Date</th>
				<th style="width:15%">Cust. Code</th>
				<th style="width:15%">MRC Quantity</th>
				<th style="width:15%">Die Number</th>
				<th>Prepared By</th>
			</tr>
			<tr class="text-center">
				<td><?= $jobData->job_number ?></td>
				<td><?= formatDate($jobData->job_date) ?></td>
				<td><?= $jobData->party_code ?></td>
				<td><?= floatval($jobData->qty) ?></td>
				<td><?= $jobData->product_code ?></td>
				<td><?= $jobData->prepared_by ?></td>
			</tr>
			<tr  >
				<th class="bg-light">Product </th>
				<td colspan="5" class="bg-light"><?= $jobData->product_name ?></td>
			</tr>
		</table>
		
		<h4 class="row-title">QC Detail:</h4>
		<table class="table itemList pad5 tbl-fs-11">
		    
	        <tr class="text-center thead-gray">
				<th style="width:5%;">Sr.</th>
				<th >Inspected At</th>
				<th>Inspected By</th>
				<th >Machine</th>
				<th >Lot Qty</th>
				<th >QC Qty</th>
				<th >Remark</th>
			</tr>
			<?php
			if (!empty($qcData)) :
				$i = 1; $processName = "";
				foreach ($qcData as $row) :
				    if($processName != $row->process_name){
				        ?>
				        <tr  class="text-center thead-gray">
				            <th colspan="7"><?=$row->process_name?></th>
				        </tr>
				        <?php
				    }
				    ?>
				    <tr>
				        <td class="text-center"><?= $i++?></td>
				        <td class="text-center"><?=date("d-m-Y H:i",strtotime($row->inspected_at))?></td>
				        <td class="text-center"><?=$row->emp_name?></td>
				        <td class="text-center"><?=(!empty($row->machine_id))?(((!empty($row->machine_code) ? '[' . $row->machine_code . '] ' : '') . $row->machine_name)):'NA'?></td>
				        <td class="text-center"><?= floatval($row->lot_qty)?></td>
				        <td class="text-center"><?= floatval($row->qc_qty)?></td>
				        <td class="text-center"><?= $row->remark?></td>
				    </tr>
				    <?php
				    $processName =$row->process_name;
				endforeach;
			else :
				echo '<tr><th class="text-center" colspan="7">Record Not Found !</th></tr>';
			endif;
			?>

		</table>

	</div>
</div>