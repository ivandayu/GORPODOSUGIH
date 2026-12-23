<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - GOR Podosugih</title>
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body {
            margin: 0; min-height: 100vh; display: flex;
            align-items: center; justify-content: center;
            background: #f5f5f5; padding: 16px;
        }
        .card {
            width: 100%; max-width: 400px; background: #fff;
            border-radius: 10px; padding: 32px 28px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }
        .logo {
            width: 68px; height: 68px; margin: 0 auto 12px;
            background: #e0e0e0; border: 1px dashed #999;
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: bold; color: #333;
        }
        h1 { text-align: center; font-size: 18px; margin: 0 0 4px; color: #222; }
        .subtitle { text-align: center; font-size: 13px; color: #555; margin: 0 0 20px; }
        .alert-error {
            padding: 10px 12px; border-radius: 6px; font-size: 13px;
            margin-bottom: 16px; background: #f2a2a2; color: #5c1919;
        }
        .alert-error ul { margin: 0; padding-left: 18px; }
        label { display: block; font-size: 14px; color: #222; margin-bottom: 6px; }
        input {
            width: 100%; padding: 11px 12px; border: none; border-radius: 6px;
            background: #d9d9d9; font-size: 14px; margin-bottom: 12px;
        }
        button {
            width: 100%; padding: 11px; border: none; border-radius: 6px;
            background: #5a524d; color: #fff; font-size: 14px; font-weight: bold;
            cursor: pointer; margin-top: 6px;
        }
        button:hover { background: #463f3b; }
        .footer { text-align: center; font-size: 13px; margin-top: 16px; color: #333; }
        .footer a { color: #222; font-weight: bold; text-decoration: underline; }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo">LOGO</div>
        <h1>Daftar</h1>
        <p class="subtitle">GOR PODOSUGIH</p>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <?php $errors = session()->getFlashdata('errors'); ?>
        <?php if (! empty($errors)): ?>
            <div class="alert-error">
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= esc($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= site_url('register') ?>">
            <?= csrf_field() ?>

            <label for="nama_lengkap">Nama Lengkap</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" placeholder="Masukkan Nama Lengkap"
                   value="<?= esc((string) old('nama_lengkap')) ?>" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Masukkan Email"
                   value="<?= esc((string) old('email')) ?>" required>

            <label for="no_telepon">No. Telepon</label>
            <input type="text" id="no_telepon" name="no_telepon" placeholder="Masukkan Nomor Telepon"
                   value="<?= esc((string) old('no_telepon')) ?>" required>

            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Masukkan Username"
                   value="<?= esc((string) old('username')) ?>" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan Password" required>

            <label for="konfirmasi_password">Konfirmasi Password</label>
            <input type="password" id="konfirmasi_password" name="konfirmasi_password" placeholder="Ulangi Password" required>

            <button type="submit">Daftar</button>
        </form>

        <div class="footer">
            Sudah punya akun? <a href="<?= site_url('login') ?>">Masuk</a>
        </div>
    </div>
</body>
</html>