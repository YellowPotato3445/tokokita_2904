<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Toko extends CI_Controller {

    function __construct(){
        parent::__construct();
        $this->load->model('Madmin');
          $this->load->library('cart'); // ✅ ADD THIS LINE
    }
public function index()
{
    $id = $this->session->userdata('idKonsumen');
    $data['kategori'] = $this->Madmin->get_all_data('tbl_kategori')->result();

    // Get ALL toko owned by this user
    $data['toko_list'] = $this->db->get_where('tbl_toko', ['idKonsumen' => $id])->result(); // ✅ Array of toko objects

    // You can handle product fetching in view or loop if needed per toko
    $this->load->view('home/layout/header', $data);
    $this->load->view('home/toko/index', $data);
    $this->load->view('home/layout/footer');
}


public function add()
{
    $data['kategori'] = $this->Madmin->get_all_data('tbl_kategori')->result();
    $this->load->view('home/layout/header', $data);
    $this->load->view('home/toko/form_tambah');
    $this->load->view('home/layout/footer');
}


public function save() {
    if (!$this->session->userdata('idKonsumen')) {
        redirect('main/login');
    }

    $id = $this->session->userdata('idKonsumen');
    $nama_toko = $this->input->post('namaToko');
    $deskripsi = $this->input->post('deskripsi');

    $config['upload_path'] = './assets/logo_toko/';
    $config['allowed_types'] = 'jpg|png|jpeg';

    $this->load->library('upload');
    $this->upload->initialize($config);

    if ($this->upload->do_upload('logo')) {
        $data_file = $this->upload->data();
        $data_insert = array(
            'idKonsumen' => $id,
            'namaToko'   => $nama_toko,
            'logo'       => $data_file['file_name'],
            'deskripsi'  => $deskripsi,
            'statusAktif'=> 'Y'
        );
        $this->Madmin->insert('tbl_toko', $data_insert);
        redirect('toko');
    } else {
        $this->session->set_flashdata('error', $this->upload->display_errors());
        redirect('toko/add');
    }
}

public function edit($id) {
    if (!$this->session->userdata('idKonsumen')) {
        redirect('main/login');
    }

    $toko = $this->Madmin->get_by_id('tbl_toko', ['idToko' => $id])->row();

    // Check if the current user owns this toko
    if ($toko->idKonsumen != $this->session->userdata('idKonsumen')) {
        show_error("❌ Anda tidak memiliki akses ke toko ini.", 403, 'Forbidden');
        return;
    }

    $data['kategori'] = $this->Madmin->get_all_data('tbl_kategori')->result();
    $data['toko'] = $toko;

    $this->load->view('home/layout/header', $data);
    $this->load->view('home/toko/form_edit', $data);
    $this->load->view('home/layout/footer');
}

public function update() {
    $id = $this->input->post('idToko');

    // Load the current toko
    $toko = $this->Madmin->get_by_id('tbl_toko', ['idToko' => $id])->row();

    // Make sure only the owner can update
    if ($toko->idKonsumen != $this->session->userdata('idKonsumen')) {
        show_error("❌ Anda tidak memiliki izin untuk mengedit toko ini.", 403, 'Forbidden');
        return;
    }

    $namaToko = $this->input->post('namaToko');
    $deskripsi = $this->input->post('deskripsi');

    $updateData = [
        'namaToko' => $namaToko,
        'deskripsi' => $deskripsi,
    ];

    $config['upload_path'] = './assets/logo_toko/';
    $config['allowed_types'] = 'jpg|png|jpeg';

    $this->load->library('upload');
    $this->upload->initialize($config);

    if (!empty($_FILES['logo']['name'])) {
        if ($this->upload->do_upload('logo')) {
            $data_file = $this->upload->data();
            $updateData['logo'] = $data_file['file_name'];
        }
    }

    $this->Madmin->update('tbl_toko', $updateData, 'idToko', $id);
    redirect('toko');
}


public function delete($id) {
    $this->Madmin->delete('tbl_toko', 'idToko', $id);
    redirect('toko');
}


}
