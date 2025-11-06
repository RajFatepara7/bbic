<div class="appBottomMenu">
	<a href="<?=base_url('app/dashboard');?>" class="item <?=($this->data['headData']->controller == 'app/dashboard')?'active':''?>">
		<div class="col">
			<ion-icon name="pie-chart-outline"></ion-icon>
			<strong>Dashboard </strong>
		</div>
	</a>
	<?php
	if(in_array($this->userRole,[8,-1])){
		?>
		<!-- <a href="<?=base_url('app/employee');?>" class="item <?=(($this->data['headData']->controller == 'app/employee') && $this->data['bottomMenuName'] == 'employee')?'active':''?>">
			<div class="col">
				<ion-icon name="people-circle-outline"></ion-icon>			
				<strong>Canteen</strong>
			</div>
		</a> -->
		<?php
	}else{
		?>
		<a href="<?=base_url('app/employee/monthlyAttendanceSummary');?>" class="item <?=(($this->data['headData']->controller == 'app/employee') && $this->data['bottomMenuName'] == 'monthlyAttendanceSummary')?'active':''?>">
			<div class="col">
				<ion-icon name="calendar"></ion-icon>			
				<strong>Attendace Summary</strong>
			</div>
		</a>
		<?php
	}
	?>
		<a href="<?=base_url('app/leaveRequest/index');?>" class="item <?=(($this->data['headData']->controller == 'app/leaveRequest/index') && $this->data['bottomMenuName'] == 'leaveRequest')?'active':''?>">
			<div class="col">
				<ion-icon name="card-outline"></ion-icon>			
				<strong>Leave Request</strong>
			</div>
		</a>
		<a href="<?=base_url('app/leaveApprove/index');?>" class="item <?=(($this->data['headData']->controller == 'app/leaveApprove/index') && $this->data['bottomMenuName'] == 'leaveApprove')?'active':''?>">
			<div class="col">
				<ion-icon name="checkbox-outline"></ion-icon>			
				<strong>Leave Approve</strong>
			</div>
		</a>
</div>