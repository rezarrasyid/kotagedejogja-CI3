<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Galeri extends CI_Controller {

	public function __construct() 
	{
		parent::__construct();
		if (!$this->ion_auth->logged_in())
		{
			redirect('auth/login');
		}
		$this->load->model('model_galeri');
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
		$data['jumlah_galeri'] = $this->model_galeri->count_galeri();
		$this->load->view('admin/galeri/galeri_view', $data);
	}

	public function galeri_daftar()
	{
		$daftar_galeri = $this->model_galeri->list_galeri();
		$daftar_input = array();
		foreach ($daftar_galeri as $key)
		{
			// BAHAN SATUAN
			$bahan_input = array(
				$key->judul,
				$key->tanggal_upload,
				'<a href="javascript:;" class="btn btn-primary btn-sm btn-galeri-detail m-1" data-id="'.$key->id_galeri.'">Detail</a>'.
				'<a href="javascript:;" class="btn btn-danger btn-sm btn-delete m-1" data-id="'.$key->id_galeri.'">Delete</a>',
			);
			array_push($daftar_input, $bahan_input);
		};

		$response=array(
			'data' => $daftar_input
		);
		$this ->set_output($response);
	}

	public function galeri_add() 
	{
		$this->load->view('admin/galeri/galeri_add');
	}

	public function galeri_addsave() 
	{
			$data = [
				'id_galeri' => uniqid(),
				'judul' => $this->input->post('judul'),
				'gambar' => $this->input->post('image_galeri')
			];
			$this->model_galeri->add_galeri($data);
			redirect('admin/galeri');
	}

	public function galeri_edit($id_galeri)
	{
		$check_galeri = $this->model_galeri->single_galeri($id_galeri);

		if(!$check_galeri)
		{
			echo '<div class="modal-body"><p class="text-center">Maaf data galeri satuan tidak ditemukan!</p></div>';
			exit;
		}

		$data['galeri'] = $check_galeri;
		$this->load->view('admin/galeri/galeri_edit', $data);
	}

	public function galeri_editsave()
	{
		$id = $this->input->post('id_galeri');
		$data = [
			'judul' => $this->input->post('judul'),
			'gambar' => $this->input->post('image_galeri'),
		];
		$this->model_galeri->update_galeri($id, $data);
		echo json_encode(['status' => 'sukses']);
	}

	public function delete($id) 
	{
		$this->model_galeri->delete($id);
		redirect('admin/galeri');
	}

	public function galeri_upload()
		{
			if( !isset($_FILES['img_file']['name']) || !isset($_FILES['img_file']['tmp_name']) )
			{
				$response = array(
					'status'	=> 'gagal',
					'pesan'		=> 'Maaf, tidak ada file yang dilampirkan.',
				);
				$this->set_output($response);
			}

			$config['upload_path'] = './uploads/image_galeri/';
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

			$link = base_url().'uploads/image_galeri/'.$nama_file.$ext_file;

			// JIKA BERHASIL DISIMPAN
			$response = array(
				'status'	=> 'sukses',
				'pesan'		=> 'Data lampiran berhasil diupload.',
				'link_url'	=> $link,
			);
			$this->set_output($response);
		}

		public function galeri_delete_post()
		{
			$id_galeri = $this->input->post('id_galeri');

			// Ambil data galeri berdasarkan ID
			$check_galeri = $this->model_galeri->single_galeri($id_galeri);
			if(!$check_galeri)
			{
				$response = array(
					'status'    => 'gagal',
					'pesan'     => 'Tidak ditemukan',
				);
				$this->set_output($response);
			}

			$this->model_galeri->delete_galeri($id_galeri);
			$response = array(
				'status'    => 'sukses',
				'pesan'     => 'Berhasil dihapus',
			);
			$this->set_output($response);
		}
}

?>