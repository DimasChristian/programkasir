<?= $this->extend('layout/admin_layout') ?>
<?= $this->section('content') ?>

<h1 class="text-3xl font-bold mb-6 text-white">💰 Profit per Produk</h1>

<?php
$totalModal = 0;
$totalPenjualan = 0;
$totalProfit = 0;

foreach ($profit as $p) {
    $totalModal     += $p['total_modal'];
    $totalPenjualan += $p['total_penjualan'];
    $totalProfit    += $p['profit'];
}
?>

<!-- ================= TABLE ================= -->
<div class="overflow-x-auto bg-gray-800 rounded shadow mb-6">

<table class="min-w-full text-sm text-white">
    <thead class="bg-gray-700 text-center">
        <tr>
            <th class="p-3">No</th>
            <th class="p-3">Kode Produk</th>
            <th class="p-3">Nama Produk</th>
            <th class="p-3">Total Restock</th>
            <th class="p-3">Total Modal</th>
            <th class="p-3">Terjual</th>
            <th class="p-3">Total Penjualan</th>
            <th class="p-3">Profit</th>
        </tr>
    </thead>

    <tbody class="text-center">
        <?php if (empty($profit)): ?>
            <tr>
                <td colspan="8" class="p-4">Data belum tersedia</td>
            </tr>
        <?php else: ?>
            <?php $no = 1; foreach ($profit as $p): ?>
            <tr class="border-b border-gray-700">
                <td class="p-3"><?= $no++ ?></td>
                <td class="p-3"><?= esc($p['kode_produk']) ?></td>
                <td class="p-3 text-left"><?= esc($p['nama_produk']) ?></td>
                <td class="p-3"><?= $p['total_qty_restock'] ?></td>
                <td class="p-3">
                    Rp <?= number_format($p['total_modal'], 0, ',', '.') ?>
                </td>
                <td class="p-3"><?= $p['total_terjual'] ?></td>
                <td class="p-3">
                    Rp <?= number_format($p['total_penjualan'], 0, ',', '.') ?>
                </td>
                <td class="p-3 font-bold <?= $p['profit'] < 0 ? 'text-red-500' : 'text-green-500' ?>">
                    Rp <?= number_format($p['profit'], 0, ',', '.') ?>
                </td>
            </tr>
            <?php endforeach ?>
        <?php endif ?>
    </tbody>
</table>

</div>

<!-- ================= TOTAL SUMMARY ================= -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">

    <div class="bg-gray-800 p-4 rounded shadow">
        <p class="text-gray-400 text-sm">Total Modal</p>
        <p class="text-xl font-bold text-white">
            Rp <?= number_format($totalModal, 0, ',', '.') ?>
        </p>
    </div>

    <div class="bg-gray-800 p-4 rounded shadow">
        <p class="text-gray-400 text-sm">Total Penjualan</p>
        <p class="text-xl font-bold text-white">
            Rp <?= number_format($totalPenjualan, 0, ',', '.') ?>
        </p>
    </div>

    <div class="bg-gray-800 p-4 rounded shadow">
        <p class="text-gray-400 text-sm">Total Profit</p>
        <p class="text-xl font-bold <?= $totalProfit < 0 ? 'text-red-500' : 'text-green-500' ?>">
            Rp <?= number_format($totalProfit, 0, ',', '.') ?>
        </p>
    </div>

</div>

<?= $this->endSection() ?>
