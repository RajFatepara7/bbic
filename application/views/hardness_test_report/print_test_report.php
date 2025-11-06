<div class="row">
	<div class="col-12">

        <table class="table item-list-bb">
            <tr class="bg-light">
                <th colspan="2">HARDNESS TESTING <br> REPORT</th>
            </tr>
            <tr>
                <td style="width:50%"><b>Name of the Customer :- </b><?=!empty($mainData->party_name)?$mainData->party_name:''?></td>
                <td style="width:50%"><b>Report No :- </b><?=!empty($mainData->report_number)?$mainData->report_number:''?></td>
            </tr>
            <tr>
                <td><b>Date of Reporting :- </b><?=!empty($mainData->report_date)?formatDate($mainData->report_date):''?></td>
                <td><b>Date of Testing :- </b><?=!empty($mainData->testing_date)?formatDate($mainData->testing_date):''?></td>
            </tr>
        </table>

        <?php
        $full_name = (!empty($mainData->full_name)?$mainData->full_name:"");
        $item_code = (!empty($mainData->item_code)?$mainData->item_code:"");
        $item_name = (!empty($mainData->item_name)?$mainData->item_name:"");
        ?>
        <table class="table table-bordered" style="margin-top:5px;">
            <tr>
                <td style="font-size:12px;width:20%"><b>Die No.</b></td>
                <td style="width:80%"> : <?=!empty($mainData->item_code)?$mainData->item_code:''?></td>
            </tr>
            <tr>
                <td style="font-size:12px;"><b>Part Description</b></td>
                <td> : <?=!empty($full_name)?$full_name:$item_code.' '.$item_name?></td>                
            </tr>
            <tr>  
                <td style="font-size:12px;"><b>PO No.</b></td>
                <td> : <?=!empty($mainData->po_no)?$mainData->po_no:''?></td>              
            </tr>
            <tr> 
                <td style="font-size:12px;"><b>Heat No.</b></td>
                <td> : <?=!empty($mainData->batch_no)?$mainData->batch_no:''?></td>               
            </tr>
            <tr>  
                <td style="font-size:12px;"><b>Materials</b></td>
                <td> : <?=!empty($mainData->material_grade)?$mainData->material_grade:''?></td>              
            </tr>
            <tr>  
                <td style="font-size:12px;"><b>PO Qty.</b></td>
                <td> : <?=!empty($mainData->po_qty)?floatval($mainData->po_qty):''?></td>              
            </tr>
            <tr>  
                <td style="font-size:12px;"><b>Dispatch Qty.</b></td>
                <td> : <?=!empty($mainData->dispatch_qty)?floatval($mainData->dispatch_qty):''?></td>              
            </tr>
            <tr>   
                <td style="font-size:12px;"><b>Instrument Utilized</b></td>
                <td> : <?=!empty($mainData->instrument)?$mainData->instrument:''?></td>             
            </tr>
            <tr>
                <td style="font-size:12px;"><b>Calibration Status</b></td>
                <td> : <?=!empty($mainData->calibration_status)?$mainData->calibration_status:''?></td>                
            </tr>
            <tr>  
                <td style="font-size:12px;"><b>Test Method</b></td>
                <td> : <?=!empty($mainData->test_method)?$mainData->test_method:''?></td>              
            </tr>
        </table>

        <table class="table item-list-bb" style="margin-top:5px;">
            <tr class="bg-light">
                <th colspan="3">TESTING RESULT</th>
            </tr>
            <tr>
                <th style="width:20%">Sample Location</th>
                <th style="width:40%">Hardness <br> HRC / HB</th>
                <th style="width:40%">Requirement Hardness HRC / HB</th>
            </tr>
            <?php
            if(!empty($transData)):
                $i=1;$totalSum=0;$avg=0;
                foreach($transData as $row):
            ?>
                    <tr class="text-center">
                        <td><?=$i?></td>
                        <td><?=$row->hardness?></td>
                        <?php if($i==1){ ?>
                        <td rowspan="<?=count($transData)+1?>"><?=!empty($mainData->req_hardness)?$mainData->req_hardness:''?></td>
                        <?php } ?>
                    </tr>
            <?php
                $totalSum += $row->hardness;
                $i++;
                endforeach;
                $avg = $totalSum/count($transData);
            ?>
            <tr class="text-center">
                <th>Avg Hardness</th>
                <td><?=!empty($avg)?round($avg,2):0?></td>
            </tr>
                <?php 
                endif;
                ?>
            <tr>
                <th>Remarks</th>
                <td colspan="2"><?=!empty($mainData->remark)?$mainData->remark:''?></td>
            </tr>
        </table>		
		
	</div>
</div>