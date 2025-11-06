<style> td { height: 30px !important; } </style>
<div class="row">
    <div class="col-12" style="border:1px solid #000000;border-top:2px solid #000000; ">
        <div class="text-center fs-20" style="border-bottom:1px solid #000000; background-color:#E6E6FA "><b>Employee Information Form</b></div>
        
        <table class="table" style="width:100% ;margin-top:2px;border-collapse:collapse;">
            
            <tr style="border: 1px solid black;">
                <td style="width:30%; border: 1px solid black;"><b>1. Employee Name :-</b></td>
                <td style="width:50%;"><?= $dataRow->emp_name ?></td>
                <td rowspan="6" style="width:20%; border: 1px solid #000000; color:#aaa; text-align:center; vertical-align:middle;">
                    Stick<br>Your<br>Photo
                </td>
            </tr>

            <tr height="40" style="border: 1px solid black;">
                <td height="10" style="border: 1px solid black;"><b>2. Mobile :- </b></td>
                <td height="10" style="border: 1px solid black;"><?= $dataRow->emp_contact ?></td>
            </tr>
            <tr height="40" style="border: 1px solid black;">
                <td height="10" style="border: 1px solid black;"><b>3. Alternate Phone :- </b></td>
                <td height="10" style="border: 1px solid black;"><?= $dataRow->emp_alt_contact ?></td>
            </tr>
            <tr class="text-left">
                <td height="10" style="border: 1px solid black;"><b>4. Email :- </b></td>
                <td height="10" style="border: 1px solid black;"><?= $dataRow->emp_email ?></td>
            </tr>
            <tr class="text-left">
                <td height="10" style="border: 1px solid black;"><b>5. Date of Birth :- </b></td>
                <td height="10" style="border: 1px solid black;"><?= formatDate($dataRow->emp_birthdate) ?></td>
            </tr>

            <tr class="text-left">
                <td height="10" style="border: 1px solid black;"><b>6. Gender :- </b></td>
                <td height="10" style="border: 1px solid black;"><?= $dataRow->emp_gender ?></td>
            </tr>
            <tr class="text-left">
                <td height="10" style="border: 1px solid black;"><b>7. Marital Status :- </b></td>
                <td height="10" colspan="2" style="border: 1px solid black;"><?= $dataRow->marital_status ?></td>
            </tr>
            <tr class="text-left">
                <td height="40" style="border: 1px solid black;"><b>8. Employee Code. :- </b></td>
                <td height="40" colspan="2" style="border: 1px solid black;"><?= $dataRow->emp_code ?></td>
            </tr>
            <tr class="text-left">
                <td height="40" style="border: 1px solid black;"><b>9. PF No. :- </b></td>
                <td height="40" colspan="2" style="border: 1px solid black;"><?= $dataRow->pf_no ?></td>
            </tr>
            <tr class="text-left">
                <td height="40" style="border: 1px solid black;"><b>10. Permanent Address :-</b></td>
                <td height="40" colspan="2" style="border: 1px solid black;"><?= $dataRow->permenant_address ?></td>
            </tr>

            <tr class="text-left">
                <td height="40" style="border: 1px solid black;"><b>11. Temporary Address :-</b></td>
                <td height="40" colspan="2" style="border: 1px solid black;"><?= $dataRow->emp_address ?></td>
            </tr>
        </table>

        <div class="text-center fs-20" style="border-bottom:1px solid #000000; background-color:#E6E6FA "><b>Work Profile</b></div>

        <table class="table" style="margin-top:2px;margin:5px;border-collapse:collapse;">
            <tr height="40" style="border: 1px solid black;">
                <td><b>12.Joining Date :- </b><?= formatDate($dataRow->emp_joining_date) ?></td>
                <td><b>13. Department :- </b> <?= $dataRow->name; ?></td>
                <td><b>14. Designation :- </b><?= $dataRow->title ?></td>
            </tr>
            <tr height="40" style="border: 1px solid black;">
                <td><b>15. Emp Type :- </b>
                    <?php
                        if (!empty($dataRow->emp_type)) {
                            if ($dataRow->emp_type == "1") {
                                echo "Permanent (Fix)";
                            } elseif ($dataRow->emp_type == "2") {
                                echo "Permanent (Hourly)";
                            } elseif ($dataRow->emp_type == "3") {
                                echo "Temporary";
                            }
                        }
                    ?>
                </td>
                <td><b>16. Emp Category :- </b><?= $dataRow->category ?></td>
                <td><b>17. Salary :- </b><?= ((!empty($dataRow->salary_duration) && $dataRow->salary_duration == "M") ? $dataRow->org_gross_pay : $dataRow->ctc_amount) ?></td>
            </tr>
        </table>

        <div class="text-center fs-20" style="border-bottom:1px solid #000000; background-color:#E6E6FA "><b>Bank Details</b></div>

        <table class="table" style="margin-top:2px;margin:5px;border-collapse:collapse;">
            <tr height="40" style="border: 1px solid black;">
                <td style="width:33%;"><b>18. Bank Name :- </b><?= $dataRow->bank_name ?></td>
                <td><b>19. Branch :- </b><?= $dataRow->bank_branch ?></td>
            </tr>
            <tr style="border: 1px solid black;">
                <td ><b>20. IFSC Code :- </b><?= $dataRow->ifsc_code ?></td>
                <td style="width: 40%"><b>21. A/c Number :- </b><?= $dataRow->account_no ?></td>
            </tr>
            <tr style="border: 1px solid black;">
                <td colspan="2"><b>22. Account Name :- </b><?= $dataRow->ename_bank ?></td>
            </tr>
        </table>
        
        <div class="text-center fs-20" style="border-bottom:1px solid #000000; background-color:#E6E6FA "><b>Any Two Relative Details</b></div>

        <table id="empNomtbl" class="table item-list-bb" style="margin:5px;">
            <thead class="thead-info thead-gray">
                <tr>
                    <th style="width:5%;">#</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Relation</th>
                    <th>Date of birth</th>
                </tr>
            </thead>
            <tbody id="empNomBody" class="text-center">
            <?php
                if (!empty($nomData)) :
                    $i = 1;
                    foreach ($nomData as $row) :
                        echo '<tr>
    						<td>'.$i++.'</td>
    						<td>'.$row->nom_name.'</td>
    						<td>'.$row->nom_gender.'</td>
    						<td>'.$row->nom_relation.'</td>
    						<td>'.formatDate($row->nom_dob).'</td>
    					</tr>';
                    endforeach;
                else:
                    echo '<tr><td colspan="5" style="text-align:center;">No Data Found</td></tr>';
                endif;
            ?>
            </tbody>
        </table>

        <div class="text-center fs-20" style="border-bottom:1px solid #000000; background-color:#E6E6FA "><b>Education</b></div>
        
        <table id="empNomtbl" class="table item-list-bb" style="margin:5px;">
            <thead class="thead-info thead-gray">
            <tr>
                <th style="width:5%;">#</th>
                <th>Course</th>
                <th>University/Board</th>
                <th>Passing Year</th>
                <th>Per./Grade</th>
            </tr>
            </thead>
            <tbody id="empEduBody" class="text-center">
            <?php
                if (!empty($eduData)) :
                    $i = 1;
                    foreach ($eduData as $row) :
                        echo '<tr>
    						<td>' . $i++ . '</td>
    						<td>
    							' . $row->course . '
    							</td>
    						<td>
    							' . $row->university . '
    						</td>
    						<td>
    							' . $row->passing_year . '
    						</td>
    						<td>
    							' . $row->grade . '
    						</td>
    					</tr>';
                    endforeach;
                else:
                    echo '<tr><td colspan="5" style="text-align:center;">No Data Found</td></tr>';
                endif;
            ?>
            </tbody>
        </table>

        <div class="text-center fs-20" style="border-bottom:1px solid #000000; background-color:#E6E6FA ">
            <b>Document Details</b>
        </div>

        <table class="table item-list-bb" style="margin:5px;">
            <thead class="thead-info thead-gray">
                <tr>
                    <th style="width:5%;">#</th>
                    <th class="text-center">Document Name</th>
                    <th class="text-center">Document No.</th>
                </tr>
            </thead>
            <tbody id="inspectionBody">
            <?php
                if (!empty($docData)):
                    $i = 1;
                    foreach ($docData as $row):
                        echo '<tr>
    						<td class="text-left">' . $i++ . '</td>
    						<td class="text-left" >' . $row->doc_name . '</td>
    						<td class="text-left" >' . $row->doc_no . '</td>
    					</tr>';
                    endforeach;
                else:
                    echo '<tr><td colspan="3" style="text-align:center;">No Data Found</td></tr>';
                endif;
            ?>
            </tbody>
        </table>
        <table class="table top-table" style="margin-top:10px;border-top:1px solid #000000;">
            <tr>
                <th style="width:25%;" class="text-center" height="50" style="vertical-align: bottom;"><b>Employee Sign</b></th>
                <th style="width:25%;" class="text-center" style="vertical-align: bottom;"><b>Dept. Head Name</b></th>
                <th style="width:25%;" class="text-center" style="vertical-align: bottom;"><b>Checked By HR</b></th>
                <th style="width:25%;" class="text-center" style="vertical-align: bottom;"><b>Reviewed By Director</b></th>
            </tr>
        </table>
    </div>
</div>