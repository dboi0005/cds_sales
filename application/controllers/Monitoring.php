<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Monitoring extends CI_Controller
{

	public function index($i1 = '', $i2 = '', $i3 = '', $i4 = '', $i5 = '')
	{
		if ($i1 == 'get-users') {
			$this->load->model('m_monitoring');
			echo json_encode($this->m_monitoring->Search());
		} else {
			echo json_encode(array('ERROR' => 'Invalid URL'));
		}
	}

}
