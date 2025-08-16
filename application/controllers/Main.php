<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Main extends CI_Controller
{

	public function index($i1 = '', $i2 = '', $i3 = '', $i4 = '', $i5 = '')
	{

		if (isset($this->session->ID)) {

			if ($i1 == 'logout') {
				$this->session->sess_destroy();
				redirect(base_url('login'));
			} else {
				if (empty($i1)) {
					$this->load->view('header');
				} else if ($i1 == 'store-coordinates') {
					$this->load->model('m_login');
					echo json_encode($this->m_login->Store_Geolocation_Coordinates());
				} else {
					echo json_encode(array('ERROR' => 'Invalid URL'));
				}
			}
		} else {

			if (empty($i1) || $i1 == 'login') {
				$this->load->view('login');
			} else if ($i1 == 'submit-form-login') {
				$this->load->model('m_login');
				echo json_encode($this->m_login->Submit_Form_Login_Verify());
			} else {
				// https://192.168.18.23/sales/#!/sales-order

				$this->load->view('login');
			}
		}
	}

}
