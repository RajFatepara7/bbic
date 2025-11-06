<!-- <html>
    <head>
        <title>Salary Slip</title>
    </head>
    <body> -->
        <table style="border-bottom:1px solid black; margin-top: 5px;">
            <tr>
                <th colspan="3">
                    APPLIED AUTO PARTS PVT.LTD.
                </th>
            </tr>
            <tr>
                <td><small>P.NO:1608-10,LODHIKA GIDC,METODA,KALAVAD ROAD,RAJKOT</small></td>
                <td class="text-right"><small>ESI NO : N.A.<small></td>
                <td class="text-right"><small>P.F.NO : GJ/42815</small></td>
            </tr>
        </table>

        <table style="margin-top:2px; border-bottom:1px solid black;">
            <tr class="">
                <th class="text-left" style="width:33%;"><?=$slip_no?></th>
                <th class="text-center" style="width:34%;">PAY - SLIP</th>
                <th class="text-right" style="width:33%;">Form IV B [ Rule 26 (2) ]</th>
            </tr>
        </table>

        <table class="table item-list-bb" style="margin-top: 5px;">
           <tr>
               <th class="text-left">Name </th>
               <td class="text-left" colspan="5"><?=$salaryData->emp_name?></td>
               <th class="text-left">Month</th>
               <td><?=date("M-Y",strtotime($salaryData->month))?></b></td>
           </tr>
           <tr>
               <th class="text-left">Category</th>
               <td><?=$salaryData->emp_category_name?></td>
               <th class="text-left">Desg.</th>
               <td colspan="3"><?=$salaryData->emp_designation_name?></td>
               <th class="text-left">Date of Slip</th>
               <td><?=formatDate($salaryData->entry_date)?></td>
           </tr>
           <tr>
               <th class="text-left">EPF No </th>
               <td><?=$salaryData->pf_no?></td>
               <th class="text-left">UAN.</th>
               <td><?=$salaryData->uan_no?></td>
               <th class="text-left">ESI No.</th> 
               <td>N.A.</td>
               <th class="text-left">Date of Pymt</th>
               <td>-</td>
           </tr>
        </table>

        <table class="table item-list-bb" style="margin-top: 5px;">
           <tr>
               <th class="text-left">Mini. Wage </th>
               <td colspan="3"><?=$salaryData->basic?></td>
               <th class="text-left">Act. Wage</th>
               <td colspan="3"><?=$salaryData->total_earning?></td>
           </tr>
           <tr>
               <th class="text-left">Pr. Days</th>
               <td style="width:12%"><?=$salaryData->present_days?></td>
               <th class="text-left">Ab.</th>
               <td style="width:12%"><?=$salaryData->absent_days?></td>
               <th class="text-left">E.L.</th>
               <td style="width:12%"><?=$salaryData->el?></td>
               <th class="text-left">W.O.</th>
               <td style="width:12%"><?=getDaysCountInCurrentMonth('Wednesday',$salaryData->month)?></td>
           </tr>
        </table>

        <table class="table item-list-bb" style="margin-top: 5px;">
            <tr>
                <th class="text-center bg-light-grey" colspan="2">Income</th>
                <th class="text-center bg-light-grey" colspan="2">Deduction</th>
            </tr>

            <?php 
                $earning_data = []; 
                foreach($salaryData->earning_data as $row):
                    $earning_data[] = [
                        'head_name' => $row->head_name,
                        'amount' => $row->amount
                    ];
                endforeach;

                $deduction_data = []; 
                foreach($salaryData->deduction_data as $row):
                    $deduction_data[] = [
                        'head_name' => $row->head_name,
                        'amount' => $row->amount
                    ];
                endforeach;

                $deduction_data[] = [
                    'head_name' => "Loan",
                    'amount' => $salaryData->emi_amount
                ];

                $deduction_data[] = [
                    'head_name' => "Advance",
                    'amount' => $salaryData->advance_deduction
                ];

                $countEdata = count($earning_data);
                $countDdata = count($deduction_data);
                $totalRow = 0;
                if($countEdata > $countDdata) : $totalRow = $countEdata; else: $totalRow = $countDdata; endif;
                for($i=0;$i<$totalRow;$i++): 
                    echo '<tr>
                        <th class="text-left" style="width:20%;">'.(isset($earning_data[$i])?$earning_data[$i]['head_name']:"").'</th>
                        <td>'.(isset($earning_data[$i])?$earning_data[$i]['amount']:"").'</td>
                        
                        <th class="text-left" style="width:20%;">'.(isset($deduction_data[$i])?$deduction_data[$i]['head_name']:"").'</th>
                        <td>'.(isset($deduction_data[$i])?$deduction_data[$i]['amount']:"").'</td>
                    </tr>';
                endfor;
            ?>

            <tr>
                <th class="text-left bg-light-grey">Gross</th>
                <th class="bg-light-grey"><?=$salaryData->total_earning?></th>

                <th class="text-left bg-light-grey">Deduction</th>
                <th class="bg-light-grey"><?=$salaryData->total_deduction?></th>
            </tr>
            <tr>
                <th class="bg-light-grey" colspan="4">Net Salary : <?=$salaryData->net_salary?></th>
            </tr>
        </table>

        <table style="margin-top:15px;">
            <tr>
                <td class="fs-11 text-center">____________________</td>
                <td class="fs-11 text-center">____________________</td>
            <tr>
            <tr>
                <td class="fs-11 text-center">Prepared by</td>
                <td class="fs-11 text-center">Employee Sign</td>
            </tr>
        </table>

        <table style="margin-top:5px; border-top:1px solid black;">
            <tr>
                <td class="fs-11 ">This is system generated slip. Signature does not required.</td>
                <td class="fs-11 text-center">Support Democracy Cast Your Vote</td>
            </tr>
        </table>
    <!-- </body>
</html> -->