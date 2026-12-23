<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Lapangan - GOR Podosugih</title>
</head>
<body>
    <h1>Daftar Lapangan GOR Podosugih</h1>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Lapangan</th>
                <th>Harga / Jam</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lapangan as $i => $row): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= esc($row['nama_lapangan']) ?></td>
                    <td>Rp <?= number_format($row['harga_per_jam'], 0, ',', '.') ?></td>
                    <td><?= esc($row['status']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>