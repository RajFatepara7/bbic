<div class="row">
	<div class="col-12">
		<table class="table">
			<tr>
                <th class="text-center fs-20" colspan="2">
                    <?=$title?>
                </th>
            </tr>
            <tr>
                <th class="text-left">Category : <?=$category_name?></th>
                <th class="text-right">Total Rounded Diff. : <?=(!empty($payrollData))?array_sum(array_column($payrollData,'rounded_sal_diff')):0?></th>
            </tr>
		</table>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Emp<br>Code</th>
                    <th>Emp Name</th>
                    <th>Actual<br>Salary</th>
                    <th>Net<br>Salary</th>
                    <th>Difference</th>
                    <th>Rounded<br>Diff.</th>
                    <th style="width:25%;">Point Calculation Received Date</th>
                    <th>Emp<br>Code</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    foreach($payrollData as $row):
                        echo '<tr>
                            <td>'.$row->emp_code.'</td>
                            <td>'.$row->emp_name.'</td>
                            <td class="text-right">'.floatval($row->actual_sal).'</td>
                            <td class="text-right">'.floatval($row->net_salary).'</td>
                            <td class="text-right">'.floatval($row->sal_diff).'</td>
                            <td class="text-right">'.floatval($row->rounded_sal_diff).'</td>
                            <td height="50"></td>
                            <td>'.$row->emp_code.'</td>
                        </tr>';
                    endforeach;
                ?>
            </tbody>
        </table>
    </div>
</div>