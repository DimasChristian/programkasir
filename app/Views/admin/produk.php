<?= $this->extend('layout/admin_layout') ?>
<?= $this->section('content') ?>

<div class="p-6 bg-gray-900 min-h-screen text-gray-100">

    <h1 class="text-3xl font-bold mb-6 text-white">📦 Data Produk</h1>

    <?php if (session()->getFlashdata('success')): ?>
        <div id="alert" class="bg-green-600 text-white p-3 rounded mb-3">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php elseif (session()->getFlashdata('error')): ?>
        <div id="alert" class="bg-red-600 text-white p-3 rounded mb-3">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <form method="get" class="mb-4">
        <div class="flex gap-3">
        <input 
            type="text"
            id="search"
            placeholder="Cari kode / nama / jenis produk..."
            class="w-full px-4 py-2 rounded bg-gray-800 text-gray-100 focus:ring focus:ring-blue-500"
        >
            <button 
                type="submit"
                class="px-5 py-2 bg-blue-600 hover:bg-blue-700 rounded text-white font-semibold"
            >
                🔍 Cari
            </button>
        </div>
    </form>

    <div class="overflow-x-auto">
    <table class="min-w-full table-fixed text-sm">
    <thead class="bg-gray-800 text-gray-200">
        <tr>
            <th class="w-12 px-3 py-3 text-center">No</th>
            <th class="w-32 px-3 py-3 ">Kode</th>
            <th class="w-64 px-3 py-3">Nama Produk</th>
            <th class="w-32 px-3 py-3">Jenis</th>
            <th class="w-28 px-3 py-3 text-center">Harga</th>
            <th class="w-20 px-3 py-3 text-center">Stok</th>
            <th class="w-24 px-3 py-3 text-center">Gambar</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-gray-800">
    <tbody id="produkTable" class="divide-y divide-gray-800">
        <?php foreach ($produk as $i => $p): ?>
            <tr class="hover:bg-gray-800 transition">
                <td class="px-3 py-4 text-center"><?= $i + 1 ?></td>

                <td class="px-3 py-4 font-mono truncate text-center">
                    <?= esc($p['kode_produk']) ?>
                </td>

                <td class="px-3 py-4 font-semibold truncate text-center">
                    <?= esc($p['nama_produk']) ?>
                </td>

                <td class="px-3 py-4 truncate text-center">
                    <?= esc($p['nama_jenis'] ?? '-') ?>
                </td>

                <td class="px-3 py-4 text-center font-semibold text-green-400">
                    Rp <?= number_format($p['harga'], 0, ',', '.') ?>
                </td>

                <td class="px-3 py-4 text-center">
                    <?= $p['stok'] ?>
                </td>

                <td class="px-3 py-4 text-center">
                    <?php if ($p['gambar']): ?>
                        <img src="<?= base_url('uploads/produk/'.$p['gambar']) ?>"
                            class="w-12 h-12 object-cover rounded mx-auto border border-gray-700">
                    <?php else: ?>
                        <span class="text-gray-500 italic">-</span>
                    <?php endif ?>
                </td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>

    <script>
        const search = document.getElementById('search');
        const table = document.getElementById('produkTable');

        search.addEventListener('input', function () {
            fetch(`<?= base_url('admin/produk/search') ?>?keyword=${this.value}`)
                .then(res => res.text())
                .then(html => {
                    table.innerHTML = html;
                });
        });
    </script>

    <script>
    // 🔔 Menghilangkan alert otomatis setelah 3 detik (fade out)
    const alertBox = document.getElementById('alert');
    if (alertBox) {
        setTimeout(() => {
            alertBox.style.transition = 'opacity 0.5s ease';
            alertBox.style.opacity = '0';
            setTimeout(() => alertBox.remove(), 500);
        }, 3000);
    }
    </script>
</div>

<?= $this->endSection() ?>
