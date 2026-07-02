<!DOCTYPE html> 
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Kasir</title>
    <style>
    /* === GLOBAL STYLE === */
    
    .alert-box {
        background-color: #b91c1c;     /* merah gelap */
        color: #ffffff;
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 15px;
        font-weight: bold;
        font-size: 0.9em;
        text-align: center;
        box-shadow: 0 0 8px rgba(185, 28, 28, 0.7);
    }

    body {
        font-family: Arial, sans-serif;
        background-color: #1f2937; /* abu gelap lembut */
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .login-container h2,
    .login-container p {
        text-align: center;
    }

    /* === CARD LOGIN === */
    .login-container {
        background-color: #111827; /* panel utama */
        padding: 30px 40px;
        border-radius: 12px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.35);
        width: 100%;
        max-width: 400px;
        box-sizing: border-box;
    }

    /* === PERBAIKAN WARNA TEKS JUDUL DAN DESKRIPSI === */
    .login-container h2 {
        color: #f9fafb; /* putih terang */
        font-size: 1.6em;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .login-container p {
        color: #d1d5db; /* abu terang */
        font-size: 0.95em;
        margin-bottom: 25px;
    }

    /* === INPUT FORM === */
    .input-group {
        margin-bottom: 20px;
    }

    .input-group label {
        display: block;
        margin-bottom: 5px;
        color: #f3f4f6; /* putih lembut */
        font-weight: bold;
    }

    .input-group input {
        width: 100%;
        padding: 10px;
        border: 1px solid #1e2836;
        background-color: #172938;
        color: #ffffff;
        border-radius: 6px;
        box-sizing: border-box;
        transition: all 0.2s ease;
    }

    .input-group input:focus {
        border-color: #10b981; /* hijau dari Admin Panel */
        outline: none;
        box-shadow: 0 0 8px rgba(16, 185, 129, 0.5);
    }

    /* === BUTTON GROUP === */
    .button-group {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        margin-top: 20px;
    }

    .btn {
        padding: 10px 15px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        font-weight: bold;
        flex-grow: 1;
        transition: all 0.25s ease;
        color: #ffffff;
    }

    /* === BUTTON COLORS === */
    .btn-masuk {
        background-color: #10b981; /* hijau khas Admin Panel */
    }

    .btn-masuk:hover {
        background-color: #059669;
        transform: scale(1.03);
    }

    .btn-register {
        background-color: #3b82f6; /* biru cerah baru */
    }

    .btn-register:hover {
        background-color: #2563eb; /* biru lebih tua saat hover */
        transform: scale(1.03);
    }

    .btn-batal {
        background-color: #dc2626; /* merah (jika dipakai) */
    }

    .btn-batal:hover {
        background-color: #b91c1c;
        transform: scale(1.03);
    }
    </style>
</head>
<body>
    <div class="login-container">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert-box">
                <?= session()->getFlashdata('error'); ?>
            </div>
        <?php endif; ?>
            <form action="<?= base_url('login/proses') ?>" method="post">
                <h2>Program E-Kasir</h2>
                <p>Silakan masuk untuk melanjutkan</p>
                <div class="input-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Masukkan username Anda" required>
                </div>
                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan password Anda" required>
                </div>
                <div class="button-group">
                    <button type="submit" class="btn btn-masuk">Masuk</button>
                    <button type="button" class="btn btn-register" onclick="window.location.href='register'">Register</button>
                </div>
            </form>
        </div>
    </body>
</html>
