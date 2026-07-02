<?= $this->extend('layout/kasir_layout') ?>
<?= $this->section('content') ?>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-gray-800 p-5 rounded-lg shadow-md">
        <h2 class="text-gray-400 text-sm">Transaksi Hari Ini</h2>
        <p class="text-3xl font-bold text-green-400 mt-2">
            <?= $totalTransaksi ?>
        </p>
    </div>

    <div class="bg-gray-800 p-5 rounded-lg shadow-md">
        <h2 class="text-gray-400 text-sm">Total Pendapatan</h2>
        <p class="text-3xl font-bold text-yellow-400 mt-2">
            Rp <?= number_format($totalPendapatan, 0, ',', '.') ?>
        </p>
    </div>

    <div class="bg-gray-800 p-5 rounded-lg shadow-md">
        <h2 class="text-gray-400 text-sm">Produk Terlaris</h2>
        <p class="text-3xl font-bold text-blue-400 mt-2">
            <?= esc($produkTerlaris) ?>
        </p>
    </div>
</div>

<div class="mt-8 bg-gray-800 p-6 rounded-lg shadow-md">
    <h2 class="text-xl font-semibold mb-4">Aktivitas Terbaru</h2>

    <?php if (!empty($aktivitas)): ?>
        <ul class="space-y-2 text-gray-300 text-sm">
            <?php foreach ($aktivitas as $a): ?>
                <li>
                    💳 Transaksi #<?= $a['id_transaksi'] ?> 
                    - Rp <?= number_format($a['total_harga'], 0, ',', '.') ?> 
                    - <span class="text-gray-400"><?= date('d/m/Y H:i', strtotime($a['tanggal'])) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p class="text-gray-400 italic">Belum ada aktivitas hari ini.</p>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
