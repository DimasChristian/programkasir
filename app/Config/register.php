<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register</title>
  <style>
    body{font-family:"Segoe UI", Arial, sans-serif;background:#7a7a7a;display:flex;align-items:center;justify-content:center;height:100vh;margin:0}
    .register-box{background:#f8f8f8;padding:30px 40px;border-radius:10px;box-shadow:0 4px 10px rgba(0,0,0,.2);width:380px;text-align:center;position:relative}
    .avatar{background:#7dd3c7;width:80px;height:80px;border-radius:50%;margin:-70px auto 20px;display:flex;align-items:center;justify-content:center}
    .avatar::before{content:"\1F464";font-size:36px;color:#fff}
    h2{color:#333;margin-bottom:25px;font-weight:bold}
    .form-group{text-align:left;margin-bottom:15px}
    .form-group label{display:block;margin-bottom:5px;color:#444;font-size:14px}
    .form-group input,.form-group select{width:100%;padding:10px;border:1px solid #ccc;border-radius:5px;font-size:14px}
    .btn{width:100%;padding:10px;border:none;border-radius:5px;color:#fff;font-weight:bold;cursor:pointer;font-size:15px}
    .btn-register{background:#7dd3c7;margin-bottom:10px}
    .btn-register:hover{background:#5fc0b3}
    .btn-cancel{background:#ddd;color:#333}
    .alert{padding:10px;border-radius:5px;margin-bottom:15px;text-align:center}
    .alert.success{background:#d4edda;color:#155724;border:1px solid #c3e6cb}
    .alert.error{background:#f8d7da;color:#721c24;border:1px solid #f5c6cb}
  </style>
</head>
<body>
  <div class="register-box">
    <div class="avatar"></div>
    <h2>Register Akun</h2>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert success"><?= session()->getFlashdata('success') ?></div>
    <?php elseif (session()->getFlashdata('error')): ?>
      <div class="alert error"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <form action="<?= base_url('register') ?>" method="post">
      <div class="form-group">
        <label for="username">Username</label>
        <input type="text" name="Username" id="username" placeholder="Masukkan Username" required>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" name="Password" id="password" placeholder="Masukkan Password" required>
      </div>

      <div class="form-group">
        <label for="namalengkap">Nama Lengkap</label>
        <input type="text" name="NamaLengkap" id="namalengkap" placeholder="Masukkan Nama Lengkap" required>
      </div>

      <div class="form-group">
        <label for="level">Level</label>
        <select name="Level" id="level" required>
          <option value="">-- Pilih Level --</option>
          <option value="Admin">Admin</option>
          <option value="Kasir">Kasir</option>
        </select>
      </div>

      <button type="submit" class="btn btn-register">Register</button>
      <button type="button" class="btn btn-cancel" onclick="window.location='<?= base_url('/') ?>'">Batal</button>

      <div style="margin-top:12px">Sudah punya akun? <a href="<?= base_url('/') ?>">Login di sini</a></div>
    </form>
  </div>
</body>
</html>
