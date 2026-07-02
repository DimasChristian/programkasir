<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Member Login</title>
  <style>
    /* CSS persis seperti yang kamu minta (inline) */
    body { font-family: "Segoe UI", Arial, sans-serif; background:#7a7a7a; display:flex; align-items:center; justify-content:center; height:100vh; margin:0;}
    .login-box{background:#f8f8f8;padding:30px 40px;border-radius:10px;box-shadow:0 4px 10px rgba(0,0,0,.2);width:320px;text-align:center;}
    .avatar{background:#7dd3c7;width:80px;height:80px;border-radius:50%;margin:-70px auto 20px;display:flex;align-items:center;justify-content:center;}
    .avatar::before{content:"\1F464";font-size:36px;color:#fff}
    h2{color:#555;margin-bottom:25px}
    .input-box{margin-bottom:15px;text-align:left}
    .input-box input{width:100%;padding:10px;border:1px solid #ccc;border-radius:5px;font-size:14px}
    .btn{background:#7dd3c7;border:none;color:#fff;padding:10px;width:100%;border-radius:5px;cursor:pointer;font-weight:700}
    .btn:hover{background:#5fc0b3}
    .options{display:flex;justify-content:space-between;font-size:13px;color:#666;margin-top:10px}
    .signup{font-size:13px;margin-top:20px;color:#444}
    .alert{background:#d1fae5;color:#065f46;border:1px solid #10b981;padding:10px;border-radius:5px;margin-bottom:15px}
    .alert.error{background:#fee2e2;color:#991b1b;border:1px solid #ef4444}
  </style>
</head>
<body>
  <div class="login-box">
    <div class="avatar"></div>
    <h2>Member Login</h2>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert"><?= session()->getFlashdata('success') ?></div>
    <?php elseif (session()->getFlashdata('error')): ?>
      <div class="alert error"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <form action="<?= base_url('login') ?>" method="post">
      <div class="input-box">
        <input type="text" name="Username" placeholder="Username" value="<?= $_COOKIE['remember_username'] ?? '' ?>" required>
      </div>
      <div class="input-box">
        <input type="password" name="Password" placeholder="Password" required>
      </div>

      <div class="options">
        <label><input type="checkbox" name="remember" <?= isset($_COOKIE['remember_username']) ? 'checked' : '' ?>> Remember me</label>
        <a href="#">Forgot Password?</a>
      </div>

      <button type="submit" class="btn">Sign in</button>

      <div class="signup">Don’t have an account? <a href="<?= base_url('register') ?>">Sign up here!</a></div>
    </form>
  </div>
</body>
</html>
