<?php

    $gender1 = '';
    $gender2 = '';
    if($empData->emp_gender== 'Female')
    {
        $gender1 = 'Her';
        $gender2 = 'She';
        $gender3 = 'Her';
    }
    else
    {
        $gender1 = 'His';
        $gender2 = 'He';
        $gender3 = 'him';
    }
    $dateFormat = 'j<\s\up>S</\s\up> M Y';
    $toDate = (!empty($empData->emp_relieve_date)) ? formatDate($empData->emp_relieve_date,$dateFormat) : date($dateFormat);
    $relieve_date = (!empty($empData->emp_relieve_date)) ? $empData->emp_relieve_date : date('Y-m-d');
    $joining = date_create($empData->emp_joining_date);
    $relieve = date_create($relieve_date);
    $diff = date_diff($joining,$relieve);
    
?>
<div style="padding: 0px 20px 0px 20px;text-align:justify;" >
    <div class="row" >
    	<div class="col-12" style="font-family:'Times New Roman';">
            <h2 class="text-right"><b>Date : <?=date('j<\s\up>S</\s\up> M Y')?></u></h2>
            <h2 class="text-center" style="font-size:18px;letter-spacing:1px;"><b><u>EXPERIENCE CERTIFICATE</u></b></h2>
            <h2 class="text-center" style="margin-bottom:30px;letter-spacing:1px;"><b><u>To Whomsoever It May Concern</u></b></h2>

           

            <p style="text-indent:30px;">This is to certify that <b><?=$empData->emp_name?></b> is employed with our Company <b><?=$companyData->company_name?></b> from <u><b><?=formatDate($empData->emp_joining_date, $dateFormat)?></b></u> to <u><b><?=$toDate?></b></u> as <u><b><?=$empData->title?></b></u> for a period of <?= $diff->format("%y Years, %m Months, %d Days") ?>. </p>
            <p><?=($empRes != '')? $empRes:$empResMain->exp_responsibilities;?> </p>
            <p><?= $gender1 ?> Exposure in these areas is very good. During <?= $gender1 ?> tenure with us, <?= $gender2 ?> ably handled major responsibilities and found <?= $gender3 ?> to be hardworking and very productive.</p>
    
            <p>We have found <?= $gender3 ?> to be self-starter who is motivated, duty bound, and a highly committed team player with strong conceptual knowledge.</p>
    		<p>We at <b><?=$companyData->company_name?></b> Wish <?= $gender3 ?> all success in <?= $gender1 ?> future endeavors.</p>
    		
    		<table style="margin-top:50mm;">
    		    <tr>
    		        <td style="width:50%;"></td>
    		        <td class="text-center">For <b><?=$companyData->company_name?></b></td>
    		    </tr>
    		    <tr><td height="40" colspan="2"></td></tr>
    		    <tr>
    		        <td></td><td class="text-center fs-14"><b>(Authorised Signatury)</b></td>
    		    </tr>
    		</table>
    		
    	</div>
    </div>
</div>