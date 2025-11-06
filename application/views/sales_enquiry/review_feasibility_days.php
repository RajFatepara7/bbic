<form>
    <div class="col-md-12">
        <div class="row">
            <input type="hidden" name="id" value="<?=(!empty($dataRow->id))?$dataRow->id:""; ?>" />
            <div class="col-md-12 form-group">
                
                <table class="table">
                    <tr>
                        <th style="width:50%">Feasibility Days</th>
                        <td>: <?=(!empty($dataRow->feasible))?$dataRow->feasible:"";?></td>
                    </tr>
                    <tr>
                        <th>Quotation Days</th>
                        <td> : <?=(!empty($dataRow->quote_days))?$dataRow->quote_days:"";?></td>
                    </tr> 
                    <tr>
                        <th>RFQ Days</th>
                        <td> : <?=(!empty($dataRow->rfq_days))?$dataRow->rfq_days:"";?></td>
                    </tr>
                
                    <tr>
                        <th>Updated By</th>
                        <td>: <?=(!empty($dataRow->feasibility_by_name))?$dataRow->feasibility_by_name:""?></td>
                    </tr>
                    <tr>
                        <th>Updated Date </th>
                        <td>: <?=(!empty($dataRow->feasibility_at))?date("d-m-Y H:i:s",strtotime($dataRow->feasibility_at)):""?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</form>