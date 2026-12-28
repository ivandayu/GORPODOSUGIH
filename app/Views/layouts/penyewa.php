<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= esc($title ?? 'GOR Podosugih') ?></title>
  <link rel="stylesheet" href="<?= base_url('assets/css/gor.css') ?>">
</head>
<body class="penyewa-theme">
  <header class="topbar">
    <a class="brand" href="<?= site_url('penyewa') ?>">
      <span class="brand-mark small">GOR</span>
      <span class="brand-name">GOR Podosugih</span>
    </a>
    <nav>
      <a href="<?= site_url('penyewa/jadwal') ?>">Jadwal</a>
      <a href="<?= site_url('penyewa/riwayat') ?>">Riwayat Pemesanan</a>
    </nav>
    <div class="user-nav">
      <span><?= esc(session('nama') ?? session('username') ?? 'Penyewa') ?></span>
      <a class="btn btn-outline btn-sm" href="<?= site_url('logout') ?>">Logout</a>
    </div>
  </header>

  <main class="user-main">
    <?= $this->include('partials/flash') ?>
    <?= $this->renderSection('content') ?>
  </main>
</body>
</html>