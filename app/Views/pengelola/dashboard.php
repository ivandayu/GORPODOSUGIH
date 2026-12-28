<?= $this->extend('layouts/admin') ?><?= $this->section('content') ?>
<h1>Dashboard</h1>
<div class="stats"><div class="stat">
    <span>Menunggu Validasi</span><strong><?= $menunggu ?></strong></div><div class="stat">
    <span>Pemesanan Hari Ini</span><strong><?= $hari ?></strong></div><div class="stat">
    <span>Pemasukan Bulan Ini</span><strong>Rp<?= number_format($bulan['total_harga']??0,0,',','.') ?></strong></div>
</div>
<div class="section-heading">
    <h2>Pembayaran Menunggu Validasi</h2>
    <a href="<?= site_url('pengelola/validasi') ?>">Lihat Semua</a></div>
    <div class="panel table-wrap">
        <table><thead>
            <tr>
                <th>Penyewa</th>
                <th>Pesanan</th>
                <th>Nominal</th>
                <th>Diunggah</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($antrian as $a): ?>
                <tr><td><?= esc($a['nama_penyewa']) ?></td>
                <td><?= esc($a['nama_lapangan']) ?>, 
                <?= date('d M',strtotime($a['tanggal'])) ?></td>
                <td>Rp<?= number_format($a['nominal_transfer'],0,',','.') ?></td>
                <td><?= $a['waktu_unggah']?date('H.i',strtotime($a['waktu_unggah'])):'-' ?></td>
                <td><a class="btn btn-outline btn-sm" href="<?= site_url('pengelola/validasi') ?>">Periksa</a></td></tr>
                <?php endforeach ?>
                <?php if(!$antrian): ?>
                    <tr><td colspan="5" class="center muted">Tidak ada pembayaran menunggu validasi.</td></tr>
                    <?php endif ?>
        </tbody>
        </table></div><?= $this->endSection() ?>