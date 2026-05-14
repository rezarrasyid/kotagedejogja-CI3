<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Page extends CI_Controller {

	public function view($slug = 'home')
	{
		if (!file_exists(APPPATH.'views/public/'.$slug.'.php')) {
			show_404();
		}

		$this->load->model('model_paket');
		$this->load->model('model_galeri');
		$this->load->model('model_testimoni');

		$data['title'] = ucfirst($slug);
		$data['paket_terbaru'] = $this->model_paket->get_3_terbaru();
		$data['galeri'] = $this->model_galeri->get_home_gallery();
		$data['testimoni'] = $this->model_testimoni->get_home_testimoni();
		$this->load->view('public/_partials/header', $data);
		$this->load->view('public/'.$slug, $data);
		$this->load->view('public/_partials/footer');
	}

}
