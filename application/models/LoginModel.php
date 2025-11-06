<?php
class LoginModel extends CI_Model{

	private $employeeMaster = "employee_master";
    private $empRole = ["1"=>"Admin","2"=>"Production Manager","3"=>"Accountant","4"=>"Sales Manager","5"=>"Purchase Manager","6"=>"Employee"];

	public function checkAuth($data){
		$result = $this->db->where('emp_code',$data['user_name'])->where('emp_password',md5($data['password']))->where('is_delete',0)->get($this->employeeMaster);
		
		if($result->num_rows() == 1):
			$resData = $result->row();
			if($resData->is_block == 1):
				return ['status'=>0,'message'=>'Your Account is Blocked. Please Contact Your Admin.'];
			else:
				if($resData->is_active == 0):
					return ['status'=>0,'message'=>'Your Account is Inactive. Please Contact Your Admin.'];
				else:
					$fyData=$this->db->where('is_active',1)->get('financial_year')->row();
					$locationMaster = $this->db->where('is_delete',0)->get('location_master')->result();
					
					if(!empty($locationMaster))
					{
					    foreach($locationMaster as $row)
					    {
					        switch($row->store_type)
					        {
					            case 1 : $this->session->set_userdata('RTD_STORE',$row);break;
					            case 2 :$this->session->set_userdata('WIP_STORE',$row);break;
					            case 3 : $this->session->set_userdata('PROD_STORE',$row);break;
					            case 4 : $this->session->set_userdata('SCRAP_STORE',$row);break;
					            case 5 : $this->session->set_userdata('GIR_STORE',$row);break;
					            case 6 : $this->session->set_userdata('INSP_STORE',$row);break;
					            case 7 : $this->session->set_userdata('REGRIND_STORE',$row);break;
					            case 8 : $this->session->set_userdata('JOBW_STORE',$row);break;
					            case 9 : $this->session->set_userdata('SEM_FG_STORE',$row);break;
					            case 10 : $this->session->set_userdata('RM_ALLOT_STORE',$row);break;
					            case 11 : $this->session->set_userdata('ALLOT_RM_STORE',$row);break;
					            case 12 : $this->session->set_userdata('RCV_RM_STORE',$row);break;
					            case 14 : $this->session->set_userdata('PDI_STORE',$row);break;
					            case 15 : $this->session->set_userdata('PACK_MTR_STORE',$row);break;
					            case 16 : $this->session->set_userdata('MISPLACED_STORE',$row);break;
					            case 17 : $this->session->set_userdata('SUPLY_REJ_STORE',$row);break;
					        }
					        /*switch($row->process_type)
					        {
					            case 1 : $this->session->set_userdata('FIR_PROCESS',$row);break;
					            case 2 : $this->session->set_userdata('PDI_PROCESS',$row);break;
					            case 3 : $this->session->set_userdata('DISP_PROCESS',$row);break;
					            case 4 : $this->session->set_userdata('PACK_PROCESS',$row);break;
					        }*/
					    }
					}

					//update fcm notification token
					if(isset($data['web_push_token'])):
						$this->db->where('id',$resData->id);
						$this->db->update($this->employeeMaster,['web_push_token'=>$data['web_push_token']]);
					endif;
					
					//update fcm notification token
					if(isset($data['app_push_token'])):
						$this->db->where('id',$resData->id);
						$this->db->update($this->employeeMaster,['app_push_token'=>$data['app_push_token']]);
					endif;

					$this->session->set_userdata('LoginOk','login success');
					$this->session->set_userdata('loginId',$resData->id);
					$this->session->set_userdata('role',$resData->emp_role);
					$empRole=$resData->emp_role;
					if($resData->emp_role == -1){$empRole= 1;}
					$this->session->set_userdata('roleName',$this->empRole[$empRole]);
					$this->session->set_userdata('emp_name',$resData->emp_name);
					$this->session->set_userdata('emp_dept_id',$resData->emp_dept_id);
					
					$startDate = $fyData->start_date;
					$endDate = $fyData->end_date;
					$cyear  = date("Y-m-d H:i:s",strtotime("01-04-".date("Y")." 00:00:00")).' AND '.date("Y-m-d H:i:s",strtotime("31-03-".((int)date("Y") + 1)." 23:59:59"));
					$this->session->set_userdata('currentYear',$cyear);
					$this->session->set_userdata('financialYear',$fyData->financial_year);
					$this->session->set_userdata('isActiveYear',$fyData->close_status);
					$this->session->set_userdata('shortYear',$fyData->year);
					$this->session->set_userdata('startYear',$fyData->start_year);
					$this->session->set_userdata('endYear',$fyData->end_year);
					$this->session->set_userdata('startDate',$startDate);
					$this->session->set_userdata('endDate',$endDate);
					$this->session->set_userdata('currentFormDate',date('d-m-Y'));
				    
					if($data['fyear'] != $cyear):
						$this->session->set_userdata('currentFormDate',date('d-m-Y',strtotime($endDate)));
					endif;
					
					return ['status'=>1,'message'=>'Login Success.'];
				endif;
			endif;
		else:
			return ['status'=>0,'message'=>"Invalid Username or Password."];
		endif;
	}

	public function setFinancialYear($year){
		$fyData=$this->db->where('financial_year',$year)->get('financial_year')->row();
		$startDate = $fyData->start_date;
		$endDate = $fyData->end_date;
		$cyear  = date("Y-m-d H:i:s",strtotime("01-04-".date("Y")." 00:00:00")).' AND '.date("Y-m-d H:i:s",strtotime("31-03-".((int)date("Y") + 1)." 23:59:59"));
		$this->session->set_userdata('currentYear',$cyear);
		$this->session->set_userdata('financialYear',$fyData->financial_year);
		$this->session->set_userdata('isActiveYear',$fyData->close_status);
		
		$this->session->set_userdata('shortYear',$fyData->year);
		$this->session->set_userdata('startYear',$fyData->start_year);
		$this->session->set_userdata('endYear',$fyData->end_year);
		$this->session->set_userdata('startDate',$startDate);
		$this->session->set_userdata('endDate',$endDate);
		$this->session->set_userdata('currentFormDate',date('d-m-Y'));
		return true;
	}

}
?>