<div class="modal fade panelbox panelbox-left" id="sidebarPanel" tabindex="-1" role="dialog">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-body p-0">
				<!-- profile box -->
				<div class="profileBox bg-light p-1">
					<div class="image-wrapper">
						<img src="<?= base_url(); ?>assets/app/img/users/user_default.png" alt="image" class="imaged  w36">
					</div>
					<div class="in">
						<strong><?= $this->session->userdata('emp_name') ?></strong>
					</div>
					<a href="#" class="btn btn-link btn-icon sidebar-close" data-bs-dismiss="modal">
						<ion-icon name="close-outline"></ion-icon>
					</a>
				</div>
				<ul class="listview flush transparent no-line image-listview">
					<li>
						<a href="<?= base_url('app/dashboard'); ?>" class="item">
							<div class="icon-box bg-primary"><ion-icon name="pie-chart-outline"></ion-icon></div>
							<div class="in">Dashboard</div>
						</a>
					</li>
					
					<li>
						<?php if(!in_array($this->userRole,[8,-1])){ ?>
							<a href="<?=base_url('app/employee/monthlyAttendanceSummary');?>" class="item <?=(($this->data['headData']->controller == 'app/employee') && $this->data['bottomMenuName'] == 'monthlyAttendanceSummary')?'active':''?>">
								<div class="icon-box bg-primary"><ion-icon name="people-circle-outline"></ion-icon></div>
								<div class="in">Attendace Summary</div>
							</a>
						<?php } ?>
					</li>
					<li>
						<a href="<?=base_url('app/leaveRequest/index');?>" class="item">
							<div class="icon-box bg-primary"><ion-icon name="card-outline"></ion-icon></div>
							<div class="in">Leave Request</div>
						</a>
					</li>
					<li>
						<a href="<?=base_url('app/leaveApprove/index');?>" class="item">
							<div class="icon-box bg-primary"><ion-icon name="checkbox-outline"></ion-icon></div>
							<div class="in">Leave Approve</div>
						</a>
					</li>
				</ul>
			</div>
		</div>
	</div>
</div>