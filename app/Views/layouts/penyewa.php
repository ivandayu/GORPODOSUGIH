<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title') ?> - GOR Podosugih</title>
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body { margin: 0; background: #f8f8f7; color: #222; }

        .topbar {
            background: #fff; border-bottom: 1px solid #d5d5d5;
            padding: 12px 28px; display: flex; align-items: center;
            justify-content: space-between; gap: 16px; flex-wrap: wrap;
        }
        .brand { display: flex; align-items: center; gap: 12px; text-decoration: none; color: #222; }
        .brand-logo {
            width: 38px; height: 38px; background: #e0e0e0; border: 1px dashed #888;
            display: flex; align-items: center; justify-content: center;
            font-size: 9px; font-weight: bold; color: #333; flex-shrink: 0;
        }
        .brand-name { font-size: 16px; font-weight: bold; }

        .nav { display: flex; align-items: center; gap: 24px; flex-wrap: wrap; }
        .nav a {
            text-decoration: none; color: #333; font-size: 14px;
            padding-bottom: 2px; border-bottom: 2px solid transparent;
        }
        .nav a:hover, .nav a.active { color: #111; font-weight: bold; border-bottom-color: #222; }

        .user-area { display: flex; align-items: center; gap: 14px; }
        .user-name { font-size: 14px; color: #444; }
        .btn-logout {
            background: #fff; color: #222; border: 1px solid #888;
            border-radius: 6px; padding: 6px 14px; font-size: 13px;
            font-weight: bold; cursor: pointer;
        }
        .btn-logout:hover { background: #eee; }

        .container { max-width: 1080px; margin: 0 auto; padding: 28px 24px 48px; }
        h1 { font-size: 26px; margin: 0 0 20px; color: #1f1f1f; }
        h2 { font-size: 17px; margin: 0 0 12px; color: #222; }

        .alert {
            padding: 11px 14px; border-radius: 6px; font-size: 13px; margin-bottom: 18px;
        }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #b8dfca; }
        .alert-error { background: #f2a2a2; color: #5c1919; border: 1px solid #df8888; }
        .alert ul { margin: 0; padding-left: 18px; }

        .card {
            background: #fff; border: 1px solid #bcbcbc; border-radius: 8px;
            padding: 18px 20px; margin-bottom: 20px;
        }
        .btn {
            display: inline-block; padding: 7px 14px; border-radius: 6px;
            border: 1px solid #888; background: #fff; color: #222;
            font-size: 13px; text-decoration: none; cursor: pointer;
        }
        .btn:hover { background: #eee; }
        .btn-primary {
            background: #5a524d; color: #fff; border-color: #5a524d; font-weight: bold;
        }
        .btn-primary:hover { background: #463f3b; }
        .btn-primary:disabled {
            background: #b8b3af; border-color: #b8b3af; color: #f5f5f5; cursor: not-allowed;
        }

        .badge {
            display: inline-block; padding: 4px 11px; border-radius: 12px;
            font-size: 12px; font-weight: bold; white-space: nowrap;
        }
        .badge-tersedia { background: #b9f6b4; color: #195e1a; }
        .badge-dibooking { background: #f7a8a8; color: #781c1c; }
        .badge-bayar { background: #e2e3e5; color: #41464b; }
        .badge-validasi { background: #fff3a8; color: #664d03; }
        .badge-ditolak { background: #f8b4b4; color: #7f1d1d; }
        .badge-konfirmasi { background: #b9f6b4; color: #195e1a; }
        .badge-batal { background: #cfd4d1; color: #374151; }

        .table-wrap { overflow-x: auto; }
        table {
            width: 100%; border-collapse: collapse; background: #fff;
            border: 1px solid #bdbdbd; font-size: 14px;
        }
        th, td {
            padding: 12px 14px; border-bottom: 1px solid #d4d4d4;
            text-align: left; vertical-align: middle;
        }
        th { background: #f0efed; font-weight: bold; color: #333; }
        tr:last-child td { border-bottom: none; }
        .muted { color: #666; font-size: 13px; }
    </style>
</head>
<body>
    <?php $activeMenu = $activeMenu ?? ''; ?>
    <header class="topbar">
        <a href="<?= site_url('penyewa/jadwal') ?>" class="brand">
            <div class="brand-logo">LOGO</div>
            <div class="brand-name">GOR Podosugih</div>
        </a>

        <nav class="nav">
            <a href="<?= site_url('penyewa/jadwal') ?>" class="<?= $activeMenu === 'jadwal' ? 'active' : '' ?>">Jadwal</a>
            <a href="<?= site_url('penyewa/riwayat') ?>" class="<?= $activeMenu === 'riwayat' ? 'active' : '' ?>">Riwayat Pemesanan</a>
        </nav>

        <div class="user-area">
            <span class="user-name"><?= esc((string) session('nama')) ?></span>
            <form method="post" action="<?= site_url('logout') ?>" style="margin: 0;">
                <?= csrf_field() ?>
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </header>

    <main class="container">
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
</body>
</html>