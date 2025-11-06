<?php
    foreach($payrollData as $row):
        echo '<div class="row">
            <div class="col-12">
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th class="text-left">Emp Code</th>
                            <th class="text-left" style="font-size:18px;">'.$row->emp_code.'</th>
                            <th class="text-left">Period</th>
                            <th class="text-left">'.date("01-m-Y",strtotime($month)).' to '.date("t-m-Y",strtotime($month)).'</th>
                        </tr>
                        <tr>
                            <th class="text-left">Emp Name</th>
                            <th class="text-left" colspan="3">'.$row->emp_name.'</th>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>';

        echo '<pagebreak>';
    endforeach;
?>
            