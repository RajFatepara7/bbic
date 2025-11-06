<?php $this->load->view('includes/header'); ?>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-12">
                                <ul class="nav nav-pills">
                                <li class="nav-item"><a href="<?=base_url($headData->controller."/pendingForChallan")?>" class="btn btn-outline-info mr-1" style="border-radius:0px;">Pending Challan</a></li>
                                    <li class="nav-item"> <button onclick="statusTab('outsourceTable',0);" class=" btn waves-effect waves-light btn-outline-info <?=(empty($status)?'active':'')?> mr-1" style="outline:0px" data-toggle="tab" aria-expanded="false ">Pending Return</button> </li>
                                    <li class="nav-item"> <button onclick="statusTab('outsourceTable',1);" class=" btn waves-effect waves-light btn-outline-info <?=(!empty($status)?'active':'')?>" style="outline:0px" data-toggle="tab" aria-expanded="false">Completed</button> </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id='outsourceTable' class="table table-bordered ssTable ssTable-cf" data-ninput='[0,1]' data-url='/getDTRows/<?=$status?>'></table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php $this->load->view('includes/footer'); ?>
<script src="<?php echo base_url(); ?>assets/js/custom/production/job-card-view.js?v=<?= time() ?>"></script>
<script src="<?php echo base_url(); ?>assets/js/custom/production/outsource.js?v=<?= time() ?>"></script>
<script src="<?php echo base_url(); ?>assets/js/custom/e-bill.js?v=<?= time() ?>"></script>