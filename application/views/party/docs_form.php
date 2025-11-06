<form id="docsDetail" enctype="multpart/form-data">
    <div class="col-md-12">
        <div class="row">
            <input type="hidden" name="id" id="id" value="<?=(!empty($dataRow->id))?$dataRow->id:""; ?>" />
            <input type="hidden" name="party_id" id="party_id" value="<?=(!empty($dataRow->party_id))?$dataRow->party_id:$party_id; ?>" />
            <table id="disctbl" class="table table-bordered align-items-center">
                <thead class="thead-info">
                    <tr class="text-center">
                        <th style="width:5%;">#</th>
                        <th>Document Name</th>
                        <th>Ex.Date</th>
                        <th>Upload</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="docsBody">
                    <?php
						$htmlTable='';
                        if (!empty($partyDocs)) :
                            $i=1;
                            foreach ($partyDocs as $row) :
								$htmlTable .= '<tr><td>'.$i.'</td><td>'.$row->title.'</td>';
								if(!empty($row->pdocs_id)):
									$deleteParam = $row->pdocs_id.','.$row->id.",'Party Docs'";
									$htmlTable .= '<td class"form control">
											<input type="date" class="form-control" name="date_'.$row->id.'" id="doc_'.$row->id.'" value="'.$row->expiry_date.'">
										</td>
										<td class="text-center" id="upload_'.$row->pdocs_id.'">
											'.((!empty($row->docs_path))?'<a href="'.base_url('assets/uploads/party/party_docs/'.$row->docs_path).'" class="btn btn-sm btn-outline-info" target="_blank"><i class="fa fa-download"></i> Download</a>':"") .'
											
											<input type="hidden" name="doc_'.$row->id.'" id="doc_'.$row->id.'" value="1">
										</td>
										<td class="text-center" id="delete_'.$row->pdocs_id.'">
											<a class="btn btn-sm btn-outline-danger btn-delete" href="javascript:void(0)" onclick="trashDocs('.$deleteParam.');" datatip="Remove" flow="down"><i class="ti-trash"></i></a>
										</td>';
								else:
									$htmlTable .= '<td class"form control">
												<input type="date" class="form-control" name="date_'.$row->id.'" id="doc_'.$row->id.'" value="">
											</td>                            
											<td colspan="2">
												<input type="file" name="doc_'.$row->id.'" id="doc_'.$row->id.'">
											</td>
										</tr>'; 
								endif;
                                $i++;
                            endforeach;
                        else:                  
                            $htmlTable .= '<tr>
                                <td colspan="4" style="text-align:center;">No Data Found</td>
                            </tr>';
                        endif;
						echo $htmlTable;
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</form>

<script>
function trashDocs(id,row_id,name='Record'){
	var send_data = { id:id };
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
						url: base_url + controller + '/deleteDocs',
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
                                $('#upload_'+id).html('<input type="file" name="doc_'+row_id+'" id="doc_'+row_id+'">');
                                $('#delete_'+id).html('');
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
