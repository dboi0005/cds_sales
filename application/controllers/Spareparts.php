<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Spareparts extends CI_Controller {

	public function index($i1='', $i2='', $i3='', $i4='', $i5=''){

		if( isset($this->session->ID) ){

			if( $i1 == 'search'){
				$this->load->model('M_Spareparts');
				echo json_encode($this->M_Spareparts->Search()); 
			}
            	if( $i1 == 'getMax_ID'){
				$this->load->model('M_Spareparts');
				echo json_encode($this->M_Spareparts->getMax_ID()); 
			}
			else if( $i1 == 'form' && is_numeric($i2)){
       
				$this->load->model('M_Spareparts');
				echo json_encode($this->M_Spareparts->Form($i2)); 
			}
			else if( $i1 == 'submit-form'){
				$this->load->model('M_Spareparts');
         
				echo json_encode($this->M_Spareparts->Submit_Form()); 
			}
			else if( $i1 == 'submit-delete'){
				$this->load->model('M_Spareparts');
				echo json_encode($this->M_Spareparts->Submit_Delete()); 
			}

		}
	} 
 
}