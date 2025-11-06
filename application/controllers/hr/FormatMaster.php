<?php
class Formatmaster extends MY_Controller
{
    private $indexPage = "hr/employee/format_index";
   
	public function __construct()
    {
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "Format Master";
		$this->data['headData']->controller = "hr/formatMaster";
	}
	
	public function index()
    {
		$this->data['empData'] = $this->employee->getEmployeeList('all',0); 
        $this->load->view($this->indexPage,$this->data);
    }
	
    /* Employee Recruitment Form | CREATED AT : 12/01/2024 | CREATED BY : MEGHAVI */
    function empRecruitmentForm($id){ 
		$this->data['companyData'] = $this->employee->getCompanyInfo();
		$this->data['nomData'] = $this->employee->getNominationData($id); 
		$this->data['eduData'] = $this->employee->getEducationData($id);
		$this->data['docData'] = $this->employee->getEmpDocuments($id);
        $this->data['dataRow'] = $this->employee->getEmpForFormatMaster($id); 
	 
		$logo=base_url('assets/images/logo.png');
		$this->data['letter_head']=base_url('assets/images/letterhead-top.png');
		
		$pdfData = $this->load->view('hr/employee/emp_recruitment_form',$this->data,true);
		
		$htmlHeader = '<img src="'.$this->data['letter_head'].'" class="img">';
		
		$mpdf = new \Mpdf\Mpdf();
		$pdfFileName='DC-REG-.pdf';
		$stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
		$mpdf->WriteHTML($stylesheet,1);
		$mpdf->SetDisplayMode('fullpage');
        $mpdf->SetWatermarkImage(base_url('assets/images/icon.png'),0.03,array(120,120));
		$mpdf->showWatermarkImage = true;
		$mpdf->SetProtection(array('print'));
		
		$mpdf->SetHTMLHeader($htmlHeader);
		$mpdf->AddPage('P','','','','',5,5,35,5,5,5,'','','','','','','','','','A4-P');
		$mpdf->WriteHTML($pdfData);
		$mpdf->Output($pdfFileName,'I');
	}

	//Created By Meghavi @13/01/2024
	function printRelievingLetter($id){
		
		$this->data['companyData'] = $this->employee->getCompanyInfo();
		$this->data['empData'] = $this->employee->getEmpforExpCertificate($id);
        $this->data['empRes'] = $responsibility;
        $this->data['empResMain'] = $this->masterOption->getMasterOptions();

		$response="";
		$logo=base_url('assets/images/logo.png');
		$this->data['letter_head']=base_url('assets/images/letterhead-top.png');
        $this->data['letter_footer']=base_url('assets/images/lh_footer.png');
		$pdfData = $this->load->view('hr/employee/relieving_letter',$this->data,true);

		$htmlHeader = '';//'<img src="'.$this->data['letter_head'].'" class="img">';
		$htmlFooter = '';
		
		$mpdf = $this->m_pdf->load();
		$pdfFileName='DC-REG-'.$id.'.pdf';
		$stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
		$mpdf->WriteHTML($stylesheet,1);
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->SetWatermarkImage($logo,0.03,array(120,60));
		$mpdf->showWatermarkImage = true;
		$mpdf->SetProtection(array('print'));
		
		$mpdf->SetHTMLHeader($htmlHeader);
		$mpdf->SetHTMLFooter($htmlFooter);
		$mpdf->AddPage('P','','','','',5,5,41,5,5,5,'','','','','','','','','','A4-P');
		$mpdf->WriteHTML($pdfData);
		$mpdf->Output($pdfFileName,'I');
	}

	//Created By Meghavi @13/01/2024
	function printResignationLetter($id){
		
		$this->data['companyData'] = $this->purchaseOrder->getCompanyInfo();
		$this->data['empData'] = $this->employee->getEmpforExpCertificate($id); //print_r($this->data['empData']);exit;
        $this->data['empRes'] = $responsibility;
        $this->data['empResMain'] = $this->masterOption->getMasterOptions();

		$response="";
		$logo=base_url('assets/images/logo.png');
		$this->data['letter_head']=base_url('assets/images/letterhead-top.png');
        $this->data['letter_footer']=base_url('assets/images/lh_footer.png');
		$pdfData = $this->load->view('hr/employee/resignation_letter',$this->data,true);
		
		$htmlHeader = '';//'<img src="'.$this->data['letter_head'].'" class="img">';
		$htmlFooter = '';
		
		$mpdf = $this->m_pdf->load();
		$pdfFileName='DC-REG-'.$id.'.pdf';
		$stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
		$mpdf->WriteHTML($stylesheet,1);
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->SetWatermarkImage($logo,0.03,array(120,60));
		$mpdf->showWatermarkImage = true;
		$mpdf->SetProtection(array('print'));
		
		$mpdf->SetHTMLHeader($htmlHeader);
		$mpdf->SetHTMLFooter($htmlFooter);
		$mpdf->AddPage('P','','','','',5,5,41,5,5,5,'','','','','','','','','','A4-P');
		$mpdf->WriteHTML($pdfData);
		$mpdf->Output($pdfFileName,'I');
	}

	//Created By Karmi @12/01/2022 
	function printExperienceCertificate(){
		$data=$this->input->post();
		$id=$data['id']; //print_r($id);exit;
		$responsibility=$data['new_exp_responsibilities'];
		$this->data['companyData'] = $this->purchaseOrder->getCompanyInfo();
		$this->data['empData'] = $this->employee->getEmpforExpCertificate($id);
		$this->data['empRes'] = $responsibility;
		$this->data['empResMain'] = $this->masterOption->getMasterOptions();

		$response="";
		$logo=base_url('assets/images/logo.png');
		$this->data['letter_head']=base_url('assets/images/letterhead-top.png');
		$this->data['letter_footer']=base_url('assets/images/lh_footer.png');
		$pdfData = $this->load->view('hr/employee/experience_certificate',$this->data,true);
		
		$htmlHeader = '';//'<img src="'.$this->data['letter_head'].'" class="img">';
		$htmlFooter = '';
		
		$mpdf = $this->m_pdf->load();
		$pdfFileName='DC-REG-'.$id.'.pdf';
		$stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
		$mpdf->WriteHTML($stylesheet,1);
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->SetWatermarkImage($logo,0.03,array(120,60));
		$mpdf->showWatermarkImage = true;
		$mpdf->SetProtection(array('print'));
		
		$mpdf->SetHTMLHeader($htmlHeader);
		$mpdf->SetHTMLFooter($htmlFooter);
		$mpdf->AddPage('P','','','','',5,5,41,5,5,5,'','','','','','','','','','A4-P');
		$mpdf->WriteHTML($pdfData);
		$mpdf->Output($pdfFileName,'I');
	}
	
}
?>