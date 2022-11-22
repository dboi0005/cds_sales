<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Deposit extends CI_Controller {
 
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
		if( $i1 == 'deposit-list' ){
			$this->load->model('m_deposit'); 
            echo json_encode($this->m_deposit->Deposit_List());   
		}
		else if( $i1 == 'submit-deposit'){
			$this->load->model('m_deposit');
            echo json_encode($this->m_deposit->Submit_Deposit());
		}
		else if( $i1 == 'submit-file-upload'){
			$this->load->model('m_deposit'); 
            echo json_encode($this->m_deposit->Submit_File_Upload());
		}  
		else if( $i1 == 'get-form-deposit-info'){
			$this->load->model('m_deposit');
            echo json_encode($this->m_deposit->Get_Form_Deposit_Info());
		} 
		else if( $i1 == 'get-form-dropdown-or-no'){
			$this->load->model('m_deposit');
            echo json_encode($this->m_deposit->Get_Form_Dropdown_OR_No());
		}
		else if( $i1 == 'get-form-dropdown-sales'){
			$this->load->model('m_deposit');
            echo json_encode($this->m_deposit->Get_Form_Dropdown_Sales());
		}
		else if( $i1 == 'payment-no-list'){
			$this->load->model('m_deposit');
            echo json_encode($this->m_deposit->Payment_No_List());
		}
		else if( $i1 == 'get-form-dropdown-users'){
			$this->load->model('m_deposit');
            echo json_encode($this->m_deposit->Get_Form_Dropdown_Users()); 
		}
		else if( $i1 == 'get-payment-amount'){
			$this->load->model('m_deposit');
            echo json_encode($this->m_deposit->Get_Payment_Amount()); 
		}
	} 

}