<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Supplier extends CI_Controller {

	public function index($i1='', $i2='', $i3='', $i4='', $i5=''){

		if( isset($this->session->ID) ){

			if( $i1 == 'search'){
				$this->load->model('M_supplier');
				echo json_encode($this->M_supplier->Search()); 
			}
            if( $i1 == 'getMax_ID'){
            $this->load->model('M_supplier');
            echo json_encode($this->M_supplier->getMax_ID()); 
			}

    
			else if( $i1 == 'list'){
				$this->load->model('M_supplier');
				echo json_encode($this->M_supplier->List()); 
			}

			else if( $i1 == 'form' && is_numeric($i2)){
				$this->load->model('M_supplier');
				echo json_encode($this->M_supplier->Form($i2)); 
			}
			else if( $i1 == 'submit-form'){
				$this->load->model('M_supplier');
         
				echo json_encode($this->M_supplier->Submit_Form()); 
			}
			else if( $i1 == 'submit-delete'){
				$this->load->model('M_supplier');
				echo json_encode($this->M_supplier->Submit_Delete()); 
			}
			else if( $i1 == 'upload-file' && is_numeric($i2) ){
				$this->load->model('M_supplier');
				echo json_encode($this->M_supplier->Upload_File($i2)); 
			}			
          else if( $i1 == 'preview_report' && is_numeric($i2) ){
                 $this->load->model('report/M_report_service_report');
    echo json_encode($this->M_report_service_report->Index($i2));
}
		}
	} 
 
}