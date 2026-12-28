<?= $this->extend('layouts/auth') ?><?= $this->section('content') ?>
<h1>Masuk</h1><p class="muted center">GOR PODOSUGIH</p><?= view('partials/flash') ?>
<form method="post" action="<?= site_url('login') ?>"><?= csrf_field() ?>
<label for="username">Username</label><input id="username" name="username" value="<?= old('username') ?>" placeholder="Masukkan Username" required>
<label for="password">Password</label>
<div class="password-wrap">
  <input type="password" id="password" name="password" placeholder="Masukkan Password" required>
  <button type="button" class="password-toggle" aria-label="Tampilkan atau sembunyikan password" title="Lihat password">
    <!-- Mata terbuka (saat password disembunyikan) -->
    <svg class="icon-eye-open" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/>
      <circle cx="12" cy="12" r="3"/>
    </svg>
    <!-- Mata tertutup / dicoret (saat password terlihat) -->
    <svg class="icon-eye-closed" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:none">
      <path d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-7 0-11-7-11-7a21.77 21.77 0 0 1 5.06-5.94"/>
      <path d="M9.9 4.24A9.12 9.12 0 0 1 12 5c7 0 11 7 11 7a21.8 21.8 0 0 1-3.17 4.42"/>
      <line x1="1" y1="1" x2="23" y2="23"/>
    </svg>
  </button>
</div>
<button class="btn btn-dark full">Masuk</button></form><p class="center small-text">Belum punya akun? <a href="<?= site_url('register') ?>">Daftar</a></p><?= $this->endSection() ?>