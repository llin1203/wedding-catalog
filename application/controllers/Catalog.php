<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Catalog extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('catalogitem_model');
		$this->load->model('order_model');
		$this->load->helper('url');
		$this->load->library('form_validation');
	}

	public function index()
	{
		$data['items'] = $this->catalogitem_model->get_active();
		$this->load->view('catalog/index', $data);
	}

	public function item($id)
	{
		$data['item'] = $this->catalogitem_model->get_by_id($id);
		if (! $data['item']) {
			show_404();
		}
		$this->load->view('catalog/item', $data);
	}

	public function order($id)
	{
		$item = $this->catalogitem_model->get_by_id($id);
		if (! $item) {
			show_404();
		}

		$this->form_validation->set_rules('customer_contact', 'Contact', 'required');
		$this->form_validation->set_rules('book_date', 'Booking Date', 'required');

		if ($this->form_validation->run() == FALSE) {
			$data['item'] = $item;
			$this->load->view('catalog/order', $data);
		} else {
			$order_data = array(
				'item_id' => $id,
				'customer_contact' => $this->input->post('customer_contact'),
				'book_date' => $this->input->post('book_date'),
				'status' => 'pending'
			);

			$this->order_model->insert($order_data);

			// Redirect to WhatsApp
			$message = "Hi, My Email is {$this->input->post('customer_contact')} I want to book {$item->name} for date: {$this->input->post('book_date')}";
			$whatsapp_url = "https://wa.me/6287869346769?text=".urlencode($message);
			redirect($whatsapp_url);
		}
	}
}
