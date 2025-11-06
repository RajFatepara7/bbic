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

<div id="appCapsule" class=" extra-header-active full-height">
    <div class="card">
        <div class="card-body">
            <form  id="leaveForm">
                <div class="row">
                    <input type="hidden" name="id" value="<?=(!empty($dataRow->id))?$dataRow->id:""; ?>" />
                    <input type="hidden" id="approval_type" name="approval_type" value="<?=(!empty($dataRow->approval_type))?$dataRow->approval_type:"1"; ?>" />
                    <div class="col form-group boxed"><div class="error generalError"></div></div>
                </div>
                <div class="row">
                    <div class="col form-group boxed">
                        <label for="emp_id">Employee</label>
                        <select name="emp_id" id="emp_id" class="form-control select2 req leaveQuota">
                            <option value="">Select Employee</option>
                            <?php
                                foreach($empList as $row):
                                    $selected = (!empty($dataRow->emp_id) && $row->id == $dataRow->emp_id)?"selected":"";
                                    $emp_name = ($this->loginId == $row->id) ? "My Self" : $row->emp_name;
                                    echo '<option value="'.$row->id.'" '.$selected.' data-pla_id="'.$row->pla_id.'" data-fla_id="'.$row->fla_id.'" data-emp_category="'.$row->emp_category.'">['.$row->emp_code.'] '.$emp_name.'</option>';
                                endforeach;
                            ?>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col form-group boxed">
                        <label for="reliever_id">Reliever</label>
                        <select name="reliever_id" id="reliever_id" class="form-control select2">
                            <option value="">Select Employee</option>
                            <?php
                                foreach($relieverList as $row):
                                    $selected = (!empty($dataRow->reliever_id) && $row->id == $dataRow->reliever_id)?"selected":"";
                                    echo '<option value="'.$row->id.'" '.$selected.' data-pla_id="'.$row->pla_id.'" data-fla_id="'.$row->fla_id.'">['.$row->emp_code.'] '.$row->emp_name.'</option>';
                                endforeach;
                            ?>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col form-group boxed">
                        <label for="leave_type_id">Leave Type</label>
                        <select name="leave_type_id" id="leave_type_id" class="form-control select2 leave_type_id req leaveQuota">
                            <option value="">Select Leave Type</option>
                            <?php
                                foreach($leaveType as $row):
                                    $selected = (!empty($dataRow->leave_type_id) && $row->id == $dataRow->leave_type_id)?"selected":"";
                                    echo '<option value="'.$row->id.'" data-type="'.$row->type.'" '.$selected.'>'.$row->leave_type.'</option>';
                                endforeach;
                            ?>
                        </select>
                        <input type="hidden" name="type_leave" id="type_leave" value="<?=(!empty($dataRow->type_leave))?$dataRow->type_leave:"";?>" />
                    </div>
                </div>
                <div class="row">
                    <div class="col form-group boxed">
                        <label for="start_date">Start Date</label>
                        <input type="date" name="start_date" id="start_date" class="form-control countTotalDays leaveQuota req" value="<?=(!empty($dataRow->start_date))?date('Y-m-d', strtotime($dataRow->start_date)):date("Y-m-d")?>"  />
                    </div>
                    <?php 
                        $style='style="display:none;"'; $style2=''; $totallbl='Total Days';
                        if(!empty($dataRow->type_leave) && $dataRow->type_leave == 'SL'){ $style = ''; $style2='style="display:none;"'; $totallbl='Total Mins'; } 
                    ?>
                </div>
                <div class="row">                    
                    <div class="col form-group boxed shortLeave" <?=$style?>>
                        <label for="start_time">Start Time</label>
                        <input type="time" name="start_time" id="start_time" class="form-control countTotalHours req" value="<?=(!empty($dataRow->start_date))?date('H:i', strtotime($dataRow->start_date)):date("H:i")?>" />
                    </div>
                </div>
                <div class="row">
                    <div class="col form-group boxed shortLeave" <?=$style?>>
                        <label for="end_time">End Time</label>
                        <input type="time" name="end_time" id="end_time" class="form-control countTotalHours req" value="<?=(!empty($dataRow->end_date))?date('H:i', strtotime($dataRow->end_date)):date("H:i")?>" />
                    </div>
                </div>
                <div class="row">       
                    <div class="col form-group boxed leaveType" <?=$style2?>>
                        <label for="start_section">Start Section </label>
                        <select name="start_section" id="start_section" class="form-control single countTotalDays select2 req" >
                            <option value="">Select Start Section</option>
                            <option value="1" <?=(!empty($dataRow->start_section) && $dataRow->start_section == 1)?"selected":""?>>Half Day(First)</option> 
                            <option value="2" <?=(!empty($dataRow->start_section) && $dataRow->start_section == 2)?"selected":""?>>Half Day(Second)</option>
                            <option value="3" <?=(!empty($dataRow->start_section) && $dataRow->start_section == 3)?"selected":""?>>Full day</option>
                        </select>
                    </div>
                </div>
                <div class="row">    
                    <div class="col form-group boxed leaveType" <?=$style2?>>
                        <label for="end_date">End Date</label>
                        <input type="date" name="end_date" id="end_date" class="form-control countTotalDays req" value="<?=(!empty($dataRow->end_date))?date('Y-m-d', strtotime($dataRow->end_date)):date("Y-m-d")?>" min="<?=(!empty($dataRow->end_date))?$dataRow->end_date:date("Y-m-d")?>"  />
                    </div>
                </div>
                <div class="row">
                    <div class="col form-group boxed leaveType" <?=$style2?>>
                        <label for="end_section">End Section </label>
                        <select name="end_section" id="end_section" class="form-control countTotalDays endSection req select2" <?=(!empty($dataRow->leave_type_id) && $dataRow->leave_type_id == -1)? "disabled":""; ?>>
                            <option value="">Select End Section</option>
                            <option value="1" <?=(!empty($dataRow->end_section) && $dataRow->end_section == 1)?"selected":""?>>First Half</option>
                            <option value="2" <?=(!empty($dataRow->end_section) && $dataRow->end_section == 2)?"selected":""?>>Second Half</option> 
                            <option value="3" <?=(!empty($dataRow->end_section) && $dataRow->end_section == 3)?"selected":""?>>Full day</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col form-group boxed">
                        <label class="totaldays" for="total_days"><?=$totallbl?></label>
                        <input type="text" name="total_days" id="total_days" class="form-control floatOnly req" value="<?=(!empty($dataRow->total_days))?floatval($dataRow->total_days):1; ?>" <?=(!empty($dataRow->leave_type_id) && $dataRow->leave_type_id == -1)? "":"readOnly"; ?> />
                    </div>
                </div>
                <div class="row">
                    <div class="col form-group boxed" id="leave_reason">
                        <label for="leave_reason">Reason</label>
                        <input type="text" name="leave_reason" id="leave_reason" class="form-control req" value="<?=(!empty($dataRow->leave_reason))?$dataRow->leave_reason:""?>" />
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
                        <button type="button" class="btn btn-primary me-1 mb-1 save-form" onclick="saveLeaveRequest('leaveForm','saveLeaveRequest')"><i class="fa fa-check"></i> Save</button>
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
    $(document).on("change","#leave_type_id",function(){
        var leave_type = $("#leave_type_id :selected").data('type');
        $('#type_leave').val(leave_type);
		if(leave_type == 'SL'){
		    $('.leaveType').hide();
		    $('.shortLeave').show();
		    $(".shortLeave").removeAttr("style");
		    $(".totaldays").html('Total Mins <strong class="text-danger">*</strong>');
		}else{
		    $('.leaveType').show();
		    $('.shortLeave').hide();
		    $(".leaveType").removeAttr("style");
		    $(".totaldays").html('Total Days <strong class="text-danger">*</strong>');
		}
    });
    
    $(document).on("change keyup","#emp_id",function(){
        var pla_id = $('#emp_id :selected').data('pla_id');
        var approval_type = 1;
        if(pla_id !==""){approval_type = 2;}
        console.log(approval_type);
        $('#approval_type').val(approval_type);
        
        var emp_id = $(this).val();
		$("#reliever_id option").removeAttr('disabled');
		if(emp_id){ 
			$("#reliever_id option[value='"+emp_id+"']").attr('disabled',true);
		}
    });

     $(document).on("change keyup",".leaveQuota",function(){
        var leave_type = $('#type_leave').val();
        var start_date = $('#start_date').val(); 
        if(start_date!='' && leave_type == 'SL'){
            var emp_id = $('#emp_id :selected').val();
    	    $.ajax({
    			url:base_url + 'hr/leave/getLeaveQuota',
    			type:'post',
    			data:{emp_id:emp_id,start_date:start_date},
    			dataType:'json',
    			success:function(data){
    			    $('.max-leave').html('Max Leave: '+data.max_leave);
    			    $('.used-leave').html('Used Leave: '+data.used_leave);
    			    var remain = parseFloat(data.max_leave) - parseFloat(data.used_leave);
    			    $('.remain-leave').html('Remain Leave: '+remain);
    			}
    		});	
        }
    });

	$(document).on("change",".countTotalHours",function(){
		var diff = calcTimeDiffInHrs($("#start_time").val(),$("#end_time").val(),"M");
		$("#total_days").val(diff);
	});

    $(document).on("change",".countTotalDays",function(){
	    var startDate  = $('#start_date').val();
		var endDate    = $('#end_date').val();
	    var start_section = $('#start_section').val();
		var end_section = $('#end_section').val();
		
		if(start_section == 1){endDate = startDate; $('#end_date').val(startDate); }
		
		if(startDate == endDate){
		    $('#end_section').html("");
		    $('#end_section').html('<option value="0">NA</option>');
		} else {
		    if(!($(this).hasClass('endSection')))
		    {
		        $('#end_section').html("");
		        $('#end_section').html('<option value="">Select End Section</option><option value="1">Half Day</option><option value="3">Full Day</option>');
		    }
		}
		
		const diffInMs   = new Date(endDate) - new Date(startDate)
		const diffInDays = diffInMs / (1000 * 60 * 60 * 24);
		
		var totalDay = parseFloat(diffInDays) + 1;
		if(start_section == 1 || start_section == 2){totalDay =  totalDay -  0.5;}
		if(end_section == 1 || end_section == 2){totalDay = totalDay -  0.5;}
		
		var type_leave = $('#type_leave').val();
		if(type_leave != 'SL'){
		    $("#total_days").val(totalDay);
		}
	});
});

function saveLeaveRequest(formId,fnsave){ 
	setPlaceHolder();
	if(fnsave == "" || fnsave == null){fnsave="save";}
	var form = $('#'+formId)[0];
	var fd = new FormData(form);
	$.ajax({
		url: base_url + 'app/leaveRequest/saveLeaveRequest',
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
           // window.location.reload();
            window.location.href = base_url+'app/leaveRequest/index';
		}else{			
            $("#DialogIconedDanger .modal-body").html(data.message);
            $("#DialogIconedDanger").modal('show');
		}				
	});
}


</script>