<?php $this->load->view('admin/layout/head'); // Tetap pakai head admin agar CSS terpanggil ?>

<div class="container my-4">
    <div class="card border-0 shadow-sm bg-success text-white">
        <div class="card-body">
            <h5>Selamat Datang!</h5>
            <small>Ini adalah halaman perpustakaan digital khusus Anggota.</small>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <h5>Informasi Pinjaman</h5>
        </div>
    </div>

    <?php if($this->session->flashdata('pesan')): ?>
        <div class="alert alert-success">
            <?= $this->session->flashdata('pesan'); ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-success text-white font-weight-bold">
            <i class="fa fa-book-reader me-1"></i> Buku yang Sedang Dipinjam
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0" style="font-size: 0.9rem;">
                <thead class="bg-light">
                    <tr class="text-center">
                        <th>cover</th>
                        <th>Judul Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Batas Kembali</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($pinjaman_aktif)): ?>
                        <?php foreach($pinjaman_aktif as $p): ?>
                        <tr class="align-middle text-center">
                            <td>
                                <img src="<?= base_url('assets/img/buku/'.$p->cover); ?>" alt="<?= $p->judul_buku; ?>" class="img-thumbnail img-fluid" style="max-width: 80px;">
                            </td>
                            <td>
                                <strong><?= $p->judul_buku ?></strong><br>`
                                <small class="text-muted"><?= $p->pengarang ?></small>
                            </td>
                            <td><?= date('d M Y', strtotime($p->tgl_pinjam)) ?></td>
                            <td><span class="text-danger font-weight-bold"><?= date('d M Y', strtotime($p->tgl_kembali)) ?></span></td>
                            <td>
                                <?php if($p->status_transaksi == 'peminjaman') : ?>
                                    <a href="<?= base_url('das_anggota/selesai/'.$p->id_transaksi); ?>" class="btn btn-success btn-sm"
                                    onclick="return confirm('Proses pengembalian buku ini?')">
                                        <i class="fa fa-check"></i> Selesai
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center p-4 text-muted">Anda tidak sedang meminjam buku.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-5">
        <div class="card-header bg-light font-weight-bold">
            <i class="fa fa-history me-1"></i> Riwayat Pengembalian
        </div>
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0" style="font-size: 0.9rem;">
                 <thead class="bg-light">
                    <tr class="text-center">
                        <th>cover</th>
                        <th>Judul Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Batas Kembali</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($riwayat_pinjam)): ?>
                        <?php foreach($riwayat_pinjam as $r): ?>
                        <tr class="align-middle text-center">
                             <td>
                                <img src="<?= base_url('assets/img/buku/'.$r->cover); ?>" alt="<?= $r->judul_buku; ?>" class="img-thumbnail img-fluid" style="max-width: 80px;">
                            </td>
                            <td class="pl-3 py-3">
                                <i class="fa fa-check-circle text-success me-2"></i>
                                <strong><?= $r->judul_buku ?></strong><br>
                                <small class="text-muted"><?= $r->pengarang ?></small>`
                            </td>
                            <td>
                                <?= date('d M Y', strtotime($r->tgl_pinjam)) ?>
                            </td>
                            <td>
                                <?= date('d M Y', strtotime($r->tgl_kembali)) ?>
                            </td>
                            <td class="text-right pr-3 py-3">
                                <a href="<?= base_url('das_anggota/hapus/'.$r->id_transaksi); ?>" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Hapus Riwayat Transaksi ini?')">
                                    <i class="fa fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center p-3 text-muted">Belum ada riwayat.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $this->load->view('navbar_anggota'); ?>
<?php $this->load->view('admin/layout/footer'); ?>