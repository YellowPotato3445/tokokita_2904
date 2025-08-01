<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends CI_Controller {
    function __construct(){
        parent::__construct();
        $this->load->model('Madmin');
        $this->load->library('cart'); // ✅ ADD THIS LINE
    }
	public function index($idToko)
	{
        $data['idToko']=$idToko;
        $dataWhere = array('idToko'=>$idToko);
        $data['kategori']=$this->Madmin->get_all_data('tbl_kategori')->result();
        $data['produk'] = $this->Madmin->get_produk_with_terjual($idToko)->result();
		$this->load->view('home/layout/header',$data);
        $this->load->view('home/produk/index',$data);
        $this->load->view('home/layout/footer');
	}
public function add($idToko)
{
    $data['idToko'] = $idToko;
    $data['kategori'] = $this->Madmin->get_all_data('tbl_kategori')->result(); // ✅ Must include ->result()
    
    $this->load->view('home/layout/header',$data);
    $this->load->view('home/produk/form_tambah', $data);
    $this->load->view('home/layout/footer');
}
public function save() {
    $this->load->model('Madmin');

    $idToko         = $this->input->post('idToko');
    $idKategori     = $this->input->post('kategori');
    $namaProduk     = $this->input->post('namaProduk');
    $harga          = $this->input->post('hargaProduk');
    $stok           = $this->input->post('jumlahProduk');
    $berat          = $this->input->post('beratProduk');
    $deskripsi      = $this->input->post('deskripsi');

    // Upload config
    $config['upload_path']   = './assets/foto_produk/';
    $config['allowed_types'] = 'jpg|jpeg|png';
    $config['max_size']      = 2048;

    $this->load->library('upload');
    $this->upload->initialize($config);

    if ($this->upload->do_upload('gambar')) {
        $uploadData = $this->upload->data();

        $dataInsert = array(
            'idToko'         => $idToko,
            'idkat'          => $idKategori,
            'namaProduk'     => $namaProduk,
            'foto'           => $uploadData['file_name'],
            'harga'          => $harga,
            'stok'           => $stok,
            'berat'          => $berat,
            'deskripsiProduk'=> $deskripsi,
        );

        $this->Madmin->insert('tbl_produk', $dataInsert);
        redirect('produk/index/' . $idToko);

    } else {
        $error = $this->upload->display_errors();
        $this->session->set_flashdata('error', $error);
        redirect('produk/add/' . $idToko);
    }
}
public function edit($id) {
    $data['kategori'] = $this->Madmin->get_all_data('tbl_kategori')->result();
    $data['produk'] = $this->Madmin->get_by_id('tbl_produk', ['idProduk' => $id])->row();
    $this->load->view('home/layout/header',$data);
    $this->load->view('home/produk/form_edit', $data);
    $this->load->view('home/layout/footer');
}
public function update() {
    $idProduk = $this->input->post('idProduk');
    $idToko   = $this->input->post('idToko'); // still needed for redirect
    $update = array(
        'idkat'          => $this->input->post('kategori'),
        'namaProduk'     => $this->input->post('namaProduk'),
        'harga'          => $this->input->post('hargaProduk'),
        'stok'           => $this->input->post('jumlahProduk'),
        'berat'          => $this->input->post('beratProduk'),
        'deskripsiProduk'=> $this->input->post('deskripsi'),
    );

    // Handle optional image upload
    $config['upload_path']   = './assets/foto_produk/';
    $config['allowed_types'] = 'jpg|jpeg|png';

    $this->load->library('upload');
    $this->upload->initialize($config);

    if (!empty($_FILES['gambar']['name'])) {
        if ($this->upload->do_upload('gambar')) {
            $uploadData = $this->upload->data();
            $update['foto'] = $uploadData['file_name'];
        }
    }

    $this->Madmin->update('tbl_produk', $update, 'idProduk', $idProduk);
    redirect('produk/index/' . $idToko);
}
public function delete($id) {
    // Get idToko first for redirect
    $produk = $this->Madmin->get_by_id('tbl_produk', ['idProduk' => $id])->row();
    $idToko = $produk->idToko;

    $this->Madmin->delete('tbl_produk', 'idProduk', $id);
    redirect('produk/index/' . $idToko);
}


}
