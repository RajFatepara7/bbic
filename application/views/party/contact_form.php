<div class="col-md-12">
    <form>
        <div class="row">
            <input type="hidden" name="id" id="id" value="" />
            <input type="hidden" name="party_id" id="party_id" value="<?= (!empty($dataRow->party_id)) ? $dataRow->party_id : $party_id; ?>" />
            <div class="col-md-4 form-group">
                <label for="contact_person">Contact Person</label>
                <input type="text" name="contact_person" id="contact_person" class="form-control req" value="" />
            </div>
            <div class="col-md-4 form-group">
                <label for="contact_dsgn">Designation</label>
                <input type="text" name="contact_dsgn" id="contact_dsgn" class="form-control req" value="" />
            </div>
            <div class="col-md-4 form-group">
                <label for="contact_dept">Department</label>
                <input type="text" name="contact_dept" id="contact_dept" class="form-control req" value="" />
            </div>
            <div class="col-md-4 form-group">
                <label for="contact_mobile">Mobile No.</label>
                <input type="text" name="contact_mobile" id="contact_mobile" class="form-control floatOnly req" value="" />
            </div>
            <div class="col-md-4 form-group">
                <label for="contact_phone">Alternate Mobile No.</label>
                <input type="text" name="contact_phone" id="contact_phone" class="form-control floatOnly req" value="" />
            </div>
            <div class="col-md-4 form-group">
                <label for="contact_email">Email ID</label>
                <input type="text" name="contact_email" id="contact_email" class="form-control req" value="" />
            </div>
            <!-- <div class="col-md-3 form-group">                                                  
                <label for="contact_type">Contact Type</label>
                    <select name="contact_type" id="contact_type"  class="form-control single-select" >
                         <option value="1" >Main</option> 
                        <option value="2" >Account</option>
                        <option value="3" >Sales</option>
                        <option value="4" >Purchase</option>
                        <option value="5" >Other</option>
                    </select>
            </div> -->
            <div class="col-md-3 form-group">                                                  
                <label for="contact_automail"> Auto Mail</label>
                    <select name="contact_automail" id="contact_automail"  class="form-control single-select" >
                        <option value="0" >No</option>
                        <option value="1" >Yes</option>
                    </select>
            </div>
            <div class="col-md-9 form-group">
				<label for="contact_note">Note</label>
				<input type="text" name="contact_note" id="contact_note" class="form-control" value="" />
			</div>
        </div>
    </form>
    <div class="row">
        <div class="col-md-12 form-group">
            <button type="button" class="btn waves-effect waves-light btn-outline-success btn-save save-form float-right" onclick="storeContact('contactDetail','saveContact');"><i class="fa fa-check"></i> Save</button>
        </div>
    </div> 
     <div class="row">
        <div class="table-responsive">
            <table id="disctbl" class="table table-bordered align-items-center">
                <thead class="thead-info">
                    <tr>
                        <th style="width:5%;">#</th>
                        <th>Contact Person</th>
                        <th>Designation</th>
                        <th>Department</th>
                        <th>Mobile No.</th>
                        <th>Alt. Mobile No.</th>
                        <th>Email ID</th>                      
                        <th>Automail</th>
                        <th>Note</th>
                        <th class="text-center" style="width:10%;">Action</th>
                    </tr>
                </thead>
                <tbody id="discBody">
                    <?php
                        if (!empty($contactData)) :
                            $i=1;
                            foreach ($contactData as $row) :
                            $contact_automail = ($row->contact_automail == 0) ? 'No' : 'Yes';
                            $contact_type = '';
                            // if($row->contact_type == 2):
                            //     $contact_type = 'Account';
                            // elseif($row->contact_type == 3):
                            //     $contact_type = 'Sales';
                            // elseif($row->contact_type == 4):
                            //     $contact_type = 'Purchase';
                            // else:
                            //     $contact_type = 'Other';
                            // endif;    
                                $partyId = (!empty($dataRow->party_id)) ? $dataRow->party_id : $party_id;
                                $deleteParam = $row->id.','.$partyId.",'Contact Data'";
                                echo '<tr>
                                        <td>'.$i.'</td>
                                        <td>'.$row->contact_person.'</td>
                                        <td>'.$row->contact_dsgn.'</td>
                                        <td>'.$row->contact_dept.'</td>
                                        <td>'.$row->contact_mobile.'</td>
                                        <td>'.$row->contact_phone.'</td>
                                        <td>'.$row->contact_email.'</td>
                                        
                                        <td>'.$contact_automail.'</td>
                                        <td>'.$row->contact_note.'</td>
                                        <td class="text-center">';
                                            echo '<a class="btn btn-outline-success" href="javascript:void(0)" onclick="editContact('.$deleteParam.');" datatip="Edit" flow="left"><i class="ti-pencil-alt"></i></a>';
                                            echo '<a class="btn btn-outline-danger btn-delete" href="javascript:void(0)" onclick="trashContact('.$deleteParam.');" datatip="Remove" flow="left"><i class="ti-trash"></i></a>';
                                        echo '</td>
                                    </tr>'; $i++;
                            endforeach;
                        else:
                            echo '<tr><td colspan="11" style="text-align:center;">No Data Found</td></tr>';
                        endif;
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div> 
<script>

function storeContact(formId,fnsave,srposition=1){
	setPlaceHolder();
	if(fnsave == "" || fnsave == null){fnsave="save";}
	var form = $('#'+formId)[0];
	var fd = new FormData(form);
	$.ajax({
		url: base_url + controller + '/' + fnsave,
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
			initTable(srposition); //$('#'+formId)[0].reset(); //$(".modal").modal('hide');
			toastr.success(data.message, 'Success', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
            $("#discBody").html(data.tbodyData);
            $("#id").val("");
            $("#party_id").val(data.partyId);
            $("#contact_person").val("");
            $("#contact_dsgn").val("");
            $("#contact_dept").val("");
            $("#contact_phone").val("");
            $("#contact_mobile").val("");
            $("#contact_email").val("");
           
            $("#contact_automail").val("");
            $("#contact_note").val("");
        }else{
			initTable(srposition); //$('#'+formId)[0].reset(); //$(".modal").modal('hide');
			toastr.error(data.message, 'Error', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
		}
				
	});
}
function editContact(id,party_id,name='Record'){
	var send_data = { id:id,party_id:party_id };
	$.ajax({
		url: base_url + controller + '/getContactDetailRow',
		data: send_data,
		type: "POST",
		dataType:"json",
		success:function(res)
		{
			if(res.status==0)
			{
				toastr.error(res.message, 'Sorry...!', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
			}
			else
			{
			    var data = res.result;
                $("#id").val(data.id);
                $("#party_id").val(data.party_id);
                $("#contact_person").val(data.contact_person);
                $("#contact_dsgn").val(data.contact_dsgn);
                $("#contact_dept").val(data.contact_dept);
                $("#contact_phone").val(data.contact_phone);
                $("#contact_mobile").val(data.contact_mobile);
                $("#contact_email").val(data.contact_email);
                $("#contact_type").val(data.contact_type);
                $("#contact_automail").val(data.contact_automail);
                $("#contact_note").val(data.contact_note);
                $('#contact_automail').comboSelect();
			}
		}
	});
}
function trashContact(id,party_id,name='Record'){
	var send_data = { id:id,party_id:party_id };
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
						url: base_url + controller + '/deleteContact',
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
                                $("#discBody").html(data.tbodyData);
                                $("#party_id").val(data.partyId);
                                $("#contact_person").val("");
                                $("#contact_dsgn").val("");
                                $("#contact_dept").val("");
                                $("#contact_phone").val("");
                                $("#contact_mobile").val("");
                                $("#contact_email").val("");
                                $("#contact_type").val("");
                                $("#contact_automail").val("");
                                $("#contact_note").val("");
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
}
</script>
