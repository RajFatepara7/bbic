<?php $this->load->view('app/includes/header');?>

<div class="appHeader bg-primary">
	<div class="left">
		<a href="#" class="headerButton goBack text-white">
			<ion-icon name="chevron-back-outline" role="img" class="md hydrated" aria-label="chevron back outline"></ion-icon>
		</a>
	</div>
	<div class="pageTitle text-white"><?=$headData->pageTitle?></div>
	<div class="right">
		<a href="#" class="headerButton toggle-searchbox text-white">
			<ion-icon name="search-outline" role="img" class="md hydrated searchbtn" aria-label="search outline"></ion-icon>
		</a>

	</div>
</div>
<div id="search" class="appHeader bg-info">
	<!--<form class="search-form">-->
		<div class="form-group searchbox">
			<input type="text" class="form-control quicksearch" placeholder="Search...">
			<i class="input-icon icon ion-ios-search"></i>
			<a href="#" class="ms-1 close toggle-searchbox"><i class="icon ion-ios-close-circle text-white"></i></a>
		</div>
	<!--</form>-->
</div>

<div id="appCapsule" class="extra-header-active full-height">
    <div class="card">
        <div class="card-body">
            <form  id="leaveAppForm">
                <div class="row">
                    <input type="hidden" name="id" id="id" value=<?=$dataRow->id?> />
                    <div class="col form-group boxed">
                        <label for="approve_status">Status</label>
                        <select name="approve_status" id="approve_status" class="form-control select2 req" >
                            <option value="">Select Type</option>
                            <?php if($dataRow->approve_status == 0):?>    
                                    <option value="1">Primary Approve</option>
                                    <option value="4">Decline</option>
                            <?php else: ?>
                                    <option value="2">Final Approve</option>
                                    <option value="4">Decline</option>
                            <?php endif; ?> 
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col form-group boxed">
                        <label for="decision_comments">Decision Comments</label>
                        <textarea rows="2" name="decision_comments" class="form-control" placeholder="Dicision Comments" ></textarea>
                    </div>
                </div>
                <div class="row">
                    <div class="col form-group boxed">
                        <span class="badge badge-pill badge-primary max-leave font-14 font-medium"></span>
                        <span class="badge badge-pill badge-danger used-leave font-14 font-medium"></span>
                        <span class="badge badge-pill badge-success remain-leave font-14 font-medium"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="col form-group boxed ">
                        <button type="button" class="btn btn-primary me-1 mb-1 save-form" onclick="saveLeaveApprove('leaveAppForm','saveLeaveApprove')"><i class="fa fa-check"></i> Save</button>
                    </div>
                </div>        
            </form>
        </div>
    </div>
</div>
<?php $this->load->view('app/includes/bottom_menu');?>
<?php $this->load->view('app/includes/sidebar');?>
<?php $this->load->view('app/includes/add_to_home');?>
<?php $this->load->view('app/includes/footer');?>
<script>
$(document).ready(function(){
});

function saveLeaveApprove(formId,fnsave){ 
	setPlaceHolder();
	if(fnsave == "" || fnsave == null){fnsave="save";}
	var form = $('#'+formId)[0];
	var fd = new FormData(form);
	$.ajax({
		url: base_url + 'app/leaveApprove/saveLeaveApprove',
		data:fd,
		type: "POST",
		processData:false,
		contentType:false,
		dataType:"json",
	}).done(function(data){ 
		if(data.status===0){
			$(".error").html("");
			$.each( data.message, function( key, value ) {$("."+key).html(value);});
		}else if(data.status==1){
            $("#DialogIconedSuccess .modal-body").html(data.message);
            $("#DialogIconedSuccess").modal('show');
            $(".select2").select2();
            window.location.href = base_url+'app/leaveApprove/index';
		}else{			
            $("#DialogIconedDanger .modal-body").html(data.message);
            $("#DialogIconedDanger").modal('show');
		}				
	});
}
</script>