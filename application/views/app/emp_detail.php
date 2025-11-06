<?php $this->load->view('app/includes/header');?>

<div class="appHeader bg-primary">
	<div class="left">
		<a href="#" class="headerButton goBack text-white">
			<ion-icon name="chevron-back-outline" role="img" class="md hydrated" aria-label="chevron back outline"></ion-icon>
		</a>
	</div>
	<div class="pageTitle text-white">Canteen Detail</div>
	
</div>
<div id="appCapsule">
        <input type="hidden" name="id" id="id" value="<?=$empData->id?>">
        <input type="hidden" name="emp_code" id="emp_code" value="<?=$empData->emp_code?>">
       
        <input type="hidden" name="trans_type" id="trans_type" value="<?=$trans_type?>">
        <div class="section mt-3 text-center">
            <div class="avatar-section">
                <?php
                    $profile_pic = 'male_user.png';
                    if(!empty($empData->emp_profile)){$profile_pic = $empData->emp_profile;}
                    else
                    {
                        if(!empty($empData->emp_gender) and $empData->emp_gender=="Female"):
                            $profile_pic = 'female_user.png';
                        else:
                            $profile_pic = 'male_user.png';
                        endif;
                    }
                ?>
                <a href="#">
                    <img src="<?= base_url('assets/uploads/emp_profile/'.$profile_pic) ?>" alt="avatar" class="imaged w100 rounded" >
                </a>
            </div>
        </div>

        <div class="section text-center">
            <h3><?=!empty($guestData->no_person)?$guestData->no_person:'No'?> Guest</h3>
        </div>
        <div class="section" >
            <div class="card">
                <div class="card-body">
                    <ul class="listview simple-listview">
                        <li><div class="text-small" ><label class="text-bold" >EMP CODE : </label> <?= (!empty($empData->emp_code)) ? $empData->emp_code : "-"; ?></div></li>
                        <li><div class="text-small" ><label class="text-bold" >EMP NAME : </label> <?=$empData->emp_name?></div></li>
                        <li><div class="text-small" ><label class="text-bold" >DEPARTMENT : </label> <?=$empData->dept_name?></div></li>
                        <li><div class="text-small" ><label class="text-bold" >DESIGNATION : </label> <?=$empData->emp_designation?></div></li>
                        <li><div class="text-small" ><label class="text-bold" >Unit : </label> <?=$empData->cmp_alias?></div></li>
                    </ul>
                    
                </div>
                <div class="row">
                    <div class="col-6">
                        <button type="button" class="btn  btn-block btn btn-outline-secondary me-1 goBack">Cancel</button>
                    </div>
                    <div class="col-6">
                        <button type="button" class="btn btn-primary btn-block btn btn-outline-primary  me-1"onclick="saveCanteenDetail()">Submit &nbsp; <span id="countdowntimer">10</span> sec</button>
                    </div>
                </div>
                <!-- <button type="button" class="btn btn-primary btn-block btn btn-outline-primary  me-1" onclick="saveCanteenDetail()">Submit &nbsp; <span id="countdowntimer">10 </span> Sec.</button> -->
            </div>
        </div>
        <div class="section mt-3" >
            <h4>Detail : </h4>
            <div class="card " >
                <!-- <ul class="">
                    <li> -->
                        <div class="table-responsive">
                            <table class="table" >
                                <thead class="bg-light">
                                    <tr>
                                        <th>#</th>
                                        <th style="min-width:100px">Date</th>
                                        <th style="min-width:130px">Type</th>
                                        <th style="min-width:130px">No Of Person</th>
                                        <!-- <th style="min-width:50px">Action</th> -->
                                    </tr>
                                </thead>
                                <tbody id="canteenData">
                                    <?=$transHtml?>
                                </tbody>
                            </table>
                        </div>
                    <!-- </li>
                </ul> -->
                
            </div>
        </div>
    </div>

<?php $this->load->view('app/includes/bottom_menu');?>
<?php $this->load->view('app/includes/sidebar');?>
<?php $this->load->view('app/includes/add_to_home');?>
<?php $this->load->view('app/includes/footer');?>
<script>
$(document).ready(function() {
    var timeleft = 10;
    var downloadTimer = setInterval(function(){
    timeleft--;
    document.getElementById("countdowntimer").textContent = timeleft;
    if(timeleft <= 0)
        clearInterval(downloadTimer);
    },1000);

    setTimeout(function(){
        saveData();     
    },10000);
});
function saveCanteenDetail(){
    
	$.confirm({
		title: 'Confirm!',
		content: 'Are you sure want to Submit?',
		type: 'red',
		buttons: {   
			ok: {
				text: "ok!",
				btnClass: 'btn waves-effect waves-light btn-outline-success',
				keys: ['enter'],
				action: function(){
					saveData();
				}
			},
			cancel: {
                btnClass: 'btn waves-effect waves-light btn-outline-secondary',
                action: function(){

				}
            }
		}
	});
}

function saveData(){
   
    var emp_id = $("#id").val();
    var emp_code = $("#emp_code").val();
    var trans_type = $("#trans_type").val();
    var send_data = { emp_id:emp_id,emp_code:emp_code,trans_type:trans_type };
    $.ajax({
        url: base_url +controller +'/saveCanteenDetail',
        data: send_data,
        type: "POST",
        dataType:"json",
        success:function(data){
            if(data.status==0){
                $("#DialogIconedDanger .modal-body").html(data.message);
                $("#DialogIconedDanger").modal('show');
            }else{
                $("#canteenData").html(data.transHtml);
                $("#DialogIconedSuccess .modal-body").html(data.message);
                $("#DialogIconedSuccess").modal('show');
                window.location.href = base_url+controller;
                
                    
            }
        }
    });
}

function trashData(id,emp_id,name='Record'){
	var send_data = { id:id,emp_id:emp_id };
	$.confirm({
		title: 'Confirm!',
		content: 'Are you sure want to delete this '+name+'?',
		type: 'red',
		buttons: {   
			ok: {
				text: "ok!",
				btnClass: 'btn waves-effect waves-light btn-outline-success',
				keys: ['enter'],
				action: function(){
					$.ajax({
						url: base_url + controller+'/deleteEmpCanteenData',
						data: send_data,
						type: "POST",
						dataType:"json",
						success:function(data){
							if(data.status==0){
								$("#DialogIconedDanger .modal-body").html(data.message);
								$("#DialogIconedDanger").modal('show');
							}else{
								$("#canteenData").html(data.transHtml);
								$("#DialogIconedSuccess .modal-body").html(data.message);
                                $("#DialogIconedSuccess").modal('show');
									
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
}
</script>