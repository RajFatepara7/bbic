<!-- ============================================================== -->
<!-- Header -->
<!-- ============================================================== -->
<?php $this->load->view('includes/header'); ?>
<!-- ============================================================== -->
<!-- End Header  -->
<!-- ============================================================== -->
<!-- ============================================================== -->
<!-- Page wrapper  -->
<!-- ============================================================== -->
<div class="page-wrapper" style="display: block;">
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="page-breadcrumb">
        <div class="row">
            <div class="col-5 align-self-center">
                <h4 class="page-title">Canteen</h4>
                <div class="d-flex align-items-center">

                </div>
            </div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- End Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- Container fluid  -->
    <!-- ============================================================== -->
    <div class="container-fluid">
        <!-- ============================================================== -->
        <!-- Info box -->
        <!-- ============================================================== -->
        <div class="card-group">
            <!-- Card -->
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="m-r-10">
                            <span class="btn btn-circle btn-lg btn-danger">
                                <i class="fas fa-utensils text-white"></i>
                            </span>
                        </div>
                        <div>
                            Todays's Lunch

                        </div>
                        <div class="ml-auto">
                            <h2 class="m-b-0 font-light"><?=(!empty($todayCount->lunch_count)?$todayCount->lunch_count:0)?></h2>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Card -->
            <!-- Card -->
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="m-r-10">
                            <span class="btn btn-circle btn-lg btn-info">
                                <i class="fas fa-utensils text-white"></i>
                            </span>
                        </div>
                        <div>
                            Todays's Dinner

                        </div>
                        <div class="ml-auto">
                            <h2 class="m-b-0 font-light"><?=(!empty($todayCount->dinner_count)?$todayCount->dinner_count:0)?></h2>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Card -->
            <!-- Card -->
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="m-r-10">
                            <span class="btn btn-circle btn-lg bg-success">
                                <i class="fas fa-utensils text-white"></i>
                            </span>
                        </div>
                        <div>
                            Currunt Month's Lunch

                        </div>
                        <div class="ml-auto">
                            <h2 class="m-b-0 font-light"><?=(!empty($currentMnthCount->lunch_count)?$currentMnthCount->lunch_count:0)?></h2>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Card -->
            <!-- Card -->
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="m-r-10">
                            <span class="btn btn-circle btn-lg bg-warning">
                                <i class="fas fa-utensils text-white"></i>
                            </span>
                        </div>
                        <div>
                            Currunt Month's Dinner

                        </div>
                        <div class="ml-auto">
                            <h2 class="m-b-0 font-light"><?=(!empty($currentMnthCount->dinner_count)?$currentMnthCount->dinner_count:0)?></h2>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Card -->
            <!-- Column -->
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body analytics-info">
                        <h4 class="card-title">Monthly Lunch/Dinner </h4>
                        <div id="meal-status" style="height:400px;"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <!-- title -->
                        <div class="d-md-flex align-items-center  m-b-10">
                            <div>
                                <h4 class="card-title">Canteen Appointment</h4>
                            </div>
                        </div>
                        <div class="tab-content" id="pills-tabContent" style="height:350px;">
                            <div class="tab-pane fade show active" id="test4" role="tabpanel" aria-labelledby="pills-home-tab">
                                <form id="canteenAppointment" >
                                    <div class="form-group">
                                        <div class="input-group input-group-md">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                            </div>
                                            <input type="date" name="trans_date" id="trans_date" class="form-control req" value="<?=date("Y-m-d")?>">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="input-group input-group-md">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-utensils"></i></span>
                                            </div>
                                            <select class="form-control req" id="trans_type" name="trans_type" style="width:89.5%;border-radius:0px !important">
                                                <option value="">Select Meal Type</option>
                                                <option value="1">Lunch</option>
                                                <option value="2">Dinner</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="input-group input-group-lg">
                                            <div class="input-group-prepend" style="width:8%;">
                                                <span class="input-group-text" style="font-size:0.7rem"><i class="  fas fa-user"></i></span>
                                            </div>
                                            <select name="emp_id" id="emp_id" class="form-control single-select req" style="width:92%;">
                                                <option value="">Select Employee</option>
                                                <?php
                                                    foreach($empList as $row):
                                                        echo '<option value="'.$row->id.'">['.$row->emp_code.'] '.$row->emp_name.'</option>';
                                                    endforeach;
                                                ?>
                                            </select>
                                            <div class="error emp_id"></div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="input-group input-group-md">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-users"></i></span>
                                            </div>
                                            <input type="text" name="no_person" id="no_person" class="form-control req numericOnly" value="" placeholder="No Of visitor">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <button type="button" class="btn btn-info" datatip="Save" flow="down" onclick="saveAppointment()">Save</button>
                                    </div>
                                </form>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex no-block align-items-center m-b-10">
                            <h4 class="card-title">Todays's Appointment</h4>
                        </div>
                        <div class="table-responsive" style="height:350px;">
                            <div class="feed-widget scrollable ps-container ps-theme-default ps-active-y" style="height:450px;" data-ps-id="832a08fa-adff-eb5e-1055-45f56608de95">

                                <table id="appointTbl" class="table  table-bordered"  >
                                    <thead >
                                        <tr class="text-center">
                                            <th class="border-top-0" style="padding:10px">#</th>
                                            <th class="text-left border-top-0">Employee </th>
                                            <th class="border-top-0">No Of Guest</th>
                                            <th class="border-top-0">Meal type</th>
                                            <th  class="border-top-0">Status</th>
                                            <th  class="border-top-0">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="appointTbody">
                                        <?php
                                            if(!empty($canteenData)){
                                                echo $canteenData;
                                            }
                                        ?>
                                        </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- End Container fluid  -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    
</div>


<!-- ============================================================== -->
<?php $this->load->view('includes/footer'); ?>

<script src="<?=base_url()?>assets/libs/echarts/dist/echarts-en.min.js"></script>
<!-- ============================================================== -->
<!-- End footer -->
<!-- ============================================================== -->
        

<script>
    var canteenChart = "";
    $(document).ready(function(){
        reportTable();
        canteenChart = echarts.init(document.getElementById('meal-status'));
        var mealOption = {
            // Setup grid
            grid: { x: 40, y: 45 },

            // Add tooltip
            tooltip : { trigger: 'axis', axisPointer : { type : 'shadow' } },

            // Add legend
            legend: { data: [ 'Total Launch','Total Dinner' ] },

            // Add custom colors
            color: ['#2962FF', '#4fc3f7'],

            // Enable drag recalculate
            calculable: true,

            // Horizontal axis
            xAxis: [{ type: 'category', data: ['Jan', 'Feb', 'Mar', 'Apr','May', 'Jun', 'Jul', 'Aug','Sep','Oct','Nov','Dec'] }],

            // Vertical axis
            yAxis: [{type: 'value',}],

            // Add series
            series : [
                {
                    name:'Lunch',
                    type:'bar',
                    barWidth : 15,
                    data:[<?=!empty($chartData->jan_lunch_count)?$chartData->jan_lunch_count:0?>, 
                        <?=!empty($chartData->feb_lunch_count)?$chartData->feb_lunch_count:0?>,
                        <?=!empty($chartData->mar_lunch_count)?$chartData->mar_lunch_count:0?>,
                        <?=!empty($chartData->apr_lunch_count)?$chartData->apr_lunch_count:0?>,
                        <?=!empty($chartData->may_lunch_count)?$chartData->may_lunch_count:0?>,
                        <?=!empty($chartData->jun_lunch_count)?$chartData->jun_lunch_count:0?>,
                        <?=!empty($chartData->jul_lunch_count)?$chartData->jul_lunch_count:0?>,
                        <?=!empty($chartData->aug_lunch_count)?$chartData->aug_lunch_count:0?>,
                        <?=!empty($chartData->sep_lunch_count)?$chartData->sep_lunch_count:0?>,
                        <?=!empty($chartData->oct_lunch_count)?$chartData->oct_lunch_count:0?>,
                        <?=!empty($chartData->nov_lunch_count)?$chartData->nov_lunch_count:0?>,
                        <?=!empty($chartData->dec_lunch_count)?$chartData->dec_lunch_count:0?>
                        ],
                    // markLine : {
                    //     itemStyle:{ normal:{ lineStyle:{ type: 'dashed' } } },
                    //     data : [ [{type : 'min'}, {type : 'max'}] ]
                    // }
                },
                {
                    name:'Dinner',
                    type:'bar',
                    barWidth : 15,
                    stack: 'Total Dinner',
                    data:[
                        <?=!empty($chartData->jan_dinner_count)?$chartData->jan_dinner_count:0?>, 
                        <?=!empty($chartData->feb_dinner_count)?$chartData->feb_dinner_count:0?>,
                        <?=!empty($chartData->mar_dinner_count)?$chartData->mar_dinner_count:0?>,
                        <?=!empty($chartData->apr_dinner_count)?$chartData->apr_dinner_count:0?>,
                        <?=!empty($chartData->may_dinner_count)?$chartData->may_dinner_count:0?>,
                        <?=!empty($chartData->jun_dinner_count)?$chartData->jun_dinner_count:0?>,
                        <?=!empty($chartData->jul_dinner_count)?$chartData->jul_dinner_count:0?>,
                        <?=!empty($chartData->aug_dinner_count)?$chartData->aug_dinner_count:0?>,
                        <?=!empty($chartData->sep_dinner_count)?$chartData->sep_dinner_count:0?>,
                        <?=!empty($chartData->oct_dinner_count)?$chartData->oct_dinner_count:0?>,
                        <?=!empty($chartData->nov_dinner_count)?$chartData->nov_dinner_count:0?>,
                        <?=!empty($chartData->dec_dinner_count)?$chartData->dec_dinner_count:0?>
                    ]
                },
            ]
        };
        canteenChart.setOption(mealOption);

    });

    function saveAppointment() {
        var fd = $('#canteenAppointment')[0];
        var formData = new FormData(fd);
        $.ajax({
            url: base_url + controller + '/saveCanteenAppointment',
            data: formData,
            processData: false,
            contentType: false,
            type: "POST",
            dataType: "json",
        }).done(function (data) {
            if (data.status === 0) {
                $(".error").html("");
                $.each(data.message, function (key, value) {
                    $("." + key).html(value);
                });
            } else if (data.status == 1) {
                $('#canteenAppointment')[0].reset();$(".single-select").comboSelect();
                toastr.success(data.message, 'Success', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
                $('#appointTbl').dataTable().fnDestroy();
                $("#appointTbody").html(data.canteenData);
                reportTable();
                
            } else {
                toastr.error(data.message, 'Error', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
            }
        });
    }

    function trashAppointment(id,item_id,name='Appointment'){
        var send_data = { id:id, item_id:item_id };
        $.confirm({
            title: 'Confirm!',
            content: 'Are you sure want to cancel this '+name+'?',
            type: 'red',
            buttons: {   
                ok: {
                    text: "ok!",
                    btnClass: 'btn waves-effect waves-light btn-outline-success',
                    keys: ['enter'],
                    action: function(){
                        $.ajax({
                            url: base_url + controller + '/deleteAppointment',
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
                                    initTable(); 
                                    toastr.success(data.message, 'Success', { "showMethod": "slideDown", "hideMethod": "slideUp", "closeButton": true, positionClass: 'toastr toast-bottom-center', containerId: 'toast-bottom-center', "progressBar": true });
                                    $("#appointTbody").html(data.canteenData);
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

    function reportTable()
    {
        var reportTable = $('#appointTbl').DataTable( 
        {
            responsive: true,
            //'stateSave':true,
            "autoWidth" : false,
            order:[],
            "columnDefs": 	[
                                { type: 'natural', targets: 0 },
                                { orderable: false, targets: "_all" }, 
                                { className: "text-left", targets: [0,1] }, 
                                { className: "text-center", "targets": "_all" } 
                            ],
            pageLength:10,
            language: { search: "" },
            lengthMenu: [
                [ 10, 25, 50, 100, -1 ],[ '10 rows', '25 rows', '50 rows', '100 rows', 'Show all' ]
            ],
            dom: "<'row'<'col-sm-7'B><'col-sm-5'f>>" +"<'row'<'col-sm-12't>>" + "<'row'<'col-sm-5'i><'col-sm-7'p>>",
            buttons: [ 'pageLength', 'excel']
        });
        reportTable.buttons().container().appendTo( '#appointTbl_wrapper toolbar' );
        $('.dataTables_filter .form-control-sm').css("width","97%");
        $('.dataTables_filter .form-control-sm').attr("placeholder","Search.....");
        $('.dataTables_filter').css("text-align","left");
        $('.dataTables_filter label').css("display","block");
        $('.btn-group>.btn:first-child').css("border-top-right-radius","0");
        $('.btn-group>.btn:first-child').css("border-bottom-right-radius","0");
        return reportTable;
    }
</script>