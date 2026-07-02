<?= $this->extend('layout/admin_layout') ?>
<?= $this->section('content') ?>

<?php
// ================= SAFE FALLBACK =================
$pendapatanHariIni = $pendapatanHariIni ?? ($totalPendapatan ?? 0);
$modalHariIni      = $modalHariIni ?? ($totalModal ?? 0);
$labaHariIni       = $labaHariIni ?? ($labaBersih ?? ($pendapatanHariIni - $modalHariIni));

$totalKasir  = $totalKasir ?? 0;
$totalJenis  = $totalJenis ?? 0;
$totalProduk = $totalProduk ?? 0;

$bulan       = $bulan ?? [];
$labaBulanan = $labaBulanan ?? [];

// ================= HELPER WARNA =================
function warnaProfit($nilai) {
    return $nilai < 0 ? 'text-red-400' : 'text-green-400';
}

// Warna grafik (laba)
$warnaBar = [];
foreach ($labaBulanan as $v) {
    $warnaBar[] = $v < 0 ? '#ef4444' : '#10b981';
}
?>

<div class="p-6">
    <h1 class="text-3xl font-bold mb-6 text-white">Dashboard Admin</h1>

    <!-- ================= TOP STAT ================= -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-gray-800 p-6 rounded-lg shadow text-center">
            <h3 class="text-gray-300">Total Kasir</h3>
            <p class="text-3xl font-bold text-white"><?= number_format($totalKasir) ?></p>
        </div>

        <div class="bg-gray-800 p-6 rounded-lg shadow text-center">
            <h3 class="text-gray-300">Jenis Produk</h3>
            <p class="text-3xl font-bold text-white"><?= number_format($totalJenis) ?></p>
        </div>

        <div class="bg-gray-800 p-6 rounded-lg shadow text-center">
            <h3 class="text-gray-300">Total Produk</h3>
            <p class="text-3xl font-bold text-white"><?= number_format($totalProduk) ?></p>
        </div>
    </div>

    <!-- ================= KPI BULAN INI ================= -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Pendapatan -->
        <div class="bg-gray-800 p-6 rounded-xl shadow text-center border border-gray-700">
            <h3 class="text-gray-400 text-sm">Pendapatan Bulan Ini</h3>
            <p class="text-2xl font-bold <?= warnaProfit($pendapatanHariIni) ?>">
                Rp <?= number_format($pendapatanHariIni, 0, ',', '.') ?>
            </p>
        </div>

        <!-- Pengeluaran (SELALU PUTIH) -->
        <div class="bg-gray-800 p-6 rounded-xl shadow text-center border border-gray-700">
            <h3 class="text-gray-400 text-sm">Pengeluaran Bulan Ini</h3>
            <p class="text-2xl font-bold text-white">
                Rp <?= number_format($modalHariIni, 0, ',', '.') ?>
            </p>
        </div>

        <!-- Laba -->
        <div class="bg-gray-800 p-6 rounded-xl shadow text-center border border-gray-700">
            <h3 class="text-gray-400 text-sm">Laba Bulan Ini</h3>
            <p class="text-2xl font-bold <?= warnaProfit($labaHariIni) ?>">
                Rp <?= number_format($labaHariIni, 0, ',', '.') ?>
            </p>
        </div>
    </div>

    <!-- ================= GRAFIK LABA ================= -->
    <div class="bg-gray-800 p-6 rounded-xl shadow border border-gray-700">
        <h2 class="text-lg text-gray-200 mb-4">Grafik Laba Bersih Bulanan</h2>
        <div class="h-72">
            <canvas id="chartLaba"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const bulan = <?= json_encode($bulan) ?>;
const laba  = <?= json_encode($labaBulanan) ?>;
const warna = <?= json_encode($warnaBar) ?>;

new Chart(document.getElementById('chartLaba'), {
    type: 'bar',
    data: {
        labels: bulan,
        datasets: [{
            label: 'Laba Bersih',
            data: laba,
            backgroundColor: warna,
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                labels: { color: '#e5e7eb' }
            }
        },
        scales: {
            x: {
                ticks: { color: '#cbd5e1' }
            },
            y: {
                beginAtZero: true,
                ticks: {
                    color: '#cbd5e1',
                    callback: v => 'Rp ' + v.toLocaleString('id-ID')
                }
            }
        }
    }
});
</script>

<?= $this->endSection() ?>
