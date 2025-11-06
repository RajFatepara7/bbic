<?php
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
            <h2 class="text-center" style="font-size:18px;letter-spacing:1px;"><b><u> RESIGNATION LETTER</u></b></h2>
            <P>DATE : <br>To,<br>The Director Sir,<br>BB Investment Casting Rajkot (Gujrat)</P><br>
            <p>Dear Sir,<br><br>I am writing to inform you of my Resignation from Position  <?= (!empty($empData->emp_designation) ? $empData->emp_designation : '' ) ?><br><br>Please accept this letter as notice that I will be resigning from my job at B.B.INVESTMENT CASTING. My final day in the office with be ___________________________________________ <br><br>Thank You for the support and the opportunities you have provide me over the last <?= $diff->format("%y Years") ?> You and Our team have create a climate that makes it a pleasure to come to work each morning <br><br>Sincerely,</p>
    	</div>
    </div>
</div>