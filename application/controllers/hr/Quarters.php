<?php
class Quarters extends MY_Controller
{
    private $indexPage = "hr/quarters/index";
    private $quartersForm = "hr/quarters/form";
    private $book_quarters = "hr/quarters/book_quarters";
    private $categoryData = ["1"=>"Family Room","2"=>"General"];

	public function __construct(){
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "Quarters";
		$this->data['headData']->controller = "hr/quarters";
	}
	
	public function index(){
        $this->data['tableHeader'] = getHrDtHeader('quarters');   
        $this->load->view($this->indexPage,$this->data);
    }
	
	public function getDTRows(){
        $result = $this->quarters->getDTRows($this->input->post());
        $sendData = array();$i=1;
        foreach($result['data'] as $row):          
            $row->sr_no = $i++;
            $sendData[] = getQuartersData($row);
        endforeach;
        $result['data'] = $sendData;
        $this->printJson($result);
    }
	
    public function addQuarters(){
        $this->data['categoryData'] = $this->categoryData;
        $this->load->view($this->quartersForm,$this->data);
    }
    
    public function save(){
        $data = $this->input->post();
        $errorMessage = array();
        if (empty($data['quarter_no']))
            $errorMessage['quarter_no'] = "quarters no is required.";
		if (empty($data['category']))
            $errorMessage['category'] = "category is required.";
        if (empty($data['capacity']))
            $errorMessage['capacity'] = "capacity is required.";
		if (empty($data['rent']))
            $errorMessage['rent'] = "rent is required.";
        if (!empty($errorMessage)) :
            $this->printJson(['status' => 0, 'message' => $errorMessage]);
        else :
            $data['created_by'] = $this->session->userdata('loginId');
            $this->printJson($this->quarters->save($data));
        endif;
    }
    
    public function edit(){
        $id = $this->input->post('id');
        $this->data['dataRow'] = $this->quarters->getQuarters($id);
        $this->data['categoryData'] = $this->categoryData;
        $this->load->view($this->quartersForm,$this->data);
    }

    public function delete()
    {
        $id = $this->input->post('id');
        if(empty($id)):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:
            $this->printJson($this->quarters->delete($id));
        endif;
    }
  
    public function getQuarterDetail()
    {
        $quarter_id = $this->input->post('id');
        $this->data['quarter_id'] = $quarter_id;
        $this->data['empData'] = $this->employee->getEmployeeList(); 
        $this->data['result'] = $this->quarters->getQuarterTrans($quarter_id); 
        $this->load->view($this->book_quarters,$this->data);
    }

    public function saveQuarter()
    {
        $data = $this->input->post();
        $errorMessage = array();
        if(empty($data['check_in'])){
            $errorMessage['check_in'] = "Date is required.";
        }
        if(empty($data['emp_id'])){
            $errorMessage['emp_id'] = "Employee Name is required.";
        }
    
    if(!empty($data['quarter_id'])):
        $quarterData = $this->quarters->getQuarters($data['quarter_id']);
        $data['rent'] = round($quarterData->rent / $quarterData->capacity,2);
        $data['quarter_no'] = $quarterData->quarter_no;
        if($quarterData->capacity == $quarterData->availability):
            $errorMessage['generalerror'] = "Invalid Capacity.";
        endif;       
    endif;

    if(!empty($errorMessage)):
        $this->printJson(['status'=>0,'message'=>$errorMessage]);
    else:
        $data['created_by'] = $this->session->userdata('loginId');
        $this->quarters->saveQuarter($data);

        $bookQuarter = $this->quarters->getQuarterTrans($data['quarter_id']);
        $tbodyData="";$i=1; 
        if(!empty($bookQuarter)):
            $i=1;
            foreach($bookQuarter as $row):
                $btn = "";
                if(!empty($row->check_out)){
                    $btn = '<span class="badge badge-pill badge-success m-1">Check Out</span>';
                }else{
                    $btn = '<button type="button" onclick="deleteQuarter('.$row->id.','.$row->quarter_id.');" class="btn btn-outline-warning waves-effect waves-light btn-delete permission-remove" data-tip="Check Out"><i class="ti-close"></i></button>';
                }
                $tbodyData.= '<tr>
                            <td>' . $i++ . '</td>
                            <td>' . (formatDate($row->check_in)) . '</td>
                            <td>' . (!empty($row->check_out)?(formatDate($row->check_out)):'') . '</td>
                            <td>' . $row->emp_name . ' </td>
                            <td class="text-center">'.$btn.'</td>
                        </tr>';
            endforeach;
        else:
            $tbodyData.= '<tr><td colspan="5" style="text-align:center;">No Data Found</td></tr>';
        endif;
        $this->printJson(['status'=>1,"tbodyData"=>$tbodyData]);
    endif;
}                 

    public function deleteQuarter(){
    $data=$this->input->post();
    if(empty($data['id'])):
        $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
    else:
        $this->quarters->deleteQuarter($data['id'],$data['quarter_id']);
        $bookQuarter = $this->quarters->getQuarterTrans($data['quarter_id']);
        $tbodyData="";$i=1; 
        if(!empty($bookQuarter)):
            $i=1;
            foreach($bookQuarter as $row):
                $btn = "";
                if(!empty($row->check_out)){
                    $btn = '<span class="badge badge-pill badge-success m-1">Check Out</span>';
                }else{
                    $btn = '<button type="button" onclick="deleteQuarter('.$row->id.','.$row->quarter_id.');" class="btn btn-outline-warning waves-effect waves-light btn-delete permission-remove" data-tip="Check Out"><i class="ti-close"></i></button>';
                }
                $tbodyData.= '<tr>
                        <td>' . $i++ . '</td>
                        <td>' . (formatDate($row->check_in)) . '</td>
                        <td>' . (!empty($row->check_out)?(formatDate($row->check_out)):'') . '</td>
                        <td>' . $row->emp_name . ' </td>
                        <td class="text-center">'.$btn.'</td>
                    </tr>';
            endforeach;
        else:
            $tbodyData.= '<tr><td colspan="5" style="text-align:center;">No Data Found</td></tr>';
        endif;
        $this->printJson(['status'=>1,"tbodyData"=>$tbodyData]);
    endif;
}
}
?>
