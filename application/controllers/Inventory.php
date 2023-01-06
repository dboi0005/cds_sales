<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inventory extends CI_Controller {
 
	public function index($i1='', $i2='', $i3='', $i4='', $i5=''){ 

		if( isset($this->session->ID) ){ 

			if( $i1 == 'stockout' && $i2 == 'search'){
				$this->load->model('m_stockout');
				echo json_encode($this->m_stockout->Search()); 
			}
			else if( $i1 == 'stockout' && $i2 == 'unstock-orders'){
				$this->load->model('m_stockout');
				echo json_encode($this->m_stockout->Unstock_Orders()); 
			}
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