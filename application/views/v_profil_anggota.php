<?php $this->load->view('admin/layout/head'); ?>

<div class="container mt-4 mb-5">
    <div class="card shadow-sm border-0 overflow-hidden">
        <div class="bg-success p-4 text-center text-white">
            <div class="mb-3">
                <i class="fa fa-user-circle fa-5x"></i>
            </div>
            <h4 class="mb-0"><?= $me->nama_anggota ?></h4>
            <span class="badge badge-light px-3 mt-2">Kartu Anggota Digital</span>
        </div>
        
        <div class="card-body px-4">
            <div class="row mb-3 mt-2">
                <div class="col-4 text-muted">NIS</div>
                <div class="col-8 font-weight-bold text-right"><?= $me->nis ?></div>
            </div>
            <hr>
            <div class="row mb-3 text-left">
                <div class="col-4 text-muted">Kelas</div>
                <div class="col-8 font-weight-bold text-right"><?= $me->kelas ?></div>
            </div>
            <hr>
            <div class="row mb-3">
                <div class="col-4 text-muted">Username</div>
                <div class="col-8 font-weight-bold text-right"><?= $me->username ?></div>
            </div>

            <div class="mt-4">
                <a href="<?= base_url('login/logout'); ?>" 
                   class="btn btn-outline-danger btn-block rounded-pill py-2" 
                   onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                    <i class="fa fa-sign-out-alt"></i> Keluar dari Akun
                </a>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('navbar_anggota'); ?>
<?php $this->load->view('admin/layout/footer'); ?>