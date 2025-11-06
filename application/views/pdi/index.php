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
                                    <li class="nav-item"> <button onclick="statusTab('pitTable',0);" class="nav-link btn waves-effect waves-light btn-outline-info active" data-toggle="tab" aria-expanded="false">Pending</button> </li>
                                    <li class="nav-item"> <button onclick="statusTab('pitTable',1);" class="nav-link btn waves-effect waves-light btn-outline-success" data-toggle="tab" aria-expanded="false">Completed</button> </li>
                                </ul>
                            </div>
                            <div class="col-md-4">
                                <h4 class="card-title text-center">Pre Dispatch Inspection Report</h4>
                            </div>
                            <div class="col-md-4">
                                <a href="<?= base_url($headData->controller . "/addPdiReport") ?>" class="btn waves-effect waves-light btn-outline-primary float-right permission-write ml-2"><i class="fa fa-plus"></i> Add PDI Report</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id='pitTable' class="table table-bordered ssTable" data-url='/getDTRows'></table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('includes/footer'); ?>
<script>
    $(document).ready(function() {
        $(document).on('click', '.changeStatus', function() {
            var id = $(this).data('id');
            var status = $(this).data('val');
            var msg = "";
            if (status == 1) {
                msg = "Complete";
            }

            $.confirm({
                title: 'Confirm!',
                content: 'Are you sure want to ' + msg + ' this PDI?',
                type: 'green',
                buttons: {
                    ok: {
                        text: "ok!",
                        btnClass: 'btn waves-effect waves-light btn-outline-success',
                        keys: ['enter'],
                        action: function() {
                            $.ajax({
                                url: base_url + controller + '/changeStatus',
                                data: {
                                    id: id,
                                    status: status
                                },
                                type: "POST",
                                dataType: "json",
                                success: function(data) {
                                    if (data.status == 0) {
                                        toastr.error(data.message, 'Sorry...!', {
                                            "showMethod": "slideDown",
                                            "hideMethod": "slideUp",
                                            "closeButton": true,
                                            positionClass: 'toastr toast-bottom-center',
                                            containerId: 'toast-bottom-center',
                                            "progressBar": true
                                        });
                                    } else {
                                        initTable();
                                        toastr.success(data.message, 'Success', {
                                            "showMethod": "slideDown",
                                            "hideMethod": "slideUp",
                                            "closeButton": true,
                                            positionClass: 'toastr toast-bottom-center',
                                            containerId: 'toast-bottom-center',
                                            "progressBar": true
                                        });
                                    }
                                }
                            });
                        }
                    },
                    cancel: {
                        btnClass: 'btn waves-effect waves-light btn-outline-secondary',
                        action: function() {

                        }
                    }
                }
            });
        });
    });
</script>