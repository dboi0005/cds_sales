<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Summary extends CI_Controller {
 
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
		if( $i1 == 'summary-list' ){
			$this->load->model('m_summary'); 
            echo json_encode($this->m_summary->Summary_List());  
		}
	}

}