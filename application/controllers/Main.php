<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Main extends CI_Controller {

	public function index($i1='', $i2='', $i3='', $i4='', $i5=''){
		// already login with session
		if( isset($this->session->ID) ){
			if($i1 == 'logout')
            {
              $this->session->sess_destroy();
              redirect(base_url('/login.html'));
            }
			else if( $this->session->USER_CATEGORIES == '3' ){
				$this->Admin($i1, $i2, $i3, $i4, $i5);
			}
			else{
				$this->Client($i1, $i2, $i3, $i4, $i5);
			}
		}	
		else{
			// no session / sample			
			if(empty($i1) || $i1=='login'){
              $this->load->view('/login.html');
            }
            else{
            	if( $i1 =='submit-form-login' ){
                    $this->load->model('m_login');
                    echo json_encode($this->m_login->Submit_Form_Login_Verify());
                }
                else{
                    $this->load->view('/login.html');
                }
            }
		}
	} 

	private function Admin($i1, $i2, $i3, $i4, $i5){

		if( empty($i1) ){
			$this->load->view('header');
		}
		else{
			echo json_encode(array('ERROR'=>'Invalid URL'));
		}

	}

	private function Client($i1, $i2, $i3, $i4, $i5){

		if( empty($i1) ){
			$this->load->view('header');
		}
		else{
			echo json_encode(array('ERROR'=>'Invalid URL'));
		}
	}
}
