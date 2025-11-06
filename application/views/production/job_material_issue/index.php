<?php $this->load->view('includes/header'); ?>
<div class="page-wrapper">
    <div class="container-fluid bg-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <!-- <div class="col-md-6">
                                <div class="input-group">
                                    <ul class="nav nav-pills">
                                        <!-- <li class="nav-item"> 
                                            <a href="<?=base_url("jobMaterialDispatch/index/0")?>" class=" btn waves-effect waves-light btn-outline-info <?=($status == 0)?"active":""?>" style="outline:0px">Material Request</a> 
                                        </li>
                                        <li class="nav-item"> 
                                            <a href="<?=base_url("jobMaterialDispatch/index/1")?>" class=" btn waves-effect waves-light btn-outline-success <?=($status == 1)?"active":""?>" style="outline:0px">Material Issued</a> 
                                        </li>
                                        <li class="nav-item"> 
                                            <a href="<?=base_url("jobMaterialDispatch/index/2")?>" class=" btn waves-effect waves-light btn-outline-primary <?=($status == 2)?"active":""?>" style="outline:0px">Material Allocated</a> 
                                        </li> -->
                                    <!--</ul>
                                </div>
                            </div> -->
                            <div class="col-md-12">
                                <h4 class="card-title text-left"><?=($stock_type == 1)?'Purchase Material Issue':'Foundry Material Issue'?></h4>
                            </div>

                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id='jobMaterialDispatchTable' class="table table-bordered ssTable ssTable-cf" data-ninput='[0,1]' data-url='/getDTRows/<?=$stock_type?>'></table> <!-- 05-01-2024 -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('includes/footer'); ?>
<script src="<?php echo base_url(); ?>assets/js/custom/job-material-dispatch.js?v=<?= time() ?>"></script>
<script>
$(document).ready(function(){
    $(document).on('keyup change','.batchQty',function(){
        var id = $(this).data('rowid');
		var cl_stock = $(this).data('cl_stock');
		var batchQty = $(this).val();
		$(".batch_qty"+id).html("");
		$(".qty").html();
		if(parseFloat(batchQty) > parseFloat(cl_stock)){
			$(".batch_qty"+id).html("Stock not avalible.");
			$(this).val("");
		}
    });

    $(document).on("click",".batchCheck",function(){
        var id = $(this).data('rowid');
		
        if($("#md_ch_"+id).attr('check') == "checked"){
            $("#md_ch_"+id).attr('check','');
            $("#md_ch_"+id).removeAttr('checked');
            $(".checkStatus"+id).attr('disabled','disabled');
        }else{
            $("#md_ch_"+id).attr('check','checked');
            $(".checkStatus"+id).removeAttr('disabled');          
        }
    });


    $(document).on("click",".foundryCheck",function(){
        var id = $(this).data('rowid');
		console.log(id);
        if($("#md_ch_"+id).attr('check') == "checked"){
            $("#md_ch_"+id).attr('check','');
            $("#md_ch_"+id).removeAttr('checked');
            $(".foundryCheckStatus"+id).attr('disabled','disabled');
        }else{
            $("#md_ch_"+id).attr('check','checked');
            $(".foundryCheckStatus"+id).removeAttr('disabled');          
        }
    });

    $(document).on('change', '#rm_item_id', function() {
		var rm_item_id = $(this).val();
		var stock_type = $("#stock_type").val();
        $("#tbodyData").html("");
        $("#wt_pcs").val("");
        if(rm_item_id){
            var wt_pcs = $("#rm_item_id").find(":selected").data('wt_pcs')
            $("#wt_pcs").val(wt_pcs);
            if(stock_type == 1){
                $.ajax({
                    type: "POST",
                    url: base_url + controller + '/getBatchWiseStockData',
                    data: { rm_item_id: rm_item_id },
                    dataType: 'json',
                }).done(function(response) {
                    $("#tbodyData").html(response.tbodyData);
                });
            }else{
                $.ajax({
                    type: "POST",
                    url: base_url + controller + '/getFoundryStockData',
                    data: { rm_item_id: rm_item_id  },
                    dataType: 'json',
                }).done(function(response) {
                    $("#tbodyData").html(response.tbodyData);
                });
            }

        }
       
		
	});

});
</script>