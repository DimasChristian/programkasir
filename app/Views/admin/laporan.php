<?= $this->extend('layout/admin_layout') ?>
<?= $this->section('content') ?>

<h1 class="text-2xl font-bold mb-4 text-white-400">📊 Laporan Keuangan</h1>

<!-- Filter Periode -->
<div class="mb-6">
    <form method="get" id="filterForm" class="flex items-center space-x-2">
        <label for="filter" class="font-semibold">Periode:</label>
        <select name="filter" id="filter" class="text-black p-2 rounded"
                onchange="document.getElementById('filterForm').submit()">
            <option value="hari"   <?= ($filter === 'hari') ? 'selected' : '' ?>>Hari Ini</option>
            <option value="minggu" <?= ($filter === 'minggu') ? 'selected' : '' ?>>Minggu Ini</option>
            <option value="bulan"  <?= ($filter === 'bulan') ? 'selected' : '' ?>>Bulan Ini</option>
        </select>
    </form>
</div>

<!-- =======================
     DAFTAR TRANSAKSI (DETAIL)
======================= -->
<div class="mt-4 mb-10 bg-gray-800 p-4 rounded-lg shadow-lg">

    <h2 class="text-lg font-bold text-indigo-400 mb-3">🧾 Daftar Transaksi</h2>

    <table class="min-w-full text-sm text-gray-200 border border-gray-700">
        <thead class="bg-gray-700 text-gray-100 uppercase text-xs">
            <tr>
                <th class="px-4 py-2">#</th>
                <th class="px-4 py-2">Tanggal</th>
                <th class="px-4 py-2">Kasir</th>
                <th class="px-4 py-2">Metode</th>
                <th class="px-4 py-2 text-right">Total Harga</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($transaksi)): ?>
                <?php foreach ($transaksi as $i => $t): ?>
                    <tr class="border-b border-gray-700">
                        <td class="px-4 py-2 text-center"><?= $i + 1 ?></td>
                        <td class="px-4 py-2 text-center"><?= date('d M Y H:i', strtotime($t['tanggal'])) ?></td>
                        <td class="px-4 py-2 text-center"><?= esc($t['nama_lengkap'] ?? ($t['kasir'] ?? '-')) ?></td>
                        <td class="px-4 py-2 text-center"><?= esc($t['metode_pembayaran'] ?? '-') ?></td>
                        <td class="px-4 py-2 text-right">Rp <?= number_format($t['total_harga'], 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center py-4 text-gray-400">Tidak ada transaksi untuk periode ini.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="mt-4 text-center">
        <?= $pager->links('laporan', 'tailwind') ?>
    </div>
</div>

<!-- =======================
      REKAP SHIFT
======================= -->
<div class="mt-14 mb-10 bg-gray-800 p-4 rounded-lg shadow-lg">

    <h2 class="text-lg font-bold text-yellow-400 mb-3">💼 Rekap Penjualan per Shift</h2>

    <table class="min-w-full text-sm text-gray-200 border border-gray-700">
        <thead class="bg-gray-700 text-gray-100 uppercase text-xs">
            <tr>
                <th class="px-4 py-2">Nama Kasir</th>
                <th class="px-4 py-2">Shift</th>
                <th class="px-4 py-2 text-right">Total Penjualan</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($rekapShift)): ?>
                <?php foreach ($rekapShift as $r): ?>
                    <tr class="border-b border-gray-700">
                        <td class="px-4 py-2 text-center"><?= esc($r['kasir']) ?></td>
                        <td class="px-4 py-2 text-center"><?= esc($r['shift']) ?></td>
                        <td class="px-4 py-2 text-right">
                            Rp <?= number_format($r['total_shift'], 0, ',', '.') ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" class="text-center py-4 text-gray-400">
                        Tidak ada data shift untuk periode ini
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- ================= TOTAL SUMMARY ================= -->
<div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-3">

    <div class="bg-gray-800 p-4 rounded shadow">
        <p class="text-gray-400 text-sm">Total Pendapatan</p>
        <p class="text-xl font-bold text-white">
            Rp <?= number_format($totalPendapatan, 0, ',', '.') ?>
        </p>
    </div>

    <div class="bg-gray-800 p-4 rounded shadow">
        <p class="text-gray-400 text-sm">Total Pengeluaran</p>
        <p class="text-xl font-bold text-white">
            Rp <?= number_format($totalPengeluaran, 0, ',', '.') ?>
        </p>
    </div>

    <div class="bg-gray-800 p-4 rounded shadow">
        <p class="text-gray-400 text-sm">Total Profit</p>
        <p class="text-xl font-bold <?= $labaBersih < 0 ? 'text-red-500' : 'text-green-500' ?>">
            Rp <?= number_format($labaBersih, 0, ',', '.') ?>
        </p>
    </div>

</div>

<?= $this->endSection() ?>
