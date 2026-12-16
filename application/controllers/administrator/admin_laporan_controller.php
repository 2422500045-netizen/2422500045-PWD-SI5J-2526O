<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_laporan_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_admin_logged_in();
        $this->load->model('pesanan_model');
    }

    public function index()
    {
        $data['tgl_mulai'] = trim((string) $this->input->post('tgl_mulai', TRUE));
        $data['tgl_akhir'] = trim((string) $this->input->post('tgl_akhir', TRUE));
        $data['list_laporan'] = array();

        if ($data['tgl_mulai'] !== '' && $data['tgl_akhir'] !== '') {
            if ($data['tgl_mulai'] > $data['tgl_akhir']) {
                $this->session->set_flashdata(
                    'message',
                    '<div class="alert alert-warning">Tanggal mulai tidak boleh lebih besar dari tanggal akhir.</div>'
                );
            } else {
                $data['list_laporan'] = $this->pesanan_model->get_laporan_between(
                    $data['tgl_mulai'],
                    $data['tgl_akhir']
                );
            }
        }

        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/laporan/index', $data);
        $this->load->view('administrator/templates/footer');
    }
}
