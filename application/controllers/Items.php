<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Items extends CI_Controller {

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
			$this->load->model('m_items');
            echo json_encode($this->m_items->Search());
		}
		else if( $i1 == 'list' ){ 
			$this->load->model('m_items');
            echo json_encode($this->m_items->List());
		}
		else if( $i1 == 'form' && is_numeric($i2)){
			$this->load->model('m_items');
			echo json_encode($this->m_items->Form($i2)); 
		}
		else if( $i1 == 'submit-form'){
			$this->load->model('m_items');
			echo json_encode($this->m_items->Submit_Form()); 
		}
		
		// ==== BELOW IS DEPCREATED
		else if( $i1 == 'items-list' ){ 
			$this->load->model('m_items');
            echo json_encode($this->m_items->Items_List());
		}
		else if( $i1 == 'get-form-items-info' ){
			$this->load->model('m_items');
            echo json_encode($this->m_items->Get_Form_Items_Info());
		}
		else if( $i1 == 'get-form-machine-info-retrieve' ){
			$this->load->model('m_items');
            echo json_encode($this->m_items->Get_Form_Machine_Info_Retrieve());
		}
		else if( $i1 == 'get-form-dropdown-unit-info' ){
			$this->load->model('m_items'); 
            echo json_encode($this->m_items->Get_Form_Dropdown_Unit_Info());
		} 
		else if( $i1 == 'get-form-dropdown-machine-info' ){
			$this->load->model('m_items');
            echo json_encode($this->m_items->Get_Form_Dropdown_Machine_Info());
		}
		else if( $i1 == 'identify-item-name' ){
			$this->load->model('m_items');
            echo json_encode($this->m_items->Identify_Item_Name());
		}    
		else if( $i1 == 'submit-items'){ 
			$this->load->model('m_items');
            echo json_encode($this->m_items->Submit_Items());
		}
		else if( $i1 == 'submit-items-cancel'){
			$this->load->model('m_items');
            echo json_encode($this->m_items->Submit_Items_Cancel());
		}
		else if( $i1 == 'submit-items-active'){
			$this->load->model('m_items');
            echo json_encode($this->m_items->Submit_Items_Active());
		}
		else if( $i1 == 'submit-items-not-active'){
			$this->load->model('m_items');
            echo json_encode($this->m_items->Submit_Items_Not_Active());
		}       
	}

} 