<?= $this->extend('layouts/penyewa') ?><?= $this->section('content') ?>
<h1>Jadwal Lapangan</h1>

<section class="panel">
  <div class="penyewa-hero">
    <div>
      <span class="penyewa-badge">GOR Podosugih • Badminton Court</span>
      <h2>Penyewaan Lapangan Badminton</h2>
      <p class="muted">Booking lapangan badminton indoor untuk latihan rutin, mabar komunitas, maupun pertandingan persahabatan di GOR Podosugih.</p>
    </div>
    <div class="penyewa-hours">
      <span class="small-text muted">Jam Operasional</span>
      <strong>08.00 – 23.00</strong>
      <span class="small-text muted">WIB • Setiap Hari</span>
    </div>
  </div>

  <div class="penyewa-info-grid">
    <div class="penyewa-info-box">
      <b>Fasilitas GOR</b>
      <ul class="penyewa-info-list">
        <li>Lapangan badminton indoor & pencahayaan merata</li>
        <li>Area parkir motor dan mobil yang lega</li>
        <li>Toilet, ruang ganti & area tunggu nyaman</li>
        <li>Kantin & kebutuhan perlengkapan main</li>
      </ul>
    </div>
    <div class="penyewa-info-box">
      <b>Lokasi & Jadwal Main</b>
      <ul class="penyewa-info-list">
        <li>Lokasi: Kawasan GOR Podosugih, Kota Pekalongan</li>
        <li>Layanan buka pukul 08.00 – 23.00 WIB</li>
        <li>Datang 10–15 menit sebelum sesi dimulai</li>
      </ul>
    </div>
    <div class="penyewa-info-box">
      <b>Ketentuan Sewa</b>
      <ul class="penyewa-info-list">
        <li>Wajib memakai sepatu olahraga/badminton bersih</li>
        <li>Dilarang merokok & menjaga kebersihan area</li>
        <li>Slot terbooking tidak dapat dipilih kembali</li>
      </ul>
    </div>
  </div>
</section>

<form class="filter-row" method="get">
  <div><label>Tanggal</label><input type="date" name="tanggal" value="<?= esc($tanggal) ?>"></div>
  <button class="btn btn-dark">Tampilkan</button>
</form>

<section class="panel" id="syarat">
  <h3>Syarat dan Ketentuan</h3>
  <p class="small-text">Pembayaran yang sudah dikonfirmasi tidak dapat dikembalikan. Pesanan yang belum dibayar dapat dibatalkan oleh pengelola.</p>
  <label class="agree-row"><input type="checkbox" id="chkSetuju"> Saya setuju dengan syarat dan ketentuan di atas</label>
  <p class="small-text muted" id="agreeHint">Centang persetujuan untuk mengaktifkan tombol Pesan.</p>
</section>

<div class="slot-grid">
<?php foreach ($lapangan as $l): ?>
  <section class="panel">
    <h3><?= esc($l['nama_lapangan']) ?></h3>
      <p class="muted"><?= number_format($l['harga_per_sesi'],0,',','.') ?> / sesi <small>(Durasi 3 jam • Jam bebas pilih)</small></p>
      <p class="small-text muted">1 sesi = 3 jam bermain. Jam mulai bebas dipilih selama jam buka 08.00 – 23.00 WIB.</p>
    <div class="slot-list">
      <?php $found=false; foreach ($jadwal as $j): if ($j['id_lapangan'] !== $l['id_lapangan']) continue; $found=true; ?>
      <div class="slot-card">
        <b><?= date('H.i',strtotime($j['jam_mulai'])) ?> - <?= date('H.i',strtotime($j['jam_selesai'])) ?></b>
        <span class="status <?= $j['status']==='tersedia'?'green':'red' ?>"><?= esc(ucfirst($j['status'])) ?></span>
        <?php if ($j['status']==='tersedia'): ?>
          <form method="post" action="<?= site_url('penyewa/pesan') ?>"><?= csrf_field() ?><input type="hidden" name="id_jadwal" value="<?= esc($j['id_jadwal']) ?>"><input type="hidden" name="setuju" value="" class="setuju-input"><button class="btn btn-dark btn-sm btn-pesan" disabled>Pesan</button></form>
        <?php endif ?>
      </div>
      <?php endforeach ?>
      <?php if (!$found): ?><p class="muted">Belum ada jadwal untuk tanggal ini.</p><?php endif ?>
    </div>
  </section>
<?php endforeach ?>
</div>

<div class="notice">
  <b>Aturan Sesi &amp; Jam Bermain GOR Podosugih</b>
  <p>Tarif per sesi (lihat harga di tiap lapangan) berlaku untuk <strong>1 sesi = 3 jam</strong>, dan <strong>jam bermain bebas dipilih sendiri</strong> selama jam operasional <strong>08.00 – 23.00 WIB</strong>.</p>
  <small>Pastikan durasi 3 jam selesai sebelum jam tutup pukul 23.00 WIB. Jadwal yang sudah dibooking tidak dapat dipilih kembali.</small><br><br>
  <b>Konfirmasi Pemesanan & Ketentuan GOR Podosugih</b>
  <p>Pilih slot yang tersedia untuk melanjutkan pemesanan.</p>
  <small>Pembayaran yang sudah dikonfirmasi tidak dapat dikembalikan. Pesanan yang belum dibayar dapat dibatalkan oleh pengelola.</small>
  
</div>
<script>
(function () {
  var chk = document.getElementById('chkSetuju');
  var hint = document.getElementById('agreeHint');
  function sync() {
    var on = chk.checked;
    document.querySelectorAll('.btn-pesan').forEach(function (b) { b.disabled = !on; });
    document.querySelectorAll('.setuju-input').forEach(function (i) { i.value = on ? '1' : ''; });
    hint.style.display = on ? 'none' : 'block';
  }
  chk.addEventListener('change', sync);
  sync();
})();
</script>
<?= $this->endSection() ?>