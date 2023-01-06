<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Receipt extends CI_Controller {
 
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


		if( $i1 == 'search' ){
			$this->load->model('m_receipt');
			echo json_encode($this->m_receipt->Search()); 
		}
		else if( $i1 == 'list-customer-invoice' ){
			$this->load->model('m_receipt');
			echo json_encode($this->m_receipt->List_Customer_Invoice()); 
		}
		else if( $i1 == 'form' && is_numeric($i2)){
			$this->load->model('m_receipt');
			echo json_encode($this->m_receipt->Form($i2)); 
		}
		else if( $i1 == 'submit-form'){
			$this->load->model('m_receipt');
			echo json_encode($this->m_receipt->Submit_Form()); 
		}
		else if( $i1 == 'submit-delete'){
			$this->load->model('m_receipt');
			echo json_encode($this->m_receipt->Submit_Delete()); 
		}
		else if( $i1 == 'upload-file' && is_numeric($i2) ){
			$this->load->model('m_receipt');
			echo json_encode($this->m_receipt->Upload_File($i2)); 
		}
		else if( $i1 == 'list-invoice-or-logs' && is_numeric($i2) ){
			$this->load->model('m_receipt');
			echo json_encode($this->m_receipt->List_Invoice_OR_Logs($i2)); 
		}

		// ============ below is deprecated ============


		else if( $i1 == 'receipt-list' ){
			$this->load->model('m_receipt'); 
            echo json_encode($this->m_receipt->Receipt_List());  
		}
		else if( $i1 == 'submit-receipt'){
			$this->load->model('m_receipt');
            echo json_encode($this->m_receipt->Submit_Receipt());
		}
		else if( $i1 == 'submit-file-upload'){
			$this->load->model('m_receipt'); 
            echo json_encode($this->m_receipt->Submit_File_Upload());
		}  
		else if( $i1 == 'get-form-receipt-info'){
			$this->load->model('m_receipt'); 
            echo json_encode($this->m_receipt->Get_Form_Receipt_Info());
		}
		else if( $i1 == 'id-invoice-details-list'){
			$this->load->model('m_receipt');
            echo json_encode($this->m_receipt->ID_Invoice_Details_List());
		}
		else if( $i1 == 'id-invoice-details-sumarry-list'){
			$this->load->model('m_receipt'); 
            echo json_encode($this->m_receipt->ID_Invoice_Details_Sumarry_List());
		}
		else if( $i1 == 'additional-item-list'){
			$this->load->model('m_receipt');
            echo json_encode($this->m_receipt->Additional_Item_List());
		} 
		else if( $i1 == 'get-form-dropdown-invoice-no'){  
			$this->load->model('m_receipt');
            echo json_encode($this->m_receipt->Get_Form_Dropdown_Invoice_No());
		}
		else if( $i1 == 'get-form-dropdown-users-info' ){ 
			$this->load->model('m_receipt');
            echo json_encode($this->m_receipt->Get_Form_Dropdown_Users_Info());
		}
		else if( $i1 == 'get-form-dropdown-receipt-by-users' ){ 
			$this->load->model('m_receipt');
            echo json_encode($this->m_receipt->Get_Form_Dropdown_Receipt_By_Users());
		} 
		else if( $i1 == 'get-form-dropdown-customer-receipt-items'){ 
			$this->load->model('m_receipt');
            echo json_encode($this->m_receipt->Get_Form_Dropdown_Customer_Receipt_Items());
		}
		else if( $i1 == 'receipt-detail-cancel'){ 
			$this->load->model('m_receipt');
            echo json_encode($this->m_receipt->Receipt_Detail_Cancel());
		}
		else if( $i1 == 'official-receipt-list'){ 
			$this->load->model('m_receipt');
            echo json_encode($this->m_receipt->Official_Receipt_List());
		}

	}

}