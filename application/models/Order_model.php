<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Order_model extends CI_Model
{

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	public function get_all()
	{
		$this->db->select('orders.*, catalog_items.name as item_name');
		$this->db->from('orders');
		$this->db->join('catalog_items', 'orders.item_id = catalog_items.id');
		$query = $this->db->get();
		return $query->result();
	}

	public function get_by_id($id)
	{
		$this->db->select('orders.*, catalog_items.name as item_name');
		$this->db->from('orders');
		$this->db->join('catalog_items', 'orders.item_id = catalog_items.id');
		$this->db->where('orders.id', $id);
		$query = $this->db->get();
		return $query->row();
	}

	public function insert($data)
	{
		return $this->db->insert('orders', $data);
	}

	public function update($id, $data)
	{
		$this->db->where('id', $id);
		return $this->db->update('orders', $data);
	}

	public function delete($id)
	{
		return $this->db->delete('orders', array('id' => $id));
	}

	public function get_total_count()
	{
		return $this->db->count_all('orders');
	}

	public function get_status_count($status)
	{
		$this->db->where('status', $status);
		return $this->db->count_all_results('orders');
	}

	public function get_recent_orders($limit = 5)
	{
		$this->db->select('orders.*, catalog_items.name as item_name');
		$this->db->from('orders');
		$this->db->join('catalog_items', 'orders.item_id = catalog_items.id');
		$this->db->order_by('orders.order_date', 'DESC');
		$this->db->limit($limit);
		$query = $this->db->get();
		return $query->result();
	}
}
