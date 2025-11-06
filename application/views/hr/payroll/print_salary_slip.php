<table class="m-t-5">
    <tr>
        <th rowspan="2">
            <img src="<?=base_url("assets/images/icon.png")?>" >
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
        <td colspan="3">: <?=$salaryData->emp_name?></td>
    </tr>

    <tr>
        <th class="text-left p-l-5 border-left" style="width:23%;">Mode of Payment</th>
        <td style="width:27%;">: <?=$salaryData->sal_pay_mode?></td>
        
        <th class="text-left p-l-5 border-left">Bank Name</th>
        <td>: <?=$salaryData->bank_name?></td>
    </tr>

    <tr>
        <th class="text-left p-l-5">Designation</th>
        <td>: <?=$salaryData->emp_designation_name?></td>

        <th class="text-left p-l-5 border-left">Bank A/c No.</th>
        <td>: <?=$salaryData->account_no?></td>
    </tr>

    <tr>
        <th class="text-left p-l-5">Department</th>
        <td>: <?=$salaryData->dept_name?></td>

        <th class="text-left p-l-5 border-left">IFSC Code</th>
        <td>: <?=$salaryData->ifsc_code?></td>
    </tr>

    <tr>
        <th class="text-left p-l-5">On Roll Date</th>
        <td>: <?=(!empty($salaryData->on_role_date))?formatDate($salaryData->on_role_date):""?></td>

        <th class="text-left p-l-5 border-left">EPF A/C No</th>
        <td>: <?=(!empty($salaryData->pf_no))?"GJ/42815/".$salaryData->pf_no:""?></td>
    </tr>

    <tr>
        <th class="text-left p-l-5">Employee Category</th>
        <td>: <?=$salaryData->emp_category_name?></td>

        <th class="text-left p-l-5 border-left">ESI No.</th>
        <td>: N/A</td>
    </tr>

    <tr>
        <th class="text-left p-l-5"></th>
        <td></td>

        <th class="text-left p-l-5 border-left">UAN No.</th>
        <td>: <?=$salaryData->uan_no?></td>
    </tr>

    <tr>
        <th class="text-left border-top p-l-5">Total Working Days</th>
        <td class="border-top">: <?=floatval($salaryData->total_days)?></td>        

        <th class="text-left p-l-5 border-top border-left">Actual Gross Salary</th>
        <td class="border-top">: <?=floatval($salaryData->gross_pay)?></td>        
    </tr>

    <tr>
        <th class="text-left p-l-5">Weekly Off Days</th>
        <td>: <?=floatval($salaryData->week_off)?></td>
        
        <th class="text-left p-l-5 border-left">Pay Days</th>
        <td>: <?=floatval($salaryData->working_days)?></td>        
    </tr>

    <tr>
        <th class="text-left p-l-5">Present Days</th>
        <td>: <?=floatval($salaryData->present_days)?></td>

        <th class="text-left p-l-5 border-left"><?=($salaryData->emp_category == 1)?"EL Opening":""?></th>
        <td><?=($salaryData->emp_category == 1)?": ".$salaryData->opening_el:""?></td>        
    </tr>

    <tr>
        <th class="text-left p-l-5">Half Present Days</th>
        <td>: <?=floatval($salaryData->half_present_days)?></td>
                
        <th class="text-left p-l-5 border-left"><?=($salaryData->emp_category == 1)?"EL Allotted":""?></th>
        <td><?=($salaryData->emp_category == 1)?": ".$salaryData->allotted_el:""?></td>
    </tr>

    <tr>
        <th class="text-left p-l-5">Absent</th>
        <td>: <?=floatval($salaryData->absent_days)?></td>        

        <th class="text-left p-l-5 border-left"><?=($salaryData->emp_category == 1)?"EL Availed":""?></th>
        <td><?=($salaryData->emp_category == 1)?": ".$salaryData->used_el:""?></td>
    </tr>

    <tr>
        <th class="text-left p-l-5">Public Holiday</th>
        <td>: 0</td>

        <th class="text-left p-l-5 border-left"><?=($salaryData->emp_category == 1)?"EL Closing":""?></th>
        <td><?=($salaryData->emp_category == 1)?": ".(($salaryData->opening_el + $salaryData->allotted_el) - $salaryData->used_el):""?></td>
    </tr>

    <?php
        $emiAmount = 0;
        foreach($salaryData->loan_data as $row):
            if(floatval($row->amount) > 0):
                echo '<tr>
                    <th class="text-left border-top p-l-5">Loan No & Date</th>
                    <td class="border-top">: '.$row->loan_no.' ('.formatDate($row->loan_date).')</td>
            
                    <th class="text-left p-l-5 border-top border-left">Loan Op. Balance</th>
                    <td class="border-top">: '.floatval($row->loan_amount).'</td>
                </tr>
            
                <tr>
                    <th class="text-left p-l-5">Loan Amount</th>
                    <td>: '.floatval($row->sanctioned_amount).'</td>
            
                    <th class="text-left p-l-5 border-left">Loan Cl. Balance</th>
                    <td>: '.floatval($row->loan_amount - $row->amount).'</td>
                </tr>';
                $emiAmount += $row->amount;
            endif;
        endforeach;

        $adsAmount = 0;
        foreach($salaryData->advance_data as $row):
            if(floatval($row->amount) > 0):
                echo '<tr>
                    <th class="text-left border-top p-l-5">Advance No & Date</th>
                    <td class="border-top">: '.$row->vou_no.' ('.formatDate($row->entry_date).')</td>
            
                    <th class="text-left p-l-5 border-top border-left">Advance Op. Balance</th>
                    <td class="border-top">: '.floatval($row->advance_amount).'</td>
                </tr>
            
                <tr>
                    <th class="text-left p-l-5">Advance Amount</th>
                    <td>: '.floatval($row->sanctioned_amount).'</td>
            
                    <th class="text-left p-l-5 border-left">Advance Cl. Balance</th>
                    <td>: '.floatval($row->advance_amount - $row->amount).'</td>
                </tr>';
                $adsAmount += $row->amount;
            endif;
        endforeach;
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

        if($emiAmount > 0):
            $deduction_data[] = [
                'head_name' => "Loan EMI",
                'amount' => $emiAmount
            ];
        endif;

        if($adsAmount > 0):
            $deduction_data[] = [
                'head_name' => "Advance",
                'amount' => $adsAmount
            ];
        endif;

        $countEdata = count($earning_data);
        $countDdata = count($deduction_data);
        $totalRow = 0;
        if($countEdata > $countDdata) : $totalRow = $countEdata; else: $totalRow = $countDdata; endif;
        for($i=0;$i<$totalRow;$i++): 
            echo '<tr>
                <th class="text-left p-l-5">'.(isset($earning_data[$i])?$earning_data[$i]['head_name']:"").'</th>
                <td>'.(isset($earning_data[$i])?": ".$earning_data[$i]['amount']:"").'</td>
                
                <th class="text-left p-l-5 border-left">'.(isset($deduction_data[$i])?$deduction_data[$i]['head_name']:"").'</th>
                <td>'.(isset($deduction_data[$i])?": ".$deduction_data[$i]['amount']:"").'</td>
            </tr>';
        endfor;
    ?>

    <tr>
        <th class="text-left border-top p-l-5 bg-light-grey">Gross Payable Salary</th>
        <td class="border-top bg-light-grey">: <?=$salaryData->total_earning?></td>

        <th class="text-left p-l-5  border-top border-left  bg-light-grey">Total Deduction</th>
        <td class="border-top bg-light-grey">: <?=$salaryData->total_deduction?></td>
    </tr>

    <tr>
        <th class="border-top bg-light-grey" colspan="4">Net Payable Salary : <?=$salaryData->net_salary?></th>
    </tr>

    <tr>
        <th class="border-top bg-light-grey" colspan="4">Net Payable Salary In Words : <?=(!empty(floatval($salaryData->net_salary)))?"Rupees ".numToWordEnglish(sprintf('%.2f',$salaryData->net_salary)):""?></th>
    </tr>
    
    <tr>
        <td class="border-top text-center" colspan="4">
            ** This pay-slip is a system generated. Hence, no signature is required. This pay-slip contains “Private & Confidential” Information, so strictly forbidden to disclosed. (Printed Date: <?=date("d-m-Y h:i:s A")?>)
        </td>
    </tr>
</table>