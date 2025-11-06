<!-- ============================================================== -->
<!-- Header -->
<!-- ============================================================== -->
    <?php $this->load->view('includes/header'); ?>
    <link href="<?=base_url()?>assets/libs/chartist/dist/chartist.min.css" rel="stylesheet">
    <link href="<?=base_url()?>assets/js/pages/chartist/chartist-init.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="<?=base_url()?>assets/extra-libs/c3/c3.min.css">
<!-- ============================================================== -->
<!-- End Header  -->
<!-- ============================================================== -->
<!-- ============================================================== -->
<!-- Page wrapper  -->
<!-- ============================================================== -->
<div class="page-wrapper">
    <!-- ============================================================== -->
    <!-- End Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- Container fluid  -->
    <!-- ============================================================== -->
    <div class="container-fluid">
		<div class="row">
			<div class="col-lg-8 DP d-none">
				<div class="card">
					<div class="card-header bg-dark-blue text-white">
						<div class="card-title">
							<h4 class="card-title">Due Purchase <span class="badge badge-warning font-bold float-right">Total Due : <?= count($poData) ?></span></h4>
                        </div>
                    </div>
					<div class="scrollable" style="height:350px;">
						<table class="table email-table no-wrap table-hover v-middle">
							<?php
							    if(!empty($poData)){
									foreach($poData as $row){
										$pendingQty= floatVal($row->qty - $row->rec_qty);
										$workDone = round((($pendingQty * 100)/$row->qty),2);
										$highlight = ($workDone > 50) ? 'bg-peach' : 'bg-light-blue';
										?>
										
                                            <tr class="unread">
                                                <th class="text-center <?=$highlight?>" rowspan="2"><?= $workDone ?>%<br><small><?=formatDate($row->delivery_date,'d M Y')?></small></th>
                                                <td class="user-name">
                                                    <h6 class="m-b-0"><?= $row->po_prefix.$row->po_no.' ['.$row->party_name.']'?></h6>
                                                </td>
                                                <td class="max-texts"><span class="label label-info m-r-10" style="min-width:80px;">OQ : <?= floatVal($row->qty) ?></span></td> 
                                                <td class="max-texts"><span class="label label-success m-r-10" style="min-width:80px;">RQ : <?=floatVal($row->rec_qty) ?></span></td>
                                                <td class="max-texts"><span class="label label-danger m-r-10" style="min-width:80px;">PQ : <?= $pendingQty ?></span></td>
                                            </tr>
                                            <tr class="unread">
                                                <td colspan="4" style="border-top:0px;"><small><?=$row->item_name?></small></td> 
                                            </tr>
										<?php
									}
							    }
							?>
                        </table>
					</div>
				</div>
            </div>
            <div class="col-lg-4 TBL d-none">
				<div class="card">
				    <div class="card-header bg-dark-blue text-white">
						<div class="card-title">
							<h4 class="card-title">List of today's birthday</h4>
                        </div>
                    </div>
                    <div class="card-body" style="padding:0.4rem;<?=((!empty($todayBirthdayList)) ? 'background: #171618;' : '')?>">
                        <div class="sales_track scrollable" style="height:330px;">
                            <?php
                                if(!empty($todayBirthdayList)):
                                    foreach($todayBirthdayList as $row):
                            ?>
                                        <div class="col-md-12 row m-b-2 bd_div" style="margin:0.25rem 0.05rem;padding:0.5rem;width: 99%;">
                                            <span class="border-span"> </span>
                                        	<span class="border-span"> </span>
                                        	<span class="border-span"> </span>
                                        	<span class="border-span"> </span>
                                            <div class="col-md-3 text-center">
                                                <img src="<?=base_url()?>assets/images/bday.png" style="width:80%;">
                                            </div>
                                            <div class="col-md-9">
                                                <h5 class="fs-15 lightning_text"><?=$row->emp_name?></h5>
                                                <small><?=$row->emp_dsg?> (<?=$row->dept_name?>)</small>
                                            </div>
                                        </div>
                            <?php
                                    endforeach;
                                else:
                            ?>
                                <div class="text-center">
                                    <img src="<?=base_url()?>assets/images/nbd.png" style="width:75%;">
                                </div>
                            <?php    
                                endif;
                            ?>
						</div>
                    </div>
				</div>
            </div>
            <div class="col-lg-8 JBT d-none">
                <div class="card">
                    <div class="card-header bg-dark-blue" style="padding: 0.35rem 0.5rem;">
                        <div class="row card-title">
                            <div class="col-lg-12">
                                <div class="input-group">
                                    <select name="id" id="id" class="form-control single-select"
                                            style="width:85%;">
                                        <option value="">Select Job Card</option>
                                        <?php
                                        foreach ($jobList as $row):
                                            echo "<option value='" . $row->id . "' >" . $row->job_number . " [" . $row->item_code . " | " . $row->item_name . "]</option>";
                                        endforeach;
                                        ?>
                                    </select>
                                    <button class="btn btn-warning trackJobCard" type="button" style="width:15%;">Go!
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body" style="padding:1rem;">
                        <div class="sales_track scrollable text-center" style="height:300px;display:none;">
                            <h5 class="text-primary">Track Job Card</h5>
                            <h5 class="card-subtitle">Here you will get process wise production status</h5>
                            <img src="<?= base_url() ?>assets\images\background\track_bg1.jpg" style="width:90%;">
                        </div>
                        <div class="sales_track scrollable" id="trackData" style="height:350px;">
                            <div style="text-align:center;"><img src="<?= base_url('assets/images/track_order.png') ?>" style="height:280px;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 AST d-none">
                <div class="card">
                    <div class="card-header bg-dark-blue text-white">
						<div class="card-title">
							<h4 class="card-title">Attendance Summary</h4>
                        </div>
                    </div>
                    <div class="card-body1 analytics-info">
                        <input type="hidden" id="current_date" value="<?= date('Y-m-d') ?>">
                        <div id="attSummaryChart" style="height:390px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- Trade history / Exchange -->
    <!-- ============================================================== -->
</div>
<!-- ============================================================== -->
<!-- End Container fluid  -->
<!-- ============================================================== -->
<!-- ============================================================== -->
<!-- footer -->
<!-- ============================================================== -->
<?php $this->load->view('includes/footer'); ?>

<script src="<?=base_url()?>assets/js/pages/c3-chart/bar-pie/c3-stacked-column.js"></script>
<script src="<?=base_url()?>assets/js/pages/dashboards/dashboard3.js"></script>
<script src="<?php echo base_url();?>assets/libs/echarts/dist/echarts-en.min.js"></script>
<!-- ============================================================== -->
<!-- End footer -->
<!-- ============================================================== -->
        
<script>
$(document).ready(function(){
	var wp = '<?=(!empty($widgetPermission) ? $widgetPermission->widget_class : '')?>';
	var wpArr = wp.split(',');
	$.each(wpArr , function(index, val) {
	    $('.'+val).removeClass('d-none');
	    $('.'+val).addClass('d-block');
    });
    
    $(document).on('click','.trackJobCard',function(){
        var id = $('#id').val();
        $.ajax({
            url:base_url + controller + '/trackJobCardById',
            type:'post',
            data:{id:id},
            dataType:'json',
            global:false,
            success:function(data)
            {
                $('#trackData').html(data.html)
            }
        });
    });

    var currentDate = $('#current_date').val();
    $.ajax({
        type: "POST",
        url: base_url + controller + '/showChartBaseOnCDate',
        data: {currentDate : currentDate},
        dataType:"json",
    }).done(function(response){
        
        var basicpieChart = echarts.init(document.getElementById('attSummaryChart'));
        var option = {
            tooltip: {
                trigger: 'item',
                formatter: "{a} <br/>{b}: {c} ({d}%)"
            },
            legend: {
                orient: 'horizontal',
                x: 'center',
                data: ['Present', 'Late', 'Absent', 'OnLeave']
            },
            color: ['#0f9d58', '#ffbb00', '#2f82fc', '#fd3550'],
            calculable: true,
            series: [{
                name: 'Attendance',
                type: 'pie',
                radius: '70%',
                center: ['50%', '57.5%'],
                data: [
                    {value: response.present, name: 'Present'},
                    {value: response.late, name: 'Late'},
                    {value: response.absent, name: 'Absent'},
                    {value: response.onleave, name: 'On Leave'}
                ]
            }]
        };

        basicpieChart.setOption(option);
    });
});
</script>