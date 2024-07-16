<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Maf extends CI_Controller {
 
	public function index($i1='', $i2='', $i3='', $i4='', $i5=''){ 

		if( isset($this->session->ID) ){

			if( $i1 == 'search'){
				$this->load->model('m_maf');
				echo json_encode($this->m_maf->Search()); 
			}
			else if( $i1 == 'form' && is_numeric($i2)){
				$this->load->model('m_maf');
				echo json_encode($this->m_maf->Form($i2)); 
			}
			else if( $i1 == 'submit-form'){
				$this->load->model('m_maf');
				echo json_encode($this->m_maf->Submit_Form()); 
			}
			else if( $i1 == 'submit-delete'){
				$this->load->model('m_maf');
				echo json_encode($this->m_maf->Submit_Delete()); 
			}
		}	
	} 

}