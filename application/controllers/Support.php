<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Support extends CI_Controller {

	public function index($i1='', $i2='', $i3='', $i4='', $i5=''){
		// already login with session
		if( isset($this->session->ID) ){

			if( $i1 == 'search-ticket' ){
				$this->load->model('M_support');
				echo json_encode($this->M_support->Search_Ticket()); 
			}
			else if( $i1 == 'search-task' ){
				$this->load->model('M_support');
				echo json_encode($this->M_support->Search_Task()); 
			}
		}	

	}


	


}
