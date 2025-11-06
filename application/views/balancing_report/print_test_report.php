<div class="row">
	<div class="col-12">

        <table class="table table-bordered">
            <tr class="bg-light">
                <th height="30">IMPELLER BALANCEING REPORT</th>
            </tr>
        </table>

        <?php
        $full_name = (!empty($mainData->full_name)?$mainData->full_name:"");
        $item_code = (!empty($mainData->item_code)?$mainData->item_code:"");
        $item_name = (!empty($mainData->item_name)?$mainData->item_name:"");
        ?>
        <table class="table item-list-bb">
            <tr>
                <td><b>Report No. : </b><?=!empty($mainData->report_number)?$mainData->report_number:""?></td>
                <td><b>Issue Date : </b><?=!empty($mainData->report_date)?formatDate($mainData->report_date):""?></td>
                <td><b>Rev No. : </b><?=!empty($mainData->rev_no)?$mainData->rev_no:""?></td>
                <td><b>Rev Date : </b><?=!empty($mainData->testing_date)?formatDate($mainData->testing_date):""?></td>
            </tr>
            <tr>
                <td colspan="2" style="width:50%"><b>Customer : </b><?=!empty($mainData->party_name)?$mainData->party_name:""?></td>
                <td colspan="2" style="width:50%"><b>Component Description : </b><?=!empty($full_name)?$full_name:$item_code.' '.$item_name?></td>
            </tr>
            <tr>
                <td><b>Die No. : </b><?=!empty($mainData->item_code)?$mainData->item_code:""?></td>
                <td><b>Drawing No. : </b><?=!empty($mainData->drawing_no)?$mainData->drawing_no:""?></td>
                <td><b>Material : </b><?=!empty($mainData->material_grade)?$mainData->material_grade:""?></td>
                <td><b>PO No. & PO Line : </b><?=!empty($mainData->po_no)?$mainData->po_no:""?><?=!empty($mainData->instrument)?" & ".$mainData->instrument:""?></td>
            </tr>
        </table>

        <table class="table item-list-bb" style="margin-top:5px;">
            <tr>
                <th style="width:15%">Component Wt. (kg)</th>
                <th style="width:15%">Balancing done at Speed (RPM)</th>
                <th style="width:13%">Diameter</th>
                <th style="width:10%">Balancing grade Quality (G)</th>
                <th style="width:12%">Single plane Reuired Max (g-cm)</th>
                <th style="width:35%">Reference Std.</th>
            </tr>
            <tr class="text-center">
                <td><?=(!empty($mainData->calibration_status) ? $mainData->calibration_status : "")?></td>
                <td><?=(!empty($mainData->test_method) ? $mainData->test_method : "")?></td>
                <td><?=(!empty($mainData->req_hardness) ? $mainData->req_hardness : "")?></td>
                <td>6.3</td>
                <td></td>
                <td>Balance per ISO 1940, Grade 6.3 requirement, Unable achieved is within acceptable.</td>
            </tr>
        </table>

        <table class="table item-list-bb" style="margin-top:5px;">
            <tr>
                <th style="width:10%">SR. No.</th>
                <th style="width:15%">Component Sr. No.</th>
                <th style="width:15%">Residual Unbalance</th>
                <th style="width:30%">Operator Sign.</th>
                <th style="width:30%">Supervisor Sign.</th>
            </tr>
            <?php
				$i=1;
				if(!empty($transData)):
					foreach($transData as $row):

						echo '<tr>';
							echo '<td class="text-center">'.$i++.'</td>';
							echo '<td class="text-center">'.$row->hardness.'</td>';
							echo '<td class="text-center">'.$row->res_unbalance.'</td>';
							echo '<td class="text-left">'.(!empty($row->operator)? $row->operatorName :"" ).'</td>';
							echo '<td class="text-left">'.(!empty($row->supervisor)? $row->supervisorName :"" ).'</td>';
						echo '</tr>';
					endforeach;
				endif;
			?>
        </table>
		
	</div>
</div>