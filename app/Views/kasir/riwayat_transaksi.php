<?= $this->extend('layout/kasir_layout') ?>
<?= $this->section('content') ?>

<div class="p-6 text-gray-100">
    <h1 class="text-2xl font-bold mb-4">📜 Riwayat Transaksi</h1>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="bg-green-600 text-white px-4 py-2 rounded mb-4">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-gray-200 border border-gray-700">
            <thead class="bg-gray-700 text-gray-100 uppercase">
                <tr>
                    <th class="px-3 py-2 text-left">ID Transaksi</th>
                    <th class="px-3 py-2 text-left">Tanggal</th>
                    <th class="px-3 py-2 text-left">Total Harga</th>
                    <th class="px-3 py-2 text-left">Kasir</th>
                    <th class="px-3 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transaksi)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-gray-400">Belum ada transaksi</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($transaksi as $t): ?>
                        <tr class="border-t border-gray-700 hover:bg-gray-800">
                            <td class="px-3 py-2"><?= esc($t['id_transaksi']) ?></td>
                            <td class="px-3 py-2"><?= esc($t['tanggal']) ?></td>
                            <td class="px-3 py-2">Rp <?= number_format($t['total_harga'], 0, ',', '.') ?></td>
                            <td class="px-3 py-2"><?= esc($t['nama_kasir']) ?></td>
                            <td class="px-3 py-2 text-center">
                                <a href="<?= base_url('kasir/riwayat/detail/' . $t['id_transaksi']) ?>"
                                   class="bg-blue-600 hover:bg-blue-700 px-3 py-1 rounded text-white text-sm">
                                    🔍 Detail
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
