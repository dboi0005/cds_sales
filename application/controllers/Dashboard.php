<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
 
	public function index($i1='', $i2='', $i3='', $i4='', $i5=''){ 
		
		if( isset($this->session->ID) ){

			if( $i1 == 'sales-month-total' ){ 
				$this->load->model('M_dashboard');
				echo json_encode($this->M_dashboard->Sales_Month_Total());
			}
			else if( $i1 == 'top-details' ){ 
				$this->load->model('M_dashboard');
				echo json_encode($this->M_dashboard->Top_Details());
			}
			else if( $i1 == 'deposited-list' ){ 
				$this->load->model('M_dashboard');
				echo json_encode($this->M_dashboard->Deposited_List());
			}
			else if( $i1 == 'deposited-list-all' ){ 
				$this->load->model('M_dashboard');
				echo json_encode($this->M_dashboard->Deposited_List_All());
			}
			else if( $i1 == 'undeposited-list' ){ 
				$this->load->model('M_dashboard');
				echo json_encode($this->M_dashboard->Undeposited_List());
			}
			
		}	
	}

}
