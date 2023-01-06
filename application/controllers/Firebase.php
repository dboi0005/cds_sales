<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Firebase extends CI_Controller {

	public function index($i1='', $i2='', $i3='', $i4='', $i5=''){
		
		if( $i1 == 'save-token'){
            $this->load->model('M_logs');
            echo json_encode($this->M_logs->Save_Token()); 
        }
        else if( $i1 == 'submit-log-form'){
            $this->load->model('M_logs');
            echo json_encode($this->M_logs->Submit_Log_Form()); 
        }
        else if( $i1 == 'notify'){
            $this->load->model('M_logs');
            echo json_encode($this->M_logs->Notify()); 
        }
	} 

}
