<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Usercategories extends CI_Controller {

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
		if( $i1 == 'usercategories-list' ){
			$this->load->model('m_usercategories');
            echo json_encode($this->m_usercategories->Usercategories_List());
		}
		else if( $i1 == 'get-form-usercategories-info' ){
			$this->load->model('m_usercategories');
            echo json_encode($this->m_usercategories->Get_Form_Usercategories_Info());
		}
		else if( $i1 == 'submit-usercategories' ){
			$this->load->model('m_usercategories');
            echo json_encode($this->m_usercategories->Submit_Usercategories());
		}    
	}

}