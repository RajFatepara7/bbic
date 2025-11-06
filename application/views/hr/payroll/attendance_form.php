<form>
    <div class="col-md-12">
        <div class="row">
            <div class="col-md-4 form-group">
                <label for="month">Month</label>
                <div class="input-group">
                    <select name="month" id="month" class="form-control single-select req" style="width:70%;">
                        <option value="">Select Month</option>
                        <?php
                            foreach($monthList as $row):
                                echo '<option value="'.$row.'">'.date("F-Y",strtotime($row)).'</option>';
                            endforeach;
                        ?>
                    </select>
                    <button type="button" class="btn btn-success waves-effect waves-light loadAttendanceData">Load</button>
                </div>
                <div class="error month"></div>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table id="manualAttendance" class="table table-bordered">
                        <thead class="thead-info">
                            <tr>
                                <th>Emp Code</th>
                                <th>Emp Name</th>
                                <th>Department</th>
                                <th>Designation</th>
                                <th>Present Days</th>
                            </tr>
                        </thead>
                        <tbody id="attendanceData">
                            <tr><td colspan="5" class="text-center">No data available in table</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</form>
<script>
$(document).ready(function(){    
    //attendanceDataTable("manualAttendance");

    $(document).on('click','.loadAttendanceData',function(){
        var month = $("#manualAttendance #month :selected").val();
        $(".month").html("");
        if(month == ""){
            $(".month").html("Please select month.");
        }else{
            $.ajax({
                url:base_url + controller + '/getManualAttendanceHtml',
                type: 'post',
                data : {month:month, attendance_type:0},
                dataType:'json',
                success:function(data){
                    //$('#manualAttendance').DataTable().clear().destroy();
                    $("#attendanceData").html("");
                    $("#attendanceData").html(data.tbody);    
                    //attendanceDataTable("manualAttendance");
                }
            });
        }
    });
});

function attendanceDataTable(tableId){
	var table = $('#'+tableId).DataTable( {
		lengthChange: false,
		responsive: true,
		'stateSave':false,
		retrieve: true,
		paging: false,
		//buttons: [ {text: 'PDF',action: function ( e, dt, node, config ) {exportData('pdf');}}, {text: 'Excel 1',action: function ( e, dt, node, config ) {exportData('excel');}},{text: 'Excel 2',action: function ( e, dt, node, config ) {exportData('excel2');}}]
	});
	table.buttons().container().appendTo( '#'+tableId+'_wrapper .col-md-6:eq(0)' );
	return table;
};
</script>