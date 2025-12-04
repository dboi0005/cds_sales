<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Equipment extends CI_Controller {

	public function index($i1='', $i2='', $i3='', $i4='', $i5=''){

		if( isset($this->session->ID) ){

			if( $i1 == 'search'){
				$this->load->model('M_Equipment');
				echo json_encode($this->M_Equipment->Search()); 
			}
            if( $i1 == 'getMax_ID'){
            $this->load->model('M_Equipment');
            echo json_encode($this->M_Equipment->getMax_ID()); 
			}

    
			else if( $i1 == 'list' && is_numeric($i2)){
				$this->load->model('M_Equipment');
				echo json_encode($this->M_Equipment->List($i2)); 
			}

			else if( $i1 == 'form' && is_numeric($i2)){
				$this->load->model('M_Equipment');
				echo json_encode($this->M_Equipment->Form($i2)); 
			}
			else if( $i1 == 'submit-form'){
				$this->load->model('M_Equipment');
         
				echo json_encode($this->M_Equipment->Submit_Form()); 
			}
			else if( $i1 == 'submit-delete'){
				$this->load->model('M_Equipment');
				echo json_encode($this->M_Equipment->Submit_Delete()); 
			}
			else if( $i1 == 'upload-file' && is_numeric($i2) ){
				$this->load->model('M_Equipment');
				echo json_encode($this->M_Equipment->Upload_File($i2)); 
			}			
          else if( $i1 == 'preview_report' && is_numeric($i2) ){
                 $this->load->model('report/M_report_service_report');
    echo json_encode($this->M_report_service_report->Index($i2));
}
		}
	} 
 
}