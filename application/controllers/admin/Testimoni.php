<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Testimoni extends CI_Controller {

	public function __construct() 
	{
		parent::__construct();
		if (!$this->ion_auth->logged_in())
		{
			redirect('auth/login');
		}
		$this->load->model('model_testimoni');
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
		$data['jumlah_testimoni'] = $this->model_testimoni->count_testimoni();
		$this->load->view('admin/testimoni/testimoni_view', $data);
	}

	public function testimoni_daftar()
	{
		$daftar_testimoni = $this->model_testimoni->list_testimoni();
		$daftar_input = array();
		foreach ($daftar_testimoni as $key)
		{
			// BAHAN SATUAN
			$bahan_input = array(
				$key->nama,
				$key->tanggal_upload,
				'<a href="javascript:;" class="btn btn-primary btn-sm btn-testimoni-detail m-1" data-id="'.$key->id_testimoni.'">Detail</a>'.
				'<a href="javascript:;" class="btn btn-danger btn-sm btn-delete m-1" data-id="'.$key->id_testimoni.'">Delete</a>',
			);
			array_push($daftar_input, $bahan_input);
		};

		$response=array(
			'data' => $daftar_input
		);
		$this ->set_output($response);
	}

	public function testimoni_add() 
	{
		$this->load->view('admin/testimoni/testimoni_add');
	}

	public function testimoni_addsave() 
	{
		$data = [
			'id_testimoni' => uniqid(),
			'nama' => $this->input->post('judul'),
			'gambar' => $this->input->post('image_testimoni')
		];
		$this->model_testimoni->add_testimoni($data);
		redirect('admin/testimoni');
	}

	public function testimoni_edit($id_testimoni)
	{
		$check_testimoni = $this->model_testimoni->single_testimoni($id_testimoni);

		if(!$check_testimoni)
		{
			echo '<div class="modal-body"><p class="text-center">Maaf data testimoni satuan tidak ditemukan!</p></div>';
			exit;
		}

		$data['testimoni'] = $check_testimoni;
		$this->load->view('admin/testimoni/testimoni_edit', $data);
	}

	public function testimoni_editsave()
	{
		$id = $this->input->post('id_testimoni');
		$data = [
			'nama' => $this->input->post('judul'),
			'gambar' => $this->input->post('image_testimoni'),
		];
		$this->model_testimoni->update_testimoni($id, $data);
		echo json_encode(['status' => 'sukses']);
	}

	public function delete($id) 
	{
		$this->model_testimoni->delete($id);
		redirect('admin/testimoni');
	}

	public function testimoni_upload()
	{
		if( !isset($_FILES['img_file']['name']) || !isset($_FILES['img_file']['tmp_name']) )
		{
			$response = array(
				'status'	=> 'gagal',
				'pesan'		=> 'Maaf, tidak ada file yang dilampirkan.',
			);
			$this->set_output($response);
		}

		$config['upload_path'] = './uploads/image_testimoni/';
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

		$link = base_url().'uploads/image_testimoni/'.$nama_file.$ext_file;

			// JIKA BERHASIL DISIMPAN
		$response = array(
			'status'	=> 'sukses',
			'pesan'		=> 'Data lampiran berhasil diupload.',
			'link_url'	=> $link,
		);
		$this->set_output($response);
	}

	public function testimoni_delete_post()
	{
		$id_testimoni = $this->input->post('id_testimoni');

			// Ambil data testimoni berdasarkan ID
		$check_testimoni = $this->model_testimoni->single_testimoni($id_testimoni);
		if(!$check_testimoni)
		{
			$response = array(
				'status'    => 'gagal',
				'pesan'     => 'Tidak ditemukan',
			);
			$this->set_output($response);
		}

		$this->model_testimoni->delete_testimoni($id_testimoni);
		$response = array(
			'status'    => 'sukses',
			'pesan'     => 'Berhasil dihapus',
		);
		$this->set_output($response);
	}
}

?>