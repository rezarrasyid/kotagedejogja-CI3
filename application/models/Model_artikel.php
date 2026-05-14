<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_artikel extends CI_Model {

	public function list_artikel()
	{
		$this->db->order_by('id_artikel', 'desc');
		$query = $this->db->get('artikel');
		return $query->result();
	}

	public function single_artikel($id_artikel)
	{
		$this->db->where('id_artikel', $id_artikel);
		$query = $this->db->get('artikel');
		return $query->row();
	}

	public function add_artikel($data)
	{
		$this->db->insert('artikel', $data);
		return $this->db->insert_id();
	}

	public function update_artikel($id_artikel, $data)
	{
		$this->db->where('id_artikel', $id_artikel);
		$this->db->update('artikel', $data);
		$this->db->reset_query();
	   
	}

	public function delete_artikel($id_artikel)
	{
		$this->db->where('id_artikel', $id_artikel);
		$this->db->delete('artikel');
		$this->db->reset_query();
	}

	public function get_total_artikel()
	{
		return $this->db->count_all('artikel');
	}

	public function get_artikel_terbaru($limit = 5)
	{
		$this->db->order_by('tanggal_dibuat', 'DESC');
		$this->db->limit($limit);
		return $this->db->get('artikel')->result();
	}

	public function get_all()
	{
	    $this->db->where('status', 1);
		$this->db->order_by('tanggal_dibuat', 'DESC');
		return $this->db->get('artikel')->result();
	}

	public function get_by_slug($slug)
	{
		return $this->db->get_where('artikel', ['slug_artikel' => $slug])->row();
	}
	
	public function get_all_seo()
    {
    	$this->db->where('status', 1); // misal hanya artikel aktif
    	return $this->db->get('artikel')->result();
    }

}
?>