<?= $this->extend('layout/admin_layout') ?>
<?= $this->section('content') ?>

<h1 class="text-3xl font-bold mb-6 text-white">🏷️ Jenis Produk</h1>

<a href="<?= base_url('admin/jenis/tambah') ?>"
   class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded mb-4 inline-block">
   + Tambah Jenis Produk
</a>

<?php if (session()->getFlashdata('success')): ?>
    <div class="bg-green-600 text-white p-3 rounded mb-4">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php elseif (session()->getFlashdata('error')): ?>
    <div class="bg-red-600 text-white p-3 rounded mb-4">
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<div class="overflow-x-auto bg-gray-800 rounded shadow">
    <table class="min-w-full text-sm text-white">
        <thead class="bg-gray-700 text-left">
            <tr>
                <th class="p-3 w-16">No</th>
                <th class="p-3">Nama Jenis</th>
                <th class="p-3 w-48">Aksi</th>
            </tr>
        </thead>

        <tbody class="text-left">
            <?php if (empty($jenis_produk)): ?>
                <tr>
                    <td colspan="3" class="p-4">
                        Belum ada data jenis produk
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($jenis_produk as $index => $jp): ?>
                <tr class="border-b border-gray-700">
                    <td class="p-3"><?= $index + 1 ?></td>
                    <td class="p-3"><?= esc($jp['nama_jenis']) ?></td>
                    <td class="p-3">
                        <a href="<?= base_url('admin/jenis/edit/'.$jp['id_jenis']) ?>"
                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm mr-1">
                            Edit
                        </a>
                        <a href="<?= base_url('admin/jenis/delete/'.$jp['id_jenis']) ?>"
                           onclick="return confirm('Yakin ingin menghapus jenis produk ini?')"
                           class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
                            Hapus
                        </a>
                    </td>
                </tr>
                <?php endforeach ?>
            <?php endif ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
