<?php
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
class CanteenCharges extends MY_Controller
{
    private $indexPage = "hr/canteen_charges/index";
    private $form = "hr/canteen_charges/form";
    
	public function __construct(){
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "CanteenCharges";
        $this->data['headData']->pageUrl = "hr/canteenCharges";
		$this->data['headData']->controller = "hr/canteenCharges";
        $this->data['monthArr'] = ['Apr-'.$this->startYear => '01-04-'.$this->startYear, 'May-'.$this->startYear=>'01-05-'.$this->startYear,'Jun-'.$this->startYear=>'01-06-'.$this->startYear,'Jul-'.$this->startYear=>'01-07-'.$this->startYear,'Aug-'.$this->startYear=>'01-08-'.$this->startYear,'Sep-'.$this->startYear=>'01-09-'.$this->startYear,'Oct-'.$this->startYear=>'01-10-'.$this->startYear,'Nov-'.$this->startYear=>'01-11-'.$this->startYear,'Dec-'.$this->startYear=>'01-12-'.$this->startYear,'Jan-'.$this->endYear=>'01-01-'.$this->endYear,'Feb-'.$this->endYear=>'01-02-'.$this->endYear,'Mar-'.$this->endYear=>'01-03-'.$this->endYear];
	}
	
	public function index(){
        $this->data['tableHeader'] = getHrDtHeader('canteenCharges');
        $this->load->view($this->indexPage,$this->data);
    }

    public function getDTRows(){
        $result = $this->canteenChargesModel->getDTRows($this->input->post());
        $sendData = array();$i=1;$count=0;
		foreach($result['data'] as $row):
			$row->sr_no = $i++;   
            $row->monthYear =  date("M-Y", strtotime($row->month));
			$sendData[] = getCanteenChargesData($row);
		endforeach;
		
        $result['data'] = $sendData;
        $this->printJson($result);
    }

    public function addCharges(){
        $this->data['empList'] = $this->employee->getEmpList();
        $this->load->view($this->form,$this->data);
    }

    public function save($excel_data = array()){
        $data = array();
        if(!empty($excel_data)) {
            $data = $excel_data; 
            $empData = $this->canteenChargesModel->getEmployeeByCode($data['emp_code']);
            $data['emp_id'] = (!empty($empData->id)) ? $empData->id : '';
        }else{
            $data = $this->input->post(); 
        }
        $errorMessage = array();
        if(empty($data['amount']))
            $errorMessage['amount'] = "Amount is required.";
        if(empty($data['emp_id']))
            $errorMessage['emp_id'] = "Employee is required.";
        if(empty($data['month']))
            $errorMessage['month'] = "Month is required.";

        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $data['created_by'] = $this->loginId;
            if (!empty($excel_data)) :
                $data['id'] = '';
                return $this->canteenChargesModel->save($data);
            else :
                $empData = $this->employee->getEmp($data['emp_id']);
                $data['emp_code'] = (!empty($empData)) ? $empData->emp_code : '';
                $this->printJson($this->canteenChargesModel->save($data));
            endif;
        endif;
    }

    public function edit(){
        $id = $this->input->post('id');
        $this->data['empList'] = $this->employee->getEmpList();
        $this->data['dataRow'] = $this->canteenChargesModel->getCanteenChargesData($id);
        $this->load->view($this->form,$this->data);
    }

    public function delete()
    {
        $id = $this->input->post('id');
        if(empty($id)):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:
            $this->printJson($this->canteenChargesModel->delete($id));
        endif;
    }

      /**
     * Created By Mansee @ 01-01-2022
    */
    public function createExcel(){
        // $paramData = $this->canteenChargesModel->getExcelData();
        $table_column = array('emp_code', 'month', 'amount');
        $spreadsheet = new Spreadsheet();
        $inspSheet = $spreadsheet->getActiveSheet();
        $inspSheet = $inspSheet->setTitle('Canteen Charges');
        $xlCol = 'A';
        $rows = 1;
        foreach ($table_column as $tCols) {
            $inspSheet->setCellValue($xlCol . $rows, $tCols);
            $xlCol++;
        }
        $rows = 2;
        foreach ($paramData as $row) {
            $inspSheet->setCellValue('A' . $rows, $row->emp_code);
            $inspSheet->setCellValue('B' . $rows, $row->month);
            $inspSheet->setCellValue('C' . $rows, $row->amount);
            $rows++;
        }
      
       
        $fileDirectory = realpath(APPPATH . '../assets/uploads/canteen_charges');
        $fileName = '/canteen_charges' . time() . '.xlsx';
        $writer = new Xlsx($spreadsheet);

        $writer->save($fileDirectory . $fileName);
        header("Content-Type: application/vnd.ms-excel");
        redirect(base_url('assets/uploads/canteen_charges') . $fileName);
    }

    public function importExcel(){
        $postData = $this->input->post();
        //print_r($_FILES['canteen_excel']);exit;
        $canteen_excel = '';
        if (isset($_FILES['canteen_excel']['name']) || !empty($_FILES['canteen_excel']['name'])) :
            $this->load->library('upload');
            $_FILES['userfile']['name']     = $_FILES['canteen_excel']['name'];
            $_FILES['userfile']['type']     = $_FILES['canteen_excel']['type'];
            $_FILES['userfile']['tmp_name'] = $_FILES['canteen_excel']['tmp_name'];
            $_FILES['userfile']['error']    = $_FILES['canteen_excel']['error'];
            $_FILES['userfile']['size']     = $_FILES['canteen_excel']['size'];

            $imagePath = realpath(APPPATH . '../assets/uploads/canteen_charges');
            $config = ['file_name' => date("Y_m_d_H_i_s")."canteen_charges_" . $_FILES['userfile']['name'], 'allowed_types' => '*', 'max_size' => 10240, 'overwrite' => FALSE, 'upload_path' => $imagePath];

            $this->upload->initialize($config);
            if (!$this->upload->do_upload()) :
                $errorMessage['canteen_excel'] = $this->upload->display_errors();
                $this->printJson(["status" => 0, "message" => $errorMessage]);
            else :
                $uploadData = $this->upload->data();
                $canteen_excel = $uploadData['file_name'];
            endif;
            if (!empty($canteen_excel)) {
                $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($imagePath . '/' . $canteen_excel);
                $fileData = array($spreadsheet->getSheetByName('Canteen Charges')->toArray(null, true, true, true));

                // Insert the sheet content
                $fieldArray = array();
                $row = 0;
                if (!empty($fileData)) {
                    $fieldArray = $fileData[0][1];
                    for ($i = 2; $i <= count($fileData[0]); $i++) {
                        $rowData = array();
                        $c = 'A';
                        foreach ($fileData[0][$i] as $key => $colData) :
                            $last_char = substr($fieldArray[$c], -1);
                            if ($last_char == '@') {
                                if (empty($colData)) {
                                    $colData = 0;
                                }
                                $col = rtrim($fieldArray[$c], "@");
                                
                                $rowData[strtolower($col)] = $colData;
                            } else {
                               
                                $rowData[strtolower($fieldArray[$c])] = $colData;
                            }
                            $c++;
                        endforeach;
                        $result=$this->save($rowData);  
                        if($result['status']==0 || $result['status']==2)
                        {
                            $this->printJson(['status' => 0, 'message' => $result['message'] ]);
                        }
                        else
                        {
                            $row++;
                        }
                    }
                }
                $this->printJson(['status' => 1, 'message' => $row . ' Record updated successfully.']);
            } else {
                $this->printJson(['status' => 0, 'message' => 'Data not found...!']);
            }
        else :
            $this->printJson(['status' => 0, 'message' => 'Please Select File!']);
        endif;
    }   

}
?>