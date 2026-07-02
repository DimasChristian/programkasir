<table class="table table-dark table-striped">
    <thead>
        <tr>
            <th>Produk</th>
            <th>Qty Restock</th>
            <th>Modal</th>
            <th>Terjual</th>
            <th>Penjualan</th>
            <th>Profit</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($profit as $p): ?>
        <tr>
            <td><?= $p->nama_produk ?></td>
            <td><?= $p->total_qty_restock ?></td>
            <td>Rp <?= number_format($p->total_modal) ?></td>
            <td><?= $p->total_terjual ?></td>
            <td>Rp <?= number_format($p->total_penjualan) ?></td>
            <td class="<?= $p->profit < 0 ? 'text-danger' : 'text-success' ?>">
                Rp <?= number_format($p->profit) ?>
            </td>
        </tr>
        <?php endforeach ?>
    </tbody>
</table>
