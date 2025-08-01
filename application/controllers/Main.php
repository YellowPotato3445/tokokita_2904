<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Main extends CI_Controller {
public function __construct() {
    parent::__construct();
    $this->load->model('Madmin');
    $this->load->library('cart'); // ⬅️ Ini WAJIB
}


	public function index()
	{
        $data['produk']=$this->Madmin->get_all_data('tbl_produk')->result();
        $data['produk']=$this->Madmin->get_produk()->result();
        $data['kategori']=$this->Madmin->get_all_data('tbl_kategori')->result();
		$this->load->view('home/layout/header',$data);
        $this->load->view('home/layanan');
        $this->load->view('home/home');
        $this->load->view('home/layout/footer');
	}

    public function login()
{
    $data['kategori'] = $this->Madmin->get_all_data('tbl_kategori')->result();
    $this->load->view('home/layout/header', $data);
    $this->load->view('home/login'); // Make sure this file exists
    $this->load->view('home/layout/footer');
}

    public function register()
	{
                $data['produk']=$this->Madmin->get_all_data('tbl_produk')->result();
        $data['kategori']=$this->Madmin->get_all_data('tbl_kategori')->result();
		$this->load->view('home/layout/header',$data);
        $this->load->view('home/register');
        $this->load->view('home/layout/footer');
	}
public function getProvince() {
    $apiKey = 'NlHjcdRe8a2ae412bc587c8azRK1BxnE';
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => 'https://rajaongkir.komerce.id/api/v1/destination/province',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => ["key: $apiKey"],
    ]);
    $resp = curl_exec($curl); $err = curl_error($curl); curl_close($curl);
    if ($err) {
        echo "<option disabled>Gagal mengambil provinsi</option>"; return;
    }
    $json = json_decode($resp, true);
    if (isset($json['data']) && is_array($json['data'])) {
        foreach ($json['data'] as $prov) {
            echo "<option value='{$prov['id']}'>{$prov['name']}</option>";
        }
    } else {
        echo "<option disabled>Error: format respons tidak valid</option>";
    }
}

public function getCity($province_id = null)
{
    if ($province_id == null) {
        $province_id = $this->input->get('province');
    }

    if (!$province_id) {
        echo "<option disabled>Invalid province ID</option>";
        return;
    }

    $apiKey = 'NlHjcdRe8a2ae412bc587c8azRK1BxnE';

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => "https://rajaongkir.komerce.id/api/v1/destination/city/{$province_id}",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            "Key: $apiKey"
        ],
    ]);

    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    if ($err) {
        echo "<option disabled>Error fetching cities</option>";
        return;
    }

    $data = json_decode($response, true);

    if (isset($data['data']) && is_array($data['data']) && count($data['data']) > 0) {
        foreach ($data['data'] as $city) {
            echo "<option value='" . $city['id'] . "'>" . $city['name'] . "</option>";
        }
    } else {
        echo "<option disabled>No cities found</option>";
    }
}


    public function register_member() {
    $this->load->model('Madmin');

    $data = array(
    'namaKonsumen' => $this->input->post('namaKonsumen'),
    'username'     => $this->input->post('username'),
    'password'     => $this->input->post('password'),
    'email'        => $this->input->post('email'),
    'tlpn'         => $this->input->post('tlpn'),
    'alamat'       => $this->input->post('alamat'),
    'idKota'       => $this->input->post('idKota'), // ✅ add this line
    'statusAktif'  => 'Y'
);


    // Check if username already exists
    $cek = $this->db->get_where('tbl_member', ['username' => $data['username']])->num_rows();
    if ($cek > 0) {
        $this->session->set_flashdata('error', 'Username sudah digunakan!');
        redirect('main/register');
    } else {
        $this->Madmin->insert('tbl_member', $data);
        $this->session->set_flashdata('success', 'Registrasi berhasil! Silakan login.');
        redirect('main/login');
    }
}


public function login_member() {
    $this->load->model('Madmin');

    $u = $this->input->post('username');
    $p = $this->input->post('password');

    $result = $this->Madmin->cek_login_member($u, $p)->row();
    $cek = $this->Madmin->cek_login_member($u, $p)->num_rows();

    if ($cek == 1) {
        if ($result->statusAktif == 'Y') {
            $data_session = array(
                'idKonsumen' => $result->idKonsumen,
                'Member'     => $u,
                'status'     => 'login'
            );
            $this->session->set_userdata($data_session);
            redirect('main');
        } else {
            $this->session->set_flashdata('error', 'Akun anda belum aktif!');
            redirect('main/login');
        }
    } else {
        $this->session->set_flashdata('error', 'Username atau Password salah!');
        redirect('main/login');
    }
}

    public function detail_produk($idProduk){
        $dataWhere = array('idProduk'=>$idProduk);
        $data['produk']=$this->Madmin->get_by_id('tbl_produk', $dataWhere)->row_object();
        $data['kategori']=$this->Madmin->get_all_data('tbl_kategori')->result();
        $this->load->view('home/layout/header', $data);
        $this->load->view('home/detail_produk', $data);
        $this->load->view('home/layout/footer');

    }
public function cart() {
    if (!$this->session->userdata('idKonsumen')) {
        redirect('main/login');
    }

    $idKonsumen = $this->session->userdata('idKonsumen');

    // Cart items
    $this->db->select('
        tbl_cart.id as rowid, 
        tbl_cart.qty, 
        tbl_produk.namaProduk as name, 
        tbl_produk.harga as harga, 
        tbl_produk.foto as image,
        tbl_produk.idProduk
    ');
    $this->db->from('tbl_cart');
    $this->db->join('tbl_produk', 'tbl_produk.idProduk = tbl_cart.idProduk');
    $this->db->where('tbl_cart.idKonsumen', $idKonsumen);
    $data['cartItems'] = $this->db->get()->result();

    // Buyer location
    $buyer = $this->db->get_where('tbl_member', ['idKonsumen' => $idKonsumen])->row();
    $data['buyer_city'] = $this->db->get_where('tb_ro_cities', ['city_id' => $buyer->idKota])->row();
    $data['buyer_province'] = $this->db->get_where('tb_ro_provinces', ['province_id' => $data['buyer_city']->province_id])->row();

    // 🛠️ FIX HERE: Default to null to prevent "undefined variable"
    $data['seller_city'] = null;
    $data['seller_province'] = null;

    // Seller location (we assume 1 toko only, use first product's idProduk)
    $firstProduct = $data['cartItems'][0] ?? null;
    if ($firstProduct) {
        $produk = $this->db->get_where('tbl_produk', ['idProduk' => $firstProduct->idProduk])->row();
        $toko = $this->db->get_where('tbl_toko', ['idToko' => $produk->idToko])->row();
        $seller = $this->db->get_where('tbl_member', ['idKonsumen' => $toko->idKonsumen])->row();
        $data['seller_city'] = $this->db->get_where('tb_ro_cities', ['city_id' => $seller->idKota])->row();
        $data['seller_province'] = $this->db->get_where('tb_ro_provinces', ['province_id' => $data['seller_city']->province_id])->row();
    }

    $data['ongkir'] = 16000;
    $data['kategori'] = $this->Madmin->get_all_data('tbl_kategori')->result();

    $this->load->view('home/layout/header', $data);
    $this->load->view('home/cart', $data);
    $this->load->view('home/layout/footer');
}


public function logout() {
    $this->session->sess_destroy();
    redirect('main');
}


public function getProvinceLocal() {
    $provinces = $this->db->get('tb_ro_provinces')->result();

    foreach ($provinces as $prov) {
        echo "<option value='{$prov->province_id}'>{$prov->province_name}</option>";
    }
}

public function getCityLocal($province_id) {
    $cities = $this->db->get_where('tb_ro_cities', ['province_id' => $province_id])->result();

    foreach ($cities as $city) {
        echo "<option value='{$city->city_id}'>{$city->city_name}</option>";
    }
}


public function add_to_cart($idProduk) {
    if (!$this->session->userdata('idKonsumen')) {
        redirect('main/login');
    }

    $idKonsumen = $this->session->userdata('idKonsumen');

    // Check if product already exists in cart
    $existing = $this->db->get_where('tbl_cart', [
        'idKonsumen' => $idKonsumen,
        'idProduk' => $idProduk
    ])->row();

    if ($existing) {
        $this->db->set('qty', 'qty+1', FALSE)
                 ->where('id', $existing->id)
                 ->update('tbl_cart');
    } else {
        $this->db->insert('tbl_cart', [
            'idKonsumen' => $idKonsumen,
            'idProduk' => $idProduk,
            'qty' => 1
        ]);
    }

    redirect('main/cart');
}

public function remove_cart($id) {
    $this->db->delete('tbl_cart', ['id' => $id, 'idKonsumen' => $this->session->userdata('idKonsumen')]);
    redirect('main/cart');
}


public function update_cart() {
    $rowId = $this->input->post('rowid'); // really the DB id
    $qty = $this->input->post('qty');

    $this->db->where('id', $rowId)->update('tbl_cart', ['qty' => $qty]);
    echo 'ok';
}
public function update_cart_ajax() {
    if (!$this->session->userdata('idKonsumen')) {
        show_error('Unauthorized', 401);
        return;
    }

    $idKonsumen = $this->session->userdata('idKonsumen');
    $rowid = $this->input->post('rowid'); // This is tbl_cart.id
    $qty = (int) $this->input->post('qty');

    if ($qty < 1) {
        // Optional: treat as delete if qty is 0
        $this->db->delete('tbl_cart', ['id' => $rowid, 'idKonsumen' => $idKonsumen]);
    } else {
        $this->db->where(['id' => $rowid, 'idKonsumen' => $idKonsumen]);
        $this->db->update('tbl_cart', ['qty' => $qty]);
    }

    echo json_encode(['status' => 'success']);
}





public function getCourierCost() {
    if (!$this->session->userdata('idKonsumen')) {
        show_error('Unauthorized', 401);
        return;
    }

    $courier = $this->input->post('courier');
    $idKonsumen = $this->session->userdata('idKonsumen');

    // Get buyer & seller city ID
    $buyer = $this->db->get_where('tbl_member', ['idKonsumen' => $idKonsumen])->row();
    $seller = $this->db->select('m.idKota')
                       ->from('tbl_toko t')
                       ->join('tbl_member m', 't.idKonsumen = m.idKonsumen')
                       ->limit(1)
                       ->get()->row();

    // Mocked courier cost logic
    $ongkir = 0;
    switch($courier) {
        case 'jne': $ongkir = 16000; break;
        case 'pos': $ongkir = 12000; break;
        case 'tiki': $ongkir = 15000; break;
        default: $ongkir = 0;
    }

    // Get subtotal
    $cart = $this->db->select('harga, qty')
                     ->join('tbl_produk', 'tbl_produk.idProduk = tbl_cart.idProduk')
                     ->where('idKonsumen', $idKonsumen)
                     ->get('tbl_cart')
                     ->result();

    $subtotal = 0;
    foreach ($cart as $item) {
        $subtotal += $item->harga * $item->qty;
    }

    $grandtotal = $subtotal + $ongkir;

    echo json_encode([
        'ongkir' => $ongkir,
        'ongkir_formatted' => number_format($ongkir, 0, ',', '.'),
        'grandtotal' => $grandtotal,
        'grandtotal_formatted' => number_format($grandtotal, 0, ',', '.')
    ]);
}








public function checkout() {
    $this->load->library('MidtransSnap');

    $idKonsumen = $this->session->userdata('idKonsumen');
    if (!$idKonsumen) redirect('main/login');

    // ✅ Load kategori
    $data['kategori'] = $this->Madmin->get_all_data('tbl_kategori')->result();

    // Get cart items
    $cart = $this->db->select('tbl_cart.*, tbl_produk.namaProduk as name, tbl_produk.harga')
                     ->from('tbl_cart')
                     ->join('tbl_produk', 'tbl_cart.idProduk = tbl_produk.idProduk')
                     ->where('tbl_cart.idKonsumen', $idKonsumen)
                     ->get()->result();

    $items = [];
    $gross_amount = 0;
foreach ($cart as $item) {
    $items[] = [
        'id' => $item->idProduk,
        'price' => $item->harga,
        'quantity' => $item->qty,
        'name' => $item->name
    ];
    $gross_amount += $item->harga * $item->qty;
}

// ✅ Add your ongkir (example static for now)
$ongkir = 10000;
$gross_amount += $ongkir;

// ✅ Also include ongkir as an item so it appears in breakdown
$items[] = [
    'id' => 'ongkir',
    'price' => $ongkir,
    'quantity' => 1,
    'name' => 'Ongkos Kirim'
];


    $transaction_details = [
        'order_id' => rand(),
        'gross_amount' => $gross_amount
    ];

    $transaction_data = [
        'transaction_details' => $transaction_details,
        'item_details' => $items,
        'customer_details' => [
            'first_name' => $this->session->userdata('Member'),
           'email' => $member->email ?? 'demo@email.com',
        'phone' => $member->tlpn ?? '081234567890' // ✅ add this
        ]
    ];

    $snapToken = \Midtrans\Snap::getSnapToken($transaction_data);
    $data['snapToken'] = $snapToken;

    // ✅ Pass kategori to header
    $this->load->view('home/layout/header', $data);
    $this->load->view('home/checkout', $data);
    $this->load->view('home/layout/footer');
}














public function get_snap_token() {
    $this->load->library('MidtransSnap');

    $idKonsumen = $this->session->userdata('idKonsumen');
    $ongkir = (int) $this->input->post('ongkir');

    // Get cart
    $cart = $this->db->select('tbl_cart.*, tbl_produk.namaProduk as name, tbl_produk.harga')
                     ->from('tbl_cart')
                     ->join('tbl_produk', 'tbl_cart.idProduk = tbl_produk.idProduk')
                     ->where('tbl_cart.idKonsumen', $idKonsumen)
                     ->get()->result();

    $items = [];
    $gross_amount = 0;

    foreach ($cart as $item) {
        $items[] = [
            'id' => $item->idProduk,
            'price' => $item->harga,
            'quantity' => $item->qty,
            'name' => $item->name
        ];
        $gross_amount += $item->harga * $item->qty;
    }

    // Add ongkir as a separate item
    if ($ongkir > 0) {
        $items[] = [
            'id' => 'ONGKIR',
            'price' => $ongkir,
            'quantity' => 1,
            'name' => 'Ongkos Kirim'
        ];
        $gross_amount += $ongkir;
    }

    $transaction_details = [
        'order_id' => 'ORDER-' . time(),
        'gross_amount' => $gross_amount
    ];

    // Get member info
    $member = $this->db->get_where('tbl_member', ['idKonsumen' => $idKonsumen])->row();

    $transaction_data = [
        'transaction_details' => $transaction_details,
        'item_details' => $items,
        'customer_details' => [
            'first_name' => $member->namaKonsumen ?? 'Guest',
            'email' => $member->email ?? 'demo@email.com',
            'phone' => $member->tlpn ?? '081234567890'
        ]
    ];

    $snapToken = \Midtrans\Snap::getSnapToken($transaction_data);
    echo json_encode(['snapToken' => $snapToken]);
}
public function complete_order() {
    $this->load->library('MidtransSnap');

    $idKonsumen = $this->session->userdata('idKonsumen');
    if (!$idKonsumen) {
        show_error('Unauthorized', 401);
        return;
    }

    $order_id = $this->input->post('order_id');
    $total = $this->input->post('total');
    $status = $this->input->post('status');

    // Insert into tbl_orders
    $this->db->insert('tbl_orders', [
        'idKonsumen' => $idKonsumen,
        'order_id_midtrans' => $order_id,
        'total' => $total,
        'status' => $status
    ]);
    $idOrder = $this->db->insert_id();

    // Get cart
    $cart = $this->db->select('tbl_cart.*, tbl_produk.namaProduk, tbl_produk.harga')
                     ->join('tbl_produk', 'tbl_produk.idProduk = tbl_cart.idProduk')
                     ->where('tbl_cart.idKonsumen', $idKonsumen)
                     ->get('tbl_cart')
                     ->result();

    foreach ($cart as $item) {
        // Insert into tbl_order_items
        $this->db->insert('tbl_order_items', [
            'idOrder' => $idOrder,
            'idProduk' => $item->idProduk,
            'namaProduk' => $item->namaProduk,
            'qty' => $item->qty,
            'harga' => $item->harga
        ]);

        // Reduce product stock
        $this->db->set('stok', 'stok - ' . $item->qty, FALSE)
                 ->where('idProduk', $item->idProduk)
                 ->update('tbl_produk');
    }

    // Clear cart
    $this->db->delete('tbl_cart', ['idKonsumen' => $idKonsumen]);

    echo json_encode(['status' => 'success']);
}



public function history() {
    if (!$this->session->userdata('idKonsumen')) {
        redirect('main/login');
    }

    $idKonsumen = $this->session->userdata('idKonsumen');

$this->db->select('o.*, COUNT(oi.id) as total_items');
$this->db->from('tbl_orders o');
$this->db->join('tbl_order_items oi', 'o.idOrder = oi.idOrder');
$this->db->where('o.idKonsumen', $idKonsumen);
$this->db->group_by('o.idOrder');
$this->db->order_by('o.created_at', 'DESC');


    $data['orders'] = $this->db->get()->result();

    $data['kategori'] = $this->Madmin->get_all_data('tbl_kategori')->result();
    $this->load->view('home/layout/header', $data);
    $this->load->view('home/history', $data);
    $this->load->view('home/layout/footer');
}


}
