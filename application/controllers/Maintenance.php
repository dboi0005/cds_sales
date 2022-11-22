<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Maintenance extends CI_Controller {
 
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
		if( $i1 == 'maintenance-list' ){
			$this->load->model('m_maintenance'); 
            echo json_encode($this->m_maintenance->Maintenance_List());  
		}
		else if( $i1 == 'submit-maintenance'){
			$this->load->model('m_maintenance');
            echo json_encode($this->m_maintenance->Submit_Maintenance());
		} 
		else if( $i1 == 'submit-file-upload'){
			$this->load->model('m_maintenance'); 
            echo json_encode($this->m_maintenance->Submit_File_Upload());
		} 
		else if( $i1 == 'get-form-maintenance-info'){
			$this->load->model('m_maintenance');
            echo json_encode($this->m_maintenance->Get_Form_Maintenance_Info());
		}
		else if( $i1 == 'get-form-dropdown-status'){
			$this->load->model('m_maintenance');
            echo json_encode($this->m_maintenance->Get_Form_Dropdown_Status());
		}

	}

}