<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kasir</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<?= $this->extend('layout/admin_layout') ?>

<?= $this->section('content') ?>
<div class="p-6 bg-gray-900 min-h-screen text-gray-100">
    <h1 class="text-3xl font-bold mb-6 flex items-center text-white">
        👥 Data Kasir
    </h1>

    <?php if (session()->getFlashdata('success')): ?>
    <div id="alert" class="bg-green-600 text-white p-3 rounded mb-3">
        <?= session()->getFlashdata('success') ?>
    </div>
    <?php elseif (session()->getFlashdata('error')): ?>
        <div id="alert" class="bg-red-600 text-white p-3 rounded mb-3">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <table class="min-w-full border-separate border-spacing-y-2 text-sm text-gray-200">
        <thead class="bg-gray-800 text-gray-100 uppercase">
            <tr>
                <th class="px-4 py-3">No</th>
                <th class="px-4 py-3">Kode</th>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Username</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-2">Shift Kerja</th>
                <th class="px-4 py-3">Verifikasi</th>
                <th class="px-4 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-gray-900 divide-y divide-gray-800 text-gray-200">
            <?php foreach ($kasir as $index => $k): ?>
                <tr>
                    <td class="px-4 py-2"><?= $index + 1 ?></td>
                    <td class="px-4 py-2"><?= $k['kode_login'] ?></td>
                    <td class="px-4 py-2"><?= $k['nama_lengkap'] ?></td>
                    <td class="px-4 py-2"><?= $k['username'] ?></td>
                    <td class="px-4 py-2 flex items-center">
                        <span class="w-3 h-3 rounded-full mr-2 <?= $k['status'] === 'Online' ? 'bg-green-400' : 'bg-purple-400' ?>"></span>
                        <?= $k['status'] ?>
                    </td>

                    <!-- 🟢 Tambahkan ini untuk menampilkan Shift Kerja -->
                    <td class="px-4 py-2">
                        <?= !empty($k['shift_kerja']) ? $k['shift_kerja'] : '<span class="text-gray-500 italic">Belum diatur</span>' ?>
                    </td>

                    <td class="px-4 py-2">
                        <?php if ($k['verifikasi'] == 'active'): ?>
                            <span class="text-green-400 font-semibold">Aktif</span>
                        <?php else: ?>
                            <span class="text-yellow-400 font-semibold">Pending</span>
                        <?php endif; ?>
                    </td>

                    <td class="px-4 py-2">
                        <div class="flex justify-center items-center space-x-2">

                            <?php if ($k['verifikasi'] == 'pending'): ?>
                                <a href="<?= base_url('admin/kasir/approve/'.$k['id_login']) ?>"
                                    class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm font-medium"
                                    onclick="return confirm('Aktifkan akun kasir ini?')">
                                    Approve
                                </a>
                            <?php endif; ?>

                            <a href="<?= base_url('admin/kasir/delete/'.$k['id_login']) ?>"
                                onclick="return confirm('Yakin ingin menghapus kasir ini?')"
                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm font-medium">
                                    Hapus
                            </a>
                        </div>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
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
    </table>
</div>
<?= $this->endSection() ?>
</body>
</html>
