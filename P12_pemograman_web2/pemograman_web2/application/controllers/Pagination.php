<?php
class Pagination extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Pagination_model');
        $this->load->library(['pagination', 'session', 'form_validation', 'upload', 'image_lib']);
        $this->load->helper(['url', 'tgl_indo']);
    }

    public function index() {
        // Logika Pencarian
        if ($this->input->post('submit')) {
            $data['keyword'] = trim((string)$this->input->post('keyword'));
            $this->session->set_userdata('keyword', $data['keyword']);
        } else {
            $data['keyword'] = ($this->session->userdata('keyword')) ? $this->session->userdata('keyword') : '';
        }

        if ($this->input->post('reset')) {
            $this->session->unset_userdata('keyword');
            $data['keyword'] = '';
            redirect('pagination');
        }

        // Konfigurasi Pagination
        $config['base_url'] = site_url('pagination/index');
        $config['total_rows'] = $this->Pagination_model->get_count($data['keyword']);
        $config['per_page'] = 5; 
        $config['uri_segment'] = 3;
        
        // Solusi PHP 8.1: Pastikan offset adalah string angka, bukan NULL
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : '0';
        $config['cur_page'] = $page;

        // Styling Bootstrap 5 Lengkap
        $config['full_tag_open'] = '<nav><ul class="pagination justify-content-center">';
        $config['full_tag_close'] = '</ul></nav>';
        
        $config['first_link'] = 'First';
        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';
        
        $config['last_link'] = 'Last';
        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tag_close'] = '</li>';
        
        $config['next_link'] = '&raquo;';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        
        $config['prev_link'] = '&laquo;';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        
        $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
        $config['cur_tag_close'] = '</a></li>';
        
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        
        $config['attributes'] = array('class' => 'page-link');

        $this->pagination->initialize($config);
        
        $data['users'] = $this->Pagination_model->get_users($config['per_page'], (int)$page, $data['keyword']);
        $data['pagination'] = $this->pagination->create_links();
        $data['total_rows'] = $config['total_rows'];
        $data['start'] = (int)$page;
        
        $this->load->view('Pagination', $data);
    }

    public function add() {
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('full_name', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == TRUE) {
            $data = [
                'username' => $this->input->post('username'),
                'full_name' => $this->input->post('full_name'),
                'password' => md5($this->input->post('password')),
                'role' => 'user',
                'created_at' => date('Y-m-d H:i:s')
            ];

            if (!empty($_FILES['foto']['name'])) {
                $config['upload_path'] = './uploads/';
                $config['allowed_types'] = 'jpg|png|jpeg';
                $config['encrypt_name'] = TRUE;
                $this->upload->initialize($config);

                if ($this->upload->do_upload('foto')) {
                    $upload_data = $this->upload->data();
                    $data['foto'] = $upload_data['file_name'];

                    $config_resize['image_library'] = 'gd2';
                    $config_resize['source_image'] = './uploads/' . $upload_data['file_name'];
                    $config_resize['width'] = 300;
                    $config_resize['height'] = 300;
                    $this->image_lib->initialize($config_resize);
                    $this->image_lib->resize();
                }
            }

            $this->Pagination_model->insert_user($data);
            $this->session->set_flashdata('success', 'User berhasil ditambahkan!');
        } else {
            $this->session->set_flashdata('error', validation_errors());
        }
        redirect('pagination');
    }

    public function edit($id) {
        $data['user'] = $this->Pagination_model->get_user_by_id($id);
        if (empty($data['user'])) {
            show_404();
        }
        $this->load->view('Pagination_edit', $data);
    }

    public function update() {
        $id = $this->input->post('id');
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('full_name', 'Nama Lengkap', 'required');

        if ($this->form_validation->run() == TRUE) {
            $data = [
                'username' => $this->input->post('username'),
                'full_name' => $this->input->post('full_name')
            ];

            if ($this->input->post('password')) {
                $data['password'] = md5($this->input->post('password'));
            }

            if (!empty($_FILES['foto']['name'])) {
                $config['upload_path'] = './uploads/';
                $config['allowed_types'] = 'jpg|png|jpeg';
                $config['encrypt_name'] = TRUE;
                $this->upload->initialize($config);

                if ($this->upload->do_upload('foto')) {
                    $upload_data = $this->upload->data();
                    $data['foto'] = $upload_data['file_name'];
                }
            }

            $this->Pagination_model->update_user($id, $data);
            $this->session->set_flashdata('success', 'User berhasil diupdate!');
            redirect('pagination');
        } else {
            $this->edit($id);
        }
    }

    public function delete($id) {
        $this->Pagination_model->delete_user($id);
        $this->session->set_flashdata('success', 'User berhasil dihapus!');
        redirect('pagination');
    }

    public function export_pdf() {
        $this->load->library('pdf_gen');
        $data['users'] = $this->Pagination_model->get_all_users();
        $data['title'] = 'Laporan Data Users';
        $this->pdf_gen->generate('pdf_users', $data, 'Laporan_Users');
    }
}