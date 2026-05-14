<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Paket extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		if (!$this->ion_auth->logged_in())
		{
			redirect('auth/login');
		}
		$this->load->model('model_paket');
		$this->load->model('model_galeri_paket');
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
		$this->load->view('admin/paket/paket_view');
	}

	public function paket_daftar()
	{
		$daftar_paket = $this->model_paket->list_paket();
		$daftar_input = array();
		foreach ($daftar_paket as $key)
		{
			$status = '';
			if ($key->status == 1) {
				$status = '<span class="badge bg-success">Aktif</span>';
			} else {
				$status = '<span class="badge bg-primary">Nonaktif</span>';
			}

			// BAHAN SATUAN
			$bahan_input = array(
				$key->nama_paket,
				$key->durasi,
				$status,
				'<a href="'.base_url('admin/paket/paket_detail/'.$key->id_paket).'" class="btn btn-primary btn-sm m-1">Detail</a>'.
				'<a href="javascript:;" class="btn btn-danger btn-sm btn-delete m-1" data-id="'.$key->id_paket.'">Delete</a>',
			);
			array_push($daftar_input, $bahan_input);
		};

		$response=array(
			'data' => $daftar_input
		);
		$this ->set_output($response);
	}

	public function paket_add()
	{
		$this->load->view('admin/paket/paket_add');
	}

	public function paket_addsave()
	{
		$nama = $this->input->post('nama_paket');
		$isi = $this->input->post('deskripsi_paket');
		$durasi = $this->input->post('durasi_paket');
		$waktu_terbaik = $this->input->post('waktu_terbaik');
		$thumbnail = $this->input->post('image_thumb');
		$penulis = $this->input->post('penulis');
		$fasilitas = $this->input->post('fasilitas');
		$status = $this->input->post('status');
		$harga = $this->input->post('harga');
		$slug = url_title($nama, 'dash', TRUE);

		$data = [
			'id_paket' => uniqid(),
			'nama_paket' => $nama,
			'slug_paket' => $slug,
			'deskripsi' => $isi,
			'durasi' => $durasi,
			'waktu_terbaik' => $waktu_terbaik,
			'fasilitas' => $fasilitas,
			'gambar_thumbnail' => $thumbnail,
			'status' => $status
		];

		$this->model_paket->add_paket($data);
		redirect('admin/paket');
	}

	public function paket_detail($id_paket)
	{
		$data['paket'] = $this->model_paket->single_paket($id_paket);
		$this->load->view('admin/paket/paket_detail', $data);
	}

	public function paket_daftarharga()
	{
		$daftarharga_paket = $this->model_paket->list_paketHarga();
		$daftar_input = array();
		foreach ($daftarharga_paket as $key)
		{
			$bahan_input = array(
				$key->minimal_orang,
				$key->maksimal_orang,
				$key->harga_per_orang,
				$key->keterangan,
				'<a href="javascript:;" class="btn btn-danger btn-sm btn-delete m-1" data-id="'.$key->id_harga.'">Delete</a>',
			);
			array_push($daftar_input, $bahan_input);
		};

		$response=array(
			'data' => $daftar_input
		);
		$this ->set_output($response);
	}

	public function paket_addHarga($id_paket)
	{
		$data['paket'] = $this->model_paket->single_paket($id_paket);
		$this->load->view('admin/paket/paket_addHarga', $data);
	}

	public function paket_addsaveHarga()
	{
		$id_paket = $this->input->post('id_paket');

		$data = [
			'id_paket' => $id_paket,
			'minimal_orang' => $this->input->post('minimal_orang'),
			'maksimal_orang' => $this->input->post('maksimal_orang'),
			'harga_per_orang' => $this->input->post('harga'),
			'keterangan' => $this->input->post('keterangan')
		];

		$this->model_paket->add_paketHarga($data);
		redirect('admin/paket/paket_detail/'. $id_paket);
	}

	public function paket_edit($id_paket)
	{
		$data['paket'] = $this->model_paket->single_paket($id_paket);
		$this->load->view('admin/paket/paket_edit', $data);
	}

	public function paket_editsave()
	{
		$id_paket = $this->input->post('id_paket');
		$nama = $this->input->post('nama_paket');
		$isi = $this->input->post('deskripsi_paket');
		$durasi = $this->input->post('durasi_paket');
		$waktu_terbaik = $this->input->post('waktu_terbaik');
		$thumbnail = $this->input->post('image_thumb');
		$penulis = $this->input->post('penulis');
		$fasilitas = $this->input->post('fasilitas');
		$status = $this->input->post('status');
		$harga = $this->input->post('harga');
		$slug = url_title($nama, 'dash', TRUE);

		$data = [
			'nama_paket' => $nama,
			'slug_paket' => $slug,
			'deskripsi' => $isi,
			'durasi' => $durasi,
			'waktu_terbaik' => $waktu_terbaik,
			'fasilitas' => $fasilitas,
			'gambar_thumbnail' => $thumbnail,
			'status' => $status
		];

		$this->model_paket->update_paket($id_paket, $data);
		redirect('admin/paket');
	}

	public function paket_delete_post()
	{
		$id_paket = $this->input->post('id_paket');

		// Ambil data paket berdasarkan ID
		$check_paket = $this->model_paket->single_paket($id_paket);
		if(!$check_paket)
		{
			$response = array(
				'status'    => 'gagal',
				'pesan'     => 'Tidak ditemukan',
			);
			$this->set_output($response);
		}

		$this->model_paket->delete_paket($id_paket);
		$response = array(
			'status'    => 'sukses',
			'pesan'     => 'Berhasil dihapus',
		);
		$this->set_output($response);
	}

	public function paketHarga_delete_post()
	{
		$id_harga = $this->input->post('id_harga');

		// Ambil data harga berdasarkan ID
		$check_harga = $this->model_paket->single_harga($id_harga);
		if(!$check_harga)
		{
			$response = array(
				'status'    => 'gagal',
				'pesan'     => 'Tidak ditemukan',
			);
			$this->set_output($response);
		}

		$this->model_paket->delete_paketHarga($id_harga);
		$response = array(
			'status'    => 'sukses',
			'pesan'     => 'Berhasil dihapus',
		);
		$this->set_output($response);
	}
	
	public function paket_galeri_daftar()
	{
		$daftar_galeri = $this->model_galeri_paket->list_galeri_paket();
		$daftar_input = array();
		foreach ($daftar_galeri as $key)
		{
			// BAHAN SATUAN
			$bahan_input = array(
				$key->judul,
				$key->tanggal_upload,
				'<a href="javascript:;" class="btn btn-primary btn-sm btn-galeri-detail m-1" data-id="'.$key->id_galeri_paket.'">Detail</a>'.
				'<a href="javascript:;" class="btn btn-danger btn-sm btn-delete-galeri m-1" data-id="'.$key->id_galeri_paket.'">Delete</a>',
			);
			array_push($daftar_input, $bahan_input);
		};

		$response=array(
			'data' => $daftar_input
		);
		$this ->set_output($response);
	}

	public function paket_galeri_add($id_paket) 
	{
		$data['paket'] = $this->model_paket->single_paket($id_paket);
		$this->load->view('admin/paket/paket_galeriadd', $data);
	}

	public function galeri_addsave() 
	{
		$id_paket = $this->input->post('id_paket');

		$data = [
			'id_galeri_paket' => uniqid(),
			'id_paket' => $id_paket,
			'judul' => $this->input->post('judul'),
			'gambar' => $this->input->post('image_galeri')
		];
		$this->model_galeri_paket->add_galeri_paket($data);
		redirect('admin/paket');
	}

	public function paket_galeri_edit($id_galeri_paket)
	{
		$check_galeri = $this->model_galeri_paket->single_galeri_paket($id_galeri_paket);

		if(!$check_galeri)
		{
			echo '<div class="modal-body"><p class="text-center">Maaf data galeri satuan tidak ditemukan!</p></div>';
			exit;
		}

		$data['galeri'] = $check_galeri;
		$this->load->view('admin/paket/paket_galeriedit', $data);
	}

	public function paket_galeri_editsave()
	{
		$id = $this->input->post('id_galeri_paket');
		$data = [
			'judul' => $this->input->post('judul'),
			'gambar' => $this->input->post('image_galeri'),
		];
		$this->model_galeri_paket->update_galeri_paket($id, $data);
		echo json_encode(['status' => 'sukses']);
	}

	public function paket_delete($id) 
	{
		$this->model_galeri_paket->delete($id);
		redirect('admin/paket');
	}

	public function paket_galeri_upload()
	{
		if( !isset($_FILES['img_file']['name']) || !isset($_FILES['img_file']['tmp_name']) )
		{
			$response = array(
				'status'	=> 'gagal',
				'pesan'		=> 'Maaf, tidak ada file yang dilampirkan.',
			);
			$this->set_output($response);
		}

		$config['upload_path'] = './uploads/image_paket/';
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

		$link = base_url().'uploads/image_paket/'.$nama_file.$ext_file;

			// JIKA BERHASIL DISIMPAN
		$response = array(
			'status'	=> 'sukses',
			'pesan'		=> 'Data lampiran berhasil diupload.',
			'link_url'	=> $link,
		);
		$this->set_output($response);
	}

	public function paket_galeri_delete_post()
	{
		$id_galeri_paket = $this->input->post('id_galeripaket');

			// Ambil data galeri berdasarkan ID
		$check_galeri = $this->model_galeri_paket->single_galeri_paket($id_galeri_paket);
		if(!$check_galeri)
		{
			$response = array(
				'status'    => 'gagal',
				'pesan'     => 'Tidak ditemukan',
			);
			$this->set_output($response);
		}

		$this->model_galeri_paket->delete_galeri_paket($id_galeri_paket);
		$response = array(
			'status'    => 'sukses',
			'pesan'     => 'Berhasil dihapus',
		);
		$this->set_output($response);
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

		$config['upload_path'] = './uploads/thumbnail_paket/';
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

		$link = base_url().'uploads/thumbnail_paket/'.$nama_file.$ext_file;

			// JIKA BERHASIL DISIMPAN
		$response = array(
			'status'	=> 'sukses',
			'pesan'		=> 'Data lampiran berhasil diupload.',
			'link_url'	=> $link,
		);
		$this->set_output($response);
	}

	public function upload_image() 
	{
		if (isset($_FILES['file']['name'])) {
			$config['upload_path'] = './uploads/paket/';
			$config['allowed_types'] = 'jpg|jpeg|png|gif';
			$config['encrypt_name'] = TRUE;
			$this->load->library('upload', $config);

			if ($this->upload->do_upload('file')) {
				$data = $this->upload->data();
				echo base_url('uploads/paket/' . $data['file_name']);
			} else {
				echo 'GAGAL';
			}
		}
	}

}
