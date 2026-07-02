<?= $this->extend('layout/kasir_layout') ?>
<?= $this->section('content') ?>

<div class="p-6 text-gray-100">
    <h1 class="text-2xl font-bold mb-4">🔍 Detail Transaksi #<?= $transaksi['id_transaksi'] ?></h1>

    <div class="bg-gray-800 p-4 rounded mb-6">
        <p><strong>Tanggal:</strong> <?= date('d/m/Y H:i', strtotime($transaksi['tanggal'])) ?></p>
        <p><strong>Kasir:</strong> <?= esc($transaksi['username']) ?></p>
        <p><strong>Total:</strong> Rp <?= number_format($transaksi['total_harga'], 0, ',', '.') ?></p>
        <p><strong>Metode:</strong> <?= esc($transaksi['metode_pembayaran']) ?></p>
    </div>

    <table class="min-w-full border border-gray-700 text-sm text-gray-100">
        <thead class="bg-gray-700 uppercase">
            <tr>
                <th class="px-4 py-2">Gambar</th>
                <th class="px-4 py-2">Produk</th>
                <th class="px-4 py-2">Harga</th>
                <th class="px-4 py-2">Jumlah</th>
                <th class="px-4 py-2">Subtotal</th>
            </tr>
        </thead>
        <tbody class="bg-gray-800 divide-y divide-gray-700">
            <?php foreach ($detail as $d): ?>
                <tr>
                    <td class="px-4 py-2 text-center">
                        <img 
                            src="<?= base_url('uploads/produk/' . ($d['gambar'] ?? 'no-image.png')) ?>"
                            class="w-16 h-16 object-cover rounded border border-gray-600 mx-auto"
                            alt="gambar produk">
                    </td>
                    <td class="px-4 py-2 text-center"><?= esc($d['nama_produk']) ?></td>
                    <td class="px-4 py-2 text-center">Rp <?= number_format($d['harga'], 0, ',', '.') ?></td>
                    <td class="px-4 py-2 text-center"><?= $d['jumlah'] ?></td>
                    <td class="px-4 py-2 text-center">Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <a href="<?= base_url('kasir/cetak/'.$transaksi['id_transaksi']) ?>" 
   class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
   🖨 Cetak Struk
</a>


    <a href="<?= base_url('kasir/transaksi') ?>"
       class="mt-4 inline-block bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
        ⬅️ Kembali
    </a>
</div>

<?= $this->endSection() ?>
