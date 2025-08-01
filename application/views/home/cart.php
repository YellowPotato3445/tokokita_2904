<!-- Cart Start -->
<div class="container-fluid pt-5">
    <div class="row px-xl-5">
        <div class="col-lg-8 table-responsive mb-5">
            <table class="table table-bordered text-center mb-0">
                <thead class="bg-secondary text-dark">
                    <tr>
                        <th>Products</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Remove</th>
                    </tr>
                </thead>
                <tbody class="align-middle">
                    <?php $subtotal = 0; ?>
            <?php foreach ($cartItems as $item): ?>
                <?php $subtotal += $item->harga * $item->qty; ?>

<tr>
    <td class="align-middle">
        <img src="<?= base_url('assets/foto_produk/' . $item->image) ?>" alt="<?= $item->name ?>" style="width: 50px;">
        <?= $item->name ?>
    </td>
    <td class="align-middle">Rp <?= number_format($item->harga, 0, ',', '.') ?></td>
    <td class="align-middle">
        <div class="input-group quantity mx-auto" style="width: 100px;">
            <input type="number" class="form-control form-control-sm bg-secondary text-center update-qty" 
                   data-rowid="<?= $item->rowid ?>" value="<?= $item->qty ?>" min="1">
        </div>
    </td>
    <td class="align-middle">Rp <?= number_format($item->harga * $item->qty, 0, ',', '.') ?></td>
    <td class="align-middle">
        <a href="<?= site_url('main/remove_cart/' . $item->rowid) ?>" class="btn btn-sm btn-primary">
            <i class="fa fa-times"></i>
        </a>
    </td>
</tr>
<?php endforeach; ?>

                    <?php if (empty($cartItems)): ?>
                        <tr><td colspan="5">Keranjang kosong</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="col-lg-4">
            <form class="mb-5" method="post" action="<?= site_url('main/apply_coupon') ?>">
                <div class="input-group">
                    <input type="text" class="form-control p-4" name="coupon_code" placeholder="Coupon Code">
                    <div class="input-group-append">
                        <button class="btn btn-primary">Apply Coupon</button>
                    </div>
                </div>
            </form>
            <div class="card border-secondary mb-5">
    <div class="card-header bg-secondary border-0">
        <h4 class="font-weight-semi-bold m-0">Cart Summary</h4>
    </div>
    <div class="form-group">
    <label>Kurir:</label>
    <select id="courier" class="form-control">
        <option value="jne">JNE</option>
        <option value="pos">POS</option>
        <option value="tiki">TIKI</option>
    </select>
</div>

<div class="mb-3">
    <p>Dikirim dari: <strong><?php if ($seller_city && $seller_province): ?>
  <?= $seller_city->city_name ?>, <?= $seller_province->province_name ?>
<?php else: ?>
  <span class="text-danger">Asal kota toko tidak diketahui</span>
<?php endif; ?>
</strong></p>
    <p>Dikirim ke: <strong><?= $buyer_city->city_name ?>, <?= $buyer_province->province_name ?></strong></p>
    <p>Biaya Kurir: <strong id="ongkir">Rp <?= number_format($ongkir, 0, ',', '.') ?></strong></p>
</div>

    </div>
    <div class="card-footer border-secondary bg-transparent">
        <div class="d-flex justify-content-between mt-2">
            <h5 class="font-weight-bold">Total</h5>
            <h5 class="font-weight-bold">Rp <span id="grandtotal"><?= number_format($subtotal + $ongkir, 0, ',', '.') ?></span></h5>
        </div>
<button id="pay-button" class="btn btn-block btn-primary my-3 py-3">Proceed To Checkout</button>
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="Mid-client-TeSYs_Pv1SsUn7wh"></script>

    </div>
</div>

        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<script>
$(document).ready(function() {
    let selectedOngkir = <?= $ongkir ?>;
    let ongkirReady = true;

    function getOngkirValue() {
        let raw = $('#ongkir').text().replace(/[^\d]/g, '');
        return parseInt(raw) || 0;
    }

    $('.update-qty').on('change', function() {
        let rowid = $(this).data('rowid');
        let qty = $(this).val();

        $.post('<?= site_url("main/update_cart_ajax") ?>', { rowid, qty }, function() {
            location.reload();
        });
    });

    $('#courier').on('change', function() {
        let courier = $(this).val();
        ongkirReady = false;
        $('#pay-button').prop('disabled', true);

        $.post('<?= site_url("main/getCourierCost") ?>', { courier }, function(res) {
            let data = JSON.parse(res);
            selectedOngkir = data.ongkir;

            $('#ongkir').text('Rp ' + data.ongkir_formatted);
            $('#grandtotal').text(data.grandtotal_formatted);

            ongkirReady = true;
            $('#pay-button').prop('disabled', false);
        });
    });

    $('#pay-button').click(function() {
        if (!ongkirReady) {
            alert('Tunggu ongkir selesai dihitung!');
            return;
        }

        const ongkirNow = getOngkirValue();

        $.post('<?= site_url("main/get_snap_token") ?>', { ongkir: ongkirNow }, function(data) {
            snap.pay(data.snapToken, {
               onSuccess: function(result) {
    $.post('<?= site_url("main/complete_order") ?>', {
        order_id: result.order_id,
        total: result.gross_amount,
        status: result.transaction_status
    }, function(response) {
        alert("Transaksi berhasil dan disimpan ke histori!");
        window.location.href = "<?= site_url("main/history") ?>"; // ⬅️ redirect if you implement history page
    });
},

                onPending: function(result) {
                    alert('Pembayaran pending!');
                },
                onError: function(result) {
                    alert('Pembayaran gagal!');
                },
                onClose: function() {
                    alert('Kamu menutup popup sebelum membayar.');
                }
            });
        }, 'json');
    });
});
</script>




<!-- Cart End -->
