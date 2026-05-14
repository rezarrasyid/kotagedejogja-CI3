<?php
class Model_testimoni extends CI_Model {

  public function list_testimoni() {
    return $this->db->get('testimoni')->result();
  }

  public function single_testimoni($id_testimoni)
  {
    $this->db->where('id_testimoni', $id_testimoni);
    $query = $this->db->get('testimoni');
    return $query->row();
  }

  public function add_testimoni($data) {
    return $this->db->insert('testimoni', $data);
  }

  public function update_testimoni($id_testimoni, $data)
  {
    $this->db->where('id_testimoni', $id_testimoni);
    $this->db->update('testimoni', $data);
    $this->db->reset_query();
     
  }

  public function delete_testimoni($id_testimoni) {
    $this->db->where('id_testimoni', $id_testimoni);
    return $this->db->delete('testimoni');
  }

  public function count_testimoni()
  {
    return $this->db->count_all('testimoni');
  }

  public function get_home_testimoni($limit = 9)
  {
    $this->db->order_by('tanggal_upload', 'DESC');
    $this->db->limit($limit);
    return $this->db->get('testimoni')->result();
  }
}

?>