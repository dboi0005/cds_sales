<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sales extends CI_Controller {
 
	public function index($i1='', $i2='', $i3='', $i4='', $i5=''){ 

		if( isset($this->session->USERID) ){ 

			if( $this->session->POSITION == 'ADMINISTRATOR' ){
				$this->Admin($i1, $i2, $i3, $i4, $i5);
			}
			else{
				$this->Client($i1, $i2, $i3, $i4, $i5); 
			}
		}	 
		else{
			$this->Client($i1, $i2, $i3, $i4, $i5); 
		}
	}

	private function Admin($i1, $i2, $i3, $i4, $i5){  
 
	} 
 
	private function Client($i1, $i2, $i3, $i4, $i5){ 
        
		if( $i1 == 'sales-inventory-report' ){
			$this->load->model('M_sales'); 
            echo json_encode($this->M_sales->Sales_Inventory_Report());  
		}
		else if( $i1 == 'sales-register-report' ){
			$this->load->model('M_sales'); 
            echo json_encode($this->M_sales->Sales_Register_Report());  
		}
		else if( $i1 == 'sales-summary-report' ){
			$this->load->model('M_sales'); 
            echo json_encode($this->M_sales->Sales_Summary_Report());  
		}
		else if( $i1 == 'sales-ar-aging-report' ){
			$this->load->model('M_sales'); 
            echo json_encode($this->M_sales->Sales_AR_Aging_Report());  
		}
	}

}