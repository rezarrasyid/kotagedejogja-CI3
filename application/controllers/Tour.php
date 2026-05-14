<?php
class Tour extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('model_paket');
	}

	public function index()
	{
		$data['title'] = 'All Tour Packages';
		$data['paket'] = $this->model_paket->get_all();
		$this->load->view('public/_partials/header', $data);
		$this->load->view('public/tour', $data);
		$this->load->view('public/_partials/footer');
	}

	public function detail($slug)
	{
	    $this->load->model('model_paket');
	    $this->load->model('model_galeri_paket');

	    // Ambil paket
	    $data['paket'] = $this->model_paket->get_by_slug($slug);
	    if (!$data['paket']) show_404();

	    // Ambil daftar harga
	    $data['harga_paket'] = $this->model_paket->get_harga_by_id($data['paket']->id_paket);

	    // Ambil galeri paket
	    $data['galeri_paket'] = $this->model_galeri_paket->get_galeri_by_paket($data['paket']->id_paket);

	    $data['title'] = $data['paket']->nama_paket;

	    $this->load->view('public/_partials/header', $data);
	    $this->load->view('public/tour_detail', $data);
	    $this->load->view('public/_partials/footer');
	}

}
?>