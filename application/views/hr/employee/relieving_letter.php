<?php
    $dateFormat = 'j<\s\up>S</\s\up> M Y';
    $toDate = (!empty($empData->emp_relieve_date)) ? formatDate($empData->emp_relieve_date,$dateFormat) : date($dateFormat);
?>
<div style="padding: 0px 20px 0px 20px;text-align:justify;" >
    <div class="row" >
    	<div class="col-12" style="font-family:'Times New Roman';">
            <h2 class="text-left"><b>Date : <?=date('j<\s\up>S</\s\up> M Y')?> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Ref. No.: BBIC/HR/RL/23-24/03</u></h2>
            <p><b>To,</b><br><b>Mr./Mrs. <?=$empData->emp_name?></b><br><br><h2 class="text-center" style="font-size:18px;letter-spacing:1px;"><b>Subject : <u>RELIEVING LETTER</u></b></h2> </p>

            <p>Dear Mr./Mrs. <?=$empData->emp_name?>, <br></p>
            <p style="text-indent:50px;">This is to acknowledge the receipt of your resignation letter dated <?=date('d-m-Y')?>.</p>

            <p style="text-indent:50px;">In this respect we would like to inform you that your resignation from the service of the company has been accepted and you will be relieved from your service with effect from the closing working hours of <?=date('d-m-Y')?>.  </p>
            <p>We wish you all the best in your future career.</p>
            
            <p style="text-indent:50px;">
                <?php
                    $relieveData = json_decode($empData->relieve_detail); $i=1;
                    foreach($relieveData as $rev):
                        if(!empty($rev->emp_relieve_date) && !empty($empData->emp_relieve_date) && $rev->emp_relieve_date == $empData->emp_relieve_date && $i==1){
                            echo (!empty($rev->reason) ? 'Reason: '.$rev->reason:'');
                            $i++;
                        }
                    endforeach;
                ?>
            </p>
    		<table style="margin-top:50mm;">
    		    <tr>
    		        <td style="width:50%;"></td>
    		        <td class="text-center"> <b></b></td>
    		    </tr>
    		    <tr><td height="40" colspan="2"></td></tr>
    		    <tr>
    		        <td></td><td class="text-center fs-14"><b></b></td>
    		    </tr>
    		</table>
            <table style="margin-top:50mm;">
                <tr>
    		        <td></td><td class="text-center fs-14"><b>(Authorised Signatury)</b></td>
    		    </tr>
    		    <tr>
    		        <td style="width:50%;"></td>
    		        <td class="text-center">For <b><?=$companyData->company_name?></b></td>
    		    </tr>
    		    <tr><td height="40" colspan="2"></td></tr>
    		</table>
    	</div>
    </div>
</div>