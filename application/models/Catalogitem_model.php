<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Catalogitem_model extends CI_Model
{

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	public function get_all()
	{
		$query = $this->db->get('catalog_items');
		return $query->result();
	}

	public function get_by_id($id)
	{
		$query = $this->db->get_where('catalog_items', array('id' => $id));
		return $query->row();
	}

	public function insert($data)
	{
		return $this->db->insert('catalog_items', $data);
	}

	public function update($id, $data)
	{
		$this->db->where('id', $id);
		return $this->db->update('catalog_items', $data);
	}

	public function delete($id)
	{
		return $this->db->delete('catalog_items', array('id' => $id));
	}

	public function get_active()
	{
		$this->db->where('status', 'active');
		$query = $this->db->get('catalog_items');
		return $query->result();
	}

	public function get_total_count()
	{
		return $this->db->count_all('catalog_items');
	}

	public function get_active_count()
	{
		$this->db->where('status', 'active');
		return $this->db->count_all_results('catalog_items');
	}
}
