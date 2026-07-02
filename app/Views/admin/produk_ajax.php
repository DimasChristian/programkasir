<?php if (count($produk) > 0): ?>
<?php foreach ($produk as $i => $p): ?>
<tr class="hover:bg-gray-800 transition">
    <td class="px-3 py-4 text-center"><?= $i + 1 ?></td>
    <td class="px-3 py-4 font-mono truncate text-center"><?= esc($p['kode_produk']) ?></td>
    <td class="px-3 py-4 font-semibold truncate text-center"><?= esc($p['nama_produk']) ?></td>
    <td class="px-3 py-4 truncate text-center"><?= esc($p['nama_jenis'] ?? '-') ?></td>
    <td class="px-3 py-4 text-center font-semibold text-green-400">
        Rp <?= number_format($p['harga'], 0, ',', '.') ?>
    </td>
    <td class="px-3 py-4 text-center"><?= $p['stok'] ?></td>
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
<?php else: ?>
<tr>
    <td colspan="7" class="py-6 text-center text-gray-400 italic">
        Data tidak ditemukan
    </td>
</tr>
<?php endif ?>
