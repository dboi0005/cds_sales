<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings extends CI_Controller {

	public function index($i1='', $i2='', $i3='', $i4='', $i5=''){

		if( isset($this->session->ID) ){

			if( $i1 == 'list-visit-types' ){
				$this->load->model('M_others');
				echo json_encode($this->M_others->List_Visit_Types()); 
			}
		}	
	}
 


}

?>