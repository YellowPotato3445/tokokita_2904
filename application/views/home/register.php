<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-6">
            <h3 class="text-center mb-4">Register Member</h3>

            <?php if($this->session->flashdata('error')): ?>
                <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
            <?php endif; ?>
            <?php if($this->session->flashdata('success')): ?>
                <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
            <?php endif; ?>

            <form method="post" action="<?php echo site_url('main/register_member'); ?>">
                <div class="form-group">
                    <label>Nama Konsumen</label>
                    <input type="text" name="namaKonsumen" class="form-control" required>
                </div>
                <div class="form-group mt-2">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="form-group mt-2">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-group mt-2">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="form-group mt-2">
                    <label>No Telepon</label>
                    <input type="text" name="tlpn" class="form-control" required>
                </div>
                <div class="form-group mt-2">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3" required></textarea>
                </div>
                    <div class="control-group">
                        <select required name="province" id="province" class="form-control" placeholder="Provinsi">
                        <option>Provinsi</option>
                        </select>
                        <p class="help-block text-danger"></p>
                    
                </div>
                    <div class="control-group">
                        <select name="idKota" id="city" class="form-control" placeholder="Kota">
                    <option>Kota</option>        
                        </select>
                    <p class="help-block text-danger"></p>
                    
                </div>
                <button type="submit" class="btn btn-primary float-end mt-3">Register</button>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    function getProvince(){
        $.ajax({
            type: 'GET',
            url: "<?php echo site_url('main/getProvinceLocal'); ?>",
            success: function(hasil){
                $("#province").html(hasil);
            }
        });
    }

    $('#province').on('change', function () {
        let selectedProvince = $(this).val();
        $.ajax({
            type: 'GET',
            url: "<?php echo site_url('main/getCityLocal'); ?>/" + selectedProvince,
            success: function (hasil) {
                $("#city").html(hasil);
            }
        });
    });

    getProvince();
});
</script>



