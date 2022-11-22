<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Activity extends CI_Controller {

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
		if( $i1 == 'activity-list' ){
			$this->load->model('m_activity');
            echo json_encode($this->m_activity->Activity_List());
		}
		else if( $i1 == 'get-activity-visit-list'){
			$this->load->model('m_activity');
            echo json_encode($this->m_activity->Get_Activity_Visit_List());
		}
		else if( $i1 == 'get-classification-list'){
			$this->load->model('m_activity');
            echo json_encode($this->m_activity->Get_Classification_List());
		}
		else if( $i1 == 'get-hospital-list'){
			$this->load->model('m_activity');
            echo json_encode($this->m_activity->Get_Hospital_List());
		}
		else if( $i1 == 'get-form-activity-info'){
			$this->load->model('m_activity');
            echo json_encode($this->m_activity->Get_Form_Activity_Info());
		}
		else if( $i1 == 'submit-activity'){ 
			$this->load->model('m_activity');
            echo json_encode($this->m_activity->Submit_Activity());
		}
     
	}

}