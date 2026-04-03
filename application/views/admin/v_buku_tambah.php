<?php $this->load->view('admin/layout/head'); ?>

<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Tambah Buku Baru</h5>
        </div>
        <div class="card-body">
            <form action="<?= base_url('buku/tambah_aksi'); ?>" method="POST" enctype="multipart/form-data">
                <div class="form-group mb-2">
                    <label>Judul Buku</label>
                    <input type="text" name="judul_buku" class="form-control" required>
                </div>
                <div class="form-group mb-2">
                    <label>Pengarang</label>
                    <input type="text" name="pengarang" class="form-control" required>
                </div>
                <div class="form-group mb-2">
                    <label>Penerbit</label>
                    <input type="text" name="penerbit" class="form-control" required>
                </div>
                <div class="form-group mb-2">
                    <label>Tahun Terbit</label>
                    <input type="text" name="tahun_terbit" class="form-control" required>
                </div>
                <div class="form-group mb-2">
                    <label for="cover" class="form-label">Cover Buku</label>
                    <input type="file" class="form-control" id="cover" name="cover" required>
                </div>
                <hr>
                <button type="submit" class="btn btn-success">Simpan Buku</button>
                <a href="<?= base_url('buku'); ?>" class="btn btn-light">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php $this->load->view('admin/layout/navbar'); ?>
<?php $this->load->view('admin/layout/footer'); ?>