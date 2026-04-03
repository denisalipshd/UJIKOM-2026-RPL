<?php $this->load->view('admin/layout/head'); ?>

<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Form Peminjaman Baru</h5>
        </div>
        <div class="card-body">
            <form action="<?= base_url('transaksi/tambah_aksi'); ?>" method="POST">
                <div class="form-group mb-2">
                    <label>Pilih Anggota</label>
                    <select name="id_anggota" class="form-control" required>
                        <option value="">-- Pilih Anggota --</option>
                        <?php foreach($anggota as $a) : ?>
                            <option value="<?= $a->id_anggota ?>"><?= $a->nis ?> - <?= $a->nama_anggota ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group mb-2">
                    <label>Pilih Buku</label>
                    <select name="id_buku" class="form-control" required>
                        <option value="">-- Pilih Buku --</option>
                        <?php foreach($buku as $b) : ?>
                            <option value="<?= $b->id_buku ?>"><?= $b->judul_buku ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                        <label>Tgl Pinjam</label>
                        <input type="date" name="tgl_pinjam" class="form-control" value="<?= date('y-m-d') ?>" required>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                        <label>Tgl kembali(DeadLine)</label>
                        <input type="date" name="tgl_kembali" class="form-control" required>
                        </div>
                    </div>
                </div>
                <hr>
                <button type="submit" class="btn btn-success">Proses Pinjam</button>
                <a href="<?= base_url('transaksi'); ?>" class="btn btn-light">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php $this->load->view('admin/layout/navbar'); ?>
<?php $this->load->view('admin/layout/footer'); ?>