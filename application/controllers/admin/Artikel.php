<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Artikel extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		if (!$this->ion_auth->logged_in())
		{
			redirect('auth/login');
		}
		$this->load->model('model_artikel');
	}

	private function set_output($data)
	{
		$this->output
		->set_status_header(200)
		->set_content_type('application/json', 'utf-8')
		->set_output(json_encode($data, JSON_PRETTY_PRINT))
		->_display();
		exit;
	}

	public function index()
	{
		$this->load->view('admin/artikel/artikel_view');
	}

	public function artikel_daftar()
	{
		$daftar_artikel = $this->model_artikel->list_artikel();
		$daftar_input = array();
		foreach ($daftar_artikel as $key)
		{
			$status = '';
			if ($key->status == 1) {
				$status = '<span class="badge bg-success">Publish</span>';
			} else {
				$status = '<span class="badge bg-primary">Draft</span>';
			}

			// BAHAN SATUAN
			$bahan_input = array(
				$key->judul_artikel,
				$key->penulis_artikel,
				$key->tanggal_dibuat,
				$status,
				'<a href="'.base_url('admin/artikel/artikel_edit/'.$key->id_artikel).'" class="btn btn-primary btn-sm m-1">Edit</a>'.
				'<a href="javascript:;" class="btn btn-danger btn-sm btn-delete m-1" data-id="'.$key->id_artikel.'">Delete</a>',
			);
			array_push($daftar_input, $bahan_input);
		};

		$response=array(
			'data' => $daftar_input
		);
		$this ->set_output($response);
	}

	public function artikel_add()
	{
		$this->load->view('admin/artikel/artikel_add');
	}

	public function artikel_addsave()
	{
		$judul = $this->input->post('judul_artikel');
		$isi = $this->input->post('isi_artikel');
		$thumbnail = $this->input->post('image_thumb');
		$penulis = $this->input->post('penulis');
		$status = $this->input->post('status');
		$slug = url_title($judul, 'dash', TRUE);

		$data = [
			'id_artikel' => uniqid(),
			'judul_artikel' => $judul,
			'slug_artikel' => $slug,
			'isi_artikel' => $isi,
			'gambar_artikel' => $thumbnail,
			'penulis_artikel' => $penulis, // bisa disesuaikan
			'status' => $status
		];

		$this->model_artikel->add_artikel($data);
		redirect('admin/artikel');
	}

	public function artikel_edit($id_artikel)
	{
		$data['artikel'] = $this->model_artikel->single_artikel($id_artikel);
		$this->load->view('admin/artikel/artikel_edit', $data);
	}

	public function artikel_editsave()
	{
		$id_artikel = $this->input->post('id_artikel');
		$judul = $this->input->post('judul_artikel');
		$isi = $this->input->post('isi_artikel');
		$thumbnail = $this->input->post('image_thumb');
		$penulis = $this->input->post('penulis');
		$status = $this->input->post('status');
		$slug = url_title($judul, 'dash', TRUE);

		$data = [
			'judul_artikel' => $judul,
			'slug_artikel' => $slug,
			'isi_artikel' => $isi,
			'gambar_artikel' => $thumbnail,
			'penulis_artikel' => $penulis, // bisa disesuaikan
			'status' => $status
		];

		$this->model_artikel->update_artikel($id_artikel, $data);
		redirect('admin/artikel');
	}

	public function upload_image() 
	{
		if (isset($_FILES['file']['name'])) {
			$config['upload_path'] = './uploads/artikel/';
			$config['allowed_types'] = 'jpg|jpeg|png|gif';
			$config['encrypt_name'] = TRUE;
			$this->load->library('upload', $config);

			if ($this->upload->do_upload('file')) {
				$data = $this->upload->data();
				echo base_url('uploads/artikel/' . $data['file_name']);
			} else {
				echo 'GAGAL';
			}
		}
	}

	public function thumbnail_upload()
		{
			if( !isset($_FILES['img_file']['name']) || !isset($_FILES['img_file']['tmp_name']) )
			{
				$response = array(
					'status'	=> 'gagal',
					'pesan'		=> 'Maaf, tidak ada file yang dilampirkan.',
				);
				$this->set_output($response);
			}

			$config['upload_path'] = './uploads/thumbnail_artikel/';
			$config['allowed_types'] = 'jpg|jpeg|png';
			$config['max_size'] = 3072;
			$config['encrypt_name'] = true;
			$config['file_ext_tolower'] = true;
			$this->load->library('upload', $config);
			if(!$this->upload->do_upload('img_file'))
			{
				$response = array(
					'status'	=> 'gagal',
					'pesan'		=> 'Maaf, file tidak bisa diupload, mungkin melebihi batas yang ditentukan (3mb) atau file tersebut bukan file yang diperbolehkan.'
				);
				$this->set_output($response);
			}
			$data_upload 		= $this->upload->data();
			$nama_file			= $data_upload['raw_name'];
			$ext_file			= $data_upload['file_ext'];

			$link = base_url().'uploads/thumbnail_artikel/'.$nama_file.$ext_file;

			// JIKA BERHASIL DISIMPAN
			$response = array(
				'status'	=> 'sukses',
				'pesan'		=> 'Data lampiran berhasil diupload.',
				'link_url'	=> $link,
			);
			$this->set_output($response);
		}

	public function artikel_delete_post()
	{
		$id_artikel = $this->input->post('id_artikel');

		// Ambil data artikel berdasarkan ID
		$check_artikel = $this->model_artikel->single_artikel($id_artikel);
		if(!$check_artikel)
		{
			$response = array(
				'status'    => 'gagal',
				'pesan'     => 'Tidak ditemukan',
			);
			$this->set_output($response);
		}

		$this->model_artikel->delete_artikel($id_artikel);
		$response = array(
			'status'    => 'sukses',
			'pesan'     => 'Berhasil dihapus',
		);
		$this->set_output($response);
	}
}
