<nav class="navbar navbar-dark bg-success fixed-bottom navbar-expand p-0">
    <ul class="navbar-nav nav-justified w-100">
        <li class="nav-item <?= ($page == 'beranda') ? 'active bg-white' : '' ?>">
            <a href="<?= base_url('das_anggota'); ?>" class="nav-link text-center d-flex flex-column align-items-center justify-content-center <?= ($page == 'beranda') ? 'text-success' : 'text-white' ?>">
                <i class="fas fa-home"></i>
                <small>Beranda</small>
            </a>
        </li>

        <li class="nav-item <?= ($page == 'cari') ? 'active bg-white' : '' ?>">
            <a href="<?= base_url('das_anggota/cari'); ?>" class="nav-link text-center d-flex flex-column align-items-center justify-content-center <?= ($page == 'cari') ? 'text-success' : 'text-white' ?>">
                <i class="fas fa-search"></i><small>Cari Buku</small>
            </a>
        </li>

        <li class="nav-item <?= ($page == 'profil') ? 'active bg-white' : '' ?>">
            <a href="<?= base_url('das_anggota/profil'); ?>" class="nav-link text-center d-flex flex-column align-items-center justify-content-center <?= ($page == 'profil') ? 'text-success' : 'text-white' ?>">
                <i class="fas fa-user-circle"></i><small>Profil</small>
            </a>
        </li>
    </ul>
</nav>

<style>
    .navbar-bottom i { font-size: 1.3rem; }
    .navbar-bottom small { font-size: 0.75rem; display: block; }
    /* Indikator menu aktif */
    .nav-item.active { border-top: 5px solid #1b5e2b; }
    body { padding-bottom: 70px; }
</style>