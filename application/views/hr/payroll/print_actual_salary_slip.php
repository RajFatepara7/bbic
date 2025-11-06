<table class="m-t-5">
    <tr>
        <th rowspan="2">
            <img src="<?=base_url("assets/images/icon.png")?>" style="width:10%;">
        </th>
        <th class="fs-25"><?=$companyInfo->company_name?></th>
    </tr>
    <tr>
        <td class="text-center">
            <?=$companyInfo->company_address?><br>
            <!-- Email : hr@applied.co.in Mobile No.: +91 82380 90587 -->
        </td>
    </tr>
</table>

<table>
    <tr>
        <th colspan="2" class="fs-20 text-center border-bottom border-top bg-light-grey">
            <!-- POINT CALCULATION FOR THE MONTH OF <?=date("F Y",strtotime($salaryData->month))?> -->
            PAY-SLIP FOR THE MONTH OF <?=date("F Y",strtotime($salaryData->month))?> Form IV B [ Rule 26(2) ]
        </th>        
    </tr>
    <tr>
        <th class="text-left">Emp Code : <?=$salaryData->emp_code?></th>
        <th class="text-right">Date Of Slip : <?=formatDate($salaryData->entry_date)?></th>
    </tr>
</table>

<table class="table-bordered">
    <tr>
        <th class="text-left p-l-5" style="width:23%;">Employee Name</th>
        <td style="width:27%;"><?=$salaryData->emp_name?></td>

        <th class="text-left p-l-5 border-left" style="width:23%;">Mode of Payment</th>
        <td style="width:27%;"><?=$salaryData->sal_pay_mode?></td>
    </tr>

    <tr>
        <th class="text-left p-l-5">Designation</th>
        <td><?=$salaryData->emp_designation_name?></td>

        <th class="text-left p-l-5 border-left">Bank Name</th>
        <td><?=$salaryData->bank_name?></td>
    </tr>

    <tr>
        <th class="text-left p-l-5">Department</th>
        <td><?=$salaryData->dept_name?></td>

        <th class="text-left p-l-5 border-left">Bank A/c No.</th>
        <td><?=$salaryData->account_no?></td>
    </tr>

    <tr>
        <th class="text-left p-l-5">On Roll Date</th>
        <td><?=(!empty($salaryData->on_role_date))?formatDate($salaryData->on_role_date):""?></td>

        <th class="text-left p-l-5 border-left">IFSC Code</th>
        <td><?=$salaryData->ifsc_code?></td>
    </tr>

    <tr>
        <th class="text-left p-l-5">Employee Category</th>
        <td><?=$salaryData->emp_category_name?></td>

        <th class="text-left p-l-5 border-left">EPF A/C No</th>
        <td><?=(!empty($salaryData->pf_no))?$salaryData->pf_no:""?></td>
    </tr>

    <tr>
        <th class="text-left p-l-5"></th>
        <td></td>

        <th class="text-left p-l-5 border-left">ESI No.</th>
        <td>N/A</td>
    </tr>

    <tr>
        <th class="text-left p-l-5"></th>
        <td></td>

        <th class="text-left p-l-5 border-left">UAN No.</th>
        <td><?=$salaryData->uan_no?></td>
    </tr>

    <tr>
        <th class="bg-light-grey border-top border-bottom" colspan="4">Attendance Detail</th>
    </tr>
    <?php if($salaryData->emp_category == 1): ?>
    <tr>
        <th class="text-left border-top p-l-5">Total Working Days</th>
        <td class="border-top"><?=floatval($salaryData->total_days)?></td>        

        <th class="text-left p-l-5 border-top border-left">Actual Gross Salary</th>
        <td class="border-top"><?=floatval($salaryData->org_gross_pay)?></td>        
    </tr>

    <tr>
        <th class="text-left p-l-5">Weekly Off Days</th>
        <td><?=floatval($salaryData->week_off)?></td>
        
        <th class="text-left p-l-5 border-left">Pay Days</th>
        <td><?=floatval($salaryData->working_days)?></td>        
    </tr>

    <tr>
        <th class="text-left p-l-5">Present Days</th>
        <td><?=floatval($salaryData->present_days)?></td>

        <th class="text-left p-l-5 border-left">Daily Wages</th>
        <td><?=floatval($salaryData->wage)?></td>        
    </tr>

    <tr>
        <th class="text-left p-l-5">Half Present Days</th>
        <td><?=floatval($salaryData->half_present_days)?></td>
                
        <th class="text-left p-l-5 border-left">Hourly Rate</th>
        <td><?=floatval($salaryData->r_hr)?></td>   
    </tr>

    <tr>
        <th class="text-left p-l-5">Absent</th>
        <td><?=floatval($salaryData->absent_days)?></td>        

        <th class="text-left p-l-5 border-left"></th>
        <td></td>   
    </tr>

    <tr>
        <th class="text-left p-l-5">Total Working Hours</th>
        <td><?=floatval($salaryData->total_wh)?></td>

        <th class="text-left p-l-5 border-left"></th>
        <td></td>   
    </tr>
    <?php else: ?>
    <tr>
        <th class="text-left border-top p-l-5">Total Working Hours</th>
        <td class="border-top"><?=floatval($salaryData->total_wh)?></td>        

        <th class="text-left p-l-5 border-top border-left">Daily Wages</th>
        <td class="border-top"><?=floatval($salaryData->wage)?></td>        
    </tr>

    <tr>
        <th class="text-left p-l-5">Days Came at Work</th>
        <td><?=floatval($salaryData->present_days)?></td>
        
        <th class="text-left p-l-5 border-left">Hourly Rate</th>
        <td><?=floatval($salaryData->r_hr)?></td>        
    </tr>

    <tr>
        <th class="text-left p-l-5"></th>
        <td></td>
        
        <th class="text-left p-l-5 border-left">Transport/Day</th>
        <td><?=floatval($salaryData->traveling_charge)?></td>        
    </tr>
    <?php endif; ?>

    <?php
        $emiAmount = $orgEmiAmount = 0;$loanHtml = '';
        foreach($salaryData->loan_data as $row):
            if(floatval($row->org_amount) > 0):
                $loanHtml .= '<tr>
                    <th class="text-left border-top p-l-5">Loan No & Date</th>
                    <td class="border-top">'.$row->loan_no.' ('.formatDate($row->loan_date).')</td>
            
                    <th class="text-left p-l-5 border-top border-left">Loan Op. Balance</th>
                    <td class="border-top">'.floatval($row->loan_amount).'</td>
                </tr>
            
                <tr>
                    <th class="text-left p-l-5">Loan Amount</th>
                    <td>'.floatval($row->sanctioned_amount).'</td>
            
                    <th class="text-left p-l-5 border-left">Loan Cl. Balance</th>
                    <td>'.floatval($row->loan_amount - $row->org_amount).'</td>
                </tr>';
                $orgEmiAmount += $row->org_amount;
            endif;
        endforeach;

        if($orgEmiAmount > 0):
            echo '<tr>
                <th class="bg-light-grey border-top border-bottom" colspan="4">Loan Detail</th>
            </tr>';
            echo $loanHtml;
        endif;

        $adsAmount = $orgAdsAmount = 0;$advanceHtml = '';
        foreach($salaryData->advance_data as $row):
            if(floatval($row->org_amount) > 0):
                $advanceHtml .= '<tr>
                    <th class="text-left border-top p-l-5">Advance No & Date</th>
                    <td class="border-top">'.$row->vou_no.' ('.formatDate($row->entry_date).')</td>
            
                    <th class="text-left p-l-5 border-top border-left">Advance Op. Balance</th>
                    <td class="border-top">'.floatval($row->advance_amount).'</td>
                </tr>
            
                <tr>
                    <th class="text-left p-l-5">Advance Amount</th>
                    <td>'.floatval($row->sanctioned_amount).'</td>
            
                    <th class="text-left p-l-5 border-left">Advance Cl. Balance</th>
                    <td>'.floatval($row->advance_amount - $row->org_amount).'</td>
                </tr>';
                $orgAdsAmount += $row->org_amount;
            endif;
        endforeach;

        if($orgAdsAmount > 0):
            echo '<tr>
                <th class="bg-light-grey border-top border-bottom" colspan="4">Advance Detail</th>
            </tr>';
            echo $advanceHtml;
        endif;
    ?>
    
    <tr>
        <th class="bg-light-grey border-top border-bottom" colspan="2">Income</th>

        <th class="bg-light-grey border-top  border-bottom border-left" colspan="2">Deductions</th>
    </tr>

    <?php 
        $earning_data = []; 
        foreach($salaryData->earning_data as $row):
            $earning_data[] = [
                'head_name' => $row->head_name,
                'amount' => $row->org_amount
            ];
        endforeach;

        $deduction_data = []; 
        foreach($salaryData->deduction_data as $row):
            $deduction_data[] = [
                'head_name' => $row->head_name,
                'amount' => $row->org_amount
            ];
        endforeach;

        if($orgEmiAmount > 0):
            $deduction_data[] = [
                'head_name' => "Loan EMI",
                'amount' => $orgEmiAmount
            ];
        endif;

        if($orgAdsAmount > 0):
            $deduction_data[] = [
                'head_name' => "Advance",
                'amount' => $orgAdsAmount
            ];
        endif;

        $countEdata = count($earning_data);
        $countDdata = count($deduction_data);
        $totalRow = $totalEarning = $totalDeduction = 0;
        if($countEdata > $countDdata) : $totalRow = $countEdata; else: $totalRow = $countDdata; endif;
        for($i=0;$i<$totalRow;$i++): 
            echo '<tr>
                <th class="text-left p-l-5">'.(isset($earning_data[$i])?$earning_data[$i]['head_name']:"").'</th>
                <td>'.(isset($earning_data[$i])?$earning_data[$i]['amount']:"").'</td>
                
                <th class="text-left p-l-5 border-left">'.(isset($deduction_data[$i])?$deduction_data[$i]['head_name']:"").'</th>
                <td>'.(isset($deduction_data[$i])?$deduction_data[$i]['amount']:"").'</td>
            </tr>';
        endfor;
    ?>

    <tr>
        <th class="text-left border-top p-l-5 bg-light-grey">Gross Payable Salary</th>
        <td class="border-top bg-light-grey"><?=$salaryData->org_total_earning?></td>

        <th class="text-left p-l-5  border-top border-left  bg-light-grey">Total Deduction</th>
        <td class="border-top bg-light-grey"><?=$salaryData->org_total_deduction?></td>
    </tr>

    <tr>
        <th class="border-top bg-light-grey" colspan="4">Net Payable Salary : <?=$salaryData->actual_sal?></th>
    </tr>

    <tr>
        <th class="border-top bg-light-grey" colspan="4">Net Payable Salary In Words : <?=(!empty(floatval($salaryData->actual_sal)))?"Rupees ".numToWordEnglish(sprintf('%.2f',$salaryData->actual_sal)):""?></th>
    </tr>
    
    <tr>
        <td class="border-top text-center" colspan="4">
            ** This pay-slip is a system generated. Hence, no signature is required. This pay-slip contains “Private & Confidential” Information, so strictly forbidden to disclosed. (Printed Date: <?=date("d-m-Y h:i:s A")?>)
        </td>
    </tr>
</table>

<table class="table table-bordered item-list-bb m-t-10">
    <tr>
        <th class="text-left">Day</th>
        <?php
            $wh_data = (!empty($salaryData->wh_date_wise))?json_decode($salaryData->wh_date_wise,false):array();
            $wh = $ot = $eh = $th = "";
            for($i=1;$i<=$salaryData->total_days;$i++):
                echo '<th class="text-center">'.$i.'</th>';                
                $wh .= (isset($wh_data->{$i}))?'<td class="text-center">'.s2hi($wh_data->{$i}->wh).'</td>':'<td class="text-center">0</td>';
                $ot .= (isset($wh_data->{$i}))?'<td class="text-center">'.s2hi($wh_data->{$i}->ot).'</td>':'<td class="text-center">0</td>';
                $eh .= (isset($wh_data->{$i}))?'<td class="text-center">'.s2hi($wh_data->{$i}->ex_mins).'</td>':'<td class="text-center">0</td>';
                $th .= (isset($wh_data->{$i}))?'<td class="text-center">'.s2hi($wh_data->{$i}->twh).'</td>':'<td class="text-center">0</td>';
            endfor;
        ?>
    </tr>

    <tr>
        <th class="text-left">WH</th>
        <?=$wh?>
    </tr>

    <tr>
        <th class="text-left">OT</th>
        <?=$ot?>
    </tr>

    <tr>
        <th class="text-left">EH</th>
        <?=$eh?>
    </tr>

    <tr>
        <th class="text-left">TH</th>
        <?=$th?>
    </tr>
</table>