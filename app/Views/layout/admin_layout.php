<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Sistem Kasir' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-900 text-white flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-gray-800 min-h-screen p-5">
        <h2 class="text-2xl font-bold mb-8 text-green-400 text-center">Admin Panel</h1>
        <nav class="space-y-2">
            <a href="<?= base_url('admin/dashboard') ?>" class="block hover:bg-gray-700 p-2 rounded">🏠 Dashboard</a>
            <a href="<?= base_url('admin/kasir') ?>" class="block hover:bg-gray-700 p-2 rounded">👥 Data Kasir</a>
            <a href="<?= base_url('admin/jenis') ?>" class="block hover:bg-gray-700 p-2 rounded">🏷️ Jenis Produk</a>
            <a href="<?= base_url('admin/restock') ?>" class="block hover:bg-gray-700 p-2 rounded">🚛 Restock (Supplier)</a>
            <a href="<?= base_url('admin/produk') ?>" class="block hover:bg-gray-700 p-2 rounded">📦 Data Produk</a>
            <a href="<?= base_url('admin/profit') ?>" class="block hover:bg-gray-700 p-2 rounded">💰 Profit Produk</a>
            <a href="<?= base_url('admin/laporan') ?>" class="block hover:bg-gray-700 p-2 rounded">📊 Laporan Keuangan</a>
        </nav>
        <a href="<?= base_url('logout') ?>" class="block bg-red-600 text-center mt-8 py-2 rounded hover:bg-red-700">Logout</a>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8">
        <?= $this->renderSection('content') ?>
    </main>
</body>
</html>
