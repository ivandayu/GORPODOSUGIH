<?= $this->extend('layouts/penyewa') ?>

<?= $this->section('title') ?>Jadwal Lapangan<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$namaBulan = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
];
$formatTgl = static function (string $date) use ($namaBulan): string {
    $ts = strtotime($date);
    return date('d', $ts) . ' ' . $namaBulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
};
$formatJam = static function (string $time): string {
    return str_replace(':', '.', substr($time, 0, 5));
};
?>

<style>
    .filter-bar { display: flex; flex-wrap: wrap; gap: 12px; align-items: flex-end; margin-bottom: 22px; }
    .filter-field label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px; }
    .filter-field select, .filter-field input {
        padding: 9px 12px; border: 1px solid #aaa; border-radius: 6px;
        font-size: 14px; background: #fff; min-width: 190px;
    }

    .slot-grid {
        display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 14px; margin-bottom: 24px;
    }
    .slot-card {
        background: #fff; border: 1px solid #bcbcbc; border-radius: 8px;
        padding: 16px; transition: border-color 0.15s, box-shadow 0.15s;
    }
    .slot-card.tersedia { cursor: pointer; }
    .slot-card.tersedia:hover { border-color: #5a524d; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
    .slot-card.selected { border: 2px solid #5a524d; background: #f4f1ee; }
    .slot-card.dibooking { background: #efefef; opacity: 0.78; cursor: not-allowed; }
    .slot-lap { font-size: 13px; font-weight: bold; color: #444; margin-bottom: 4px; }
    .slot-tgl { font-size: 12px; color: #666; margin-bottom: 10px; }
    .slot-jam { font-size: 18px; font-weight: bold; color: #111; margin-bottom: 6px; }
    .slot-harga { font-size: 14px; color: #333; margin-bottom: 12px; }

    .confirm-panel { display: none; border: 2px solid #5a524d; }
    .confirm-panel.show { display: block; }
    .confirm-summary {
        font-size: 15px; font-weight: bold; padding: 10px 12px;
        background: #f4f1ee; border-radius: 6px; margin-bottom: 14px;
    }
    .terms-box {
        font-size: 13px; color: #333; line-height: 1.5;
        background: #f9f9f9; border: 1px solid #ddd; border-radius: 6px;
        padding: 10px 12px; margin-bottom: 12px;
    }
    .agree-row {
        display: flex; align-items: center; gap: 8px;
        font-size: 14px; margin-bottom: 6px; cursor: pointer;
    }
    .agree-row input { width: 16px; height: 16px; cursor: pointer; }
    .confirm-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 14px; }
</style>

<h1>Jadwal Lapangan</h1>

<form method="get" action="<?= site_url('penyewa/jadwal') ?>" class="filter-bar">
    <div class="filter-field">
        <label for="lapangan">Lapangan</label>
        <select id="lapangan" name="lapangan">
            <option value="">Semua Lapangan</option>
            <?php foreach ($lapangan as $lap): ?>
                <option value="<?= esc($lap['id_lapangan']) ?>" <?= $filterLapangan === $lap['id_lapangan'] ? 'selected' : '' ?>>
                    <?= esc($lap['nama_lapangan']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="filter-field">
        <label for="tanggal">Tanggal</label>
        <input type="date" id="tanggal" name="tanggal" value="<?= esc($filterTanggal) ?>">
    </div>

    <button type="submit" class="btn btn-primary" style="padding: 9px 18px;">Tampilkan</button>
    <?php if ($filterLapangan !== '' || $filterTanggal !== ''): ?>
        <a href="<?= site_url('penyewa/jadwal') ?>" class="btn" style="padding: 9px 14px;">Reset</a>
    <?php endif; ?>
</form>

<?php if (empty($jadwal)): ?>
    <div class="card muted" style="text-align: center;">
        Belum ada jadwal tersedia untuk filter yang dipilih.
    </div>
<?php else: ?>
    <div class="slot-grid">
        <?php foreach ($jadwal as $row): ?>
            <?php
            $tersedia = $row['status'] === 'Tersedia';
            $tglText  = $formatTgl($row['tanggal']);
            $jamText  = $formatJam($row['jam_mulai']) . ' - ' . $formatJam($row['jam_selesai']);
            $hargaTxt = 'Rp ' . number_format((int) $row['harga_per_sesi'], 0, ',', '.');
            ?>
            <div class="slot-card <?= $tersedia ? 'tersedia' : 'dibooking' ?>"
                 <?php if ($tersedia): ?>
                     tabindex="0"
                     role="button"
                     data-id="<?= esc($row['id_jadwal'], 'attr') ?>"
                     data-lapangan="<?= esc($row['nama_lapangan'], 'attr') ?>"
                     data-tanggal="<?= esc($tglText, 'attr') ?>"
                     data-jam="<?= esc($jamText, 'attr') ?>"
                     data-harga="<?= esc($hargaTxt, 'attr') ?>"
                 <?php endif; ?>>
                <div class="slot-lap"><?= esc($row['nama_lapangan']) ?></div>
                <div class="slot-tgl"><?= esc($tglText) ?></div>
                <div class="slot-jam"><?= esc($jamText) ?></div>
                <div class="slot-harga"><?= esc($hargaTxt) ?></div>
                <span class="badge <?= $tersedia ? 'badge-tersedia' : 'badge-dibooking' ?>">
                    <?= esc($row['status']) ?>
                </span>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="card confirm-panel" id="confirmPanel">
    <h2>Konfirmasi Pemesanan</h2>
    <div class="confirm-summary" id="confirmSummary"></div>

    <div class="terms-box">
        <strong>Syarat dan Ketentuan</strong><br>
        Pembayaran yang sudah dikonfirmasi tidak dapat dikembalikan. Pesanan yang belum dibayar dapat dibatalkan oleh pengelola.
    </div>

    <form method="post" action="<?= site_url('penyewa/pesan') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="id_jadwal" id="inputIdJadwal" value="">

        <label class="agree-row">
            <input type="checkbox" name="setuju" id="chkSetuju" value="1">
            <span>Saya setuju dengan syarat dan ketentuan di atas</span>
        </label>
        <div class="muted" id="agreeHint">Centang persetujuan untuk melanjutkan</div>

        <div class="confirm-actions">
            <button type="button" class="btn" id="btnBatal">Batal</button>
            <button type="submit" class="btn btn-primary" id="btnPesan" disabled>Pesan</button>
        </div>
    </form>
</div>

<script>
(function () {
    const cards = document.querySelectorAll('.slot-card.tersedia');
    const panel = document.getElementById('confirmPanel');
    const summary = document.getElementById('confirmSummary');
    const inputId = document.getElementById('inputIdJadwal');
    const chkSetuju = document.getElementById('chkSetuju');
    const btnPesan = document.getElementById('btnPesan');
    const btnBatal = document.getElementById('btnBatal');
    const agreeHint = document.getElementById('agreeHint');

    function resetPanel() {
        cards.forEach(c => c.classList.remove('selected'));
        panel.classList.remove('show');
        inputId.value = '';
        chkSetuju.checked = false;
        btnPesan.disabled = true;
        agreeHint.style.display = 'block';
    }

    function selectCard(card) {
        cards.forEach(c => c.classList.remove('selected'));
        card.classList.add('selected');

        inputId.value = card.dataset.id;
        summary.textContent = `${card.dataset.lapangan}  |  ${card.dataset.tanggal}  |  ${card.dataset.jam}  |  ${card.dataset.harga}`;
        chkSetuju.checked = false;
        btnPesan.disabled = true;
        agreeHint.style.display = 'block';

        panel.classList.add('show');
        panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    cards.forEach(card => {
        card.addEventListener('click', () => selectCard(card));
        card.addEventListener('keydown', e => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                selectCard(card);
            }
        });
    });

    chkSetuju.addEventListener('change', () => {
        btnPesan.disabled = !chkSetuju.checked;
        agreeHint.style.display = chkSetuju.checked ? 'none' : 'block';
    });

    btnBatal.addEventListener('click', resetPanel);
})();
</script>
<?= $this->endSection() ?>