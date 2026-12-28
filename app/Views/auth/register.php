<?= $this->extend('layouts/auth') ?><?= $this->section('content') ?>
<h1>Daftar</h1><p class="muted center">GOR PODOSUGIH</p><?= view('partials/flash') ?>
<form method="post" action="<?= site_url('register') ?>"><?= csrf_field() ?>
<label>Nama Lengkap</label><input name="nama_lengkap" value="<?= old('nama_lengkap') ?>" required>
<label>Email</label><input type="email" name="email" value="<?= old('email') ?>" required>
<label>No. Telepon</label><input name="no_telepon" value="<?= old('no_telepon') ?>" required>
<label>Username</label><input name="username" value="<?= old('username') ?>" required>
<label for="password">Password</label>
<div class="password-wrap">
  <input type="password" id="password" name="password" placeholder="Masukkan password" required>
  <button type="button" class="password-toggle" aria-label="Tampilkan atau sembunyikan password" title="Lihat password">
    <svg class="icon-eye-open" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/>
      <circle cx="12" cy="12" r="3"/>
    </svg>
    <svg class="icon-eye-closed" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:none">
      <path d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-7 0-11-7-11-7a21.77 21.77 0 0 1 5.06-5.94"/>
      <path d="M9.9 4.24A9.12 9.12 0 0 1 12 5c7 0 11 7 11 7a21.8 21.8 0 0 1-3.17 4.42"/>
      <line x1="1" y1="1" x2="23" y2="23"/>
    </svg>
  </button>
</div>
<label>Konfirmasi Password</label><input type="password" name="konfirmasi_password" required>
<button class="btn btn-dark full">Daftar</button></form><p class="center small-text">Sudah punya akun? <a href="<?= site_url('login') ?>">Masuk</a></p><?= $this->endSection() ?>