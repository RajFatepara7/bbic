<?php $this->load->view('includes/header'); ?>
<style>
	.countSalary{width:100px;}
</style>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header text-center">
                        <h4><u>Payroll Entry</u></h4>
                    </div>
                    <div class="card-body">
                        <form autocomplete="off" id="savePayRoll">
                            <div class="row" style="<?=(!empty($salaryData))?"display:none;":""?>">
                                <input type="hidden" name="payroll_type" id="payroll_type" value="1">

                                <input type="hidden" name="entry_date" id="entry_date" value="<?=(!empty($salaryData))?$salaryData[0]->entry_date:""?>">
                                <input type="hidden" name="payroll_no" id="payroll_no" value="<?=(!empty($salaryData))?$salaryData[0]->payroll_no:""?>">

                                <div class="col-md-2 form-group">
                                    <label for="emp_category">Category</label>
                                    <select name="emp_category" id="emp_category" class="form-control single-select">
                                        <option value="0">ALL Category</option>
                                        <?php
                                            $filterData = (!empty($salaryData))?json_decode($salaryData[0]->filter_data,false):array();

                                            foreach($categoryData as $row):
                                                $selected = (!empty($filterData) && $filterData->emp_category == $row->id)?"selected":"";
                                                echo '<option value="'.$row->id.'" '.$selected.'>'.$row->category.'</option>';
                                            endforeach;
                                        ?>
                                    </select>
                                    <div class="error dept_id"></div>
                                </div>

                                <div class="col-md-2 form-group">
                                    <label for="emp_type">Emp. Type</label>
                                    <select name="emp_type" id="emp_type" class="form-control single-select">
                                        <option value="0" <?=(!empty($filterData) && $filterData->emp_type == 0)?"selected":""?>>All</option>
                                        <option value="1" <?=(!empty($filterData) && $filterData->emp_type == 1)?"selected":""?>>Permanent</option>
                                        <option value="2" <?=(!empty($filterData) && $filterData->emp_type == 2)?"selected":""?>>Trainee/Temporary</option>
                                    </select>
                                </div>

                                <div class="col-md-2 form-group">
                                    <label for="on_role_type">Emp. Status</label>
                                    <select name="on_role_type" id="on_role_type" class="form-control single-select">
										<option value="0" <?=(!empty($filterData) && $filterData->on_role_type == 0)?"selected":""?>>ALL</option>
										<option value="1" <?=(!empty($filterData) && $filterData->on_role_type == 1)?"selected":""?>>ON ROLE</option>
										<option value="2" <?=(!empty($filterData) && $filterData->on_role_type == 2)?"selected":""?>>OFF ROLE</option>
									</select>	
                                </div>

                                <div class="col-md-2 form-group">
                                    <label for="dept_id">Department</label>
                                    <select name="dept_id" id="dept_id" class="form-control single-select">
                                        <option value="0">ALL Department</option>
                                        <?php
                                            foreach($deptRows as $row):
                                                $selected = (!empty($filterData) && $filterData->dept_id == $row->id)?"selected":"";
                                                echo '<option value="'.$row->id.'" '.$selected.'>'.$row->name.'</option>';
                                            endforeach;
                                        ?>
                                    </select>
                                    <div class="error dept_id"></div>
                                </div>
                                <div class="col-md-2 form-group">
                                    <label for="format_id">CTC Format</label>
                                    <select name="format_id" id="format_id" class="form-control single-select req" >
                                        <option value="">Select Type</option>
                                        <?php
                                            foreach($ctcFormat as $row):
                                                $selected = (!empty($filterData) && $filterData->format_id == $row->id)?"selected":"";
                                                echo '<option value="'.$row->id.'" '.$selected.'>'.$row->format_name.'</option>';
                                            endforeach;
                                        ?>
                                    </select>
                                    <div class="error format_id"></div>
                                </div>
                                <div class="col-md-2 form-group">
                                    <label for="month">Month</label>
                                    <select name="month" id="month" class="form-control single-select req">
                                        <option value="">Select Month</option>
                                        <?php
                                            foreach($monthList as $row):
                                                $selected = (!empty($filterData) && $filterData->month == $row)?"selected":((!empty($month) && $row == $month)?"selected":"");
                                                echo '<option value="'.$row.'" '.$selected.'>'.date("F-Y",strtotime($row)).'</option>';
                                            endforeach;
                                        ?>
                                    </select>
                                    <div class="error month"></div>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label for="pla_id">Primary Approver</label>
                                    <select name="pla_id" id="pla_id" class="form-control single-select">
										<?php
										    echo '<option value="0">ALL</option>';
										    if(in_array($this->userRole,[-1,1,7])):
    											foreach($empList as $row):
    												if(!empty($row->id)):
    												    $selected='';
    												    if(!in_array($this->userRole,[-1,1,7])):
                                                            $selected = ($this->loginId == $row->id)?'selected':''; 
                                                        endif;
    													echo '<option value="'.$row->id.'" '.$selected.'>['.$row->emp_code.'] '.$row->emp_name.'</option>';
    												endif;
    											endforeach;
										    endif;
										?>
									</select>									
                                </div>
                                <div class="col-md-3 form-group">
                                    <label for="fla_id">Final Approver</label>
                                    <select name="fla_id" id="fla_id" class="form-control single-select">
										<?php
										    echo '<option value="0">ALL</option>';
										    if(in_array($this->userRole,[-1,1,7])):
    											foreach($empList as $row):
    												if(!empty($row->id)):
    												    $selected='';
    												    if(!in_array($this->userRole,[-1,1,7])):
                                                            $selected = ($this->loginId == $row->id)?'selected':''; 
                                                        endif;
    													echo '<option value="'.$row->id.'" '.$selected.'>['.$row->emp_code.'] '.$row->emp_name.'</option>';
    												endif;
    											endforeach;
										    endif;
										?>
									</select>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label for="ledger_id">Select Ledger</label>
                                    <select name="ledger_id" id="ledger_id" class="form-control single-select req" tabindex="-1">
                                        <option value="1" selected>CASH IN HAND</option>
                                    </select>
                                    <div class="error ledger_id"></div>
                                </div>
                                <!-- <div class="col-md-2 form-group">
                                    <label>&nbsp;</label>
                                    <button type="button" class="btn waves-effect waves-light btn-success btn-block loadSalaryData" data-payroll_type="2">Load (Actual)</button>
                                </div> -->
                                <div class="col-md-2 form-group" style="<?=(!empty($filterData))?"display:none;":""?>">
                                    <label>&nbsp;</label>
                                    <button type="button" class="btn waves-effect waves-light btn-success btn-block loadSalaryData" data-payroll_type="2">Load</button>
                                </div>
                            </div>
                            <hr>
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
                                                                    //$amount = (!empty($empEarnData->{$erow->id}->amount))?$empEarnData->{$erow->id}->amount:0;
                                                                    $amount = (!empty($empEarnData->{$erow->id}->org_amount))?$empEarnData->{$erow->id}->org_amount:0;
                                                                    $etd .= '<td>'.$amount.'</td>';
                                                                endforeach;

                                                                $dtd = '';
                                                                $empDeductData = json_decode($row->deduction_data);
                                                                foreach($deductionHeads as $drow):
                                                                    //$amount = (!empty($empDeductData->{$drow->id}->amount))?$empDeductData->{$drow->id}->amount:0;
                                                                    $amount = (!empty($empDeductData->{$drow->id}->org_amount))?$empDeductData->{$drow->id}->org_amount:0;
                                                                    $dtd .= '<td>'.$amount.'</td>';
                                                                endforeach;

                                                                $adsData = (!empty($row->advance_data))?json_decode($row->advance_data):array();
                                                                $a=0;$adsHtml='';$salaryAdj = 0;
                                                                foreach($adsData as $adsRow):
                                                                    $adsHtml .= "<input type='hidden' name='salary_data[".$sr_no."][advance_data][".$a."][id]' value='".$adsRow->id."'>";
                                                                    $adsHtml .= "<input type='hidden' name='salary_data[".$sr_no."][advance_data][".$a."][vou_no]' value='".$adsRow->vou_no."'>";
                                                                    $adsHtml .= "<input type='hidden' name='salary_data[".$sr_no."][advance_data][".$a."][entry_date]' value='".$adsRow->entry_date."'>";
                                                                    $adsHtml .= "<input type='hidden' name='salary_data[".$sr_no."][advance_data][".$a."][payment_mode]' value='".$adsRow->payment_mode."'>";
                                                                    $adsHtml .= "<input type='hidden' name='salary_data[".$sr_no."][advance_data][".$a."][amount]' value='".$adsRow->amount."'>";
                                                                    $adsHtml .= "<input type='hidden' name='salary_data[".$sr_no."][advance_data][".$a."][org_amount]' value='".$adsRow->org_amount."'>";
                                                                    $adsHtml .= "<input type='hidden' name='salary_data[".$sr_no."][advance_data][".$a."][advance_amount]' value='".$adsRow->advance_amount."'>";
                                                                    $adsHtml .= "<input type='hidden' name='salary_data[".$sr_no."][advance_data][".$a."][sanctioned_amount]' value='".$adsRow->sanctioned_amount."'>";
                                                                    $a++;

                                                                    $salaryAdj += floatval($adsRow->org_amount);
                                                                endforeach;

                                                                $l=0;$loanEmi=0;$pendingLoan=0;$emiAmount=0;$loanHtml = '';
                                                                $loanData = (!empty($row->loan_data))?json_decode($row->loan_data):array();
                                                                if(!empty($loanData)):
                                                                    foreach($loanData as $loanRow):
                                                                        $loanHtml .= "<input type='hidden' name='salary_data[".$sr_no."][loan_data][".$l."][id]' value='".$loanRow->id."'>";
                                                                        $loanHtml .= "<input type='hidden' name='salary_data[".$sr_no."][loan_data][".$l."][payment_mode]' value='".$loanRow->payment_mode."'>";
                                                                        $loanHtml .= "<input type='hidden' name='salary_data[".$sr_no."][loan_data][".$l."][loan_no]' value='".$loanRow->loan_no."'>";
                                                                        $loanHtml .= "<input type='hidden' name='salary_data[".$sr_no."][loan_data][".$l."][loan_date]' value='".$loanRow->loan_date."'>";
                                                                        $loanHtml .= "<input type='hidden' name='salary_data[".$sr_no."][loan_data][".$l."][amount]' value='".$loanRow->amount."'>";
                                                                        $loanHtml .= "<input type='hidden' name='salary_data[".$sr_no."][loan_data][".$l."][org_amount]' value='".$loanRow->org_amount."'>";
                                                                        $loanHtml .= "<input type='hidden' name='salary_data[".$sr_no."][loan_data][".$l."][loan_amount]' value='".$loanRow->loan_amount."'>";
                                                                        $loanHtml .= "<input type='hidden' name='salary_data[".$sr_no."][loan_data][".$l."][sanctioned_amount]' value='".$loanRow->sanctioned_amount."'>";
                                                                        $l++;

                                                                        $salaryAdj += floatval($loanRow->org_amount);
                                                                    endforeach;
                                                                endif;

                                                                $salaryCode = '"'.$row->salary_code.'"';
                                                                $editButton = "<button type='button' class='btn btn-outline-warning' title='Edit' onclick='Edit(".$sr_no.",".$salaryCode.");'><i class='ti-pencil-alt'></i></button>";
                                                                $html .= "<tr id='".$sr_no."'>
                                                                    <td class='text-center'>".$editButton."</td>
                                                                    <td>".$row->salary_code."</td>
                                                                    <td>".$row->emp_code."</td>
                                                                    <td>
                                                                        ".$row->emp_name."

                                                                        <input type='hidden' name='salary_data[".$sr_no."][id]' value='".$row->id."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][emp_category]' value='".$row->emp_category."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][emp_type]' value='".$row->emp_type."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][on_role_type]' value='".$row->on_role_type."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][dept_id]' value='".$row->dept_id."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][structure_id]' value='".$row->structure_id."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][emp_id]' value='".$row->emp_id."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][emp_name]' value='".$row->emp_name."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][pf_applicable]' value='".$row->pf_applicable."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][salary_code]' value='".$row->salary_code."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][salary_basis]' value='".$row->salary_basis."'>

                                                                        <input type='hidden' name='salary_data[".$sr_no."][total_wh]' value='".$row->total_wh."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][tot]' value='".$row->tot."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][wage]' value='".$row->wage."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][r_hr]' value='".$row->r_hr."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][actual_sal]' value='".$row->actual_sal."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][sal_diff]' value='".$row->sal_diff."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][rounded_sal_diff]' value='".$row->rounded_sal_diff."'>

                                                                        <input type='hidden' name='salary_data[".$sr_no."][total_days]' value='".$row->total_days."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][working_days]' value='".$row->working_days."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][week_off]' value='".$row->week_off."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][traveling_days]' value='".$row->traveling_days."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][traveling_charge]' value='".$row->traveling_charge."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][present_days]' value='".$row->present_days."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][half_present_days]' value='".$row->half_present_days."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][absent_days]' value='".$row->absent_days."'>

                                                                        <input type='hidden' name='salary_data[".$sr_no."][total_earning]' value='".$row->total_earning."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][org_total_earning]' value='".$row->org_total_earning."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][earning_data]' value='".$row->earning_data."'>

                                                                        <input type='hidden' name='salary_data[".$sr_no."][net_salary]' value='".$row->net_salary."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][total_deduction]' value='".$row->total_deduction."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][org_total_deduction]' value='".$row->org_total_deduction."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][deduction_data]' value='".$row->deduction_data."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][benefit_data]' value='".$row->benefit_data."'>
                                                                        
                                                                        <input type='hidden' name='salary_data[".$sr_no."][advance_deduction]' value='".$row->advance_deduction."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][org_advance_deduction]' value='".$row->org_advance_deduction."'>
                                                                        
                                                                        <input type='hidden' name='salary_data[".$sr_no."][emi_amount]' value='".$row->emi_amount."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][org_emi_amount]' value='".$row->org_emi_amount."'>
                                                                        <input type='hidden' name='salary_data[".$sr_no."][adv_adj_amount]' value='".$row->adv_adj_amount."'>

                                                                        ".$adsHtml."
                                                                        ".$loanHtml."

                                                                        <input type='hidden' name='salary_data[".$sr_no."][wh_date_wise]' value='".((!empty($row->wh_date_wise))?$row->wh_date_wise:"")."'>
                                                                    </td>
                                                                    <td>
                                                                        ".$row->actual_sal."
                                                                    </td>
                                                                    <td>
                                                                        ".$row->wage."
                                                                    </td>                      
                                                                    <td>
                                                                        ".$row->r_hr."
                                                                    </td>
                                                                    <td>
                                                                        ".$row->week_off."
                                                                    </td>
                                                                    <td>
                                                                        ".$row->total_wh."
                                                                    </td>
                                                                    ".((!empty($etd))?$etd:$betd)."
                                                                    <td>
                                                                        ".$row->org_total_earning."
                                                                    </td>
                                                                    ".((!empty($dtd))?$dtd:$bdtd)."
                                                                    <td>
                                                                        ".$row->org_advance_deduction."
                                                                    </td>
                                                                    <!--<td>
                                                                        ".$row->advance_deduction."
                                                                    </td>-->
                                                                    <td>
                                                                        ".$row->org_emi_amount."
                                                                    </td>
                                                                    <!--<td>
                                                                        ".$row->emi_amount."
                                                                    </td>-->
                                                                </tr>";

                                                                echo $html;
                                                                $html="";
                                                                $sr_no++;
                                                            endforeach;
                                                        /*else:
                                                            echo "<tr>
                                                                <td id='noData' class='text-center' colspan='".$headCount."'>No data available in table</td>
                                                            </tr>";*/
                                                        endif;
                                                    ?>                                                    
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer">
                        <div class="col-md-2 float-right form-group">
                            <button type="button" class=" btn waves-effect waves-light btn-outline-success btn-block save-form" onclick="savePayRoll('savePayRoll');" ><i class="fa fa-check"></i> Save</button>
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
    $(document).on('click','.loadSalaryData',function(){
        var payroll_type = $(this).data('payroll_type'); $("#payroll_type").val(payroll_type);
        var emp_category = $("#emp_category :selected").val();
        var emp_type = $("#emp_type :selected").val();
        var on_role_type = $("#on_role_type :selected").val();
        var dept_id = $("#dept_id :selected").val();
        var format_id = $("#format_id :selected").val();
        var month = $("#month :selected").val();
        var pla_id = $("#pla_id :selected").val();
        var fla_id = $("#fla_id :selected").val();
        var valid = 1;

        if(dept_id == ""){ $(".dept_id").html("Department is required."); valid = 0; }
        if(format_id == ""){ $(".format_id").html("CTC Format is required."); valid = 0; }
        if(month == ""){ $(".month").html("Month is required."); valid = 0; }

        if(valid == 1){
            $.ajax({
                url:base_url + controller + '/getEmployeeSalaryData',
                type: 'post',
                data : {payroll_type:payroll_type, emp_category:emp_category, emp_type:emp_type, on_role_type:on_role_type, dept_id:dept_id, format_id:format_id, month:month, pla_id:pla_id, fla_id:fla_id, view:0},
                dataType:'json',
                success:function(data){
                    $('#empSalary').DataTable().clear().destroy();
                    $("#empSalaryHead").html("");
                    $("#empSalaryHead").html(data.emp_salary_head);
                    $("#empSalaryData").html("");
                    $("#empSalaryData").html(data.emp_salary_html); 
                    viewDataTable("empSalary");
                }
            });
        }
    });

    /* $(document).on('click','.saveItem',function(){
        var fd = $('#invoiceItemForm')[0];
        var formData = new FormData(fd);
        $.ajax({
            url: base_url + controller + '/getEmpSalaryJson',
            data:formData,
            processData: false,
            contentType: false,
            type: "POST",
            dataType:"json",
        }).done(function(data){
            AddRow(data.jsonData);
            $("#itemModel").modal('hide');
        });
    }); */

    $(document).on('keyup change','.orgEmiAmounts, .emiAmounts',function(){
        var id = $(this).data('id');
        var amount = $(this).val() || 0;
        var loan_amount = $("#loan_amount_"+id).val() || 0;
        $(".error").html("");

        var loan_pending_amount = parseFloat(parseFloat(loan_amount) - parseFloat(amount)).toFixed(0);
        if(parseFloat(loan_pending_amount) < 0){
            if($(this).hasClass(".orgEmiAmounts")){
                $(".org_emi_amount_"+id).html("Invalid EMI Amount.");
            }else{
                $(".emi_amount_"+id).html("Invalid EMI Amount.");
            }  
            $(this).val(0);
            $("#pendingAmount"+id).html(loan_amount);
        }else{
            $("#pendingAmount"+id).html(loan_pending_amount);
        }        
    });

    $(document).on('keyup change','.calculateSalary',function(){
        var salary_duration = $("#editEmployeeSalary #salary_basis").val();
        var earningAmountArray = $("#editEmployeeSalary .earnings").map(function(){return $(this).val();}).get();
        var earningAmount = 0;
        $.each(earningAmountArray,function(){earningAmount += parseFloat(this) || 0;});
        $("#editEmployeeSalary #total_earning").val(earningAmount.toFixed(0));	

        var orgEarningAmountArray = $("#editEmployeeSalary .org_earnings").map(function(){return $(this).val();}).get();
        var orgEarningAmount = 0;
        $.each(orgEarningAmountArray,function(){orgEarningAmount += parseFloat(this) || 0;});
        $("#editEmployeeSalary #org_total_earning").val(orgEarningAmount.toFixed(0));	

        var pfAmount = 0;var orgPfAmount = 0; var pfLimit = 15000; var ptLimit = 12000;
        if($("#editEmployeeSalary #pf_applicable").val() == 1){
            var hraAmount = $("#editEmployeeSalary .hra").val() || 0;
            var orgHraAmount = $("#editEmployeeSalary .org_hra").val() || 0;
            var key = $("#editEmployeeSalary .pf").data('key') || 0;
            var pf_cal_value = $("#editEmployeeSalary #pf_cal_value_"+key).val() || 0;
            var pf_cal_method = $("#editEmployeeSalary #pf_cal_method_"+key).val() || 0;
            var pf_method_value = $("#editEmployeeSalary #pf_method_value_"+key).val() || 0;

            //var pfValuation = parseFloat(parseFloat(earningAmount) - parseFloat(hraAmount)).toFixed(0);
            var pfValuation = parseFloat(parseFloat(orgEarningAmount) - parseFloat(orgHraAmount)).toFixed(0);
            if(pfValuation >= pfLimit){
                pfAmount = parseFloat((parseFloat(pfLimit) * parseFloat(pf_method_value)) / 100).toFixed(0);
            }else{
                pfAmount = parseFloat((pfValuation * parseFloat(pf_method_value)) / 100).toFixed(0);
            }

            if($("#editEmployeeSalary #on_role_type").val() == 1){
                $("#editEmployeeSalary .pf").val(pfAmount);
                $("#editEmployeeSalary .cpf").val(pfAmount);
            }else{
                $("#editEmployeeSalary .pf").val(0);
                $("#editEmployeeSalary .cpf").val(0);
            }            

            /* if(salary_duration == "H"){
                var orgPfValuation = parseFloat(parseFloat(orgEarningAmount) - parseFloat(orgHraAmount)).toFixed(0);
                if(orgPfValuation >= pfLimit){
                    orgPfAmount = parseFloat((parseFloat(pfLimit) * parseFloat(pf_method_value)) / 100).toFixed(0);
                }else{
                    orgPfAmount = parseFloat((orgPfValuation * parseFloat(pf_method_value)) / 100).toFixed(0);
                }
                $("#editEmployeeSalary .org_pf").val(orgPfAmount);
                $("#editEmployeeSalary .org_cpf").val(orgPfAmount);
            }else{ */
                if(parseFloat(orgEarningAmount) > 0){
                    $("#editEmployeeSalary .org_pf").val(pfAmount);
                    $("#editEmployeeSalary .org_cpf").val(pfAmount);
                }else{
                    $("#editEmployeeSalary .org_pf").val(0);
                    $("#editEmployeeSalary .org_cpf").val(0);
                }
            //}
        }else{
            $("#editEmployeeSalary .org_pf").val(0);
            $("#editEmployeeSalary .org_cpf").val(0);
            $("#editEmployeeSalary .pf").val(0);
            $("#editEmployeeSalary .cpf").val(0);
        }

        if($("#editEmployeeSalary #on_role_type").val() == 1){
            if(parseFloat(orgEarningAmount) >= ptLimit){
                var key = $("#editEmployeeSalary .org_pt").data('key') || 0;
                var pt_cal_value = $("#editEmployeeSalary #pt_cal_value_"+key).val() || 0;
                pt_cal_value = parseFloat(pt_cal_value).toFixed(0);
                $("#editEmployeeSalary .org_pt").val(pt_cal_value);
                
                if(parseFloat(earningAmount) > 0){
                    $("#editEmployeeSalary .pt").val(pt_cal_value);
                }else{
                    $("#editEmployeeSalary .pt").val(0);
                }                
            }else{
                $("#editEmployeeSalary .pt").val(0);
                $("#editEmployeeSalary .org_pt").val(0);
            }

            /* if(salary_duration == "M"){
                if(parseFloat(orgEarningAmount) >= ptLimit){
                    var key = $("#editEmployeeSalary .org_pt").data('key') || 0;
                    var pt_cal_value = $("#editEmployeeSalary #pt_cal_value_"+key).val() || 0;
                    pt_cal_value = parseFloat(pt_cal_value).toFixed(0);
                    $("#editEmployeeSalary .org_pt").val(pt_cal_value);
                }else{
                    $("#editEmployeeSalary .org_pt").val(0);
                }
            } */
        }else{
            $("#editEmployeeSalary .pt").val(0);
            $("#editEmployeeSalary .org_pt").val(0);
        }        

        $(".benefitData").each(function(){
            var system_code = $(this).val() || "";
            var key = $(this).data('key') || "";
            var cal_method = $("#"+system_code+"_cal_method_"+key).val() || 0;
            var method_value = $("#"+system_code+"_method_value_"+key).val() || 0;

            var orgAmount = 0;var amount = 0;            
            if($.inArray(system_code,["gratuity","bonus","cpf","la"]) !== -1){
                if(system_code == "cpf" && $("#editEmployeeSalary #pf_applicable").val() == 1){
                    /* if(salary_duration == "H"){
                        $("#editEmployeeSalary .org_"+system_code).val(orgPfAmount);
                        $("#editEmployeeSalary ."+system_code).val(pfAmount);
                    }else{ */
                        if(parseFloat(orgEarningAmount) > 0){
                            $("#editEmployeeSalary .org_"+system_code).val(pfAmount);
                        }else{
                            $("#editEmployeeSalary .org_"+system_code).val(0);
                        }  
                                                
                        $("#editEmployeeSalary ."+system_code).val(pfAmount);
                    //}
                }else{
                    $("#editEmployeeSalary .org_"+system_code).val(0);                        
                    $("#editEmployeeSalary ."+system_code).val(0);
                }

                if(salary_duration == "H"){
                    if(system_code == "bonus"  && cal_method == 2 && parseFloat(method_value) > 0){
                        var bonus = parseFloat((parseFloat($("#editEmployeeSalary #working_days").val())/12) * parseFloat($("#editEmployeeSalary #wage").val())).toFixed(0);
                        bonus = parseFloat((parseFloat(bonus) / parseFloat($("#editEmployeeSalary #working_days").val())) * parseFloat($("#editEmployeeSalary #present_days").val())).toFixed(0);
                        if(bonus < 1000){
                            orgAmount = bonus;
                        }else{
                            orgAmount = 1000;
                        }
                        $("#editEmployeeSalary .org_"+system_code).val(orgAmount); 

                        amount = parseFloat(((parseFloat($("#editEmployeeSalary .basic").val()) * parseFloat(method_value))/100)).toFixed(0);
                        $("#editEmployeeSalary ."+system_code).val(amount); 
                    }

                    amount = 0; orgAmount = 0;                        
                    if(system_code == "gratuity" && cal_method == 2 && parseFloat(method_value) > 0){
                        amount = parseFloat(((parseFloat($("#editEmployeeSalary .basic").val()) * parseFloat(method_value))/100)).toFixed(0);
                        orgAmount = parseFloat(((parseFloat($("#editEmployeeSalary .org_basic").val()) * parseFloat(method_value))/100)).toFixed(0);
                    
                        $("#editEmployeeSalary ."+system_code).val(amount); 
                        $("#editEmployeeSalary .org_"+system_code).val(orgAmount);                           
                    }
                }else{
                    amount = 0; orgAmount = 0;
                    if($.inArray(system_code,["gratuity","bonus"])  !== -1  && cal_method == 2 && parseFloat(method_value) > 0){
                        amount = parseFloat(((parseFloat($("#editEmployeeSalary .basic").val()) * parseFloat(method_value))/100)).toFixed(0);
                        $("#editEmployeeSalary ."+system_code).val(amount); 

                        orgAmount = parseFloat(((parseFloat($("#editEmployeeSalary .org_basic").val()) * parseFloat(method_value))/100)).toFixed(0);
                        $("#editEmployeeSalary .org_"+system_code).val(orgAmount); 
                    }
                }

                if(system_code == "la" && cal_method == 2 && parseFloat(method_value) > 0){
                    amount = parseFloat((((parseFloat(earningAmount) / parseFloat($("#editEmployeeSalary #working_days").val())) * parseFloat(method_value)))).toFixed(0);
                    orgAmount = parseFloat((((parseFloat(orgEarningAmount) / parseFloat($("#editEmployeeSalary #working_days").val())) * parseFloat(method_value)))).toFixed(0);
                    $("#editEmployeeSalary .org_"+system_code).val(orgAmount);
                    $("#editEmployeeSalary ."+system_code).val(amount);
                }
            }else{
                if(cal_method == 2){
                    amount = parseFloat(((parseFloat(earningAmount) * parseFloat(method_value))/100)).toFixed(0);
                    orgAmount = parseFloat(((parseFloat(orgEarningAmount) * parseFloat(method_value))/100)).toFixed(0);
                    $("#editEmployeeSalary .org_"+system_code).val(orgAmount);
                    $("#editEmployeeSalary ."+system_code).val(amount);
                }
            }    

            if(system_code != "bonus" && $("#editEmployeeSalary #on_role_type").val() != 1){
                $("#editEmployeeSalary .org_"+system_code).val(0);
                $("#editEmployeeSalary ."+system_code).val(0);
            }
        });

        var advanceAmountArray = $("#editEmployeeSalary .advanceSalary").map(function(){return $(this).val();}).get();
        var advanceAmount = 0;
        $.each(advanceAmountArray,function(){advanceAmount += parseFloat(this) || 0;});
        $("#editEmployeeSalary #advance_deduction").val(advanceAmount.toFixed(0));

        var orgAdvanceAmountArray = $("#editEmployeeSalary .orgAdvanceSalary").map(function(){return $(this).val();}).get();
        var orgAdvanceAmount = 0;
        $.each(orgAdvanceAmountArray,function(){orgAdvanceAmount += parseFloat(this) || 0;});
        $("#editEmployeeSalary #org_advance_deduction").val(orgAdvanceAmount.toFixed(0));

        var emiAmountArray = $("#editEmployeeSalary .emiAmounts").map(function(){return $(this).val();}).get();
        var emiAmount = 0;
        $.each(emiAmountArray,function(){emiAmount += parseFloat(this) || 0;});
        $("#editEmployeeSalary #emi_amount").val(emiAmount.toFixed(0));

        var orgEmiAmountArray = $("#editEmployeeSalary .orgEmiAmounts").map(function(){return $(this).val();}).get();
        var orgEmiAmount = 0;
        $.each(orgEmiAmountArray,function(){orgEmiAmount += parseFloat(this) || 0;});
        $("#editEmployeeSalary #org_emi_amount").val(orgEmiAmount.toFixed(0));

        var deductionAmountArray = $("#editEmployeeSalary .deductions").map(function(){return $(this).val();}).get();
        var deductionAmount = 0;
        $.each(deductionAmountArray,function(){deductionAmount += parseFloat(this) || 0;});
        $("#editEmployeeSalary #total_deduction").val(deductionAmount.toFixed(0));

        var orgDeductionAmountArray = $("#editEmployeeSalary .org_deductions").map(function(){return $(this).val();}).get();
        //var orgDeductionAmount = 0;
        var orgDeductionAmount = parseFloat(parseFloat(advanceAmount) + parseFloat(emiAmount));
        $.each(orgDeductionAmountArray,function(){orgDeductionAmount += parseFloat(this) || 0;});
        $("#editEmployeeSalary #org_total_deduction").val(orgDeductionAmount.toFixed(0));        

        var netSalary = 0;
        netSalary = parseFloat(parseFloat(earningAmount) - parseFloat(deductionAmount)).toFixed(0);
        $("#editEmployeeSalary #net_salary").val(netSalary);

        var orgNetSalary = 0;
        orgNetSalary = parseFloat(parseFloat(orgEarningAmount) - parseFloat(orgDeductionAmount)).toFixed(0);
        $("#editEmployeeSalary #actual_sal").val(orgNetSalary);

        var sal_diff = 0;
        var adv_adj_amount = $("#adv_adj_amount").val() || 0;
        sal_diff = parseFloat(parseFloat(orgNetSalary) - parseFloat(netSalary) + parseFloat(adv_adj_amount)).toFixed(0);
        $("#editEmployeeSalary #sal_diff").val(sal_diff);

        var salaryAdj = parseFloat(parseFloat(orgAdvanceAmount) + parseFloat(orgEmiAmount));
        if(Math.abs(salaryAdj) == Math.abs(sal_diff)){
            $("#editEmployeeSalary #sal_diff").addClass("text-success is-valid");
        }else{
            $("#editEmployeeSalary #sal_diff").removeClass("text-success is-valid");
        }
    });
});

function Edit(row_index = "",salaryCode = ""){
    var formData = $("#empSalaryData #"+row_index+" :input").serializeArray();
    formData.push({ name: "key_value", value: row_index });
    formData.push({ name: "month", value: $("#month :selected").val() });
    formData.push({ name: "dept_id", value: $("#dept_id :selected").val() });
    formData.push({ name: "format_id", value: $("#format_id :selected").val() });

    var modal_id = "modal-md";
    $.ajax({ 
		url: base_url + controller + "/editEmployeeSalaryData",
        type: "POST",		
		data: formData,
	}).done(function(response){
        $("#"+modal_id).modal();
		$("#"+modal_id+' .modal-title').html("Update Employee Salary ["+salaryCode+"]");
        $("#"+modal_id+' .modal-body').html('');
		$("#"+modal_id+' .modal-body').html(response);
		$("#"+modal_id+" .modal-body form").attr('id',"editEmployeeSalary");
		$("#"+modal_id+" .modal-footer .btn-save").attr('onclick',"saveEmpSalary('editEmployeeSalary','saveEmployeeSalaryData');");
		$("#"+modal_id+" .modal-footer .btn-close").attr('data-modal_id',"editEmployeeSalary");

		$("#"+modal_id+" .modal-footer .btn-close").show();
        $("#"+modal_id+" .modal-footer .btn-save").show();
        $("#"+modal_id+" .modal-footer .btn-save-close").hide();
		
		$("#"+modal_id+" .scrollable").perfectScrollbar({suppressScrollX: true});
		initModalSelect();initMultiSelect();setPlaceHolder();
        $("#editEmployeeSalary #payroll_type").val($("#savePayRoll #payroll_type").val());
        if($("#editEmployeeSalary #on_role_type").val() == 2){
            $("#editEmployeeSalary .earnings").val(0);
            $("#editEmployeeSalary .earnings").prop('readonly',true);

            $("#editEmployeeSalary .deductions").val(0);
            $("#editEmployeeSalary .deductions").prop('readonly',true);
        }
	});
}

function saveEmpSalary(formId,fnSave){
    var fd = $('#'+formId)[0];
    var formData = new FormData(fd);
	$.ajax({
		url: base_url + controller + '/' + fnSave,
		data:formData,
        processData: false,
        contentType: false,
		type: "POST",
		dataType:"json",
	}).done(function(data){
        var row_index = $("#row_index").val();
        $('#'+formId)[0].reset();$(".modal").modal('hide');
        $('#empSalary').DataTable().destroy();
        $("#"+row_index).html(data.salary_data);
        viewDataTable("empSalary");
	});
}

function savePayRoll(formId){
	
	var fd = $('#'+formId)[0];
    var formData = new FormData(fd);
	$.ajax({
		url: base_url + controller + '/save',
		data:formData,
        processData: false,
        contentType: false,
		type: "POST",
		dataType:"json",
	}).done(function(data){
		if(data.status===0){
			$(".error").html("");
			$.each( data.message, function( key, value ) {
				$("."+key).html(value);
			});
		}else if(data.status==1){
			toastr.success(data.message, 'Success', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
            window.location = base_url + controller;
		}else{
			toastr.error(data.message, 'Error', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
		}				
	});
}

function viewDataTable(tableId){
	var table = $('#'+tableId).DataTable( {
		lengthChange: false,
		responsive: true,
		'stateSave':false,
		retrieve: true,
		paging: false,
		//buttons: [ {text: 'PDF',action: function ( e, dt, node, config ) {exportData('pdf');}}, {text: 'Excel 1',action: function ( e, dt, node, config ) {exportData('excel');}},{text: 'Excel 2',action: function ( e, dt, node, config ) {exportData('excel2');}}]
	});
	table.buttons().container().appendTo( '#'+tableId+'_wrapper .col-md-6:eq(0)' );
	return table;
};
</script>