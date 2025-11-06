<?php $this->load->view('includes/header'); 
$profile_pic = 'male_user.png';
if(!empty($empData->emp_profile)){$profile_pic = $empData->emp_profile;}
else
{
	if(!empty($empData->emp_gender) and $empData->emp_gender=="Female"):
		$profile_pic = 'female_user.png';
	else:
		$profile_pic = 'male_user.png';
	endif;
}
?>
<link href="<?=base_url();?>assets/css/icard.css?v=<?=time()?>" rel="stylesheet" type="text/css">
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="card-title">
									<?= (!empty($empData->emp_name)) ? $empData->emp_name : "Employee Profile"; ?>
									 - <small><i><?= (!empty($empData->title)) ? $empData->title : "-"; ?> (<?= (!empty($empData->name)) ? $empData->name : ""; ?>)</i></small>
								</h4>
                            </div>
                            <div class="col-md-6">
                                <!--<a href="<?= base_url($headData->controller) ?>" class="btn waves-effect waves-light btn-outline-dark float-right"><i class="fa fa-arrow-left"></i> Back</a>-->
                                <!--<a href="<?= base_url($headData->controller.'/icard/'.$emp_id) ?>" class="btn waves-effect waves-light btn-outline-dark float-right" target="_blank"><i class="fa fa-address-book"></i> Icard</a>-->
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-lg-3 col-xlg-3 col-md-3">
                                    <div class="card">
                                        <div class="card-body p-2">
											<form id="profileForm" action="POST" enctype="multipart/form-data">
												<div class="profile-pic-wrapper">
													<div class="pic-holder">
														<!-- uploaded pic shown here -->
														<img id="profilePic" class="pic" src="<?= base_url('assets/uploads/emp_profile/'.$profile_pic) ?>">
														<Input class="uploadProfileInput" type="file" name="profile_pic" id="newProfilePhoto" accept="image/*" style="opacity: 0;" />
														<label for="newProfilePhoto" class="upload-file-block">
															<div class="text-center">
																<div class="mb-2"><i class="fa fa-camera fa-2x"></i></div>
																<div class="text-uppercase">Update <br /> Profile Photo</div>
															</div>
														</label>
														<input type="hidden" name="emp_id" value="<?=(!empty($dataRow->id))?$dataRow->id:""; ?>" />
													</div>
												</div>
											</form>
                                        </div>
										<h4 class="card-title m-t-5 m-b-5 text-center p-1" style="background:#009ee3;color:#FFFFFF;">EMP CODE : <?= (!empty($empData->emp_code)) ? $empData->emp_code : "-"; ?></h4>
										<div class="card-body p-3">
                                            <strong>Phone</strong>
                                            <p class="text-muted"><?= (!empty($empData->emp_contact)) ? $empData->emp_contact : "-"; ?></p>
                                            <strong>Gender</strong>
                                            <p class="text-muted"><?= (!empty($empData->emp_gender)) ? $empData->emp_gender : "-" ?></p>
                                            <strong>Date Of Birth</strong>
                                            <p class="text-muted"><?= (!empty($empData->emp_birthdate)) ? date("d-m-Y", strtotime($empData->emp_birthdate)) : "-"; ?></p>
                                            <strong>Joining Date</strong>
                                            <p class="text-muted"><?= (!empty($empData->emp_joining_date)) ? date("d-m-Y", strtotime($empData->emp_joining_date)) : "-"; ?></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-9 col-xlg-9 col-md-9">
                                    <div class="card">
                                        <!-- Tabs -->
                                        <ul class="nav nav-pills custom-pills" id="pills-tab" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" id="pills-personal-tab" data-toggle="pill" href="#personal" role="tab" aria-controls="pills-personal" aria-selected="true" datatip="Personal" flow="up"><i class="fas fa-address-book"></i></a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="pills-workprofile-tab" data-toggle="pill" href="#workprofile" role="tab" aria-controls="pills-workprofile" aria-selected="false">Work Profile</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="pills-documents-tab" data-toggle="pill" href="#documents" role="tab" aria-controls="pills-documents" aria-selected="false">Documents</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="pills-nomination-tab" data-toggle="pill" href="#nomination" role="tab" aria-controls="pills-nomination" aria-selected="false">Nomination</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="pills-education-tab" data-toggle="pill" href="#education" role="tab" aria-controls="pills-education" aria-selected="false">Education</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="pills-salary-tab" data-toggle="pill" href="#salary" role="tab" aria-controls="pills-salary" aria-selected="true">Salary</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="pills-icard-tab" data-toggle="pill" href="#icard" role="tab" aria-controls="pills-salary" aria-selected="true">I-Card</a>
                                            </li>
                                        </ul>
                                        <!-- Tabs -->
                                        <div class="tab-content" id="pills-tabContent">
                                            <div class="tab-pane fade show active" id="personal" role="tabpanel" aria-labelledby="pills-personal-tab">
                                                <form id="personalDetail">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <input type="hidden" name="id" value="<?=(!empty($dataRow->id))?$dataRow->id:""; ?>" />
                                                            <input type="hidden" name="emp_code" value="<?=(!empty($dataRow->emp_code))?$dataRow->emp_code:""?>" />
                                                            <input type="hidden" name="form_type" value="personal" />
                                                            
                                                            <div class="col-md-6 form-group">
                                                                <label for="emp_name">Employee Name</label>
                                                                <input type="text" name="emp_name" id="emp_name" class="form-control text-capitalize req" placeholder="Emp Name" value="<?=(!empty($dataRow->emp_name))?$dataRow->emp_name:""; ?>" />
                                                            </div>
                                                            <div class="col-md-3 form-group">
                                                                <label for="emp_contact">Phone No.</label>
                                                                <input type="number" name="emp_contact" class="form-control numericOnly req" placeholder="Phone No." value="<?=(!empty($dataRow->emp_contact))?$dataRow->emp_contact:""?>" />
                                                            </div>
                                                            <div class="col-md-3 form-group">
                                                                <label for="emp_alt_contact">Alternate Phone</label>
                                                                <input type="number" name="emp_alt_contact" class="form-control numericOnly" placeholder="Phone No." value="<?=(!empty($dataRow->emp_alt_contact))?$dataRow->emp_alt_contact:""?>" />
                                                            </div>
                                                            <div class="col-md-3 form-group">
                                                                <label for="emp_email">Email ID</label>
                                                                <input type="text" name="emp_email" id="emp_email" class="form-control" value="<?=(!empty($dataRow->emp_email))?$dataRow->emp_email:""?>" />
                                                            </div>
                                                            <div class="col-md-3 form-group">
                                                                <label for="emp_gender">Gender</label>
                                                                <select name="emp_gender" id="emp_gender" class="form-control single-select">
                                                                    <option value="">Select Gender</option>
                                                                    <?php
                                                                        foreach($genderData as $value):
                                                                            $selected = (!empty($dataRow->emp_gender) && $value == $dataRow->emp_gender)?"selected":"";
                                                                            echo '<option value="'.$value.'" '.$selected.'>'.$value.'</option>';
                                                                        endforeach;
                                                                    ?>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-3 form-group">
                                                                <label for="marital_status">Marital Status</label>
                                                                <select name="marital_status" id="marital_status" class="form-control " >
                                                                    <option value="Married" <?=(!empty($dataRow->marital_status) && $dataRow->marital_status == "Married")?"selected":""?>>Married</option>
                                                                    <option value="UnMarried" <?=(!empty($dataRow->marital_status) && $dataRow->marital_status == "UnMarried")?"selected":""?>>UnMarried</option>
                                                                    <option value="Widow" <?=(!empty($dataRow->marital_status) && $dataRow->marital_status == "Widow")?"selected":""?>>Widow</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-3 form-group">
                                                                <label for="emp_birthdate">Date of Birth</label>
                                                                <input type="date" name="emp_birthdate" id="emp_birthdate" class="form-control" value="<?=(!empty($dataRow->emp_birthdate))?$dataRow->emp_birthdate:date("Y-m-d")?>" max="<?=(!empty($dataRow->emp_birthdate))?$dataRow->emp_birthdate:date("Y-m-d")?>" />
                                                            </div>
                                                            <div class="col-md-12 form-group">
                                                                <label for="emp_address">Address</label>
                                                                <textarea name="emp_address" class="form-control" placeholder="Address" style="resize:none;" rows="1"><?=(!empty($dataRow->emp_address))?$dataRow->emp_address:""?></textarea>
                                                            </div>
                                                            <div class="col-md-10 form-group">
                                                                <label for="permenant_address">Permenant Address</label>
                                                                <textarea name="permenant_address" class="form-control" placeholder="Permenant Address" style="resize:none;" rows="1"><?=(!empty($dataRow->permenant_address))?$dataRow->permenant_address:""?></textarea>
                                                            </div>
                                                            <div class="col-md-2">
                                                                <button type="button" class="btn waves-effect btn-block waves-light btn-outline-success btn-save mt-30" onclick="save('personalDetail','editProfile');"><i class="fa fa-check"></i> Save </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            
                                            <div class="tab-pane fade" id="workprofile" role="tabpanel" aria-labelledby="pills-workprofile-tab">
                                                <form id="workProfile">
                                                    <div class="card-body">
                                                        <div class="row"> 
                                                            <div class="col-md-4 form-group">
                                                                <label for="emp_joining_date">Joining Date</label>
                                                                <input type="date" name="emp_joining_date" id="emp_joining_date" class="form-control" value="<?=(!empty($dataRow->emp_joining_date))?$dataRow->emp_joining_date:date("Y-m-d")?>" max="<?=(!empty($dataRow->emp_joining_date))?$dataRow->emp_joining_date:date("Y-m-d")?>" />
                                                            </div>
                                                            <div class="col-md-4 form-group">
                                                                <label for="on_role_date">On Role Date</label>
                                                                <input type="date" name="on_role_date" id="on_role_date" class="form-control" value="<?=(!empty($dataRow->on_role_date))?$dataRow->on_role_date:""?>" max="<?=(!empty($dataRow->on_role_date))?$dataRow->on_role_date:date("Y-m-d")?>" />
                                                            </div>
                                                            <div class="col-md-4 form-group">
                                                                <label for="emp_experience">Exp. (In Months)</label>
                                                                <input type="text" name="emp_experience" class="form-control numericOnly" value="<?=(!empty($dataRow->emp_experience))?$dataRow->emp_experience:""?>" />
                                                            </div>

                                                            <div class="col-md-3 form-group">
                                                                <label for="attendance_type">Attendance</label>
                                                                <select name="attendance_type" id="attendance_type" class="form-control single-select ">
                                                                    <option value="1" <?=(!empty($dataRow->attendance_type) && $dataRow->attendance_type == 1)?"selected":""?>>Yes</option>
                                                                    <option value="0" <?=(!empty($dataRow) && $dataRow->attendance_type == 0)?"selected":""?>>No</option>
                                                                </select>
                                                            </div>                                                            
                                                            <div class="col-md-3 form-group">
																<label for="lt_policy">Late In Policy</label>
																<select name="lt_policy" id="lt_policy" class="form-control single-select">
																	<option value="">Select Policy</option>
																	<?php
																		foreach($attendancePolicies as $row):
																		if($row->policy_type==1):
																			$selected = (!empty($dataRow->lt_policy) && $row->id == $dataRow->lt_policy)?"selected":"";
																			echo '<option value="'.$row->id.'" '.$selected.'>'.$row->policy_name.'</option>';
																		endif;
																		endforeach;
																	?>
																</select>
															</div>															
															<div class="col-md-3 form-group">
																<label for="eo_policy">Early Out Policy</label>
																<select name="eo_policy" id="eo_policy" class="form-control single-select">
																	<option value="">Select Policy</option>
																	<?php
																		foreach($attendancePolicies as $row):
																		if($row->policy_type==2):
																			$selected = (!empty($dataRow->eo_policy) && $row->id == $dataRow->eo_policy)?"selected":"";
																			echo '<option value="'.$row->id.'" '.$selected.'>'.$row->policy_name.'</option>';
																		endif;
																		endforeach;
																	?>
																</select>
															</div>
                                                            <div class="col-md-3 form-group">
                                                                <label for="ot_applicable">OT Applicable?</label>
                                                                <select name="ot_applicable" id="ot_applicable" class="form-control single-select">
                                                					<option value="0" <?=(!empty($dataRow) && $dataRow->ot_applicable == "0")?"selected":""?>>No</option>
                                                                    <option value="1" <?=(!empty($dataRow->ot_applicable) && $dataRow->ot_applicable == "1")?"selected":""?>>Yes</option>
                                                                </select>
                                                            </div>

                                                            <div class="col-md-3 form-group">
                                                                <label for="shift_id">Shift</label>
                                                                <select name="shift_id" id="shift_id" class="form-control single-select ">
                                                                    <option value="">Select Shift</option>
                                                                    <?php
                                                                        foreach($shiftData as $row):
                                                                            $selected = (!empty($dataRow->shift_id) && $row->id == $dataRow->shift_id)?"selected":"";
                                                                            echo '<option value="'.$row->id.'" '.$selected.'>'.$row->shift_name.'</option>';
                                                                        endforeach;
                                                                    ?>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-3 form-group">
                                                                <input type="hidden" name="id" value="<?=(!empty($dataRow->id))?$dataRow->id:""; ?>" />
                                                                <input type="hidden" name="form_type" value="workprofile" />
                                                                
                                                                <label for="emp_dept_id">Department</label>
                                                                <select name="emp_dept_id" id="emp_dept_id" class="form-control single-select req">
                                                                    <option value="">Select Department</option>
                                                                    <?php
                                                                        foreach($deptRows as $row):
                                                                            $selected = (!empty($dataRow->emp_dept_id) && $row->id == $dataRow->emp_dept_id)?"selected":"";
                                                                            echo '<option value="'.$row->id.'" '.$selected.'>'.$row->name.'</option>';
                                                                        endforeach;
                                                                    ?>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-3 from-group">
                                                                <label for="emp_designation">Designation</label>
                                                                <select name="emp_designation" id="emp_designation" class="form-control single-select req" tabindex="-1">
                                                                    <option value="">Select Designation</option>
                                                                    <?php
                                                                        foreach($descRows as $row):
                                                                            $selected = (!empty($dataRow->emp_designation) && $row->id == $dataRow->emp_designation)?"selected":"";
                                                                            echo '<option value="'.$row->id.'" '.$selected.'>'.$row->title.'</option>';
                                                                        endforeach;
                                                                    ?>
                                                                </select>
                                                                <input type="hidden" id="designationTitle" name="designationTitle" value="" />
                                                            </div>
                                                            <div class="col-md-3 form-group">
                                                                <label for="emp_sys_desc_id">System Designation</label>
                                                                <select name="sysdescSelect" id="sysdescSelect" data-input_id="emp_sys_desc_id" class="form-control jp_multiselect" multiple="multiple">
                                                                    <?php
                                                                     foreach($systemDesignation as $key=>$value) : 
                                                                        $selected= $emp_sys_desc_idArr = (!empty($dataRow->emp_sys_desc_id)) ? explode(',',$dataRow->emp_sys_desc_id) : array();
                                                                        if(!empty($dataRow->emp_sys_desc_id) && in_array($key,$emp_sys_desc_idArr)){$selected = "selected";}else{ $selected=''; }
                                                                        echo '<option value="' . $key . '" ' . $selected . '>' . $value . '</option>';
                                                                    endforeach;
                                                                    ?>
                                                                     <input type="hidden" id="emp_sys_desc_id" name="emp_sys_desc_id" value="" />
                                                                </select>
                                                            </div>
                                                            
                                                            <div class="col-md-3 form-group">
                                                                <label for="emp_type">Employee Type</label>
                                                                <select name="emp_type" id="emp_type" class="form-control single-select req " >
                                                                    <option value="">Select Type</option>
                                                                    <option value="1" <?=(!empty($dataRow->emp_type) && $dataRow->emp_type == "1")?"selected":""?>>Permanent (Fix)</option>
                                                                    <option value="2" <?=(!empty($dataRow->emp_type) && $dataRow->emp_type == "2")?"selected":""?>>Permanent (Hourly)</option>
                                                                    <option value="3" <?=(!empty($dataRow->emp_type) && $dataRow->emp_type == "3")?"selected":""?>>Temporary</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-3 form-group">
                                                                <label for="emp_category">Emp Category</label>
                                                                <select name="emp_category" id="emp_category" class="form-control single-select req">
                                                                    <option value="">Select Category</option>
                                                                    <?php
                                                                        foreach($categoryData as $row):
                                                                            $selected = (!empty($dataRow->emp_category) && $row->id == $dataRow->emp_category)?"selected":"";
                                                                            echo '<option value="'.$row->id.'" '.$selected.'>'.$row->category.'</option>';
                                                                        endforeach;
                                                                    ?>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-3 form-group">
                                                                <label for="pf_applicable">PF Applicable</label>
                                                                <select name="pf_applicable" id="pf_applicable" class="form-control " >
                                                                    <option value="0" <?=(!empty($dataRow->pf_applicable) && $dataRow->pf_applicable == "0")?"selected":""?>>No</option>
                                                                    <option value="1" <?=(!empty($dataRow->pf_applicable) && $dataRow->pf_applicable == "1")?"selected":""?>>Yes</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-3 form-group">
                                                                <label for="pf_no">PF Number</label>
                                                                <input type="text" name="pf_no" id="pf_no" class="form-control" value="<?=(!empty($dataRow->pf_no))?$dataRow->pf_no:""?>" />
                                                            </div>

                                                            <div class="col-md-3 form-group">
                                                                <label for="uan_no">UAN Number</label>
                                                                <input type="text" name="uan_no" id="uan_no" class="form-control" value="<?=(!empty($dataRow->uan_no))?$dataRow->uan_no:""?>" />
                                                            </div>                                                            
                                                            <div class="col-md-3 form-group">
                                                                <label for="canteen">Canteen?</label>
                                                                <select name="canteen" id="canteen" class="form-control single-select ">
                                                                    <option value="1" <?=(!empty($dataRow->canteen) && $dataRow->canteen == 1)?"selected":""?>>Yes</option>
                                                                    <option value="0" <?=(!empty($dataRow) && $dataRow->canteen == 0)?"selected":""?>>No</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-3 form-group">
                                                                <label for="quarter">Quarter</label>
                                                                <select name="quarter" id="quarter" class="form-control single-select ">
                                                                    <option value="0" <?=(!empty($dataRow->quarter) && $dataRow->quarter == 0)?"selected":""?>>No</option>
                                                                    <option value="1" <?=(!empty($dataRow->quarter) && $dataRow->quarter == 1)?"selected":""?>>Yes</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-3 form-group">
                                                                <label for="quarter_charge">Quarter Charge</label>
                                                                <input type="text" name="quarter_charge" class="form-control floatonly req" value="<?=(!empty($dataRow->quarter_charge))?$dataRow->quarter_charge:""?>" />
                                                            </div>
                                                            
                                                            <div class="col-md-3 form-group">
    															<label for="sal_pay_mode">Payment Mode</label>
    													        <select name="sal_pay_mode" id="sal_pay_mode" class="form-control single-select">
    													            <option value="BANK" <?=((!empty($dataRow->sal_pay_mode) && $dataRow->sal_pay_mode == 'BANK')?'selected':'')?>>BANK</option>
    													            <option value="CASH" <?=((!empty($dataRow->sal_pay_mode) && $dataRow->sal_pay_mode == 'CASH')?'selected':'')?>>CASH</option>
    													            <option value="CB" <?=((!empty($dataRow->sal_pay_mode) && $dataRow->sal_pay_mode == 'CB')?'selected':'')?>>CASH/BANK</option>
    													        </select>
    														</div>
                                                            <div class="col-md-4 form-group">
                                                                <label for="bank_name">Bank Name</label>
                                                                <input type="text" name="bank_name" class="form-control" value="<?=(!empty($dataRow->bank_name))?$dataRow->bank_name:""?>" />
                                                            </div>
                                                            <div class="col-md-5 form-group">
                                                                <label for="ename_bank">Emp. Name(Bank)</label>
                                                                <input type="text" name="ename_bank" class="form-control" value="<?=(!empty($dataRow->ename_bank))?$dataRow->ename_bank:""?>" />
                                                            </div>

                                                            <div class="col-md-5 form-group">
                                                                <label for="bank_branch">Bank Branch</label>
                                                                <input type="text" name="bank_branch" class="form-control" value="<?=(!empty($dataRow->bank_branch))?$dataRow->bank_branch:""?>" />
                                                            </div>
                                                            <div class="col-md-3 form-group">
                                                                <label for="account_no">Account No</label>
                                                                <input type="text" name="account_no" class="form-control" value="<?=(!empty($dataRow->account_no))?$dataRow->account_no:""?>" />
                                                            </div>
                                                            <div class="col-md-4 form-group">
                                                                <label for="ifsc_code">Ifsc Code</label>
                                                                <div class="input-group">
                                                                    <input type="text" name="ifsc_code" class="form-control" value="<?=(!empty($dataRow->ifsc_code))?$dataRow->ifsc_code:""?>" />
                                                                    <button type="button" class="btn btn-outline-success btn-save float-right ml-2" onclick="save('workProfile','editProfile');"><i class="fa fa-check"></i> Save</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>

                                            <div class="tab-pane fade" id="documents" role="tabpanel" aria-labelledby="pills-documents-tab">
                                                <form id="getEmpDocuments" enctype="multipart/form-data">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <input type="hidden" name="id" id="id" value="" />
                                                            <input type="hidden" name="emp_id" id="emp_id" value="<?=$emp_id ?>" />

                                                            <div class="col-md-4 form-group">
                                                                <label for="doc_name">Document Name</label>
                                                                <select name="doc_name" id="doc_name" class="form-control single-select req">
                                                                    <option value="Aadhar Card">Aadhar Card</option>
                                                                    <option value="PAN Card">PAN Card</option>
                                                                    <option value="Passbook">Passbook</option>
                                                                    <option value="Salary Slip">Salary Slip</option>
                                                                    <option value="Other Document">Other Document</option>
                                                                </select>
                                                                <!--<input type="text" name="doc_name" id="doc_name" class="form-control req" value="" />-->
                                                            </div>
                                                            <div class="col-md-4 form-group">
                                                                <label for="doc_no">Document No.</label>
                                                                <input type="text" name="doc_no" id="doc_no" class="form-control req" value="" />
                                                            </div>
                                                            <div class="col-md-4 form-group">
                                                                <label for="doc_file">Document File</label>
                                                                <div class="input-group">
                                                                    <input type="file" name="doc_file" id="doc_file" class="form-control-file" style="width:60%;" />
                                                                    <button type="button" class="btn btn-outline-success btn-save float-right ml-2" onclick="saveEmpDocuments('getEmpDocuments','saveEmpDocumentsParam');"><i class="fa fa-check"></i> Save</button>
                                                                </div>
                                                            </div>
                                                            <!--<div class="col-md-3 form-group">
                                                                <label for="doc_type">Document Type</label>
                                                                <div class="input-group">
                                                                    <select name="doc_type" id="doc_type" class="form-control req" style="width:50%;">
                                                                        <option value="">Select Document Type </option>
                                                                        <option value="1">Extra Document</option>
                                                                        <option value="2">Aadhar Card</option>
                                                                        <option value="3">Basic Rules</option>
                                                                    </select>
                                                                </div>                
                                                            </div>-->
                                                        </div>
                                                    </div>
                                                </form>
                                                <hr>
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table id="inspection" class="table table-bordered align-items-center">
                                                            <thead class="thead-info">
                                                                <tr>
                                                                    <th style="width:5%;">#</th>
                                                                    <th class="text-center">Document Name</th>
                                                                    <th class="text-center">Document No.</th>            
                                                                    <th class="text-center">Document File</th>
                                                                    <th class="text-center" style="width:10%;">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="docBody">
                                                                <?php
                                                                    if(!empty($docData)):
                                                                        $i=1;
                                                                        foreach($docData as $row):
                                                                            echo '<tr>
                                                                                        <td class="text-center">'.$i++.'</td>
                                                                                        <td class="text-center">'.$row->doc_name.'</td>
                                                                                        <td class="text-center">'.$row->doc_no.'</td>
                                                                                        <td class="text-center">'.((!empty($row->doc_file))?'<a href="'.base_url('assets/uploads/emp_documents/'.$row->doc_file).'" target="_blank"><i class="fa fa-download"></i></a>':"") .'</td>
                                                                                        <td class="text-center">
                                                                                            <button type="button" onclick="trashEmpDocuments('.$row->id.','.$row->emp_id.');" class="btn btn-outline-danger waves-effect waves-light btn-delete permission-remove"><i class="ti-trash"></i></button>
                                                                                        </td>
                                                                                    </tr>';
                                                                        endforeach;
                                                                    else:
                                                                        echo '<tr><td colspan="7" style="text-align:center;">No Data Found</td></tr>';
                                                                    endif;
                                                                ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        
                                            <div class="tab-pane fade" id="nomination" role="tabpanel" aria-labelledby="pills-nomination-tab">
                                                <form id="getEmpNom">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <input type="hidden" name="id" id="id" class="id" value="" />
                                                            <input type="hidden" name="emp_id" id="emp_id" value="<?= (!empty($dataRow->emp_id)) ? $dataRow->emp_id : $emp_id; ?>" />
                                                            <div class="col-md-4 form-group">
                                                                <label for="nom_name">Name</label>
                                                                <input type="text" id="nom_name" name="nom_name" class="form-control req" placeholder="Name" value="" />
                                                            </div>
                                                            <div class="col-md-4 form-group">
                                                                <label for="nom_gender">Gender</label>
                                                                <select id="nom_gender" name="nom_gender" class="form-control single-select">
                                                                    <?php
                                                                        foreach ($genderData as $value) :
                                                                            echo '<option value="' . $value . '">' . $value . '</option>';
                                                                        endforeach;
                                                                    ?>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4 form-group">
                                                                <label for="nom_relation">Relation</label>
                                                                <input type="text" id="nom_relation" name="nom_relation" class="form-control req" placeholder="Relation" value="" />
                                                            </div>
                                                            <div class="col-md-4 form-group">
                                                                <label for="nom_dob">Date of birth</label>
                                                                <input type="date" id="nom_dob" name="nom_dob" class="form-control req" placeholder="mm-dd-yyyy" value="" />
                                                            </div>
                                                            <div class="col-md-4 form-group">
                                                                <label for="nom_proportion">Proportion</label>
                                                                <input type="text" id="nom_proportion" name="nom_proportion" class="form-control" placeholder="Proportion" value="" />
                                                            </div>
                                                            <div class="col-md-2">
                                                                <button type="button" class="btn waves-effect waves-light btn-outline-success btn-save mt-30" onclick="updateEmpNom('getEmpNom','updateEmpNom');"><i class="fa fa-check"></i> Save</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table id="empNomtbl" class="table table-bordered align-items-center">
                                                            <thead class="thead-info">
                                                                <tr>
                                                                    <th style="width:5%;">#</th>
                                                                    <th>Name</th>
                                                                    <th>Gender</th>
                                                                    <th>Relation</th>
                                                                    <th>Date of birth</th>
                                                                    <th>Proportion</th>
                                                                    <th class="text-center" style="width:10%;">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="empNomBody">
                                                                <?php
                                                                    if (!empty($empNom)) : $i = 1;
                                                                        foreach ($empNom as $row) :
                                                                            echo '<tr>
                                                                                    <td>' . $i++ . '</td>
                                                                                    <td>' . $row->nom_name . '</td>
                                                                                    <td>' . $row->nom_gender . '</td>
                                                                                    <td>' . $row->nom_relation . '</td>
                                                                                    <td>' . $row->nom_dob . '</td>
                                                                                    <td>' . $row->nom_proportion . ' </td>
                                                                                    <td class="text-center">
                                                                                        <button type="button" onclick="trashEmpNom('.$row->id.','.$row->emp_id.');" class="btn btn-outline-danger waves-effect waves-light btn-delete permission-remove"><i class="ti-trash"></i></button>
                                                                                    </td>
                                                                                </tr>';
                                                                        endforeach;
                                                                    else:
                                                                        echo '<tr><td colspan="7" style="text-align:center;">No Data Found</td></tr>';
                                                                    endif;
                                                                ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="education" role="tabpanel" aria-labelledby="pills-education-tab">
                                                <form id="getEmpEdu">                                                    
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <input type="hidden" name="id" id="id" class="id" value="" />
                                                            <input type="hidden" name="emp_id" id="emp_id" value="<?= (!empty($dataRow->emp_id)) ? $dataRow->emp_id : $emp_id; ?>" />
                                                            <div class="col-md-3 form-group">
                                                                <label for="course">Course</label>
                                                                <input type="text" id="course" name="course" class="form-control req" placeholder="Course" value="" />
                                                            </div>
                                                            <div class="col-md-3 form-group">
                                                                <label for="university">University/Board</label>
                                                                <input type="text" id="university" name="university"  class="form-control" placeholder="University/Board" value="" />
                                                            </div>
                                                            <div class="col-md-3 form-group">
                                                                <label for="passing_year">Passing Year</label>
                                                                <input type="text" id="passing_year" name="passing_year"  class="form-control req" placeholder="Passing Year" value="" />
                                                            </div>
                                                            <div class="col-md-3 form-group">
                                                                <label for="grade">Per./Grade</label>
                                                                <div class="input-group">
                                                                    <input type="text" id="grade" name="grade"  class="form-control req" placeholder="Per./Grade" value="" />
                                                                    <button type="button" class="btn btn-outline-success btn-save float-right ml-2" onclick="updateEmpEdu('getEmpEdu','updateEmpEdu');"><i class="fa fa-check"></i> Save</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table id="empEdutbl" class="table table-bordered align-items-center">
                                                            <thead class="thead-info">
                                                                <tr>
                                                                    <th style="width:5%;">#</th>
                                                                    <th>Course</th>
                                                                    <th>University/Board</th>
                                                                    <th>Passing Year</th>
                                                                    <th>Per./Grade</th>
                                                                    <th class="text-center" style="width:10%;">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="empEduBody">
                                                                <?php
                                                                    if (!empty($empEdu)) :
                                                                        $i = 1;
                                                                        foreach ($empEdu as $row) :
                                                                            echo '<tr>
                                                                                <td>' . $i++ . '</td>
                                                                                <td>' . $row->course . '</td>
                                                                                <td>' . $row->university . '</td>
                                                                                <td>' . $row->passing_year . ' </td>
                                                                                <td>' . $row->grade . '</td>
                                                                                <td class="text-center">
                                                                                    <button type="button" onclick="trashEmpEdu('.$row->id.','.$row->emp_id.');" class="btn btn-outline-danger waves-effect waves-light btn-delete permission-remove"><i class="ti-trash"></i></button>
                                                                                </td>
                                                                            </tr>';
                                                                        endforeach;
                                                                    else:
                                                                        echo '<tr><td colspan="6" style="text-align:center;">No Data Found</td></tr>';
                                                                    endif;
                                                                ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="tab-pane fade" id="salary" role="tabpanel" aria-labelledby="pills-salary-tab">
                                                <div class="card-body">
                                                    <form id="empCTCStructure" class="p-3">
                                                        <?php
                                                            $canteenCharges = $this->masterModel->getMasterOptions();
                                                            echo '<input type="hidden" id="ctc_cb_charge" value="'.$canteenCharges->bf_charge.'">';
                                                            echo '<input type="hidden" id="ctc_cl_charge" value="'.$canteenCharges->cl_charge.'">';
                                                            echo '<input type="hidden" id="ctc_cd_charge" value="'.$canteenCharges->cd_charge.'">';
                                                            echo '<input type="hidden" id="max_bonus_limit" value="'.$canteenCharges->max_bonus_limit.'">';
                                                            echo '<input type="hidden" id="master_bonus_per" value="'.$canteenCharges->bonus_per.'">';
                                                        ?>
                                                        <input type="hidden" name="ctc_emp_id" value="<?=(!empty($dataRow->id))?$dataRow->id:""; ?>" />
                                                        <input type="hidden" name="ctc_emp_type" value="<?=(!empty($dataRow->emp_type))?$dataRow->emp_type:0; ?>" />
                                                        
                                                        <input type="hidden" name="org_ctc_amount" id="org_ctc_amount" value="" />
                                                        <input type="hidden" name="gross_pay" id="gross_pay" value="" />
                                                        <input type="hidden" name="org_gross_pay" id="org_gross_pay" value="" />
                                                        <input type="hidden" name="net_pay" id="net_pay" value="" />
                                                        <input type="hidden" name="org_net_pay" id="org_net_pay" value="" />
                                                        <div class="row">
                                                            <div class="col-md-8 form-group">                            
                                                                <div class="error ctc_emp_id"></div>
                                                                <label for="ctc_format">Selct CTC Format</label>
                                                                <span class="float-right text-danger m-r-15" id="structure_inactive"><a href="javascript:void(0)" id="structure_inactive_link" class="text-danger" data-structure_id="">In-Active</a></span>
                                                                <div class="input-group">
                                                                    <select name="ctc_format" id="ctc_format" class="form-control single-select req" style="width:80%;">
                                                                        <option value="">Selct CTC Format</option>
                                                                        <?php
                                                                            if(!empty($ctcFormat)):
                                                                                foreach($ctcFormat as $row):
                                                                                    echo '<option value="'.$row->id.'" data-salary_duration="'.$row->salary_duration.'">'.$row->format_name.'</option>';
                                                                                endforeach;
                                                                            endif;
                                                                        ?>
                                                                    </select>
                                                                    <div class="input-group-append">
                                                                        <button type="button" class="btn btn-success btn-save float-right" id="loadSalaryStructure"><i class="fas fa-sync-alt"></i> Load</button>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-4 form-group" id="ctc_amount_div">
                                                                <label for="ctc_amount">Actual Wage</label>
                                                                <input type="text" name="ctc_amount" id="ctc_amount" class="form-control claculateSummary floatOnly" value="" />
                                                            </div>
                                                        </div>
                                                    
                                                        <div class="row">
                                                            <div class="error salary_head"></div>
                                                            <div class="col-md-12 ctcStructure">
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="card-footer" align="right">
                                                    <button type="button" class="btn btn-outline-success btn-save" onclick="saveEmpSalaryStructure('empCTCStructure','saveEmpSalaryStructure');"><i class="fa fa-check"></i> Save</button>
                                                </div>
                                            </div>
                                            
                                            <div class="tab-pane fade" id="icard" role="tabpanel" aria-labelledby="pills-icard-tab">
                                                <form id="emoIcard">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <br>
															<?php
																$ic_bg = ((empty($dataRow->cm_id)) ? base_url('assets/images/ic-1.png') : base_url('assets/images/ic-1.png'));
																$lh_padding = 'padding-top:90px;';
															?>
															<div class="col-md-4"></div>
                                                            <div class="col-md-4">
																<div class="ic" id="ic-wrapper" style="background:#fff url('<?=$ic_bg?>') no-repeat;background-size:100% 100%;">
																	<div class="ic-content" style="<?=$lh_padding?>">
																		<div class="signature-img">
																			<img src="<?=base_url('assets/uploads/emp_profile/'.$profile_pic) ?>" alt="">
																		</div>
																		<div class="name-title">
																			<h1><?=$empData->emp_name?><span>Code : <?=$empData->emp_code?></span></h1>
																		</div>
																		<table style="width:100%;text-align:left;margin-left:10px;">
                                                                            <!--<tr>
                                                                                <th style="width:25px;"><i class="fas fa-birthday-cake fs-20"></i></th>
                                                                                <td><?=date('d-m-Y',strtotime($empData->emp_birthdate))?></td>
                                                                            </tr>-->
                                                                            <tr>
                                                                                <th style="width:10%;"><i class="fas fa-phone" style="transform: rotate(90deg);"></i></th>
                                                                                <td style="width:40%;"><?=$empData->emp_contact?></td>
                                                                                <th style="width:10%;"><i class="fas fa-user"></i></th>
                                                                                <td style="width:40%;"><?=$empData->name?></td>
                                                                            </tr>
                                                                            <tr>
                                                                                <th><i class="fas fa-map-marker-alt"></i></th>
                                                                                <td colspan="3" class="fs-10"><?=$empData->emp_address?></td>
                                                                            </tr>
                                                                        </table>
																		<div class="width80"><div class="divider light"></div></div>
																		<?php
																			$empQr = ((!empty($qrCode)) ? base_url($qrCode) : '');
																			if(!empty($qrCode)){echo '<img src="'.$empQr.'" alt="" class="empQr" >';}
																		?>
																	</div>
																	<h2 class="ic-auth"><i>This is computer generated I-CARD</i></h2>
																</div>
																<!--<button type="button" class="btn waves-effect waves-light btn-facebook saveIC" datatip="Save I-Card" flow="down"><i class="fas fa-address-card"></i> Save I-Card</button>
																<a href="#" class="btn waves-effect waves-light btn-twitter downloadIC" datatip="Save I-Card" flow="down"><i class="fas fa-address-card"></i> Save I-Card</a>-->
															</div>
                                                        </div>
                                                    </div>
                                                </form>   
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Column -->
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
	$(document).on("change", ".uploadProfileInput", function () {
		var triggerInput = this;
		var currentImg = $(this).closest(".pic-holder").find(".pic").attr("src");
		var holder = $(this).closest(".pic-holder");
		var wrapper = $(this).closest(".profile-pic-wrapper");
		$(wrapper).find('[role="alert"]').remove();
		triggerInput.blur();
		var files = !!this.files ? this.files : [];
		if (!files.length || !window.FileReader) {return;}
		var emp_id = $("#emp_id").val();
		if (/^image/.test(files[0].type)) {
			// only image file
			var reader = new FileReader(); // instance of the FileReader
			reader.readAsDataURL(files[0]); // read the local file

			reader.onloadend = function () {
				$(holder).addClass("uploadInProgress");
				$(holder).find(".pic").attr("src", this.result);
				$(holder).append('<div class="upload-loader"><div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div></div>');
				
				var fd = new FormData();
				var files_pics = $('#newProfilePhoto')[0].files;
				if(files_pics.length > 0 ){
					fd.append('emp_profile',files_pics[0]);
					fd.append('emp_id',emp_id);
					$.ajax({
						url: base_url + controller + '/updateProfilePic',
						data:fd,
						type: "POST",
						processData:false,
						contentType:false,
						cache: false,
						global:false,
						dataType:"json",
					}).done(function(data){
						if(data.status===0){
							toastr.error(data.message, 'Error', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
						}else if(data.status==1){ 
							toastr.success(data.message, 'Success', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
						}
						$(holder).removeClass("uploadInProgress");
						$(holder).find(".upload-loader").remove();
						$(triggerInput).val("");
					});
				}
			};
		}
		else{
			toastr.error('Please choose the valid image.', 'Error', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
			$(wrapper).find('role="alert"').remove();
		}
	});

    /*$(document).on("change keyup","._org_basic,._basic",function(){
        if($("#workProfile #on_role_date").val() != "" && $("#workProfile #pf_applicable").val() != 1){
            var value = $(this).val();
            if(parseFloat(value) < 1){
                $(this).addClass("is-invalid");
                $(".btn-save").prop("disabled",true);
                if($("#ctc_format :selected").data("salary_duration") == "H"){ 
                    $("._org_basic").removeClass("is-invalid"); 
                }
            }else{
                $(this).removeClass("is-invalid");
                if($('.is-invalid').length == 0){
                    $(".btn-save").prop("disabled",false);
                }                
            }            
        }

        if($('.is-invalid').length == 0){
            $(".btn-save").prop("disabled",false);
        } 
    });*/

    $(document).on("change","#ctc_format",function(){
        var salary_duration = $("#ctc_format :selected").data("salary_duration");
        if(salary_duration == "H"){ $("#ctc_amount_div").show(); }else{ $("#ctc_amount_div").hide(); }
    });

    $(document).on('change','.cal_method',function(){
        var id = $(this).data('id') || 0;
        var effect_in = $(this).data('effect_in') || 3;
        var system_code = $("#"+id+"_system_code").val() || "";
        var salary_duration = $("#ctc_format :selected").data("salary_duration");
        var value = $(this).val();
        if($.inArray(system_code,["pf","pt","lwf","gratuity","bonus","cpf","la"]) !== -1){
            $("#"+id+"_method_value").prop('readonly',true);
        }else{
            if($(this).find(":selected").val() == 2){
                $("#"+id+"_method_value").prop('readonly',false);
                if(effect_in == 1){
                    $("#"+id+"_org_cal_value").val("");
                    $("#"+id+"_org_cal_value").prop('readonly',true);
                }else if(effect_in == 2){
                    $("#"+id+"_cal_value").val("");
                    $("#"+id+"_cal_value").prop('readonly',true);
                }else{
                    if(salary_duration != "H"){
                        $("#"+id+"_org_cal_value").val("");
                        $("#"+id+"_org_cal_value").prop('readonly',true);
                    }
                    $("#"+id+"_cal_value").val("");
                    $("#"+id+"_cal_value").prop('readonly',true);
                }                
            }else{
                $("#"+id+"_method_value").prop('readonly',true);
                if(effect_in == 1){
                    $("#"+id+"_org_cal_value").val("");
                    $("#"+id+"_org_cal_value").prop('readonly',false);
                }else if(effect_in == 2){
                    $("#"+id+"_cal_value").val("");
                    $("#"+id+"_cal_value").prop('readonly',false);
                }else{
                    if(salary_duration != "H"){
                        $("#"+id+"_org_cal_value").val("");
                        $("#"+id+"_org_cal_value").prop('readonly',false);
                    }
                    $("#"+id+"_cal_value").val("");
                    $("#"+id+"_cal_value").prop('readonly',false);                    
                }
            }            
        }

        if($("#workProfile #on_role_date").val() == ""){
            $("#"+id+"_cal_value").val(0);
            $("#"+id+"_cal_value").prop('readonly',true);  
            $("#"+id+"_org_cal_value").val(0);
            $("#"+id+"_org_cal_value").prop('readonly',true);
        }

    });

    $(document).on('keyup change','.claculateSummary',function(){
        var salary_duration = $("#ctc_format :selected").data("salary_duration");
        var actual_salary = 0; var orgBasicAmount = 0;var orgHraAmount = 0; var basicAmount = 0;var hraAmount = 0;

        var ctcAmount = 0;
        if(salary_duration == "H"){
            ctcAmount = $("#ctc_amount").val() || 0;
            var hourly = parseFloat(parseFloat(ctcAmount) / 8).toFixed(2);
            var day = parseFloat(parseFloat(hourly) * 8).toFixed(2);
            actual_salary = parseFloat(parseFloat(day) * 30).toFixed(0);
        }
        
        $(".orgEarningHead").each(function(){
            var value = $(this).val() || 0;
            var id = $(this).data('id') || 0;
            var col = $(this).data('col') || "";
            var method = $("#"+id+"_cal_method").val() || 0;
            var method_value = $("#"+id+"_method_value").val() || 0;
            var system_code = $("#"+id+"_system_code").val() || "";

            var orgAmount = 0;
            if(method == 1){
                orgAmount = parseFloat(value).toFixed(0);
            }else{
                orgAmount = parseFloat(((parseFloat(orgBasicAmount) * parseFloat(method_value))/100)).toFixed(0);
            }            

            if(system_code == "basic" && salary_duration == "H"){ 
                orgAmount = actual_salary; 
                $("#"+id+"_org_cal_value").val(0);
                $("#"+id+"_org_cal_value").val(orgAmount);
            }
            if(system_code == "hra"){ orgHraAmount = orgAmount; }
            if(system_code == "basic"){ orgBasicAmount = orgAmount; }

            var travelingCharge = $("#workProfile #traveling_charge").val() || 0;
            travelingCharge = (parseFloat(travelingCharge) * 30).toFixed(0);
            if(system_code == "ca"){                
                if(parseFloat(travelingCharge) > 0){
                    if(salary_duration == "H"){
                        $("#"+id+"_org_cal_value").val(0);
                        $("#"+id+"_org_cal_value").val(travelingCharge);
                    }                    
                }
            }

            if(method == 2){
                $("#"+id+"_org_cal_value").val(0);
                $("#"+id+"_org_cal_value").val(orgAmount);
            }
        });

        $(".earningHead").each(function(){
            var value = $(this).val() || 0;
            var id = $(this).data('id') || 0;
            var col = $(this).data('col') || "";
            var method = $("#"+id+"_cal_method").val() || 0;
            var method_value = $("#"+id+"_method_value").val() || 0;
            var system_code = $("#"+id+"_system_code").val() || "";

            var amount = 0;
            if($("#workProfile #on_role_date").val() != ""){
                if(method == 1){
                    amount = parseFloat(parseFloat(value)).toFixed(0);
                }else{
                    amount = parseFloat(((parseFloat(basicAmount) * parseFloat(method_value))/100)).toFixed(0);
                }

                if(system_code == "basic" && salary_duration == "H"){ basicAmount = amount; }
                if(system_code == "hra"){ hraAmount = amount; }
                if(system_code == "basic"){ basicAmount = amount; }

                if(method == 2){
                    $("#"+id+"_cal_value").val(0);
                    $("#"+id+"_cal_value").val(amount);
                }
            }else{
                $("#"+id+"_cal_value").val(0);
                $("#"+id+"_cal_value").prop('readonly',true);
            }

            var diff = 0; var orgAmount = $("#"+id+"_org_cal_value").val() || 0;
            diff = parseFloat(parseFloat(orgAmount) - parseFloat(amount)).toFixed(0);
            $("#"+id+"_cal_diff").val(diff);
        });

        var grossOrgAmtArray = $(".orgEarningHead").map(function(){ return $(this).val(); }).get();
        var grossOrgAmtSum = 0;
        $.each(grossOrgAmtArray,function(){grossOrgAmtSum += parseFloat(this) || 0;}); 
        $("#_org_gross_salary").html(grossOrgAmtSum);
        $("#org_gross_pay").val(grossOrgAmtSum);
        
        var grossAmtArray = $(".earningHead").map(function(){ return $(this).val(); }).get();
        var grossAmtSum = 0;
        $.each(grossAmtArray,function(){grossAmtSum += parseFloat(this) || 0;}); 
        $("#_gross_salary").html(grossAmtSum);
        $("#gross_pay").val(grossAmtSum);

        var grossAmtDiffArray = $(".earningDiff").map(function(){ return $(this).val(); }).get();
        var grossAmtDiffSum = 0;
        $.each(grossAmtDiffArray,function(){grossAmtDiffSum += parseFloat(this) || 0;}); 
        $("#_gross_diff").html(grossAmtDiffSum);

        $(".orgBenefitHead").each(function(){
            var value = $(this).val() || 0;
            var id = $(this).data('id') || 0;
            var col = $(this).data('col') || "";
            var method = $("#"+id+"_cal_method").val() || 0;
            var method_value = $("#"+id+"_method_value").val() || 0;
            var system_code = $("#"+id+"_system_code").val() || "";            
            
            var orgAmount = 0;
            if($("#workProfile #on_role_date").val() != ""){
                if($.inArray(system_code,["gratuity","bonus","cpf","la"]) !== -1){
                    if(system_code == "cpf"){
                        if($("#workProfile #pf_applicable").val() == 1){
                            var basic_value = 0;
                            /* if(salary_duration == "H"){
                                basic_value = parseFloat(parseFloat(grossAmtSum) - parseFloat(hraAmount)).toFixed(0);
                            }else{
                                basic_value = parseFloat(parseFloat(grossOrgAmtSum) - parseFloat(orgHraAmount)).toFixed(0);
                            } */

                            basic_value = parseFloat(parseFloat(grossOrgAmtSum) - parseFloat(orgHraAmount)).toFixed(0);
                            
                            if(parseFloat(basic_value) >= 15000){
                                orgAmount = parseFloat((15000 * parseFloat(method_value)) / 100).toFixed(0);
                            }else{
                                orgAmount = parseFloat((parseFloat(basic_value) * parseFloat(method_value)) / 100).toFixed(0);
                            }

                            if(parseFloat(grossOrgAmtSum) <= 0){
                                orgAmount = 0;
                            }
                        }
                    }

                    if(salary_duration == "H"){
                        if(system_code == "bonus" && $("#workProfile #bonus_applicable").val() == 1){
                            if(method == 1){
                                orgAmount = parseFloat(parseFloat(value)).toFixed(0);
                            }else{
                                var bonus = parseFloat((30/12) * parseFloat(ctcAmount)).toFixed(0);
                                if(bonus < 1000){
                                    orgAmount = bonus;
                                }else{
                                    orgAmount = 1000;
                                }
                            }                            
                        }

                        if(system_code == "gratuity" && $("#workProfile #gratuity_applicable").val() == 1){
                            if(method == 1){
                                orgAmount = parseFloat(parseFloat(value)).toFixed(0);
                            }else{
                                orgAmount = parseFloat(((parseFloat(orgBasicAmount) * parseFloat(method_value))/100)).toFixed(0);
                            }
                        }
                    }else{

                        if(system_code == "bonus" && $("#workProfile #bonus_applicable").val() == 1){
                            if(method == 1){
                                orgAmount = parseFloat(parseFloat(value)).toFixed(0);
                            }else{
                                orgAmount = parseFloat(((parseFloat(orgBasicAmount) * parseFloat(method_value))/100)).toFixed(0);
                            }
                        }

                        if(system_code == "gratuity" && $("#workProfile #gratuity_applicable").val() == 1){
                            if(method == 1){
                                orgAmount = parseFloat(parseFloat(value)).toFixed(0);
                            }else{
                                orgAmount = parseFloat(((parseFloat(orgBasicAmount) * parseFloat(method_value))/100)).toFixed(0);
                            }
                        }
                    }

                    if(system_code == "la" && $("#workProfile #la_applicable").val() == 1){
                        orgAmount = parseFloat(((parseFloat(grossOrgAmtSum) / 30) *  parseFloat(method_value))).toFixed(0);
                    }

                    $("#"+id+"_org_cal_value").val(0);
                    $("#"+id+"_org_cal_value").val(orgAmount);
                }else{
                    if(method == 2){
                        orgAmount = parseFloat(((parseFloat(grossOrgAmtSum) * parseFloat(method_value))/100)).toFixed(0);
                        $("#"+id+"_org_cal_value").val(0);
                        $("#"+id+"_org_cal_value").val(orgAmount);
                    }
                }
            }else{
                $("#"+id+"_org_cal_value").val(0);
                $("#"+id+"_org_cal_value").prop('readonly',true);

                if(salary_duration == "H"){
                    if(system_code == "bonus" && $("#workProfile #bonus_applicable").val() == 1){
                        if(method == 1){
                            orgAmount = parseFloat(parseFloat(value)).toFixed(0);
                        }else{
                            var bonus = parseFloat((30/12) * parseFloat(ctcAmount)).toFixed(0);
                            if(bonus < 1000){
                                orgAmount = bonus;
                            }else{
                                orgAmount = 1000;
                            }
                        }

                        $("#"+id+"_org_cal_value").val(orgAmount);
                    }
                }
            }
        });

        $(".benefitHead").each(function(){
            var value = $(this).val() || 0;
            var id = $(this).data('id') || 0;
            var col = $(this).data('col') || "";
            var method = $("#"+id+"_cal_method").val() || 0;
            var method_value = $("#"+id+"_method_value").val() || 0;
            var system_code = $("#"+id+"_system_code").val() || "";
            
            var amount = 0;
            if($("#workProfile #on_role_date").val() != ""){
                if($.inArray(system_code,["gratuity","bonus","cpf","la"])  !== -1){
                    if(system_code == "cpf"){
                        if($("#workProfile #pf_applicable").val() == 1){
                            var basic_value = 0;
                            basic_value = parseFloat(parseFloat(grossAmtSum) - parseFloat(hraAmount)).toFixed(0);
                            if(parseFloat(basic_value) >= 15000){
                                amount = parseFloat((15000 * parseFloat(method_value)) / 100).toFixed(0);
                            }else{
                                amount = parseFloat((parseFloat(basic_value) * parseFloat(method_value)) / 100).toFixed(0);
                            }
                        }
                    }

                    if(system_code == "bonus" && $("#workProfile #bonus_applicable").val() == 1){
                        if(method == 1){
                            amount = parseFloat(parseFloat(method_value)).toFixed(0);
                        }else{
                            amount = parseFloat(((parseFloat(basicAmount) * parseFloat(method_value))/100)).toFixed(0);
                        }
                    }

                    if(system_code == "gratuity" && $("#workProfile #gratuity_applicable").val() == 1){
                        if(method == 1){
                            amount = parseFloat(parseFloat(method_value)).toFixed(0);
                        }else{
                            amount = parseFloat(((parseFloat(basicAmount) * parseFloat(method_value))/100)).toFixed(0);
                        }
                    }           

                    if(system_code == "la" && $("#workProfile #la_applicable").val() == 1){
                        amount = parseFloat(((parseFloat(grossAmtSum) / 30) *  parseFloat(method_value))).toFixed(0);
                    }

                    $("#"+id+"_cal_value").val(0);
                    $("#"+id+"_cal_value").val(amount);
                }else{
                    if(method == 1){
                        amount = parseFloat(value).toFixed(0);
                    }else{
                        amount = parseFloat(((parseFloat(grossAmtSum) * parseFloat(method_value))/100)).toFixed(0);
                        $("#"+id+"_cal_value").val(0);
                        $("#"+id+"_cal_value").val(amount);
                    }
                }   
            }else{
                $("#"+id+"_cal_value").val(0);
                $("#"+id+"_cal_value").prop('readonly',true);
            }         

            var diff = 0; var orgAmount = $("#"+id+"_org_cal_value").val() || 0;
            diff = parseFloat(parseFloat(orgAmount) - parseFloat(amount)).toFixed(0);
            $("#"+id+"_cal_diff").val(diff);           
        });

        var grossCtcOrgAmtArray = $(".orgBenefitHead").map(function(){ return $(this).val(); }).get();
        var grossCtcOrgAmtSum = grossOrgAmtSum;
        $.each(grossCtcOrgAmtArray,function(){grossCtcOrgAmtSum += parseFloat(this) || 0;}); 
        $("#_org_ctc_salary").html(grossCtcOrgAmtSum);
        
        var grossCtcAmtArray = $(".benefitHead").map(function(){ return $(this).val(); }).get();
        var grossCtcAmtSum = grossAmtSum;
        $.each(grossCtcAmtArray,function(){grossCtcAmtSum += parseFloat(this) || 0;}); 
        $("#_ctc_salary").html(grossCtcAmtSum);

        var grossCtcAmtDiffArray = $(".benefitDiff").map(function(){ return $(this).val(); }).get();
        var grossCtcAmtDiffSum = grossAmtDiffSum;
        $.each(grossCtcAmtDiffArray,function(){grossCtcAmtDiffSum += parseFloat(this) || 0;}); 
        $("#_ctc_diff").html(grossCtcAmtDiffSum);

        $(".orgDeductionHead").each(function(){
            var value = $(this).val() || 0;
            var id = $(this).data('id') || 0;
            var col = $(this).data('col') || "";
            var method = $("#"+id+"_cal_method").val() || 0;
            var method_value = $("#"+id+"_method_value").val() || 0;
            var system_code = $("#"+id+"_system_code").val() || "";            
            
            var orgAmount = 0;
            if($("#workProfile #on_role_date").val() != ""){
                if($.inArray(system_code,["pf","pt","lwf","ccb","ccl","ccd"]) !== -1){
                    if(system_code == "pf"){
                        if($("#workProfile #pf_applicable").val() == 1){
                            var basic_value = 0;
                            /* if(salary_duration == "H"){
                                basic_value = parseFloat(parseFloat(grossAmtSum) - parseFloat(hraAmount)).toFixed(0);
                            }else{
                                basic_value = parseFloat(parseFloat(grossOrgAmtSum) - parseFloat(orgHraAmount)).toFixed(0);
                            } */

                            basic_value = parseFloat(parseFloat(grossOrgAmtSum) - parseFloat(orgHraAmount)).toFixed(0);

                            if(parseFloat(basic_value) >= 15000){
                                orgAmount = parseFloat((15000 * parseFloat(method_value)) / 100).toFixed(0);
                            }else{
                                orgAmount = parseFloat((parseFloat(basic_value) * parseFloat(method_value)) / 100).toFixed(0);
                            }

                            if(parseFloat(grossOrgAmtSum) <= 0){
                                orgAmount = 0;
                            }
                        }
                    }

                    if(system_code == "pt"){

                        if(parseFloat(grossAmtSum) >= 12000){
                            orgAmount = 200;
                        }

                        if(parseFloat(grossOrgAmtSum) >= 12000){
                            orgAmount = 200;
                        }
                    }

                    if(system_code == "ccb"){
                        orgAmount = 0;//parseFloat((26 * parseFloat(cb_charge))).toFixed(0);
                    }
                    
                    if(system_code == "ccl"){
                        orgAmount = 0;//parseFloat((26 * parseFloat(cl_charge))).toFixed(0);
                    }

                    if(system_code == "ccd"){
                        orgAmount = 0;//parseFloat((26 * parseFloat(cd_charge))).toFixed(0);
                    }

                    $("#"+id+"_org_cal_value").val(0);
                    $("#"+id+"_org_cal_value").val(orgAmount);
                }else{
                    if(method == 2){
                        orgAmount = parseFloat(((parseFloat(grossOrgAmtSum) * parseFloat(method_value))/100)).toFixed(0);
                        $("#"+id+"_org_cal_value").val(0);
                        $("#"+id+"_org_cal_value").val(orgAmount);
                    }
                }
            }else{
                $("#"+id+"_org_cal_value").val(0);
                $("#"+id+"_org_cal_value").prop('readonly',true);
            }
        });

        $(".deductionHead").each(function(){
            var value = $(this).val() || 0;
            var id = $(this).data('id') || 0;
            var col = $(this).data('col') || "";
            var method = $("#"+id+"_cal_method").val() || 0;
            var method_value = $("#"+id+"_method_value").val() || 0;
            var system_code = $("#"+id+"_system_code").val() || "";
            
            var amount = 0;
            if($("#workProfile #on_role_date").val() != ""){
                if($.inArray(system_code,["pf","pt","lwf","ccb","ccl","ccd"])  !== -1){
                    if(system_code == "pf"){
                        if($("#workProfile #pf_applicable").val() == 1){
                            var basic_value = 0;
                            var basic_value = parseFloat(parseFloat(grossAmtSum) - parseFloat(hraAmount)).toFixed(0);
                            
                            if(parseFloat(basic_value) >= 15000){
                                amount = parseFloat((15000 * parseFloat(method_value)) / 100).toFixed(0);
                            }else{
                                amount = parseFloat((parseFloat(basic_value) * parseFloat(method_value)) / 100).toFixed(0);
                            }
                        }
                    }

                    if(system_code == "pt"){
                        if(parseFloat(grossAmtSum) >= 12000){
                            amount = 200;//parseFloat(value).toFixed(0);
                        }
                    }

                    /* if(system_code == "lwf" && parseFloat(value) > 0){
                        amount = parseFloat(value).toFixed(0);
                    } */

                    if(system_code == "ccb"){
                        amount = 0;//parseFloat((26 * parseFloat(cb_charge))).toFixed(0);
                    }
                    
                    if(system_code == "ccl"){
                        amount = 0;//parseFloat((26 * parseFloat(cl_charge))).toFixed(0);
                    }

                    if(system_code == "ccd"){
                        amount = 0;//parseFloat((26 * parseFloat(cd_charge))).toFixed(0);
                    }
                    $("#"+id+"_cal_value").val(0);
                    $("#"+id+"_cal_value").val(amount);
                }else{
                    if(method == 1){
                        amount = parseFloat(value).toFixed(0);
                    }else{
                        amount = parseFloat(((parseFloat(grossAmtSum) * parseFloat(method_value))/100)).toFixed(0);
                        $("#"+id+"_cal_value").val(0);
                        $("#"+id+"_cal_value").val(amount);
                    }
                }
            }else{
                $("#"+id+"_cal_value").val(0);
                $("#"+id+"_cal_value").prop('readonly',true);
            }

            var diff = 0; var orgAmount = $("#"+id+"_org_cal_value").val() || 0;
            diff = parseFloat(parseFloat(orgAmount) - parseFloat(amount)).toFixed(0);
            $("#"+id+"_cal_diff").val(diff);
        });

        var deductOrgAmtArray = $(".orgDeductionHead").map(function(){ return $(this).val(); }).get();
        var deductOrgAmtSum = 0;
        $.each(deductOrgAmtArray,function(){deductOrgAmtSum += parseFloat(this) || 0;});
        
        var deductAmtArray = $(".deductionHead").map(function(){ return $(this).val(); }).get();
        var deductAmtSum = 0;
        $.each(deductAmtArray,function(){deductAmtSum += parseFloat(this) || 0;}); 

        var deductDiffAmtArray = $(".deductionDiff").map(function(){ return $(this).val(); }).get();
        var deductDiffAmtSum = 0;
        $.each(deductDiffAmtArray,function(){deductDiffAmtSum += parseFloat(this) || 0;}); 

        var org_net_amount = parseFloat(parseFloat(grossOrgAmtSum) - parseFloat(deductOrgAmtSum)).toFixed(0);
        var net_amount = parseFloat(parseFloat(grossAmtSum) - parseFloat(deductAmtSum)).toFixed(0);
        var diff_net_amount = parseFloat(parseFloat(grossAmtDiffSum) - parseFloat(deductDiffAmtSum)).toFixed(0);
        $("#org_net_pay").val(org_net_amount);
        $("#net_pay").val(net_amount);
        
        $("#_org_on_hand_salary").html(org_net_amount);
        $("#_on_hand_salary").html(net_amount);
        $("#_on_hand_diff").html(diff_net_amount);

        if(salary_duration != "H"){$("#ctc_amount").val(net_amount);  $("#org_ctc_amount").val(org_net_amount);}
    });

    $("#empCTCStructure #structure_inactive").hide();
    $(document).on('click','#pills-salary-tab,#loadSalaryStructure',function(){
        var emp_id = $("input[name=ctc_emp_id]").val();
        var format_id = $("#ctc_format :selected").val();

        $.ajax({
            url : base_url + controller + '/getEmpActiveSalaryStructure',
            type:'post',
            data : {emp_id:emp_id,format_id:format_id},
            dataType:'json',
            success:function(data){
                $(".ctcStructure").html(data.html);
                $("#ctc_format").val(data.format_id);
                $("#ctc_format").comboSelect();
                $("#ctc_amount").val(data.ctc_amount);
                $("#org_ctc_amount").val(data.org_ctc_amount);

                var salary_duration = $("#ctc_format :selected").data("salary_duration");
                if(salary_duration == "H"){ $("#ctc_amount_div").show(); }else{ $("#ctc_amount_div").hide(); }

                if(data.structure_id != ""){
                    $("#empCTCStructure #structure_inactive").show();
                    $("#empCTCStructure #structure_inactive_link").attr("data-structure_id",data.structure_id);
                }

                $("#workProfile #on_role_date").trigger('change');
                $(".claculateSummary").trigger('change');
            }
        });
    });

    $(document).on('click','#structure_inactive_link',function(){
        var structure_id = $(this).data('structure_id');
        var send_data = { id : structure_id };
        $.confirm({
            title: 'Confirm!',
            content: 'Are you sure want to in-active this salary structure?',
            type: 'red',
            buttons: {   
                ok: {
                    text: "ok!",
                    btnClass: 'btn waves-effect waves-light btn-outline-success',
                    keys: ['enter'],
                    action: function(){
                        $.ajax({
                            url: base_url + controller + '/inactiveSalaryStructure',
                            data: send_data,
                            type: "POST",
                            dataType:"json",
                            success:function(data){
                                if(data.status==0){
                                    toastr.error(data.message, 'Sorry...!', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
                                }else{
                                    $(".ctcStructure").html("");
                                    $("#ctc_format").val("");
                                    $("#ctc_format").comboSelect();
                                    $("#ctc_amount").val(0);
                                    $("#org_ctc_amount").val(0);
                                    $("#ctc_amount_div").hide();
                                    $("#empCTCStructure #structure_inactive").hide();

                                    toastr.success(data.message, 'Success', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
                                }
                            }
                        });
                    }
                },
                cancel: {
                    btnClass: 'btn waves-effect waves-light btn-outline-secondary',
                    action: function(){

                    }
                }
            }
        });
    });
});

function updateEmpNom(formId,fnsave){
	// var fd = $('#'+formId).serialize();
	setPlaceHolder();
	if(fnsave == "" || fnsave == null){fnsave="save";}
	var form = $('#'+formId)[0];
	var fd = new FormData(form);
	$.ajax({
		url: base_url + controller + '/' + fnsave,
		data:fd,
		type: "POST",
		processData:false,
		contentType:false,
		dataType:"json",
	}).done(function(data){
		if(data.status===0){
			$(".error").html("");
			$.each( data.message, function( key, value ) {$("."+key).html(value);});
		}else if(data.status==1){
			initTable(); //$('#'+formId)[0].reset();$(".modal").modal('hide');   
			toastr.success(data.message, 'Success', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
            $("#empNomBody").html(data.tbodyData);
            $("#nom_name").val("");
            $("#nom_gender").val("");
            $("#nom_relation").val("");
            $("#nom_dob").val("");
            $("#nom_proportion").val("");
        }else{
			initTable();  $('#'+formId)[0].reset();$(".modal").modal('hide');   
			toastr.error(data.message, 'Error', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
        }		
	});
}

function trashEmpNom(id,emp_id,name='Record'){
	var send_data = { id:id, emp_id:emp_id };
	$.confirm({
		title: 'Confirm!',
		content: 'Are you sure want to delete this '+name+'?',
		type: 'red',
		buttons: {   
			ok: {
				text: "ok!",
				btnClass: 'btn waves-effect waves-light btn-outline-success',
				keys: ['enter'],
				action: function(){
					$.ajax({
						url: base_url + controller + '/deleteEmpNom',
						data: send_data,
						type: "POST",
						dataType:"json",
						success:function(data)
						{
							if(data.status==0)
							{
								toastr.error(data.message, 'Sorry...!', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
							}
							else
							{
								initTable(); 
								toastr.success(data.message, 'Success', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
                                $("#empNomBody").html(data.tbodyData);
                            }
						}
					});
				}
			},
			cancel: {
                btnClass: 'btn waves-effect waves-light btn-outline-secondary',
                action: function(){

				}
            }
		}
	});
}

function updateEmpEdu(formId,fnsave){
	// var fd = $('#'+formId).serialize();
	setPlaceHolder();
	if(fnsave == "" || fnsave == null){fnsave="save";}
	var form = $('#'+formId)[0];
	var fd = new FormData(form);
	$.ajax({
		url: base_url + controller + '/' + fnsave,
		data:fd,
		type: "POST",
		processData:false,
		contentType:false,
		dataType:"json",
	}).done(function(data){
		if(data.status===0){
			$(".error").html("");
			$.each( data.message, function( key, value ) {$("."+key).html(value);});
		}else if(data.status==1){
			initTable(); //$('#'+formId)[0].reset();$(".modal").modal('hide');   
			toastr.success(data.message, 'Success', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
            $("#empEduBody").html(data.tbodyData);
            $("#course").val("");
            $("#university").val("");
            $("#passing_year").val("");
            $("#grade").val("");
        }else{
			initTable();  $('#'+formId)[0].reset();$(".modal").modal('hide');   
			toastr.error(data.message, 'Error', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
        }		
	});
}

function trashEmpEdu(id,emp_id,name='Record'){
	var send_data = { id:id, emp_id:emp_id };
	$.confirm({
		title: 'Confirm!',
		content: 'Are you sure want to delete this '+name+'?',
		type: 'red',
		buttons: {   
			ok: {
				text: "ok!",
				btnClass: 'btn waves-effect waves-light btn-outline-success',
				keys: ['enter'],
				action: function(){
					$.ajax({
						url: base_url + controller + '/deleteEmpEdu',
						data: send_data,
						type: "POST",
						dataType:"json",
						success:function(data)
						{
							if(data.status==0)
							{
								toastr.error(data.message, 'Sorry...!', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
							}
							else
							{
								initTable(); 
								toastr.success(data.message, 'Success', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
                                $("#empEduBody").html(data.tbodyData);
                            }
						}
					});
				}
			},
			cancel: {
                btnClass: 'btn waves-effect waves-light btn-outline-secondary',
                action: function(){

				}
            }
		}
	});
}

function saveSalary(formId){
	setPlaceHolder();
	var form = $('#'+formId)[0];
	var fd = new FormData(form);
	$.ajax({
		url: base_url + controller + '/saveSalary',
		data:fd,
		type: "POST",
		processData:false,
		contentType:false,
		dataType:"json",
	}).done(function(response){
		if(response.status===0){
			$(".error").html("");
			$.each( response.message, function( key, value ) {$("."+key).html(value);});
		}
		else{
			toastr.success(response.message, 'Success', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
        }
		
	});
}

function saveEmpDocuments(formId,fnsave){
	setPlaceHolder();
	if(fnsave == "" || fnsave == null){fnsave="save";}
	var form = $('#'+formId)[0];
	var fd = new FormData(form); 
	$.ajax({
		url: base_url + controller + '/' + fnsave,
		data:fd,
		type: "POST",
		processData:false,
		contentType:false,
		dataType:"json",
	}).done(function(data){
		if(data.status===0){
			$(".error").html("");
			$.each( data.message, function( key, value ) {$("."+key).html(value);});
		}else if(data.status==1){
			initTable(); //$('#'+formId)[0].reset();$(".modal").modal('hide');   
			toastr.success(data.message, 'Success', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
            $("#docBody").html(data.tbodyData);
            $("#doc_name").val("");
            $("#doc_no").val("");
            $("#doc_type").val("");
            $("#doc_file").val("");
        }else{
			initTable();  $('#'+formId)[0].reset();$(".modal").modal('hide');   
			toastr.error(data.message, 'Error', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
        }
				
	});
}

function trashEmpDocuments(id,emp_id,name='Record'){
	var send_data = { id:id, emp_id:emp_id };
	$.confirm({
		title: 'Confirm!',
		content: 'Are you sure want to delete this '+name+'?',
		type: 'red',
		buttons: {   
			ok: {
				text: "ok!",
				btnClass: 'btn waves-effect waves-light btn-outline-success',
				keys: ['enter'],
				action: function(){
					$.ajax({
						url: base_url + controller + '/deleteEmpDocuments',
						data: send_data,
						type: "POST",
						dataType:"json",
						success:function(data)
						{
							if(data.status==0)
							{
								toastr.error(data.message, 'Sorry...!', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
							}
							else
							{
								initTable(); 
								toastr.success(data.message, 'Success', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
                                $("#docBody").html(data.tbodyData);
                            }
						}
					});
				}
			},
			cancel: {
                btnClass: 'btn waves-effect waves-light btn-outline-secondary',
                action: function(){

				}
            }
		}
	});
}

function save(formId,fnsave){
	setPlaceHolder();
	if(fnsave == "" || fnsave == null){fnsave="save";}
	var form = $('#'+formId)[0];
	var fd = new FormData(form); 
	$.ajax({
		url: base_url + controller + '/' + fnsave,
		data:fd,
		type: "POST",
		processData:false,
		contentType:false,
		dataType:"json",
	}).done(function(data){
		if(data.status===0){
			$(".error").html("");
			$.each( data.message, function( key, value ) {$("."+key).html(value);});
		}else if(data.status==1){
			initTable();   
			toastr.success(data.message, 'Success', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
        }else{
			initTable();  $('#'+formId)[0].reset();$(".modal").modal('hide');   
			toastr.error(data.message, 'Error', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
        }
				
	});
}

function saveEmpSalaryStructure(formId,fnsave){
    setPlaceHolder();
	if(fnsave == "" || fnsave == null){fnsave="save";}
	var form = $('#'+formId)[0];
	var fd = new FormData(form); 
	$.ajax({
		url: base_url + controller + '/' + fnsave,
		data:fd,
		type: "POST",
		processData:false,
		contentType:false,
		dataType:"json",
	}).done(function(data){
		if(data.status===0){
			$(".error").html("");
			$.each( data.message, function( key, value ) {$("."+key).html(value);});
		}else if(data.status==1){ 
			toastr.success(data.message, 'Success', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
        }else{
			toastr.error(data.message, 'Error', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
        }				
	});
}

function trashEmpSalStructure(id){
	var send_data = {id:id};
	$.confirm({
		title: 'Confirm!',
		content: 'Are you sure want to delete this Record?',
		type: 'red',
		buttons: {   
			ok: {
				text: "ok!",
				btnClass: 'btn waves-effect waves-light btn-outline-success',
				keys: ['enter'],
				action: function(){
					$.ajax({
						url: base_url + controller + '/trashEmpSalStructure',
						data: send_data,
						type: "POST",
						dataType:"json",
						success:function(data)
						{
							if(data.status==0)
							{
								toastr.error(data.message, 'Sorry...!', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
							}
							else
							{
								$(".salStructure").html('');
								toastr.success(data.message, 'Success', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
                            }
						}
					});
				}
			},
			cancel: {
                btnClass: 'btn waves-effect waves-light btn-outline-secondary',
                action: function(){ }
            }
		}
	});
}
</script>