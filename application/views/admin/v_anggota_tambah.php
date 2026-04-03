<?php $this->load->view('admin/layout/head'); ?>

<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Tambah Anggota Baru</h5>
        </div>
        <div class="card-body">
            <form action="<?= base_url('anggota/tambah_aksi'); ?>" method="POST">
                <div class="form-group mb-2">
                    <label>Nama Anggota</label>
                    <input type="text" name="nama_anggota" class="form-control" required>
                </div>
                <div class="form-group mb-2">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="form-group mb-2">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-group mb-2">
                    <label>NIS</label>
                    <input type="text" name="nis" class="form-control" required>
                </div>
                <div class="form-group mb-2">
                    <label>Kelas</label>
                    <input type="text" name="kelas" class="form-control" required>
                </div>
                <hr>
                <button type="submit" class="btn btn-success">Simpan Anggota</button>
                <a href="<?= base_url('anggota'); ?>" class="btn btn-light">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php $this->load->view('admin/layout/navbar'); ?>
<?php $this->load->view('admin/layout/footer'); ?>