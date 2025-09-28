<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('admin_model');
		$this->load->model('catalogitem_model');
		$this->load->model('order_model');
		$this->load->library('session');
		$this->load->helper('url');
		$this->load->library('form_validation');
	}

	public function index()
	{
		if (! $this->session->userdata('admin_logged_in')) {
			redirect('admin/login');
		}
		redirect('admin/dashboard');
	}

	public function login()
	{
		if ($this->session->userdata('admin_logged_in')) {
			redirect('admin/dashboard');
		}

		$this->form_validation->set_rules('email', 'Email', 'required|valid_email');
		$this->form_validation->set_rules('password', 'Password', 'required');

		if ($this->form_validation->run() == FALSE) {
			$this->load->view('admin/login');
		} else {
			$email = $this->input->post('email');
			$password = $this->input->post('password');

			$admin = $this->admin_model->get_by_email($email);

			if ($admin && $this->admin_model->verify_password($password, $admin->password)) {
				$this->session->set_userdata('admin_logged_in', TRUE);
				$this->session->set_userdata('admin_email', $email);
				redirect('admin/dashboard');
			} else {
				$this->session->set_flashdata('error', 'Invalid email or password');
				redirect('admin/login');
			}
		}
	}

	public function logout()
	{
		$this->session->unset_userdata('admin_logged_in');
		$this->session->unset_userdata('admin_email');
		redirect('admin/login');
	}

	public function dashboard()
	{
		if (! $this->session->userdata('admin_logged_in')) {
			redirect('admin/login');
		}

		$data['catalog_items'] = $this->catalogitem_model->get_all();
		$data['orders'] = $this->order_model->get_all();

		// Statistics
		$data['stats'] = array(
			'total_items' => $this->catalogitem_model->get_total_count(),
			'active_items' => $this->catalogitem_model->get_active_count(),
			'total_orders' => $this->order_model->get_total_count(),
			'pending_orders' => $this->order_model->get_status_count('pending'),
			'confirmed_orders' => $this->order_model->get_status_count('confirmed'),
			'completedd_orders' => $this->order_model->get_status_count('completedd')
		);

		$data['recent_orders'] = $this->order_model->get_recent_orders(10);

		$this->load->view('admin/dashboard', $data);
	}

	public function add_item()
	{
		if (! $this->session->userdata('admin_logged_in')) {
			redirect('admin/login');
		}

		$this->form_validation->set_rules('name', 'Name', 'required');
		$this->form_validation->set_rules('price', 'Price', 'required|numeric');

		if ($this->form_validation->run() == FALSE) {
			$this->load->view('admin/add_item');
		} else {
			$data = array(
				'name' => $this->input->post('name'),
				'description' => $this->input->post('description'),
				'price' => $this->input->post('price'),
				'status' => 'active'
			);

			// Handle image upload
			if (! empty($_FILES['image']['name'])) {
				$config['upload_path'] = './uploads/';
				$config['allowed_types'] = 'jpg|jpeg|png|gif';
				$config['max_size'] = 2048;
				$this->load->library('upload', $config);

				if ($this->upload->do_upload('image')) {
					$upload_data = $this->upload->data();
					$data['image'] = $upload_data['file_name'];
				}
			}

			$this->catalogitem_model->insert($data);
			redirect('admin/dashboard');
		}
	}

	public function edit_item($id)
	{
		if (! $this->session->userdata('admin_logged_in')) {
			redirect('admin/login');
		}

		$data['item'] = $this->catalogitem_model->get_by_id($id);

		$this->form_validation->set_rules('name', 'Name', 'required');
		$this->form_validation->set_rules('price', 'Price', 'required|numeric');

		if ($this->form_validation->run() == FALSE) {
			$this->load->view('admin/edit_item', $data);
		} else {
			$update_data = array(
				'name' => $this->input->post('name'),
				'description' => $this->input->post('description'),
				'price' => $this->input->post('price')
			);

			// Handle image upload
			if (! empty($_FILES['image']['name'])) {
				$config['upload_path'] = './uploads/';
				$config['allowed_types'] = 'jpg|jpeg|png|gif';
				$config['max_size'] = 2048;
				$this->load->library('upload', $config);

				if ($this->upload->do_upload('image')) {
					$upload_data = $this->upload->data();
					$update_data['image'] = $upload_data['file_name'];
				}
			}

			$this->catalogitem_model->update($id, $update_data);
			redirect('admin/dashboard');
		}
	}

	public function delete_item($id)
	{
		if (! $this->session->userdata('admin_logged_in')) {
			redirect('admin/login');
		}

		$this->catalogitem_model->delete($id);
		redirect('admin/dashboard');
	}

	public function update_order_status($id)
	{
		if (! $this->session->userdata('admin_logged_in')) {
			redirect('admin/login');
		}

		$status = $this->input->post('status');
		$valid_statuses = ['pending', 'confirmed', 'completedd'];

		if (in_array($status, $valid_statuses)) {
			$this->order_model->update($id, ['status' => $status]);
		}

		redirect('admin/view_orders');
	}

	public function delete_order($id)
	{
		if (! $this->session->userdata('admin_logged_in')) {
			redirect('admin/login');
		}

		$this->order_model->delete($id);
		redirect('admin/view_orders');
	}

	public function view_orders()
	{
		if (! $this->session->userdata('admin_logged_in')) {
			redirect('admin/login');
		}

		$data['orders'] = $this->order_model->get_all();
		$this->load->view('admin/orders', $data);
	}

	public function reports()
	{
		if (! $this->session->userdata('admin_logged_in')) {
			redirect('admin/login');
		}

		// Get report data
		$data['stats'] = array(
			'total_items' => $this->catalogitem_model->get_total_count(),
			'active_items' => $this->catalogitem_model->get_active_count(),
			'total_orders' => $this->order_model->get_total_count(),
			'pending_orders' => $this->order_model->get_status_count('pending'),
			'confirmed_orders' => $this->order_model->get_status_count('confirmed'),
			'completedd_orders' => $this->order_model->get_status_count('completedd')
		);

		$data['orders'] = $this->order_model->get_all();
		$data['catalog_items'] = $this->catalogitem_model->get_all();

		$this->load->view('admin/reports', $data);
	}
}
