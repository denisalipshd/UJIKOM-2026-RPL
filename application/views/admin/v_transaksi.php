<?php $this->load->view('admin/layout/head'); ?>

<div class="container my-4">
    <div class="d-flex justify-content-between align-item-center mb-3">
        <h4>Data Peminjaman</h4>
        <a href="<?= base_url('transaksi/tambah'); ?>" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> Tambah</a>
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
                    <th>Anggota</th>
                    <th>Cover</th>
                    <th>Judul Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $ada_pinjam = false; 
                foreach($transaksi as $t): 
                    if($t->status_transaksi == 'peminjaman'):
                    $ada_pinjam = true;
                ?>
                <tr class="align-middle">
                    <td><?= $t->nama_anggota; ?></td>
                    <td>
                        <img src="<?= base_url('assets/img/buku/'.$t->cover); ?>" alt="<?= $t->judul_buku; ?>" class="img-thumbnail img-fluid" style="max-width: 80px;">
                    </td>
                    <td><?= $t->judul_buku; ?></td>
                    <td><?= date('d/m/Y', strtotime($t->tgl_pinjam)); ?></td>
                    <td><span class="text-danger font-weight-bold"><?= date('d/m/Y', strtotime($t->tgl_kembali)); ?></span></td>
                    <td>
                        <?php if($t->status_transaksi == 'peminjaman') : ?>
                            <a href="<?= base_url('transaksi/selesai/'.$t->id_transaksi); ?>" class="btn btn-success btn-sm"
                            onclick="return confirm('Proses pengembalian buku ini?')">
                                <i class="fa fa-check"></i> Selesai
                            </a>
                        <?php endif; ?>

                        <a href="<?= base_url('transaksi/hapus/'.$t->id_transaksi); ?>" class="btn btn-danger btn-sm"
                        onclick="return confirm('Hapus transaksi ini?')">
                            <i class="fa fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php 
                endif; 
                endforeach;
                if(!$ada_pinjam) echo 
                '<tr><td colspan="6" class="text-center text-muted">
                    Tidak ada buku yang sedang dipinjam.
                </td></tr>'
                ?>
            </tbody>
        </table>
        </div>
        </div>
    </div>

    <div class="card shadow-sm mt-4">
        <div class="card-header bg-success text-white font-weight-bold">
        <i class="fa fa-history me-1"></i>Riwayat Pengembalian (Selesai)
        </div>
        <div class="card">
            <div class="card-body">
            <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Anggota</th>
                        <th>Cover</th>
                        <th>Judul Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $ada_kembali = false; 
                    foreach($transaksi as $t): 
                        if($t->status_transaksi == 'pengembalian'):
                        $ada_kembali = true;
                    ?>
                    <tr class="text-muted align-middle">
                        <td><?= $t->nama_anggota; ?></td>
                        <td>
                            <img src="<?= base_url('assets/img/buku/'.$t->cover); ?>" alt="<?= $t->judul_buku; ?>" class="img-thumbnail img-fluid" style="max-width: 80px;">
                        </td>
                        <td><?= $t->judul_buku; ?></td>
                        <td><?= date('d/m/Y', strtotime($t->tgl_pinjam)); ?></td>
                        <td><span class="text-success font-weight-bold"><?= date('d/m/Y', strtotime($t->tgl_kembali)); ?></span></td>
                        <td>
                            <a href="<?= base_url('transaksi/hapus/'.$t->id_transaksi); ?>" class="btn btn-danger btn-sm"
                            onclick="return confirm('Hapus transaksi ini?')">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php 
                    endif; 
                    endforeach;
                    if(!$ada_kembali) echo 
                    '<tr><td colspan="6" class="text-center text-muted">
                        Tidak ada buku yang sedang dipinjam.
                    </td></tr>'
                    ?>
                </tbody>
            </table>
            </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('admin/layout/navbar'); ?>
<?php $this->load->view('admin/layout/footer'); ?>