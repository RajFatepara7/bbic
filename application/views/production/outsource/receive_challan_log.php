
<div class="col-md-12">
    <div class="row">
        <div class="table-responsive">
            <table id='outwardTransTable' class="table table-bordered table-striped fs-12">
                <thead class="thead-info">
                    <tr>
                        <th style="width:30px;">#</th>
                        <th>Date</th>
                        <th>In Challan No</th>
                        <th>Out Qty.</th>
                        <th>Rej. Qty.</th>
                        <th>RW Qty.</th>
                        <th>Hold Qty.</th>
                        <th>Without Process Qty.</th>
                        <th>Remark</th>
                        <th style="width:100px;">Action</th>
                    </tr>
                </thead>
                <tbody id="outwardTransData">
                    <?php
                        $html = "";
                        $i = 1;
                        if (!empty($outwardTrans)) :
                            
                            echo $outwardTrans;
                        else :
                    ?>
                        <td colspan="<?= $clsp ?>" class="text-center">No Data Found.</td>
                    <?php
                        endif;
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>