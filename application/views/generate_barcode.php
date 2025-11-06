<form id="barcodeForm">
    <div class="col-md-12">
        <div class="row">            
            <div class="col-md-6 form-group">
                <label for="heat_no">Heat No.</label>
                <input type="text" name="heat_no" id="heat_no" class="form-control" value="">
            </div>
            <div class="col-md-6 form-group">
                <label for="part_no">Part No.</label>
                <input type="text" name="part_no" id="part_no" class="form-control" value="">
            </div>
            <div class="col-md-4 form-group">
                <button type="button" class="btn waves-effect waves-light btn-outline-secondary getBarcode btn-block" data-fn="heat_barcode">Heat</button>
            </div>
            <div class="col-md-4 form-group">
                <button type="button" class="btn waves-effect waves-light btn-outline-secondary getBarcode btn-block" data-fn="part_barcode">Part</button>
            </div>
            <div class="col-md-4 form-group">
                <button type="button" class="btn waves-effect waves-light btn-outline-secondary getBarcode btn-block" data-fn="combine_barcode">Combine</button>
            </div>
        </div>
    </div>
</form>
<script>
    $(document).ready(function(){
        $(document).on('click','.getBarcode',function(){
            var heat_no = $("#heat_no").val();
            var part_no = $("#part_no").val();
            var type = $(this).data('fn');
            var sendData = {heat_no:heat_no, part_no:part_no, type:type};

            if($(this).data('fn') == "heat_barcode"){
                if(heat_no == ""){
                    $(".heat_no").html("Heat No. is required.");
                }else{                    
                    var url =  base_url + 'dashboard/getBarcode/' + encodeURIComponent(window.btoa(JSON.stringify(sendData)));
				    window.open(url);
                }
            }else if($(this).data('fn') == "part_barcode"){
                if(part_no == ""){
                    $(".part_no").html("Part No. is required.");
                }else{                    
                    var url =  base_url + 'dashboard/getBarcode/' + encodeURIComponent(window.btoa(JSON.stringify(sendData)));
				    window.open(url);
                }
            }else if($(this).data('fn') == "combine_barcode"){
                var valid =1;
                if(heat_no == ""){
                    $(".heat_no").html("Heat No. is required.");
                    valid = 0;
                }
                if(part_no == ""){
                    $(".part_no").html("Part No. is required.");
                    valid = 0;
                }
                if(valid){       
                    var url =  base_url + 'dashboard/getBarcode/' + encodeURIComponent(window.btoa(JSON.stringify(sendData)));
				    window.open(url);
                }
            }
        });
    });
</script>