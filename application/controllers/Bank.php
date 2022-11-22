<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Bank extends CI_Controller {
 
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
		if( $i1 == 'bank-list' ){
			$this->load->model('m_bank');
            echo json_encode($this->m_bank->Bank_List());
		}
		else if( $i1 == 'get-form-bank-info'){
			$this->load->model('m_bank');
            echo json_encode($this->m_bank->Get_Form_Bank_Info());
		}
		else if( $i1 == 'submit-bank'){
			$this->load->model('m_bank');
            echo json_encode($this->m_bank->Submit_Bank());
		}     
	}

}