<form>
    <div class="col-md-12">
        <div class="row">
            <input type="hidden" name="id" id="id" value="<?=(!empty($gateInwardData[0]->id))?$gateInwardData[0]->id:""?>">
          
            <div class="col-md-3 form-group">
                <label for="trans_date">Issue Date</label>
                <input type="date" name="trans_date" id="trans_date" class="form-control" value="<?=date("Y-m-d")?>">
            </div>
            <div class="col-md-3">
                <label for="item_type">Item Type</label>
                <select name="item_type" id="item_type" class="form-control single-select">
                    <option value="">Select Type</option>
                    <option value="2">Consumable</option>
                    <option value="3">Raw Material</option>
                </select>
            </div>
            <div class="col-md-6 form-group">
                <label for="item_id">Item</label>
                <select name="item_id" id="item_id" class="form-control single-select req">
                    <option value="">Select Item</option>
                </select>
                <div class="error item_id"></div>
            </div>
            <div class="col-md-12 form-group">
                <label for="remark">Remark</label>
                <input type="text" name="remark" id="remark" class="form-control">
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="error batch_details"></div>
            <div class="table-responsive">
                <table id="batchTable" class="table table-bordered">
                    <thead class="thead-info">
                        <tr>
                            <th>Location</th>
                            <th>Batch No</th>
                            <th>Qty</th>
                            <th>Issue Qty</th>
                        </tr>
                    </thead>
                    <tbody id="batchData">                            
                        <tr id="noData">
                            <td class="text-center" colspan="6">No data available in table</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th class="text-right" colspan="3">Total</th>
                            <th id="totalQty"></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</form>
<script>
    $(document).on('keyup change','.batchQty',function(){
        var id = $(this).data('rowid');
		var cl_stock = $(this).data('cl_stock');
		var batchQty = $(this).val();
		$(".batch_qty"+id).html("");
		
		if(parseFloat(batchQty) > parseFloat(cl_stock)){
			$(".batch_qty"+id).html("Stock not avalible.");
			$(this).val("");
		}
        var batchQtyArr = $("input[name='batch_qty[]']").map(function(){return $(this).val();}).get();
		var batchQtySum = 0;
        $.each(batchQtyArr,function(){batchQtySum += parseFloat(this) || 0;});
        $('#totalQty').html("");
		$('#totalQty').html(batchQtySum.toFixed(3));
    });
</script>
