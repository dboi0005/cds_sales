<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Activity extends CI_Controller {

	public function index($i1='', $i2='', $i3='', $i4='', $i5=''){

		if( isset($this->session->ID) ){

			if( $i1 == 'search' ){
				$this->load->model('M_activity');
				echo json_encode($this->M_activity->Search()); 
			}
			else if( $i1 == 'form' && is_numeric($i2)){
				$this->load->model('M_activity');
				echo json_encode($this->M_activity->Form($i2)); 
			}
			else if( $i1 == 'submit-form'){
				$this->load->model('M_activity');
				echo json_encode($this->M_activity->Submit_Form()); 
			}
			else if( $i1 == 'submit-delete'){
				$this->load->model('M_activity');
				echo json_encode($this->M_activity->Submit_Delete()); 
			}
			else if( $i1 == 'upload-file' && is_numeric($i2) ){
				$this->load->model('M_activity');
				echo json_encode($this->M_activity->Upload_File($i2)); 
			}
			else if( $i1 == 'delete-file' && is_numeric($i2) ){
				$this->load->model('M_activity');
				echo json_encode($this->M_activity->Delete_File($i2)); 
			}
			else if( $i1 == 'dar-weekly-report' && !empty($i2) && !empty($i3) ){
				$this->load->model('report/M_report_dar_weekly');
				echo json_encode($this->M_report_dar_weekly->Index($i2,$i3)); 
			}

		}
	}

}
