<div class="container-fluid pt-5">
    <div class="text-center mb-4">
        <h2 class="section-title px-5"><span class="px-2">Form Edit Toko</span></h2>
    </div>
    <div class="row px-xl-5">
        <div class="col-lg-7 mb-5">
            <div class="contact-form">

                <?php if (!isset($toko)) {
                    echo '<div class="alert alert-danger">Toko data not found.</div>';
                    return;
                } ?>

                <form method="post" action="<?php echo site_url('toko/update'); ?>" enctype="multipart/form-data">
                    <input type="hidden" name="idToko" value="<?php echo $toko->idToko; ?>">

                    <div class="control-group">
                        <label>Nama Toko</label>
                        <input type="text" name="namaToko" class="form-control" value="<?php echo $toko->namaToko; ?>" required />
                    </div>

                    <div class="control-group mt-3">
                        <label>Logo Saat Ini</label><br>
                        <img src="<?php echo base_url('assets/logo_toko/'.$toko->logo); ?>" width="100" class="mb-2">
                        <input type="file" name="logo" class="form-control mt-2" />
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti logo</small>
                    </div>

                    <div class="control-group mt-3">
                        <label>Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" rows="3" required><?php echo $toko->deskripsi; ?></textarea>
                    </div>

                    <div class="mt-4">
                        <button class="btn btn-primary" type="submit">Update</button>
                        <a href="<?php echo site_url('toko'); ?>" class="btn btn-secondary ms-2">Batal</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
