<form>
    <div class="col-md-12">
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="thead-info">
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Process</th>
                                <th>Current Stock</th>
                                <th>Qty.</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                if(!empty($storeData)):
                                    $i=1;
                                    foreach($storeData as $row):
                            ?>
                                <tr>
                                    <td><?=$i?></td>
                                    <td>
                                        <?=formatDate($row->trans_date)?>
                                    </td>
                                    <td>
                                        <?=$row->process_name?>
                                        <input type="hidden" name="id[]" value="<?=$row->id?>">
                                    </td>
                                    <td>
                                        <?=($row->qty - $row->receive_qty)?>
                                    </td>
                                    <td>
                                        <input type="text" name="qty[]" class="form-control floatOnly" value="">
                                        <div class="error qty_<?=$i?>"></div>
                                    </td>
                                </tr>
                            <?php
                                    $i++;
                                    endforeach;
                                else:
                            ?>
                            <tr>
                                <td class="text-center" colspan="5">No Data Found.</td>
                            </tr>
                            <?php
                                endif;
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</form>