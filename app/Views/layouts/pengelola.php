<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title') ?> - GOR Podosugih</title>
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body { margin: 0; background: #f5f5f5; color: #222; }
        .wrapper { display: flex; min-height: 100vh; }

        .sidebar {
            width: 240px; background: #6e645e; color: #fff;
            display: flex; flex-direction: column; flex-shrink: 0;
        }
        .brand {
            display: flex; align-items: center; gap: 12px;
            padding: 20px 18px;
        }
        .brand-logo {
            width: 44px; height: 44px; background: #d9d9d9; color: #333;
            border: 1px dashed #888; font-size: 10px; font-weight: bold;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .brand-name { font-size: 15px; font-weight: bold; line-height: 1.25; }

        .nav { display: flex; flex-direction: column; margin-top: 8px; flex: 1; }
        .nav a {
            color: #f3f1ef; text-decoration: none; padding: 12px 20px;
            font-size: 14px; transition: background 0.15s;
        }
        .nav a:hover, .nav a.active { background: #524944; font-weight: bold; }

        .sidebar-footer {
            border-top: 1px solid rgba(255,255,255,0.3);
            padding: 16px 20px;
        }
        .sidebar-user { font-size: 14px; margin-bottom: 10px; word-break: break-word; }
        .btn-logout {
            background: #e2e0de; color: #222; border: none; border-radius: 5px;
            padding: 6px 14px; font-size: 13px; font-weight: bold; cursor: pointer;
        }
        .btn-logout:hover { background: #fff; }

        .content { flex: 1; padding: 28px 32px; background: #f8f8f7; overflow-x: auto; }
        h1 { font-size: 24px; margin: 0 0 20px; color: #1f1f1f; }
        h2 { font-size: 16px; margin: 0 0 12px; color: #222; }

        .alert {
            padding: 10px 14px; border-radius: 6px; font-size: 13px; margin-bottom: 18px;
        }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #b8dfca; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f1b7bc; }
        .alert ul { margin: 0; padding-left: 18px; }

        .panel {
            background: #fff; border: 1px solid #bcbcbc; border-radius: 8px;
            padding: 18px 20px; margin-bottom: 22px;
        }
        .table-wrap { overflow-x: auto; }
        table {
            width: 100%; border-collapse: collapse; background: #fff;
            border: 1px solid #bdbdbd; font-size: 14px;
        }
        th, td {
            padding: 11px 12px; border-bottom: 1px solid #d4d4d4;
            text-align: left; vertical-align: middle;
        }
        th { background: #f0efed; font-weight: bold; color: #333; }
        tr:last-child td { border-bottom: none; }

        .badge {
            display: inline-block; padding: 4px 10px; border-radius: 12px;
            font-size: 12px; font-weight: bold;
        }
        .badge-tersedia { background: #b9f6b4; color: #195e1a; }
        .badge-dibooking { background: #f7a8a8; color: #781c1c; }

        .btn {
            display: inline-block; padding: 6px 12px; border-radius: 6px;
            border: 1px solid #999; background: #fff; color: #222;
            font-size: 13px; text-decoration: none; cursor: pointer;
        }
        .btn:hover { background: #eee; }
        .btn-primary {
            background: #5a524d; color: #fff; border-color: #5a524d; font-weight: bold;
        }
        .btn-primary:hover { background: #463f3b; }
        .btn-danger { border-color: #d96666; color: #a81c1c; background: #fff; }
        .btn-danger:hover { background: #fdecec; }
        .btn:disabled {
            background: #e5e5e5; color: #999; border-color: #ccc; cursor: not-allowed;
        }

        .form-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 14px; margin-bottom: 14px;
        }
        .form-group label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 6px; }
        .form-group input, .form-group select {
            width: 100%; padding: 9px 10px; border: 1px solid #aaa;
            border-radius: 6px; font-size: 14px; background: #fff;
        }
        .form-actions { display: flex; gap: 10px; justify-content: flex-end; align-items: center; }

        .cards {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px; margin-bottom: 24px;
        }
        .stat-card {
            background: #fff; border: 1px solid #bcbcbc; border-radius: 8px;
            padding: 16px 18px;
        }
        .stat-label { font-size: 13px; color: #444; margin-bottom: 8px; }
        .stat-value { font-size: 26px; font-weight: bold; color: #111; }

        .section-head {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 10px;
        }
        .section-head a { font-size: 13px; color: #333; text-decoration: underline; }
        .filter-bar { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; margin-bottom: 16px; }
        .filter-bar select, .filter-bar input {
            padding: 8px 10px; border: 1px solid #aaa; border-radius: 6px;
            font-size: 14px; background: #fff;
        }
        .aksi-group { display: flex; gap: 6px; align-items: center; flex-wrap: wrap; }
        .inline-form { display: inline; margin: 0; }
        .muted { color: #666; font-size: 13px; }
    </style>
</head>
<body>
    <?php $activeMenu = $activeMenu ?? ''; ?>
    <div class="wrapper">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-logo">LOGO</div>
                <div class="brand-name">GOR<br>Podosugih</div>
            </div>

            <nav class="nav">
                <a href="<?= site_url('pengelola/dashboard') ?>" class="<?= $activeMenu === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
                <a href="<?= site_url('pengelola/lapangan') ?>" class="<?= $activeMenu === 'lapangan' ? 'active' : '' ?>">Data Lapangan</a>
                <a href="<?= site_url('pengelola/jadwal') ?>" class="<?= $activeMenu === 'jadwal' ? 'active' : '' ?>">Kelola Jadwal</a>
                <a href="<?= site_url('pengelola/pemesanan') ?>" class="<?= $activeMenu === 'pemesanan' ? 'active' : '' ?>">Data Pemesanan</a>
                <a href="<?= site_url('pengelola/validasi') ?>" class="<?= $activeMenu === 'validasi' ? 'active' : '' ?>">Validasi Pembayaran</a>
                <a href="<?= site_url('pengelola/laporan') ?>" class="<?= $activeMenu === 'laporan' ? 'active' : '' ?>">Laporan Transaksi</a>
            </nav>

            <div class="sidebar-footer">
                <div class="sidebar-user"><?= esc((string) session('nama')) ?></div>
                <form method="post" action="<?= site_url('logout') ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            </div>
        </aside>

        <main class="content">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>

            <?php $errors = session()->getFlashdata('errors'); ?>
            <?php if (! empty($errors)): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($errors as $err): ?>
                            <li><?= esc($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </main>
    </div>
</body>
</html>