<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Unit extends CI_Controller {
 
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
			$this->load->model('m_unit');
            echo json_encode($this->m_unit->Search());
		}
		else if( $i1 == 'list' ){ 
			$this->load->model('m_unit');
            echo json_encode($this->m_unit->List());
		}
		else if( $i1 == 'form' && is_numeric($i2)){
			$this->load->model('m_unit');
			echo json_encode($this->m_unit->Form($i2)); 
		}
		else if( $i1 == 'submit-form'){
			$this->load->model('m_unit');
			echo json_encode($this->m_unit->Submit_Form()); 
		}

		// ============ below is deprecated 

		else if( $i1 == 'unit-list' ){
			$this->load->model('m_unit');
            echo json_encode($this->m_unit->Unit_List());
		}
		else if( $i1 == 'get-form-unit-info'){
			$this->load->model('m_unit');
            echo json_encode($this->m_unit->Get_Form_Unit_Info());
		}
		else if( $i1 == 'submit-unit'){
			$this->load->model('m_unit');
            echo json_encode($this->m_unit->Submit_Unit());
		}     
	}

}