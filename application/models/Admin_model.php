<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_by_email($email)
    {
        $query = $this->db->get_where('admins', array('email' => $email));
        return $query->row();
    }

    public function verify_password($password, $hash)
    {
        return password_verify($password, $hash);
    }

    public function insert($data)
    {
        return $this->db->insert('admins', $data);
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('admins', $data);
    }

    public function delete($id)
    {
        return $this->db->delete('admins', array('id' => $id));
    }
}
