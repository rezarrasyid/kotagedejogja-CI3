<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_paket extends CI_Model {

	public function list_paket()
	{
		$this->db->order_by('id_paket', 'desc');
		$query = $this->db->get('paket');
		return $query->result();
	}

	public function list_paketHarga()
	{
		$this->db->order_by('id_paket', 'desc');
		$query = $this->db->get('paket_harga');
		return $query->result();
	}

	public function single_paket($id_paket)
	{
		$this->db->where('id_paket', $id_paket);
		$query = $this->db->get('paket');
		return $query->row();
	}

	public function single_harga($id_harga)
	{
		$this->db->where('id_harga', $id_harga);
		$query = $this->db->get('paket_harga');
		return $query->row();
	}

	public function add_paket($data)
	{
		$this->db->insert('paket', $data);
		return $this->db->insert_id();
	}

	public function add_paketHarga($data)
	{
		$this->db->insert('paket_harga', $data);
		return $this->db->insert_id();
	}

	public function update_paket($id_paket, $data)
	{
		$this->db->where('id_paket', $id_paket);
		$this->db->update('paket', $data);
		$this->db->reset_query();
	}

	public function delete_paket($id_paket)
	{
		$this->db->where('id_paket', $id_paket);
		$this->db->delete('paket');
		$this->db->reset_query();
	}

	public function delete_paketHarga($id_harga)
	{
		$this->db->where('id_harga', $id_harga);
		$this->db->delete('paket_harga');
		$this->db->reset_query();
	}

	public function get_total_paket()
	{
		return $this->db->count_all('paket');
	}

	public function get_all()
	{
		$this->db->order_by('id_paket', 'DESC');
		return $this->db->get('paket')->result();
	}

	public function get_by_slug($slug)
	{
		return $this->db->get_where('paket', ['slug_paket' => $slug])->row();
	}

	public function get_harga_by_id($id_paket)
	{
		return $this->db
		->where('id_paket', $id_paket)
		->order_by('minimal_orang', 'asc')
		->get('paket_harga')
		->result();
	}

    public function get_3_terbaru()
    {
        $this->db->select('p.id_paket, p.nama_paket, p.slug_paket, p.gambar_thumbnail, MIN(h.harga_per_orang) as harga_per_orang');
        $this->db->from('paket p');
        $this->db->join('paket_harga h', 'h.id_paket = p.id_paket', 'left');
        $this->db->where('p.status', 1);
        $this->db->group_by('p.id_paket, p.nama_paket, p.slug_paket, p.gambar_thumbnail, p.tanggal_dibuat');
        $this->db->order_by('p.tanggal_dibuat', 'DESC');
        $this->db->limit(3);
        return $this->db->get()->result();
    }
	
	public function get_all_seo()
    {
    	$this->db->where('status', 1); // hanya paket aktif
    	return $this->db->get('paket')->result();
    }

}
?>