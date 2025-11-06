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
														<!--<Input class="uploadProfileInput" type="file" name="profile_pic" id="newProfilePhoto" accept="image/*" style="opacity: 0;" />
														<label for="newProfilePhoto" class="upload-file-block">
															<div class="text-center">
																<div class="mb-2"><i class="fa fa-camera fa-2x"></i></div>
																<div class="text-uppercase">Update <br /> Profile Photo</div>
															</div>
														</label>-->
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
                                                <a class="nav-link" id="pills-workprofile-tab" data-toggle="pill" href="#workprofile" role="tab" aria-controls="pills-workprofile" aria-selected="false" datatip="Work Profile" flow="up">Work Profile</a>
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
                                                            
                                                    <div class="col-md-3 form-group">
                                                    <strong>Employee Name</strong>
                                                    <p class="text-muted"><?= (!empty($empData->emp_name)) ? $empData->emp_name : "-"; ?></p></div>

                                                    <div class="col-md-3 form-group">
                                                    <strong>Father Name</strong>
                                                    <p class="text-muted"><?= (!empty($empData->father_name)) ? $empData->father_name : "-"; ?></p></div>
        
                                                    <div class="col-md-3 form-group">
                                                    <strong>Mother Name</strong>
                                                    <p class="text-muted"><?= (!empty($empData->mother_name)) ? $empData->mother_name : "-"; ?></p></div>

                                                    <div class="col-md-3 form-group">
                                                    <strong>Alias Name</strong>
                                                    <p class="text-muted"><?= (!empty($empData->emp_alias)) ? $empData->emp_alias : "-"; ?></p></div>

                                                    <div class="col-md-3 form-group">
                                                    <strong>Phone No.</strong>
                                                    <p class="text-muted"><?= (!empty($empData->emp_contact)) ? $empData->emp_contact : "-"; ?></p></div>

                                                    <div class="col-md-3 form-group">
                                                    <strong>Alternate Phone</strong>
                                                    <p class="text-muted"><?= (!empty($empData->emp_alt_contact)) ? $empData->emp_alt_contact : "-"; ?></p></div>

                                                    <div class="col-md-3 form-group">
                                                    <strong>Gender</strong>
                                                    <p class="text-muted"><?= (!empty($empData->emp_gender)) ? $empData->emp_gender : "-"; ?></p></div>
                                                        
                                                    <div class="col-md-3 form-group">
                                                    <strong>Marital Status </strong>
                                                    <p class="text-muted"><?= (!empty($empData->marital_status)) ? $empData->marital_status : "-"; ?></p></div>    

                                                    <div class="col-md-3 form-group">
                                                    <strong>PF Applicable </strong>
                                                    <p class="text-muted"><?= (!empty($empData->pf_applicable)) ? $empData->pf_applicable : "-"; ?></p></div> 

                                                    <div class="col-md-3 form-group">
                                                    <strong>PF Number</strong>
                                                    <p class="text-muted"><?= (!empty($empData->pf_no)) ? $empData->pf_no : "-"; ?></p></div> 

                                                    <div class="col-md-3 form-group">
                                                    <strong>UAN Number </strong>
                                                    <p class="text-muted"><?= (!empty($empData->uan_no)) ? $empData->uan_no : "-"; ?></p></div> 
                                                        
                                                    <div class="col-md-3 form-group">
                                                    <strong>Date of Birth </strong>
                                                    <p class="text-muted"><?= (!empty($empData->emp_birthdate)) ? $empData->emp_birthdate : "-"; ?></p></div>
                                                    
                                                    <div class="col-md-3 form-group">
                                                    <strong>Emp Email </strong>
                                                    <p class="text-muted"><?= (!empty($empData->emp_email)) ? $empData->emp_email : "-"; ?></p></div>

                                                    <div class="col-md-3 form-group">
                                                    <strong>Mark of Identification </strong>
                                                    <p class="text-muted"><?= (!empty($empData->mark_id)) ? $empData->mark_id : "-"; ?></p></div>
                                                    
                                                    <div class="col-md-3 form-group">
                                                    <strong>Address </strong>
                                                    <p class="text-muted"><?= (!empty($empData->emp_address)) ? $empData->emp_address : "-"; ?></p></div>

                                                    <div class="col-md-3 form-group">
                                                    <strong>Permenant Address</strong>
                                                    <p class="text-muted"><?= (!empty($empData->permenant_address)) ? $empData->permenant_address : "-"; ?></p></div>
                                                        </div>
                                                    </div>
                                                    
                                                </form>
                                            </div>
                                            
                                            <div class="tab-pane fade" id="workprofile" role="tabpanel" aria-labelledby="pills-workprofile-tab">
                                                <form id="workProfile">
                                                    <div class="card-body">
                                                    <div class="row">

                                                            <div class="col-md-3 form-group">
                                                            <strong>Department</strong>
                                                            <p class="text-muted"><?= (!empty($empData->name)) ? $empData->name : "-"; ?></p></div>

                                                            <div class="col-md-3 form-group">
                                                            <strong>Designation</strong>
                                                            <p class="text-muted"><?= (!empty($empData->title)) ? $empData->title : "-"; ?></p></div>
                                                            
                                                            <div class="col-md-3 form-group">
                                                                <strong>System Designation</strong>
                                                                <p class="text-muted">
                                                                <?php $i=0;
                                                                    foreach($sysDesi as $key=>$value) : 
                                                                        $emp_sys_desc_idArr = (!empty($empData->emp_sys_desc_id)) ? explode(',',$empData->emp_sys_desc_id) : array();
                                                                        if(!empty($empData->emp_sys_desc_id) && in_array($key,$emp_sys_desc_idArr)){
                                                                            echo (($i!=0)?', ':'').$value; $i++;
                                                                        }
                                                                    endforeach;
                                                                ?>
                                                                </p>
                                                            </div>

                                                            <div class="col-md-3 form-group">
                                                            <strong>Employee Type</strong>
                                                            <p class="text-muted"> 
                                                                <?php
                                                                    $empType = ($empData->emp_type == 1) ?"Permanent (Fix)":(($empData->emp_type == 2) ? "Permanent (Hourly)": "Temporary");
                                                                ?>
                                                            <?=$empType?></p></div>
                                                            
                                                            <div class="col-md-3 form-group">
                                                            <strong>Punch Category</strong>
                                                            <p class="text-muted"><?= (!empty($empData->category)) ? $empData->category : "-"; ?></p></div>

                                                            <div class="col-md-3 form-group">
                                                            <strong>Joining Date</strong>
                                                            <p class="text-muted"><?= (!empty($empData->emp_joining_date)) ? $empData->emp_joining_date : "-"; ?></p></div>

                                                            <div class="col-md-3 form-group">
                                                            <strong>Payment Mode</strong>
                                                            <p class="text-muted"><?= (!empty($empData->sal_pay_mode)) ? $empData->sal_pay_mode : "-"; ?></p></div>
                                                        
                                                            <div class="col-md-3 form-group">
                                                            <strong>Bank Name</strong>
                                                            <p class="text-muted"><?= (!empty($empData->bank_name)) ? $empData->bank_name : "-"; ?></p></div>

                                                            <div class="col-md-3 form-group">
                                                            <strong>Emp. Name(Bank)</strong>
                                                            <p class="text-muted"><?= (!empty($empData->ename_bank)) ? $empData->ename_bank : "-"; ?></p></div>

                                                            <div class="col-md-3 form-group">
                                                            <strong>Bank Branch</strong>
                                                            <p class="text-muted"><?= (!empty($empData->bank_branch)) ? $empData->bank_branch : "-"; ?></p></div>

                                                            <div class="col-md-3 form-group">
                                                            <strong>Account No</strong>
                                                            <p class="text-muted"><?= (!empty($empData->account_no)) ? $empData->account_no : "-"; ?></p></div>

                                                            <div class="col-md-3 form-group">
                                                            <strong>Ifsc Code</strong>
                                                            <p class="text-muted"><?= (!empty($empData->ifsc_code)) ? $empData->ifsc_code : "-"; ?></p></div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>

                                            <div class="tab-pane fade" id="icard" role="tabpanel" aria-labelledby="pills-icard-tab">
                                                <form id="getEmpSalary">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <br>
                                                            <div class="col-md-2"></div>
                                                            <div class="col-md-8">
                                                                <div class="icard-1">
                                                                    <div class="icard-header">
                                                                        <table>
                                                                            <tr>
                                                                                <td rowspan="2" style="width:22%;"><img src="<?=base_url('assets/images/vertical_logo.png') ?>" class="logo-img"></td>
                                                                                <td class="company_title text-center" style="width:52%;"><?=$companyInfo->company_name?></td>
                                                                                <td rowspan="2" class="company_address text-center" style="vertical-align:top;width:26%;">Form No. 36</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="company_address"><?=$companyInfo->company_address?><br>Tel. : <?=$companyInfo->company_phone?></td>
                                                                            </tr>
                                                                        </table>
                                                                    </div>
                                                                    <div class="signature-img"><img src="<?=base_url('assets/uploads/emp_profile/'.$profile_pic) ?>" alt=""></div>
                                                                    <div class="signature-details">
                                                                        <h2 class="title"><?=$empData->emp_name?></h2>
                                                                        <span class="designation"><i><?=$empData->title.' - '.$empData->name?></i> | EMP CODE : <?=$empData->emp_code?></span>
                                                                    </div>
                                                                    <div class="signature-content">
                                                                        <table style="width:100%;">
                                                                            <tr>
                                                                                <th>DOB</th>
                                                                                <td>: <?=date('d-m-Y',strtotime($empData->emp_birthdate))?></td>
                                                                                <th>DOJ</th>
                                                                                <td>: <?=date('d-m-Y',strtotime($empData->emp_joining_date))?></td>
                                                                                <th>Phone</th>
                                                                                <td>: <?=$empData->emp_contact?></td>
                                                                            </tr>
                                                                            <tr>
                                                                                <th>Address</th>
                                                                                <td colspan="5">: <?=$empData->emp_address?></td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td colspan="6" style="font-size:10px;"><i>This card must be with a person all the time during field work/duty hours. Loss off the card must be reported immediately to HR Dept. If this card found, please return to the company address.</i></td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td colspan="6" height="25"></td>
                                                                            </tr>
                                                                            <tr>
                                                                                <th colspan="3" style="font-size:14px;text-align:center;">Authorized Signatury</th>
                                                                                <th colspan="3" style="font-size:14px;text-align:center;">Employee's Signature</th>
                                                                            </tr>
                                                                        </table>
                                                                    </div>
                                                                </div>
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