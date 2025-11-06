<div class="row">
    <div class="col-12">
        <table class="table">
            <tr>
                <th class="text-center fs-20">
                    <?=$title?>
                </th>
            </tr>
        </table>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Payable</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $totalNetBalance = 0;
                    foreach($summaryData as $row):
                        echo '<tr>
                            <td class="text-center">'.$row['category_name'].'</td>
                            <td class="text-center">'.floatval($row['payable']).'</td>
                        </tr>';
                        $totalNetBalance += $row['payable'];
                    endforeach;
                ?>                
            </tbody>
            <tfoot>
                <tr>
                    <th>Net Total</th>
                    <th><?=floatval($totalNetBalance)?></th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>