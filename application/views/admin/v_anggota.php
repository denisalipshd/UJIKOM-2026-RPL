<?php $this->load->view('admin/layout/head'); ?>

<div class="container my-4">
    <div class="d-flex justify-content-between align-item-center mb-3">
        <h4>Data Anggota</h4>
        <a href="<?= base_url('anggota/tambah'); ?>" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> Tambah</a>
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
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($anggota as $a): ?>
                <tr class="align-middle">
                    <td><strong><?= $no++; ?></strong></td>
                    <td>
                        <strong><?= $a->nama_anggota; ?></strong><br>
                        <small class="text-muted"><?= $a->kelas; ?> (<?= $a->nis; ?>)</small>
                    </td>
                    <td><span class="text-success"><?= $a->username; ?></span></td>
                    <td>
                        <a href="<?= base_url('anggota/edit/'.$a->id_anggota); ?>" class="btn btn-warning btn-sm">
                            <i class="fa fa-edit"></i>
                        </a>
                        <a href="<?= base_url('anggota/hapus/'.$a->id_anggota); ?>" class="btn btn-danger btn-sm"
                        onclick="return confirm('Apakah Anda yakin ingin menghapus anggota ini?')">
                            <i class="fa fa-trash"></i>
                        </a>
                    </td>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($anggota)) : ?>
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