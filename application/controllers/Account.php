<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Account extends CI_Controller {

	public function index($i1='', $i2='', $i3='', $i4='', $i5=''){
		// already login with session
		if( isset($this->session->ID) ){

			if( $i1 == 'form' ){
				$this->load->model('m_account');
				echo json_encode($this->m_account->Form()); 
			}
			else if( $i1 == 'upload-avatar' ){
				$this->load->model('m_account');
				echo json_encode($this->m_account->Upload_Avatar()); 
			}
			else if( $i1 == 'submit-crop' ){
				$this->load->model('m_account');
				echo $this->m_account->Submit_Crop(); 
			}
			else if( $i1 == 'submit-password' ){
				$this->load->model('m_account');
				echo json_encode($this->m_account->Submit_Password()); 
			}
			else if( $i1 == 'submit-form' ){
				$this->load->model('m_account');
				echo json_encode($this->m_account->Submit_Form()); 
			}
		}	
	}


}