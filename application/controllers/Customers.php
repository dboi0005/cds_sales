<?php
defined('BASEPATH') OR exit('No direct script access allowed');
 
class Customers extends CI_Controller {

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


		if( $i1 == 'search'){
			$this->load->model('m_customers');
			echo json_encode($this->m_customers->Search()); 
		}
		else if( $i1 == 'list' ){
			$this->load->model('m_customers');
            echo json_encode($this->m_customers->List1());
		}
		else if( $i1 == 'form' && is_numeric($i2)){
			$this->load->model('m_customers');
			echo json_encode($this->m_customers->Form($i2)); 
		}
		else if( $i1 == 'submit-form'){
			$this->load->model('m_customers');
			echo json_encode($this->m_customers->Submit_Form()); 
		}

		// ============ BELOW IS DEPRECATED
		else if( $i1 == 'customers-list' ){
			$this->load->model('m_customers');
            echo json_encode($this->m_customers->Customers_List());
		}
		else if( $i1 == 'client-type'){
			$this->load->model('m_customers');
            echo json_encode($this->m_customers->Client_Type_List());
		} 
		else if( $i1 == 'filter-customer-list'){
			$this->load->model('m_customers');
            echo json_encode($this->m_customers->Filter_Customer_List());
		} 
		else if( $i1 == 'get-form-customers-info'){
			$this->load->model('m_customers');
            echo json_encode($this->m_customers->Get_Form_Customers_Info());
		}
		else if( $i1 == 'customer-invoice-list'){
			$this->load->model('m_customers');
            echo json_encode($this->m_customers->Customer_Invoice_List());
		}   
		else if( $i1 == 'submit-customers'){
			$this->load->model('m_customers');
            echo json_encode($this->m_customers->Submit_Customers());
		}
		else if( $i1 == 'submit-assessment'){
			$this->load->model('m_customers');
            echo json_encode($this->m_customers->Submit_Assessment());
		}
		else if( $i1 == 'get-assessment'){
			$this->load->model('m_customers');
            echo json_encode($this->m_customers->Get_Assessment());
		}
		else if( $i1 == 'submit-customers-cancel'){
			$this->load->model('m_customers');
            echo json_encode($this->m_customers->Submit_Customers_Cancel());
		}     
	}

}  