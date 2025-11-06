<?php
class Parties extends MY_Controller
{
    private $indexPage = "party/index";
    private $partyForm = "party/form";
    private $contactForm = "party/contact_form";
    private $bankForm = "party/bank_form";
    private $addDetailForm = "party/address_detail_form";
    private $otherDetail = "party/other_detail";
    private $docsForm = "party/docs_form";
    private $leadForm = "party/lead_form";
    private $weekOff = Array(["rate"=>1,"val"=>'Sunday'],["rate"=>2,"val"=>'Monday'],["rate"=>3,"val"=>'Tuesday'],["rate"=>4,"val"=>'Wednesday'],["rate"=>5,"val"=>'Thursday'],["rate"=>6,"val"=>'Friday'],["rate"=>7,"val"=>'Saturday']);
    private $pCategory = Array(["key"=>1,"val"=>'Customer'],["key"=>2,"val"=>'Vendor'],["key"=>3,"val"=>'Supplier']);

	public function __construct(){
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "Parties";
		$this->data['headData']->controller = "parties";
		$this->data['suppliedTypes'] = Array('Goods','Services','Goods,Services');
		$this->data['vendorTypes'] = Array('Manufacture','Service');
	}
	
	public function index(){
        $this->data['headData']->pageUrl = "parties";
        $this->data['party_category'] = 1;
        $this->data['party_type'] = 1;
        $this->data['tableHeader'] = getDtHeader($this->data['headData']->controller);
        $this->load->view($this->indexPage,$this->data);
    }
	
    public function vendor(){   
        $this->data['headData']->pageUrl = "parties/vendor";     
        $this->data['party_category'] = 2;
        $this->data['tableHeader'] = getDtHeader($this->data['headData']->controller);
        $this->load->view($this->indexPage,$this->data);
    }

    public function supplier(){
        $this->data['headData']->pageUrl = "parties/supplier";
        $this->data['party_category'] = 3;
        $this->data['tableHeader'] = getDtHeader($this->data['headData']->controller);
        $this->load->view($this->indexPage,$this->data);
    }

    public function lead(){
        $this->data['headData']->pageUrl = "parties";
        $this->data['party_category'] = 1;
        $this->data['party_type'] = 2;
        $this->data['tableHeader'] = getDtHeader($this->data['headData']->controller);
        $this->load->view($this->indexPage,$this->data);
    }
    public function getDTRows($party_category,$party_type = 1){
        $result = $this->party->getDTRows($this->input->post(),$party_category,$party_type);
        $sendData = array();$i=1;$count=0;
        foreach($result['data'] as $row):          
            $row->sr_no = $i++;         
            $sendData[] = getPartyData($row);
        endforeach;
        $result['data'] = $sendData;
        $this->printJson($result);
    }

   
    public function addParty($party_category,$party_type = 1){
        $this->data['party_category'] = $party_category;
        $this->data['party_type'] = $party_type;
        $this->data['pCategoryData'] = $this->pCategory;
        $this->data['newPartyCode'] = $this->party->nextPartycode($party_category);
        $this->data['processDataList'] = $this->process->getProcessList();
        $this->data['currencyData'] = $this->party->getCurrency();
        $this->data['countryData'] = $this->party->getCountries();
        $this->load->view($this->partyForm,$this->data);
    }

    //Updated By Meghavi @08/06/2023
    public function save()
    {
        $data = $this->input->post();
        $errorMessage = array();
        if (empty($data['party_name']))
            $errorMessage['party_name'] = "Company name is required.";
        if (empty($data['party_category']))
            $errorMessage['party_category'] = "Party Category is required.";
        if (empty($data['contact_person']))
            $errorMessage['contact_person'] = "Contact Person is required.";
        if (empty($data['party_mobile']))
            $errorMessage['party_mobile'] = "Contact No. is required.";
        if (empty($data['country_id'])  && $data['party_type'] != 2)
            $errorMessage['country_id'] = 'Country is required.';
        if (empty($data['supplied_types']))
            $errorMessage['supplied_types'] = 'Supplied Types are required.';
        if ($data['country_id'] == 101) {
            if (empty($data['gstin']) && $data['party_type'] != 2):
                $errorMessage['gstin'] = 'Gstin is required.';
            endif;
            
            if (empty($data['state_id'])  && $data['party_type'] != 2):
                if (empty($data['statename'])):
                    $errorMessage['state_id'] = 'State is required.';
                else:
                    $data['state_id'] = $this->party->saveState($data['statename'], $data['country_id']);
                endif;
            endif;
            
            if (empty($data['city_id'])  && $data['party_type'] != 2):
                if (empty($data['ctname'])):
                    $errorMessage['city_id'] = 'City is required.';
                else:
                    $data['city_id'] = $this->party->saveCity($data['ctname'], $data['state_id'], $data['country_id']);
                endif;
            endif;
        }
        if ($data['party_category'] == 2) {
            if (empty($data['process_id']))
                $errorMessage['processSelect'] = 'Production Process is required.';
        } elseif($data['party_category'] == 1) {
            $data['party_code'] = $data['party_code'];
        }
        
        if (!empty($data['opening_balance']) && empty($data['balance_type']))
            $errorMessage['opening_balance'] = "Please select Type.";
        if (empty($data['party_address'])  && $data['party_type'] != 2)
            $errorMessage['party_address'] = "Address is required.";
        if (empty($data['party_pincode'])  && $data['party_type'] != 2)
            $errorMessage['party_pincode'] = "Address Pincode is required.";

        unset($data['ctname'],$data['statename'], $data['processSelect'],$data['pcode']);
        
        if (!empty($errorMessage)) :
            $this->printJson(['status' => 0, 'message' => $errorMessage]);
        else :
            $data['party_name'] = ucwords($data['party_name']);
            $this->printJson($this->party->save($data));
        endif;
    }

    public function edit(){     
        $id = $this->input->post('id');
        $result = $this->party->getParty($id);
        $result->state = $this->party->getStates($result->country_id,$result->state_id)['result'];
        $result->city = $this->party->getCities($result->state_id,$result->city_id)['result'];
        $this->data['dataRow'] = $result;
        $this->data['pCategoryData'] = $this->pCategory;
        $this->data['newPartyCode'] = $this->data['dataRow']->party_code;
        $this->data['currencyData'] = $this->party->getCurrency();
        $this->data['countryData'] = $this->party->getCountries(); 
        $this->data['processDataList'] = $this->process->getProcessList();   
        $this->load->view($this->partyForm,$this->data);
    }

    public function partyDetails(){
        $id = $this->input->post('id');
        $result = $this->party->getParty($id);
        $this->printJson($result);
    }

    public function delete(){
        $id = $this->input->post('id');
        if(empty($id)):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:
            $this->printJson($this->party->delete($id));
        endif;
    }

    public function getStates(){
        $id = $this->input->post('id');
        if(empty($id)):
            $this->printJson(['status'=>0,'message'=>'Something went wrong...Please try again.']);
        else:
            $this->printJson($this->party->getStates($id));
        endif;
    }

    public function getCities(){
        $id = $this->input->post('id');
        if(empty($id)):
            $this->printJson(['status'=>0,'message'=>'Something went wrong...Please try again.']);
        else:
            $this->printJson($this->party->getCities($id));
        endif;
    }
    /* Created By: Avruti @3-3-2022 */
    public function getTowns(){
        $id = $this->input->post('id');
        if(empty($id)):
            $this->printJson(['status'=>0,'message'=>'Something went wrong...Please try again.']);
        else:
            $this->printJson($this->party->getTowns($id));
        endif;
    }

    public function partyApproval(){
        $id = $this->input->post('id'); 
        $this->data['dataRow'] = $this->party->getParty($id);
        $this->load->view("party/approval_form",$this->data);
    }

    public function savePartyApproval(){
        $data = $this->input->post();

        $errorMessage = array();
        $data['approved_by'] = $this->loginId;
        if(empty($data['approved_date']))
            $errorMessage['approved_date'] = "Approved Date is required.";
        if(empty($data['approved_by']))
            $errorMessage['approved_by'] = "Approved By is required.";
        if(empty($data['approved_base']))
            $errorMessage['approved_base'] = "Approved Base is required.";

        if (!empty($errorMessage)) :
            $this->printJson(['status' => 0, 'message' => $errorMessage]);
        else :
            $data['approved_date'] = (!empty($data['approved_date'])) ? date('Y-m-d', strtotime($data['approved_date'])) : null ;
            $this->printJson($this->party->savePartyApproval($data));
        endif;
    }

    public function getContactDetail(){
        $party_id = $this->input->post('id');
        $result = $this->party->getParty($party_id); 
        $this->data['party_id'] = $party_id;
        $this->data['dataRow'] = $result; 
         $this->data['contactData'] = $this->party->getContactDataList($party_id);
        $this->load->view($this->contactForm,$this->data);
    }

    public function saveContact(){
        $data = $this->input->post();
		$errorMessage = array();
		if(empty($data['contact_person']))
			$errorMessage['contact_person'] = "Contact Person is required.";
        if(empty($data['contact_dsgn']))
			$errorMessage['contact_dsgn'] = "Designation is required.";
        if(empty($data['contact_phone']))
			$errorMessage['contact_phone'] = "Phone No is required.";    
        if(empty($data['contact_mobile']))
			$errorMessage['contact_mobile'] = "Contact Mobile is required.";
        if(empty($data['contact_email']))
			$errorMessage['contact_email'] = "Contact Email is required.";
       
		if(!empty($errorMessage)):
			$this->printJson(['status'=>0,'message'=>$errorMessage]);
		else:
            $response = $this->party->saveContact($data);

            $result = $this->party->getContactDataList($data['party_id']);
            $i=1;$tbodyData="";
            if(!empty($result)) :
                foreach ($result as $row) :
                    $contact_automail = ($row->contact_automail == 0) ? 'No' : 'Yes';  
                    $deleteParam = $row->id.','.$data['party_id'].",'Contact Data'";
                    $tbodyData.= '<tr>
                            <td>'.$i.'</td>
                            <td>'.$row->contact_person.'</td>
                            <td>'.$row->contact_dsgn.'</td>
                            <td>'.$row->contact_dept.'</td>
                            <td>'.$row->contact_mobile.'</td>
                            <td>'.$row->contact_phone.'</td>
                            <td>'.$row->contact_email.'</td>
                            <td>'.$contact_automail.'</td>
                            <td>'.$row->contact_note.'</td>
                            <td class="text-center">';
                                $tbodyData.= '<a class="btn btn-outline-success" href="javascript:void(0)" onclick="editContact('.$deleteParam.');" datatip="Edit" flow="left"><i class="ti-pencil-alt"></i></a>';
                                $tbodyData.= '<a class="btn btn-outline-danger btn-delete" href="javascript:void(0)" onclick="trashContact('.$deleteParam.');" datatip="Remove" flow="left"><i class="ti-trash"></i></a>';
                    $tbodyData.='</td></tr>'; $i++;
                endforeach;
            else:
                $tbodyData.= '<tr><td colspan="11" style="text-align:center;">No Data Found</td></tr>';
            endif;
			$this->printJson(['status'=>1, "tbodyData"=>$tbodyData, "partyId"=>$data['party_id']]);
		
        endif;
    }

    public function deleteContact(){
        $id = $this->input->post('id');
        $party_id = $this->input->post('party_id');
        if(empty($id)):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:
            $this->party->deleteContact($id);

            $result = $this->party->getContactDataList($party_id);
            $i=1;$tbodyData=""; 
            if(!empty($result)) :
                foreach ($result as $row) :
                    $contact_automail = ($row->contact_automail == 0) ? 'No' : 'Yes';
                    $deleteParam = $row->id.",'Contact Data'";
                    $tbodyData.= '<tr>
                    <td>'.$i.'</td>
                    <td>'.$row->contact_person.'</td>
                    <td>'.$row->contact_dsgn.'</td>
                    <td>'.$row->contact_dept.'</td>
                    <td>'.$row->contact_mobile.'</td>
                    <td>'.$row->contact_phone.'</td>
                    <td>'.$row->contact_email.'</td>
                    <td>'.$contact_automail.'</td>
                    <td>'.$row->contact_note.'</td>
                    <td class="text-center">';
                    $tbodyData.= '<a class="btn btn-outline-success" href="javascript:void(0)" onclick="editContact('.$deleteParam.');" datatip="Edit" flow="left"><i class="ti-pencil-alt"></i></a>';
                    $tbodyData.= '<a class="btn btn-outline-danger btn-delete" href="javascript:void(0)" onclick="trashContact('.$deleteParam.');" datatip="Remove" flow="left"><i class="ti-trash"></i></a>';
                    $tbodyData.='</td></tr>'; $i++;
                endforeach;
            else:
                $tbodyData.= '<tr><td colspan="11" style="text-align:center;">No Data Found</td></tr>';
            endif;
			$this->printJson(['status'=>1, "tbodyData"=>$tbodyData, "partyId"=>$party_id]);
        endif;
    }
    public function getContactDetailRow(){
        $party_id = $this->input->post('id'); 
        $result = $this->party->getContactDetail($party_id);
        $this->printJson(['status'=>1, "result"=>$result]);
    }

    public function deleteBank(){
        $party_id = $this->input->post('id');
        if(empty($party_id)):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:
            $this->party->deleteContact($party_id);

            $result = $this->party->getParty($party_id);
            $bank_detail = json_decode($result->bank_detail);
            $i=1;$tbodyData=""; $arrCount = count($bank_detail);
            if(!empty($bank_detail)) :
                foreach ($bank_detail as $row) :
                    $tbodyData.= '<tr>
                    <td>'.$i.'</td>
                    <td>'.$row->name.'</td>
                    <td>'.$row->branch_name.'</td>
                    <td>'.$row->account_no.'</td>
                    <td>'.$row->ifsc_code.'</td>
                    <td class="text-center">';
                    if($arrCount == $i):
                        $tbodyData.= '<a href="javascript:void(0);" class="btn btn-outline-danger btn-delete permission-remove" onclick="trashBank();"><i class="ti-trash"></i></button>';
                    endif;
                    $tbodyData.='</td></tr>'; $i++;
                endforeach;
            else:
                $tbodyData.= '<tr><td colspan="6" style="text-align:center;">No Data Found</td></tr>';
            endif;
			$this->printJson(['status'=>1, "tbodyData"=>$tbodyData, "partyId"=>$party_id]);
        endif;
    }
    /* updated By: Avruti @3-3-2022 */
    public function getAddressDetail(){
        $party_id = $this->input->post('id');
        $result = $this->party->getParty($party_id);
        $this->data['dataRow'] = $result;
        $this->data['party_id'] = $party_id;
        $this->data['countryData'] = $this->party->getCountries();
        $mainData = $this->party->getAddressList($party_id,1);
        if(!empty($mainData))
        {
            $mainData->state = $this->party->getStates($mainData->country_id,$mainData->state_id)['result'];
            $mainData->city = $this->party->getCities($mainData->state_id,$mainData->city_id)['result'];
            $mainData->town = $this->party->getTowns($mainData->city_id,$mainData->town_id)['result'];
            $this->data['mainData'] = $mainData;
        }
        $officeData = $this->party->getAddressList($party_id,2);
        if(!empty($officeData))
        {
            $officeData->state = $this->party->getStates($officeData->country_id,$officeData->state_id)['result'];
            $officeData->city = $this->party->getCities($officeData->state_id,$officeData->city_id)['result'];
            $officeData->town = $this->party->getTowns($officeData->city_id,$officeData->town_id)['result'];
            $this->data['officeData'] = $officeData;
        }
        
        $deliveryData = $this->party->getAddressList($party_id,3);
        if(!empty($deliveryData))
        {
            $deliveryData->state = $this->party->getStates($deliveryData->country_id,$deliveryData->state_id)['result'];
            $deliveryData->city = $this->party->getCities($deliveryData->state_id,$deliveryData->city_id)['result'];
            $deliveryData->town = $this->party->getTowns($deliveryData->city_id,$deliveryData->town_id)['result'];
            $this->data['deliveryData'] = $deliveryData;
        }
        $this->load->view($this->addDetailForm,$this->data);
    }
    /* updated By: Avruti @3-3-2022 */
    public function saveAddressDetail(){
        $data = $this->input->post();
		$errorMessage = array();
        if(empty($data['country_id_m']))
			$errorMessage['country_id_m'] = 'Country is required.';
        if(empty($data['state_id_m']))
        {
            if(empty($data['statename']))
                $errorMessage['state_id_m'] = 'State is required.';
            else
                $data['state_id_m'] = $this->party->saveState($data['statename'],$data['country_id']);
        }
        unset($data['statename'],$data['processSelect']);
        if(empty($data['city_id_m']))
        {
            if(empty($data['ctname']))
                $errorMessage['city_id_m'] = 'City is required.';
            else
                $data['city_id_m'] = $this->party->saveCity($data['ctname'],$data['state_id'],$data['country_id']);
        }
        unset($data['ctname'],$data['weeklyOffSelect']);
        if(empty($data['town_id_m']))
        {
            if(empty($data['townname_m']))
                $errorMessage['town_id_m'] = 'Town is required.';
            else
                $data['town_id_m'] = $this->party->saveTown($data['townname_m'],$data['state_id_m'],$data['country_id_m'],$data['city_id_m']);
        }
        unset($data['townname_m'],$data['townname_o'],$data['townname_d']);
        if(empty($data['party_address_m']))
            $errorMessage['party_address_m'] = "Address is required.";
        if(empty($data['party_pincode_m']))
            $errorMessage['party_pincode_m'] = "Address Pincode is required.";
       
		if(!empty($errorMessage)):
			$this->printJson(['status'=>0,'message'=>$errorMessage]);
		else:
            $mainAdd=  [
                    'id' => $data['main_id'],
                    'party_id' =>$data['party_id'],
                    'add_type' =>1,
                    'party_phone' => $data['party_phone_m'],
                    'party_email' => $data['party_email_m'],
                    'party_website' => $data['party_website_m'],
                    'country_id' => $data['country_id_m'],
                    'state_id' => $data['state_id_m'],
                    'city_id' => $data['city_id_m'],
                    'town_id' => $data['town_id_m'],
                    'party_address' => $data['party_address_m'],
                    'party_pincode' => $data['party_pincode_m']
                ];
                $this->party->saveAddressDetail($mainAdd);
            $partyUpdate=  [
                    'id' =>$data['party_id'],
                    'party_phone' => $data['party_phone_m'],
                    'party_email' => $data['party_email_m'],
                    'party_website' => $data['party_website_m'],
                    'country_id' => $data['country_id_m'],
                    'state_id' => $data['state_id_m'],
                    'city_id' => $data['city_id_m'],
                    'town_id' => $data['town_id_m'],
                    'party_address' => $data['party_address_m'],
                    'party_pincode' => $data['party_pincode_m']
                ];
                $this->party->save($partyUpdate);
            $officeAdd=  [
                'id' => $data['office_id'],
                'party_id' => $data['party_id'],
                'add_type' =>2,
                'party_phone' => $data['party_phone_o'],
                'party_email' => $data['party_email_o'],
                'party_website' => $data['party_website_o'],
                'country_id' => $data['country_id_o'],
                'state_id' => $data['state_id_o'],
                'city_id' => $data['city_id_o'],
                'town_id' => $data['town_id_o'],
                'party_address' => $data['party_address_o'],
                'party_pincode' => $data['party_pincode_o']
            ];
            $this->party->saveAddressDetail($officeAdd);
            $deliAdd=  [
                'id'=>$data['deli_id'],
                'party_id' => $data['party_id'],
                'add_type' =>3,
                'party_phone' => $data['party_phone_d'],
                'party_email' => $data['party_email_d'],
                'party_website' => $data['party_website_d'],
                'country_id' => $data['country_id_d'],
                'state_id' => $data['state_id_d'],
                'city_id' => $data['city_id_d'],
                'town_id' => $data['town_id_d'],
                'party_address' => $data['party_address_d'],
                'party_pincode' => $data['party_pincode_d']
            ];
            $this->printJson($this->party->saveAddressDetail($deliAdd));
		endif;
    }

    //Created By Karmi @21/02/2022
    public function getBankDetail(){
        $party_id = $this->input->post('id');
        $this->data['dataRow'] = $this->party->getBankDetail($party_id);
		$this->data['acTypeList'] = explode(',', $this->party->getMasterOptions()->bank_ac_type);
        $this->data['contactData'] = $this->party->getContactDataList($party_id);
        $this->data['party_id'] = $party_id;
        $this->load->view($this->bankForm,$this->data);
    }
    
    //Created By Karmi @21/02/2022
    public function saveBank(){
        $errorMessage = array();
        $data = $this->input->post();
        if(empty($data['bank_name']))
            $errorMessage['bank_name'] = "Bank Name is required.";
        if(empty($data['bank_branch_name']))
            $errorMessage['bank_branch_name'] = "Branch Name is required.";
        if(empty($data['bank_branch_code']))
            $errorMessage['bank_branch_code'] = "Branch Code is required.";    
        if(empty($data['bank_address']))
            $errorMessage['bank_address'] = "Bank Address is required.";
        if(empty($data['bank_phone']))
            $errorMessage['bank_phone'] = "Bank Phone is required.";
        if(empty($data['bank_ac_no']))
            $errorMessage['bank_ac_no'] = "Account No. is required.";
        if(empty($data['bank_micr_code']))
            $errorMessage['bank_micr_code'] = "MICR Code is required.";
        if(empty($data['bank_ifsc_code']))
            $errorMessage['bank_ifsc_code'] = "IFSC Code is required.";
        if(empty($data['payment_email']))
            $errorMessage['payment_email'] = "Payment Email is required.";
        if(empty($data['payment_phone']))
            $errorMessage['payment_phone'] = "Payment Phone is required.";
        if(empty($data['bank_ac_type']))
        {
            if(empty($data['actypename']))
                $errorMessage['bank_ac_type'] = 'Account Type is required.';
            else
                $data['bank_ac_type'] = $this->party->saveAcType($data['actypename']); 
        }unset($data['actypename']);
    
        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $data['created_by'] = $this->session->userdata('loginId');
            $this->printJson($this->party->saveBank($data));
        endif;
    }

    public function getOtherDetail(){
        $id = $this->input->post('id');
        $this->data['dataRow'] = $this->party->getPartyDetail($id);
        $this->load->view($this->otherDetail,$this->data);
    }
    
    public function getDocsDetail(){
        $party_id = $this->input->post('id');
        $result = $this->party->getParty($party_id); 
        $this->data['party_id'] = $party_id;        
        $docsData = $this->masterDetail->getMasterDocsList($result->party_docs);
		$partyDocs = Array();
		if(!empty($docsData))
		{
			foreach($docsData as $docs)
			{
				$pdArr = New StdClass;
				$pdArr->id=$docs->id;
				$pdArr->title=$docs->title;
				$pdArr->pdocs_id="";
				$pdArr->docs_id="";
				$pdArr->docs_path="";
				$pdArr->expiry_date="";
				
				$pdocs = $this->party->getPartyDocs($party_id,$docs->id);
				if(!empty($pdocs))
				{
					$pdArr->pdocs_id=$pdocs->id;
					$pdArr->docs_id=$pdocs->docs_id;
					$pdArr->docs_path=$pdocs->docs_path;
					$pdArr->expiry_date=$pdocs->expiry_date;
				}
				$partyDocs[] = $pdArr;
			}
		}
        $this->data['partyDocs'] = $partyDocs;		
        $this->load->view($this->docsForm,$this->data);
    }

    public function saveDocs(){
        $errorMessage = array();
        $data = $this->input->post();
        $result = $this->party->getParty($data['party_id']);
        $docsData = $this->masterDetail->getMasterDocsList($result->party_docs);
        
        foreach($docsData as $row):
            $documentData = array();
            if(empty($data['doc_'.$row->id])):
                if($_FILES['doc_'.$row->id]['name'] != null || !empty($_FILES['doc_'.$row->id]['name'])):
                    $this->load->library('upload');
                    $_FILES['userfile']['name']     = $_FILES['doc_'.$row->id]['name'];
                    $_FILES['userfile']['type']     = $_FILES['doc_'.$row->id]['type'];
                    $_FILES['userfile']['tmp_name'] = $_FILES['doc_'.$row->id]['tmp_name'];
                    $_FILES['userfile']['error']    = $_FILES['doc_'.$row->id]['error'];
                    $_FILES['userfile']['size']     = $_FILES['doc_'.$row->id]['size'];
                    
                    $imagePath = realpath(APPPATH . '../assets/uploads/party/party_docs');
                    $config = ['file_name' => $row->title.'_'.$data['party_id'],'allowed_types' => '*','max_size' => 10240,'overwrite' => FALSE, 'upload_path'	=>$imagePath];

                    $this->upload->initialize($config);
                    if (!$this->upload->do_upload()):
                        $errorMessage['doc_'.$row->id] = $this->upload->display_errors();
                        $this->printJson(["status"=>0,"message"=>$errorMessage]);
                    else:
                        $uploadData = $this->upload->data();
                        $data['docs_path'] = $uploadData['file_name'];
                    endif;
                    $documentData=  [
                        'id' => '',
                        'party_id' => $data['party_id'],
                        'docs_id' => $row->id, 
                        'expiry_date' => $data['date_'.$row->id],
                        'docs_path' => $uploadData['file_name']
                    ];
                    $documentData['created_by'] = $this->session->userdata('loginId');
                    $this->party->saveDocs($documentData);
                else:
                    unset($data['docs_path']);
                endif;
            endif;
        endforeach;
      
        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
             $this->printJson(['status'=>1,'message'=>'Party Docs Uploaded Successfully.']);
        endif;
    }

    public function deleteDocs(){
        $id = $this->input->post('id');
        if(empty($id)):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:
            $this->party->deleteDocs($id);
            $this->printJson(['status'=>1,'message'=>'Party Docs Deleted Successfully.']);
        endif;
    }

    public function addLead(){
        $this->data['party_category'] =1;
        $this->data['party_type'] = 2;
        $this->load->view($this->leadForm,$this->data);
    }

    public function saveLead(){
        $data = $this->input->post();
        $errorMessage = array();
        if(empty($data['party_name']))
            $errorMessage['party_name'] = "Company name is required.";
        if(empty($data['contact_person']))
			$errorMessage['contact_person'] = "Contact Person is required.";
        if(empty($data['contact_dsgn']))
			$errorMessage['contact_dsgn'] = "Designation is required.";
        if(empty($data['contact_phone']))
			$errorMessage['contact_phone'] = "Phone No is required.";    
        if(empty($data['contact_mobile']))
			$errorMessage['contact_mobile'] = "Contact Mobile is required.";
        if(empty($data['contact_email']))
			$errorMessage['contact_email'] = "Contact Email is required.";
      
        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $data['party_name'] = ucwords($data['party_name']);
            $this->printJson($this->party->saveLead($data));
        endif;
    }
}
?>