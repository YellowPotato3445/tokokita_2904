<div class="container py-5">
    <h3>Riwayat Pembelian</h3>
    <table class="table table-bordered mt-3">
        <thead class="bg-secondary text-white">
            <tr>
                <th>ID Order</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status</th>
                <th>Jumlah Produk</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($orders)): ?>
                <tr><td colspan="5">Belum ada pembelian.</td></tr>
            <?php else: ?>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= $order->order_id_midtrans ?></td>
                        <td><?= date('d M Y H:i', strtotime($order->created_at)) ?></td>
                        <td>Rp <?= number_format($order->total, 0, ',', '.') ?></td>
                        <td><?= ucfirst($order->status) ?></td>
                        <td><?= $order->total_items ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
