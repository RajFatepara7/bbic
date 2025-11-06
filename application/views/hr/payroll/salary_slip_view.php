<?php $this->load->view('includes/header'); ?>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header text-center">
                        <h4><u>View Payroll Entry</u></h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 form-group">
                                <div class="row form-group">
                                    <div class="table-responsive ">
                                        <table id="empSalary" class="table table-striped jpExcelTable">
                                            <thead class="thead-info" id="empSalaryHead">
                                                <tr>
                                                    <th style="width:60px;" class="text-center">Action</th>
                                                    <th style="width:30px;">Salary<br>Code</th>
                                                    <th style="width:30px;">Emp<br>Code</th>
                                                    <th>Employee Name</th>
                                                    <th style="width:100px;">Salary<br>Amount</th>
                                                    <th style="width:100px;">Wage</th>
                                                    <th style="width:100px;">Rate<br>Hour</th>
                                                    <th style="width:100px;">Week<br>Off</th>
                                                    <th style="width:100px;">Working<br>Hour</th>
                                                    <?php
                                                        $headCount = 12;
                                                        if(!empty($salaryData)):    
                                                            foreach($earningHeads as $row):
                                                                echo '<th>'.str_replace(" ","<br>",$row->head_name).'</th>';
                                                                $headCount++;
                                                            endforeach;
                                                        endif;
                                                    ?>
                                                    <th style="width:100px;">Gross<br>Salary</th>
                                                    <?php
                                                        if(!empty($salaryData)):   
                                                            foreach($deductionHeads as $row):
                                                                echo '<th>'.str_replace(" ","<br>",$row->head_name).'</th>';
                                                                $headCount++;
                                                            endforeach;
                                                        endif;
                                                    ?>
                                                    <th style="width:100px;">Advance<br>Amount</th>
                                                    <th style="width:100px;">Loan EMI<br>Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody id="empSalaryData">
                                                <?php
                                                    $sr_no = 1;
                                                    if(!empty($salaryData)):
                                                        $html = '';$etd = '';$betd = '';$dtd = '';$bdtd = '';
                                                        foreach($salaryData as $row):
                                                            $empEarnData = json_decode($row->earning_data);
                                                            $etd = '';
                                                            foreach($earningHeads as $erow):
                                                                $amount = (!empty($empEarnData->{$erow->id}->org_amount))?$empEarnData->{$erow->id}->org_amount:0;
                                                                $etd .= '<td>'.$amount.'</td>';
                                                            endforeach;

                                                            $dtd = '';
                                                            $empDeductData = json_decode($row->deduction_data);
                                                            foreach($deductionHeads as $drow):
                                                                $amount = (!empty($empDeductData->{$drow->id}->org_amount))?$empDeductData->{$drow->id}->org_amount:0;
                                                                $dtd .= '<td>'.$amount.'</td>';
                                                            endforeach;

                                                            $printBtn = "<a class='btn btn-outline-primary permission-modify' href='".base_url('hr/payroll/printSalarySlip/'.$row->payroll_no.'/'.$row->emp_id)."' target='_blank' datatip='Print' flow='down'><i class='fas fa-print'></i></a>";

                                                            $html .= "<tr id='".$sr_no."'>
                                                                <td class='text-center'>".$printBtn."</td>
                                                                <td>".$row->salary_code."</td>
                                                                <td>".$row->emp_code."</td>
                                                                <td>".$row->emp_name."</td>
                                                                <td>".$row->actual_sal."</td>
                                                                <td>".$row->wage."</td>                      
                                                                <td>".$row->r_hr."</td>
                                                                <td>".$row->week_off."</td>
                                                                <td>".$row->total_wh."</td>
                                                                ".((!empty($etd))?$etd:$betd)."
                                                                <td>".$row->org_total_earning."</td>
                                                                ".((!empty($dtd))?$dtd:$bdtd)."
                                                                <td>".$row->org_advance_deduction."</td>
                                                                <td>".$row->org_emi_amount."</td>
                                                            </tr>";

                                                            echo $html;
                                                            $html="";
                                                            $sr_no++;
                                                        endforeach;
                                                    endif;
                                                ?>                                                    
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('includes/footer'); ?>
<script>
$(document).ready(function(){
    viewDataTable("empSalary");
});

function viewDataTable(tableId){
	var table = $('#'+tableId).DataTable( {
		lengthChange: false,
		responsive: true,
		'stateSave':false,
		retrieve: true,
		paging: false,
	});
	table.buttons().container().appendTo( '#'+tableId+'_wrapper .col-md-6:eq(0)' );
	return table;
};
</script>