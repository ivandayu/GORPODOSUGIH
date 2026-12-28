<?= $this->extend('layouts/admin') ?><?= $this->section('content') ?>
<h1>Kelola Jadwal</h1>
<div class="panel table-wrap">
    <table><thead>
    <tr>
        <th>No</th>
        <th>Lapangan</th>
        <th>Tanggal</th>
        <th>Jam</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>
    </thead><tbody>
        <?php foreach($rows as $i=>$r): ?><tr>
            <td><?= $i+1 ?></td>
            <td><?= esc($r['nama_lapangan']) ?></td>
            <td><?= date('d M Y',strtotime($r['tanggal'])) ?></td>
            <td><?= date('H.i',strtotime($r['jam_mulai'])) ?> - <?= date('H.i',strtotime($r['jam_selesai'])) ?></td>
            <td><span class="status <?= $r['status']==='tersedia'?'green':'red' ?>"><?= esc($r['status']) ?></span></td>
            <td><?php if($r['status']==='tersedia'): ?>
                <a class="btn btn-outline btn-sm" href="<?= site_url('pengelola/jadwal?edit='.$r['id_jadwal']) ?>">Ubah</a>
                <form style="display:inline" method="post" action="
                <?= site_url('pengelola/jadwal/hapus/'.$r['id_jadwal']) ?>" onsubmit="return confirm('Hapus jadwal ini?')">
                <?= csrf_field() ?><button class="btn btn-danger btn-sm">Hapus</button>
                </form>
                <?php else: ?>—<?php endif ?></td></tr>
                    <?php endforeach ?>
    </tbody></table></div>
<?php $edit = $editJadwal ?? null; ?>
<form class="panel" method="post" action="<?= $edit ? site_url('pengelola/jadwal/update/'.$edit['id_jadwal']) : site_url('pengelola/jadwal/simpan') ?>"><?= csrf_field() ?>
<h3><?= $edit ? 'Form Ubah Jadwal' : 'Form Tambah Jadwal' ?></h3>
<div class="form-grid">
<div><label>Lapangan</label><select name="id_lapangan" required><option value="">Pilih</option><?php foreach($lapangan as $l): ?><option value="<?= esc($l['id_lapangan']) ?>" <?= old('id_lapangan', $edit['id_lapangan'] ?? '') === $l['id_lapangan'] ? 'selected' : '' ?>><?= esc($l['nama_lapangan']) ?></option><?php endforeach ?></select></div>
<div><label>Tanggal</label><input type="date" name="tanggal" <?= $edit ? '' : 'min="'.date('Y-m-d').'"' ?> value="<?= esc(old('tanggal', $edit['tanggal'] ?? '')) ?>" required></div>
<div><label>Jam Mulai</label><input type="time" name="jam_mulai" value="<?= esc(old('jam_mulai', isset($edit['jam_mulai']) ? substr($edit['jam_mulai'],0,5) : '')) ?>" required></div>
<div><label>Jam Selesai</label><input type="time" name="jam_selesai" value="<?= esc(old('jam_selesai', isset($edit['jam_selesai']) ? substr($edit['jam_selesai'],0,5) : '')) ?>" required></div>
</div>
<button class="btn btn-dark"><?= $edit ? 'Simpan Perubahan' : 'Simpan Jadwal' ?></button>
<?php if ($edit): ?><a class="btn btn-outline" href="<?= site_url('pengelola/jadwal') ?>">Batal</a><?php endif ?>
</form><?= $this->endSection() ?>
