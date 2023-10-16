<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Receipt extends CI_Controller {
 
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
			$this->load->model('m_receipt');
			echo json_encode($this->m_receipt->Search()); 
		}
		else if( $i1 == 'list-customer-invoice' ){
			$this->load->model('m_receipt');
			echo json_encode($this->m_receipt->List_Customer_Invoice()); 
		}
		else if( $i1 == 'form' && is_numeric($i2)){
			$this->load->model('m_receipt');
			echo json_encode($this->m_receipt->Form($i2)); 
		}
		else if( $i1 == 'submit-form'){
			$this->load->model('m_receipt');
			echo json_encode($this->m_receipt->Submit_Form()); 
		}
		else if( $i1 == 'submit-deposited'){
			$this->load->model('m_receipt');
			echo json_encode($this->m_receipt->Submit_Deposited()); 
		}
		else if( $i1 == 'submit-delete'){
			$this->load->model('m_receipt');
			echo json_encode($this->m_receipt->Submit_Delete()); 
		}
		else if( $i1 == 'upload-file' && is_numeric($i2) ){
			$this->load->model('m_receipt');
			echo json_encode($this->m_receipt->Upload_File($i2)); 
		}
		else if( $i1 == 'list-invoice-or-logs' && is_numeric($i2) ){
			$this->load->model('m_receipt');
			echo json_encode($this->m_receipt->List_Invoice_OR_Logs($i2)); 
		}


	}

}