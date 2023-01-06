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
		}
	} 
 

	private function Admin($i1, $i2, $i3, $i4, $i5){ 

	} 

 
	private function Client($i1, $i2, $i3, $i4, $i5){
		if( $i1 == 'orders-list'){ 
			$this->load->model('m_orders');
            echo json_encode($this->m_orders->Orders_List());    
		}
		else if( $i1 == 'purchase-order-list'){   
			$this->load->model('m_orders');
            echo json_encode($this->m_orders->Purchase_Order_List());  
		}
		else if( $i1 == 'order-status-list'){   
			$this->load->model('m_orders');
            echo json_encode($this->m_orders->Order_Status_List());
		}
		else if( $i1 == 'get-form-orders-info'){
			$this->load->model('m_orders'); 
            echo json_encode($this->m_orders->Get_Form_Orders_Info());
		}
		else if( $i1 == 'get-order-acknowledge'){
			$this->load->model('m_orders'); 
            echo json_encode($this->m_orders->Get_Order_Acknowledge());
		}
		else if( $i1 == 'submit-orders'){ 
			$this->load->model('m_orders');
            echo json_encode($this->m_orders->Submit_Orders());
		}
		else if( $i1 == 'submit-status'){
			$this->load->model('m_orders');
            echo json_encode($this->m_orders->Submit_Status());
		}
		else if( $i1 == 'submit-order-acknowledge'){
			$this->load->model('m_orders');
            echo json_encode($this->m_orders->Submit_Order_Acknowledge());
		}
		else if( $i1 == 'submit-file-upload'){
			$this->load->model('m_orders'); 
            echo json_encode($this->m_orders->Submit_File_Upload());
		}  
		else if( $i1 == 'get-form-dropdown-users-info' ){  
			$this->load->model('m_orders');
            echo json_encode($this->m_orders->Get_Form_Dropdown_Users_Info());
		}
		else if( $i1 == 'get-form-dropdown-ordered-by-users' ){ 
			$this->load->model('m_orders');
            echo json_encode($this->m_orders->Get_Form_Dropdown_Ordered_By_Users());
		}
		else if( $i1 == 'get-form-dropdown-customer-purchase-order'){ 
			$this->load->model('m_orders');
            echo json_encode($this->m_orders->Get_Form_Dropdown_Customer_Purchase_Order());
		}
		else if( $i1 == 'get-form-dropdown-customer-order-items'){ 
			$this->load->model('m_orders');
            echo json_encode($this->m_orders->Get_Form_Dropdown_Customer_Order_Items()); 
		}
		else if( $i1 == 'get-form-dropdown-status-list'){ 
			$this->load->model('m_orders');
            echo json_encode($this->m_orders->Get_Form_Dropdown_Status_List());
		}
		else if( $i1 == 'unposted-order'){ 
			$this->load->model('m_orders');
            echo json_encode($this->m_orders->Unposted_Order());
		}
		else if( $i1 == 'order-detail-cancel'){ 
			$this->load->model('m_orders');
            echo json_encode($this->m_orders->Order_Detail_Cancel());
		} 
		else if( $i1 == 'order-status-cancel'){ 
			$this->load->model('m_orders');
            echo json_encode($this->m_orders->Order_Status_Cancel());
		}

	}
}