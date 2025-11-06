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
		<div class="form-group searchbox">
			<input type="text" class="form-control quicksearch" placeholder="Search...">
			<i class="input-icon icon ion-ios-search"></i>
			<a href="#" class="ms-1 close toggle-searchbox"><i class="icon ion-ios-close-circle text-white"></i></a>
		</div>
</div>

<div class="extraHeader pe-0 ps-0">
	<ul class="nav nav-tabs lined" role="tablist">
	
		<li class="nav-item"> <a class="nav-link  <?=empty($status) ? 'active' : ''?>"  href="<?=base_url($headData->controller . "/index/0")?>" role="tab">Pending</a> </li>
		<li class="nav-item"> <a class="nav-link <?=(!empty($status) && $status == 1) ? 'active' : ''?>"  href="<?=base_url($headData->controller . "/index/1/")?>" role="tab">Final</a> </li>
		<li class="nav-item"> <a class="nav-link <?=(!empty($status) && $status == 2) ? 'active' : ''?>"  href="<?=base_url($headData->controller . "/index/2/")?>" role="tab">Approved</a> </li>
		<li class="nav-item"> <a class="nav-link <?=(!empty($status) && $status == 3) ? 'active' : ''?>"  href="<?=base_url($headData->controller . "/index/3/")?>" role="tab">Rejected</a> </li>
	</ul>
</div>

<!-- Start Main Content -->
<div id="appCapsule" class="extra-header-active full-height">
	<div class="tab-content mb-1">
		<ul class="listview image-listview media flush no-line list-grid mb-1" data-isotope='{ "itemSelector": ".listItem" }'>
			<?php
				$listRows = '';
				$i = 1;
				if (!empty($leaveAppData)) {
					foreach ($leaveAppData as $row) {
						$approveButton = "";
						$start_date = date('d-m-Y',strtotime($row->start_date));
						$end_date = date('d-m-Y',strtotime($row->end_date));
						$total_days = $row->total_days.' Days';
						
						if(!empty($row->type_leave) && $row->type_leave == 'SL'){
							$start_date = date('d-m-Y H:i',strtotime($row->start_date));
							$end_date = date('d-m-Y H:i',strtotime($row->end_date));
							$hours = intval($row->total_days/60);
							$mins = intval($row->total_days%60);
							$total_days = sprintf('%02d',$hours).':'.sprintf('%02d',$mins).' Hours';
						}
						
                        ?>
						<li>
							<div class="listItem item transition" data-category="transition">
								<div class="in ">
									<div>
										<div class="text-small text-secondary "><label class="text-bold">#</label> <?=$row->emp_code?> </div>
										<div class="text-small text-secondary "> <?=$row->emp_name?> </div>
										<div class="text-small  text-secondary \"><label class="text-bold">Type : </label> <?=$row->leave_type?> </div>
										<div class="text-small  text-secondary \"><label class="text-bold">Leave Days : </label> <?=$total_days?></div>
										<div class="text-small  text-secondary \"><label class="text-bold">Duration : </label> <?=$start_date?>  <label class="text-bold"> To </label>  <?=$end_date?> </div>
										<div class="text-small  text-secondary \"> <?=$row->leave_reason?></div>
										
									</div>
									<div class="text-end">
										<?php
										    if($row->approval_type == 1){
												if($row->approve_status == 0 AND (in_array($this->loginId,explode(',',$row->pla_id))))
												{
													$approveButton .= ' <a class="dropdown-item leaveAction" href="'.base_url($headData->controller.'/addLeaveApprove/'.$row->id).'">
																	<ion-icon name="document-outline" role="img" class="md hydrated" aria-label="pencil outline">
																	</ion-icon>Leave Action 
																</a>';
												}
												else{
													if($row->approve_status == 1 AND (in_array($this->loginId,explode(',',$row->fla_id))))
													{
														$approveButton .= ' <a class="dropdown-item leaveAction" href="'.base_url($headData->controller.'/addLeaveApprove/'.$row->id).'">
																	<ion-icon name="document-outline" role="img" class="md hydrated" aria-label="pencil outline">
																	</ion-icon>Leave Action 
																</a>';
													}
												}
											}
											
											else{
												if($row->approve_status == 0 AND (in_array($this->loginId,explode(',',$row->pla_id))))
												{
													$approveButton .= ' <a class="dropdown-item leaveAction" href="'.base_url($headData->controller.'/addLeaveApprove/'.$row->id).'"  >
																	<ion-icon name="document-outline" role="img" class="md hydrated" aria-label="pencil outline">
																	</ion-icon>Leave Action  
																</a>';
												}
												if($row->approve_status == 1 AND (in_array($this->loginId,explode(',',$row->fla_id))))
												{
													$approveButton .= ' <a class="dropdown-item leaveAction" href="'.base_url($headData->controller.'/addLeaveApprove/'.$row->id).'">
																	<ion-icon name="document-outline" role="img" class="md hydrated" aria-label="pencil outline">
																	</ion-icon>Leave Action 
																</a>';
												}
											}
										?>
										<div class="card-button dropdown">
											<button type="button" class="btn btn-link btn-icon" data-bs-toggle="dropdown" aria-expanded="false">
												<ion-icon name="ellipsis-horizontal" role="img" class="md hydrated" aria-label="ellipsis horizontal"></ion-icon>
											</button>
											<div class="dropdown-menu dropdown-menu-end" style="">
                                            <?= $approveButton?>
											</div>
										</div>
									</div>
								</div>
							</div>
						</li>
					<?php
					}
				}
			?>
			
		</ul>
	</div>
</div>

<!-- End Main Content -->

<?php $this->load->view('app/includes/bottom_menu');?>
<?php $this->load->view('app/includes/sidebar');?>
<?php $this->load->view('app/includes/add_to_home');?>
<?php $this->load->view('app/includes/footer');?>

<script>
$(document).ready(function(){
	var qsRegex;
	var isoOptions = {
		itemSelector: '.listItem',
		layoutMode: 'fitRows',
		filter: function() {return qsRegex ? $(this).text().match( qsRegex ) : true;}
	};
	// init isotope
	var $grid = $('.list-grid').isotope( isoOptions );
	var $qs = $('.quicksearch').keyup( debounce( function() {qsRegex = new RegExp( $qs.val(), 'gi' );$grid.isotope();}, 200 ) );

//$(document).on('keyup',".quicksearch",function(){console.log($(this).val());
});


function searchItems(ele){
	console.log($(ele).val());
}

function debounce( fn, threshold ) {
  var timeout;
  threshold = threshold || 100;
  return function debounced() {
	clearTimeout( timeout );
	var args = arguments;
	var _this = this;
	function delayed() {fn.apply( _this, args );}
	timeout = setTimeout( delayed, threshold );
  };
}

</script>