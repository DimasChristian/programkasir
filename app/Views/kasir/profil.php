<?= $this->extend('layout/kasir_layout') ?>
<?= $this->section('content') ?>

<div class="p-6 text-gray-100">
    <h1 class="text-2xl font-bold mb-6">👤 Profil Kasir</h1>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="bg-green-600 text-white px-4 py-2 rounded mb-4">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php elseif (session()->getFlashdata('error')): ?>
        <div class="bg-red-600 text-white px-4 py-2 rounded mb-4">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="bg-gray-800 p-6 rounded-lg shadow-md w-1/2">
        <p><strong>Nama Lengkap:</strong> <?= esc($kasir['nama_lengkap']) ?></p>
        <p><strong>Username:</strong> <?= esc($kasir['username']) ?></p>
        <p><strong>Shift Kerja:</strong> <?= esc(ucfirst($kasir['shift_kerja'])) ?></p>

        <hr class="my-4 border-gray-700">

        <form method="post" action="<?= base_url('kasir/updatePassword') ?>">
            <label class="block text-sm mb-1">Password Lama</label>
            <input type="password" name="password_lama"
                   class="w-full p-2 rounded bg-gray-700 text-white mb-3"
                   placeholder="Masukkan password lama..." required>

            <label class="block text-sm mb-1">Password Baru</label>
            <input type="password" name="password_baru"
                   class="w-full p-2 rounded bg-gray-700 text-white mb-3"
                   placeholder="Masukkan password baru..." required>

            <label class="block text-sm mb-1">Konfirmasi Password Baru</label>
            <input type="password" name="konfirmasi_password"
                   class="w-full p-2 rounded bg-gray-700 text-white mb-4"
                   placeholder="Ulangi password baru..." required>

            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded text-white font-semibold">
                🔒 Simpan Password
            </button>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
