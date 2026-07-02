<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            background-color: #f3f4f6;
        }

        header {
            background-color: #2563eb;
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            font-size: 1.5rem;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 1rem;
            font-weight: 500;
        }

        main {
            padding: 2rem;
        }

        .card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 2rem;
            max-width: 600px;
            margin: 0 auto;
            text-align: center;
        }

        .logout-btn {
            background-color: #ef4444;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        .logout-btn:hover {
            background-color: #dc2626;
        }
    </style>
</head>
<body>

<header>
    <h1>Dashboard Kasir</h1>
    <nav>
        <a href="#">Home</a>
        <a href="#">Transaksi</a>
        <a href="#">Laporan</a>
        <a href="<?= base_url('logout') ?>" class="logout-btn">Logout</a>
    </nav>
</header>

<main>
    <div class="card">
        <h2>Selamat Datang, <?= esc($nama) ?>!</h2>
        <p>Anda login sebagai <strong><?= esc($level) ?></strong>.</p>
        <p>Ini adalah halaman dashboard sederhana Program Kasir.</p>
    </div>
</main>

</body>
</html>
