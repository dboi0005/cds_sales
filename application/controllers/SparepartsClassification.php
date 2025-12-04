<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SparepartsClassification extends CI_Controller {

	public function index($i1='', $i2='', $i3='', $i4='', $i5=''){

		if( isset($this->session->ID) ){

			if( $i1 == 'search'){
				$this->load->model('M_SparepartsClassification');
				echo json_encode($this->M_SparepartsClassification->Search()); 
			}

            if( $i1 == 'list'){
				$this->load->model('M_SparepartsClassification');
				echo json_encode($this->M_SparepartsClassification->List()); 
			}
			else if( $i1 == 'form' && is_numeric($i2)){
				$this->load->model('M_SparepartsClassification');
				echo json_encode($this->M_SparepartsClassification->Form($i2)); 
			}
			else if( $i1 == 'submit-form'){
				$this->load->model('M_SparepartsClassification');
    
				echo json_encode($this->M_SparepartsClassification->Submit_Form()); 
			}
			else if( $i1 == 'submit-delete'){
				$this->load->model('M_SparepartsClassification');
				echo json_encode($this->M_SparepartsClassification->Submit_Delete()); 
			}		
          else if( $i1 == 'preview_report' && is_numeric($i2) ){
                 $this->load->model('report/M_report_service_report');
    echo json_encode($this->M_report_service_report->Index($i2));
}
		}
	} 
 
}