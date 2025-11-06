<?php $this->load->view('includes/header'); ?>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-8">
                                <ul class="nav nav-pills">
                                    <li class="nav-item"> 
                                        <button onclick="statusTab('empLoanTable',0);" class="btn waves-effect waves-light btn-outline-info active" data-toggle="tab" aria-expanded="false">Pending</button> 
                                    </li>

                                    <li class="nav-item"> 
                                        <button onclick="statusTab('empLoanTable',1);" class="btn waves-effect waves-light btn-outline-info" data-toggle="tab" aria-expanded="false">Approved</button> 
                                    </li>

                                    <li class="nav-item">
                                        <button onclick="statusTab('empLoanTable',2);" class="btn waves-effect waves-light btn-outline-info" data-toggle="tab">Rejected</button> 
                                    </li>

                                    <li class="nav-item"> 
                                        <button onclick="statusTab('empLoanTable',3);" class="btn waves-effect waves-light btn-outline-info" data-toggle="tab" aria-expanded="false">Sanction (BANK)</button> 
                                    </li>

                                    <li class="nav-item">
                                        <button onclick="statusTab('empLoanTable',4);" class="btn waves-effect waves-light btn-outline-info" data-toggle="tab" aria-expanded="false">Sanction (CASH)</button> 
                                    </li>

                                    <li class="nav-item">
                                        <button onclick="statusTab('empLoanTable',5);" class="btn waves-effect waves-light btn-outline-info" data-toggle="tab" aria-expanded="false">Closed</button> 
                                    </li>
                                </ul>
                            </div>
                            
                            <div class="col-md-4">
                                <button type="button" class="btn waves-effect waves-light btn-outline-primary float-right addNew" data-button="both" data-modal_id="modal-lg" data-function="addLoan" data-form_title="Add Employee Loan"><i class="fa fa-plus"></i> Add Loan</button>
                            </div>                             
                        </div>                                         
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id='empLoanTable' class="table table-bordered ssTable" data-url="/getDTRows/0"></table>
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
    $(document).on('click',".reopenSanction",function(){
        var id = $(this).data('id');
        var send_data = { id:id, trans_status:3 };
        $.confirm({
            title: 'Confirm!',
            content: 'Are you sure want to Reopen this Sanction?',
            type: 'red',
            buttons: {   
                ok: {
                    text: "ok!",
                    btnClass: 'btn waves-effect waves-light btn-outline-success',
                    keys: ['enter'],
                    action: function(){
                        $.ajax({
                            url: base_url + controller + '/reopenSanction',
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
                                    initTable(); initMultiSelect();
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
</script>