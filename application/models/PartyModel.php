<?php
class PartyModel extends MasterModel{
    private $partyMaster = "party_master";
    private $countries = "countries";
    private $states = "states";
    private $cities = "cities";
    private $town = "town";
    private $address_detail = "address_detail";
    private $contact_detail = "contact_detail";
    private $bankMaster = "party_bank_detail";
    private $partyDocs = "party_docs";
    private $party_init_letters = ['','BC','BV','BS'];
    
    public function nextPartycode($party_category){
        $data['select'] = "MAX(CAST(SUBSTRING(party_code, 3, length(party_code) - 2) AS UNSIGNED)) AS party_code";
        $data['customWhere'][] = 'FIND_IN_SET ('.$party_category.', party_category)';
        $data['tableName'] = $this->partyMaster;
		$partyData = $this->row($data);
		$party_code = (!empty($partyData->party_code))?($partyData->party_code + 1):1;
		$party_code = str_pad($party_code, 4, '0', STR_PAD_LEFT);
		return $this->party_init_letters[$party_category].$party_code;
    }
    
    public function getDTRows($data,$party_category,$party_type=1){
        $data['tableName'] = $this->partyMaster;
        $data['where']['party_type'] = $party_type;
        $data['customWhere'][] = 'FIND_IN_SET ('.$party_category.', party_category)';
		$data['searchCol'][] = "party_name";
        $data['searchCol'][] = "party_phone";
        $data['searchCol'][] = "party_address";
		$columns =array('','','party_name','party_phone','party_address');
		if(isset($data['order'])){$data['order_by'][$columns[$data['order'][0]['column']]] = $data['order'][0]['dir'];}
        return $this->pagingRows($data);
    }
    public function getCustomerList($party_type = 1){
        $data['tableName'] = $this->partyMaster;
        $data['customWhere'][] = 'FIND_IN_SET (1, party_category)';
        $Data['where_in']['party_type'] = $party_type;
        return $this->rows($data);
    }
    public function getVendorList(){
        $data['tableName'] = $this->partyMaster;
        $data['customWhere'][] = 'FIND_IN_SET (2, party_category)';
        return $this->rows($data);
    }
    public function getSupplierList(){
        $data['tableName'] = $this->partyMaster;
        $data['customWhere'][] = 'FIND_IN_SET (3, party_category)';
        return $this->rows($data);
    }
    public function getPartyList($party_category=""){
        $data['tableName'] = $this->partyMaster;
        if(!empty($party_category)):
            $data['where_in']['party_category'] = $party_category;
        endif;
        return $this->rows($data);
    }
    public function getParty($id){
        $data['where']['id'] = $id;
        $data['tableName'] = $this->partyMaster;
        return $this->row($data);
    }

    public function getPartyData($data){
        $queryData = array();
        $queryData['tableName']  = $this->partyMaster;
        $queryData['select'] = "party_master.*,b_countries.name as country_name,b_states.name as state_name,b_states.gst_statecode as state_code,b_cities.name as city_name";
        //d_countries.name as delivery_country_name,d_states.name as delivery_state_name,d_states.gst_statecode as delivery_state_code,d_cities.name as delivery_city_name

        $queryData['leftJoin']['countries as b_countries'] = "party_master.country_id = b_countries.id";
        $queryData['leftJoin']['states as b_states'] = "party_master.state_id = b_states.id";
        $queryData['leftJoin']['cities as b_cities'] = "party_master.city_id = b_cities.id";

        /* $queryData['leftJoin']['countries as d_countries'] = "party_master.delivery_country_id = d_countries.id";
        $queryData['leftJoin']['states as d_states'] = "party_master.delivery_state_id = d_states.id";
        $queryData['leftJoin']['cities as d_cities'] = "party_master.delivery_city_id = d_cities.id"; */


        if(!empty($data['id'])):
            $queryData['where']['party_master.id'] = $data['id'];
        endif;

        if(!empty($data['party_category'])):
            $queryData['where_in']['party_master.party_category'] = $data['party_category'];
        endif;

        if(!empty($data['system_code'])):
            $queryData['where']['party_master.system_code'] = $data['system_code'];
        endif;

        return $this->row($queryData);
    }

    public function save($data){
        if($this->checkDuplicate($data['party_name'],$data['party_category'],$data['id']) > 0):
            $errorMessage['party_name'] = "Company Name is duplicate.";
            return ['status'=>0,'message'=>$errorMessage];
        else:
            $result= $this->store($this->partyMaster,$data,'Party');
        endif;
        return $result;
    }
    public function checkDuplicate($party_name,$party_category,$id=""){
        $data['tableName'] = $this->partyMaster;
        $data['where']['party_name'] = $party_name;
        $data['where']['party_category'] = $party_category;
        
        if(!empty($id))
            $data['where']['id !='] = $id;
            
        return $this->numRows($data);
    }
    public function savePartyApproval($data){
        return $this->store($this->partyMaster,$data,'Party');
    }
    /* Created By: Avruti @3-3-2022 */
    public function saveTown($townname,$state_id,$country_id,$city_id){
        $queryData = ['id'=>'','name'=>$townname,'state_id'=>$state_id,'country_id'=>$country_id,'city_id'=>$city_id];
        $townData = $this->store($this->town,$queryData,'Party');
        return $townData['insert_id'];
    }
    public function saveCity($ctname,$state_id,$country_id){
        $queryData = ['id'=>'','name'=>$ctname,'state_id'=>$state_id,'country_id'=>$country_id];
        $cityData = $this->store($this->cities,$queryData,'Party');
        return $cityData['insert_id'];
    }
    public function saveState($statename,$country_id){
        $queryData = ['id'=>'','name'=>$statename,'country_id'=>$country_id];
        $stateData = $this->store($this->states,$queryData,'Party');
        return $stateData['insert_id'];
    }
    public function delete($id){
        return $this->trash($this->partyMaster,['id'=>$id],'Party');
    }
    public function getCountries()
    {
        $data['tableName'] = $this->countries;
        $data['order_by']['name'] = "ASC";
        return $this->rows($data);
    }
    public function getCurrency()
    {
        $data['tableName'] = 'currency';
        return $this->rows($data);
    }
    public function getStates($id,$stateId="")
    {
        $data['tableName'] = $this->states;
        $data['where']['country_id'] = $id;
        $data['order_by']['name'] = "ASC";
        $state = $this->rows($data);
        $html= '<option value="">Select State</option>';
        foreach($state as $row):
            $selected = (!empty($stateId) && $row->id == $stateId)?"selected":"";
            $stateCode ='';
            if(!empty($row->gst_statecode)){$stateCode =' ['.$row->gst_statecode.']';}
            $html .= '<option value="'.$row->id.'" '.$selected.'>'.$row->name.$stateCode.'</option>';
        endforeach;
        return ['status'=>1,'result'=>$html,'stateList'=>$state];
    }
    public function getCities($id,$cityId = "")
    {
        $data['tableName'] = $this->cities;
        $data['where']['state_id'] = $id;
        $data['order_by']['name'] = "ASC";
        $city = $this->rows($data);
        $html= '<option value="">Select City</option>';
        foreach($city as $row):
            $selected = (!empty($cityId) && $row->id == $cityId)?"selected":"";
            $html .= '<option value="'.$row->id.'" '.$selected.'>'.$row->name.'</option>';
        endforeach;
        return ['status'=>1,'result'=>$html,'cityList'=>$city];
    }
    public function getCitiesList($id,$cityId = ""){
        $data['tableName'] = $this->cities;
        $data['where']['state_id'] = $id;
        $data['order_by']['name'] = "ASC";
        return $this->rows($data);
    }
    /* Created By: Avruti @3-3-2022 */
    public function getTowns($id,$townId = "")
    {
        $data['tableName'] = $this->town;
        $data['where']['city_id'] = $id;
        $data['order_by']['name'] = "ASC";
        $town = $this->rows($data);
        $html= '<option value="">Select Town</option>';
        foreach($town as $row):
            $selected = (!empty($townId) && $row->id == $townId)?"selected":"";
            $html .= '<option value="'.$row->id.'" '.$selected.'>'.$row->name.'</option>';
        endforeach;
        return ['status'=>1,'result'=>$html];
    }
    public function saveContact($data){
         return $this->store($this->contact_detail,$data,'Contact');
    }
    public function deleteContact($party_id){
        return $this->trash($this->contact_detail,['id'=>$party_id],"Record");
    }
    // public function saveBank($data){
    //     $data['where']['id'] = $data['party_id'];
    //     $data['select'] = 'bank_detail';
    //     $data['tableName'] = $this->partyMaster;
    //     $bankData = $this->row($data)->bank_detail;
    //     $bankArr = Array();
    //     if(!empty($bankData)){$bankArr = json_decode($bankData);}
    //     $bankArr[] = $data['bank_detail'];
    //     return $this->store($this->partyMaster,['id'=>$data['party_id'],'bank_detail'=> json_encode($bankArr)],'Party');
    // }
    // public function deleteBank($party_id){
    //     $data['where']['id'] = $party_id;
    //     $data['select'] = 'bank_detail';
    //     $data['tableName'] = $this->partyMaster;
    //     $bankData = $this->row($data)->bank_detail;
        
    //     $bankArr = json_decode($bankData);
    //     $arrCount = count($bankArr); $i=1;
    //     $data['bank_detail'] = "";$bank_detail = array();
    //     if(!empty($bankArr)) :
    //         foreach ($bankArr as $row) :
    //             if($arrCount != $i):
	// 				$bank_detail[] = [
	// 					'name' => $row->name,
	// 					'branch_name' => $row->branch_name,
    //                     'account_no' => $row->account_no,
    //                     'ifsc_code' => $row->ifsc_code
                       
	// 				];
	// 			endif;
	// 			$data['bank_detail'] = json_encode($bank_detail); $i++;
    //         endforeach;
    //     endif;
    //     return $this->store($this->partyMaster,['id'=>$party_id,'bank_detail'=> $data['bank_detail']],'Party');
    // }
    /* Created By: Avruti @22-2-2022 */
    public function saveAddressDetail($data){
        return $this->store($this->address_detail,$data,'Address');
    }
    public function getAddressList($party_id,$type){
		$data['tableName'] = $this->address_detail;
        $data['where']['party_id'] = $party_id;
        $data['where']['add_type'] = $type;
		return $this->row($data);
	}
    public function getContactDataList($party_id,$type=""){
		$data['tableName'] = $this->contact_detail;
        $data['where']['party_id'] = $party_id;
        if(!empty($type)) {$data['where']['contact_type'] = $type;}
		return $this->rows($data);
	}
    public function getContactDetail($id){
		$data['tableName'] = $this->contact_detail;
        $data['where']['id'] = $id;
		return $this->row($data);
	}
    /*public function getContactList($party_id){
		$data['tableName'] = $this->contact_detail;
        $data['where']['party_id'] = $party_id;
        $data['where']['contact_type != '] = 1;
		return $this->rows($data);
	}*/
    //Created By Karmi @21/02/2022
    public function saveBank($data){
        return $this->store($this->bankMaster,$data,'Bank Detail');
    }
    
    //Created By Karmi @21/02/2022
    public function getBankDetail($id){
        $data['where']['party_id'] = $id;
        $data['tableName'] = $this->bankMaster;
        return $this->row($data);
        
    }
    
    public function getPartyDetail($id){
        $data['tableName'] = $this->partyMaster;
        $data['select'] = "party_master.*,employee_master.emp_name as created_name, approve.emp_name as approve_name, update.emp_name as update_name";
        $data['leftJoin']['employee_master'] = "employee_master.id = party_master.created_by";
        $data['leftJoin']['employee_master as approve'] = "approve.id = party_master.approved_by";
        $data['leftJoin']['employee_master as update'] = "update.id = party_master.updated_by";
        $data['where']['party_master.id'] = $id;
        return $this->row($data);
    }
    public function saveAcType($ac_type){
        $mdata = $this->party->getMasterOptions()->bank_ac_type;
		$bank_ac_type = $mdata.','.$ac_type;
		$acType = implode(',', array_unique(explode(',',$bank_ac_type)));
        $queryData = ['id'=>1,'bank_ac_type'=>$acType];
        $stateData = $this->store('master_options',$queryData,'Account Type');
        return $ac_type;
    }
    
    //Created By Karmi @02/03/2022
    public function getPartyDocs($party_id,$docs_id){		
		$data['tableName'] = $this->partyDocs;
        $data['where']['party_docs.party_id'] = $party_id;
        $data['where']['party_docs.docs_id'] = $docs_id;
        return $this->row($data);
    }
    public function getPartyDocsById($id){		
		$data['tableName'] = $this->partyDocs;
        $data['where']['id'] = $id;
        return $this->row($data);
    }
    public function saveDocs($data){
        return $this->store($this->partyDocs,$data,'Party Document');
    }
    public function deleteDocs($id){
        $pd = $this->getPartyDocsById($id);
        $delData = $this->trash($this->partyDocs,['id'=>$id],"Party Document");
        $flePath = realpath(APPPATH . '../assets/uploads/party/party_docs/'.$pd->docs_path);
        unlink($flePath);
        return $delData;
    }
    public function getcity($id){
        $queryData['tableName'] = $this->cities;
        $queryData['select'] = 'cities.*,states.name as state_name,states.gst_statecode as state_code,countries.name as country_name';
        $queryData['leftJoin']['states'] = 'cities.state_id = states.id';
        $queryData['leftJoin']['countries'] = "countries.id = cities.country_id";
		$queryData['where']['cities.id'] = $id;
		return $this->row($queryData);
    }  
    public function getstate($id){
        $data['where']['id'] = $id;
        $data['tableName'] = $this->states;
        return $this->row($data);
    }  

    public function saveLead($data){
        try{
            $this->db->trans_begin();
            if($this->checkDuplicate($data['party_name'],$data['party_category'],$data['id']) > 0):
                $errorMessage['party_name'] = "Company Name is duplicate.";
                return ['status'=>0,'message'=>$errorMessage];
            else:
                $partyData =[
                    'id'=>$data['id'],
                    'party_category'=>$data['party_category'],
                    'party_type'=>$data['party_type'],
                    'party_name'=>$data['party_name'],
                    'ledger_name'=>$data['ledger_name'],
                ];
                $result= $this->store($this->partyMaster,$partyData,'Party');
                $party_id = $result['insert_id'];
                $contactData = [
                    'id'=>'',
                    'party_id'=>$party_id,
                    'contact_person'=>$data['contact_person'],
                    'contact_dsgn'=>$data['contact_dsgn'],
                    'contact_phone'=>$data['contact_phone'],
                    'contact_mobile'=>$data['contact_mobile'],
                    'contact_email'=>$data['contact_email'],
                ];
                $this->store($this->contact_detail,$contactData,'Contact');
            endif;
            
            if ($this->db->trans_status() !== FALSE):
                $this->db->trans_commit();
                return $result;
            endif;
        }catch(\Exception $e){
            $this->db->trans_rollback();
            return ['status'=>2,'message'=>"somthing is wrong. Error : ".$e->getMessage()];
        }	
    }
}
?>