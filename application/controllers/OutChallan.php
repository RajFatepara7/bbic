<?php
class OutChallan extends MY_Controller{
    private $indexPage = "out_challan/index";
    private $formPage = "out_challan/form";
   
    public function __construct(){
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "Out Challan";
		$this->data['headData']->controller = "outChallan";
		$this->data['headData']->pageUrl = "outChallan";
	}
	
	public function index(){
        $this->data['tableHeader'] = getDispatchDtHeader($this->data['headData']->controller);
        $this->load->view($this->indexPage,$this->data);
    }

    public function getDTRows(){
        $result = $this->outChallan->getDTRows($this->input->post());
        $sendData = array();$i=1;
        foreach($result['data'] as $row):
            $row->sr_no = $i++;  
            $row->controller = $this->data['headData']->controller;
            $sendData[] = getOutChallanData($row);
        endforeach;        
        $result['data'] = $sendData;
        $this->printJson($result);
    }

    public function addChallan(){
        $this->data['challan_prefix'] = 'OCH/'.$this->shortYear.'/';
        $this->data['challan_no'] = $this->outChallan->nextTransNo(2);
        $this->data['partyData'] = $this->party->getPartyList(2);
        $this->data['itemData'] = $this->item->getItemList(4);
        $this->data['unitData'] = $this->item->itemUnits();
        $this->load->view($this->formPage,$this->data);
    }

    public function save(){
        $data = $this->input->post();
        $errorMessage = array();
        if($data['party_id'] == "")
            $errorMessage['party_id'] = "Vendor is required.";
        if(empty($data['item_name'][0]))
            $errorMessage['item_name'] = "Items is required.";

        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $masterData = [
                'id' => $data['challan_id'],
                'challan_prefix' => $data['challan_prefix'],  
                'challan_no' => $data['challan_no'],
                'challan_type' => 2,
                'challan_date' => $data['challan_date'],
                'party_id' => $data['party_id'],
                'party_name' => $data['party_name'],
                'remark' => $data['remark'],
                'created_by' => $this->session->userdata('loginId')
            ];

            $itemData = [
                'id' => $data['trans_id'],
                'item_id' => $data['item_id'],
                'item_name' => $data['item_name'],
                'qty' => $data['qty'],
                'unit_id' => $data['unit_id'],
                'is_returnable' => $data['is_returnable'],
                'item_remark' => $data['item_remark'],
                'created_by' => $this->session->userdata('loginId')
            ];

            $this->printJson($this->outChallan->save($masterData,$itemData));
        endif;
    }

    public function edit($id){
        $this->data['partyData'] = $this->party->getPartyList(2);
        $this->data['unitData'] = $this->item->itemUnits();
        $this->data['itemData'] = $this->item->getItemList(4);
        $this->data['dataRow'] = $this->outChallan->getOutChallan($id);       
        $this->load->view($this->formPage,$this->data);
    }

    public function delete(){
		$id = $this->input->post('id');
		if(empty($id)):
			$this->printJson(['status'=>0,'message'=>'Something went wrong...Please try again.']);
		else:
			$this->printJson($this->outChallan->deleteChallan($id));
		endif;
	}

    public function getReceiveItemTrans(){
        $data = $this->input->post();
        $this->printJson($this->outChallan->getReceiveItemTrans($data));
    }

    public function saveReceiveItem(){
        $data = $this->input->post(); 
        $errorMessage = array();
		if(empty($data['challan_trans_id']))
            $errorMessage['challan_trans_id'] = "Item is required.";

        if(empty($data['qty']))
            $errorMessage['qty'] = "Qty. is required.";

        if(!empty($data['qty'])):
            $inItemData = $this->outChallan->getOutChallanTransRow($data['challan_trans_id']);
            $pendingQty = $inItemData->qty - $inItemData->return_qty; 
            if($data['qty'] > $pendingQty):
                $errorMessage['qty'] = "Invalid Qty.";
            endif;
        endif;

        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $data['challan_trans_id'] = $inItemData->id;
            $data['created_by'] = $this->loginId;
            $this->printJson($this->outChallan->saveReceiveItem($data));
        endif;
    }

    public function deleteReceiveItem(){
		$id = $this->input->post('id');
		if(empty($id)):
			$this->printJson(['status'=>0,'message'=>'Something went wrong...Please try again.']);
		else:
			$this->printJson($this->outChallan->deleteReceiveItem($id));
		endif;
	}

    public function outChallan_pdf($outChallan_id){
		$this->data['challanData'] =  $this->outChallan->getOutChallan($outChallan_id);
		$companyData = $this->outChallan->getCompanyInfo();

		$logo=base_url('assets/images/logo.png');
		$letter_head=base_url('assets/images/letterhead-top.png');

		$pdfData = $this->load->view('out_challan/print_challan',$this->data,true);

		$htmlHeader = '<img src="'.$letter_head.'" class="img">
						<table>
							<tr>
								<th style="width:35%;letter-spacing:2px;" class="text-left fs-14">'.$companyData->company_gst_no.'</th>
								<th style="width:30%;letter-spacing:2px;" class="text-center fs-17">OUT CHALLAN</th>
								<th style="width:35%;letter-spacing:2px;" class="text-right"></th>
							</tr>
						</table>';

        // print_r($pdfData);exit;
		$mpdf = new \Mpdf\Mpdf();
		$filePath = realpath(APPPATH . '../assets/uploads/outChallan/');
		$pdfFileName = $filePath.'/outChallan' .$outChallan_id. '.pdf';
		$stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
		$mpdf->WriteHTML($stylesheet,1);
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->SetWatermarkImage($logo,0.03,array(120,45));
		$mpdf->showWatermarkImage = true;
		$mpdf->SetProtection(array('print'));		
		$mpdf->SetHTMLHeader($htmlHeader);
		$mpdf->AddPage('P','','','','',5,5,32,30,5,5,'','','','','','','','','','A5-P');
		$mpdf->WriteHTML($pdfData);
		$mpdf->Output($pdfFileName,'I');
	}
}
?>