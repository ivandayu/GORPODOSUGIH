<!doctype html><html lang="id">
<head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Pengelola - GOR Podosugih</title>
<link rel="stylesheet" href="<?= base_url('assets/css/gor.css') ?>"></head>
<body class="admin-body pengelola-theme">
<aside class="sidebar"><a class="admin-brand" href="<?= site_url('pengelola') ?>">
<span class="brand-mark small">GOR</span><b>GOR<br>Podosugih</b></a>
<nav>
<a href="<?= site_url('pengelola/dashboard') ?>">Dashboard</a>
<a href="<?= site_url('pengelola/lapangan') ?>">Data Lapangan</a>
<a href="<?= site_url('pengelola/jadwal') ?>">Kelola Jadwal</a>
<a href="<?= site_url('pengelola/pemesanan') ?>">Data Pemesanan</a>
<a href="<?= site_url('pengelola/validasi') ?>">Validasi Pembayaran</a>
<a href="<?= site_url('pengelola/laporan') ?>">Laporan Transaksi</a>
</nav>
<div class="sidebar-bottom"><p><?= esc(session()->get('nama')) ?></p>
<a class="btn btn-light" href="<?= site_url('logout') ?>">Logout</a></div>
</aside>
<main class="admin-main"><?= view('partials/flash') ?><?= $this->renderSection('content') ?></main></body></html>