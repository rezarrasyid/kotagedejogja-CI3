<?php
class Artikel extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('model_artikel');
		$this->load->helper('text');
	}

	public function index()
	{
		$data['title'] = 'Articles';
		$data['artikel'] = $this->model_artikel->get_all();
		$this->load->view('public/_partials/header', $data);
		$this->load->view('public/artikel', $data);
		$this->load->view('public/_partials/footer');
	}

	public function detail($slug)
	{
		$artikel = $this->model_artikel->get_by_slug($slug);
		if (!$artikel) show_404();

		$data['title'] = $artikel->judul_artikel;
		$data['artikel'] = $artikel;

		$this->load->view('public/_partials/header', $data);
		$this->load->view('public/artikel_detail', $data);
		$this->load->view('public/_partials/footer');
	}
}
?>