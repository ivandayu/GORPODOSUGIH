<?= $this->extend('layouts/pengelola') ?>

<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$namaBulan = [
    1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
    5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
    9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
];
$formatTglPendek = static function (string $date) use ($namaBulan): string {
    $ts = strtotime($date);
    return date('d', $ts) . ' ' . $namaBulan[(int) date('n', $ts)];
};
?>

<h1>Dashboard</h1>

<div class="cards">
    <div class="stat-card">
        <div class="stat-label">Menunggu Validasi</div>
        <div class="stat-value"><?= esc((string) $jumlahMenunggu) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Pemesanan hari ini</div>
        <div class="stat-value"><?= esc((string) $pemesananHariIni) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Pemasukkan bulan ini</div>
        <div class="stat-value">Rp<?= number_format($pemasukkanBulanIni, 0, ',', '.') ?></div>
    </div>
</div>

<div class="section-head">
    <h2 style="margin: 0;">Pembayaran Menunggu Validasi</h2>
    <a href="<?= site_url('pengelola/validasi') ?>">Lihat Semua</a>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Penyewa</th>
                <th>Pesanan</th>
                <th>Nominal</th>
                <th>Diunggah</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($menungguValidasi)): ?>
                <tr>
                    <td colspan="5" class="muted" style="text-align: center;">Belum ada pembayaran yang menunggu validasi.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($menungguValidasi as $row): ?>
                    <tr>
                        <td><?= esc($row['nama_penyewa']) ?></td>
                        <td><?= esc($row['nama_lapangan']) ?>, <?= esc($formatTglPendek($row['tanggal'])) ?></td>
                        <td>Rp<?= number_format((float) $row['nominal_transfer'], 0, ',', '.') ?></td>
                        <td><?= esc(str_replace(':', '.', date('H:i', strtotime($row['waktu_unggah'])))) ?></td>
                        <td>
                            <a href="<?= site_url('pengelola/validasi?id=' . rawurlencode($row['id_pembayaran'])) ?>" class="btn">Periksa</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>