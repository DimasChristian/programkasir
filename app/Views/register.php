<!DOCTYPE html> 
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Akun Kasir</title>
    <style>
    /* === GLOBAL STYLE === */
    body {
        font-family: Arial, sans-serif;
        background-color: #1f2937;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .register-container h2,
    .register-container p {
        text-align: center;
    }

    /* === CARD REGISTER === */
    .register-container {
        background-color: #111827;
        padding: 30px 40px;
        border-radius: 12px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.35);
        width: 100%;
        max-width: 420px;
        box-sizing: border-box;
    }

    /* === TEKS JUDUL DAN DESKRIPSI === */
    .register-container h2 {
        color: #f9fafb;
        font-size: 1.6em;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .register-container p {
        color: #d1d5db;
        font-size: 0.95em;
        margin-bottom: 25px;
    }

    /* === INPUT FORM === */
    .input-group {
        margin-bottom: 18px;
    }

    .input-group label {
        display: block;
        margin-bottom: 6px;
        color: #f3f4f6;
        font-weight: bold;
    }

    .input-group input,
    .input-group select {
        width: 100%;
        padding: 10px;
        border: 1px solid #1e2836;
        background-color: #172938;
        color: #ffffff;
        border-radius: 6px;
        box-sizing: border-box;
        transition: all 0.2s ease;
    }

    .input-group input:focus,
    .input-group select:focus {
        border-color: #10b981;
        outline: none;
        box-shadow: 0 0 8px rgba(16, 185, 129, 0.5);
    }

    /* === BUTTON GROUP === */
    .button-group {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        margin-top: 25px;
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
    .btn-daftar {
        background-color: #10b981;
    }

    .btn-daftar:hover {
        background-color: #059669;
        transform: scale(1.03);
    }

    .btn-batal {
        background-color: #dc2626;
    }

    .btn-batal:hover {
        background-color: #b91c1c;
        transform: scale(1.03);
    }
    </style>
</head>
<body>
    <div class="register-container">
        <form action="<?= base_url('register/proses') ?>" method="post">
            <h2>Registrasi Akun</h2>
            <p>Silakan isi data di bawah untuk membuat akun baru</p>

            <div class="input-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" placeholder="Masukkan nama lengkap Anda" required>
            </div>

            <div class="input-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username" required>
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            </div>

            <div class="input-group">
                <label for="level">Level</label>
                <select id="level" name="level" required>
                    <option value="">-- Pilih Level --</option>
                    <option value="kasir">Kasir</option>
                </select>
            </div>

            <div class="input-group">
                <label for="shift_kerja">Shift Kerja</label>
                <select id="shift_kerja" name="shift_kerja" required>
                    <option value="">-- Pilih Shift --</option>
                    <option value="Pagi">Pagi (06:00–18:00)</option>
                    <option value="Malam">Malam (18:00–06:00)</option>
                </select>
            </div>


            <div class="button-group">
                <button type="submit" class="btn btn-daftar">Daftar</button>
                <button type="button" class="btn btn-batal" onclick="window.location.href='<?= base_url('login') ?>'">Batal</button>
            </div>
        </form>
    </div>
</body>
</html>
