<?= $this->extend('layouts/pengelola') ?>

<?= $this->section('title') ?>Data Lapangan<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1>Data Lapangan</h1>

<div class="table-wrap" style="margin-bottom: 24px;">
    <table>
        <thead>
            <tr>
                <th style="width: 60px;">No</th>
                <th>Nama Lapangan</th>
                <th>Harga Per Sesi</th>
                <th style="width: 120px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lapangan as $i => $row): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= esc($row['nama_lapangan']) ?></td>
                    <td>Rp<?= number_format((int) $row['harga_per_sesi'], 0, ',', '.') ?></td>
                    <td>
                        <a href="<?= site_url('pengelola/lapangan?edit=' . rawurlencode($row['id_lapangan'])) ?>" class="btn">Periksa</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if ($editLapangan): ?>
    <div class="panel">
        <h2>Ubah Data Lapangan</h2>
        <form method="post" action="<?= site_url('pengelola/lapangan/update/' . rawurlencode($editLapangan['id_lapangan'])) ?>">
            <?= csrf_field() ?>

            <div class="form-grid" style="grid-template-columns: 1fr;">
                <div class="form-group">
                    <label for="nama_lapangan">Nama Lapangan</label>
                    <input type="text" id="nama_lapangan" name="nama_lapangan"
                           value="<?= esc((string) old('nama_lapangan', $editLapangan['nama_lapangan'])) ?>" required>
                </div>
                <div class="form-group">
                    <label for="harga_per_sesi">Harga Per Sesi</label>
                    <input type="number" id="harga_per_sesi" name="harga_per_sesi" min="1" step="1"
                           value="<?= esc((string) old('harga_per_sesi', $editLapangan['harga_per_sesi'])) ?>" required>
                </div>
            </div>

            <div class="form-actions">
                <a href="<?= site_url('pengelola/lapangan') ?>" class="btn">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
<?php else: ?>
    <p class="muted">Klik tombol <strong>Periksa</strong> pada salah satu lapangan untuk mengubah nama atau harga per sesi.</p>
<?php endif; ?>
<?= $this->endSection() ?>