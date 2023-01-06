<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Price extends CI_Controller {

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
			$this->load->model('m_price');
            echo json_encode($this->m_price->Search()); 
		}
		else if( $i1 == 'list' ){
			$this->load->model('m_price');
            echo json_encode($this->m_price->List()); 
		}
		else if( $i1 == 'form' && is_numeric($i2)){
			$this->load->model('m_price');
			echo json_encode($this->m_price->Form($i2)); 
		}
		else if( $i1 == 'submit-form'){
			$this->load->model('m_price');
			echo json_encode($this->m_price->Submit_Form($i2)); 
		}

		// ============ BELOW IS DEPRECATED
		
		else if( $i1 == 'price-list' ){
			$this->load->model('m_price');
            echo json_encode($this->m_price->Price_List()); 
		}
		else if( $i1 == 'id-customer-price-list' ){ 
			$this->load->model('m_price');
            echo json_encode($this->m_price->ID_Customer_Price_List()); 
		}
		else if( $i1 == 'get-form-price-info' ){
			$this->load->model('m_price');
            echo json_encode($this->m_price->Get_Form_Price_Info());
		}
		else if( $i1 == 'price-type'){
			$this->load->model('m_price');
            echo json_encode($this->m_price->Price_Type());
		}
		else if( $i1 == 'get-form-customer-price' ){
			$this->load->model('m_price');
            echo json_encode($this->m_price->Get_Form_Customer_Price());
		} 
		else if( $i1 == 'get-form-dropdown-customers-info'){
			$this->load->model('m_price');
            echo json_encode($this->m_price->Get_Form_Dropdown_Customers_Info());
		}
		else if( $i1 == 'get-form-dropdown-items-info'){
			$this->load->model('m_price');
            echo json_encode($this->m_price->Get_Form_Dropdown_Items_Info());
		}
		else if( $i1 == 'get-form-dropdown-items-on-price'){
			$this->load->model('m_price');
            echo json_encode($this->m_price->Get_Form_Dropdown_Items_On_Price());
		}
		else if( $i1 == 'get-form-dropdown-unit-items'){
			$this->load->model('m_price');
            echo json_encode($this->m_price->Get_Form_Dropdown_Unit_Items());
		}
		else if( $i1 == 'get-form-dropdown-unit-on-items'){
			$this->load->model('m_price');
            echo json_encode($this->m_price->Get_Form_Dropdown_Unit_On_Items());
		}
		else if( $i1 == 'submit-price' ){
			$this->load->model('m_price');
            echo json_encode($this->m_price->Submit_Price());
		}
		else if( $i1 == 'submit-additional-customer-price' ){
			$this->load->model('m_price');
            echo json_encode($this->m_price->Submit_Additional_Customer_Price());
		}
		else if( $i1 == 'submit-price-cancel' ){
			$this->load->model('m_price');
            echo json_encode($this->m_price->Submit_Price_Cancel());
		}
		else if( $i1 == 'submit-customer-price-cancel'){
			$this->load->model('m_price');
            echo json_encode($this->m_price->Submit_Customer_Price_Cancel());
		}
		else if( $i1 == 'identify-customer-and-item'){
			$this->load->model('m_price');
            echo json_encode($this->m_price->Identify_Customer_And_Item());
		}          
	}
 
}