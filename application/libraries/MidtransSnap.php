<?php
require_once(APPPATH . 'third_party/Midtrans/Midtrans.php');

class MidtransSnap {
    public function __construct() {
        \Midtrans\Config::$serverKey = 'MIDTRANS_SERVER_KEY';
        \Midtrans\Config::$isProduction = false;
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;
    }
}
