<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Order extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('order_model');
        $this->load->helper('url');
    }

    public function index()
    {
        // Perhaps list orders for user, but since no user auth, redirect to catalog
        redirect('catalog');
    }

    // Admin can view orders via Admin controller
}
