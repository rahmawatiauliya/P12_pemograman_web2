<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use chriskacerguis\RestServer\RestController;

class Restapi extends RestController {

    function __construct()
    {
        parent::__construct();
        $this->load->model('Students_model');
    }

    // ========================
    // HELPER - Pretty Response
    // ========================
    private function pretty_response($data, $status_code)
    {
        $this->output->set_status_header($status_code);
        $this->output->set_content_type('application/json');
        $this->output->set_output(
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );
    }

    // ========================
    // READ - GET
    // ========================
    public function index_get()
    {
        $id = $this->get('id');

        if ($id === NULL) {
            $students = $this->Students_model->get_all_students();
            $this->pretty_response($students, RestController::HTTP_OK);
        } else {
            if (!is_numeric($id)) {
                $this->pretty_response(
                    ['status' => FALSE, 'message' => 'Invalid ID format'],
                    RestController::HTTP_BAD_REQUEST
                );
                return;
            }

            $student = $this->Students_model->get_student_by_id((int)$id);
            if ($student) {
                $this->pretty_response($student, RestController::HTTP_OK);
            } else {
                $this->pretty_response(
                    ['status' => FALSE, 'message' => 'Student not found'],
                    RestController::HTTP_NOT_FOUND
                );
            }
        }
    }

    // ========================
    // CREATE - POST
    // ========================
    public function index_post()
    {
        // ✅ Fix: validasi field sesuai kolom database
        $required = ['nim', 'nama_lengkap', 'jurusan', 'angkatan'];
        foreach ($required as $field) {
            if (!$this->post($field)) {
                $this->pretty_response(
                    ['status' => FALSE, 'message' => "Field '$field' is required"],
                    RestController::HTTP_BAD_REQUEST
                );
                return;
            }
        }

        // ✅ Fix: $data sesuai kolom database, hapus role & password_hash
        $data = [
            'nim'          => $this->post('nim'),
            'nama_lengkap' => $this->post('nama_lengkap'),
            'jurusan'      => $this->post('jurusan'),
            'angkatan'     => $this->post('angkatan')
        ];

        if ($this->Students_model->insert_student($data)) {
            $this->pretty_response(
                ['status' => TRUE, 'message' => 'Student created successfully'],
                RestController::HTTP_CREATED
            );
        } else {
            $this->pretty_response(
                ['status' => FALSE, 'message' => 'Failed to create student'],
                RestController::HTTP_BAD_REQUEST
            );
        }
    }

    // ========================
    // UPDATE - PUT
    // ========================
    public function index_put()
    {
        $id = $this->put('id') ?: $this->get('id');

        if (!$id || !is_numeric($id)) {
            $this->pretty_response(
                ['status' => FALSE, 'message' => 'Valid ID is required'],
                RestController::HTTP_BAD_REQUEST
            );
            return;
        }

        $data = [];
        if ($this->put('nim'))          $data['nim']          = $this->put('nim');
        if ($this->put('nama_lengkap')) $data['nama_lengkap'] = $this->put('nama_lengkap'); // ✅ Fix: typo 'nam_lengkap'
        if ($this->put('jurusan'))      $data['jurusan']      = $this->put('jurusan');
        if ($this->put('angkatan'))     $data['angkatan']     = $this->put('angkatan');

        if (empty($data)) {
            $this->pretty_response(
                ['status' => FALSE, 'message' => 'No fields provided to update'],
                RestController::HTTP_BAD_REQUEST
            );
            return;
        }

        $updated = $this->Students_model->update_student((int)$id, $data);

        if ($updated) {
            if ($this->db->affected_rows() > 0) {
                $this->pretty_response(
                    ['status' => TRUE, 'message' => 'Student updated successfully'],
                    RestController::HTTP_OK
                );
            } else {
                $this->pretty_response(
                    ['status' => FALSE, 'message' => 'No data changed or ID not found'],
                    RestController::HTTP_OK
                );
            }
        } else {
            $this->pretty_response(
                ['status' => FALSE, 'message' => 'Failed to update student'],
                RestController::HTTP_BAD_REQUEST
            );
        }
    }

    // ========================
    // DELETE - DELETE
    // ========================
    public function index_delete()
    {
        $id = $this->delete('id') ?: $this->get('id');

        if (!$id || !is_numeric($id)) {
            $this->pretty_response(
                ['status' => FALSE, 'message' => 'Valid ID is required'],
                RestController::HTTP_BAD_REQUEST
            );
            return;
        }

        $deleted = $this->Students_model->delete_student((int)$id);

        if ($deleted) {
            if ($this->db->affected_rows() > 0) {
                $this->pretty_response(
                    ['status' => TRUE, 'message' => 'Student deleted successfully'],
                    RestController::HTTP_OK
                );
            } else {
                $this->pretty_response(
                    ['status' => FALSE, 'message' => 'ID not found'],
                    RestController::HTTP_NOT_FOUND
                );
            }
        } else {
            $this->pretty_response(
                ['status' => FALSE, 'message' => 'Failed to delete student'],
                RestController::HTTP_BAD_REQUEST
            );
        }
    }
}