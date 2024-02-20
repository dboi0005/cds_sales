<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Invoicing extends CI_Controller {
 
	public function index($i1='', $i2='', $i3='', $i4='', $i5=''){ 

		if( isset($this->session->ID) ){

			if( $i1 == 'search'){
				$this->load->model('m_invoicing');
				echo json_encode($this->m_invoicing->Search()); 
			}
			else if( $i1 == 'list-customer-so'){
				$this->load->model('m_invoicing');
				echo json_encode($this->m_invoicing->List_Customer_SO()); 
			}
			else if( $i1 == 'form' && is_numeric($i2)){
				$this->load->model('m_invoicing');
				echo json_encode($this->m_invoicing->Form($i2)); 
			}
			else if( $i1 == 'submit-form'){
				$this->load->model('m_invoicing');
				echo json_encode($this->m_invoicing->Submit_Form()); 
			}
			else if( $i1 == 'submit-delete'){
				$this->load->model('m_invoicing');
				echo json_encode($this->m_invoicing->Submit_Delete()); 
			}
			else if( $i1 == 'upload-file' && is_numeric($i2) ){
				$this->load->model('m_invoicing');
				echo json_encode($this->m_invoicing->Upload_File($i2)); 
			}
			else if( $i1 == 'invoice-report' && is_numeric($i2) ){
				$this->load->model('report/M_report_invoice');
				$this->M_report_invoice->Index($i2); 
			}
			else if( $i1 == 'pending-invoice-items'  ){
				$this->load->model('m_invoicing');
				echo json_encode($this->m_invoicing->Pending_Invoice_Items()); 
			}
		}	
	} 

}