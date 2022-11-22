<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Directinvoicing extends CI_Controller {
 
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
		if( $i1 == 'invoicing-list' ){ 
			$this->load->model('M_directinvoicing'); 
            echo json_encode($this->M_directinvoicing->Invoicing_List());
		}
		else if( $i1 == 'csi-list'){
			$this->load->model('M_directinvoicing');
            echo json_encode($this->M_directinvoicing->CSI_List()); 
		}
		else if( $i1 == 'submit-invoicing'){
			$this->load->model('M_directinvoicing');
            echo json_encode($this->M_directinvoicing->Submit_Invoicing()); 
		}
		else if( $i1 == 'submit-file-upload'){
			$this->load->model('M_directinvoicing'); 
            echo json_encode($this->M_directinvoicing->Submit_File_Upload());
		}  
		else if( $i1 == 'get-form-invoicing-info'){
			$this->load->model('M_directinvoicing');
            echo json_encode($this->M_directinvoicing->Get_Form_Invoicing_Info());
		} 
		else if( $i1 == 'id-po-order-items-list'){
			$this->load->model('M_directinvoicing');
            echo json_encode($this->M_directinvoicing->Id_Po_Order_Items_List());
		}
		else if( $i1 == 'id-po-invoice-items-list'){
			$this->load->model('M_directinvoicing');
            echo json_encode($this->M_directinvoicing->Id_Po_Invoice_Items_List());
		} 
		else if( $i1 == 'additional-item-list'){
			$this->load->model('M_directinvoicing');
            echo json_encode($this->M_directinvoicing->Additional_Item_List());
		}
		else if( $i1 == 'get-form-dropdown-users-info'){ 
			$this->load->model('M_directinvoicing'); 
            echo json_encode($this->M_directinvoicing->Get_Form_Dropdown_Users_Info());
		}
		else if( $i1 == 'get-form-dropdown-invoicing-by-users'){ 
			$this->load->model('M_directinvoicing');
            echo json_encode($this->M_directinvoicing->Get_Form_Dropdown_Invoicing_By_Users());
		}
		else if( $i1 == 'get-form-dropdown-customer-invoicing-items'){ 
			$this->load->model('M_directinvoicing');
            echo json_encode($this->M_directinvoicing->Get_Form_Dropdown_Customer_Invoicing_Items());
		}
		else if( $i1 == 'get-form-dropdown-invoicing-stock-out-no'){ 
			$this->load->model('M_directinvoicing'); 
            echo json_encode($this->M_directinvoicing->Get_Form_Dropdown_Invoicing_Stock_Out_No());
		}
		else if( $i1 == 'get-form-dropdown-invoicing-purchase-order-no'){ 
			$this->load->model('M_directinvoicing');
            echo json_encode($this->M_directinvoicing->Get_Form_Dropdown_Invoicing_Purchase_Order_No());
		} 
		else if( $i1 == 'paid-status-list'){ 
			$this->load->model('M_directinvoicing');
            echo json_encode($this->M_directinvoicing->Paid_Status_List());
		}
		else if( $i1 == 'invoice-detail-cancel'){  
			$this->load->model('M_directinvoicing');
            echo json_encode($this->M_directinvoicing->Invoice_Detail_Cancel());
		}

	}

}