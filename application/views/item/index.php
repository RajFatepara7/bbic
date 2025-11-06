<?php $this->load->view('includes/header'); ?>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="card-title">Items</h4>
                            </div>
                            <div class="col-md-6">
                                <button type="button" class="btn waves-effect waves-light btn-outline-primary float-right addNew permission-write" data-button="both" data-modal_id="modal-xl" data-function="addItem/<?=$item_type?>" data-form_title="Add <?=$item_type == 3 ? "Row Material":"Consumable"?>"><i class="fa fa-plus"></i> Add Item</button>
                                <!-- <button type="button" class="btn waves-effect waves-light btn-outline-primary float-right addNew permission-write mr-2" data-button="both" data-modal_id="modal-xl" data-function="<?=$item_type == 3 ? "addRequestRm":"addRequestConsumable"?>" data-form_title="Requisition" data-fnsave="savePurchaseRequest"><i class="fa fa-plus"></i> Requisition</button> -->

                            </div>                             
                        </div>                                         
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id='itemTable' class="table table-bordered ssTable" data-url='/getDTRows/<?=$item_type?>'></table>
                        </div>
                    </div>
                </div>
            </div>
        </div>        
    </div>
</div>

<?php $this->load->view('includes/footer'); ?>
<script src="<?php echo base_url();?>assets/js/custom/item-stock-update.js?v=<?=time()?>"></script>