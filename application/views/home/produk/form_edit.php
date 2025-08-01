<div class="container-fluid pt-5">
    <div class="text-center mb-4">
        <h2 class="section-title px-5"><span class="px-2">Form Edit Produk</span></h2>
    </div>
    <div class="row px-xl-5">
        <div class="col-lg-7 mb-5">
            <div class="contact-form">

                <form method="post" action="<?php echo site_url('produk/update'); ?>" enctype="multipart/form-data">
                    <input type="hidden" name="idProduk" value="<?php echo $produk->idProduk; ?>">
                    <input type="hidden" name="idToko" value="<?php echo $produk->idToko; ?>">

                    <div class="control-group mb-3">
                        <label>Kategori</label>
                        <select name="kategori" class="form-control">
                            <?php foreach($kategori as $val): ?>
                                <option value="<?php echo $val->idkat; ?>" <?php echo $val->idkat == $produk->idKat ? 'selected' : ''; ?>>
                                    <?php echo $val->namaKat; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="control-group mb-3">
                        <label>Nama Produk</label>
                        <input type="text" name="namaProduk" class="form-control" value="<?php echo $produk->namaProduk; ?>" required />
                    </div>

                    <div class="control-group mb-3">
                        <label>Gambar Saat Ini</label><br>
                        <img src="<?php echo base_url('assets/foto_produk/'.$produk->foto); ?>" width="120">
                        <input type="file" name="gambar" class="form-control mt-2" />
                        <small>Kosongkan jika tidak ingin mengganti gambar</small>
                    </div>

                    <div class="control-group mb-3">
                        <label>Harga</label>
                        <input type="number" name="hargaProduk" class="form-control" value="<?php echo $produk->harga; ?>" required />
                    </div>

                    <div class="control-group mb-3">
                        <label>Stok</label>
                        <input type="number" name="jumlahProduk" class="form-control" value="<?php echo $produk->stok; ?>" required />
                    </div>

                    <div class="control-group mb-3">
                        <label>Berat (gram)</label>
                        <input type="number" name="beratProduk" class="form-control" value="<?php echo $produk->berat; ?>" required />
                    </div>

                    <div class="control-group mb-3">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="4"><?php echo $produk->deskripsiProduk; ?></textarea>
                    </div>

                    <div class="mt-4">
                        <button class="btn btn-primary" type="submit">Update</button>
                        <a href="<?php echo site_url('produk/index/'.$produk->idToko); ?>" class="btn btn-secondary">Batal</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
