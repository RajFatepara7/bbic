<div class="row">
	<div class="col-12">

        <table class="table item-list-bb">
            <tr class="bg-light">
                <th height="30" colspan="2">Hydro Pressure Test Report</th>
            </tr>
            <tr class="text-left">
                <th style="width:30%">Report No. & Report Date</th>
                <td style="width:70%"><?=!empty($mainData->report_number)?$mainData->report_number:''?><?=!empty($mainData->report_date)?" & ".formatDate($mainData->report_date):''?></td>
            </tr>
            <tr class="text-left">
                <th>Customer</th>
                <td><?=!empty($mainData->party_name)?$mainData->party_name:''?></td>
            </tr>
            <tr class="text-left">
                <th>P.O. No. & P.O. Date</th>
                <td><?=!empty($mainData->po_no)?$mainData->po_no:''?><?=!empty($mainData->testing_date)?" & ".formatDate($mainData->testing_date):''?></td>
            </tr>
            <tr class="text-left">
                <th>Part Name & Drawing No.</th>
                <td><?=!empty($mainData->full_name)?$mainData->full_name:''?><?=!empty($mainData->drawing_no)?" & ".$mainData->drawing_no:''?></td>
            </tr>
            <tr class="text-left">
                <th>Material</th>
                <td><?=!empty($mainData->material_grade)?$mainData->material_grade:''?></td>
            </tr>
            <tr class="text-left">
                <th>Condition of Part</th>
                <?php
                $part='';
                if(!empty($mainData->part_condition) && $mainData->part_condition == 1){
                    $part='<img src="'.base_url('assets/images/check-square.png').'" style="width:15px;"> Casting
                    &nbsp;<img src="'.base_url('assets/images/uncheck-square.png').'" style="width:15px;"> Machined';
                }
                elseif(!empty($mainData->part_condition) && $mainData->part_condition == 2){
                    $part='<img src="'.base_url('assets/images/uncheck-square.png').'" style="width:15px;"> Casting
                    &nbsp;<img src="'.base_url('assets/images/check-square.png').'" style="width:15px;"> Machined';
                }
                ?>
                <td><?=!empty($mainData->part_condition)?$part:''?></td>
            </tr>
            <tr class="bg-light">
                <th height="30" colspan="2">System Test Details</th>
            </tr>
            <tr class="text-left">
                <th>Type of Test</th>
                <?php
                $test='';
                if(!empty($mainData->test_type) && $mainData->test_type == 1){
                    $test='<img src="'.base_url('assets/images/check-square.png').'" style="width:15px;"> Hydrostatic
                    &nbsp;<img src="'.base_url('assets/images/uncheck-square.png').'" style="width:15px;"> Pneumatic';
                }
                elseif(!empty($mainData->test_type) && $mainData->test_type == 2){
                    $test='<img src="'.base_url('assets/images/uncheck-square.png').'" style="width:15px;"> Hydrostatic
                    &nbsp;<img src="'.base_url('assets/images/check-square.png').'" style="width:15px;"> Pneumatic';
                }
                ?>
                <td><?=!empty($mainData->test_type)?$test:''?></td>
            </tr>
            <tr class="text-left">
                <th>Test Pressure</th>
                <td><?=!empty($mainData->instrument)?$mainData->instrument:''?></td>
            </tr>
            <tr class="text-left">
                <th>Test Temperature</th>
                <td><?=!empty($mainData->test_method)?$mainData->test_method:''?></td>
            </tr>
            <tr class="text-left">
                <th>Medium</th>
                <td><?=!empty($mainData->calibration_status)?$mainData->calibration_status:''?></td>
            </tr>
            <tr class="bg-light">
                <th height="30" colspan="2">Pressure Test Report</th>
            </tr>
            <tr class="text-left">
                <th>Holding Time for Casing</th>
                <td><?=!empty($mainData->req_hardness)?$mainData->req_hardness:''?></td>
            </tr>
            <tr class="text-left">
                <th>Test Results</th>
                <?php
                $result='';
                if(!empty($mainData->test_result) && $mainData->test_result == 1){
                    $result='<img src="'.base_url('assets/images/check-square.png').'" style="width:15px;"> Accepted
                    &nbsp;<img src="'.base_url('assets/images/uncheck-square.png').'" style="width:15px;"> Not Accepted';
                }
                elseif(!empty($mainData->test_result) && $mainData->test_result == 2){
                    $result='<img src="'.base_url('assets/images/uncheck-square.png').'" style="width:15px;"> Accepted
                    &nbsp;<img src="'.base_url('assets/images/check-square.png').'" style="width:15px;"> Not Accepted';
                }
                ?>
                <td><?=!empty($mainData->test_result)?$result:''?></td>
            </tr>
            <tr class="text-left">
                <th>Remarks</th>
                <td><?=!empty($mainData->remark)?$mainData->remark:''?></td>
            </tr>
        </table>		
		
	</div>
</div>