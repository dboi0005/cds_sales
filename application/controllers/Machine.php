<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Machine extends CI_Controller {
 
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
			$this->load->model('m_machine');
            echo json_encode($this->m_machine->Search());
		}
		else if( $i1 == 'list' ){ 
			$this->load->model('m_machine');
            echo json_encode($this->m_machine->List());
		}
		else if( $i1 == 'form' && is_numeric($i2)){
			$this->load->model('m_machine');
			echo json_encode($this->m_machine->Form($i2)); 
		}
		else if( $i1 == 'submit-form'){
			$this->load->model('m_machine');
			echo json_encode($this->m_machine->Submit_Form()); 
		}

		// ============ below is deprecated 

		else if( $i1 == 'machine-list' ){
			$this->load->model('m_machine');
            echo json_encode($this->m_machine->Machine_List());
		}
		else if( $i1 == 'get-form-machine-info'){
			$this->load->model('m_machine');
            echo json_encode($this->m_machine->Get_Form_Machine_Info());
		}
		else if( $i1 == 'submit-machine'){
			$this->load->model('m_machine');
            echo json_encode($this->m_machine->Submit_Machine());
		}     
	}

}