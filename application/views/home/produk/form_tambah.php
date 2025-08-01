<div class="container-fluid pt-5">
    <div class="text-center mb-4">
        <h2 class="section-title px-5"><span class="px-2">Form Tambah Produk</span></h2>
    </div>
    <div class="row px-xl-5">
        <div class="col-lg-7 mb-5">
            <div class="contact-form">

                <form method="post" action="<?php echo site_url('produk/save'); ?>" enctype="multipart/form-data">
                    <input type="hidden" name="idToko" value="<?php echo $idToko; ?>">
                    <div class="control-group">
          <div class="control-group mb-3">
    <label>Kategori</label>
    <select name="kategori" class="form-control" required>
        <?php foreach($kategori as $val): ?>
            <option value="<?php echo $val->idkat; ?>"><?php echo $val->namaKat; ?></option>
        <?php endforeach; ?>
    </select>
</div>
                    </div>

                    <div class="control-group mb-3">
                        <label>Nama Produk</label>
                        <input type="text" name="namaProduk" class="form-control" required />
                    </div>

                    <div class="control-group mb-3">
                        <label>Gambar Produk</label>
                        <input type="file" name="gambar" class="form-control" required />
                    </div>

                    <div class="control-group mb-3">
                        <label>Harga</label>
                        <input type="number" name="hargaProduk" class="form-control" required />
                    </div>

                    <div class="control-group mb-3">
                        <label>Stok</label>
                        <input type="number" name="jumlahProduk" class="form-control" required />
                    </div>

                    <div class="control-group mb-3">
                        <label>Berat (gram)</label>
                        <input type="number" name="beratProduk" class="form-control" required />
                    </div>

                    <div class="control-group mb-3">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
                    </div>

                    <div class="mt-4">
                        <button class="btn btn-primary" type="submit">Simpan</button>
                        <a href="<?php echo site_url('produk/index/'.$idToko); ?>" class="btn btn-secondary">Batal</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
