<?= $this->extend('layout/admin_layout') ?>

<?= $this->section('content') ?>

<h1 class="text-3xl font-bold mb-6 text-green-400">Tambah Restock Produk</h1>

<form action="<?= base_url('admin/restock/simpan') ?>" method="POST" enctype="multipart/form-data">

    <!-- MODE RESTOCK -->
    <h2 class="text-xl font-semibold text-green-400 mb-2">Pilih Mode Restock</h2>

    <div class="mb-6 flex gap-6 text-white">
        <label class="flex items-center gap-2">
            <input type="radio" name="mode" value="baru" checked class="text-green-400">
            Produk Baru
        </label>

        <label class="flex items-center gap-2">
            <input type="radio" name="mode" value="lama" class="text-green-400">
            Produk Lama
        </label>
    </div>

    <!-- ========================= -->
    <!-- FORM PRODUK BARU         -->
    <!-- ========================= -->
    <div id="formProdukBaru">

        <h2 class="text-xl font-semibold text-green-400">Data Produk Baru</h2>

        <div>
            <label class="block mb-1">Kode Produk</label>
            <input type="text" name="kode_produk"
                class="w-full p-2 rounded bg-gray-700 border border-gray-600 text-white focus:ring-2 focus:ring-green-400 mb-4">
        </div>

        <div>
            <label class="block mb-1">Nama Produk</label>
            <input type="text" name="nama_produk"
                class="w-full p-2 rounded bg-gray-700 border border-gray-600 text-white focus:ring-2 focus:ring-green-400 mb-4">
        </div>

        <div>
            <label class="block mb-1">Nama Supplier</label>
            <input type="text"
                name="asal_pt"
                id="asal_pt"
                class="w-full p-2 rounded bg-gray-700 border border-gray-600 text-white focus:ring-2 focus:ring-green-400 mb-4"
                required>
        </div>

        <div>
            <label class="block mb-1">Jenis Produk</label>
            <select name="id_jenis"
                class="w-full p-2 rounded bg-gray-700 border border-gray-600 text-white focus:ring-2 focus:ring-green-400 mb-4">
                <option value="">-- Pilih Jenis --</option>
                <?php foreach ($jenis as $j): ?>
                    <option value="<?= $j['id_jenis'] ?>"><?= $j['nama_jenis'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label class="block mb-1">Harga Jual</label>
            <input type="number" name="harga"
                class="w-full p-2 rounded bg-gray-700 border border-gray-600 text-white focus:ring-2 focus:ring-green-400 mb-4">
        </div>

        <div>
            <label class="block mb-1">Gambar Produk</label>
            <input type="file" name="gambar" accept="image/*" class="w-full text-white mb-4">
        </div>
    </div>

    <!-- ========================= -->
    <!-- FORM PRODUK LAMA          -->
    <!-- ========================= -->
    <div id="formProdukLama" class="hidden">

        <h2 class="text-xl font-semibold text-green-400">Pilih Produk Lama</h2>

        <div>
            <label class="block mb-1">Produk</label>
            <select name="id_produk"
                class="w-full p-2 rounded bg-gray-700 border border-gray-600 text-white focus:ring-2 focus:ring-green-400 mb-4">
                <option value="">-- Pilih Produk --</option>
                <?php foreach ($produk as $p): ?>
                    <option value="<?= $p['id_produk'] ?>">
                        <?= $p['kode_produk'] ?> - <?= $p['nama_produk'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <!-- OPSI UBAH SUPPLIER -->
        <div class="mt-4 text-white">
            <label class="flex items-center gap-2">
                <input type="checkbox" id="ubahSupplier" name="ubah_supplier" value="1">
                Ubah Nama Supplier
            </label>
        </div>

        <div id="inputSupplierBaru" class="hidden mt-3">
            <label class="block mb-1">Nama Supplier Baru</label>
            <input type="text"
                name="asal_pt_baru"
                class="w-full p-2 rounded bg-gray-700 border border-gray-600 text-white
                        focus:ring-2 focus:ring-green-400">
        </div>
    </div>

    <!-- ========================= -->
    <!-- FORM DATA RESTOCK         -->
    <!-- ========================= -->
    <h2 class="text-xl font-semibold text-green-400 mt-6">Data Restock</h2>

    <div>
        <label class="block mb-1">Tanggal Masuk</label>
        <input type="date" name="tanggal_masuk"
            class="calendar-white w-full p-2 rounded bg-gray-700 border border-gray-600 text-white focus:ring-2 focus:ring-green-400 mb-4">
    </div>

    <div>
        <label class="block mb-1">Jumlah</label>
        <input type="number" name="jumlah"
            class="w-full p-2 rounded bg-gray-700 border border-gray-600 text-white focus:ring-2 focus:ring-green-400 mb-4">
    </div>
    
    <div>
        <label class="block mb-1">Harga Beli (per item)</label>
        <input type="number" name="harga_beli"
            class="w-full p-2 rounded bg-gray-700 border border-gray-600 text-white focus:ring-2 focus:ring-green-400 mb-4">
    </div>

    <button class="bg-green-500 hover:bg-green-600 px-4 py-2 rounded text-white font-bold mt-4">
        Simpan Restock
    </button>

</form>

<!-- ========================= -->
<!-- SCRIPT MODE SWITCH       -->
<!-- ========================= -->
<script>
    const baru = document.querySelector('input[value="baru"]');
    const lama = document.querySelector('input[value="lama"]');

    const formBaru = document.getElementById('formProdukBaru');
    const formLama = document.getElementById('formProdukLama');
    const asalPT   = document.getElementById('asal_pt');

    baru.addEventListener('change', () => {
        formBaru.classList.remove('hidden');
        formLama.classList.add('hidden');

        // asal PT wajib untuk produk baru
        asalPT.setAttribute('required', 'required');
    });

    lama.addEventListener('change', () => {
        formBaru.classList.add('hidden');
        formLama.classList.remove('hidden');

        // asal PT TIDAK wajib untuk produk lama
        asalPT.removeAttribute('required');
        asalPT.value = '';
    });
</script>

<!-- SCRIPT UBAH SUPPLIER -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
    const ubahSupplier = document.getElementById('ubahSupplier');
    const inputSupplierBaru = document.getElementById('inputSupplierBaru');

    if (ubahSupplier) {
        ubahSupplier.addEventListener('change', function () {
            inputSupplierBaru.classList.toggle('hidden', !this.checked);
            if (!this.checked) {
                inputSupplierBaru.querySelector('input').value = '';
            }
        });
    }
});
</script>

<!-- ========================= -->
<!-- CSS: Calendar Icon White  -->
<!-- ========================= -->
<style>
    /* Paksa ikon kalender menjadi putih */
    input[type="date"]::-webkit-calendar-picker-indicator {
        filter: brightness(0) invert(1);
    }
</style>

<?= $this->endSection() ?>
