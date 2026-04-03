<?php $this->load->view('admin/layout/head'); ?>

<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">Edit Data Buku</h5>
        </div>
        <div class="card-body">
            <form action="<?= base_url('buku/update_aksi'); ?>" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id_buku" value="<?= $buku->id_buku ?>">

                <div class="form-group mb-2">
                    <label >Judul Buku</label>
                    <input type="text" name="judul_buku" class="form-control" value="<?= $buku->judul_buku ?>" required>
                </div>
                <div class="form-group mb-2">
                    <label >Pengarang</label>
                    <input type="text" name="pengarang" class="form-control" value="<?= $buku->pengarang ?>" required>
                </div>
                <div class="form-group mb-2">
                    <label >Penerbit</label>
                    <input type="text" name="penerbit" class="form-control" value="<?= $buku->penerbit ?>" required>
                </div>
                <div class="form-group mb-2">
                    <label >Tahun Terbit</label>
                    <input type="text" name="tahun_terbit" class="form-control" value="<?= $buku->tahun_terbit ?>" required>
                </div>
                <div class="form-group mb-2">
                    <label >status</label>
                    <select name="status" class="form-control">
                        <option value="tersedia" <?= ($buku->status == 'tersedia') ? 'selected' : ''?>>Tersedia</option>
                        <option value="dipinjam" <?= ($buku->status == 'dipinjam') ? 'selected' : ''?>>Dipinjam</option>
                    </select>
                </div>
                <div class="form-group mb-2">
                    <label for="cover" class="form-label">Cover Buku</label>
                    <input type="file" class="form-control" id="cover" name="cover">
                </div>
                <hr>
                <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                <a href="<?= base_url('buku'); ?>" class="btn btn-light">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php $this->load->view('admin/layout/navbar'); ?>
<?php $this->load->view('admin/layout/footer'); ?>