<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

function get_nama_kota($idKota) {
    $CI =& get_instance();
    $CI->load->database();
    $city = $CI->db->get_where('tb_ro_cities', ['city_id' => $idKota])->row();
    
    if ($city) {
        $prov = $CI->db->get_where('tb_ro_provinces', ['province_id' => $city->province_id])->row();
        return $city->city_name . ', ' . ($prov->province_name ?? 'Provinsi Tidak Diketahui');
    } else {
        return "Lokasi tidak ditemukan";
    }
}
