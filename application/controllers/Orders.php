<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Orders extends CI_Controller {

	public function index($i1='', $i2='', $i3='', $i4='', $i5=''){

		if( isset($this->session->ID) ){

			if( $i1 == 'search'){
				$this->load->model('M_orders');
				echo json_encode($this->M_orders->Search()); 
			}
			else if( $i1 == 'form' && is_numeric($i2)){
				$this->load->model('M_orders');
				echo json_encode($this->M_orders->Form($i2)); 
			}
			else if( $i1 == 'submit-form'){
				$this->load->model('M_orders');
				echo json_encode($this->M_orders->Submit_Form()); 
			}
			else if( $i1 == 'submit-delete'){
				$this->load->model('M_orders');
				echo json_encode($this->M_orders->Submit_Delete()); 
			}
			else if( $i1 == 'upload-file' && is_numeric($i2) ){
				$this->load->model('M_orders');
				echo json_encode($this->M_orders->Upload_File($i2)); 
			}			
			else if( $i1 == 'is-available-unpost' && is_numeric($i2) ){
				$this->load->model('M_orders');
				echo json_encode($this->M_orders->Is_Available_Unpost($i2)); 
			}			
		}
	} 
 
}