    <?= $this->extend('layout/kasir_layout') ?>
    <?= $this->section('content') ?>

    <div class="p-6 text-gray-100">
        <h1 class="text-2xl font-bold mb-4">🧾 Transaksi Kasir</h1>

        <?php if (session()->getFlashdata('success')): ?>
            <div id="notif"
                class="bg-green-600 text-white px-4 py-2 rounded mb-4 shadow-md transition-opacity duration-500">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <form id="transaksiForm" method="post" action="<?= base_url('kasir/simpanTransaksi') ?>">
            <div class="bg-gray-800 p-4 rounded-lg mb-6">
                <div class="grid grid-cols-4 gap-4 mb-3">
                    <div>
                        <label class="block text-sm">Scan Barcode</label>
                        <input type="text" id="barcodeInput" name="barcode"
                            class="w-full p-2 rounded bg-gray-700 text-white"
                            placeholder="Arahkan scanner ke sini" autofocus>
                    </div>
                    <div>
                        <label class="block text-sm">Kode Produk</label>
                        <input type="text" id="kodeProduk"
                            class="w-full p-2 rounded bg-gray-700 text-white"
                            placeholder="Masukkan Kode...">
                    </div>
                    <div>
                        <label class="block text-sm">Nama Produk</label>
                        <input type="text" id="namaProduk"
                            readonly class="w-full p-2 rounded bg-gray-700 text-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm">Harga</label>
                        <input type="number" id="hargaProduk"
                            readonly class="w-full p-2 rounded bg-gray-700 text-gray-300">
                    </div>
                    <div class="form-group">
                        <label>Stok Tersisa</label>
                        <input type="number" id="stokProduk" 
                            readonly class="w-full p-2 rounded bg-gray-700 text-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm">Jumlah</label>
                        <input type="number" id="jumlahProduk"
                            class="w-full p-2 rounded bg-gray-700 text-white"
                            min="1" value="1">
                    </div>
                    <div>
                        <label class="block text-sm">Gambar Produk</label>
                        <div class="bg-gray-700 rounded p-2 flex justify-center">
                            <img id="gambarProduk"
                                src="<?= base_url('uploads/produk/no-image.png') ?>"
                                class="w-20 h-20 object-cover rounded border border-gray-600">
                        </div>
                    </div>
                </div>

                <button type="button" id="tambahProduk"
                    class="bg-green-600 hover:bg-green-700 px-4 py-2 rounded text-white font-semibold">
                    + Tambah ke Daftar
                </button>
            </div>

            <table class="w-full border border-gray-700 text-sm text-gray-100">
                <thead class="bg-gray-700 uppercase text-center">
                    <tr>
                        <th class="px-3 py-2 align-middle">Kode</th>
                        <th class="px-3 py-2 align-middle">Nama</th>
                        <th class="px-3 py-2 align-middle">Jumlah</th>
                        <th class="px-3 py-2 align-middle">Harga</th>
                        <th class="px-3 py-2 align-middle">Stok</th>
                        <th class="px-3 py-2 align-middle">Subtotal</th>
                        <th class="px-3 py-2 align-middle">Aksi</th>
                    </tr>
                </thead>
                <tbody id="daftarProduk" class="text-center align-middle"></tbody>
            </table>

            <div class="mt-4 flex justify-end">
                <div class="bg-gray-800 p-4 rounded-lg text-right w-1/3">
                    <h2 class="text-lg font-bold">Total: <span id="totalDisplay">0</span></h2>
                    <input type="hidden" name="total_harga" id="total_harga" value="0">
                </div>
            </div>

            <div class="mt-4 text-right space-x-3">
        <button type="submit"
            class="bg-blue-600 hover:bg-blue-700 px-6 py-2 rounded text-white font-semibold">
            💾 Simpan Transaksi
        </button>

        <?php if (!empty($lastTransaksiId ?? null)): ?>
            <a href="<?= base_url('kasir/cetak/' . $lastTransaksiId) ?>"
            class="bg-green-600 hover:bg-green-700 px-6 py-2 rounded text-white font-semibold">
            🖨 Cetak Struk
            </a>
        <?php endif; ?>
    </div>

        </form>
        <hr class="my-6 border-gray-700">

    <h2 class="text-xl font-bold mb-3 text-gray-100">📜 Riwayat Transaksi Kamu</h2>

    <table class="min-w-full border border-gray-700 text-sm text-gray-100">
        <thead class="bg-gray-700 uppercase">
            <tr>
                <th class="px-4 py-2">ID</th>
                <th class="px-4 py-2">Tanggal</th>
                <th class="px-4 py-2">Total</th>
                <th class="px-4 py-2">Kasir</th>
                <th class="px-4 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-gray-800 divide-y divide-gray-700">
            <?php if (!empty($transaksi)): ?>
                <?php foreach ($transaksi as $t): ?>
                    <tr>
                        <td class="px-4 py-2 text-center"><?= $t['id_transaksi'] ?></td>
                        <td class="px-4 py-2 text-center"><?= date('d/m/Y H:i', strtotime($t['tanggal'])) ?></td>
                        <td class="px-4 py-2 text-center">Rp <?= number_format($t['total_harga'], 0, ',', '.') ?></td>
                        <td class="px-4 py-2 text-center"><?= esc($t['username']) ?></td>
                        <td class="px-4 py-2 text-center">
                            <a href="<?= base_url('kasir/riwayat/detail/'.$t['id_transaksi']) ?>"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded">
                                🔍 Detail
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center py-3 text-gray-400">Belum ada transaksi</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    </div>

    <script>
    let daftarProduk = [];
    let total = 0;

    const barcodeInput = document.getElementById('barcodeInput');

    // ⛔ Blok ENTER agar tidak submit form
    barcodeInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
        }
    });

    // 🎯 Scan barcode → langsung tambah 1 pcs
    barcodeInput.addEventListener('keyup', function(e) {
        if (e.key !== 'Enter') return;

        let barcode = this.value.trim();
        if (!barcode) return;

        fetch('<?= base_url('kasir/getProdukByKode') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'kode_produk=' + encodeURIComponent(barcode)
        })
        .then(res => res.json())
        .then(data => {
            if (data.error) {
                alert(data.error);
                resetBarcode();
                return;
            }

            tambahAtauUpdateProduk(data);
            resetBarcode();
        })
        .catch(err => {
            console.error(err);
            resetBarcode();
        });
    });

    // ➕ Tambah produk atau update qty
    function tambahAtauUpdateProduk(data) {
        let existing = daftarProduk.find(p => p.kode_produk === data.kode_produk);

        if (existing) {
            if (existing.jumlah + 1 > data.stok) {
                alert('❌ Stok tidak mencukupi!');
                return;
            }
            existing.jumlah += 1;
            existing.subtotal = existing.jumlah * existing.harga;
        } else {
            daftarProduk.push({
                kode_produk: data.kode_produk,
                nama_produk: data.nama_produk,
                harga: parseFloat(data.harga),
                jumlah: 1,
                stok: parseInt(data.stok),
                gambar: data.gambar 
                    ? "<?= base_url('uploads/produk/') ?>" + data.gambar
                    : "<?= base_url('uploads/produk/no-image.png') ?>",
                subtotal: parseFloat(data.harga)
            });

        }

        updateTabel();
    }
    
    function updateTabel() {
    const tbody = document.getElementById('daftarProduk');
    tbody.innerHTML = '';
    total = 0;

    daftarProduk.forEach((p, i) => {
        total += p.subtotal;

        const tr = document.createElement('tr');
        tr.className = 'border-b border-gray-700';

        tr.innerHTML = `
            <td class="px-3 py-2 align-middle">${p.kode_produk}</td>
            <td class="px-3 py-2 align-middle">${p.nama_produk}</td>
            <td class="px-3 py-2 align-middle text-center">${p.jumlah}</td>
            <td class="px-3 py-2 align-middle text-right">
                Rp ${p.harga.toLocaleString('id-ID')}
            </td>
            <td class="px-3 py-2 align-middle text-center">${p.stok}</td>
            <td class="px-3 py-2 align-middle text-right font-semibold">
                Rp ${p.subtotal.toLocaleString('id-ID')}
            </td>
            <td class="px-3 py-2 align-middle text-center">
                <button 
                    type="button"
                    data-index="${i}"
                    class="text-red-500 hover:text-red-700 font-bold">
                    🗑
                </button>
            </td>
        `;

        tbody.appendChild(tr);
    });

    document.getElementById('totalDisplay').textContent =
        'Rp ' + total.toLocaleString('id-ID');

    document.getElementById('total_harga').value = total;
    }

    function hapusProduk(index) {
        daftarProduk.splice(index, 1);
        updateTabel();
    }

    document.getElementById('daftarProduk').addEventListener('click', function (e) {
    if (e.target.tagName === 'BUTTON') {
        const index = e.target.dataset.index;
        if (index !== undefined) {
            hapusProduk(index);
            }
        }
    });

    
    // 🔍 Input manual kode produk
    document.getElementById('kodeProduk').addEventListener('change', function () {
    const kode = this.value.trim();
    if (!kode) return;

    fetch('<?= base_url('kasir/getProduk') ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'kode_produk=' + encodeURIComponent(kode)
    })
    .then(res => res.json())
    .then(data => {
        if (data.error) {
            alert(data.error);
            document.getElementById('namaProduk').value = '';
            document.getElementById('hargaProduk').value = '';
            document.getElementById('stokProduk').value = '';
            document.getElementById('gambarProduk').src =
                "<?= base_url('uploads/produk/no-image.png') ?>";
            return;
        }

        // ✅ Isi field produk
        document.getElementById('namaProduk').value = data.nama_produk;
        document.getElementById('hargaProduk').value = data.harga;
        document.getElementById('stokProduk').value = data.stok;

        document.getElementById('gambarProduk').src = data.gambar
            ? "<?= base_url('uploads/produk/') ?>" + data.gambar
            : "<?= base_url('uploads/produk/no-image.png') ?>";

        // ⚠️ Notifikasi stok menipis
        if (parseInt(data.stok) < 5) {
            alert('⚠️ Stok hampir habis! Sisa: ' + data.stok);
        }
    })
    .catch(err => console.error(err));
    });


    // 🔄 Reset input barcode
    function resetBarcode() {
        barcodeInput.value = '';
        barcodeInput.focus();
    }
    </script>


    <?= $this->endSection() ?>
