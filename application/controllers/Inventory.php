<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inventory extends CI_Controller {
 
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
		if( $i1 == 'inventory-list' ){
			$this->load->model('m_inventory'); 
            echo json_encode($this->m_inventory->Inventory_List());  
		}
		else if( $i1 == 'sales-order-list' ){
			$this->load->model('m_inventory'); 
            echo json_encode($this->m_inventory->Sales_Order_List());  
		}
		else if( $i1 == 'stock-out-list' ){
			$this->load->model('m_inventory'); 
            echo json_encode($this->m_inventory->Stock_Out_List());  
		}
		else if( $i1 == 'invoice-list' ){
			$this->load->model('m_inventory'); 
            echo json_encode($this->m_inventory->Invoice_List());  
		}
	}

}