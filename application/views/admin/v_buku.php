<?php $this->load->view('admin/layout/head'); ?>

<div class="container my-4">
    <div class="d-flex justify-content-between align-item-center mb-3">
        <h4>Data koleksi Buku</h4>
        <a href="<?= base_url('buku/tambah'); ?>" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> Tambah</a>
    </div>

    <?php if($this->session->flashdata('pesan')): ?>
        <div class="alert alert-success">
            <?= $this->session->flashdata('pesan'); ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
        <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Cover</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($buku as $b): ?>
                <tr class="align-middle">
                    <td><strong><?= $no++; ?></strong></td>
                    <td>
                        <strong><?= $b->judul_buku; ?></strong><br>
                        <small class="text-muted"><?= $b->pengarang; ?> (<?= $b->tahun_terbit; ?>)</small>
                    </td>
                    <td><span class="text-success"><?= $b->status; ?></span></td>
                    <td>
                        <img src="<?= base_url('assets/img/buku/'.$b->cover); ?>" alt="<?= $b->judul_buku; ?>" class="img-thumbnail img-fluid" style="max-width: 80px;">
                    </td>
                    <td>
                        <a href="<?= base_url('buku/edit/'.$b->id_buku); ?>" class="btn btn-warning btn-sm">
                            <i class="fa fa-edit"></i>
                        </a>
                        <a href="<?= base_url('buku/hapus/'.$b->id_buku); ?>" class="btn btn-danger btn-sm"
                        onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                            <i class="fa fa-trash"></i>
                        </a>
                    </td>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($buku)) : ?>
                    <tr><td colspan="4" class="text-center">Data Kosong</td></tr>
                <?php endif;?>
            </tbody>
        </table>
        </div>
        </div>
    </div>
</div>

<?php $this->load->view('admin/layout/navbar'); ?>
<?php $this->load->view('admin/layout/footer'); ?>