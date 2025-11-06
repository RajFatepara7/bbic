<?php $this->load->view('app/includes/header'); ?>
<?php $this->load->view('app/includes/topbar'); ?>
<link href="<?=base_url();?>assets/css/icard.css?v=<?=time()?>" rel="stylesheet" type="text/css">

<!-- Start Main Content -->
<div id="appCapsule" class="bg-light">
    <?php
	if(!in_array($this->userRole,[8,-1])){
      ?>
        <div class="card-body">
            <div class="row">
                <br>
                <?php
                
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
                    $ic_bg = ((empty($empData->unit_id)) ? base_url('assets/images/ic-1.png') : base_url('assets/images/ic-'.$empData->unit_id.'.png'));
                    $lh_padding = (!empty($empData->unit_id) AND $empData->unit_id == 2) ? 'padding-top:90px;' : '';
                ?>
                <div class="col-md-4"></div>
                <div class="col-md-4">
                    <div class="ic" id="ic-wrapper" style="background:#fff url('<?=$ic_bg?>') no-repeat;background-size:100% 100%;">
                        <div class="ic-content" style="<?=$lh_padding?>">
                            <div class="signature-img">
                                <img src="<?=base_url('assets/uploads/emp_profile/'.$profile_pic) ?>" alt="" >
                            </div>
                            <div class="name-title">
                                <h1><?=$empData->emp_name?><span>Code : <?=$empData->emp_code?></span></h1>
                            </div>
                            <table style="width:100%;text-align:left;margin-left:10px;">
                                <tr>
                                    <th style="width:10%;"><i class="fas fa-phone" style="transform: rotate(90deg);"></i></th>
                                    <td style="width:40%;"><?=$empData->emp_contact?></td>
                                    <th style="width:10%;"><i class="fas fa-user"></i></th>
                                    <td style="width:40%;"><?=$empData->name?></td>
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
                </div>
            </div>
        </div>
    <?php          
    }
    ?>
    
</div>

<!-- End Main Content -->


<?php $this->load->view('app/includes/bottom_menu'); ?>
<?php $this->load->view('app/includes/sidebar'); ?>
<?php $this->load->view('app/includes/add_to_home'); ?>
<?php $this->load->view('app/includes/footer'); ?>
