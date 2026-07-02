<?= $this->extend('layout/admin_layout') ?>

<?= $this->section('content') ?>
<div class="p-6 bg-gray-900 min-h-screen text-gray-100">
    <h1 class="text-3xl font-bold mb-6 flex items-center text-white">
        ⚙️ Edit Shift Kasir
    </h1>

    <?php if (session()->getFlashdata('error')): ?>
        <div id="alert" class="bg-red-600 text-white p-3 rounded mb-3">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php elseif (session()->getFlashdata('success')): ?>
        <div id="alert" class="bg-green-600 text-white p-3 rounded mb-3">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <div class="max-w-lg bg-gray-800 p-6 rounded-xl shadow-lg">
    <form action="<?= base_url('admin/kasir/editShift/' . $kasir['id_login']) ?>" method="post">
    <?= csrf_field() ?>

    <div>
        <label for="shift_kerja" class="block text-sm font-medium text-gray-300 mb-1">
            Pilih Shift Kerja
        </label>
        <select name="shift_kerja" id="shift_kerja"
            class="w-full bg-gray-700 border border-gray-600 rounded-lg p-2 text-white focus:ring-2 focus:ring-green-400 focus:outline-none">
            <option value="">-- Pilih Shift --</option>
            <option value="Pagi" <?= $kasir['shift_kerja'] == 'Pagi' ? 'selected' : '' ?>>Pagi (06:00-18.00)</option>
            <option value="Malam" <?= $kasir['shift_kerja'] == 'Malam' ? 'selected' : '' ?>>Malam (18.00-06:00)</option>
        </select>
    </div>

    <div class="flex justify-end space-x-3 mt-4">
        <a href="<?= base_url('admin/kasir') ?>" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition">
            Batal
        </a>
        <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg font-medium transition">
            Simpan
        </button>
    </div>
</form>
    </div>
</div>

<script>
    // 🔔 Hilangkan alert otomatis
    const alertBox = document.getElementById('alert');
    if (alertBox) {
        setTimeout(() => {
            alertBox.style.transition = 'opacity 0.5s ease';
            alertBox.style.opacity = '0';
            setTimeout(() => alertBox.remove(), 500);
        }, 3000);
    }
</script>
<?= $this->endSection() ?>
