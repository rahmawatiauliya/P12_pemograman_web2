<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Students_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    // READ ALL
    public function get_all_students()
    {
        $query = $this->db->get('students');
        return $query->result();
    }

    // READ BY ID
    // ✅ Fix: rename get_user_by_id -> get_student_by_id
    public function get_student_by_id($id)
    {
        if (!is_numeric($id)) return NULL;

        $this->db->where('id', (int)$id);
        $query = $this->db->get('students');
        return $query->row();
    }

    // CREATE
    // ✅ Fix: rename insert_user -> insert_student
    public function insert_student($data)
    {
        return $this->db->insert('students', $data);
    }

    // UPDATE
    // ✅ Fix: rename update_user -> update_student
    public function update_student($id, $data)
    {
        if (!is_numeric($id)) return FALSE;

        $this->db->where('id', (int)$id);
        return $this->db->update('students', $data);
    }

    // DELETE
    // ✅ Fix: rename delete_user -> delete_student
    public function delete_student($id)
    {
        if (!is_numeric($id)) return FALSE;

        $this->db->where('id', (int)$id);
        return $this->db->delete('students');
    }

    // LOGIN
    // ✅ Fix: ganti md5() -> password_verify()
    public function check_login($username, $password)
    {
        $this->db->where('username', $username);
        $query = $this->db->get('students');
        $student = $query->row();

        if ($student && password_verify($password, $student->password)) {
            return $student;
        }

        return NULL;
    }
}