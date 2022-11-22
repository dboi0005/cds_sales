<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
 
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
		if( $i1 == 'counts'){
			$this->load->model('m_dashboard');
            echo json_encode($this->m_dashboard->Counts());
		}
		else if( $i1 == 'invoice-today'){
			$this->load->model('m_dashboard');
            echo json_encode($this->m_dashboard->Invoice_Today());
		}
		else if( $i1 == 'invoice-monthly'){
			$this->load->model('m_dashboard');
            echo json_encode($this->m_dashboard->Invoice_Monthly());
		}
		else if( $i1 == 'invoice-yearly'){
			$this->load->model('m_dashboard');
            echo json_encode($this->m_dashboard->Invoice_Yearly());
		}
		else if( $i1 == 'collection-today'){ 
			$this->load->model('m_dashboard');
            echo json_encode($this->m_dashboard->Collection_Today());
		}
		else if( $i1 == 'collection-monthly'){ 
			$this->load->model('m_dashboard');
            echo json_encode($this->m_dashboard->Collection_Monthly());
		}
		else if( $i1 == 'collection-yearly'){ 
			$this->load->model('m_dashboard');
            echo json_encode($this->m_dashboard->Collection_Yearly());
		}
		else if( $i1 == 'set-announcement'){
			$this->load->model('m_dashboard'); 
            echo json_encode($this->m_dashboard->Announcement());
		} 
		else if( $i1 == 'submit-announcement'){
			$this->load->model('m_dashboard');
            echo json_encode($this->m_dashboard->Submit_Announcement());
		}
	}
}