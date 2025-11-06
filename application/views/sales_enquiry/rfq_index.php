<?php $this->load->view('includes/header'); ?>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-4">
                                <ul class="nav nav-pills">
									<li class="nav-item"> <a href="<?=base_url($headData->controller."/npdParts/".$dataRow->id)?>" class="btn waves-effect waves-light btn-outline-info permission-write mr-2 "> RTS</a></li>

									<li class="nav-item"> <a href="<?=base_url($headData->controller."/rfq/".$dataRow->id)?>" class="btn waves-effect waves-light btn-outline-info  permission-write active"> RFQ</a></li>
                                </ul>
                            </div>
                            <div class="col-md-4">
                                <h4 class="card-title">Sales Enquiry</h4>
                            </div>
                            <div class="col-md-4">
                                <a href="<?=base_url($headData->controller."/addPurchaseEnquiry/".$dataRow->id)?>" class="btn waves-effect waves-light btn-outline-primary float-right permission-write"><i class="fa fa-plus"></i> Add Enquiry</a>
                            </div>                       
                        </div>                                         
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id='purchaseEnquiryTable' class="table table-bordered ssTable" data-url='/getRFQDTRows/<?=$dataRow->id?>'></table>
                        </div>
                    </div>
                </div>
            </div>
        </div>        
    </div>
</div>
<?php $this->load->view('includes/footer'); ?>

<script src="<?php echo base_url();?>assets/js/custom/purchase-enquiry-confirm.js?v=<?=time()?>"></script>