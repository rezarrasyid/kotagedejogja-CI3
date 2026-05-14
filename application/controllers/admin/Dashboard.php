<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		if (!$this->ion_auth->logged_in())
		{
			redirect('auth/login');
		}
		$this->load->model('model_artikel');
		$this->load->model('model_paket');
	}

	public function index()
	{
		$data['total_artikel'] = $this->model_artikel->get_total_artikel();
		$data['total_paket'] = $this->model_paket->get_total_paket();
		$data['artikel_terbaru'] = $this->model_artikel->get_artikel_terbaru(5);

		$this->load->view('admin/dashboard', $data);
	}

}
