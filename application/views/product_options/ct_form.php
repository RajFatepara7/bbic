<form>
    <div class="col-md-12">
        <div class="row">
            <h6 style="color:#ff0000;font-size:1rem;"><i>Note : Cycle Time Per Piece</i></h6>
            <table class="table excel_table table-bordered">
                <thead class="thead-info">
                    <tr>
                        <th style="width:10%;text-align:center;">#</th>
                        <th>Process Name</th>
                        <th class="permission-modify permission-remove" style="width:20%;">Cycle Time</th>
                        <th class="permission-modify permission-remove" style="width:20%;">Load/Unload Time</th>
                        <th class="permission-modify permission-remove" style="width:20%;">Output Weight(Kg.)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!empty($processData)) :
                        $i = 1;
                        $html = "";
                        foreach ($processData as $row) :
                            $pid = (!empty($row->id)) ? $row->id : "";
                            $ct = (!empty($row->cycle_time)) ? formatSeconds($row->cycle_time,'H:i:s') : "";
							$lut = (!empty($row->load_unload_time)) ? formatSeconds($row->load_unload_time,'H:i:s') : "";
                            $fw = (!empty($row->finished_weight)) ? $row->finished_weight : "";
							
                            echo '<tr id="' . $row->id . '">
                                <td class="text-center">' . $i++ . '</td>
                                <td>' . $row->process_name . '</td>
                                <td class="text-center permission-modify permission-remove">
                                    <input type="text" name="cycle_time[]" class="form-control inputmask-his" value="' . $ct . '" />
                                    <input type="hidden" name="id[]" value="' . $pid . '" />
                                </td>
								<td class="text-center permission-modify permission-remove">
                                    <input type="text" name="load_unload_time[]" class="form-control inputmask-his" value="' . $lut . '" />
                                </td>
                                <td class="text-center permission-modify permission-remove">
                                    <input type="text" name="finished_weight[]" class="form-control floatOnly" value="' . $fw . '" />
                                </td>
                              </tr>';
                        endforeach;
                    else :
                        echo '<tr><td colspan="5" class="text-center">No Data Found.</td></tr>';
                    endif;
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</form>
