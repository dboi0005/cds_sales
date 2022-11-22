<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Account extends CI_Controller {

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
		if( $i1 == 'get-form-account-info' ){
			$this->load->model('m_account');
            echo json_encode($this->m_account->Get_Form_Account_Info());
		}		
		else if( $i1 == 'submit-account'){
			$this->load->model('m_account');
            echo json_encode($this->m_account->Submit_Account());
		}
		else if( $i1 == 'forgot-password'){
			$this->load->model('m_account');
            echo json_encode($this->m_account->Forgot_Password());
		}   
     
	}

}