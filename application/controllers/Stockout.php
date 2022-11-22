<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Stockout extends CI_Controller {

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
		if( $i1 == 'stockout-list'){
			$this->load->model('m_stockout'); 
            echo json_encode($this->m_stockout->Stockout_List());  
		}
		else if( $i1 == 'submit-stockout'){
			$this->load->model('m_stockout');
            echo json_encode($this->m_stockout->Submit_Stockout());
		}
		else if( $i1 == 'get-form-dropdown-users-info' ){ 
			$this->load->model('m_stockout');  
            echo json_encode($this->m_stockout->Get_Form_Dropdown_Users_Info());
		}
		else if( $i1 == 'get-form-stockout-info'){  
			$this->load->model('m_stockout');
            echo json_encode($this->m_stockout->Get_Form_Stockout_Info());
		}
		else if( $i1 == 'get-order-id-list'){ 
			$this->load->model('m_stockout');
            echo json_encode($this->m_stockout->Get_Order_ID_List()); 
		}  
		else if( $i1 == 'id-stock-out-count-quantity'){ 
			$this->load->model('m_stockout');
            echo json_encode($this->m_stockout->Id_Stock_Out_Count_Quantity());
		}
		else if( $i1 == 'get-stock-out-items'){ 
			$this->load->model('m_stockout');
            echo json_encode($this->m_stockout->Get_Stock_Out_Items());
		}
		else if( $i1 == 'change-stock-out-items'){ 
			$this->load->model('m_stockout');
            echo json_encode($this->m_stockout->Change_Stock_Out_Items());
		}
		else if( $i1 == 'cancel-stockout'){ 
			$this->load->model('m_stockout');
            echo json_encode($this->m_stockout->Cancel_Stockout());
		}
		else if( $i1 == 'stockout-detail-cancel'){ 
			$this->load->model('m_stockout');
            echo json_encode($this->m_stockout->Stockout_Detail_Cancel());
		} 

	}
}