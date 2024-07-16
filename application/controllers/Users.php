<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends CI_Controller {

	public function index($i1='', $i2='', $i3='', $i4='', $i5=''){
		// already login with session
		if( isset($this->session->USERID) ){

			if( $this->session->POSITION == 'ADMINISTRATOR' ){
				$this->Admin($i1, $i2, $i3, $i4, $i5);
			}
			else{
				$this->Client($i1, $i2, $i3, $i4, $i5);
			}
		}	
		else{
			// no session / sample			
			$this->Client($i1, $i2, $i3, $i4, $i5);
		}
	}

	private function Admin($i1, $i2, $i3, $i4, $i5){

	}


	private function Client($i1, $i2, $i3, $i4, $i5){

		if( $i1 == 'search' ){ 
			$this->load->model('m_users');
            echo json_encode($this->m_users->Search());
		}
		else if( $i1 == 'list' ){
			$this->load->model('m_users');
            echo json_encode($this->m_users->List1());
		}
		else if( $i1 == 'form' && is_numeric($i2)){
			$this->load->model('m_users');
			echo json_encode($this->m_users->Form($i2)); 
		}
		else if( $i1 == 'submit-form'){
			$this->load->model('m_users');
			echo json_encode($this->m_users->Submit_Form()); 
		}
		else if( $i1 == 'submit-reset-password'){
			$this->load->model('m_users');
			echo json_encode($this->m_users->Submit_Reset_Password()); 
		}

		// ============ below is deprecated 

		
		else if( $i1 == 'users-list' ){
			$this->load->model('m_users');
            echo json_encode($this->m_users->Users_List());
		}
		else if( $i1 == 'username-list' ){
			$this->load->model('m_users');
            echo json_encode($this->m_users->Username_List());
		}
		else if( $i1 == 'get-form-users-info' ){
			$this->load->model('m_users');
            echo json_encode($this->m_users->Get_Form_Users_Info());
		}		
		else if( $i1 == 'get-form-dropdown-usercategories-info' ){
			$this->load->model('m_users');
            echo json_encode($this->m_users->Get_Form_Dropdown_Usercategories_Info());
		}
		else if( $i1 == 'submit-users' ){
			$this->load->model('m_users');
            echo json_encode($this->m_users->Submit_Users());
		}
		else if( $i1 == 'submit-reset-pass-users' ){
			$this->load->model('m_users');
            echo json_encode($this->m_users->Submit_Reset_Pass_Users());
		}  
     
	}

}