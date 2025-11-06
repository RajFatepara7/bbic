<?php $this->load->view('includes/header'); ?>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="card-title">Salary Configuration</h4>
                            </div>
                            <div class="col-md-6">
                                <button type="button" class="btn waves-effect waves-light btn-success btn-save float-right save-form permission-write" onclick="store('addMasterOptions','save');"><i class="fa fa-check"></i> Save</button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form id="addMasterOptions">
                            <div class="col-md-12">
                                <div class="row">
                                    <input type="hidden" name="id" value="<?= (!empty($dataRow->id)) ? $dataRow->id : ""; ?>" />
                                    <input type="hidden" name="type" id="type" value="1" />
                                    <div class="col-md-3 form-group">
                                        <label for="pf_per">PF(%)</label>
                                        <input name="pf_per" id="pf_per" class="form-control floatOnly req" value="<?= (!empty($dataRow->pf_per)) ? $dataRow->pf_per : "" ?>">
                                    </div>
                                    <div class="col-md-3 form-group">
                                        <label for="emp_esic_per">Employee ESIC (%)</label>
                                        <input name="emp_esic_per" id="emp_esic_per" class="form-control floatOnly req" value="<?= (!empty($dataRow->emp_esic_per)) ? $dataRow->emp_esic_per : "" ?>">
                                    </div>
                                    <div class="col-md-3 form-group">
                                        <label for="cmp_esic_per">Company ESIC (%)</label>
                                        <input name="cmp_esic_per" id="cmp_esic_per" class="form-control floatOnly req" value="<?= (!empty($dataRow->cmp_esic_per)) ? $dataRow->cmp_esic_per : "" ?>">
                                    </div>
                                    <div class="col-md-3 form-group">
                                        <label for="gratuity">Gratuity (%)</label>
                                        <input name="gratuity" id="gratuity" class="form-control floatOnly req" value="<?= (!empty($dataRow->gratuity)) ? $dataRow->gratuity : "" ?>">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <h5 class="text-center border-bottom border-dark">Night Allowance - 1</h5>
                                        <div class="row">
                                            <div class="col-md-12 form-group">
                                                <div class="input-group">
                                                    <label for="n1_min" style="width:35%">Min <small>(Hrs)</small></label>
                                                    <label for="n1_max" style="width:35%">Max <small>(Hrs)</small></label>
                                                    <label for="n1_rate" style="width:30%">Rate</label>
                                                </div>
                                                <div class="input-group">
                                                    <input name="n1_min" id="n1_min" class="form-control req" value="<?= (!empty($dataRow->n1_min)) ? $dataRow->n1_min : "0" ?>" style="width:35%">
                                                    <input name="n1_max" id="n1_max" class="form-control req" value="<?= (!empty($dataRow->n1_max)) ? $dataRow->n1_max : "0" ?>" style="width:35%">
                                                    <input name="n1_rate" id="n1_rate" class="form-control req" value="<?= (!empty($dataRow->n1_rate)) ? $dataRow->n1_rate : "0" ?>" style="width:30%">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <h5 class="text-center border-bottom border-dark">Night Allowance - 2</h5>
                                        <div class="row">
                                            <div class="col-md-12 form-group">
                                                <div class="input-group">
                                                    <label for="n2_min" style="width:35%">Min <small>(Hrs)</small></label>
                                                    <label for="n2_max" style="width:35%">Max <small>(Hrs)</small></label>
                                                    <label for="n2_rate" style="width:30%">Rate</label>
                                                </div>
                                                <div class="input-group">
                                                    <input name="n2_min" id="n2_min" class="form-control req" value="<?= (!empty($dataRow->n2_min)) ? $dataRow->n2_min : "0" ?>" style="width:35%">
                                                    <input name="n2_max" id="n2_max" class="form-control req" value="<?= (!empty($dataRow->n2_max)) ? $dataRow->n2_max : "0" ?>" style="width:35%">
                                                    <input name="n2_rate" id="n2_rate" class="form-control req" value="<?= (!empty($dataRow->n2_rate)) ? $dataRow->n2_rate : "0" ?>" style="width:30%">
                                                </div>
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
    </div>
</div>

<?php $this->load->view('includes/footer'); ?>