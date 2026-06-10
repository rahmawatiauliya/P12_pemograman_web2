<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Dompdf\Dompdf;
use Dompdf\Options;

class User extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('form_validation');

        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    public function index()
    {
        $data['users'] = $this->User_model->get_all_users();
        $this->load->view('users', $data);
    }

    public function add()
    {
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');
        $this->form_validation->set_rules('full_name', 'Full Name', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('users_add');
        } else {
            $data = array(
                'username'  => $this->input->post('username'),
                'password'  => md5($this->input->post('password')),
                'full_name' => $this->input->post('full_name')
            );

            // Upload Foto
            if (!empty($_FILES['foto']['name'])) {
                $config['upload_path']   = './uploads/';
                $config['allowed_types'] = 'jpg|png|jpeg';
                $config['encrypt_name']  = TRUE;

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('foto')) {
                    $upload_data = $this->upload->data();
                    $data['foto'] = $upload_data['file_name'];

                    // Resize Otomatis
                    $config_resize['image_library'] = 'gd2';
                    $config_resize['source_image']  = './uploads/' . $upload_data['file_name'];
                    $config_resize['width']         = 300;
                    $config_resize['height']        = 300;
                    $this->load->library('image_lib', $config_resize);
                    $this->image_lib->resize();
                }
            }

            $this->User_model->insert_user($data);
            $this->session->set_flashdata('success', 'Data user berhasil ditambahkan.');
            redirect('user');
        }
    }

    public function edit($id)
    {
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('full_name', 'Full Name', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['user'] = $this->User_model->get_user_by_id($id);
            if (empty($data['user'])) {
                show_404();
            }
            $this->load->view('users_edit', $data);
        } else {
            $data = array(
                'username'  => $this->input->post('username'),
                'full_name' => $this->input->post('full_name')
            );
            $password = $this->input->post('password');
            if (!empty($password)) {
                $data['password'] = md5($password);
            }

            // Upload Foto Baru
            if (!empty($_FILES['foto']['name'])) {
                $config['upload_path']   = './uploads/';
                $config['allowed_types'] = 'jpg|png|jpeg';
                $config['encrypt_name']  = TRUE;

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('foto')) {
                    $upload_data = $this->upload->data();
                    $data['foto'] = $upload_data['file_name'];

                    // Resize Otomatis
                    $config_resize['image_library'] = 'gd2';
                    $config_resize['source_image']  = './uploads/' . $upload_data['file_name'];
                    $config_resize['width']         = 300;
                    $config_resize['height']        = 300;
                    $this->load->library('image_lib', $config_resize);
                    $this->image_lib->initialize($config_resize);
                    $this->image_lib->resize();
                }
            }

            $this->User_model->update_user($id, $data);
            $this->session->set_flashdata('success', 'Data user berhasil diupdate.');
            redirect('user');
        }
    }

    public function delete($id)
    {
        if ($this->session->userdata('role') !== 'administrator') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses untuk menghapus data!');
            redirect('user');
        }
        $this->User_model->delete_user($id);
        $this->session->set_flashdata('success', 'Data user berhasil dihapus.');
        redirect('user');
    }

    public function export_excel()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'No');
        $sheet->setCellValue('B1', 'Username');
        $sheet->setCellValue('C1', 'Full Name');

        $users = $this->User_model->get_all_users();
        $row = 2;
        $no  = 1;
        foreach ($users as $user) {
            $sheet->setCellValue('A' . $row, $no);
            $sheet->setCellValue('B' . $row, $user->username);
            $sheet->setCellValue('C' . $row, $user->full_name);
            $row++;
            $no++;
        }

        $filename = "data-users-" . date('Y-m-d') . ".xlsx";
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        ob_end_clean();
        $writer->save('php://output');
        exit;
    }

    public function export_pdf()
    {
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Arial');

        $dompdf = new Dompdf($options);

        $users = $this->User_model->get_all_users();
        $html  = $this->load->view("pdf_report", ["users" => $users], true);

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("laporan_users.pdf", array("Attachment" => 0));
        exit;
    }

    public function generate_qrcode()
    {
        $this->load->library('ciqrcode');
        $config['errorlog'] = false;
        $this->ciqrcode->initialize($config);

        $params['data']     = site_url('user');
        $params['level']    = 'H';
        $params['size']     = 10;
        $file_name          = 'qrcode_site.png';
        $params['savename'] = FCPATH . 'qrcode/' . $file_name;

        $this->ciqrcode->generate($params);

        echo '<h3>QR Code Berhasil Dibuat:</h3>';
        echo '<img src="' . base_url('qrcode/' . $file_name) . '">';
        echo '<br><br><a href="' . site_url('user') . '">Kembali</a>';
    }

} 