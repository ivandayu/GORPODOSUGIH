<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= esc($title ?? 'GOR Podosugih') ?></title>
<link rel="stylesheet" href="<?= base_url('assets/css/gor.css') ?>"></head>
<body class="auth-body"><main class="auth-card">
    <div class="brand-mark">GOR</div>
    <div class="brand-name">GOR PODOSUGIH</div>
    <?= $this->renderSection('content') ?></main>
<script>
document.addEventListener('click', function (e) {
  const btn = e.target.closest('.password-toggle');
  if (!btn) return;

  const wrap = btn.closest('.password-wrap');
  const input = wrap ? wrap.querySelector('input') : null;
  if (!input) return;

  const isHidden = input.type === 'password';
  input.type = isHidden ? 'text' : 'password';
  btn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
  btn.setAttribute('title', isHidden ? 'Sembunyikan password' : 'Lihat password');

  const eyeOpen = btn.querySelector('.icon-eye-open');
  const eyeClosed = btn.querySelector('.icon-eye-closed');
  if (eyeOpen && eyeClosed) {
    eyeOpen.style.display = isHidden ? 'none' : 'block';
    eyeClosed.style.display = isHidden ? 'block' : 'none';
  }
});
</script>
</body></html>