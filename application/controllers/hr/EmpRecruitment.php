
<?php
class EmpRecruitment extends MY_Controller
{
    private $indexPage = "hr/employee/index";
    private $employeeForm = "hr/employee/form";
    private $empSalary = "hr/employee/emp_Salary";
    private $empDocs = "hr/employee/emp_Docs";
    private $empNom = "hr/employee/emp_Nom";
    private $empEdu = "hr/employee/emp_Edu";
    private $profile = "hr/employee/emp_profile";
    private $leaveAuthority = "hr/employee/leave_authority";
    private $employeeDevice="hr/employee/employee_device";
    private $empDocuments = "hr/employee/emp_Documents";
    private $empCtc = "hr/employee/emp_ctc";
    private $empRelieveRejoin="hr/employee/emp_relive_rejoin";
    private $relieved_emp_list="hr/employee/relieved_emp_list";
    private $icard="hr/employee/icard";

    private $empRole = ["0"=>"","1"=>"Admin","2"=>"Production Manager","3"=>"Accountant","4"=>"Sales Manager","5"=>"Purchase Manager","6"=>"Employee"];
    private $gender = ["M"=>"Male","F"=>"Female","O"=>"Other"];
    private $systemDesignation = [1=>"Machine Operator",2=>"Line Inspector",3=>"Setter Inspector",4=>"Process Setter"];
	public function __construct(){
		parent::__construct();
		$this->isLoggedin();
		$this->data['headData']->pageTitle = "Emp Recruitment";
		$this->data['headData']->controller = "hr/empRecruitment";
	}
	
	public function index(){
        $this->data['headData']->pageUrl = "hr/empRecruitment";
        $this->data['tableHeader'] = getHrDtHeader('empRecruitment');
        $this->load->view($this->indexPage,$this->data);
    }
    
    /* new employee */
    public function getDTRows($status=0){
        $data = $this->input->post(); $data['status']=$status;
        $result = $this->employee->getDTRows($data);
        $sendData = array();$i=1;$count=0;
		foreach($result['data'] as $row):
			$row->sr_no = $i++; 
			$row->emp_role = $this->empRole[$row->emp_role];  
			$row->loginId = $this->loginId;
			$sendData[] = getEmpRecrutmentData($row);
		endforeach;
		
        $result['data'] = $sendData;
        $this->printJson($result);
    }

    public function addEmpRecruitment(){
        $this->data['gradeData'] = explode(',', $this->employee->getMasterOptions()->emp_grade);
        $this->data['roleData'] = $this->empRole;
        $this->data['genderData'] = $this->gender;
        $this->data['deptRows'] = $this->department->getDepartmentList();
        $this->data['descRows'] = $this->employee->getDesignation();
        $this->data['systemDesignation'] = $this->systemDesignation;
        $this->data['categoryData'] = $this->category->getCategoryList(); 
        $this->data['shiftData'] = $this->shiftModel->getShiftList(); 
        $this->data['attendancePolicies'] = $this->policy->getAttendancePolicies();
        $this->load->view($this->employeeForm,$this->data);
    }

    public function save(){
        $data = $this->input->post();
        $errorMessage = array();
        if(empty($data['emp_name']))
            $errorMessage['emp_name'] = "Employee name is required.";
        if(empty($data['emp_code']))
            $errorMessage['emp_code'] = "Employee Code is required.";
        if(empty($data['emp_dept_id']))
            $errorMessage['emp_dept_id'] = "Department is required.";
        if(empty($data['emp_designation']))
            $errorMessage['emp_designation'] = "Designation is required.";
        if(empty($data['emp_type']))
            $errorMessage['emp_type'] = "Employee Type is required.";
            
        if(empty($data['id'])):
            /*if(empty($data['emp_password']))
                $errorMessage['emp_password'] = "Password is required.";
            if(!empty($data['emp_password']) && $data['emp_password'] != $data['emp_password_c'])
                $errorMessage['emp_password_c'] = "Confirm Password not match.";*/
                $data['emp_password'] = "123456";
        endif;
		
        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            unset($data['sysdescSelect']);
            $data['emp_name'] = ucwords($data['emp_name']);
            $data['emp_role'] = 6;
            $data['created_by'] = $this->session->userdata('loginId');
            unset($data['emp_password_c']);
            $this->printJson($this->employee->save($data));
        endif;
    }

    public function edit(){
        $id = $this->input->post('id');
        $this->data['deptRows'] = $this->department->getDepartmentList();
        $this->data['roleData'] = $this->empRole;
        $this->data['genderData'] = $this->gender;
        $this->data['dataRow'] = $this->employee->getEmp($id);
        $this->data['descRows'] = $this->employee->getDesignation();
        $this->data['systemDesignation'] = $this->systemDesignation;
        $this->data['categoryData'] = $this->category->getCategoryList();
        $this->data['shiftData'] = $this->shiftModel->getShiftList();
        $this->data['gradeData'] = explode(',', $this->employee->getMasterOptions()->emp_grade);
        $this->load->view($this->employeeForm,$this->data);
    }

    public function delete(){
        $id = $this->input->post('id');
        if(empty($id)):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:
            $this->printJson($this->employee->delete($id));
        endif;
    }
    
    public function addEmployeeInDevice(){
        $id = $this->input->post('id');
       
        $this->data['deviceList']=$this->employee->getDeviceForEmployee();
        $this->data['dataRow'] = $this->employee->getEmp($id);
        $this->data['emp_id'] = $id;

        $this->load->view($this->employeeDevice,$this->data);
        // if(empty($id)):
        //     $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        // else:
        //     $this->printJson($this->employee->addEmployeeInDevice($id));
        // endif;
    }

    /* employee active/inactive */
    public function activeInactive(){
        $id = $this->input->post('id');
        $value = $this->input->post('is_active');
        if(empty($id)):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:
            $this->printJson($this->employee->activeInactive($id,$value));
        endif;
    }
    
    /* change password */
    public function changePassword(){
        $data = $this->input->post();
        $errorMessage = array();

        if(empty($data['old_password']))
            $errorMessage['old_password'] = "Old Password is required.";
        if(empty($data['new_password']))
            $errorMessage['new_password'] = "New Password is required.";
        if(empty($data['cpassword']))
            $errorMessage['cpassword'] = "Confirm Password is required.";
        if(!empty($data['new_password']) && !empty($data['cpassword'])):
            if($data['new_password'] != $data['cpassword'])
                $errorMessage['cpassword'] = "Confirm Password and New Password is Not match!.";
        endif;

        if(!empty($errorMessage)):
			$this->printJson(['status'=>0,'message'=>$errorMessage]);
		else:
            $id = $this->session->userdata('loginId');
			$result =  $this->employee->changePassword($id,$data);
			$this->printJson($result);
		endif;
    }

    /* employee Designation  */
    public function getDesignation(){
        $id = $this->input->post('id');
        if(empty($id)):
            $this->printJson(['status'=>0,'message'=>'Something went wrong...Please try again.']);
        else:
            $this->printJson($this->employee->getDesignation($id));
        endif;
    }

    /* employee salary */
    public function getEmpSalary(){
        $emp_id = $this->input->post('id');
        $this->data['dataRow'] = $this->employee->getEmpSalary($emp_id);
        $this->data['emp_id'] = $emp_id;
        $this->load->view($this->empSalary,$this->data);
    }

    public function updateEmpSalary(){
        $data = $this->input->post();
        $errorMessage = array();

        if(empty($data['salary_basis']))
            $errorMessage['salary_basis'] = "Salary Basis is required.";
        if(empty($data['basic_salary']))
            $errorMessage['basic_salary'] = "Basic Salary is required.";

        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $data['created_by'] = $this->session->userdata('loginId');
            $this->printJson($this->employee->saveEmpSalary($data));
        endif;
    }

    /* employee documents */
    public function getEmpDocs(){
        $emp_id = $this->input->post('id');
        $this->data['dataRow'] = $this->employee->getEmpDocs($emp_id);
        $this->data['emp_id'] = $emp_id;
        $this->load->view($this->empDocs,$this->data);
    }

    public function updateEmpDocs(){
        $data = $this->input->post();
        $errorMessage = array();

        if(empty($data['emp_id']))
            $errorMessage['emp_id'] = "Employee id is required.";
        if($_FILES['basic_ruls']['name'] != null || !empty($_FILES['basic_ruls']['name'])):
                    $this->load->library('upload');
                    $_FILES['userfile']['name']     = $_FILES['basic_ruls']['name'];
                    $_FILES['userfile']['type']     = $_FILES['basic_ruls']['type'];
                    $_FILES['userfile']['tmp_name'] = $_FILES['basic_ruls']['tmp_name'];
                    $_FILES['userfile']['error']    = $_FILES['basic_ruls']['error'];
                    $_FILES['userfile']['size']     = $_FILES['basic_ruls']['size'];
                    
                    $imagePath = realpath(APPPATH . '../assets/uploads/emp_doc/basic rules & regulation/');
                    $config = ['file_name' => time()."_basic_rules_".$data['emp_id']."_".$_FILES['userfile']['name'],'allowed_types' => '*','max_size' => 10240,'overwrite' => FALSE, 'upload_path'	=>$imagePath];
        
                    $this->upload->initialize($config);
                    if (!$this->upload->do_upload()):
                        $errorMessage['basic_ruls'] = $this->upload->display_errors();
                        $this->printJson(["status"=>0,"message"=>$errorMessage]);
                    else:
                        $uploadData = $this->upload->data();
                        $data['basic_ruls'] = $uploadData['file_name'];
                    endif;
                else:
                    unset($data['basic_ruls']);
         endif; 

         if($_FILES['aadhar_docs']['name'] != null || !empty($_FILES['aadhar_docs']['name'])):
			$this->load->library('upload');
			$_FILES['userfile']['name']     = $_FILES['aadhar_docs']['name'];
			$_FILES['userfile']['type']     = $_FILES['aadhar_docs']['type'];
			$_FILES['userfile']['tmp_name'] = $_FILES['aadhar_docs']['tmp_name'];
			$_FILES['userfile']['error']    = $_FILES['aadhar_docs']['error'];
			$_FILES['userfile']['size']     = $_FILES['aadhar_docs']['size'];
			
			$imagePath = realpath(APPPATH . '../assets/uploads/emp_doc/aadhar_docs/');
			$config = ['file_name' => time()."_aadhar_".$data['emp_id']."_".$_FILES['userfile']['name'],'allowed_types' => '*','max_size' => 10240,'overwrite' => FALSE, 'upload_path'	=>$imagePath];

			$this->upload->initialize($config);
			if (!$this->upload->do_upload()):
				$errorMessage['aadhar_docs'] = $this->upload->display_errors();
				$this->printJson(["status"=>0,"message"=>$errorMessage]);
			else:
				$uploadData = $this->upload->data();
				$data['aadhar_docs'] = $uploadData['file_name'];
			endif;
		else:
			unset($data['aadhar_docs']);
		endif; 

        if($_FILES['pan_docs']['name'] != null || !empty($_FILES['pan_docs']['name'])):
			$this->load->library('upload');
			$_FILES['userfile']['name']     = $_FILES['pan_docs']['name'];
			$_FILES['userfile']['type']     = $_FILES['pan_docs']['type'];
			$_FILES['userfile']['tmp_name'] = $_FILES['pan_docs']['tmp_name'];
			$_FILES['userfile']['error']    = $_FILES['pan_docs']['error'];
			$_FILES['userfile']['size']     = $_FILES['pan_docs']['size'];
			
			$imagePath = realpath(APPPATH . '../assets/uploads/emp_doc/pan_docs/');
			$config = ['file_name' => time()."_pan_".$data['emp_id']."_".$_FILES['userfile']['name'],'allowed_types' => '*','max_size' => 10240,'overwrite' => FALSE, 'upload_path'	=>$imagePath];

			$this->upload->initialize($config);
			if (!$this->upload->do_upload()):
				$errorMessage['pan_docs'] = $this->upload->display_errors();
				$this->printJson(["status"=>0,"message"=>$errorMessage]);
			else:
				$uploadData = $this->upload->data();
				$data['pan_docs'] = $uploadData['file_name'];
			endif;
		else:
			unset($data['pan_docs']);
		endif; 

        if($_FILES['confirm_letter_docs']['name'] != null || !empty($_FILES['confirm_letter_docs']['name'])):
			$this->load->library('upload');
			$_FILES['userfile']['name']     = $_FILES['confirm_letter_docs']['name'];
			$_FILES['userfile']['type']     = $_FILES['confirm_letter_docs']['type'];
			$_FILES['userfile']['tmp_name'] = $_FILES['confirm_letter_docs']['tmp_name'];
			$_FILES['userfile']['error']    = $_FILES['confirm_letter_docs']['error'];
			$_FILES['userfile']['size']     = $_FILES['confirm_letter_docs']['size'];
			
			$imagePath = realpath(APPPATH . '../assets/uploads/emp_doc/confirm_letter_docs/');
			$config = ['file_name' => time()."_confirm_letter_docs_".$data['emp_id']."_".$_FILES['userfile']['name'],'allowed_types' => '*','max_size' => 10240,'overwrite' => FALSE, 'upload_path'	=>$imagePath];

			$this->upload->initialize($config);
			if (!$this->upload->do_upload()):
				$errorMessage['confirm_letter_docs'] = $this->upload->display_errors();
				$this->printJson(["status"=>0,"message"=>$errorMessage]);
			else:
				$uploadData = $this->upload->data();
				$data['confirm_letter_docs'] = $uploadData['file_name'];
			endif;
		else:
			unset($data['confirm_letter_docs']);
		endif; 

        if($_FILES['emp_detail_docs']['name'] != null || !empty($_FILES['emp_detail_docs']['name'])):
			$this->load->library('upload');
			$_FILES['userfile']['name']     = $_FILES['emp_detail_docs']['name'];
			$_FILES['userfile']['type']     = $_FILES['emp_detail_docs']['type'];
			$_FILES['userfile']['tmp_name'] = $_FILES['emp_detail_docs']['tmp_name'];
			$_FILES['userfile']['error']    = $_FILES['emp_detail_docs']['error'];
			$_FILES['userfile']['size']     = $_FILES['emp_detail_docs']['size'];
			
			$imagePath = realpath(APPPATH . '../assets/uploads/emp_doc/emp_detail_docs/');
			$config = ['file_name' => time()."_emp_detail_docs_".$data['emp_id']."_".$_FILES['userfile']['name'],'allowed_types' => '*','max_size' => 10240,'overwrite' => FALSE, 'upload_path'	=>$imagePath];

			$this->upload->initialize($config);
			if (!$this->upload->do_upload()):
				$errorMessage['emp_detail_docs'] = $this->upload->display_errors();
				$this->printJson(["status"=>0,"message"=>$errorMessage]);
			else:
				$uploadData = $this->upload->data();
				$data['emp_detail_docs'] = $uploadData['file_name'];
			endif;
		else:
			unset($data['emp_detail_docs']);
		endif; 

        if($_FILES['pf_agreement_docs']['name'] != null || !empty($_FILES['pf_agreement_docs']['name'])):
			$this->load->library('upload');
			$_FILES['userfile']['name']     = $_FILES['pf_agreement_docs']['name'];
			$_FILES['userfile']['type']     = $_FILES['pf_agreement_docs']['type'];
			$_FILES['userfile']['tmp_name'] = $_FILES['pf_agreement_docs']['tmp_name'];
			$_FILES['userfile']['error']    = $_FILES['pf_agreement_docs']['error'];
			$_FILES['userfile']['size']     = $_FILES['pf_agreement_docs']['size'];
			
			$imagePath = realpath(APPPATH . '../assets/uploads/emp_doc/pf_agreement_docs/');
			$config = ['file_name' => time()."_pf_agreement_docs_".$data['emp_id']."_".$_FILES['userfile']['name'],'allowed_types' => '*','max_size' => 10240,'overwrite' => FALSE, 'upload_path'	=>$imagePath];

			$this->upload->initialize($config);
			if (!$this->upload->do_upload()):
				$errorMessage['pf_agreement_docs'] = $this->upload->display_errors();
				$this->printJson(["status"=>0,"message"=>$errorMessage]);
			else:
				$uploadData = $this->upload->data();
				$data['pf_agreement_docs'] = $uploadData['file_name'];
			endif;
		else:
			unset($data['pf_agreement_docs']);
		endif;
                

        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $data['created_by'] = $this->session->userdata('loginId');
            $this->printJson($this->employee->saveEmpDocs($data));
        endif;
    }
    
    
    /*** Update Emp Profile Picture ***/ 
    public function updateProfilePic(){
        $data = $this->input->post();
        $errorMessage = array();

        if(empty($data['emp_id']))
            $errorMessage['emp_id'] = "Employee id is required.";
        
        if($_FILES['emp_profile']['name'] != null || !empty($_FILES['emp_profile']['name'])):
            //
            $this->load->library('upload');
            $_FILES['userfile']['name']     = $_FILES['emp_profile']['name'];
            $_FILES['userfile']['type']     = $_FILES['emp_profile']['type'];
            $_FILES['userfile']['tmp_name'] = $_FILES['emp_profile']['tmp_name'];
            $_FILES['userfile']['error']    = $_FILES['emp_profile']['error'];
            $_FILES['userfile']['size']     = $_FILES['emp_profile']['size'];
            
            $imagePath = realpath(APPPATH . '../assets/uploads/emp_profile/');
            $ext = pathinfo($_FILES['emp_profile']['name'], PATHINFO_EXTENSION);
            $config = ['file_name' => $data['emp_id'].'.'.$ext,'allowed_types' => '*','max_size' => 10240,'overwrite' => FALSE, 'upload_path' => $imagePath];
            if(file_exists($config['upload_path'].'/'.$config['file_name'])) unlink($config['upload_path'].'/'.$config['file_name']);
            $this->upload->initialize($config);
            if (!$this->upload->do_upload()):
                $errorMessage['emp_profile'] = $this->upload->display_errors();
                $this->printJson(["status"=>0,"message"=>$errorMessage]);
            else:
                $uploadData = $this->upload->data();
                $data['emp_profile'] = $uploadData['file_name'];
            endif;
        else:
            $data['emp_profile'] = '';
            $errorMessage['emp_id'] = "Image Not Found.";
        endif;

        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $this->printJson($this->employee->updateProfilePic($data));
        endif;
    }

    /* employee nomination */
    public function getEmpNom(){
        $emp_id = $this->input->post('id');
        $this->data['nomData'] = $this->employee->getNominationData($emp_id);
        $this->data['genderData'] = $this->gender;
        $this->data['emp_id'] = $emp_id;
        $this->load->view($this->empNom,$this->data);
    }

    public function updateEmpNom(){
        $data = $this->input->post();
		$errorMessage = array();
		if(empty($data['nom_name'][0])){
			$errorMessage['nom_name'] = "Name is required.";
		}
		
		if(!empty($errorMessage)):
			$this->printJson(['status'=>0,'message'=>$errorMessage]);
		else:
            $data['created_by'] = $this->session->userdata('loginId');
            $this->printJson($this->employee->saveEmpNom($data));
		endif;
    }

    /* employee education detail */
    public function getEmpEdu(){
        $emp_id = $this->input->post('id');
        $this->data['eduData'] = $this->employee->getEducationData($emp_id);
        $this->data['emp_id'] = $emp_id;
        $this->load->view($this->empEdu,$this->data);
    }

    public function updateEmpEdu(){
        $data = $this->input->post();
		$errorMessage = array();
		if(empty($data['course'][0])){
			$errorMessage['course'] = "Course is required.";
		}
		
		if(!empty($errorMessage)):
			$this->printJson(['status'=>0,'message'=>$errorMessage]);
		else:
            $data['created_by'] = $this->session->userdata('loginId');
            $this->printJson($this->employee->saveEmpEdu($data));
		endif;
    }

    /* employee profile */
    public function empProfile($emp_id){
        $this->data['empData'] = $this->employee->getEmployee($emp_id);
        $this->data['empSalary'] = $this->employee->getEmpSalary($emp_id);
        $this->data['empDocs'] = $this->employee->getEmpDocs($emp_id);
        $this->data['empNom'] = $this->employee->getNominationData($emp_id);
        $this->data['empEdu'] = $this->employee->getEducationData($emp_id);
        $this->data['roleData'] = $this->empRole;
        $this->data['genderData'] = $this->gender;
        $this->data['emp_id'] = $emp_id;
        $this->data['companyInfo'] = $this->employee->getCompanyInfo();
        $this->data['docData'] = $this->employee->getEmpDocuments($emp_id);
        $this->data['deptRows'] = $this->department->getDepartmentList();
        $this->data['descRows'] = $this->employee->getDesignation();
        $this->data['systemDesignation'] = $this->systemDesignation;
        $this->data['categoryData'] = $this->category->getCategoryList();
        $this->data['gradeData'] = explode(',', $this->employee->getMasterOptions()->emp_grade);
        $this->data['dataRow'] = $this->employee->getEmp($emp_id);
        $this->data['staffData'] = $this->employee->getStaffSkill($emp_id);
        $this->data['skillData'] = $this->skillMaster->getDeptWiseSkill($this->data['dataRow']->emp_dept_id);
        $this->data['ctcFormat'] = $this->salaryStructure->getCtcFormats();
        $this->data['empFacility'] = $this->employee->getFacilityData($emp_id);
        $this->data['typeData'] = $this->employee->getTypeList();
        $this->load->view($this->profile,$this->data);
    }

    /* LeaveAuthority */
    public function getEmpLeaveAuthority(){
        $emp_id = $this->input->post('id');
        $this->data['deptRows'] = $this->department->getDepartmentList();
        $this->data['descRows'] = $this->employee->getDesignation();
        $this->data['leaveData'] = $this->employee->getLeaveHierarchy($emp_id);
        $this->data['emp_id'] = $emp_id;
        $this->load->view($this->leaveAuthority,$this->data);
    }

    public function saveLeaveAuthority(){
        $data = $this->input->post();
        $errorMessage = Array();
        if(empty($data['dept_id']))
            $errorMessage['emp_dept_id'] = " Pelase select department.";
        if(empty($data['desi_id']))
            $errorMessage['emp_designation'] = " Pelase select designation.";

        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $data['created_by'] = $this->session->userdata('loginId');
            $response = $this->employee->saveLeaveAuthority($data);
			if($response['status'] == 0):
				$this->printJson($response);
			else:
				$this->printJson($this->setLeaveAuthorityView($data['emp_id']));
			endif;
        endif;
    }

    public function setLeaveAuthorityView($emp_id){
        $leaveHierarchyData = $this->employee->getLeaveHierarchy($emp_id);
        $leaveHtml = '';$i=1;
        if (!empty($leaveHierarchyData)) :
            foreach ($leaveHierarchyData as $row) :
				$deleteParam = $row->id.','.$row->emp_id;
				$deleteButton = '<a class="btn btn-outline-danger btn-sm btn-delete" href="javascript:void(0)" onclick="deleteLeaveAuthority('.$deleteParam.');" datatip="Remove" flow="down"><i class="ti-trash"></i></a>';
                $leaveHtml .= '<tr id="'.$row->id.'">
                            <td class="text-center">'.$i++.'</td>
                            <td>'.$row->name.'</td>
                            <td>'.$row->title.'</td>
                            <td class="text-center">'.$row->priority.'</td>
                            <td>'.$deleteButton.'</td>
                        </tr>';
            endforeach;
        else :
            $leaveHtml .= '<tr><td colspan="5" class="text-center">No Data Found.</td></tr>';
        endif;
        return ['status' => 1, "leaveHtml" => $leaveHtml];
    }

    public function setLeaveApprovalPriority(){
        $data = $this->input->post();
		$errorMessage = array();		
		if(empty($data['id']))
			$errorMessage['id'] = "Item ID is required.";
		
		if(empty($errorMessage)):
			$this->printJson($this->employee->setLeaveApprovalPriority($data));			
		endif;
    }

    public function deleteLeaveAuthority(){
        $data = $this->input->post();
        $errorMessage = Array();
        if(empty($data['id']))
            $errorMessage['general']= " ID is Required";

        if(!empty($errorMessage)):
            $this->printJson(['status'=>2,'message'=>$errorMessage]);
        else:
            $response = $this->employee->deleteLeaveAuthority($data);
            $this->printJson($this->setLeaveAuthorityView($data['emp_id']));
        endif;
    }


    public function empPermission(){
        $this->data['headData']->pageUrl = "hr/employees/empPermission";
        $this->data['empList'] = $this->employee->getEmpList(['emp_role'=>'0']);
        $this->data['permission'] = $this->permission->getPermission();
        $this->load->view('hr/employee/emp_permission',$this->data);
    }

    public function savePermission(){
        $data = $this->input->post();
        $errorMessage = array();
        
        if(empty($data['emp_id']))
            $errorMessage['emp_id'] = "Employee name is required.";

        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $this->printJson($this->permission->save($data));
        endif;
    }

    public function editPermission(){
        $emp_id = $this->input->post('emp_id');
        $this->printJson($this->permission->editPermission($emp_id));
    }


    public function saveEmployeeInDevice()
    {
        $data=$this->input->post();
        if(empty($data['id'])):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:
            $this->printJson($this->employee->addEmployeeInDevice($data['id'],$data['emp_id']));
        endif;
    }
    
    public function removeEmployeeInDevice()
    {
        $data=$this->input->post();
        if(empty($data['id'])):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:
            $this->printJson($this->employee->removeEmployeeInDevice($data['id'],$data['emp_id']));
        endif;
    }
    
    public function transferEmpCode()
    {
        ini_set('max_execution_time', 0);
        $data=$this->input->post();
        if(empty($data['emp_id'])):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again1.']);
        else:
            $this->printJson($this->employee->transferEmpCode($data));
        endif;
    }
    
    // Created By Karmi @08/01/2022
    /* New employee documents */
    public function getEmpDocuments(){
        $emp_id = $this->input->post('id');
        $this->data['docData'] = $this->employee->getEmpDocuments($emp_id);
        $this->data['emp_id'] = $emp_id;
        $this->load->view($this->empDocuments,$this->data);
    }
    
    // Created By Karmi @08/01/2022
    public function saveEmpDocumentsParam(){
        $data = $this->input->post();
        //print_r($data);exit;
		$errorMessage = array();
        if(empty($data['doc_name']))
            $errorMessage['doc_name'] = "Document Name is required.";
        if(empty($data['doc_no']))
			$errorMessage['doc_no'] = "Document No is required.";
        if(empty($data['doc_type']))
			$errorMessage['doc_type'] = "Document Type is required.";

        if($_FILES['doc_file']['name'] != null || !empty($_FILES['doc_file']['name'])):
            $this->load->library('upload');
            $_FILES['userfile']['name']     = $_FILES['doc_file']['name'];
            $_FILES['userfile']['type']     = $_FILES['doc_file']['type'];
            $_FILES['userfile']['tmp_name'] = $_FILES['doc_file']['tmp_name'];
            $_FILES['userfile']['error']    = $_FILES['doc_file']['error'];
            $_FILES['userfile']['size']     = $_FILES['doc_file']['size'];
            
            $imagePath = realpath(APPPATH . '../assets/uploads/emp_documents/');
            $config = ['file_name' => time()."_doc_file_".$data['emp_id']."_".$_FILES['userfile']['name'],'allowed_types' => '*','max_size' => 10240,'overwrite' => FALSE, 'upload_path'	=>$imagePath];

            $this->upload->initialize($config);
            if (!$this->upload->do_upload()):
                $errorMessage['doc_file'] = $this->upload->display_errors();
                $this->printJson(["status"=>0,"message"=>$errorMessage]);
            else:
                $uploadData = $this->upload->data();
                $data['doc_file'] = $uploadData['file_name'];
            endif;
        else:
            unset($data['doc_file']);
        endif; 

        if(!empty($errorMessage)):
			$this->printJson(['status'=>0,'message'=>$errorMessage]);
		else:
            $data['created_by'] = $this->session->userdata('loginId');
            $this->employee->saveEmpDocumentsParam($data);
            $docData = $this->employee->getEmpDocuments($data['emp_id']);
            //print_r($docData);
            $tbodyData="";$i=1; 
            if(!empty($docData)):
                $i=1;
                foreach($docData as $row):
                    $tbodyData.= '<tr>
                                <td class="text-center">'.$i++.'</td>
                                <td class="text-center">'.$row->doc_name.'</td>
                                <td class="text-center">'.$row->doc_no.'</td>
                                <td class="text-center">'.$row->doc_type_name.'</td>
                                <td class="text-center">'.((!empty($row->doc_file))?'<a href="'.base_url('assets/uploads/emp_documents/'.$row->doc_file).'" target="_blank"><i class="fa fa-download"></i></a>':"") .'</td>
                                <td class="text-center">
                                    <button type="button" onclick="trashPreInspection('.$row->id.','.$row->emp_id.');" class="btn btn-outline-danger waves-effect waves-light btn-delete permission-remove"><i class="ti-trash"></i></button>
                                </td>
                            </tr>';
                endforeach;
            else:
                $tbodyData.= '<tr><td colspan="7" style="text-align:center;">No Data Found</td></tr>';
            endif;
			$this->printJson(['status'=>1,"tbodyData"=>$tbodyData]);
        endif;
    }

    public function deletePreInspection(){
        $data=$this->input->post();
        if(empty($data['id'])):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:
            $this->employee->deleteEmpDocuments($data['id']);
            $docData = $this->employee->getEmpDocuments($data['emp_id']);
            $tbodyData="";$i=1; 
            if(!empty($docData)):
                $i=1;
                foreach($docData as $row):
                    $tbodyData.= '<tr>
                                <td>'.$i++.'</td>
                                <td>'.$row->doc_name.'</td>
                                <td>'.$row->doc_no.'</td>
                                <td>'.$row->doc_type.'</td>
                                <td>'.((!empty($row->doc_file))?'<a href="'.base_url('assets/uploads/emp_documents/'.$row->doc_file).'" target="_blank"><i class="fa fa-download"></i></a>':"") .'</td>
                                <td class="text-center">
                                    <button type="button" onclick="trashPreInspection('.$row->id.','.$row->emp_id.');" class="btn btn-outline-danger waves-effect waves-light btn-delete permission-remove"><i class="ti-trash"></i></button>
                                </td>
                            </tr>';
                endforeach;
            else:
                $tbodyData.= '<tr><td colspan="7" style="text-align:center;">No Data Found</td></tr>';
            endif;
			$this->printJson(['status'=>1,"tbodyData"=>$tbodyData]);
        endif;
    }

    //Created By Karmi @12/01/2022 
    function printExperienceCertificate(){
		$data=$this->input->post();
        $id=$data['id'];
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
		
		$htmlHeader = '<img src="'.$this->data['letter_head'].'" class="img">';
		$htmlFooter = '';
		
		$mpdf = $this->m_pdf->load();
		$pdfFileName='DC-REG-'.$id.'.pdf';
		$stylesheet = file_get_contents(base_url('assets/extra-libs/datatables.net-bs4/css/dataTables.bootstrap4.css'));
		$stylesheet = file_get_contents(base_url('assets/css/style.css?v='.time()));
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
	
	public function getCtc(){
        $emp_id = $this->input->post('id');
        $this->data['dataRow'] = $this->employee->getEmpSalary($emp_id);
        $this->data['emp_id'] = $emp_id;
        $this->load->view($this->empCtc,$this->data);
    }

    public function updateCtc(){
        $data = $this->input->post();
        $errorMessage = array();
		if(empty($data['ctc']))
			$errorMessage['ctc'] = "C.T.C. is required.";
        if(empty($data['basic_salary']))
			$errorMessage['basic_salary'] = "Basic Salary is required.";
        if(empty($data['effect_start']))
			$errorMessage['effect_start'] = "Effect Start is required.";
		
		if(!empty($errorMessage)):
			$this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $data['created_by'] = $this->session->userdata('loginId');
            $this->printJson($this->employee->saveEmpCtc($data));
        endif;
    }
    
    public function empRelive(){
        $data=$this->input->post();
        $this->data['dataRow']=new stdClass();
        $this->data['dataRow']->id=$data['id'];
        $this->data['dataRow']->is_delete=2;
        $this->load->view($this->empRelieveRejoin,$this->data);
    }

    public function saveEmpRelieve(){ 
        $data = $this->input->post();
		$errorMessage = array();
        if($data['is_delete']==2){
            if(empty($data['emp_relieve_date'])){
                $errorMessage['emp_relieve_date'] = "Relieve Date is required.";
            }
            if(empty($data['reason'])){
                $errorMessage['reason'] = "Reason is required.";
            }
        }else{
            if(empty($data['emp_joining_date'])){
                $errorMessage['emp_joining_date'] = "ReJoining Date is required.";
            }
        }
		if(!empty($errorMessage)):
			$this->printJson(['status'=>0,'message'=>$errorMessage]);
		else:
            $data['created_by'] = $this->session->userdata('loginId');
            $this->printJson($this->employee->saveEmpReliveJoinData($data));
		endif;
    }

   
    public function getRelievedEmpDTRows(){
        $result = $this->employee->getRelievedEmpDTRows($this->input->post());
        $sendData = array();$i=1;$count=0;
		foreach($result['data'] as $row):              
			$value = ($row->is_active == 1)?0:1;
			$checked = ($row->is_active == 1)?"checked":"";
			if($row->emp_role!=1):
				$count = 1;
				$row->active_html = '<input type="checkbox" id="activeInactive'.$i.'" class="bt-switch activeInactive permission-modify" data-on-color="success"  data-off-color="danger" data-on-text="Active" data-off-text="Inactive" data-id="'.$row->id.'" data-val="'.$value.'" data-row_id="'.$i.'" '.$checked.'>';
			else:
				$row->active_html = '<input type="checkbox" id="activeInactive'.$i.'" class="bt-switch activeInactive permission-modify" data-on-color="success"  data-off-color="danger" data-on-text="Active" data-off-text="Inactive" data-id="'.$row->id.'" data-val="'.$value.'" data-row_id="'.$i.'" '.$checked.'>';
			endif;
			$row->sr_no = $i++; 
			
			//Meghavi
			$optionStatus = $this->employee->checkEmployeeStatus($row->id);
			$row->salary = (!empty($optionStatus->salary)) ? '<i class="fa fa-check text-primary"></i>' : '';
			$row->document = (!empty($optionStatus->document)) ? '<i class="fa fa-check text-primary"></i>' : '';
			$row->nomination = (!empty($optionStatus->nomination)) ? '<i class="fa fa-check text-primary"></i>' : '';
			$row->education = (!empty($optionStatus->education)) ? '<i class="fa fa-check text-primary"></i>' : '';
			$row->leave = (!empty($optionStatus->leave)) ? '<i class="fa fa-check text-primary"></i>' : '';
			
			//$row->emp_role = $this->empRole[$row->emp_role];         
			$sendData[] = getEmpRelievedData($row);
		endforeach;
		
        $result['data'] = $sendData;
        $this->printJson($result);
    }

    public function empRelievedList(){
        $this->data['tableHeader'] = getHrDtHeader('relievedEmployee');
        $this->load->view($this->relieved_emp_list,$this->data);
    }
    
    public function empRejoin(){
        $data=$this->input->post();
        $this->data['dataRow']=new stdClass();
        $this->data['dataRow']->id=$data['id'];
        $this->data['dataRow']->is_delete=0;
        $this->load->view($this->empRelieveRejoin,$this->data);
    }
	
    /* employee I-Card */
    public function icard($emp_id){
        $this->data['empData'] = $this->employee->getEmployee($emp_id);
        $this->data['empSalary'] = $this->employee->getEmpSalary($emp_id);
        $this->data['empDocs'] = $this->employee->getEmpDocs($emp_id);
        $this->data['empNom'] = $this->employee->getNominationData($emp_id);
        $this->data['empEdu'] = $this->employee->getEducationData($emp_id);
        $this->data['roleData'] = $this->empRole;
        $this->data['genderData'] = $this->gender;
        $this->data['emp_id'] = $emp_id;
        $this->data['docData'] = $this->employee->getEmpDocuments($emp_id);
        $this->data['deptRows'] = $this->department->getDepartmentList();
        $this->data['descRows'] = $this->employee->getDesignation();
        $this->data['companyInfo'] = $this->employee->getCompanyInfo();
        $this->data['systemDesignation'] = $this->systemDesignation;
        $this->data['categoryData'] = $this->category->getCategoryList();
        $this->data['gradeData'] = explode(',', $this->employee->getMasterOptions()->emp_grade);
        $this->data['dataRow'] = $this->employee->getEmp($emp_id);
        $this->load->view($this->icard,$this->data);
    }
    
    public function updateStaffSkill(){
        $data = $this->input->post(); 
        $errorMessage = array();

        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $data['created_by'] = $this->session->userdata('loginId');
            $this->printJson($this->employee->updateStaffSkill($data));
        endif;
    }
    
    public function saveSalary(){
        $data = $this->input->post();
        $errorMessage = array();
        if(empty($data['ctc_emp_id']))
            $errorMessage['ctc_emp_id'] = "Employee is required.";
        if(empty($data['salary_actual']))
            $errorMessage['salary_actual'] = "Actual Salary is required.";
     
		
        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $this->printJson($this->employee->saveSalary($data));
        endif;
    }
	
    public function calculateCTC(){
        $postData = $this->input->post(); 
        $errorMessage = array();
		if(empty($postData['ctc_emp_id']))
            $errorMessage['ctc_emp_id'] = "Emp ID Required";
		if(empty($postData['ctc_format']))
            $errorMessage['ctc_format'] = "CTC Format Required";
		if(empty($postData['ctc_amount']))
            $errorMessage['ctc_amount'] = "Amount Required";
		
        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $ctcData = $this->salaryStructure->getCtcFromat($postData['ctc_format']);
			$salaryHeadData = $this->salaryStructure->getSalaryHeadsOnCtcFormat($postData['ctc_format']);
			
			$ctcAmt = $postData['ctc_amount'];$gross_salary=0;
			$basic_salary = round((($ctcAmt * $ctcData->basic_da)/100));
			if($basic_salary < $ctcData->min_wages){$basic_salary = $ctcData->min_wages;}
			$hra = ($ctcData->hra > 0) ? round((($basic_salary * $ctcData->hra)/100)) : 0;
					
            $postData['salary_duration'] = $ctcData->salary_duration;
            $ctcStructure = '<table class="table table-bordered align-items-center">';
			$ctcStructure .= '<thead class="thead-info"><tr>';
				$ctcStructure .= '<th>Fixed Components</th>';
            if($postData['salary_duration'] == "M"):
				$ctcStructure .= '<th>Annual</th>';
            endif;
				$ctcStructure .= '<th>Monthly </th>';
				//$ctcStructure .= '<th>Hourly </th>';
			$ctcStructure .= '</tr></thead><tbody>';
			
			$ctcAmt = $postData['ctc_amount'];
			$grossEarn = '';$genEarn = '';$grossDed = '';
			$grossEarnTotal = $basic_salary + $hra;$genEarnTotal = 0;$grossDedTotal = 0;
            $headAmount = array();$calculationAmt = array();
			
			$grossEarn .= '<tr><td>Basic + DA</td>';
			if($postData['salary_duration'] == "M"):
				$grossEarn .= '<td>'.round($basic_salary * 12).'</td>';
			endif;
			$grossEarn .= '<td>'.round($basic_salary).'</td></tr>';
			if($hra > 0 )
			{
				$grossEarn .= '<tr><td>HRA</td>';
				if($postData['salary_duration'] == "M"):
					$grossEarn .= '<td>'.round($hra * 12).'</td>';
				endif;
				$grossEarn .= '<td>'.round($hra).'</td></tr>';
			}
			
			$grossCTC = $grossEarnTotal; $autoHeads = array(); $dataRow = array();
			if(!empty($salaryHeadData)){  
				foreach($salaryHeadData as $row){
					$monthlyAmt = 0;
					if(!empty($row->cal_on)):
						$calON = 0;
						if($row->cal_on == 1){$calON = $ctcAmt;} // ON CTC
						if($row->cal_on == 2){$calON = $basic_salary;} // ON BASIC SALARY
						if($row->cal_on == 3){$calON = $grossCTC;} // ON GROSS SALARY
					
						if($row->cal_method == 1):
							$monthlyAmt = round((($row->cal_value * $calON)/100),2);
						elseif($row->cal_method == 2):
							$monthlyAmt = round($row->cal_value,2);
						endif;
						$headAmount[$row->id] = ($monthlyAmt * $row->type);
					else:
					    $autoHeads[$row->id] = $row->type;
					    $headAmount[$row->id] = 0;
					endif;
					
					$grossCTC += ($row->parent_head == 1 || $row->parent_head == 2)?round($headAmount[$row->id]):0;

                    switch($row->parent_head){
                        case 1:
                            $grossEarnTotal += round($headAmount[$row->id]);break;
                        case 2:
                            $genEarnTotal += round($headAmount[$row->id]);break;
                        case 3:
                            $grossDedTotal += round($headAmount[$row->id]);break;
                    }
					
					$dataRow[$row->id] = [
					    'head_name' => $row->head_name,
					    'parent_head' => $row->parent_head,
					    'head_amount' => round($headAmount[$row->id])
					];
				}
			}
            
            // Calculate Gratuity
            if($ctcData->gratuity_days > 0):
				$gratuityAmount = round((($basic_salary * $ctcData->gratuity_per)/$ctcData->gratuity_days)/12,-1);

				if(!empty($gratuityAmount)):
					$gratuityAmount = (ceil($gratuityAmount/50) * 50);
					
					$dataRow['gratuity'] = [
					    'head_name' => "Gratuity",
					    'parent_head' => 2,
					    'head_amount' => $gratuityAmount
					];
					$grossCTC += $gratuityAmount;
					$genEarnTotal += round($gratuityAmount);
				endif;
            endif;
			
			// Calculate Employer Provident Fund
			$pfAmount = 0;$npf = 0;$pfAmt = 0;
            if($ctcData->pf_status > 0):
				$pfON = ($grossEarnTotal + ($ctcAmt - $grossCTC)) - $hra;
				$pfAmt = $this->calcPF($pfON,$ctcData->pf_per);
				while($npf != $pfAmt){					
					$pfON = ($grossEarnTotal + ($ctcAmt - $grossCTC)) - $hra;
					$pfAmt = $this->calcPF($pfON,$ctcData->pf_per);
					
					$grossCTC += $pfAmt;
					$genEarnTotal += round($pfAmt);
					$grossDedTotal += round(($pfAmt * -1));
					$diffAmt = $ctcAmt - $grossCTC;
					$grossEarnTotal += $diffAmt;
					//$pfON = ($grossEarnTotal + ($ctcAmt - $grossCTC)) - $hra;
					$npf = round(($pfON * $ctcData->pf_per)/100);
				}
				$pfAmount = $pfAmt;
            endif;
            
            $diffAmount = $ctcAmt - $grossCTC;
			
			foreach($autoHeads as $headId => $type):
			    $dataRow[$headId]['head_amount'] = round(($diffAmount / count($autoHeads)) * $type); 
			endforeach;
            $grossEarnTotal += $diffAmount;
			
			// Final PF
			if($pfAmount > 0):				
				$dataRow['pfe'] = [
					'head_name' => "Employer Provident Fund @ 12%",
					'parent_head' => 2,
					'head_amount' => $pfAmount
				];
				
				$dataRow['pfd'] = [
					'head_name' => "Employer Provident Fund @ 12%",
					'parent_head' => 3,
					'head_amount' => round($pfAmount)
				];
				
            endif;
            
            // Calculate Profession Tax
            $professionTax = $this->salaryStructure->getProfessionTaxBaseOnGrossSalary($grossEarnTotal);
            if(!empty($professionTax)){
                $dataRow['pt'] = [
				    'head_name' => "Profession Tax",
				    'parent_head' => 3,
				    'head_amount' => $professionTax->amount
				];
                $grossDedTotal += round(($professionTax->amount * -1));
            }	
            
			foreach($dataRow as $key => $row):
			    switch($row['parent_head']){
                    case 1:
                        $grossEarn .= '<tr><td>'.$row['head_name'].'</td>';
                        if($postData['salary_duration'] == "M"):
                            $grossEarn .= '<td>'.round($row['head_amount'] * 12).'</td>';
                        endif;
                        $grossEarn .= '<td>'.round($row['head_amount']).'</td></tr>';
                        break;
                    case 2:
                        $genEarn .= '<tr><td>'.$row['head_name'].'</td>';
                        if($postData['salary_duration'] == "M"):
                            $genEarn .= '<td>'.round($row['head_amount'] * 12).'</td>';
                        endif;
                        $genEarn .= '<td>'.round($row['head_amount']).'</td></tr>';
                        break;
                    case 3:
                        $grossDed .= '<tr><td>'.$row['head_name'].'</td>';
                        if($postData['salary_duration'] == "M"):
                            $grossDed .= '<td>'.round(abs($row['head_amount'] * 12)).'</td>';
                        endif;
                        $grossDed .= '<td>'.round(abs($row['head_amount'])).'</td></tr>';
                        break;
                }
			endforeach;

            $netPayTotal = round($genEarnTotal+$grossEarnTotal+$grossDedTotal);
            //print_r($headAmount);exit;

            if($grossEarnTotal > 0):
                $grossEarn .= '<tr class="bg-light">';
                    $grossEarn .= '<th>Gross Salary Total</th>';
                    if($postData['salary_duration'] == "M"):
                        $grossEarn .= '<th>'.($grossEarnTotal * 12).'</th>';
                    endif;
                    $grossEarn .= '<th>'.$grossEarnTotal.'</th>';
                $grossEarn .= '</tr>';
            endif;
            if($genEarnTotal > 0):
                $genEarn .= '<tr class="bg-light">';
                    $genEarn .= '<th>Grand Total - CTC</th>';
                    if($postData['salary_duration'] == "M"):
                        $genEarn .= '<th>'.(($genEarnTotal+$grossEarnTotal) * 12).'</th>';
                    endif;
                    $genEarn .= '<th>'.($genEarnTotal+$grossEarnTotal).'</th>';
                $genEarn .= '</tr>';
            endif;
            if($grossDedTotal > 0):
                $grossDed .= '<tr class="bg-light">';
                    $grossDed .= '<th>Gross Deduction</th>';
                    if($postData['salary_duration'] == "M"):
                        $grossDed .= '<th>'.(abs($grossDedTotal) * 12).'</th>';
                    endif;
                    $grossDed .= '<th>'.abs($grossDedTotal).'</th>';
                $grossDed .= '</tr>';
            endif;
			$netPay = '<tr class="bg-light-info">';
				$netPay .= '<th>On Hand Salary</th>';
                if($postData['salary_duration'] == "M"):
                    $netPay .= '<th>'.($netPayTotal * 12).'</th>';
                endif;
                $netPay .= '<th>'.$netPayTotal.'</th>';
			$netPay .= '</tr>';
			$ctcStructure .= $grossEarn.$genEarn.$grossDed.$netPay.'</tbody></table>';
		
			// Save CTC to Employee Master
			
			$empData = [
				'id'=>$postData['ctc_emp_id'],
				'ctc_format' => $postData['ctc_format'],
				'ctc_amount' => $postData['ctc_amount'],
				'salary_duration' => $postData['salary_duration'],
				//'month_hours' => $postData['month_hours'],
				'updated_by' => $this->loginId
			];
			$this->employee->saveEmpSalary($empData);
			
            $this->printJson(['status'=>1,'ctcStructure'=>$ctcStructure]);
        endif;
    }
	
	public function calcPF($pfON,$pf_per){
		return round(($pfON * $pf_per)/100);
	}
	
	
    // Emp Facility *Created By Meghavi @22/12/22*
    public function updateEmpFacility(){
        $data = $this->input->post();
        $errorMessage = array();
        if(empty($data['issue_date'])){
            $errorMessage['issue_date'] = "Issue Date is required.";
        }
        if(empty($data['type'])){
            $errorMessage['type'] = "Type is required.";
        }
        
        if(!empty($errorMessage)):
            $this->printJson(['status'=>0,'message'=>$errorMessage]);
        else:
            $data['created_by'] = $this->session->userdata('loginId');
            $this->employee->saveEmpFacility($data);

            $empFacility = $this->employee->getFacilityData($data['emp_id']);
            $tbodyData="";$i=1; 
            if(!empty($empFacility)):
                $i=1;
                foreach($empFacility as $row):
                 
                    $tbodyData.= '<tr>
                                <td>' . $i++ . '</td>
                                <td>' .(formatDate($row->issue_date)). '</td>
                                <td>' . $row->remark . '</td>
                                <td>' . $row->specs . '</td>
                                <td>' . $row->description . ' </td>
                                <td class="text-center">
                                    <button type="button" onclick="trashEmpFacility('.$row->id.','.$row->emp_id.');" class="btn btn-outline-danger waves-effect waves-light btn-delete permission-remove"><i class="ti-trash"></i></button>
                                </td>
                            </tr>';
                endforeach;
            else:
                $tbodyData.= '<tr><td colspan="6" style="text-align:center;">No Data Found</td></tr>';
            endif;
            $this->printJson(['status'=>1,"tbodyData"=>$tbodyData]);
        endif;
    }                 
    
    // Emp Facility *Created By Meghavi @22/12/22*
    public function deleteEmpFacility(){
        $data=$this->input->post();
        if(empty($data['id'])):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:
            $this->employee->deleteEmpFacility($data['id']);
            $empFacility = $this->employee->getFacilityData($data['emp_id']);
            $tbodyData="";$i=1; 
            if(!empty($empFacility)):
                $i=1;
                foreach($empFacility as $row):
                    $tbodyData.= '<tr>
                                <td>' . $i++ . '</td>
                                <td>' . (formatDate($row->issue_date)) . '</td>
                                <td>' . $row->type . '</td>
                                <td>' . $row->specs . '</td>
                                <td>' . $row->description . ' </td>
                                <td class="text-center">
                                    <button type="button" onclick="trashEmpFacility('.$row->id.','.$row->emp_id.');" class="btn btn-outline-danger waves-effect waves-light btn-delete permission-remove"><i class="ti-trash"></i></button>
                                </td>
                            </tr>';
                endforeach;
            else:
                $tbodyData.= '<tr><td colspan="6" style="text-align:center;">No Data Found</td></tr>';
            endif;
            $this->printJson(['status'=>1,"tbodyData"=>$tbodyData]);
        endif;
    }
    
    public function changeEmpPsw(){
        $id = $this->input->post('id');
        if(empty($id)):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:
            $this->printJson($this->employee->changeEmpPsw($id));
        endif;
    }
    
    public function getNewEmpCode(){
        $emp_cat = $this->input->post('emp_cat');
        if(empty($emp_cat)):
            $this->printJson(['status'=>0,'message'=>'Somthing went wrong...Please try again.']);
        else:
            $this->printJson($this->employee->getNewEmpCode($emp_cat));
        endif;
    }
    
    function empPrint($id){
		$this->data['empData'] = $empData = $this->employee->getEmp($id);
		$this->data['companyData'] = $this->employee->getCompanyInfo();
		$response="";
		$logo=base_url('assets/images/logo.png');
		$this->data['letter_head']=base_url('assets/images/letterhead-top.png');
		$letter2 = $this->load->view('hr/employee/emp_print',$this->data,true);
		
		$htmlHeader = '<img src="'.$this->data['letter_head'].'" class="img">';
		
        $htmlFooter = '<table class="table top-table" style="margin-top:10px;border-top:1px solid #545454;border-bottom:1px solid #000000;">
						<tr>
							<td style="width:50%;" rowspan="3"></td>
							<th colspan="2">For, '.$this->data['empData']->emp_name.'</th>
						</tr>
						<tr>';              
        //$pdfData = $htmlHeader.$pdfData;
        
        $letter1 = '<div style="width:100%;padding-left:2rem;padding-right:2rem;">
                        <div class="row"><div class="text-right col-md-12"><b>DATED: '.date("d.m.Y").'</b></div></div>
                        <p> TO.<br>BANK OF INDIA <br> METODA GIDC <br> TAL. LODHIKA, <br> RAJKOT-360 021(GUJARAT) </p>
                        
                        <p>Kind Attend. Branch Manager <br><br> Dear Sir,</p>
                        
                        <p style="text-indent:1rem;text-align:justify;line-height:1.7rem;">
                            <b>'.$empData->emp_name.'</b> 
                            is presently working in our factory since 01 Month and also residing at the Factory
                            staff Quarter. This letter is given only for Residential Proof of the said person to open the bank account in your
                            Branch.<br>
                            We are not responsible for any other activity of this Account Holder related to account you open.
                        </p>
                        <table style="width:100%;margin-top:50mm;">
                            <tr>
                                <td style="width:50%;"><b>01. '.$empData->emp_name.'</b></td>
                                <th>sign</th>
                            </tr>
                        </table>
                        <br>
                        <p style="line-height:1.7rem;">Thanking You.<br>Yours Fathifully</p>
                    </div>';
        
		$mpdf = new \Mpdf\Mpdf();
		$pdfFileName='BANK-ACCOUNT-'.$id.'.pdf';
		$stylesheet = file_get_contents(base_url('assets/css/style.css?v='.time()));
		$stylesheet = file_get_contents(base_url('assets/css/pdf_style.css'));
		$mpdf->WriteHTML($stylesheet,1);
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->SetWatermarkImage($logo,0.03,array(120,60));
		$mpdf->showWatermarkImage = true;
		$mpdf->SetHTMLHeader($htmlHeader);
		$mpdf->AddPage('P','','','','',3,3,45,3,3,3,'','','','','','','','','','A4-P');
		$mpdf->WriteHTML($letter1);
		$mpdf->AddPage('P','','','','',3,3,40,3,3,3,'','','','','','','','','','A4-P');
		$mpdf->WriteHTML($letter2);
		$mpdf->Output($pdfFileName,'I');
	}
}
?>