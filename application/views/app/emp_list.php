<?php $this->load->view('app/includes/header');?>
<link rel="stylesheet" href="<?=base_url()?>/assets/qrcode/dist/css/qrcode-reader.css">
<div class="appHeader bg-primary">
	<div class="left">
		<a href="#" class="headerButton goBack text-white">
			<ion-icon name="chevron-back-outline" role="img" class="md hydrated" aria-label="chevron back outline"></ion-icon>
		</a>
	</div>
	<div class="pageTitle text-white"><?=$headData->pageTitle?></div>
	<div class="right">
		<a href="#" class="headerButton toggle-searchbox text-white">
			<ion-icon name="search-outline" role="img" class="md hydrated searchbtn" aria-label="search outline"></ion-icon>
		</a>
		<a href="#" class="headerButton "   id="openreader-single2" 
    data-qrr-target="#single2" 
    data-qrr-audio-feedback="true" style="color:white !important" aria-label="QR outline">
		<ion-icon name="scan-outline" role="img" class="md hydrated searchbtn" aria-label="search outline"></ion-icon>
		</a>
		</div>
</div>
<div id="search" class="appHeader bg-info">
	<!--<form class="search-form">-->
		<div class="form-group searchbox">
			<input type="text" class="form-control quicksearch" placeholder="Search...">
			<i class="input-icon icon ion-ios-search"></i>
			<a href="#" class="ms-1 close toggle-searchbox"><i class="icon ion-ios-close-circle text-white"></i></a>
		</div>
	<!--</form>-->
</div>



<!-- Start Main Content extra-header-active-->
<div id="appCapsule" class=" full-height">
	<div class="tab-content mb-1">
		<ul class="listview image-listview media flush no-line list-grid mb-1" data-isotope='{ "itemSelector": ".listItem" }'>
			<?php
				$listRows = '';
				$i = 1;
				if (!empty($empData)) {
					foreach ($empData as $row) {?>
						<li>
							<div class="listItem item transition "  data-category="transition">
								<div class="in ">
									<div>
										<a href="<?=base_url($headData->controller.'/empProfile/'.$row->emp_code)?>">
											<div class="text-bold-500 text-dark"><?=$row->emp_code?></div>
											<div class="text-small  text-secondary"><label class="text-bold"><?=$row->emp_name?></label> </div>
											<div class="text-small  text-secondary"><label class="text-bold">Department : </label> <?=$row->dept_name?> | <label class="text-bold">Designation : </label><?=$row->emp_designation?></div>
										</a>
									</div>
								</div>
							</div>
						</li>
					<?php
					}
				}
			?>
			
		</ul>
	</div>
</div>
<!-- End Main Content -->


<?php $this->load->view('app/includes/bottom_menu');?>
<?php $this->load->view('app/includes/sidebar');?>
<?php $this->load->view('app/includes/add_to_home');?>
<?php $this->load->view('app/includes/footer');?>
<script src="<?=base_url()?>/assets/qrcode/dist/js/qrcode-reader.min.js?v=20190604"></script>
<script>
	 
$(function(){
	// overriding path of JS script and audio 
	$.qrCodeReader.jsQRpath = "<?=base_url()?>/assets/qrcode/dist/js/jsQR/jsQR.min.js";
	$.qrCodeReader.beepPath = "<?=base_url()?>/assets/qrcode/dist/audio/beep.mp3";

	// read or follow qrcode depending on the content of the target input
	$("#openreader-single2").qrCodeReader({callback: function(code) {
	if (code) {
		window.location.href = base_url+controller+'/empProfile/'+code;
	}  
	}}).off("click.qrCodeReader").on("click", function(){
	var qrcode = $("#single2").val();
	if (qrcode) {
		window.location.href = qrcode;
	} else {
		$.qrCodeReader.instance.open.call(this);
	}
	});
});

$(document).ready(function(){
	var qsRegex;
	var isoOptions = {
		itemSelector: '.listItem',
		layoutMode: 'fitRows',
		filter: function() {return qsRegex ? $(this).text().match( qsRegex ) : true;}
	};
	// init isotope
	var $grid = $('.list-grid').isotope( isoOptions );
	var $qs = $('.quicksearch').keyup( debounce( function() {qsRegex = new RegExp( $qs.val(), 'gi' );$grid.isotope();}, 200 ) );

//$(document).on('keyup',".quicksearch",function(){console.log($(this).val());});
});

function searchItems(ele){
	console.log($(ele).val());
}

function debounce( fn, threshold ) {
  var timeout;
  threshold = threshold || 100;
  return function debounced() {
	clearTimeout( timeout );
	var args = arguments;
	var _this = this;
	function delayed() {fn.apply( _this, args );}
	timeout = setTimeout( delayed, threshold );
  };
}
</script>