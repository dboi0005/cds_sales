<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment extends CI_Controller {
 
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
		if( $i1 == 'payment-list' ){
			$this->load->model('m_payment');
            echo json_encode($this->m_payment->Payment_List());   
		} 
		else if( $i1 == 'submit-payment'){
			$this->load->model('m_payment');
            echo json_encode($this->m_payment->Submit_Payment());
		}
		else if( $i1 == 'submit-file-upload'){
			$this->load->model('m_payment'); 
            echo json_encode($this->m_payment->Submit_File_Upload());
		}   
		else if( $i1 == 'get-form-payment-info'){
			$this->load->model('m_payment');
            echo json_encode($this->m_payment->Get_Form_Payment_Info());
		}
		else if( $i1 == 'get-form-dropdown-or-no'){
			$this->load->model('m_payment');
            echo json_encode($this->m_payment->Get_Form_Dropdown_OR_No()); 
		}
		else if( $i1 == 'get-form-dropdown-sales'){
			$this->load->model('m_payment');
            echo json_encode($this->m_payment->Get_Form_Dropdown_Sales());
		}
		else if( $i1 == 'get-form-dropdown-bank'){
			$this->load->model('m_payment');
            echo json_encode($this->m_payment->Get_Form_Dropdown_Bank());
		}
		else if( $i1 == 'identify-or-no'){
			$this->load->model('m_payment');
            echo json_encode($this->m_payment->Indentify_OR_No());
		}
		else if( $i1 == 'payment-detail-cancel'){
			$this->load->model('m_payment');
            echo json_encode($this->m_payment->Payment_Detail_Cancel());
		}

	}
 
}  