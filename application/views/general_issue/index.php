<?php $this->load->view('includes/header'); ?>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-8">
                                <h4 class="card-title">General Issue</h4>
                            </div>
                            <div class="col-md-4">
                                <button type="button" class="btn waves-effect waves-light btn-outline-primary float-right addNew permission-write" data-button="both" data-modal_id="modal-lg" data-function="issueMaterial" data-form_title="Issue Material"><i class="fa fa-plus"></i> Issue Material</button>
                            </div>                             
                        </div>                                         
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id='generalIssueTable' class="table table-bordered ssTable ssTable-cf" data-ninput='[0]' data-url='/getDTRows'></table>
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
        $(document).on('change',"#item_type",function(){
            var item_type = $(this).val();
            $("#batchData").html("");
            $.ajax({
				url:base_url + controller + '/getItemListOnType',
				type:'post',
				data:{item_type:item_type},
				dataType:'json',
				success:function(data){
					$("#item_id").html("");
					$("#item_id").html(data.options);
                    $("#item_id").comboSelect();
				}
			});
        });

        $(document).on('change',"#item_id",function(){
            var item_id = $(this).val();
            $.ajax({
				url:base_url + controller + '/getBatchWiseStockData',
				type:'post',
				data:{item_id:item_id},
				dataType:'json',
				success:function(data){
					$("#batchData").html("");
					$("#batchData").html(data.tbodyData);
				}
			});
        });
    });

</script>
