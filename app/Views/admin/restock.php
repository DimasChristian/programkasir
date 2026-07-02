<?= $this->extend('layout/admin_layout') ?>
<?= $this->section('content') ?>

<h1 class="text-3xl font-bold mb-6 text-white">📦 Riwayat Restock Produk</h1>

<a href="<?= base_url('admin/restock/tambah') ?>"
   class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded mb-4 inline-block">
   + Tambah Restock Produk
</a>

<div class="overflow-x-auto bg-gray-800 rounded shadow">

<table class="min-w-full text-sm text-white">
    <thead class="bg-gray-700 text-center">
        <tr>
            <th class="p-3">Tanggal</th>
            <th class="p-3">Kode Produk</th>
            <th class="p-3">Nama Produk</th>
            <th class="p-3">Nama Supplier</th>
            <th class="p-3">Harga Beli / pcs</th>
            <th class="p-3">Qty Dibeli</th>
            <th class="p-3">Total Pembelian</th>
        </tr>
    </thead>

    <tbody class="text-center">
        <?php if (empty($restock)): ?>
            <tr>
                <td colspan="7" class="p-4">Belum ada data restock</td>
            </tr>
        <?php else: ?>
            <?php foreach ($restock as $r): ?>
            <tr class="border-b border-gray-700">
                <td class="p-3"><?= date('d-m-Y', strtotime($r['tanggal_masuk'])) ?></td>
                <td class="p-3"><?= esc($r['kode_produk']) ?></td>
                <td class="p-3"><?= esc($r['nama_produk']) ?></td>
                <td class="p-3"><?= esc($r['nama_supplier']) ?></td>
                <td class="p-3">
                    Rp <?= number_format($r['harga_beli'], 0, ',', '.') ?>
                </td>
                <td class="p-3"><?= $r['qty'] ?></td>
                <td class="p-3 font-bold text-white-400">
                    Rp <?= number_format($r['qty'] * $r['harga_beli'], 0, ',', '.') ?>
                </td>
            </tr>
            <?php endforeach ?>
        <?php endif ?>
    </tbody>
</table>

</div>

    <!-- ================= PAGINATION ================= -->
    <div class="mt-4 flex justify-center">
        <?= $pager->links('default', 'tailwind') ?>
    </div>

<!-- ================= TOTAL PENGELUARAN ================= -->
<div class="mt-6 flex justify-end">
    <div class="bg-gray-800 px-6 py-4 rounded shadow border border-gray-700 text-right">
        <p class="text-gray-400 text-sm">Total Pengeluaran </p>
        <p class="text-2xl font-bold text-yellow-400">
            Rp <?= number_format($totalPengeluaran, 0, ',', '.') ?>
        </p>
    </div>
</div>

<?= $this->endSection() ?>
