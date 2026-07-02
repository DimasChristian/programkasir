<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Dashboard Kasir' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-gray-100 flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-gray-800 p-5 flex flex-col justify-between">
        <div>
            <h2 class="text-2xl font-bold mb-8 text-green-400 text-center">Kasir Panel</h2>
            <nav class="space-y-2">
                <a href="<?= base_url('kasir/dashboard') ?>" class="block px-4 py-2 rounded hover:bg-green-600 transition">🏠 Dashboard</a>
                <a href="<?= base_url('kasir/transaksi') ?>" class="block px-4 py-2 rounded hover:bg-green-600 transition">💰 Transaksi</a>
                <a href="<?= base_url('kasir/riwayat') ?>" class="block px-4 py-2 rounded hover:bg-green-600 transition">🧾 Riwayat</a>
                <a href="<?= base_url('kasir/profil') ?>" class="block px-4 py-2 rounded hover:bg-green-600 transition">👤 Profil</a>
            </nav>
        <a href="<?= base_url('logout') ?>" class="block bg-red-600 text-center mt-8 py-2 rounded hover:bg-red-700">Logout</a>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8 bg-gray-900">

        <?= $this->renderSection('content') ?>
    </main>
</body>
</html>
