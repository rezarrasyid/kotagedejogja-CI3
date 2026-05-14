<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Seo extends CI_Controller {

	public function sitemap()
	{
		$this->load->helper('url');
		header("Content-Type: application/xml; charset=UTF-8");

		// Load model untuk artikel dan paket
		$this->load->model('Model_artikel');
		$this->load->model('Model_paket');

		$artikel = $this->Model_artikel->list_artikel();
		$paket   = $this->Model_paket->list_paket();

		echo '<?xml version="1.0" encoding="UTF-8"?>';
		echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

		// Static page
		echo '<url><loc>' . site_url() . '</loc></url>';
		echo '<url><loc>' . site_url('tour') . '</loc></url>';
		echo '<url><loc>' . site_url('artikel') . '</loc></url>';

		// Artikel
		foreach ($artikel as $a) {
			echo '<url><loc>' . site_url('artikel/' . $a->slug_artikel) . '</loc></url>';
		}

		// Paket Tour
		foreach ($paket as $p) {
			echo '<url><loc>' . site_url('tour/' . $p->slug_paket) . '</loc></url>';
		}

		echo '</urlset>';
	}
}
