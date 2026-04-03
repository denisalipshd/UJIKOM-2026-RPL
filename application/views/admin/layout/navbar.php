<nav class="navbar navbar-dark navbar-expand fixed-bottom bg-primary p-0 navbar-bottom">
      <ul class="navbar-nav nav-justified w-100">
        <li class="nav-item <?= ($page == 'dashboard') ? 'active bg-white' : '' ?>">
          <a href="<?= base_url('admin') ?>" class="nav-link text-center d-flex flex-column align-items-center gap-1 <?= ($page == 'dashboard') ? 'text-primary' : 'text-white' ?>">
                <i class="fas fa-home"></i><small>Dashboard</small>
          </a>
        </li>
        <li class="nav-item <?= ($page == 'buku') ? 'active bg-white' : '' ?>">
          <a href="<?= base_url('buku') ?>" class="nav-link text-center d-flex flex-column align-items-center gap-1 <?= ($page == 'buku') ? 'text-primary' : 'text-white' ?>">
                <i class="fas fa-book"></i><small>Buku</small>
          </a>
        </li>
        <li class="nav-item <?= ($page == 'anggota') ? 'active bg-white' : '' ?>">
          <a href="<?= base_url('anggota') ?>" class="nav-link text-center d-flex flex-column align-items-center gap-1 <?= ($page == 'anggota') ? 'text-primary' : 'text-white' ?>">
                <i class="fas fa-users"></i><small>Anggota</small>
          </a>
        </li>
        <li class="nav-item <?= ($page == 'transaksi') ? 'active bg-white' : '' ?>">
          <a href="<?= base_url('transaksi') ?>" class="nav-link text-center d-flex flex-column align-items-center gap-1 <?= ($page == 'transaksi') ? 'text-primary' : 'text-white' ?>">
                <i class="fas fa-exchange-alt"></i><small>Transaksi</small>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?= base_url('login/logout') ?>" onclick="return confirm('Apakah Anda yakin ingin keluar?')" class="nav-link text-warning text-center d-flex flex-column align-items-center gap-1">
              <i class="fas fa-sign-out-alt"></i><small>Keluar</small>
          </a>
        </li>
      </ul>
</nav>

<style>
  .nav-item.active {
    border-top: 3px solid orange;
  }
</style>