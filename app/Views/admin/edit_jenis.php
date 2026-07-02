<?= $this->extend('layout/admin_layout') ?>
<?= $this->section('content') ?>

<div class="max-w-lg mx-auto bg-gray-800 p-6 rounded-2xl shadow-lg text-white mt-10">
    <h2 class="text-2xl font-semibold mb-4 text-yellow-400">Edit Jenis Produk</h2>

    <form action="<?= base_url('/admin/jenis/update/' . $jenis['id_jenis']) ?>" method="post">
        <label class="block mb-2 text-gray-300">Nama Jenis</label>
        <input type="text" name="nama_jenis" value="<?= esc($jenis['nama_jenis']) ?>" required
               class="w-full p-2 rounded bg-gray-700 border border-gray-600 text-white focus:ring-2 focus:ring-yellow-400 mb-4">

        <div class="flex justify-end space-x-3">
            <a href="<?= base_url('admin/jenis') ?>" class="bg-gray-600 px-4 py-2 rounded hover:bg-gray-700">Batal</a>
            <button type="submit" class="bg-yellow-500 px-4 py-2 rounded hover:bg-yellow-600">Update</button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
