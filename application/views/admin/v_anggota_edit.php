<?php $this->load->view('admin/layout/head'); ?>

<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">Edit Data Anggota</h5>
        </div>
        <div class="card-body">
            <form action="<?= base_url('anggota/update_aksi'); ?>" method="post">
                <input type="hidden" name="id_anggota" value="<?= $anggota->id_anggota ?>">

                <div class="form-group mb-2">
                    <label >Nama Anggota</label>
                    <input type="text" name="nama_anggota" class="form-control" value="<?= $anggota->nama_anggota ?>" required>
                </div>
                <div class="form-group mb-2">
                    <label >Username</label>
                    <input type="text" name="username" class="form-control" value="<?= $anggota->username ?>" required>
                </div>
                <div class="form-group mb-2">
                    <label >Password (Kosongkan jika tidak diganti)</label>
                    <input type="password" name="password" class="form-control">
                </div>
                <div class="form-group mb-2">
                    <label >NIS</label>
                    <input type="text" name="nis" class="form-control" value="<?= $anggota->nis ?>" required>
                </div>
                <div class="form-group mb-2">
                    <label >Kelas</label>
                    <input type="text" name="kelas" class="form-control" value="<?= $anggota->kelas ?>" required>
                </div>
                <hr>
                <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                <a href="<?= base_url('anggota'); ?>" class="btn btn-light">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php $this->load->view('admin/layout/navbar'); ?>
<?php $this->load->view('admin/layout/footer'); ?>