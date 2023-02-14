<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings extends CI_Controller {

	public function index($i1='', $i2='', $i3='', $i4='', $i5=''){

		if( isset($this->session->ID) ){

			if( $i1 == 'list-visit-types' ){
				$this->load->model('M_others');
				echo json_encode($this->M_others->List_Visit_Types()); 
			}


			// -------------- items ------------ 
			else if( $i1 == 'items' && $i2 == 'search' ){ 
				$this->load->model('m_items');
				echo json_encode($this->m_items->Search());
			}
			else if( $i1 == 'items' && $i2 == 'list' ){ 
				$this->load->model('m_items');
				echo json_encode($this->m_items->List());
			}
			else if( $i1 == 'items' && $i2 == 'form' && is_numeric($i3)){
				$this->load->model('m_items');
				echo json_encode($this->m_items->Form($i3)); 
			}
			else if( $i1 == 'items' && $i2 == 'submit-form'){
				$this->load->model('m_items');
				echo json_encode($this->m_items->Submit_Form()); 
			}
		}	
	}
 


}

?>