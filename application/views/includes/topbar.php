<header class="topbar">
    <nav class="navbar top-navbar navbar-expand-md navbar-dark">
        <div class="navbar-header">
            <!-- This is for the sidebar toggle which is visible on mobile only -->
            <a class="nav-toggler waves-effect waves-light d-block d-md-none" href="javascript:void(0)">
                <i class="ti-menu ti-close"></i>
            </a>
            <!-- ============================================================== -->
            <!-- Logo -->
            <!-- ============================================================== -->
            <a class="navbar-brand" href="<?=base_url();?>" style="padding-top: 10px;">
                <!-- Logo icon -->
                <b class="logo-icon">
                    <!-- Dark Logo icon 
                    <img src="<?=base_url()?>assets/images/icon.png" alt="homepage" class="dark-logo" style="width:100%;" />-->
                    <!-- Light Logo icon -->
                    <img src="<?=base_url()?>assets/images/icon.png" alt="homepage" class="light-logo" style="width:100%;"  />
                </b>
                <!--End Logo icon -->
                <!-- Logo text -->
                <span class="logo-text">
                   <!-- Dark Logo icon -->
                    <img src="<?=base_url()?>assets/images/logo_text.png" alt="homepage" class="dark-logo" style="width:100%;" />
                    <!-- Light Logo icon -->
                    <img src="<?=base_url()?>assets/images/logo_text.png" alt="homepage" class="light-logo" style="width:100%;"  />
                </span>
            </a>
            <!-- ============================================================== -->
            <!-- End Logo -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- Toggle which is visible on mobile only -->
            <!-- ============================================================== -->
            <a class="topbartoggler d-block d-md-none waves-effect waves-light" href="javascript:void(0)" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <i class="ti-more"></i>
            </a>
        </div>
        <!-- ============================================================== -->
        <!-- End Logo -->
        <!-- ============================================================== -->
        <div class="navbar-collapse collapse" id="navbarSupportedContent">
            <!-- ============================================================== -->
            <!-- toggle and nav items -->
            <!-- ============================================================== -->
            <ul class="navbar-nav float-left mr-auto">
                <li class="nav-item d-none d-md-block">
                    <a class="nav-link sidebartoggler waves-effect waves-light" href="javascript:void(0)" data-sidebartype="mini-sidebar">
                        <i class="sl-icon-menu font-20"></i>
                    </a>
                </li>
				<li class="nav-item d-none d-md-block text-facebook font-20 font-bold" style="line-height:45px;"><?=(!empty($headData->pageTitle)) ? $headData->pageTitle : SITENAME?></li>
                <!-- ============================================================== -->
            </ul>
            <!-- ============================================================== -->
            <!-- Right side toggle and nav items -->
            <!-- ============================================================== -->
            <ul class="navbar-nav float-right">
                <li class="hide-phone nav-item mr-10 mt-10">
                    <select id="financialYearSelection" class="form-control">
                        <?php
                            $yearList = $this->db->get('financial_year')->result();
                            $cyKey = array_search(1,array_column($yearList,'is_active'));
                            foreach($yearList as $key=>$row):
                                if($cyKey >= $key):
                                    $selected = ($this->session->userdata('financialYear') == $row->financial_year)?"selected":"";
                                    echo "<option value='".$row->financial_year."' ".$selected.">".$row->year."</option>";
                                endif;
                            endforeach;
                        ?>
                    </select>
                </li>

                <!-- Apps Menu -->
                <li class="nav-item dropdown dropdown-apps-wrapper">
                    <a class="nav-link dropdown-toggle waves-effect waves-dark" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="ti-layout-grid3 font-20" style="vertical-align: middle;"></i> </a>
                    <div class="dropdown-menu dropdown-menu-right mailbox animated flipInY" style="min-width:325px;">
                        <span class="with-arrow"><span class="bg-default"></span></span>
                        <ul class="list-style-none dropdown-apps" style="padding:10px;">
                            <li>
                                <div class="row">
                                    <div class="col-sm-4 text-center">
                                        <div class="a-item">
                                            <a href="<?=base_url('items')?>">
                                                <span class="fs-24"><i class="fas fa-cubes"></i></span>
                                                <div class="ai-title">Row Material</div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 text-center">
                                        <div class="a-item">
                                            <a href="<?=base_url('products')?>">
                                                <span class="fs-24"><i class="sl-icon-bag"></i></span>
                                                <div class="ai-title">Finish Goods</div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 text-center">
                                        <div class="a-item">
                                            <a href="<?=base_url('jobcard')?>">
                                                <span class="fs-24"><i class="fa fa-credit-card"></i></span>
                                                <div class="ai-title">Job Card</div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 text-center">
                                        <div class="a-item">
                                            <a href="<?=base_url('salesOrder')?>">
                                                <span class="fs-24"><i class="icon-Check"></i></span>
                                                <div class="ai-title">Sales Order</div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 text-center">
                                        <div class="a-item">
                                            <a href="<?=base_url('purchaseInvoice')?>">
                                                <span class="fs-24"><i class="icon-Receipt-3"></i></span>
                                                <div class="ai-title">GRN</div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 text-center">
                                        <div class="a-item">
                                            <a href="<?=base_url('dashboard')?>">
                                                <span class="fs-24"><i class="icon-Car-Wheel"></i></span>
                                                <div class="ai-title">Dashboard</div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 text-center">
                                        <div class="a-item">
                                            <a href="<?=base_url('reports/storeReport/stockDetails')?>">
                                                <span class="fs-24"><i class="icon-Receipt-3"></i></span>
                                                <div class="ai-title">Stock Register</div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 text-center">
                                        <div class="a-item">
                                            <a href="<?=base_url('reports/storeReport/billDetails')?>">
                                                <span class="fs-24"><i class="icon-Receipt-3"></i></span>
                                                <div class="ai-title">Bill Register</div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 text-center">
                                        <div class="a-item">
                                            <a href="javascript:void(0)"  class="btn addNew" data-modal_id="modal-md" data-button="close" data-function="generateBarcode" data-form_title="Generate Barcode">
                                                <span class="fs-24"><i class="fas fa-barcode"></i></span>
                                                <div class="ai-title">Generate Barcode</div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <!--<li>
                                <a class="nav-link text-center m-b-5" href="javascript:void(0);"><strong>View all Apps</strong><i class="fa fa-angle-right"></i></a>
                            </li>-->
                        </ul>
                    </div>
                </li>
                <!-- End Apps Menu -->                

                <!-- User profile and search -->
                <!-- ============================================================== -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark pro-pic" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <img src="<?=base_url()?>assets/images/users/user_default.png" alt="user" class="rounded-circle" width="31">
                    </a>
                    <div class="dropdown-menu dropdown-menu-right user-dd animated flipInY">
                        <span class="with-arrow">
                            <span class="bg-primary"></span>
                        </span>
                        <div class="d-flex no-block align-items-center p-15 bg-primary text-white m-b-10">
                            <div class="">
                                <img src="<?=base_url()?>assets/images/users/user_default.png" alt="user" class="img-circle" width="60">
                            </div>
                            <div class="m-l-10">
                                <h4 class="m-b-0"><?=$this->session->userdata('emp_name')?></h4>
                                <p class=" m-b-0"><?=$this->session->userdata('roleName')?></p>
                            </div>
                        </div>
                        <a class="dropdown-item" href="<?=base_url("hr/employees/empProfileForUser/".$this->session->userdata('loginId'))?>"><i class="ti-user m-r-5 m-l-5"></i> My Profile</a>
                        <!--<a class="dropdown-item" href="javascript:void(0)"><i class="ti-wallet m-r-5 m-l-5"></i> TP Balance</a>-->
                        <a class="dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#change-psw"><i class="ti-key m-r-5 m-l-5"></i> Change Password</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="<?=base_url('logout')?>"><i class="fa fa-power-off m-r-5 m-l-5"></i> Logout</a>
                    </div>
                </li>
                <!-- User profile and search -->
            </ul>
        </div>
    </nav>
</header>