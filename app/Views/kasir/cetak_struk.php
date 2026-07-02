<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Struk Transaksi</title>

<style>
html {
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
}

body {
    font-family: Arial, sans-serif;
    font-size: 12px;
    margin: 0;
    padding: 0;
    background: #fff;
    color: #000;
}

/* ================= STRUK ================= */
.struk {
    width: 58mm;
    max-width: 62mm;
    margin: 0 auto;
    padding: 2mm 5mm 2mm 2mm;
    box-sizing: border-box;
}

.center { text-align: center; }
.right  { text-align: right; }

.line {
    border-top: 1px dashed #000;
    margin: 4px 0;
}

h3 {
    font-size: 14px;
    margin: 2px 0;
}

p {
    margin: 2px 0;
}

/* ================= TABLE ================= */
table {
    width: 100%;
    border-collapse: collapse;
}

td {
    padding: 1px 0;
    vertical-align: top;
}

td:first-child {
    width: 65%;
    word-break: break-word;
}

td:last-child {
    width: 35%;
    text-align: right;
    white-space: nowrap;
}

.total {
    font-size: 13px;
    font-weight: bold;
}

/* ================= BUTTON ================= */
.button-group {
    display: flex;
    gap: 6px;
    margin-top: 10px;
}

button {
    flex: 1;
    padding: 6px;
    font-size: 12px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    color: #fff;
}

button:first-child { background: #007bff; }
.back-btn { background: #6c757d; }

/* ================= PRINT (FIX UTAMA) ================= */
@media print {

    @page {
        size: 76mm auto;
        margin: 0;
    }

    /* 🔥 SEMBUNYIKAN SEMUA ISI HALAMAN */
    body * {
        visibility: hidden;
    }

    /* 🔥 TAMPILKAN STRUK SAJA */
    #strukArea,
    #strukArea * {
        visibility: visible;
    }

    /* 🔥 PAKSA STRUK KE POSISI ATAS */
    #strukArea {
        position: absolute;
        display: relative;
        left: 50px;
        right: 50px;
    }

    /* tombol tidak ikut */
    .button-group {
        display: none;
    }
}
</style>
</head>

<body>

<div class="struk" id="strukArea">

    <div class="center">
        <h3>WARUNG ROBOT MADURA</h3>
        <p>
            Jl. Kehidupan No.12<br>
            Telp: 08123456789
        </p>
    </div>

    <div class="line"></div>

    <p>
        Tanggal : <?= date('d/m/Y H:i', strtotime($transaksi['tanggal'])) ?><br>
        Kasir   : <?= esc($transaksi['nama_kasir']) ?><br>
        Transaksi: <?= esc($transaksi['id_transaksi']) ?>
    </p>

    <div class="line"></div>

    <table>
        <?php foreach ($detail as $d): ?>
        <tr>
            <td><?= esc($d['nama_produk']) ?> (<?= $d['jumlah'] ?>x)</td>
            <td>Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="line"></div>

    <p class="right total">
        TOTAL: Rp <?= number_format($transaksi['total_harga'], 0, ',', '.') ?>
    </p>

    <p>Metode: <?= esc($transaksi['metode_pembayaran']) ?></p>

    <div class="line"></div>

    <div class="center">
        <p>
            --- Terima Kasih ---<br>
            Barang yang sudah dibeli<br>
            tidak dapat dikembalikan
        </p>
    </div>

    <div class="button-group">
        <button onclick="printStruk()">Cetak</button>
        <button class="back-btn" onclick="goBack()">Kembali</button>
    </div>

</div>

<script>
function printStruk() {
    const originalTitle = document.title;
    document.title = "Struk";
    window.print();
    document.title = originalTitle;
}

function goBack() {
    window.location.href = "<?= base_url('kasir/transaksi') ?>";
}
</script>

</body>
</html>
