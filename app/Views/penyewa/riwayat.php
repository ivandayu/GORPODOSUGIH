<?= $this->extend('layouts/penyewa') ?>

<?= $this->section('title') ?>Riwayat Pemesanan<?= $this->endSection() ?>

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
$badgeClass = static function (string $status): string {
    return match ($status) {
        'Menunggu Bayar'    => 'badge-bayar',
        'Menunggu Validasi' => 'badge-validasi',
        'Ditolak'           => 'badge-ditolak',
        'Terkonfirmasi'     => 'badge-konfirmasi',
        'Dibatalkan'        => 'badge-batal',
        default             => 'badge-bayar',
    };
};
?>

<style>
    .aksi-wrap { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; }

    .modal-backdrop {
        display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.45);
        align-items: center; justify-content: center; padding: 16px; z-index: 1000;
    }
    .modal-backdrop.open { display: flex; }
    .modal-box {
        background: #fff; border-radius: 10px; width: 100%; max-width: 480px;
        padding: 22px 24px; max-height: 90vh; overflow-y: auto;
        box-shadow: 0 8px 30px rgba(0,0,0,0.2);
    }
    .modal-head {
        display: flex; justify-content: space-between; align-items: center;
        border-bottom: 1px solid #ddd; padding-bottom: 10px; margin-bottom: 14px;
    }
    .modal-row { display: flex; justify-content: space-between; gap: 12px; padding: 6px 0; font-size: 14px; }
    .modal-note {
        padding: 10px 12px; border-radius: 6px; font-size: 13px;
        margin-top: 12px; background: #f2a2a2; color: #5c1919;
    }
    .modal-bukti { margin-top: 14px; }
    .modal-bukti img {
        width: 100%; max-height: 240px; object-fit: contain;
        border: 1px solid #ccc; border-radius: 6px; margin-top: 6px; background: #fafafa;
    }
</style>

<h1>Riwayat Pemesanan</h1>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th style="width: 55px;">No</th>
                <th>Lapangan</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Total</th>
                <th style="width: 260px;">Status dan Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($riwayat)): ?>
                <tr>
                    <td colspan="6" class="muted" style="text-align: center;">
                        Belum ada riwayat pemesanan. <a href="<?= site_url('penyewa/jadwal') ?>">Pesan jadwal sekarang</a>.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($riwayat as $i => $row): ?>
                    <?php
                    $tglText  = $formatTgl($row['tanggal']);
                    $jamText  = $formatJam($row['jam_mulai']) . ' - ' . $formatJam($row['jam_selesai']);
                    $totalTxt = 'Rp' . number_format((float) $row['total_harga'], 0, ',', '.');
                    $wPesan   = date('d-m-Y H:i', strtotime($row['waktu_pesan'])) . ' WIB';
                    $nomTxt   = $row['nominal_transfer'] !== null ? 'Rp' . number_format((float) $row['nominal_transfer'], 0, ',', '.') : '-';
                    $wUnggah  = $row['waktu_unggah'] ? date('d-m-Y H:i', strtotime($row['waktu_unggah'])) . ' WIB' : '-';
                    $buktiUrl = ! empty($row['bukti_pembayaran']) ? site_url('penyewa/bukti/' . rawurlencode($row['bukti_pembayaran'])) : '';
                    ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= esc($row['nama_lapangan']) ?></td>
                        <td><?= esc($tglText) ?></td>
                        <td><?= esc($jamText) ?></td>
                        <td><?= esc($totalTxt) ?></td>
                        <td>
                            <div class="aksi-wrap">
                                <span class="badge <?= esc($badgeClass($row['status_pemesanan']), 'attr') ?>">
                                    <?= esc($row['status_pemesanan']) ?>
                                </span>

                                <button type="button" class="btn btn-detail"
                                        data-id="<?= esc($row['id_pemesanan'], 'attr') ?>"
                                        data-lapangan="<?= esc($row['nama_lapangan'], 'attr') ?>"
                                        data-tanggal="<?= esc($tglText, 'attr') ?>"
                                        data-jam="<?= esc($jamText, 'attr') ?>"
                                        data-waktu-pesan="<?= esc($wPesan, 'attr') ?>"
                                        data-total="<?= esc($totalTxt, 'attr') ?>"
                                        data-status="<?= esc($row['status_pemesanan'], 'attr') ?>"
                                        data-alasan-penolakan="<?= esc((string) ($row['alasan_penolakan'] ?? ''), 'attr') ?>"
                                        data-alasan-pembatalan="<?= esc((string) ($row['alasan_pembatalan'] ?? ''), 'attr') ?>"
                                        data-nominal="<?= esc($nomTxt, 'attr') ?>"
                                        data-waktu-unggah="<?= esc($wUnggah, 'attr') ?>"
                                        data-bukti-url="<?= esc($buktiUrl, 'attr') ?>">
                                    Detail
                                </button>

                                <?php if ($row['status_pemesanan'] === 'Menunggu Bayar'): ?>
                                    <a href="<?= site_url('penyewa/pembayaran/' . rawurlencode($row['id_pemesanan'])) ?>" class="btn btn-primary">Bayar</a>
                                <?php elseif ($row['status_pemesanan'] === 'Ditolak'): ?>
                                    <a href="<?= site_url('penyewa/pembayaran/' . rawurlencode($row['id_pemesanan'])) ?>" class="btn btn-primary">Unggah Ulang</a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<p class="muted" style="margin-top: 12px;">Tombol Detail membuka info pesanan lengkap beserta alasan penolakan atau pembatalan.</p>

<div class="modal-backdrop" id="detailModal">
    <div class="modal-box">
        <div class="modal-head">
            <h2 style="margin: 0;">Detail Pemesanan</h2>
            <button type="button" class="btn" id="btnCloseModal">Tutup</button>
        </div>

        <div class="modal-row"><span>ID Pemesanan</span><strong id="mId"></strong></div>
        <div class="modal-row"><span>Lapangan</span><strong id="mLapangan"></strong></div>
        <div class="modal-row"><span>Tanggal</span><strong id="mTanggal"></strong></div>
        <div class="modal-row"><span>Jam</span><strong id="mJam"></strong></div>
        <div class="modal-row"><span>Waktu Pesan</span><strong id="mWaktuPesan"></strong></div>
        <div class="modal-row"><span>Total Harga</span><strong id="mTotal"></strong></div>
        <div class="modal-row"><span>Status</span><strong id="mStatus"></strong></div>
        <div class="modal-row"><span>Nominal Transfer Terakhir</span><strong id="mNominal"></strong></div>
        <div class="modal-row"><span>Waktu Unggah Bukti</span><strong id="mWaktuUnggah"></strong></div>

        <div class="modal-note" id="mAlasanTolakWrap" style="display: none;">
            <strong>Alasan Penolakan:</strong> <span id="mAlasanTolak"></span>
        </div>

        <div class="modal-note" id="mAlasanBatalWrap" style="display: none;">
            <strong>Alasan Pembatalan:</strong> <span id="mAlasanBatal"></span>
        </div>

        <div class="modal-bukti" id="mBuktiWrap" style="display: none;">
            <strong style="font-size: 13px;">Bukti Pembayaran Terakhir:</strong>
            <img id="mBuktiImg" src="" alt="Bukti pembayaran">
            <div style="margin-top: 6px;">
                <a id="mBuktiLink" href="#" target="_blank" rel="noopener" class="muted">Buka ukuran penuh</a>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const modal = document.getElementById('detailModal');
    const closeBtn = document.getElementById('btnCloseModal');

    document.querySelectorAll('.btn-detail').forEach(btn => {
        btn.addEventListener('click', () => {
            const d = btn.dataset;
            document.getElementById('mId').textContent = d.id;
            document.getElementById('mLapangan').textContent = d.lapangan;
            document.getElementById('mTanggal').textContent = d.tanggal;
            document.getElementById('mJam').textContent = d.jam;
            document.getElementById('mWaktuPesan').textContent = d.waktuPesan;
            document.getElementById('mTotal').textContent = d.total;
            document.getElementById('mStatus').textContent = d.status;
            document.getElementById('mNominal').textContent = d.nominal;
            document.getElementById('mWaktuUnggah').textContent = d.waktuUnggah;

            const tolakWrap = document.getElementById('mAlasanTolakWrap');
            if (d.alasanPenolakan) {
                document.getElementById('mAlasanTolak').textContent = d.alasanPenolakan;
                tolakWrap.style.display = 'block';
            } else {
                tolakWrap.style.display = 'none';
            }

            const batalWrap = document.getElementById('mAlasanBatalWrap');
            if (d.alasanPembatalan) {
                document.getElementById('mAlasanBatal').textContent = d.alasanPembatalan;
                batalWrap.style.display = 'block';
            } else {
                batalWrap.style.display = 'none';
            }

            const buktiWrap = document.getElementById('mBuktiWrap');
            if (d.buktiUrl) {
                document.getElementById('mBuktiImg').src = d.buktiUrl;
                document.getElementById('mBuktiLink').href = d.buktiUrl;
                buktiWrap.style.display = 'block';
            } else {
                document.getElementById('mBuktiImg').src = '';
                buktiWrap.style.display = 'none';
            }

            modal.classList.add('open');
        });
    });

    closeBtn.addEventListener('click', () => modal.classList.remove('open'));
    modal.addEventListener('click', e => {
        if (e.target === modal) modal.classList.remove('open');
    });
})();
</script>
<?= $this->endSection() ?>