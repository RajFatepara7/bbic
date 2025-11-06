<form style="margin:-15px;">        
    <h4 style="width:100%;padding:5px 10px;background:#004f72;" class="text-white">Registered Office</h4>
    <div class="col-md-12">
        <div class="row">
             <input type="hidden" name="main_id" id="main_id" value="<?= (!empty($mainData->id)) ? $mainData->id : "" ?>" />
            <input type="hidden" name="party_id" id="party_id" value="<?= (!empty($dataRow->party_id)) ? $dataRow->party_id : $party_id; ?>" />
            <div class="col-md-4 form-group">
                <label for="party_phone_m">Party Phone</label>
                <input type="number" name="party_phone_m" id="party_phone_m" class="form-control numericOnly" value="<?=(!empty($mainData->party_phone))?$mainData->party_phone:""?>" />
            </div>
            <div class="col-md-4 form-group">
                <label for="party_email_m">Party Email</label>
                <input type="email" name="party_email_m" id="party_email_m" class="form-control" value="<?=(!empty($mainData->party_email))?$mainData->party_email:""; ?>" />
            </div>
            <div class="col-md-4 form-group">
                <label for="party_website_m">Party WebSite</label>
                <input type="text" name="party_website_m" id="party_website_m" class="form-control req" value="<?=(!empty($mainData->party_website))?$mainData->party_website:""?>" />
            </div>
            <div class="col-md-3 form-group">
                <label for="country_id_m">Select Country</label>
                <select name="country_id_m" id="country_id_m" class="form-control single-select req" tabindex="-1">
                    <option value="">Select Country</option>
                    <?php $i=1; foreach($countryData as $Country):
                        $selected = (!empty($mainData->country_id) && $mainData->country_id == $Country->id)?"selected":"";
                    ?>
                        <option value="<?=$Country->id?>" <?=$selected?>><?=$Country->name?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 form-group">
                <label for="state_id_m">Select State</label>
                <select name="state_id_m" id="state_id_m" class="form-control single-select req" tabindex="-1">
                    <?php if(empty($mainData->id)): ?>
                        <option value="">Select State</option>
                    <?php else: echo $mainData->state; endif;?>
                </select>
                <input type="hidden" id="statename" name="statename" value="" />
            </div>
            <div class="col-md-3 form-group">
                <label for="city_id_m">Select District</label>
                <select name="city_id_m" id="city_id_m" class="form-control single-select req" tabindex="-1">
                    <?php if(empty($mainData->id)): ?>
                        <option value="">Select District</option>
                    <?php else: echo $mainData->city; endif;?>
                </select>
                <input type="hidden" id="ctname_m" name="ctname_m" value="" />
            </div>
            <div class="col-md-3 form-group">
                <label for="town_id_m">Select Town</label>
                <select name="town_id_m" id="town_id_m" class="form-control single-select req" tabindex="-1">
                    <?php if(empty($mainData->id)): ?>
                        <option value="">Select Town</option>
                    <?php else: echo $mainData->town; endif;?>
                </select>
                <input type="hidden" id="townname_m" name="townname_m" value="" />
            </div>
            <div class="col-md-9 form-group">
                <label for="party_address_m">Address</label>
                <textarea name="party_address_m" id="party_address_m" class="form-control req" rows="1"><?=(!empty($mainData->party_address))?$mainData->party_address:""?></textarea>
            </div>
            <div class="col-md-3 form-group">
                <label for="party_pincode_m">Address Pincode</label>
                <input type="text" name="party_pincode_m" id="party_pincode_m" class="form-control req" value="<?=(!empty($mainData->party_pincode))?$mainData->party_pincode:""?>" />
            </div>
            <hr style="width:100%;">
        </div>
    </div>        
    <h4 style="width:100%;padding:5px 10px;background:#004f72;" class=" text-white">
        Work Address
        <span class="float-right">
            <button type="button" class="btn btn-outline-white copyAddress text-white" style="line-height:1;padding:0px;" onclick="copyAddress(1);"><i class="fa fa-check" style="margin-right:2px;"></i> Same as Above</button>
        </span>
    </h4>
    <div class="col-md-12">
        <div class="row">
            <input type="hidden" name="office_id" id="office_id" value="<?= (!empty($officeData->id)) ? $officeData->id : "" ?>" />
            <input type="hidden" name="party_id" id="party_id" value="<?= (!empty($dataRow->party_id)) ? $dataRow->party_id : $party_id; ?>" />
            <div class="col-md-4 form-group">
                <label for="party_phone_o">Party Phone</label>
                <input type="number" name="party_phone_o" id="party_phone_o" class="form-control numericOnly" value="<?=(!empty($officeData->party_phone))?$officeData->party_phone:""?>" />
            </div>
            <div class="col-md-4 form-group">
                <label for="party_email_o">Party Email</label>
                <input type="email" name="party_email_o" id="party_email_o" class="form-control" value="<?=(!empty($officeData->party_email))?$officeData->party_email:""; ?>" />
            </div>
            <div class="col-md-4 form-group">
                <label for="party_website_o">Party WebSite</label>
                <input type="text" name="party_website_o" id="party_website_o" class="form-control req" value="<?=(!empty($officeData->party_website))?$officeData->party_website:""?>" />
            </div>
            <div class="col-md-3 form-group">
                <label for="country_id_o">Select Country</label>
                <select name="country_id_o" id="country_id_o" class="form-control single-select req" tabindex="-1">
                    <option value="">Select Country</option>
                    <?php $i=1; foreach($countryData as $Country):
                        $selected = (!empty($officeData->country_id) && $officeData->country_id == $Country->id)?"selected":"";
                    ?>
                        <option value="<?=$Country->id?>" <?=$selected?>><?=$Country->name?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 form-group">
                <label for="state_id_o">Select State</label>
                <select name="state_id_o" id="state_id_o" class="form-control single-select req" tabindex="-1">
                    <?php if(empty($officeData->id)): ?>
                        <option value="">Select State</option>
                    <?php else: echo $officeData->state; endif;?>
                </select>
                <input type="hidden" id="statename" name="statename" value="" />
            </div>
            <div class="col-md-3 form-group">
                <label for="city_id_o">Select District</label>
                <select name="city_id_o" id="city_id_o" class="form-control single-select req" tabindex="-1">
                    <?php if(empty($officeData->id)): ?>
                        <option value="">Select District</option>
                    <?php else: echo $officeData->city; endif;?>
                </select>
                <input type="hidden" id="ctname" name="ctname" value="" />
            </div>
            <div class="col-md-3 form-group">
                <label for="town_id_o">Select Town</label>
                <select name="town_id_o" id="town_id_o" class="form-control single-select req" tabindex="-1">
                    <?php if(empty($officeData->id)): ?>
                        <option value="">Select Town</option>
                    <?php else: echo $officeData->town; endif;?>
                </select>
                <input type="hidden" id="townname_o" name="townname_o" value="" />
            </div>
            <div class="col-md-9 form-group">
                <label for="party_address_o">Address</label>
                <textarea name="party_address_o" id="party_address_o" class="form-control req" rows="1"><?=(!empty($officeData->party_address))?$officeData->party_address:""?></textarea>
            </div>
            <div class="col-md-3 form-group">
                <label for="party_pincode_o">Address Pincode</label>
                <input type="text" name="party_pincode_o" id="party_pincode_o" class="form-control req" value="<?=(!empty($officeData->party_pincode))?$officeData->party_pincode:""?>" />
            </div>
        </div>
    </div>
    
    <h4 style="width:100%;padding:5px 10px;background:#004f72;" class="text-white">Delivery Address</h4>
    <div class="col-md-12">
        <div class="row">
            <input type="hidden" name="deli_id" id="deli_id" value="<?= (!empty($deliveryData->id)) ? $deliveryData->id : "" ?>" />

            <div class="col-md-4 form-group">
                <label for="party_phone">Party Phone</label>
                <input type="number" name="party_phone_d" class="form-control numericOnly" value="<?=(!empty($deliveryData->party_phone))?$deliveryData->party_phone:""?>" />
            </div>
            <div class="col-md-4 form-group">
                <label for="party_email_d">Party Email</label>
                <input type="email" name="party_email_d" class="form-control" value="<?=(!empty($deliveryData->party_email))?$deliveryData->party_email:""; ?>" />
            </div>
            <div class="col-md-4 form-group">
                <label for="party_website_d">Party WebSite</label>
                <input type="text" name="party_website_d" class="form-control req" value="<?=(!empty($deliveryData->party_website))?$deliveryData->party_website:""?>" />
            </div>
            <div class="col-md-3 form-group">
                <label for="country_id_d">Select Country</label>
                <select name="country_id_d" id="country_id_d" class="form-control single-select req" tabindex="-1">
                    <option value="">Select Country</option>
                    <?php $i=1; foreach($countryData as $Country):
                        $selected = (!empty($deliveryData->country_id) && $deliveryData->country_id == $Country->id)?"selected":"";
                    ?>
                        <option value="<?=$Country->id?>" <?=$selected?>><?=$Country->name?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 form-group">
                <label for="state_id_d">Select State</label>
                <select name="state_id_d" id="state_id_d" class="form-control single-select req" tabindex="-1">
                    <?php if(empty($deliveryData->id)): ?>
                        <option value="">Select State</option>
                    <?php else: echo $deliveryData->state; endif;?>
                </select>
                <input type="hidden" id="statename" name="statename" value="" />
            </div>
            <div class="col-md-3 form-group">
                <label for="city_id_d">Select District</label>
                <select name="city_id_d" id="city_id_d" class="form-control single-select req" tabindex="-1">
                    <?php if(empty($deliveryData->id)): ?>
                        <option value="">Select District</option>
                    <?php else: echo $deliveryData->city; endif;?>
                </select>
                <input type="hidden" id="ctname" name="ctname" value="" />
            </div>
            <div class="col-md-3 form-group">
                <label for="town_id_d">Select Town</label>
                <select name="town_id_d" id="town_id_d" class="form-control single-select req" tabindex="-1">
                    <?php if(empty($deliveryData->id)): ?>
                        <option value="">Select Town</option>
                    <?php else: echo $deliveryData->town; endif;?>
                </select>
                <input type="hidden" id="townname_d" name="townname_d" value="" />
            </div>
            <div class="col-md-9 form-group">
                <label for="party_address_d">Address</label>
                <textarea name="party_address_d" class="form-control req" rows="1"><?=(!empty($deliveryData->party_address))?$deliveryData->party_address:""?></textarea>
            </div>
            <div class="col-md-3 form-group">
                <label for="party_pincode_d">Address Pincode</label>
                <input type="text" name="party_pincode_d" class="form-control req" value="<?=(!empty($deliveryData->party_pincode))?$deliveryData->party_pincode:""?>" />
            </div>
        </div>
    </div>
</form>
<script>
$(document).ready(function(){
    $(document).on('keyup','#city_id_mc',function(){
        $('#ctname_m').val($(this).val());
    });
    $(document).on('keyup','#state_idc',function(){
        $('#statename').val($(this).val());
    });
    $(document).on('keyup','#town_id_mc',function(){
        $('#townname_m').val($(this).val());
    });
    $(document).on('keyup','#town_id_oc',function(){
        $('#townname_o').val($(this).val());
    });
    $(document).on('keyup','#town_id_dc',function(){
        $('#townname_d').val($(this).val());
    });
    
    $(document).on('change','#country_id_m',function(){ 
		var id = $(this).val();
		if(id == ""){
			$("#state_id_m").html('<option value="">Select State</option>');
			$("#city_id_m").html('<option value="">Select District</option>');
			$("#town_id_m").html('<option value="">Select Town</option>');
			$(".single-select").comboSelect();
		}else{
			$.ajax({
				url: base_url + 'parties/getStates',
				type:'post',
				data:{id:id},
				dataType:'json',
				success:function(data){
					if(data.status==0)
					{
						swal("Sorry...!", data.message, "error");
					}
					else
					{
						$("#state_id_m").html(data.result);
						$(".single-select").comboSelect();
						$("#state_id_m").focus();
					}
				}
			});
		}
	});

	$(document).on('change',"#state_id_m",function(){
		var id = $(this).val();
		if(id == ""){
			$("#city_id_m").html('<option value="">Select District</option>');
			$(".single-select").comboSelect();
		}else{
			$.ajax({
				url: base_url + 'parties/getCities',
				type:'post',
				data:{id:id},
				dataType:'json',
				success:function(data){
					if(data.status==0)
					{
						swal("Sorry...!", data.message, "error");
					}
					else
					{
						$("#city_id_m").html(data.result);
						$(".single-select").comboSelect();
						$("#city_id_m").focus();
					}
				}
			});
		}
	});	

    $(document).on('change',"#city_id_m",function(){
		var id = $(this).val();
		if(id == ""){
			$("town_id_m").html('<option value="">Select Town</option>');
			$(".single-select").comboSelect();
		}else{
			$.ajax({
				url: base_url + 'parties/getTowns',
				type:'post',
				data:{id:id},
				dataType:'json',
				success:function(data){
					if(data.status==0)
					{
						swal("Sorry...!", data.message, "error");
					}
					else
					{
						$("#town_id_m").html(data.result);
						$(".single-select").comboSelect();
						$("#town_id_m").focus();
					}
				}
			});
		}
	});	

    $(document).on('change','#country_id_o',function(){ 
		var id = $(this).val();
		if(id == ""){
			$("#state_id_o").html('<option value="">Select State</option>');
			$("#city_id_o").html('<option value="">Select District</option>');
			$(".single-select").comboSelect();
		}else{
			$.ajax({
				url: base_url + 'parties/getStates',
				type:'post',
				data:{id:id},
				dataType:'json',
				success:function(data){
					if(data.status==0)
					{
						swal("Sorry...!", data.message, "error");
					}
					else
					{
						$("#state_id_o").html(data.result);
						$(".single-select").comboSelect();
						$("#state_id_o").focus();
					}
				}
			});
		}
	});

	$(document).on('change',"#state_id_o",function(){
		var id = $(this).val();
		if(id == ""){
			$("#city_id_o").html('<option value="">Select District</option>');
			$(".single-select").comboSelect();
		}else{
			$.ajax({
				url: base_url + 'parties/getCities',
				type:'post',
				data:{id:id},
				dataType:'json',
				success:function(data){
					if(data.status==0)
					{
						swal("Sorry...!", data.message, "error");
					}
					else
					{
						$("#city_id_o").html(data.result);
						$(".single-select").comboSelect();
						$("#city_id_o").focus();
					}
				}
			});
		}
	});	

    $(document).on('change',"#city_id_o",function(){
		var id = $(this).val();
		if(id == ""){
			$("town_id_o").html('<option value="">Select Town</option>');
			$(".single-select").comboSelect();
		}else{
			$.ajax({
				url: base_url + 'parties/getTowns',
				type:'post',
				data:{id:id},
				dataType:'json',
				success:function(data){
					if(data.status==0)
					{
						swal("Sorry...!", data.message, "error");
					}
					else
					{
						$("#town_id_o").html(data.result);
						$(".single-select").comboSelect();
						$("#town_id_o").focus();
					}
				}
			});
		}
	});

    $(document).on('change','#country_id_d',function(){    
		var id = $(this).val();
		if(id == ""){
			$("#state_id_d").html('<option value="">Select State</option>');
			$("#city_id_d").html('<option value="">Select District</option>');
			$(".single-select").comboSelect();
		}else{
			$.ajax({
				url: base_url + 'parties/getStates',
				type:'post',
				data:{id:id},
				dataType:'json',
				success:function(data){
					if(data.status==0)
					{
						swal("Sorry...!", data.message, "error");
					}
					else
					{
						$("#state_id_d").html(data.result);
						$(".single-select").comboSelect();
						$("#state_id_d").focus();
					}
				}
			});
		}
	});

	$(document).on('change',"#state_id_d",function(){
		var id = $(this).val();
		if(id == ""){
			$("#city_id_d").html('<option value="">Select District</option>');
			$(".single-select").comboSelect();
		}else{
			$.ajax({
				url: base_url + 'parties/getCities',
				type:'post',
				data:{id:id},
				dataType:'json',
				success:function(data){
					if(data.status==0)
					{
						swal("Sorry...!", data.message, "error");
					}
					else
					{
						$("#city_id_d").html(data.result);
						$(".single-select").comboSelect();
						$("#city_id_d").focus();
					}
				}
			});
		}
	});	

    $(document).on('change',"#city_id_d",function(){
		var id = $(this).val();
		if(id == ""){
			$("town_id_d").html('<option value="">Select Town</option>');
			$(".single-select").comboSelect();
		}else{
			$.ajax({
				url: base_url + 'parties/getTowns',
				type:'post',
				data:{id:id},
				dataType:'json',
				success:function(data){
					if(data.status==0)
					{
						swal("Sorry...!", data.message, "error");
					}
					else
					{
						$("#town_id_d").html(data.result);
						$(".single-select").comboSelect();
						$("#town_id_d").focus();
					}
				}
			});
		}
	});
});
function copyAddress(v){
    if(v==1){
        $('.copyAddress').attr('onclick','copyAddress(0)');
        $('.copyAddress').html('<i class="fa fas-refresh" style="margin-right:2px;"></i> Clear');
        
        $('#party_phone_o').val($('#party_phone_m').val());
        $('#party_email_o').val($('#party_email_m').val());
        $('#party_website_o').val($('#party_website_m').val());
        $('#party_address_o').val($('#party_address_m').val());
        $('#party_pincode_o').val($('#party_pincode_m').val());
        
        $('#country_id_o').val($('#country_id_m').val());
        $('#country_id_o').trigger('change');
        $('#country_id_o').comboSelect();
        
        setTimeout(function () {
            $('#state_id_o').val($('#state_id_m').val());
            $('#state_id_o').trigger('change');
            $('#state_id_o').comboSelect();
        },500);
        
        setTimeout(function () {
            $('#city_id_o').val($('#city_id_m').val());
            $('#city_id_o').trigger('change');
            $('#city_id_o').comboSelect();
        }, 1000);
        
        setTimeout(function () {
            $('#town_id_o').val($('#town_id_m').val());
            $('#town_id_o').trigger('change');
            $('#town_id_o').comboSelect();
        }, 1500);
        
    }
    else{
        $('.copyAddress').attr('onclick','copyAddress(1)');
        $('.copyAddress').html('<i class="fa fa-check" style="margin-right:2px;"></i> Same as Above');
        
        $('#party_phone_o').val("");
        $('#party_email_o').val("");
        $('#party_website_o').val("");
        $('#party_address_o').val("");
        $('#party_pincode_o').val("");
        
        $('#country_id_o').val("");
        $('#country_id_o').trigger('change');
        $('#country_id_o').comboSelect();
        
        $('#state_id_o').val("");
        $('#state_id_o').trigger('change');
        $('#state_id_o').comboSelect();
        
        $('#city_id_o').val("");
        $('#city_id_o').trigger('change');
        $('#city_id_o').comboSelect();
        
        $('#town_id_o').val("");
        $('#town_id_o').trigger('change');
        $('#town_id_o').comboSelect();
    }
}
</script>
