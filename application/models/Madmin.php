<?php

class Madmin extends CI_Model{

    public function cek_login($u, $p){
        $q= $this->db->get_where('tbl_admin', array('userName'=>$u, 'password'=>$p));
        return $q;
    }

    public function get_all_data($tabel){
        $q=$this->db->get($tabel);
        return $q;
    }

    public function insert($tabel, $data){
        $this->db->insert($tabel,$data);
    }

public function get_by_id($table, $where){
    return $this->db->get_where($table, $where);
}


    public function update($tabel, $data, $pk, $id){
        $this->db->where($pk,$id);
        $this->db->update($tabel,$data);
    }

    public function delete($tabel, $id, $val){
        $this->db->delete($tabel,array($id => $val));
    }

    public function cek_login_member($username, $password) {
    return $this->db->get_where('tbl_member', [
        'username' => $username,
        'password' => $password
    ]);
}
    public function get_produk(){
        $this->db->select('*');
        $this->db->from('tbl_produk');
        $this->db->join('tbl_toko','tbl_toko.idToko = tbl_produk.idToko');
        $this->db->join('tbl_member','tbl_member.idKonsumen = tbl_toko.idKonsumen');
        $q = $this->db->get();
        return $q;
    }

public function get_sold_products_by_toko($idToko)
{
    return $this->db->select('p.*, COALESCE(SUM(oi.qty), 0) as terjual')
        ->from('tbl_produk p')
        ->join('tbl_order_items oi', 'p.idProduk = oi.idProduk', 'left')
        ->join('tbl_orders o', 'o.idOrder = oi.idOrder', 'left')
        ->where('p.idToko', $idToko)
        ->group_by('p.idProduk')
        ->get()
        ->result();
}

public function get_produk_with_terjual($idToko)
{
    $this->db->select('p.*, COALESCE(SUM(oi.qty), 0) as terjual');
    $this->db->from('tbl_produk p');
    $this->db->join('tbl_order_items oi', 'oi.idProduk = p.idProduk', 'left');
    $this->db->where('p.idToko', $idToko);
    $this->db->group_by('p.idProduk');
    return $this->db->get();
}



}


