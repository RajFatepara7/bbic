<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

/* get Pagewise Table Header */
function getQualityDtHeader($page){
    
    /* Gauge Header */
    $masterGaugeSelect = '<input type="checkbox" id="masterGaugeSelect" class="filled-in chk-col-success BulkGaugeChallan" value=""><label for="masterGaugeSelect">ALL</label>';
    
    $data['gaugesChk'][] = ["name"=>"Action","style"=>"width:5%;"];
	$data['gaugesChk'][] = ["name"=>"#","style"=>"width:5%;"];
    $data['gaugesChk'][] = ["name"=>$masterGaugeSelect,"style"=>"width:10%;","textAlign"=>"center","orderable"=>"false"];
	$data['gaugesChk'][] = ["name"=>"Code"];
    $data['gaugesChk'][] = ["name"=>"Description"];
    $data['gaugesChk'][] = ["name"=>"Make"];
    $data['gaugesChk'][] = ["name"=>"Required"];
    $data['gaugesChk'][] = ["name"=>"Frequency<br>(Months)"];
    $data['gaugesChk'][] = ["name"=>"Location"];
	$data['gaugesChk'][] = ["name"=>"Cal Date","style"=>"width:80px;"];
	$data['gaugesChk'][] = ["name"=>"Due Date","style"=>"width:80px;"];
	$data['gaugesChk'][] = ["name"=>"Plan Date","style"=>"width:80px;"];
	$data['gaugesChk'][] = ["name"=>"Inward Date","style"=>"width:80px;"];
	
	/* Gauge Header Without Checkbox*/
    $data['gauges'][] = ["name"=>"Action","style"=>"width:5%;"];
	$data['gauges'][] = ["name"=>"#","style"=>"width:5%;"];
	$data['gauges'][] = ["name"=>"Code"];
    $data['gauges'][] = ["name"=>"Description"];
    $data['gauges'][] = ["name"=>"Make"];
    $data['gauges'][] = ["name"=>"Required"];
    $data['gauges'][] = ["name"=>"Frequency<br>(Months)"];
    $data['gauges'][] = ["name"=>"Location"];
	$data['gauges'][] = ["name"=>"Cal Date","style"=>"width:80px;"];
	$data['gauges'][] = ["name"=>"Due Date","style"=>"width:80px;"];
	$data['gauges'][] = ["name"=>"Plan Date","style"=>"width:80px;"];
	$data['gauges'][] = ["name"=>"Inward Date","style"=>"width:80px;"];
	
	/* Gauge Header Rejected*/
    $data['gaugesRej'][] = ["name"=>"Action","style"=>"width:5%;"];
	$data['gaugesRej'][] = ["name"=>"#","style"=>"width:5%;"];
	$data['gaugesRej'][] = ["name"=>"Code"];
    $data['gaugesRej'][] = ["name"=>"Description"];
    $data['gaugesRej'][] = ["name"=>"Make"];
    $data['gaugesRej'][] = ["name"=>"Required"];
    $data['gaugesRej'][] = ["name"=>"Frequency<br>(Months)"];
    $data['gaugesRej'][] = ["name"=>"Location"];
	$data['gaugesRej'][] = ["name"=>"Reject Date"];
	$data['gaugesRej'][] = ["name"=>"Reject Reason"];

    /* Instrument Header */
    $masterInstSelect = '<input type="checkbox" id="masterInstSelect" class="filled-in chk-col-success BulkInstChallan" value=""><label for="masterInstSelect">ALL</label>';
    
    $data['instrumentChk'][] = ["name"=>"Action","style"=>"width:5%;"];
	$data['instrumentChk'][] = ["name"=>"#","style"=>"width:5%;"];
    $data['instrumentChk'][] = ["name"=>$masterInstSelect,"style"=>"width:10%;","textAlign"=>"center","orderable"=>"false"];
	$data['instrumentChk'][] = ["name"=>"Code"];
    $data['instrumentChk'][] = ["name"=>"Description"];
    $data['instrumentChk'][] = ["name"=>"Make"];
    $data['instrumentChk'][] = ["name"=>"Required"];
    $data['instrumentChk'][] = ["name"=>"Frequency<br>(Months)"];
    $data['instrumentChk'][] = ["name"=>"Location"];
	$data['instrumentChk'][] = ["name"=>"Cal Date","style"=>"width:80px;"];
	$data['instrumentChk'][] = ["name"=>"Due Date","style"=>"width:80px;"];
	$data['instrumentChk'][] = ["name"=>"Plan Date","style"=>"width:80px;"];
	$data['instrumentChk'][] = ["name"=>"Inward Date","style"=>"width:80px;"];
	
	/* Instrument Header Without Checkbox*/
	$data['instrument'][] = ["name"=>"Action","style"=>"width:5%;"];
	$data['instrument'][] = ["name"=>"#","style"=>"width:5%;"];
	$data['instrument'][] = ["name"=>"Code"];
    $data['instrument'][] = ["name"=>"Description"];
    $data['instrument'][] = ["name"=>"Make"];
    $data['instrument'][] = ["name"=>"Required"];
    $data['instrument'][] = ["name"=>"Frequency<br>(Months)"];
    $data['instrument'][] = ["name"=>"Location"];
	$data['instrument'][] = ["name"=>"Cal Date","style"=>"width:80px;"];
	$data['instrument'][] = ["name"=>"Due Date","style"=>"width:80px;"];
	$data['instrument'][] = ["name"=>"Plan Date","style"=>"width:80px;"];
	$data['instrument'][] = ["name"=>"Inward Date","style"=>"width:80px;"];
	
	/* Instrument Header Rejected */
    $data['instrumentRej'][] = ["name"=>"Action","style"=>"width:5%;"];
	$data['instrumentRej'][] = ["name"=>"#","style"=>"width:5%;"];
	$data['instrumentRej'][] = ["name"=>"Code"];
    $data['instrumentRej'][] = ["name"=>"Description"];
    $data['instrumentRej'][] = ["name"=>"Make"];
    $data['instrumentRej'][] = ["name"=>"Required"];
    $data['instrumentRej'][] = ["name"=>"Frequency<br>(Months)"];
    $data['instrumentRej'][] = ["name"=>"Location"];
	$data['instrumentRej'][] = ["name"=>"Reject Date"];
	$data['instrumentRej'][] = ["name"=>"Reject Reason"];

    /*FIR  Header */
    $data['firInward'][] = ["name"=>"Action","style"=>"width:5%;"];
    $data['firInward'][] = ["name" => "#", "style" => "width:4%;", "textAlign" => "center" , "srnoPosition" => 0];
    $data['firInward'][] = ["name" => "Date", "textAlign" => "center"];
    $data['firInward'][] = ["name" => "Job No", "textAlign" => "center"];
    $data['firInward'][] = ["name" => "Die Number", "textAlign" => "center"];
    $data['firInward'][] = ["name" => "Part", "textAlign" => "center"];
    $data['firInward'][] = ["name" => "Process", "textAlign" => "center"];
    $data['firInward'][] = ["name" => "Vendor", "textAlign" => "center"];
    $data['firInward'][] = ["name" => "Qty", "textAlign" => "center"];
    $data['firInward'][] = ["name" => "Accepted Qty", "textAlign" => "center"];
    $data['firInward'][] = ["name" => "Unaccepted Qty", "textAlign" => "center"];

    /*Pending FIR Header */
    $data['pendingFir'][] = ["name"=>"Action","style"=>"width:5%;"];
    $data['pendingFir'][] = ["name" => "#", "style" => "width:4%;", "textAlign" => "center" , "srnoPosition" => 0];
    $data['pendingFir'][] = ["name" => "Job No", "textAlign" => "center"];
    $data['pendingFir'][] = ["name" => "Die Number", "textAlign" => "center"];
    $data['pendingFir'][] = ["name" => "Part", "textAlign" => "center"];
    $data['pendingFir'][] = ["name" => "Process", "textAlign" => "center"];
    $data['pendingFir'][] = ["name" => "Vendor", "textAlign" => "center"];
    $data['pendingFir'][] = ["name" => "Qty", "textAlign" => "center"];
    $data['pendingFir'][] = ["name" => "WIP", "textAlign" => "center"];
    $data['pendingFir'][] = ["name" => "Pending Qty", "textAlign" => "center"];

    
    /*Pending FIR Header */
    $data['fir'][] = ["name"=>"Action","style"=>"width:5%;"];
    $data['fir'][] = ["name" => "#", "style" => "width:4%;", "textAlign" => "center" , "srnoPosition" => 0];
    $data['fir'][] = ["name" => "Date", "textAlign" => "center"];
    $data['fir'][] = ["name" => "FIR No", "textAlign" => "center"];
    $data['fir'][] = ["name" => "FG Batch No", "textAlign" => "center"];
    $data['fir'][] = ["name" => "Job No", "textAlign" => "center"];
    $data['fir'][] = ["name" => "Die Number", "textAlign" => "center"];
    $data['fir'][] = ["name" => "Part", "textAlign" => "center"];
    $data['fir'][] = ["name" => "Qty", "textAlign" => "center"];

    /* Purchase Material Inspection Header */
    $data['materialInspection'][] = ["name"=>"Action","style"=>"width:5%;"];
	$data['materialInspection'][] = ["name"=>"#","style"=>"width:5%;"];
	$data['materialInspection'][] = ["name"=>"Inv No."];
    $data['materialInspection'][] = ["name"=>"Inv Date"];
    $data['materialInspection'][] = ["name"=>"Item Name"];
    $data['materialInspection'][] = ["name"=>"Received Qty"];
    $data['materialInspection'][] = ["name"=>"Status"];

    /* Assign Inspector Header */
    $data['assignInspector'][] = ["name"=>"Action","style"=>"width:5%;"];
    $data['assignInspector'][] = ["name"=>"#","style"=>"width:5%;"];
    $data['assignInspector'][] = ["name"=>"Req. Date"];
    $data['assignInspector'][] = ["name"=>"Job Card No."];
    $data['assignInspector'][] = ["name"=>"Product Name"];
    $data['assignInspector'][] = ["name"=>"Process Name"];    
    $data['assignInspector'][] = ["name"=>"Machine No."];
    $data['assignInspector'][] = ["name"=>"Setter Name"];
    $data['assignInspector'][] = ["name"=>"Inspector Name"];
    $data['assignInspector'][] = ["name"=>"Status"];
    $data['assignInspector'][] = ["name"=>"Note"];

    /* Setup Inspection Header */
    $data['setupInspection'][] = ["name"=>"Action","style"=>"width:5%;"];
    $data['setupInspection'][] = ["name"=>"#","style"=>"width:5%;","textAlign"=>"center"];
    $data['setupInspection'][] = ["name"=>"Req. Date"];
    $data['setupInspection'][] = ["name"=>"Status"];
    $data['setupInspection'][] = ["name"=>"Setup Type"];
    $data['setupInspection'][] = ["name"=>"Setter Name"];
    $data['setupInspection'][] = ["name"=>"Setter Note"];
    $data['setupInspection'][] = ["name"=>"Job No"];
    $data['setupInspection'][] = ["name"=>"Part Name"];
    $data['setupInspection'][] = ["name"=>"Process Name"];
    $data['setupInspection'][] = ["name"=>"Machine"];
    $data['setupInspection'][] = ["name"=>"Inspector Name"];
    $data['setupInspection'][] = ["name"=>"Start Date"];
    $data['setupInspection'][] = ["name"=>"End Date"];
    $data['setupInspection'][] = ["name"=>"Duration"];
    $data['setupInspection'][] = ["name"=>"Remark"];
    $data['setupInspection'][] = ["name"=>"Attachment","textAlign"=>"center"];

    /* In Challan Header */
    $data['qcChallan'][] = ["name"=>"Action","style"=>"width:5%;"];
    $data['qcChallan'][] = ["name"=>"#","style"=>"width:5%;"];
    $data['qcChallan'][] = ["name"=>"Ch. No."];
    $data['qcChallan'][] = ["name"=>"Ch. Date"];
    $data['qcChallan'][] = ["name"=>"Ch. Type"];
    $data['qcChallan'][] = ["name"=>"Issue From"];
    $data['qcChallan'][] = ["name"=>"Issue To"];
    $data['qcChallan'][] = ["name"=>"Code"];
    $data['qcChallan'][] = ["name"=>"Description"];
    $data['qcChallan'][] = ["name"=>"Remark"];

    /* Pre Dispatch Inspect Header */
    $data['preDispatchInspect'][] = ["name"=>"Action","style"=>"width:5%;"];
    $data['preDispatchInspect'][] = ["name"=>"#","style"=>"width:5%;","textAlign"=>"center"];
    $data['preDispatchInspect'][] = ["name"=>"Part Code"];
    $data['preDispatchInspect'][] = ["name"=>"Param. Count"];
    
    /* RM Inspection Data */
	$data['inspectionParam'][] = ["name"=>"#","style"=>"width:5%;","srnoPosition"=>0];
	$data['inspectionParam'][] = ["name"=>"Part Name"];
	$data['inspectionParam'][] = ["name"=>"Action","style"=>"width:10%;","textAlign"=>"center"];

    /* Gate Receipt RM for Pending GI Tbale Header */
    $data['gateReceipt'][] = ["name"=>"Action","style"=>"width:5%;"];
    $data['gateReceipt'][] = ["name" => "#", "style" => "width:4%;", "textAlign" => "center" , "srnoPosition" => 0];
    $data['gateReceipt'][] = ["name" => "GI No.", "textAlign" => "center"];
    $data['gateReceipt'][] = ["name" => "GI Date", "textAlign" => "center"];
    $data['gateReceipt'][] = ["name" => "Supplier", "textAlign" => "center"];
    $data['gateReceipt'][] = ["name" => "Die Number", "textAlign" => "center"];    
    $data['gateReceipt'][] = ["name" => "Item Name", "textAlign" => "center"];    
    $data['gateReceipt'][] = ["name" => "Batch/Serial No", "textAlign" => "center"];
    $data['gateReceipt'][] = ["name" => "Heat No", "textAlign" => "center"];
    $data['gateReceipt'][] = ["name" => "Mill Heat No", "textAlign" => "center"];
    $data['gateReceipt'][] = ["name" => "Forging Tracebility", "textAlign" => "center"];
    $data['gateReceipt'][] = ["name" => "Heat Tracebility", "textAlign" => "center"];
    $data['gateReceipt'][] = ["name" => "Batch Qty", "textAlign" => "center"];

    /* Gate Receipt Other for Pending GI Tbale Header */
    $data['gateReceiptOther'][] = ["name"=>"Action","style"=>"width:5%;"];
    $data['gateReceiptOther'][] = ["name" => "#", "style" => "width:4%;", "textAlign" => "center" , "srnoPosition" => 0];
    $data['gateReceiptOther'][] = ["name" => "GI No.", "textAlign" => "center"];
    $data['gateReceiptOther'][] = ["name" => "GI Date", "textAlign" => "center"];
    $data['gateReceiptOther'][] = ["name" => "Supplier", "textAlign" => "center"];
    $data['gateReceiptOther'][] = ["name" => "Item Name", "textAlign" => "center"];    
    $data['gateReceiptOther'][] = ["name" => "Qty", "textAlign" => "center"];
    
    /* Control Plan Data */
	$data['controlPlan'][] = ["name"=>"#","style"=>"width:5%;","srnoPosition"=>0];
	$data['controlPlan'][] = ["name"=>"Die No"];
	$data['controlPlan'][] = ["name"=>"Part Name"];
	$data['controlPlan'][] = ["name"=>"PFC","textAlign"=>"center"];
	$data['controlPlan'][] = ["name"=>"Control Plan","textAlign"=>"center"];
	$data['controlPlan'][] = ["name"=>"Action","style"=>"width:10%;","textAlign"=>"center"];
	

	/* Reaction Plan Data */
    $data['reactionPlan'][] = ["name"=>"Action","style"=>"width:5%;"];
	$data['reactionPlan'][] = ["name"=>"#","style"=>"width:5%;"];
	$data['reactionPlan'][] = ["name"=>"Title"];
	$data['reactionPlan'][] = ["name"=>"Action","textAlign"=>"center"];

    /* Reaction Plan Data */
    $data['indexDescription'][] = ["name"=>"Action","style"=>"width:5%;"];
    $data['indexDescription'][] = ["name"=>"#","style"=>"width:5%;"];
    $data['indexDescription'][] = ["name"=>"Title"];
	$data['indexDescription'][] = ["name"=>"Description","textAlign"=>"center"];

    /* Sampling Plan Data */
    $data['samplingPlan'][] = ["name"=>"Action","style"=>"width:5%;"];
    $data['samplingPlan'][] = ["name"=>"#","style"=>"width:5%;"];
    $data['samplingPlan'][] = ["name"=>"Title"];
    $data['samplingPlan'][] = ["name"=>"Control Method","textAlign"=>"center"];
   
    
    /* PFC Header */
    $data['pfc'][] = ["name"=>"Action","style"=>"width:5%;"];
    $data['pfc'][] = ["name" => "#", "style" => "width:4%;", "textAlign" => "center" , "srnoPosition" => 0];
    $data['pfc'][] = ["name" => "PFC Number", "textAlign" => "center"];
    $data['pfc'][] = ["name" => "Item Name", "textAlign" => "center"];
    $data['pfc'][] = ["name" => "Revision No.", "textAlign" => "center"];
    $data['pfc'][] = ["name" => "Date", "textAlign" => "center"];
    $data['pfc'][] = ["name" => "Core Team", "textAlign" => "center"];
    $data['pfc'][] = ["name" => "Jig Fixture No", "textAlign" => "center"];
    
    /* Fmea Header */
    $data['fmea'][] = ["name"=>"Action","style"=>"width:5%;"];
    $data['fmea'][] = ["name" => "#", "style" => "width:4%;", "textAlign" => "center" , "srnoPosition" => 0];
    $data['fmea'][] = ["name" => "FMEA Number", "textAlign" => "center"];
    $data['fmea'][] = ["name" => "PFC Operation", "textAlign" => "center"];
    $data['fmea'][] = ["name" => "Revision No.", "textAlign" => "center"];
    $data['fmea'][] = ["name" => "Date", "textAlign" => "center"];
    $data['fmea'][] = ["name" => "Cust. Rev. No.", "textAlign" => "center"];

    /* FMEA Diamention Header */
    $data['fmeaDiamention'][] = ["name"=>"Action","style"=>"width:5%;"];
    $data['fmeaDiamention'][] = ["name" => "#", "style" => "width:4%;", "textAlign" => "center" , "srnoPosition" => 0];
    $data['fmeaDiamention'][] = ["name" => "Parameter", "textAlign" => "center"];
    $data['fmeaDiamention'][] = ["name" => "Dimension", "textAlign" => "center"];
    $data['fmeaDiamention'][] = ["name" => "Class", "textAlign" => "center"];

    /* PFC Operation Plan Data */
	$data['pfcOperation'][] = ["name"=>"#","style"=>"width:5%;","srnoPosition"=>0];
	$data['pfcOperation'][] = ["name"=>"Process No."];
	$data['pfcOperation'][] = ["name"=>"Parameter"];
	$data['pfcOperation'][] = ["name"=>"Rev No."];
	$data['pfcOperation'][] = ["name"=>"Rev Date"];
	$data['pfcOperation'][] = ["name"=>"Action","style"=>"width:10%;","textAlign"=>"center"];

    /* FMEA Failure Mode Header */
    $data['fmeaFail'][] = ["name"=>"Action","style"=>"width:5%;"];
    $data['fmeaFail'][] = ["name" => "#", "style" => "width:4%;", "textAlign" => "center" , "srnoPosition" => 0];
    $data['fmeaFail'][] = ["name" => "Failure Mode	", "textAlign" => "center"];
    $data['fmeaFail'][] = ["name" => "Customer", "textAlign" => "center"];
    $data['fmeaFail'][] = ["name" => "Manufacturer", "textAlign" => "center"];
    $data['fmeaFail'][] = ["name" => "Customer Sev", "textAlign" => "center"];
    $data['fmeaFail'][] = ["name" => "Manufacturer Sev", "textAlign" => "center"];
    $data['fmeaFail'][] = ["name" => "Sev", "textAlign" => "center"];
    $data['fmeaFail'][] = ["name" => "Detection", "textAlign" => "center"];
    $data['fmeaFail'][] = ["name" => "Detec", "textAlign" => "center"];
    
    /* CP Operation Header */
    $data['cp'][] = ["name"=>"Action","style"=>"width:5%;"];
    $data['cp'][] = ["name" => "#", "style" => "width:4%;", "textAlign" => "center" , "srnoPosition" => 0];
    $data['cp'][] = ["name" => "CP Number", "textAlign" => "center"];
    $data['cp'][] = ["name" => "Operation", "textAlign" => "center"];
    $data['cp'][] = ["name" => "Revision No.", "textAlign" => "center"];
    $data['cp'][] = ["name" => "Date", "textAlign" => "center"];
    $data['cp'][] = ["name" => "Cust. Rev. No.", "textAlign" => "center"];

  
    /* Control Method Header */
    $data['controlMethod'][] = ["name"=>"Action","style"=>"width:5%;"];
    $data['controlMethod'][] = ["name"=>"#","style"=>"width:5%;"];
    $data['controlMethod'][] = ["name"=>"Control Method"];
    $data['controlMethod'][] = ["name"=>"Alias"];
   
    /* CP Diamention Header */
    $data['cpDiamention'][] = ["name" => "#", "style" => "width:4%;", "textAlign" => "center" , "srnoPosition" => 0];
    $data['cpDiamention'][] = ["name" => "Parameter", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "Diamention", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "IIR Measur.Tech", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "IIR Size", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "IIR Freq", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "IIR Freq Time", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "IIR Freq Text", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "OPR Measur.Tech", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "OPR Size", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "OPR Freq", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "OPR Freq Time", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "OPR Freq Text", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "IPR Measur.Tech", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "IPR Size", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "IPR Freq", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "IPR Freq Time", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "IPR Freq Text", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "SAR Measur.Tech", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "SAR Size", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "SAR Freq", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "SAR Freq Time", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "SAR Freq Text", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "SPC Measur.Tech", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "SPC Size", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "SPC Freq", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "SPC Freq Time", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "SPC Freq Text", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "FIR Measur.Tech", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "FIR Size", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "FIR Freq", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "FIR Freq Time", "textAlign" => "center"];
    $data['cpDiamention'][] = ["name" => "FIR Freq Text", "textAlign" => "center"];

    /** PDI Report */
    $data['pdi'][] = ["name" => "Action", "style" => "width:5%;", "textAlign" => "center", "srnoPosition" => ''];
    $data['pdi'][] = ["name"=>"#","style"=>"width:4%;","textAlign"=>"center"];
    $data['pdi'][] = ["name"=>"Date","textAlign"=>"center"];
    $data['pdi'][] = ["name"=>"PDI No","textAlign"=>"center"];
    $data['pdi'][] = ["name"=>"Die Number","textAlign"=>"center"];
    $data['pdi'][] = ["name"=>"Item","textAlign"=>"center"];
    $data['pdi'][] = ["name"=>"Qty","textAlign"=>"center"];
    $data['pdi'][] = ["name"=>"PDI By","textAlign"=>"center"];

    /*RQC  Header */
    $data['inwardRqc'][] = ["name"=>"Action","style"=>"width:5%;"];
    $data['inwardRqc'][] = ["name" => "#", "style" => "width:4%;", "textAlign" => "center" , "srnoPosition" => 0];
    $data['inwardRqc'][] = ["name" => "Job No", "textAlign" => "center"];
    $data['inwardRqc'][] = ["name" => "Die Number", "textAlign" => "center"];
    $data['inwardRqc'][] = ["name" => "Part", "textAlign" => "center"];
    $data['inwardRqc'][] = ["name" => "Process", "textAlign" => "center"];
    $data['inwardRqc'][] = ["name" => "Qty", "textAlign" => "center"];
    $data['inwardRqc'][] = ["name" => "Accepted Qty", "textAlign" => "center"];
    $data['inwardRqc'][] = ["name" => "Unaccepted Qty", "textAlign" => "center"];

    /*Pending RQC Header */
    $data['rqc'][] = ["name"=>"Action","style"=>"width:5%;"];
    $data['rqc'][] = ["name" => "#", "style" => "width:4%;", "textAlign" => "center" , "srnoPosition" => 0];
    $data['rqc'][] = ["name" => "Date", "textAlign" => "center"];
    $data['rqc'][] = ["name" => "Job No", "textAlign" => "center"];
    $data['rqc'][] = ["name" => "Die Number", "textAlign" => "center"];
    $data['rqc'][] = ["name" => "Part", "textAlign" => "center"];
    $data['rqc'][] = ["name" => "Qty", "textAlign" => "center"];

    /* Material Grade For MQS header */
    $data['mqsParam'][] = ["name"=>"Action","style"=>"width:5%;"];
    $data['mqsParam'][] = ["name"=>"#","style"=>"width:5%;"]; 
    $data['mqsParam'][] = ["name"=>"Material Grade"];
    $data['mqsParam'][] = ["name"=>"Standard"];
    $data['mqsParam'][] = ["name"=>"Scrap Group"];
    $data['mqsParam'][] = ["name"=>"Colour Code"];

    /* Material QC header */
    $data['materialQc'][] = ["name"=>"Action","style"=>"width:5%;"];
    $data['materialQc'][] = ["name"=>"#","style"=>"width:5%;"]; 
    $data['materialQc'][] = ["name"=>"Product Name"];
    $data['materialQc'][] = ["name"=>"Raw Material"];
    $data['materialQc'][] = ["name"=>"Total Production Qty"];
    $data['materialQc'][] = ["name"=>"Report No"];
    
    /* Calibration Item Details*/
    $data['calibrationData'][] = ["name"=>"Action","style"=>"width:5%;"];
    $data['calibrationData'][] = ["name"=>"#","style"=>"width:5%;"];
    $data['calibrationData'][] = ["name"=>"Calibration Agency"];
    $data['calibrationData'][] = ["name"=>"Calibration No."];
    $data['calibrationData'][] = ["name"=>"Certificate File"];
    $data['calibrationData'][] = ["name"=>"Remark"];
    
    /* Hardness Testing Report */
    $data['hardnessTestReport'][] = ["name"=>"Action","style"=>"width:5%;"];
    $data['hardnessTestReport'][] = ["name"=>"#","style"=>"width:5%;"];
    $data['hardnessTestReport'][] = ["name"=>"Report No."];
    $data['hardnessTestReport'][] = ["name"=>"Report Date"];
    $data['hardnessTestReport'][] = ["name"=>"Customer Name"];
    $data['hardnessTestReport'][] = ["name"=>"Product Name"];
    $data['hardnessTestReport'][] = ["name"=>"PO Qty."];
    $data['hardnessTestReport'][] = ["name"=>"Dispatch Qty."];
    
    /* Pressure Testing Report */
    $data['pressureTestReport'][] = ["name" => "Action", "style" => "width:5%;", "textAlign" => "center", "srnoPosition" => ''];
    $data['pressureTestReport'][] = ["name"=>"#","style"=>"width:4%;","textAlign"=>"center"];
    $data['pressureTestReport'][] = ["name"=>"Jobcard","textAlign"=>"center"];
    $data['pressureTestReport'][] = ["name"=>"Die Number","textAlign"=>"center"];
    $data['pressureTestReport'][] = ["name"=>"Part Name","textAlign"=>"center"];
    $data['pressureTestReport'][] = ["name"=>"Process","textAlign"=>"center"];
    $data['pressureTestReport'][] = ["name"=>"Machine","textAlign"=>"center"];
    
    /* Balancing Report */
    $data['balancingReport'][] = ["name" => "Action", "style" => "width:5%;", "textAlign" => "center", "srnoPosition" => ''];
    $data['balancingReport'][] = ["name"=>"#","style"=>"width:4%;","textAlign"=>"center"];
    $data['balancingReport'][] = ["name"=>"Jobcard","textAlign"=>"center"];
    $data['balancingReport'][] = ["name"=>"Die Number","textAlign"=>"center"];
    $data['balancingReport'][] = ["name"=>"Part Name","textAlign"=>"center"];
    $data['balancingReport'][] = ["name"=>"Process","textAlign"=>"center"];
    $data['balancingReport'][] = ["name"=>"Machine","textAlign"=>"center"];
    
    return tableHeader($data[$page]);
}

/* Gauge Data */
function getGaugeData($data){
    $deleteParam = $data->id.",'Gauge'";
    $deleteButton = '<a class="btn btn-danger btn-delete permission-remove" href="javascript:void(0)" onclick="trash('.$deleteParam.');" datatip="Remove" flow="right"><i class="ti-trash"></i></a>';

    $inward=''; $reject=''; $editButton = '';
    if(empty($data->status)){
        $inwardParam = "{'id' : ".$data->id.", 'status' : '1', 'modal_id' : 'modal-lg', 'form_id' : 'inwardGauge', 'title' : 'Inward Gauge', 'fnedit':'inwardGauge', 'fnsave' : 'save'}";
        $inward = '<a class="btn btn-success btn-edit permission-modify" href="javascript:void(0)" datatip="Inward Gauge" flow="right" onclick="inwardGauge('.$inwardParam.');"><i class="fas fa-reply" ></i></a>';
    }elseif($data->status == 1){
        $reject = '<a href="javascript:void(0)" class="btn btn-dark rejectGauge permission-modify" data-id="'.$data->id.'" data-gauge_code="'.$data->item_code.'" datatip="Reject" flow="down"><i class="ti-close" ></i></a>';
    
        $editParam = "{'id' : ".$data->id.", 'modal_id' : 'modal-lg', 'form_id' : 'editGauge', 'title' : 'Update Gauge', 'fnsave' : 'save'}";
        $editButton = '<a class="btn btn-success btn-edit permission-modify" href="javascript:void(0)" datatip="Edit" flow="right" onclick="edit('.$editParam.');"><i class="ti-pencil-alt" ></i></a>';
    }
    
    $selectBox = '<input type="checkbox" name="ref_id[]" id="ref_id_'.$data->sr_no.'" class="filled-in chk-col-success BulkGaugeChallan" value="'.$data->id.'"><label for="ref_id_'.$data->sr_no.'"></label>';
    
    $calPrintBtn = '<a class="btn btn-warning btn-edit permission-read" href="'.base_url('gauges/printCalHistoryCardData/'.$data->id).'" target="_blank" datatip="Calibration History Card" flow="down"><i class="fas fa-print" ></i></a>';
    $issuePrintBtn = '<a class="btn btn-dark btn-edit permission-read" href="'.base_url('gauges/printIssueHistoryCardData/'.$data->id).'" target="_blank" datatip="Issue History Card" flow="down"><i class="fas fa-print" ></i></a>';
    
    $itemCode = '<a href="'.base_url("instrument/calibrationData/".$data->id).'" datatip="View Details">'.$data->item_code.'</a>';
        
    $deleteButton='';
    $action = getActionButton($issuePrintBtn.$calPrintBtn.$reject.$inward.$editButton.$deleteButton);    
    
    $lcd = (!empty($data->last_cal_date)) ? date('d-m-Y',strtotime($data->last_cal_date)) : '';
    $ncd = (!empty($data->next_cal_date)) ? date('d-m-Y',strtotime($data->next_cal_date)) : '';
    $pdate = (!empty($data->next_cal_date)) ? date('d-m-Y',strtotime($data->next_cal_date. "-".($data->cal_reminder+1)." days")) : '';
    if(!empty($ncd) AND (strtotime($ncd) <= strtotime(date('d-m-Y')))){$ncd = '<strong class="text-danger">'.$ncd.'</strong>';}
	if(!empty($pdate) AND (strtotime($pdate) <= strtotime(date('d-m-Y')))){$pdate = '<strong style="color:#ffbc34;">'.$pdate.'</strong>';}
	
	if(in_array($data->status,[1,5])){
        return [$action,$data->sr_no,$selectBox,$itemCode,$data->item_name,$data->make_brand,$data->cal_required,$data->cal_freq,$data->location_name,$lcd,$ncd,$pdate,formatDate($data->created_at)];
	}elseif(in_array($data->status,[4])){
		return [$action,$data->sr_no,$itemCode,$data->item_name,$data->make_brand,$data->cal_required,$data->cal_freq,$data->location_name,formatDate($data->rejected_at,'d-m-Y h:i'),$data->reject_reason];
	}else{
        return [$action,$data->sr_no,$itemCode,$data->item_name,$data->make_brand,$data->cal_required,$data->cal_freq,$data->location_name,$lcd,$ncd,$pdate,formatDate($data->created_at)];
	}
}

/* Instrument Data */
function getInstrumentData($data){
    $deleteParam = $data->id.",'Gauge'";
    $deleteButton = '<a class="btn btn-danger btn-delete permission-remove" href="javascript:void(0)" onclick="trash('.$deleteParam.');" datatip="Remove" flow="right"><i class="ti-trash"></i></a>';

    $inward=''; $reject=''; $editButton = '';
    if(empty($data->status)){
        $inwardParam = "{'id' : ".$data->id.", 'status' : '1', 'modal_id' : 'modal-lg', 'form_id' : 'inwardGauge', 'title' : 'Inward Gauge', 'fnedit':'inwardGauge', 'fnsave' : 'save'}";
        $inward = '<a class="btn btn-success btn-edit permission-modify" href="javascript:void(0)" datatip="Inward Gauge" flow="right" onclick="inwardGauge('.$inwardParam.');"><i class="fas fa-reply" ></i></a>';
    }elseif($data->status == 1){
        $reject = '<a href="javascript:void(0)" class="btn btn-dark rejectGauge permission-modify" data-id="'.$data->id.'" data-gauge_code="'.$data->item_code.'" datatip="Reject" flow="down"><i class="ti-close" ></i></a>';
    
        $editParam = "{'id' : ".$data->id.", 'modal_id' : 'modal-lg', 'form_id' : 'editGauge', 'title' : 'Update Gauge', 'fnsave' : 'save'}";
        $editButton = '<a class="btn btn-success btn-edit permission-modify" href="javascript:void(0)" datatip="Edit" flow="right" onclick="edit('.$editParam.');"><i class="ti-pencil-alt" ></i></a>';
    }
    $selectBox = '<input type="checkbox" name="ref_id[]" id="ref_id_'.$data->sr_no.'" class="filled-in chk-col-success BulkInstChallan" value="'.$data->id.'"><label for="ref_id_'.$data->sr_no.'"></label>';
    
    $calPrintBtn = '<a class="btn btn-warning btn-edit permission-read" href="'.base_url('gauges/printCalHistoryCardData/'.$data->id).'" target="_blank" datatip="Calibration History Card" flow="down"><i class="fas fa-print" ></i></a>';
    $issuePrintBtn = '<a class="btn btn-dark btn-edit permission-read" href="'.base_url('gauges/printIssueHistoryCardData/'.$data->id).'" target="_blank" datatip="Issue History Card" flow="down"><i class="fas fa-print" ></i></a>';
     
    $deleteButton='';
    $action = getActionButton($issuePrintBtn.$calPrintBtn.$reject.$inward.$editButton.$deleteButton);    
    
    $lcd = (!empty($data->last_cal_date)) ? date('d-m-Y',strtotime($data->last_cal_date)) : '';
    $ncd = (!empty($data->next_cal_date)) ? date('d-m-Y',strtotime($data->next_cal_date. "-1 days")) : '';
    $pdate = (!empty($data->next_cal_date)) ? date('d-m-Y',strtotime($data->next_cal_date. "-".($data->cal_reminder+1)." days")) : '';
    if(!empty($ncd) AND (strtotime($ncd) <= strtotime(date('d-m-Y')))){$ncd = '<strong class="text-danger">'.$ncd.'</strong>';}
	if(!empty($pdate) AND (strtotime($pdate) <= strtotime(date('d-m-Y')))){$pdate = '<strong style="color:#ffbc34;">'.$pdate.'</strong>';}
	
    $itemCode = '<a href="'.base_url("instrument/calibrationData/".$data->id).'" datatip="View Details">'.$data->item_code.'</a>';

	if(in_array($data->status,[1,5])){	
        return [$action,$data->sr_no,$selectBox,$itemCode,$data->item_name,$data->make_brand,$data->cal_required,$data->cal_freq,$data->location_name,$lcd,$ncd,$pdate,formatDate($data->created_at)];
	}elseif(in_array($data->status,[4])){
		return [$action,$data->sr_no,$itemCode,$data->item_name,$data->make_brand,$data->cal_required,$data->cal_freq,$data->location_name,formatDate($data->rejected_at,'d-m-Y h:i'),$data->reject_reason];
	}else{
	    return [$action,$data->sr_no,$itemCode,$data->item_name,$data->make_brand,$data->cal_required,$data->cal_freq,$data->location_name,$lcd,$ncd,$pdate,formatDate($data->created_at)];
	}
}

/* Gauge Data Serial Wise */
function getSerialWiseData($data){
    $calParam = "{'id' : ".$data->id.",'batch_no' : '".$data->item_code."', 'modal_id' : 'modal-lg','button' : 'close', 'form_id' : 'calibration', 'title' : 'Calibration ', 'fnedit' : 'getCalibration', 'fnsave' : 'saveCalibration'}";
    $calibrationButton = '<a class="btn btn-info btn-contact permission-modify" href="javascript:void(0)" datatip="Calibration" flow="down" onclick="editCalibration('.$calParam.');"><i class="fas fa-tachometer-alt"></i></a>';

    $lcd = (!empty($data->cal_date)) ? date('d-m-Y',strtotime($data->cal_date)) : '';
    $ncd = (!empty($data->next_cal_date)) ? date('d-m-Y',strtotime($data->next_cal_date. "-1 days")) : '';
    $pdate = (!empty($data->next_cal_date)) ? date('d-m-Y',strtotime($data->next_cal_date. "-".($data->cal_reminder+1)." days")) : '';
    if(!empty($ncd) AND (strtotime($ncd) <= strtotime(date('d-m-Y')))){$ncd = '<strong class="text-danger">'.$ncd.'</strong>';}
	if(!empty($pdate) AND (strtotime($pdate) <= strtotime(date('d-m-Y')))){$pdate = '<strong style="color:#ffbc34;">'.$pdate.'</strong>';}

    $action = getActionButton($calibrationButton);    
    return [$action,$data->sr_no,$data->item_code,$data->item_name,$data->make_brand,$data->mfg_sr,$data->cal_by,$lcd,$ncd,$pdate];
}
/*function getInstrumentData($data){
    $deleteParam = $data->id.",'Instrument'";
    $editParam = "{'id' : ".$data->id.", 'modal_id' : 'modal-lg', 'form_id' : 'editInstrument', 'title' : 'Update Instrument', 'fnsave' : 'save'}";

    $editButton = '<a class="btn btn-success btn-edit permission-modify" href="javascript:void(0)" datatip="Edit" flow="down" onclick="edit('.$editParam.');"><i class="ti-pencil-alt" ></i></a>';

    $deleteButton = '<a class="btn btn-danger btn-delete permission-remove" href="javascript:void(0)" onclick="trash('.$deleteParam.');" datatip="Remove" flow="down"><i class="ti-trash"></i></a>';

    $editButton='';$deleteButton='';
    $action = getActionButton($editButton.$deleteButton);   
    return [$action,$data->sr_no,$data->item_code,$data->item_name,$data->least_count,$data->make_brand,$data->instrument_range,$data->cal_freq];
}*/

/* FIR Header */
function getFIRInwardData($data){
    
    $acceptBtn ='' ;
    $param = "{'id' : ".$data->id.", 'modal_id' : 'modal-md', 'form_id' : 'aceptQty', 'title' : 'Accept Inspection Qty', 'fnedit' : 'acceptFIR','fnsave' : 'saveInward'}";

    $acceptBtn = '<a class="btn btn-success btn-edit permission-modify" href="javascript:void(0)" datatip="Accept Inspection" flow="down" onclick="edit('.$param.');"><i class=" fas fa-check-circle" ></i></a>';

    $action = getActionButton($acceptBtn);
    return [ $action,$data->sr_no,formatDate($data->entry_date),$data->job_number,$data->item_code,$data->full_name,$data->process_name,(!empty($data->party_name)?$data->party_name:''),floatval($data->qty),floatval(abs($data->accepted_qty)),floatval($data->qty - $data->accepted_qty)];

}

/* FIR Header */
function getPendingFirData($data){
    
    // $lotBtn = '<a href="'.base_url($data->controller.'/addFirLot/'.$data->id).'" class="btn btn-success btn-edit permission-modify" datatip="Add Report" flow="down"><i class=" fas fa-plus-circle "></i></a>';
    $param = "{'id' : ".$data->id.", 'modal_id' : 'modal-lg', 'form_id' : 'addLot', 'title' : 'Add FIR Lot', 'fnedit' : 'addFirLot','fnsave' : 'saveLot'}";

    $lotBtn = '<a class="btn btn-success btn-edit permission-modify" href="javascript:void(0)" datatip="Add Lot" flow="down" onclick="edit('.$param.');"><i class="fas fa-plus" ></i></a>';

    $action = getActionButton($lotBtn);
    return [ $action,$data->sr_no,$data->job_number,$data->item_code,$data->full_name,$data->process_name,(!empty($data->party_name)?$data->party_name:''),floatval($data->accepted_qty),floatval(abs($data->fir_qty)),floatval($data->accepted_qty-$data->fir_qty)];

}

/* FIR Header */
function getFirData($data){
    $completeBtn="";$editBtn="";$movementBtn="";$deleteBtn = "";$setupBtn="";$seqBtn="";
    $pQty = $data->qty - $data->movement_qty;
    if(empty($data->status)){
        $editBtn = '<a href="'.base_url($data->controller.'/edit/'.$data->id).'" class="btn btn-success btn-edit permission-modify" datatip="FIR Report" flow="down"><i class=" fas fa-plus-circle "></i></a>';

       
        $deleteParam = $data->id.",'FIR'";
        $deleteBtn = '<a class="btn btn-danger btn-delete " href="javascript:void(0)" onclick="trash('.$deleteParam.');" datatip="Remove" flow="down"><i class="ti-trash"></i></a>';

        $param = "{'id' : ".$data->id.", 'modal_id' : 'modal-xl', 'form_id' : 'addLot', 'title' : 'Complete', 'fnedit' : 'completeFirView','fnsave' : 'completeFir'}";
        if($data->total_ok_qty > 0){
            $completeBtn = '<a class="btn btn-success btn-edit permission-modify" href="javascript:void(0)" datatip="Complete FIR" flow="down" onclick="completeFir('.$param.');"><i class="fas fa-check-circle" ></i></a>';
        }
        // $setupParam = "{'id' : " . $data->job_approval_id . ", 'modal_id' : 'modal-lg', 'form_id' : 'setupReq', 'title' : 'Setup Request','button' : 'close','fnsave' : 'setupRequestSave'}";
        // $setupBtn= '<a class="btn btn-dark btn-edit" href="javascript:void(0)" datatip="Setup Request" flow="down" onclick="setupRequest(' . $setupParam . ');"><i class=" fas fa-paper-plane"></i></a>';

        $seqParam = "{'id' : ".$data->id.", 'modal_id' : 'modal-md', 'form_id' : 'sequence', 'title' : 'Change Sequence', 'fnedit' : 'changeDimensionSequence','button':'close'}";
        $seqBtn = '<a class="btn btn-warning btn-edit permission-modify" href="javascript:void(0)" datatip="Change Sequence" flow="down" onclick="edit('.$seqParam.');"><i class="fas fa-align-justify " ></i></a>';
        
    }else{
        if ($data->total_ok_qty  > 0 && !empty($data->out_process_id)) :
            $moveParam = "{'id' : " . $data->job_approval_id . ",'ref_id': " . $data->id . ",'p_qty': " .((!empty($pQty) && $pQty > 0 )?$pQty:0). ", 'modal_id' : 'modal-xl', 'form_id' : 'movement', 'title' : 'Move To Next Process','button':'close','fnsave' : 'saveProcessMovement', 'fnedit' : 'processMovement','btnSave':'other'}";
            $movementBtn = '<a class="btn btn-warning btn-edit" datatip="Move to Next Process" flow="down" onclick="processMovement(' . $moveParam . ');"><i class="fa fa-step-forward"></i></a>';
        endif;
        if ($data->out_process_id == 0 && $data->total_ok_qty > 0) :
            $storeLocationParam = "{'id' : " . $data->job_card_id . ",'transid' : " . $data->job_approval_id . ",'ref_batch':" . $data->id . ",'remark':'FIR' 'modal_id' : 'modal-lg', 'form_id' : 'storeLocation', 'title' : 'Store Location','button' : 'close'}";
    
            $movementBtn= '<a class="btn btn-warning btn-edit" href="javascript:void(0)" datatip="Store Location" flow="down" onclick="storeLocation(' . $storeLocationParam . ');"><i class="fas fa-paper-plane"></i></a>';

            
        endif;
    }
    $movementBtn = "";$printReadingBtn=""; $excelButton = "";
    $firReadingBtn = '<a class="btn btn-warning btn-edit" href="'.base_url($data->controller.'/addFirReading/'.$data->id).'"  datatip="Add Reading" flow="down"><i class=" fas fa-clipboard-list" ></i></a>';
    if($data->reading_status == 1){
        // $printReadingBtn = '<a class="btn btn-info btn-edit" href="'.base_url($data->controller.'/firReadingPrint/'.$data->id).'" target="_blank" datatip="Reading Print" flow="down"><i class="fas fa-print" ></i></a>';

        $pdfParam = "{'id' : ".$data->id.", 'modal_id' : 'modal-md', 'form_id' : 'printForm', 'title' : 'Print FIR', 'fnedit' : 'printForm', 'button' : 'close'}";
        $printReadingBtn = '<a class="btn btn-info btn-edit permission-modify" href="javascript:void(0)" datatip="Reading Print" flow="down" onclick="edit('.$pdfParam.');"><i class="fas fa-print"></i></a>';
    
        $excelButton = '<a href="'.base_url('fir/printExcel/'.$data->id).'" class="btn btn-success btn-edit permission-modify" datatip="Excel" flow="down" target="_blank"><i class=" fas fa-file-excel"></i></a>';
    }
    $pdfButton = '<a href="'.base_url('fir/fir_pdf/'.$data->id).'" type="button" class="btn btn-primary " datatip="Final Inspection Report Pdf" flow="down" target="_blank"><i class="fas fa-print"></i></a>';

    $approveBtn='';
    if(empty($data->approve_by)){
        $approveParam = "{'id' : ".$data->id."}";
        $approveBtn = '<a class="btn btn-success permission-write" onclick="approveFir('.$approveParam.')" href="javascript:void(0)"  datatip="Approve" flow="down"><i class="fa fa-check"></i></a>';
    }

    $action = getActionButton($approveBtn.$firReadingBtn.$printReadingBtn.$excelButton.$pdfButton.$seqBtn.$editBtn.$completeBtn.$movementBtn.$setupBtn.$deleteBtn);
    return [$action,$data->sr_no,formatDate($data->fir_date),$data->fir_number,$data->fg_batch_no,$data->job_number,$data->item_code,$data->full_name,floatval($data->qty)];

}

/* Purchase Material Inspection Table Data */
function getPurchaseMaterialInspectionData($data){
    $inspection = '<a href="javscript:voide(0);" type="button" class="btn btn-success waves-effect waves-light getInspectedMaterial permission-modify" data-grn_id="'.$data->grn_id.'" data-trans_id="'.$data->id.'" data-grn_prefix="'.$data->grn_prefix.'" data-grn_no="'.$data->grn_no.'" data-grn_date="'.date("d-m-Y",strtotime($data->grn_date)).'" data-item_name="'.$data->item_name.'" data-toggle="modal" data-target="#inspectionModel" datatip="Inspection" flow="down"><i class="fas fa-search"></i></a>';

	$action = getActionButton($inspection);
    return [$action,$data->sr_no,getPrefixNumber($data->grn_prefix,$data->grn_no),date("d-m-Y",strtotime($data->grn_date)),$data->item_name,$data->qty,$data->inspection_status];
}

/* Assign Inspector Data */
function getAssignInspectorData($data){
    $editButton = "";
    if($data->status != 3):
        $editParam = "{'id' : ".$data->id.", 'modal_id' : 'modal-md', 'form_id' : 'editAssignInspector', 'title' : 'Assign Inspector', 'fnedit' : 'assignInspector'}";

        $editButton = '<a class="btn btn-success btn-edit permission-modify" href="javascript:void(0)" datatip="Assign Inspector" flow="down" onclick="edit('.$editParam.');"><i class="ti-pencil-alt" ></i></a>';
    endif;

    $action = getActionButton($editButton);
    return [$action,$data->sr_no,date("d-m-Y",strtotime($data->request_date)),getPrefixNumber($data->job_prefix,$data->job_no),$data->item_code,$data->process_name,$data->machine_no,$data->setter_name,$data->inspector_name,$data->assign_status,$data->remark];
}

/* Setup Inspector Data */
function getSetupInspectionData($data){
    $editButton = "";$attachmentLink = "";$acceptInspection = "";

    if(!empty($data->inspection_start_date)):
        if(!empty($data->setup_end_time) && !empty($data->qci_id)):
            $editParam = "{'id' : ".$data->id.", 'modal_id' : 'modal-md', 'form_id' : 'editSetupInspection', 'title' : 'Setup Inspection', 'fnedit' : 'setupInspection'}";

            $editButton = '<a class="btn btn-success btn-edit permission-modify" href="javascript:void(0)" datatip="Setup Inspection" flow="down" onclick="edit('.$editParam.');"><i class="ti-pencil-alt" ></i></a>';
        endif;
        
        if(!empty($data->attachment)):
            $attachmentLink = '<a href="'.base_url('assets/uploads/setup_ins_report/'.$data->attachment).'" class="btn btn-outline-info waves-effect waves-light"><i class="fa fa-arrow-down"> Download</a>';
        endif;
    else:
        if(!empty($data->qci_id)):
            $acceptInspection = '<a class="btn btn-success btn-start permission-modify" href="javascript:void(0)" datatip="Accept Inspection" flow="down" onclick="acceptInspection('.$data->id.');"><i class="fas fa-check" ></i></a>';
        endif;
    endif;

    $action = getActionButton($acceptInspection.$editButton);
    return [$action,$data->sr_no,date("d-m-Y",strtotime($data->request_date)),$data->status,$data->setup_type_name,$data->setter_name,$data->setter_note,getPrefixNumber($data->job_prefix,$data->job_no),$data->item_code,$data->process_name,(!empty($data->machine_code) || !empty($data->machine_name))?'[ '.$data->machine_code.' ] '.$data->machine_name:"",$data->inspector_name,(!empty($data->inspection_start_date))?date("d-m-Y h:i:s A",strtotime($data->inspection_start_date)):"",(!empty($data->inspection_date))?date("d-m-Y h:i:s A",strtotime($data->inspection_date)):"",$data->duration,$data->qci_note,$attachmentLink];
}

/* In-Challan Data */
function getQcChallanData($data){
    $returnBtn=''; $caliBtn=''; $edit=''; $delete='';
    
    if(empty($data->trans_status)){
        if(empty($data->receive_by)){
            $edit = '<a href="'.base_url($data->controller.'/edit/'.$data->challan_id).'" class="btn btn-success btn-edit permission-modify" datatip="Edit" flow="down"><i class="fa fa-edit"></i></a>';
            $deleteParam = $data->challan_id.",'Challan'";
            $delete = '<a href="javascript:void(0)" class="btn btn-danger btn-delete permission-remove" onclick="trashQcChallan('.$deleteParam.');" datatip="Remove" flow="down"><i class="ti-trash"></i></a>';

            if($data->challan_type != 3){
                $rtnParam = "{'id' : ".$data->id.", 'modal_id' : 'modal-lg', 'button':'close', 'form_id' : 'returnChallan', 'title' : 'Return Challan', 'fnedit' : 'returnChallan'}";
                $returnBtn = '<a href="javascript:void(0)" class="btn btn-info permission-write" onclick="returnQcChallan('.$rtnParam.');" datatip="Return" flow="down"><i class="fas fa-reply"></i></a>';
            }else{
                $calParam = "{'id' : ".$data->id.", 'modal_id' : 'modal-lg','button' : 'close', 'form_id' : 'calibration', 'title' : 'Calibration ', 'fnedit' : 'getCalibration', 'fnsave' : 'saveCalibration'}";
                $caliBtn = '<a class="btn btn-info permission-write" href="javascript:void(0)" datatip="Calibration" flow="down" onclick="edit('.$calParam.');"><i class="fas fa-tachometer-alt"></i></a>';
            }
        }
    }

    $data->party_name = (!empty($data->party_name))? $data->party_name : 'IN-HOUSE';
    $data->challan_type = (($data->challan_type==1)? 'IN-House Issue' : (($data->challan_type==2) ? 'Vendor Issue':'Calibration'));
        
    $printBtn = '<a class="btn btn-info btn-edit permission-approve" href="'.base_url('qcChallan/printChallan/'.$data->challan_id).'" target="_blank" datatip="Print" flow="down"><i class="fas fa-print" ></i></a>';
    
    $action = getActionButton($printBtn.$caliBtn.$returnBtn.$edit.$delete);
    return [$action,$data->sr_no,getPrefixNumber($data->trans_prefix,$data->trans_no),formatDate($data->trans_date),$data->challan_type,$data->dept_name,$data->party_name,$data->item_code,$data->item_name,$data->item_remark];
}

/* get PreDispatch Inspect Data */
function getPreDispatchInspectData($data){
    $deleteParam = $data->id.",'PreDispatch Inspection'";
    $editButton = '<a href="'.base_url($data->controller.'/edit/'.$data->id).'" class="btn btn-success btn-edit permision-modify" datatip="Edit" flow="down"><i class="fa fa-edit"></i></a>';

    $deleteButton = '<a class="btn btn-danger btn-delete permission-remove" href="javascript:void(0)" onclick="trash('.$deleteParam.');" datatip="Remove" flow="down"><i class="ti-trash"></i></a>';

	$action = getActionButton($editButton.$deleteButton);
    return [$action,$data->sr_no,$data->item_code,$data->param_count];
}

/* RM Inspection Data */
function getInspectionParamData($data){
    $btn = '<button type="button" class="btn btn-twitter addInspectionOption permission-modify" data-id="'.$data->id.'" data-product_name="'.$data->full_name.'" data-button="both" data-modal_id="modal-md" data-function="getPreInspection" data-form_title="Product Inspection" data-srposition="0" datatip="Inspection" flow="left"><i class="fas fa-info"></i></button>';

    return [$data->sr_no,$data->full_name,$btn];
}

function getGateReceiptData($data){
    $tcBtn = '';$reportButton = '';$pdfButton='';$approveBtn='';$rejectBtn='';$completeBtn = '';$tcButton = '';$iirPrint='';
    if(!empty($data->tc_status) && $data->item_type == 3){
        $tcParam = "{'mir_trans_id' : ".$data->id.", 'modal_id' : 'modal-xl', 'form_id' : 'tcParameter', 'title' : 'TC Parameter', 'fnedit' : 'getTcInspectionParam', 'fnsave' : 'saveTcInspectionParam'}";
        $tcBtn = '<a class="btn btn-info btn-approval permission-modify" href="javascript:void(0)" datatip="TC Parameter" flow="down" onclick="tcInspe('.$tcParam.');"><i class="ti-files" ></i></a>';
    }
    
    if(empty($data->accepted_by)):
        $acceptParam = "{'id' : " . $data->id . ", 'mir_id' : " . $data->mir_id . ", 'status' : 1}";
        $approveBtn = '<a class="btn btn-success permission-write" onclick="acceptGI('.$acceptParam.')" href="javascript:void(0)"  datatip="Accept GR" flow="down"><i class="fa fa-check"></i></a>';
        
        $rejectParam = "{'id' : " . $data->id . ", 'mir_id' : " . $data->mir_id . ", 'status' : 2}";
        $rejectBtn = '<a class="btn btn-danger permission-write" onclick="acceptGI('.$rejectParam.')" href="javascript:void(0)"  datatip="Reject GI" flow="down"><i class="fa fa-times"></i></a>';
        $tcBtn = '';
    else:
        if($data->item_type == 3):
            $completeParam = "{'id' : " . $data->id . ", 'modal_id' : 'modal-lg', 'form_id' : 'materialInspection', 'title' : 'Inspection','fnedit':'materialInspection','fnsave':'saveMaterialInspection'}";
            $completeBtn = '<a class="btn btn-success btn-edit permission-modify" href="javascript:void(0)" datatip="Inspection" flow="down" onclick="edit('.$completeParam.');"><i class="fa fa-info" ></i></a>';
            
            $testReport = "{'id' : ".$data->id.", 'modal_id' : 'modal-xl', 'form_id' : 'testReport', 'title' : 'Test Report', 'fnedit' : 'getTestReport', 'fnsave' : 'updateTestReport','button':'close'}";
            $tcButton = '<a class="btn btn-primary btn-salary permission-modify" href="javascript:void(0)" datatip="Test Report" flow="down" onclick="updateTestReport('.$testReport.');"><i class="sl-icon-bag"></i></a>';
    
    
            $reportButton = '<a href="'.base_url('gateReceipt/inInspection/'.$data->id).'" type="button" class="btn btn-info " datatip="Incoming Inspection Report" flow="down"><i class="fa fa-file-alt"></i></a>'; 
            $pdfButton = '<a href="'.base_url('gateReceipt/inInspection_pdf/'.$data->id).'" type="button" class="btn btn-warning " datatip="Incoming Inspection Report Pdf" flow="down" target="_blank"><i class="fas fa-print"></i></a>';
        else:
            if(empty($data->inspection_data)):
                $completeParam = "{'id' : " . $data->id . ", 'modal_id' : 'modal-lg', 'form_id' : 'materialInspection', 'title' : 'Inspection','fnedit':'materialInspection','fnsave':'saveMaterialInspection'}";
                $completeBtn = '<a class="btn btn-success btn-edit permission-modify" href="javascript:void(0)" datatip="Inspection" flow="down" onclick="edit('.$completeParam.');"><i class="fa fa-info" ></i></a>';
            endif;
        endif;
    endif;

    $iirPrint = '<a href="'.base_url('gateReceipt/iir_print/'.$data->mir_id).'" type="button" class="btn btn-dribbble" datatip="IIR Print" flow="down" target="_blank"><i class="fas fa-print"></i></a>';
    
    if($data->trans_status == 3){$approveBtn='';$rejectBtn='';$completeBtn = '';$reportButton = '';$pdfButton='';}
    
    $action = getActionButton($completeBtn.$approveBtn.$rejectBtn.$tcBtn.$reportButton.$pdfButton.$iirPrint.$tcButton);

    return [$action,$data->sr_no,$data->trans_prefix.sprintf("%03d",$data->trans_no),formatDate($data->trans_date),$data->party_name,$data->item_code,$data->item_name,$data->heat_no,$data->mill_heat_no,$data->forging_tracebility,$data->heat_tracebility,$data->batch_no,$data->qty];
}

/* Gate Receipt Other Data */
function getGateReceiptOtherData($data){
    $approveBtn='';$rejectBtn='';$completeBtn = '';
    
    if(empty($data->accepted_by)):
        $acceptParam = "{'mir_id' : " . $data->mir_id . ", 'status' : 1}";
        $approveBtn = '<a class="btn btn-success permission-write" onclick="acceptGI('.$acceptParam.')" href="javascript:void(0)"  datatip="Accept GR" flow="down"><i class="fa fa-check"></i></a>';

        $rejectBtn = '<a class="btn btn-danger permission-write" onclick="acceptGI('.$acceptParam.')" href="javascript:void(0)"  datatip="Reject GI" flow="down"><i class="fa fa-times"></i></a>';
    else:
        if(!empty($data->item_stock_type)):
            $completeParam = "{'mir_id' : " . $data->mir_id . ", 'status' : 3}";
            $completeBtn = '<a class="btn btn-success permission-write" onclick="acceptGI('.$completeParam.')" href="javascript:void(0)"  datatip="Complete GR" flow="down"><i class="fa fa-check"></i></a>';
        else:
            $completeParam = "{'id' : " . $data->mir_id . ", 'modal_id' : 'modal-lg', 'form_id' : 'materialInspection', 'title' : 'Inspection','fnedit':'materialInspection','fnsave':'saveMaterialInspection'}";
            $completeBtn = '<a class="btn btn-success btn-edit permission-modify" href="javascript:void(0)" datatip="Inspection" flow="down" onclick="edit('.$completeParam.');"><i class="fa fa-info" ></i></a>';
        endif;
    endif;
    
    if($data->trans_status == 3){$approveBtn='';$rejectBtn='';$completeBtn = '';}
    $approveBtn='';$rejectBtn='';$completeBtn = '';
    $action = getActionButton($completeBtn.$approveBtn.$rejectBtn);

    return [$action,$data->sr_no,$data->trans_prefix.sprintf("%03d",$data->trans_no),formatDate($data->trans_date),$data->party_name,$data->item_name,$data->total_qty];
}

/* Control Plan Data */
function getControlPlanData($data){
    $btn = '<a href="'.base_url("controlPlan/pfcList/".$data->id).'" class="btn btn-twitter permission-modify mr-2" target="_blank" datatip="PFC" flow="left">PFC</a>';
    
    if(!empty($data->approved_pfc)){
        $btn .= '<a href="'.base_url("controlPlan/controlPlanList/".$data->id).'" class="btn btn-twitter permission-modify" target="_blank" datatip="Control Plan" flow="left">Control Plan</a>';
    }
    
    $pfc="";
    if(!empty($data->total_pfc)){
        $pfc='<i class="fa fa-check text-primary"></i>';
    }
    $cp="";
    if(!empty($data->total_cp)){
        $cp='<i class="fa fa-check text-primary"></i>';
    }
    return [$data->sr_no,$data->item_code,$data->item_name,$pfc,$cp,$btn];
}

/* Title Data */
function getReactionPlanData($data){ 
    $deleteParam = $data->id.",'Reaction Plan'";
    $editParam = "{'id' : ".$data->plan_no.", 'modal_id' : 'modal-lg', 'form_id' : 'addDescription','button' : 'close', 'title' : 'Update  Reaction Plan','fnedit':'editReactionPlan'}";

    $editButton = '<a class="btn btn-success btn-edit permission-modify" href="javascript:void(0)" datatip="Edit" flow="down" onclick="edit('.$editParam.');"><i class="ti-pencil-alt" ></i></a>';

    $deleteButton = '<a class="btn btn-danger btn-delete permission-remove" href="javascript:void(0)" onclick="trash('.$deleteParam.');" datatip="Remove" flow="down" ><i class="ti-trash"></i></a>';

    $viewParam = "{'id' : ".$data->plan_no.", 'modal_id' : 'modal-lg', 'form_id' : 'addDescription','button' : 'close', 'title' : 'Reaction Plan','fnedit':'getReactionPlanList'}";
    $viewBtn = '<a href="javascript:void(0)"  class="btn btn-primary  permission-read" data-id="'.$data->id.'" datatip="Reaction Plan List" flow="down" onclick="edit('.$viewParam.');"><i class="fa fa-list" ></i></a>';

    $action = getActionButton($editButton);  

    return [$action,$data->sr_no,$data->title,$viewBtn];
}

/* Description Data */
function getDescriptionData($data){ 
    $deleteParam = $data->id.",'Reaction Plan'";
    $editParam = "{'id' : ".$data->id.", 'modal_id' : 'modal-md', 'form_id' : 'editDescription', 'title' : 'Update  Reaction Plan', 'fnsave' : 'save'}";

    $editButton = '<a class="btn btn-success btn-edit permission-modify" href="javascript:void(0)" datatip="Edit" flow="down" onclick="edit('.$editParam.');"><i class="ti-pencil-alt" ></i></a>';

    $deleteButton = '<a class="btn btn-danger btn-delete permission-remove" href="javascript:void(0)" onclick="trash('.$deleteParam.');" datatip="Remove" flow="down"><i class="ti-trash"></i></a>';

    $action = getActionButton($editButton.$deleteButton);  

    return [$action,$data->sr_no,$data->title,$data->description];
}

/* Sampling Plan Data */
function getSamplingPlanData($data){ 
    $deleteParam = $data->id.",'Sampling Plan'";

    $editParam = "{'id' : '".$data->plan_no."', 'modal_id' : 'modal-lg', 'form_id' : 'addSamplingPlan', 'title' : 'Update SamplingPlan','fnedit':'editSamplePlan'}";

    $editButton = '<a class="btn btn-success btn-edit permission-modify" href="javascript:void(0)" datatip="Edit" flow="down" onclick="edit('.$editParam.');"><i class="ti-pencil-alt" ></i></a>';

    $deleteButton = '<a class="btn btn-danger btn-delete permission-remove" href="javascript:void(0)" onclick="trash('.$deleteParam.');" datatip="Remove" flow="down"><i class="ti-trash"></i></a>';

    $viewParam = "{'control_method' : '".$data->control_method."','sample_title' : '".$data->title."', 'modal_id' : 'modal-lg', 'form_id' : 'editSamplingPlan', 'title' : 'Update SamplingPlan','fnedit':'getSamplePlanList'}";

    $sampleList = '<a href="javascript:void(0)"  class="btn btn-primary  permission-read" data-id="'.$data->id.'" datatip="Item List" flow="down" onclick="viewSamplePlan('.$viewParam.');"><i class="fa fa-list" ></i></a>';
    
    $action = getActionButton($sampleList.$editButton);  

    return [$action,$data->sr_no,$data->title,$data->control_method];
}



function getPFCData($data){

    $approveBtn = "";
    $deleteParam = $data->id.",'Control Plan'";
    $editButton = '<a href="'.base_url($data->controller.'/editPfc/'.$data->id).'" class="btn btn-success btn-edit permission-modify" datatip="Edit" flow="down"><i class="fa fa-edit"></i></a>';

    $deleteButton = '<a class="btn btn-danger btn-delete permission-remove" href="javascript:void(0)" onclick="trashPfc(' . $deleteParam . ');" datatip="Remove" flow="down"><i class="ti-trash"></i></a>';

    $revisionButton = '<a href="'.base_url($data->controller.'/revisionPfc/'.$data->id).'" class="btn btn-warning btn-edit permission-modify" datatip="Revision" flow="down"><i class=" fas fa-retweet"></i></a>';
    $printBtn = '<a class="btn btn-primary" href="'.base_url('controlPlan/pfc_pdf/'.$data->id).'" target="_blank" datatip="Print PFC" flow="down"><i class="fas fa-print" ></i></a>';

    $operationParam = "{'id' : ".$data->id.", 'modal_id' : 'modal-xl', 'form_id' : 'getItemList', 'title' : 'Operation List', 'fnedit':'getOperationList','button':'close'}";

    $operationList = '<a class="btn btn-info btn-edit permission-modify" href="javascript:void(0)" datatip="Operation List" flow="down" onclick="edit('.$operationParam.');"><i class="fa fa-list" ></i></a>';
    if($data->approved_by == 0){
        $approveParam = "{'id' : " . $data->id . "}";
        $approveBtn = '<a class="btn btn-success permission-write" onclick="approvePFC('.$approveParam.')" href="javascript:void(0)"  datatip="Approve" flow="down"><i class="fa fa-check"></i></a>';
    }
        
    $action = getActionButton($approveBtn.$printBtn.$operationList.$editButton.$deleteButton);  


    return [$action,$data->sr_no,$data->trans_number,$data->item_code.' '.$data->item_name,$data->app_rev_no,formatDate($data->app_rev_date),$data->core_team,$data->jig_fixture_no];
}

function getFMEAData($data){

    
    $editButton = '<a href="'.base_url($data->controller.'/editDiamention/'.$data->id).'" class="btn btn-success btn-edit permission-modify" datatip="Edit" flow="down"><i class="fa fa-edit"></i></a>';
    $deleteParam = $data->id.",'Control Plan'";
    $deleteButton = '<a class="btn btn-danger btn-delete permission-remove" href="javascript:void(0)" onclick="trashFMEA(' . $deleteParam . ');" datatip="Remove" flow="down"><i class="ti-trash"></i></a>';

    $printBtn = '<a class="btn btn-primary" href="'.base_url('controlPlan/fmea_pdf/'.$data->id).'" target="_blank" datatip="Print FMEA" flow="down"><i class="fas fa-print" ></i></a>';
    $action = getActionButton($printBtn.$editButton.$deleteButton); 
    $fmeaNo = '<a href="'.base_url($data->controller."/diamentionList/".$data->id).'" target="_blank">'.$data->trans_number.'</a>';
    return [$action,$data->sr_no,$fmeaNo,'['.$data->process_no.'] '.$data->parameter,$data->app_rev_no,formatDate($data->app_rev_date),$data->cust_rev_no];
}

/** Diamention Data */
function getFMEADiamentionData($data){
    $deleteParam = $data->id.",'FMEA'";

    $editButton = "";$deleteButton = '';
	$parameter = '<a href="'.base_url($data->controller."/fmeaFailView/".$data->id).'" target="_blank">'.$data->parameter.'</a>';
    $editButton = '<a href="'.base_url($data->controller.'/editFailureMode/'.$data->id).'" class="btn btn-success btn-edit permission-modify" datatip="Edit" flow="down"><i class="fa fa-edit"></i></a>';

    $char_class=''; if(!empty($data->char_class)){ $char_class='<img src="' . base_url('assets/images/symbols/'.$data->char_class.'.png') . '" style="width:15px;display:inline-block;" />'; }
    $action = getActionButton($editButton.$deleteButton);
    $diamention ='';
    if($data->requirement==1){ $diamention = $data->min_req.'/'.$data->max_req.' '.$data->other_req ; }
    if($data->requirement==2){ $diamention = $data->min_req.' '.$data->other_req ; }
    if($data->requirement==3){ $diamention = $data->max_req.' '.$data->other_req ; }
    if($data->requirement==4){ $diamention = $data->other_req ; }
    return [$action,$data->sr_no,$parameter,$diamention,$char_class];
}

/** Failure Mode Data */
function getFMEAFailData($data){

    // $deleteParam = $data->id.",'FMEA'";
    $causeParam = "{'id' : ".$data->id.", 'modal_id' : 'modal-xl', 'form_id' : 'potential_cause_form', 'title' : 'Add Potential Cause', 'fnedit':'addPotentialCause','fnsave' : 'savePotentialCause','button' : 'close'}";

    $causeBtn = "";
    $causeBtn = '<a class="btn btn-success btn-edit permission-modify" href="javascript:void(0)" datatip="Add Potential Cause" flow="down" onclick="edit('.$causeParam.');"><i class=" fas fa-plus" ></i></a>';

    // $deleteButton = '<a class="btn btn-danger btn-delete permission-remove" href="javascript:void(0)" onclick="trashFmea(' . $deleteParam . ');" datatip="Remove" flow="down"><i class="ti-trash"></i></a>';

    $action = getActionButton($causeBtn);  

    $char_class=''; if(!empty($data->class)){ $char_class='<img src="' . base_url('assets/images/symbols/'.$data->class.'.png') . '" style="width:15px;display:inline-block;" />'; }

    
    return [$action,$data->sr_no,$data->failure_mode,$data->customer,$data->manufacturer,$data->cust_sev,$data->mfg_sev,$data->sev,$data->process_detection,$data->detec];
}

/* PFC Operation Data */
function getPFCOperationData($data){
    $btn = '<a href="'.base_url("controlPlan/diamentionList/".$data->item_id."/".$data->id).'" class="btn btn-info addFmea permission-modify" target="_blank" datatip="FMEA" flow="left">Add Diamantion</a>';

    return [$data->sr_no,$data->process_no,$data->parameter,$data->app_rev_no,formatDate($data->app_rev_date),$btn];
}

/*Control Method Data */
function getControlMethodData($data){ 
    $deleteParam = $data->id.",'Control Method'";
    $editParam = "{'id' : ".$data->id.", 'modal_id' : 'modal-md', 'form_id' : 'editSamplingPlan', 'title' : 'Update SamplingPlan', 'fnsave' : 'save'}";

    $editButton = '<a class="btn btn-success btn-edit permission-modify" href="javascript:void(0)" datatip="Edit" flow="down" onclick="edit('.$editParam.');"><i class="ti-pencil-alt" ></i></a>';

    $deleteButton = '<a class="btn btn-danger btn-delete permission-remove" href="javascript:void(0)" onclick="trash('.$deleteParam.');" datatip="Remove" flow="down"><i class="ti-trash"></i></a>';

    $action = getActionButton($editButton);  

    return [$action,$data->sr_no,$data->control_method,$data->cm_alias];
}


function getCPData($data){
    $fmeaNo = '<a href="'.base_url($data->controller."/cpDiamentionList/".$data->id).'" target="_blank">'.$data->trans_number.'</a>';
    $printBtn = '<a class="btn btn-primary" href="'.base_url('controlPlan/cp_pdf/'.$data->id).'" target="_blank" datatip="Control Plan Print" flow="left"><i class="fas fa-print" ></i></a>';
    
    // $editButton = '<a href="'.base_url($data->controller.'/editCPProcessDiamention/'.$data->id).'" class="btn btn-success btn-edit permission-modify" datatip="Edit Process Dimension" flow="down"><i class="fa fa-edit"></i></a>';
    
    $editButton = '<a href="'.base_url($data->controller.'/editDiamention/'.$data->id).'" class="btn btn-success btn-edit permission-modify" datatip="Edit" flow="down"><i class="fa fa-edit"></i></a>';
    $deleteParam = $data->id.",'Control Plan'";

    $deleteParam = $data->id.",'Control Plan'";
    $deleteButton = '<a class="btn btn-danger btn-delete permission-remove" href="javascript:void(0)" onclick="trashControlPlan(' . $deleteParam . ');" datatip="Remove" flow="down"><i class="ti-trash"></i></a>';
  
    $action = getActionButton($printBtn.$editButton.$deleteButton);
    return [$action,$data->sr_no,$fmeaNo,'['.$data->process_no.'] '.$data->product_param,$data->app_rev_no,formatDate($data->app_rev_date),$data->cust_rev_no];
}

/** Diamention Data */
function getCPDiamentionData($data){
    $controlBtn = ""; $activeButton="";
    $controlParam = "{'id' : ".$data->id.", 'modal_id' : 'modal-xl', 'form_id' : 'control_plan', 'title' : 'Add Control Method', 'fnedit':'addControlMethod','fnsave' : 'saveControlMethod','button' : 'close'}";
    

    $diamention ='';
    if($data->requirement==1){ $diamention = $data->min_req.'/'.$data->max_req ; }
    if($data->requirement==2){ $diamention = $data->min_req.' '.$data->other_req ; }
    if($data->requirement==3){ $diamention = $data->max_req.' '.$data->other_req ; }
    if($data->requirement==4){ $diamention = $data->other_req ; }

    return [$data->sr_no,$data->product_param,$diamention,$data->iir_measur_tech,$data->iir_size,$data->iir_freq,$data->iir_freq_time,$data->iir_freq_text,$data->opr_measur_tech,$data->opr_size,$data->opr_freq,$data->opr_freq_time,$data->opr_freq_text,$data->ipr_measur_tech,$data->ipr_size,$data->ipr_freq,$data->ipr_freq_time,$data->ipr_freq_text,$data->sar_measur_tech,$data->sar_size,$data->sar_freq,$data->sar_freq_time,$data->sar_freq_text,$data->spc_measur_tech,$data->spc_size,$data->spc_freq,$data->spc_freq_time,$data->spc_freq_text,$data->fir_measur_tech,$data->fir_size,$data->fir_freq,$data->fir_freq_time,$data->fir_freq_text];
}

function getPDIData($data){
    $editBtn = '';$deleteBtn='';$printBtn="";$startOrder="";
    $printBtn = '<a class="btn btn-warning btn-edit permission-modify" href="'.base_url('pdi/printPDI/'.$data->id).'" target="_blank" datatip="Print" flow="down"><i class="fas fa-print" ></i></a>';
    if($data->status == 0){
        $startOrder = '<a class="btn btn-success btn-start changeStatus permission-modify" href="javascript:void(0)" datatip="Complete" flow="down" data-val="1" data-id="' . $data->id . '"><i class="fas fa-check"></i></a>';
    
        $editBtn = '<a href="'.base_url($data->controller.'/edit/'.$data->id).'" class="btn btn-success btn-edit " datatip="Edit" flow="down"><i class="fa fa-edit"></i></a>';
        $deleteParam = $data->id;
        $deleteBtn = '<a href="javascript:void(0)" class="btn btn-danger btn-delete permission-remove" onclick="trash('.$deleteParam.');" datatip="Remove" flow="down"><i class="ti-trash"></i></a>';
    }
   
    $action = getActionButton($printBtn.$startOrder.$editBtn.$deleteBtn);
    return [ $action,$data->sr_no,formatDate($data->created_at),$data->batch_no,$data->item_code,$data->full_name,floatval($data->lot_qty),$data->emp_name];
}

/* RQC Inward Header */
function getRQCInwardData($data){
    $pending_qty =floatval($data->qty - $data->total_weight);
    $acceptBtn ='' ;$title ='Accept RQC Qty [<small>Pending Qty : '.$pending_qty.'</small>]';
    $param = "{'id' : ".$data->id.",'job_card_id' : ".$data->job_card_id.",'job_approval_id' : ".$data->jobApprovalId.",'product_id' : ".$data->product_id.",'in_process_id' : ".$data->in_process_id.", 'modal_id' : 'modal-md', 'form_id' : 'aceptQty', 'title' : '".$title."', 'fnedit' : 'acceptRqc','fnsave' : 'saveInward'}";

    $acceptBtn = '<a class="btn btn-success btn-edit permission-modify" href="javascript:void(0)" datatip="Accept RQC" flow="down" onclick="acceptRQC('.$param.');"><i class=" fas fa-check-circle" ></i></a>';

    $action = getActionButton($acceptBtn);
    return [ $action,$data->sr_no,$data->job_number,$data->item_code,$data->full_name,$data->process_name,floatval($data->qty),floatval(abs($data->total_weight)),$pending_qty];

}

/* FIR Header */
function getRQCData($data){
    $completeBtn="";$editBtn="";$movementBtn="";$receiveBtn="";
    
    if(empty($data->status)){
        $editBtn = '<a href="'.base_url($data->controller.'/edit/'.$data->id).'" class="btn btn-success btn-edit permission-modify" datatip="RQC Report" flow="down"><i class=" fas fa-plus-circle "></i></a>';

        $completeBtn = '<a class="btn btn-facebook btn-edit permission-modify" href="javascript:void(0)" datatip="Complete RQC" flow="down" onclick="completeRQC('.$data->id.');"><i class="fas fa-check-circle" ></i></a>';
      
    }else{
        if ($data->ok_qty  > 0 && !empty($data->out_process_id)) :
            $pQty = $data->lot_qty - $data->movement_qty;
            $moveParam = "{'id' : " . $data->job_approval_id . ",'ref_id': " . $data->id . ",'p_qty': " .((!empty($pQty) && $pQty > 0 )?$pQty:0). ", 'modal_id' : 'modal-xl', 'form_id' : 'movement', 'title' : 'Move To Next Process','button':'close','fnsave' : 'saveProcessMovement', 'fnedit' : 'processMovement','btnSave':'other'}";
            $movementBtn = '<a class="btn btn-warning btn-edit" datatip="Move to Next Process" flow="down" onclick="processMovement(' . $moveParam . ');"><i class="fa fa-step-forward"></i></a>';
            /* Material Receive from store */
            $receiveParam = "{'job_approval_id' : " . $data->job_approval_id . ",'job_card_id':" . $data->job_card_id . ",'modal_id' : 'modal-xl', 'form_id' : 'receiveStoredMaterial', 'title' : 'Material Receive From Store','fnsave' : 'saveReceiveStoredMaterial', 'fnedit' : 'receiveStoredMaterial'}";
            $receiveBtn = '<a href="javascript:void(0)" class="btn btn-success" datatip="Material Receive From Store" flow="up" onclick="receiveStoredMaterial(' . $receiveParam . ');"> <i class="fa fa-reply" aria-hidden="true"></i> </a>';
        endif;
        if ($data->out_process_id == 0 && $data->ok_qty > 0) :
            $storeLocationParam = "{'id' : " . $data->job_card_id . ",'transid' : " . $data->job_approval_id . ",'ref_batch':" . $data->id . ",'remark':'RQC', 'modal_id' : 'modal-lg', 'form_id' : 'storeLocation', 'title' : 'Store Location','button' : 'close'}";
    
            $movementBtn= '<a class="btn btn-warning btn-edit" href="javascript:void(0)" datatip="Store Location" flow="down" onclick="storeLocation(' . $storeLocationParam . ');"><i class="fas fa-paper-plane"></i></a>';

        endif;
    }
    $pdfButton = '<a href="'.base_url('rqc/inInspection_pdf/'.$data->id).'" type="button" class="btn btn-dark " datatip="Incoming Inspection Report Pdf" flow="down" target="_blank"><i class="fas fa-print"></i></a>';

    $action = getActionButton($pdfButton.$editBtn.$completeBtn.$movementBtn.$receiveBtn);
    return [$action,$data->sr_no,formatDate($data->trans_date),$data->job_number,$data->item_code,$data->full_name,floatval($data->lot_qty)];

}

/* Material Grade Table Data */
function getMaterialDataForMqs($data){

    $insParam = "{'id' : ".$data->id.", 'modal_id' : 'modal-xl', 'form_id' : 'mqsParameter', 'title' : 'MQS Parameter', 'fnedit' : 'addMQSParameter'}";
    $insParamButton = '<a class="btn btn-info" href="javascript:void(0)" datatip="MQS Parameter" flow="down" onclick="edit('.$insParam.');"><i class="fa fa-file" ></i></a>';

	$action = getActionButton($insParamButton);
    return [$action,$data->sr_no,$data->material_grade,$data->standard,$data->group_name,$data->color_code];
}

function getMaterialQcData($data){
    $reportBtn = '<a href="'.base_url($data->controller.'/addReport/'.$data->product_id).'"  class="btn btn-success btn-edit " datatip="Add Report" flow="down"><i class="fa fa-plus"></i></a>';
	$action = getActionButton($reportBtn);
    return [$action,$data->sr_no,$data->full_name,$data->rm_code,floatval($data->total_ok_qty),$data->pdf_link];
}

function getCalibration($data){ 
    $caliParam = "{'id' : ".$data->id.",'modal_id' : 'modal-lg', 'form_id' : 'editCalibrationData', 'title' : 'Calibration', 'button' : 'both','fnedit' : 'editCalibrationData', 'fnsave' : 'saveCalibrationData'}";
    $caliBtn = '<a class="btn btn-success btn-contact permission-modify" href="javascript:void(0)" datatip="Edit" flow="down" onclick="edit('.$caliParam.');"><i class="ti-pencil-alt"></i></a>';
    $download = ((!empty($data->certificate_file))?'<a href="'.base_url('assets/uploads/gauges/'.$data->certificate_file).'" target="_blank"><i class="fa fa-download"></i></a>':'');                                
    
    $action = getActionButton($caliBtn);  
    return[$action,$data->sr_no,$data->cal_agency_name,$data->cal_certi_no,$download,$data->remark];
}

/* Hardness Test Report Table Data */
function getHardnessTestReportData($data){
    $deleteBtn='';$approveBtn='';$editBtn='';
    if(empty($data->approved_by)){
        $deleteParam = $data->id.",'Hardness Test Report'";
        $deleteBtn = '<a href="javascript:void(0)" class="btn btn-danger btn-delete permission-remove" onclick="trash('.$deleteParam.');" datatip="Remove" flow="down"><i class="ti-trash"></i></a>';

        $editBtn = '<a href="'.base_url('hardnessTestReport/edit/'.$data->id).'" class="btn btn-success btn-edit permission-modify" datatip="Edit" flow="down"><i class="ti-pencil-alt"></i></a>';

        $approveBtn = '<a class="btn btn-info permission-approve" href="javascript:void(0)" onclick="approveReport('.$data->id.');" datatip="Approve" flow="down"><i class="fa fa-check"></i></a>';
    }
    $printBtn = '<a class="btn btn-primary permission-approve" href="'.base_url('hardnessTestReport/printTestReport/'.$data->id).'" target="_blank" datatip="Print" flow="down"><i class="fas fa-print" ></i></a>';

	$action = getActionButton($approveBtn.$printBtn.$editBtn.$deleteBtn);
    return [$action,$data->sr_no,$data->report_number,formatDate($data->report_date),$data->party_name,(!empty($data->full_name)?$data->full_name:$data->item_code.' '.$data->item_name),floatval($data->po_qty),floatval($data->dispatch_qty)];
}

/* Pressure Testing Report Table Data */
function getPressureTestReportData($data){
    $reportBtn='';$approveBtn='';
    if(empty($data->is_report) || $data->is_report == 1){
        $partyId = !empty($data->party_id) ? "/".$data->party_id : "";
        $reportBtn = '<a class="btn btn-warning btn-edit" href="'.base_url('pressureTestReport/addPressureTestReport/'.$data->id.'/'.$data->product_id.$partyId).'" datatip="Add Report" flow="down"><i class=" fas fa-clipboard-list" ></i></a>';

        if($data->is_report == 1){
            $approveBtn = '<a class="btn btn-success permission-approve" href="javascript:void(0)" onclick="approveReport('.$data->id.');" datatip="Approve" flow="down"><i class="fa fa-check"></i></a>';
        }
    }

    $printBtn = '<a class="btn btn-info permission-approve" href="'.base_url('pressureTestReport/printTestReport/'.$data->id).'" target="_blank" datatip="Print" flow="down"><i class="fas fa-print" ></i></a>';

    $action = getActionButton($approveBtn.$printBtn.$reportBtn);
    return [ $action,$data->sr_no,$data->job_number,$data->item_code,(!empty($data->full_name)?$data->full_name:$data->item_code.' '.$data->item_name),$data->process_name,(!empty($data->machine_code)?'['.$data->machine_code.'] ':'').$data->machine_name];
}

/* Balancing Report Table Data */
function getBalancingReportData($data){
    $reportBtn='';$approveBtn='';
    if(empty($data->is_report) || $data->is_report == 1){
        $partyId = !empty($data->party_id) ? "/".$data->party_id : "";
        $qty = !empty($data->qty) ? "/".floatval($data->qty) : "";
        $reportBtn = '<a class="btn btn-warning btn-edit" href="'.base_url('balancingReport/addBalancingReport/'.$data->id.'/'.$data->product_id.$qty.$partyId).'" datatip="Add Report" flow="down"><i class=" fas fa-clipboard-list" ></i></a>';

        if($data->is_report == 1){
            $approveBtn = '<a class="btn btn-success permission-approve" href="javascript:void(0)" onclick="approveReport('.$data->id.');" datatip="Approve" flow="down"><i class="fa fa-check"></i></a>';
        }
    }

    $printBtn = '<a class="btn btn-info permission-approve" href="'.base_url('balancingReport/printTestReport/'.$data->id).'" target="_blank" datatip="Print" flow="down"><i class="fas fa-print" ></i></a>';

    $action = getActionButton($approveBtn.$printBtn.$reportBtn);
    return [ $action,$data->sr_no,$data->job_number,$data->item_code,(!empty($data->full_name)?$data->full_name:$data->item_code.' '.$data->item_name),$data->process_name,(!empty($data->machine_code)?'['.$data->machine_code.'] ':'').$data->machine_name];
}
?>