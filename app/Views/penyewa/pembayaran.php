<?= $this->extend('layouts/penyewa') ?>

<?= $this->section('title') ?>Pembayaran<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$namaBulan = [
    1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
    5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
    9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
];
$ts      = strtotime($pemesanan['tanggal']);
$tglText = date('d', $ts) . ' ' . $namaBulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
$jamText = str_replace(':', '.', substr($pemesanan['jam_mulai'], 0, 5)) . ' - ' . str_replace(':', '.', substr($pemesanan['jam_selesai'], 0, 5));
?>

<style>
    .pay-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; align-items: start; }
    @media (max-width: 780px) { .pay-grid { grid-template-columns: 1fr; } }
    .summary-row { display: flex; justify-content: space-between; padding: 7px 0; font-size: 14px; }
    .summary-total {
        display: flex; justify-content: space-between; padding-top: 10px;
        margin-top: 8px; border-top: 1px solid #999; font-size: 16px; font-weight: bold;
    }
    .bank-item { font-size: 14px; padding: 6px 0; color: #333; }
    .form-label { display: block; font-size: 14px; font-weight: bold; margin-bottom: 6px; }
    .input-nominal {
        width: 100%; padding: 10px 12px; border: 1px solid #888;
        border-radius: 6px; font-size: 15px; margin-bottom: 16px;
    }
    .upload-box {
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        min-height: 150px; padding: 16px; margin-bottom: 16px;
        background: #dcdcdc; border: 2px dashed #888; border-radius: 8px;
        text-align: center; cursor: pointer; font-size: 14px; color: #333;
    }
    .upload-box:hover { background: #d0d0d0; }
    .upload-box input { display: none; }
    .reject-box {
        background: #f2a2a2; color: #5c1919; padding: 10px 12px;
        border-radius: 6px; font-size: 13px; margin-bottom: 16px;
    }
</style>

<h1>Pembayaran</h1>

<div class="pay-grid">
    <div>
        <div class="card">
            <h2>Ringkasan Pesanan</h2>
            <div class="summary-row">
                <span>Lapangan</span>
                <strong><?= esc($pemesanan['nama_lapangan']) ?></strong>
            </div>
            <div class="summary-row">
                <span>Tanggal</span>
                <strong><?= esc($tglText) ?></strong>
            </div>
            <div class="summary-row">
                <span>Jam</span>
                <strong><?= esc($jamText) ?></strong>
            </div>
            <div class="summary-total">
                <span>Total</span>
                <span>Rp <?= number_format((float) $pemesanan['total_harga'], 0, ',', '.') ?></span>
            </div>
        </div>

        <div class="card">
            <h2>Transfer ke Rekening</h2>
            <div class="bank-item">Nama Bank: <strong><?= esc($rekening['bank']) ?></strong></div>
            <div class="bank-item">Nomor Rekening: <strong><?= esc($rekening['nomor']) ?></strong></div>
            <div class="bank-item">Atas Nama: <strong><?= esc($rekening['atas_nama']) ?></strong></div>
        </div>
    </div>

    <div class="card">
        <?php if ($pemesanan['status_pemesanan'] === 'Ditolak' && ! empty($lastPembayaran['alasan_penolakan'])): ?>
            <div class="reject-box">
                <strong>Alasan penolakan:</strong> <?= esc($lastPembayaran['alasan_penolakan']) ?>
            </div>
        <?php endif; ?>

        <form method="post"
              action="<?= site_url('penyewa/pembayaran/' . rawurlencode($pemesanan['id_pemesanan'])) ?>"
              enctype="multipart/form-data">
            <?= csrf_field() ?>

            <label class="form-label" for="nominal_transfer">Nominal yang ditransfer</label>
            <input type="number" id="nominal_transfer" name="nominal_transfer" class="input-nominal"
                   min="1" step="1" placeholder="Contoh: 90000"
                   value="<?= esc((string) old('nominal_transfer')) ?>" required>

            <label class="form-label">Bukti Pembayaran</label>
            <label class="upload-box" for="bukti_pembayaran">
                <input type="file" id="bukti_pembayaran" name="bukti_pembayaran"
                       accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
                <span id="uploadLabel">Pilih file bukti transfer<br><small class="muted">JPG / PNG / WEBP, maks. 2 MB</small></span>
            </label>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 11px;">
                Kirim bukti pembayaran
            </button>
        </form>

        <div style="margin-top: 12px; text-align: center;">
            <a href="<?= site_url('penyewa/riwayat') ?>" class="muted">Kembali ke Riwayat Pemesanan</a>
        </div>
    </div>
</div>

<script>
(function () {
    const input = document.getElementById('bukti_pembayaran');
    const label = document.getElementById('uploadLabel');
    input.addEventListener('change', () => {
        if (input.files && input.files.length > 0) {
            label.textContent = 'File dipilih: ' + input.files[0].name;
        }
    });
})();
</script>
<?= $this->endSection() ?>