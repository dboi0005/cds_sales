<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Billing extends CI_Controller {
 
	public function index($i1='', $i2='', $i3='', $i4='', $i5=''){ 

		// already login with session
		if( isset($this->session->ID) ){

			if( $i1 == 'search' ){
				$this->load->model('m_billing');
				echo json_encode($this->m_billing->Search());
			}
			else if( $i1 == 'billing-report' && !empty($i2) && !empty($i3) && !empty($i4) ){
				$this->load->model('report/M_report_billing');
				$this->M_report_billing->Index($i2, $i3, $i4); 
			}
		}	
	}

}