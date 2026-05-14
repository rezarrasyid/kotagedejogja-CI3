<?php
class Model_galeri_paket extends CI_Model {

	public function list_galeri_paket() {
		return $this->db->get('galeri_paket')->result();
	}

	public function single_galeri_paket($id_galeri_paket)
	{
		$this->db->where('id_galeri_paket', $id_galeri_paket);
		$query = $this->db->get('galeri_paket');
		return $query->row();
	}

	public function add_galeri_paket($data) {
		return $this->db->insert('galeri_paket', $data);
	}

	public function update_galeri_paket($id_galeri_paket, $data)
	{
		$this->db->where('id_galeri_paket', $id_galeri_paket);
		$this->db->update('galeri_paket', $data);
		$this->db->reset_query();

	}

	public function delete_galeri_paket($id_galeri_paket) {
		$this->db->where('id_galeri_paket', $id_galeri_paket);
		return $this->db->delete('galeri_paket');
	}

	public function count_galeri_paket()
	{
		return $this->db->count_all('galeri_paket');
	}

	public function get_home_gallery($limit = 9)
	{
		$this->db->order_by('tanggal_upload', 'DESC');
		$this->db->limit($limit);
		return $this->db->get('galeri_paket')->result();
	}

	public function get_galeri_by_paket($id_paket)
	{
	    return $this->db->get_where('galeri_paket', ['id_paket' => $id_paket])->result();
	}

}

?>