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
									<li class="nav-item"> <a href="<?=base_url($headData->controller."/npdParts/".$dataRow->id)?>" class="btn waves-effect waves-light btn-outline-info mr-2 permission-write active"> RTS</a></li>

									<li class="nav-item"> <a href="<?=base_url($headData->controller."/rfq/".$dataRow->id)?>" class="btn waves-effect waves-light btn-outline-info  permission-write"> RFQ</a></li>
                                </ul>
                            </div>
                            <div class="col-md-4">
                                <h4 class="card-title">RTS Questions</h4>
                            </div>
                                                 
                        </div>                                         
                    </div>
                    <div class="card-body">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table class="table jpExcelTable">
                                    <thead style="background:#eee;">
                                        <tr>
                                            <th style="width:50px"> #</th>
                                            <th>Requirement/Topic</th>
                                            <?php
                                            $column=[];
                                                if(!empty($mainHeadings)){
                                                    foreach($mainHeadings as $row){
                                                        $column[]=$row->field_name;
                                                        ?>
                                                        <th><?=$row->description?></th>
                                                        <?php
                                                    }
                                                }
                                            ?>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if(!empty($rtsPoints)){
                                            $q = 1;
                                            foreach($rtsPoints as $key=>$option): ?>

                                                <tr style="background:#eee;" ><td><?=$q?></td><td colspan="<?=2+count($column)?>"><?= $key; ?></td></tr>
                                                <tr>
                                                <?php $i=1;foreach($option as $val): ?>
                                                    <td><?=$q.'.'.$i?></td>
                                                    <td><?=$val->description?></td>
                                                    <?php
                                                    for($j=0;$j<count($column);$j++){
                                                        
                                                        if($column[$j] == 'req_status'){
                                                            ?>
                                                            <td>
                                                                <select class="form-control" name="<?=$column[$j]?>[]" id="<?=$column[$j].'_'.$val->id?>">
                                                                    <option value="">Select</option>
                                                                    <option value="1" <?=(!empty($val->req_status) && $val->req_status == 1)?'selected':''?>>Red</option>
                                                                    <option value="2" <?=(!empty($val->req_status) && $val->req_status == 2)?'selected':''?>>Yellow</option>
                                                                    <option value="3" <?=(!empty($val->req_status) && $val->req_status == 2)?'selected':''?>>Green</option>
                                                                    <option value="0" <?=(empty($val->req_status))?'selected':''?>>NA</option>
                                                                </select>
                                                                <div class="error <?=$column[$j].$val->id?>"></div>
                                                            </td>
                                                            <?php
                                                        }elseif($column[$j] == 'q_status'){
                                                            ?>
                                                            <td>
                                                                <select class="form-control" name="<?=$column[$j]?>[]" id="<?=$column[$j].'_'.$val->id?>">
                                                                    <option value="">Select</option>
                                                                    <option value="1" <?=(!empty($val->q_status) && $val->q_status == 1)?'selected':''?>>Open</option>
                                                                    <option value="2" <?=(!empty($val->q_status) && $val->q_status == 2)?'selected':''?>>Close</option>
                                                                   
                                                                </select>
                                                                <div class="error <?=$column[$j].$val->id?>"></div>
                                                            </td>
                                                            <?php
                                                        }else{
                                                        ?>
                                                            <td><input type="text" class="form-control" name="<?=$column[$j]?>[]" id="<?=$column[$j].'_'.$val->id?>" value="<?=!empty($val->{$column[$j]})?$val->{$column[$j]}:''?>">
                                                                <div class="error <?=$column[$j].$val->id?>" ></div>
                                                            </td>
                                                        <?php
                                                        }
                                                        if($j+1 == count($column)){
                                                            ?>
                                                            <td>
                                                                <input type="hidden" name="id[]" id="id_<?=$val->id?>" value="<?=$val->id?>">
                                                                <?php if(empty($dataRow->feasibility_status)){ ?>
                                                                <button type="button" class="btn btn-outline-success" onclick="saveQuestions(<?=$val->id?>)">Save</button>
                                                                <?php } ?>
                                                               
                                                            </td>
                                                        </tr><?php
                                                        }
                                                        if($j==count($column) && count($option) ==  $i){
                                                            ?><tr><?php
                                                        }
                                                    }
                                                    $i++;
                                                    ?>
                                                     <?php endforeach; ?>
                                                </tr>
                                              
                                        <?php
                                            $q++;
                                            endforeach; 
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>        
    </div>
</div>
<?php $this->load->view('includes/footer'); ?>
<script>
   function saveQuestions(id) {
		var req_status=$("#req_status_"+id).val();
		var req_needs=$("#req_needs_"+id).val();
		var responsible=$("#responsible_"+id).val();
		var cust_comment=$("#cust_comment_"+id).val();
		var q_status=$("#q_status_"+id).val();
		
		var fd ={id:id,req_status:req_status,req_needs:req_needs,responsible:responsible,cust_comment:cust_comment,q_status:q_status};
		console.log(fd);
		$.ajax({
			url: base_url + controller + '/saveRTSQuestions',
			data: fd,
			type: "POST",
			// processData: false,
			// contentType: false,
			dataType: "json",
		}).done(function(data) {
			if (data.status === 0) {
				$(".errsor").html("");
				$.each(data.message, function(key, value) {
					$("." + key).html(value);
				});
			} else if (data.status == 1) {
				toastr.success(data.message, 'Success', {
					"showMethod": "slideDown",
					"hideMethod": "slideUp",
					"closeButton": true,
					positionClass: 'toastr toast-bottom-center',
					containerId: 'toast-bottom-center',
					"progressBar": true
				});
				window.location.reload();
			} else {
				initTable(0);
				$('#' + formId)[0].reset();
				$(".modal").modal('hide');
				toastr.error(data.message, 'Error', {
					"showMethod": "slideDown",
					"hideMethod": "slideUp",
					"closeButton": true,
					positionClass: 'toastr toast-bottom-center',
					containerId: 'toast-bottom-center',
					"progressBar": true
				});
			}

		});
	}
</script>