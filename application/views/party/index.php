<?php $this->load->view('includes/header'); ?>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="card-title"><?=($party_category == 1 ? (($party_type == 1?"Customer":"Lead")): ($party_category == 2 ? "Vendor":"Supplier"))?></h4>
                            </div>
                            <div class="col-md-6">
                                <button type="button" class="btn waves-effect waves-light btn-outline-primary float-right addNew permission-write" data-button="both" data-modal_id="modal-xl" data-function="addParty/<?=$party_category?>" data-form_title="Add <?=($party_category == 1 ? "Customer": ($party_category == 2 ? "Vendor":"Supplier"))?>"><i class="fa fa-plus"></i> Add <?=($party_category == 1 ? "Customer": ($party_category == 2 ? "Vendor":"Supplier"))?></button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id='partyTable' class="table table-bordered ssTable" data-url='/getDTRows/<?=$party_category?>/<?=!empty($party_type)?$party_type:1?>'></table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('includes/footer'); ?>
