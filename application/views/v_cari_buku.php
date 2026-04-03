<?php $this->load->view('admin/layout/head'); ?>

<div class="container mt-4 mb-5">
    <h5 class="mb-3 font-weight-bold text-dark">Koleksi Perpustakaan</h5>
    
    <form action="<?= base_url('das_anggota/cari'); ?>" method="get" class="mb-4">
        <div class="input-group shadow-sm gap-2 w-100">
            <input type="text" name="keyword" class="form-control rounded" placeholder="Cari judul atau pengarang..." value="<?= $this->input->get('keyword') ?>">
            <div class="input-group-append">
                <button class="btn btn-success" type="submit">
                    <i class="fa fa-search"></i> Cari
                </button>
            </div>
        </div>
    </form>

    <?php if($this->session->flashdata('pesan')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $this->session->flashdata('pesan'); ?>
        </div>
    <?php endif; ?>

    <div class="row">
        <?php if(!empty($buku)): ?>
            <?php foreach($buku as $b): ?>
                <div class="col-md-4 col-sm-6 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        
                        <div class="text-center pt-4 px-3">
                            <img src="<?= base_url('assets/img/buku/' . $b->cover) ?>" class="img-fluid rounded" alt="<?= $b->judul_buku ?>" style="height: 220px; width: 100%; object-fit: contain; background-color: #f8f9fa;">
                        </div>

                        <div class="card-body text-center d-flex flex-column">
                            <div class="mt-2">
                                <h6 class="mb-1 font-weight-bold text-truncate" title="<?= $b->judul_buku ?>"><?= $b->judul_buku ?></h6>
                                <p class="mb-2 small text-muted"><?= $b->pengarang ?> <br> <span class="text-muted">(<?= $b->penerbit ?>)</span></p>
                                
                                <?php if($b->status == 'tersedia'): ?>
                                    <span class="badge text-bg-success mb-3">Tersedia</span>
                                <?php else: ?>
                                    <span class="badge text-bg-secondary mb-3">Sedang Dipinjam</span>
                                <?php endif; ?>
                            </div>

                            <div class="mt-auto pt-3">
                                <?php if($b->status == 'tersedia'): ?>
                                    <button type="button" class="btn btn-success btn-block shadow-sm" data-bs-toggle="modal" data-bs-target="#modalPinjam<?= $b->id_buku ?>">
                                        Pinjam Buku
                                    </button>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-block" disabled>
                                        <i class="fa fa-ban"></i> Tidak Tersedia
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="modalPinjam<?= $b->id_buku ?>" tabindex="-1" aria-labelledby="label<?= $b->id_buku ?>" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header bg-success text-white">
                                <h5 class="modal-title" id="label<?= $b->id_buku ?>">Konfirmasi Peminjaman</h5>
                            </div>
                            <form action="<?= base_url('das_anggota/pinjam_buku') ?>" method="post">
                                <div class="modal-body text-left">
                                    <input type="hidden" name="id_buku" value="<?= $b->id_buku ?>">

                                    <div class="form-group mb-2">
                                        <label>Tanggal Pinjam</label>
                                        <input type="date" class="form-control" name="tgl_pinjam" value="<?= date('Y-m-d') ?>" required>
                                    </div>
                                    <div class="form-group mb-2">
                                        <label>Rencana Tanggal Kembali</label>
                                        <input type="date" class="form-control" name="tgl_kembali" min="<?= date('Y-m-d') ?>" required>
                                    </div>
                                    <small class="text-danger">* Pastikan mengembalikan buku tepat waktu.</small>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-success">Proses Pinjam</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center mt-5 text-muted">
                <i class="fa fa-search-minus fa-4x mb-3"></i>
                <h4>Ups! Buku tidak ditemukan.</h4>
                <p>Coba gunakan kata kunci lain.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php $this->load->view('navbar_anggota'); ?>
<?php $this->load->view('admin/layout/footer'); ?>