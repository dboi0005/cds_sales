<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inventory extends CI_Controller {
 
	public function index($i1='', $i2='', $i3='', $i4='', $i5=''){ 

		if( isset($this->session->ID) ){ 

			if( $i1 == 'stockout' && $i2 == 'search'){
				$this->load->model('m_stockout');
				echo json_encode($this->m_stockout->Search()); 
			}
			else if( $i1 == 'stockout' && $i2 == 'pending-orders' && empty($i3)){
				$this->load->model('m_stockout');
				echo json_encode($this->m_stockout->Pending_Orders()); 
			}
			else if( $i1 == 'stockout' && $i2 == 'pending-orders' && is_numeric($i3)){
				$this->load->model('m_stockout');
				echo json_encode($this->m_stockout->Pending_Orders($i3)); 
			}
			else if( $i1 == 'stockout' && $i2 == 'create-stockout-batch'){
				$this->load->model('m_stockout');
				echo json_encode($this->m_stockout->Create_Stockout_Batch()); 
			}
			else if( $i1 == 'stockout' && $i2 == 'form' && is_numeric($i3)){
				$this->load->model('m_stockout');
				echo json_encode($this->m_stockout->Form($i3)); 
			}
			else if( $i1 == 'stockout' && $i2 == 'submit-form'){
				$this->load->model('m_stockout');
				echo json_encode($this->m_stockout->Submit_Form()); 
			}
			else if( $i1 == 'stockout' && $i2 == 'submit-delete'){
				$this->load->model('m_stockout');
				echo json_encode($this->m_stockout->Submit_Delete()); 
			}
			else if( $i1 == 'stockout' && $i2 == 'is-available-unpost' && is_numeric($i3) ){
				$this->load->model('m_stockout');
				echo json_encode($this->m_stockout->Is_Available_Unpost($i3)); 
			}
			else if( $i1 == 'stockout' && $i2 == 'stockout-report' && is_numeric($i3) ){
				$this->load->model('report/M_report_stockout');
				$this->M_report_stockout->Index($i3); 
			}	
			else if( $i1 == 'stockout' && $i2 == 'pending-order-items' ){
				$this->load->model('m_stockout');
				echo json_encode($this->m_stockout->Pending_Order_Items()); 
			}	
		}	
	}

}