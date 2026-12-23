<?= $this->extend('layouts/pengelola') ?>

<?= $this->section('title') ?>Kelola Jadwal<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$namaBulan = [
    1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
    5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
    9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
];
$formatTgl = static function (string $date) use ($namaBulan): string {
    $ts = strtotime($date);
    return date('d', $ts) . ' ' . $namaBulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
};
$formatJam = static function (string $time): string {
    return str_replace(':', '.', substr($time, 0, 5));
};
?>

<h1>Kelola Jadwal</h1>

<form method="get" action="<?= site_url('pengelola/jadwal') ?>" class="filter-bar">
    <select name="lapangan">
        <option value="">Semua Lapangan</option>
        <?php foreach ($lapangan as $lap): ?>
            <option value="<?= esc($lap['id_lapangan']) ?>" <?= $filterLapangan === $lap['id_lapangan'] ? 'selected' : '' ?>>
                <?= esc($lap['nama_lapangan']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <input type="date" name="tanggal" value="<?= esc($filterTanggal) ?>">
    <button type="submit" class="btn btn-primary">Tampilkan</button>
    <?php if ($filterLapangan !== '' || $filterTanggal !== ''): ?>
        <a href="<?= site_url('pengelola/jadwal') ?>" class="btn">Reset</a>
    <?php endif; ?>
</form>

<div class="table-wrap" style="margin-bottom: 24px;">
    <table>
        <thead>
            <tr>
                <th style="width: 60px;">No</th>
                <th>Lapangan</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Status</th>
                <th style="width: 170px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($jadwal)): ?>
                <tr>
                    <td colspan="6" class="muted" style="text-align: center;">Belum ada data jadwal. Silakan tambah jadwal di form bawah.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($jadwal as $i => $row): ?>
                    <?php $tersedia = $row['status'] === 'Tersedia'; ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= esc($row['nama_lapangan']) ?></td>
                        <td><?= esc($formatTgl($row['tanggal'])) ?></td>
                        <td><?= esc($formatJam($row['jam_mulai'])) ?> - <?= esc($formatJam($row['jam_selesai'])) ?></td>
                        <td>
                            <span class="badge <?= $tersedia ? 'badge-tersedia' : 'badge-dibooking' ?>">
                                <?= esc($row['status']) ?>
                            </span>
                        </td>
                        <td>
                            <div class="aksi-group">
                                <?php if ($tersedia): ?>
                                    <a href="<?= site_url('pengelola/jadwal?edit=' . rawurlencode($row['id_jadwal'])) ?>" class="btn">Ubah</a>
                                    <form method="post" action="<?= site_url('pengelola/jadwal/hapus/' . rawurlencode($row['id_jadwal'])) ?>"
                                          class="inline-form" onsubmit="return confirm('Hapus jadwal ini?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-danger">Hapus</button>
                                    </form>
                                <?php else: ?>
                                    <button type="button" class="btn" disabled>Ubah</button>
                                    <button type="button" class="btn" disabled>Hapus</button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="panel">
    <h2><?= $editJadwal ? 'Ubah Jadwal' : 'Tambah Jadwal' ?></h2>
    <form method="post" action="<?= $editJadwal
        ? site_url('pengelola/jadwal/update/' . rawurlencode($editJadwal['id_jadwal']))
        : site_url('pengelola/jadwal/simpan') ?>">
        <?= csrf_field() ?>

        <div class="form-grid">
            <div class="form-group">
                <label for="id_lapangan">Lapangan</label>
                <select id="id_lapangan" name="id_lapangan" required>
                    <option value="">Pilih Lapangan</option>
                    <?php $selectedLap = (string) old('id_lapangan', $editJadwal['id_lapangan'] ?? ''); ?>
                    <?php foreach ($lapangan as $lap): ?>
                        <option value="<?= esc($lap['id_lapangan']) ?>" <?= $selectedLap === $lap['id_lapangan'] ? 'selected' : '' ?>>
                            <?= esc($lap['nama_lapangan']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="tanggal">Tanggal</label>
                <input type="date" id="tanggal" name="tanggal"
                       value="<?= esc((string) old('tanggal', $editJadwal['tanggal'] ?? '')) ?>" required>
            </div>

            <div class="form-group">
                <label for="jam_mulai">Jam Mulai</label>
                <input type="time" id="jam_mulai" name="jam_mulai"
                       value="<?= esc((string) old('jam_mulai', isset($editJadwal['jam_mulai']) ? substr($editJadwal['jam_mulai'], 0, 5) : '')) ?>" required>
            </div>

            <div class="form-group">
                <label for="jam_selesai">Jam Selesai</label>
                <input type="time" id="jam_selesai" name="jam_selesai"
                       value="<?= esc((string) old('jam_selesai', isset($editJadwal['jam_selesai']) ? substr($editJadwal['jam_selesai'], 0, 5) : '')) ?>" required>
            </div>
        </div>

        <p class="muted" style="margin: 0 0 12px;">Tips: untuk slot sampai tengah malam (misalnya 21.00 - 00.00), isi Jam Selesai dengan <strong>00:00</strong>.</p>

        <div class="form-actions">
            <?php if ($editJadwal): ?>
                <a href="<?= site_url('pengelola/jadwal') ?>" class="btn">Batal</a>
            <?php else: ?>
                <button type="reset" class="btn">Batal</button>
            <?php endif; ?>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>