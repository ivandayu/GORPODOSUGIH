<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - GOR Podosugih</title>
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body {
            margin: 0; min-height: 100vh; display: flex;
            align-items: center; justify-content: center;
            background: #f5f5f5; padding: 16px;
        }
        .card {
            width: 100%; max-width: 380px; background: #fff;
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
        .alert {
            padding: 10px 12px; border-radius: 6px; font-size: 13px; margin-bottom: 16px;
        }
        .alert-error { background: #f2a2a2; color: #5c1919; }
        .alert-success { background: #d4edda; color: #155724; }
        label { display: block; font-size: 14px; color: #222; margin-bottom: 6px; }
        input {
            width: 100%; padding: 11px 12px; border: none; border-radius: 6px;
            background: #d9d9d9; font-size: 14px; margin-bottom: 14px;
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
        <h1>Masuk</h1>
        <p class="subtitle">GOR PODOSUGIH</p>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= site_url('login') ?>">
            <?= csrf_field() ?>

            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Masukkan Username"
                   value="<?= esc((string) old('username')) ?>" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan Password" required>

            <button type="submit">Masuk</button>
        </form>

        <div class="footer">
            Belum punya akun? <a href="<?= site_url('register') ?>">Daftar</a>
        </div>
    </div>
</body>
</html>