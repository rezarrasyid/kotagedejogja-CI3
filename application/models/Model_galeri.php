<?php
class Model_galeri extends CI_Model {

	public function list_galeri() {
		return $this->db->get('galeri')->result();
	}

	public function single_galeri($id_galeri)
	{
		$this->db->where('id_galeri', $id_galeri);
		$query = $this->db->get('galeri');
		return $query->row();
	}

	public function add_galeri($data) {
		return $this->db->insert('galeri', $data);
	}

	public function update_galeri($id_galeri, $data)
	{
		$this->db->where('id_galeri', $id_galeri);
		$this->db->update('galeri', $data);
		$this->db->reset_query();

	}

	public function delete_galeri($id_galeri) {
		$this->db->where('id_galeri', $id_galeri);
		return $this->db->delete('galeri');
	}

	public function count_galeri()
	{
		return $this->db->count_all('galeri');
	}

	public function get_home_gallery($limit = 9)
	{
		$this->db->order_by('tanggal_upload', 'DESC');
		$this->db->limit($limit);
		return $this->db->get('galeri')->result();
	}

}

?>