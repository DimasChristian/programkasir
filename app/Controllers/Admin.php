<?php

namespace App\Controllers;
use App\Models\LoginModel;
use App\Models\JenisModel;
use App\Models\ProdukModel;
use App\Models\SupplierModel;

class Admin extends BaseController
{
    protected $supplierModel;
    protected $productModel;

    public function __construct()
    {
        $this->supplierModel = new SupplierModel();
        $this->productModel  = new ProdukModel();
    }

    public function dashboard()
{
    $db = \Config\Database::connect();

    // ==============================
    // 1. Hitung total kasir
    // ==============================
    $totalKasir = $db->table('tblogin')->countAllResults();

    // ==============================
    // 2. Total jenis produk
    // ==============================
    $totalJenis = $db->table('jenis_produk')->countAllResults();

    // ==============================
    // 3. Total produk
    // ==============================
    $totalProduk = $db->table('produk')->countAllResults();

    // ==============================
    // 4. Pendapatan Bulan Ini
    // ==============================
    $rowPend = $db->table('transaksi')
        ->select('COALESCE(SUM(total_harga),0) AS total')
        ->where('MONTH(tanggal)', date('m'))
        ->where('YEAR(tanggal)', date('Y'))
        ->get()->getRowArray();

    $pendapatanBulanIni = $rowPend['total'] ?? 0;

    // ==============================
    // 5. Pengeluaran (Modal) Bulan Ini
    // supplier: qty * harga_beli
    // ==============================
    $rowModal = $db->table('supplier')
        ->select('COALESCE(SUM(qty * harga_beli),0) AS total')
        ->where('MONTH(tanggal_masuk)', date('m'))
        ->where('YEAR(tanggal_masuk)', date('Y'))
        ->get()->getRowArray();

    $modalBulanIni = $rowModal['total'] ?? 0;

    // ==============================
    // 6. Laba Bulan Ini
    // ==============================
    $labaBulanIni = $pendapatanBulanIni - $modalBulanIni;

    // ==============================
    // 7. Grafik Laba Bulanan (12 bulan)
    // ==============================
    $bulan = [];
    $labaBulanan = [];

    for ($i = 1; $i <= 12; $i++) {

        $pend = $db->table('transaksi')
            ->select('COALESCE(SUM(total_harga), 0) AS total')
            ->where('MONTH(tanggal)', $i)
            ->where('YEAR(tanggal)', date('Y'))
            ->get()->getRowArray()['total'];

        $modal = $db->table('supplier')
            ->select('COALESCE(SUM(qty * harga_beli), 0) AS total')
            ->where('MONTH(tanggal_masuk)', $i)
            ->where('YEAR(tanggal_masuk)', date('Y'))
            ->get()->getRowArray()['total'];

        $bulan[] = date('F', mktime(0, 0, 0, $i, 1));
        $labaBulanan[] = $pend - $modal;
    }

    // ==============================
    // 8. Kirim ke view
    // ==============================
    $data = [
        'title' => 'Dashboard Admin',
        'totalKasir' => $totalKasir,
        'totalJenis' => $totalJenis,
        'totalProduk' => $totalProduk,

        'pendapatanHariIni' => $pendapatanBulanIni,
        'modalHariIni' => $modalBulanIni,
        'labaHariIni' => $labaBulanIni,

        'bulan' => $bulan,
        'labaBulanan' => $labaBulanan
    ];

    return view('admin/dashboard', $data);
}
    

public function laporan()
{
    $db = \Config\Database::connect();

    // Ambil filter dari URL (default: bulan)
    $filter = $this->request->getGet('filter') ?? 'bulan';

    // ------------------------------
    // 1) Total pendapatan (SUM) sesuai filter (seluruh dataset, bukan page)
    // ------------------------------
    $pendapatanBuilder = $db->table('transaksi');

    if ($filter === 'hari') {
        $pendapatanBuilder->where('DATE(tanggal)', date('Y-m-d'));
    } elseif ($filter === 'minggu') {
        $pendapatanBuilder->where("YEARWEEK(tanggal, 1) = YEARWEEK(CURDATE(), 1)", null, false);
    } elseif ($filter === 'bulan') {
        $pendapatanBuilder->where('MONTH(tanggal)', date('m'))
                         ->where('YEAR(tanggal)', date('Y'));
    }

    $pendapatanRow = $pendapatanBuilder->select('COALESCE(SUM(total_harga),0) AS total')->get()->getRowArray();
    $totalPendapatan = $pendapatanRow['total'] ?? 0;

    // ------------------------------
    // 2) Total pengeluaran restock sesuai filter (supplier)
    //    Pastikan kolom tanggal di tabel supplier bernama 'tanggal_masuk'
    // ------------------------------
    $pengeluaranBuilder = $db->table('supplier');

    if ($filter === 'hari') {
        $pengeluaranBuilder->where('DATE(tanggal_masuk)', date('Y-m-d'));
    } elseif ($filter === 'minggu') {
        $pengeluaranBuilder->where("YEARWEEK(tanggal_masuk, 1) = YEARWEEK(CURDATE(), 1)", null, false);
    } elseif ($filter === 'bulan') {
        $pengeluaranBuilder->where('MONTH(tanggal_masuk)', date('m'))
                           ->where('YEAR(tanggal_masuk)', date('Y'));
    }

    // hitung berdasarkan qty * harga_beli (atau gunakan kolom total_beli jika ada)
    $pengeluaranRow = $pengeluaranBuilder->select('COALESCE(SUM(qty * harga_beli),0) AS total_pengeluaran')->get()->getRowArray();
    $totalPengeluaran = $pengeluaranRow['total_pengeluaran'] ?? 0;

    // ------------------------------
    // 3) Hitung laba bersih
    // ------------------------------
    $labaBersih = $totalPendapatan - $totalPengeluaran;

    // ------------------------------
    // 4) Ambil daftar transaksi (detail) dengan pagination (10 per page)
    //    Gunakan model LaporanTransaksiModel agar mudah paginate
    // ------------------------------
    $laporanModel = new \App\Models\LaporanTransaksiModel();

    $laporanModel->select('transaksi.*, tblogin.nama_lengkap, transaksi.total_harga, transaksi.metode_pembayaran')
                 ->join('tblogin', 'tblogin.id_login = transaksi.id_kasir', 'left');

    if ($filter === 'hari') {
        $laporanModel->where('DATE(transaksi.tanggal)', date('Y-m-d'));
    } elseif ($filter === 'minggu') {
        $laporanModel->where("YEARWEEK(transaksi.tanggal, 1) = YEARWEEK(CURDATE(), 1)", null, false);
    } elseif ($filter === 'bulan') {
        $laporanModel->where('MONTH(transaksi.tanggal)', date('m'))
                     ->where('YEAR(transaksi.tanggal)', date('Y'));
    }

    $transaksi = $laporanModel->orderBy('transaksi.tanggal', 'DESC')->paginate(10, 'laporan'); // 10 per page
    $pager = $laporanModel->pager;

    // ------------------------------
    // 5) Rekap per shift (tetap memakai query manual Anda sebelumnya)
    // ------------------------------
    $shiftQuery = $db->query("
        SELECT 
            tblogin.nama_lengkap AS kasir,
            CASE 
                WHEN LOWER(tblogin.shift_kerja) = 'pagi' THEN 'Shift Pagi (06:00–18:00)'
                WHEN LOWER(tblogin.shift_kerja) = 'malam' THEN 'Shift Malam (18:00–06:00)'
                ELSE CONCAT('Shift ', COALESCE(tblogin.shift_kerja, '-'))
            END AS shift,
            SUM(transaksi.total_harga) AS total_shift
        FROM transaksi
        JOIN tblogin ON tblogin.id_login = transaksi.id_kasir
        WHERE " . (
            $filter === 'hari' ? "DATE(transaksi.tanggal) = CURDATE()" :
            ($filter === 'minggu' ? "YEARWEEK(transaksi.tanggal, 1) = YEARWEEK(CURDATE(), 1)" :
            "MONTH(transaksi.tanggal) = MONTH(CURDATE()) AND YEAR(transaksi.tanggal) = YEAR(CURDATE())")
        ) . "
        GROUP BY tblogin.id_login, tblogin.shift_kerja
        ORDER BY tblogin.nama_lengkap
    ")->getResultArray();

    // ------------------------------
    // 6) Kirim ke view
    // ------------------------------
    $data = [
        'title' => 'Laporan Keuangan',
        'filter' => $filter,
        'transaksi' => $transaksi,
        'pager' => $pager,
        'totalPendapatan' => $totalPendapatan,
        'totalPengeluaran' => $totalPengeluaran,
        'labaBersih' => $labaBersih,
        'rekapShift' => $shiftQuery,
    ];

    return view('admin/laporan', $data);
}

// profit barang

public function profitBarang()
{
    $db = \Config\Database::connect();

    $query = $db->query("
        SELECT 
            p.id_produk,
            p.kode_produk,
            p.nama_produk,

            IFNULL(r.total_qty_restock, 0) AS total_qty_restock,
            IFNULL(r.total_modal, 0)       AS total_modal,

            IFNULL(t.total_terjual, 0)     AS total_terjual,
            IFNULL(t.total_penjualan, 0)   AS total_penjualan,

            (IFNULL(t.total_penjualan,0) - IFNULL(r.total_modal,0)) AS profit

        FROM produk p

        /* ===== RESTOCK DARI TABEL SUPPLIER ===== */
        LEFT JOIN (
            SELECT 
                id_produk,
                SUM(qty) AS total_qty_restock,
                SUM(qty * harga_beli) AS total_modal
            FROM supplier
            GROUP BY id_produk
        ) r ON r.id_produk = p.id_produk

        /* ===== PENJUALAN ===== */
        LEFT JOIN (
            SELECT 
                d.id_produk,
                SUM(d.jumlah) AS total_terjual,
                SUM(d.subtotal) AS total_penjualan
            FROM detail_transaksi d
            GROUP BY d.id_produk
        ) t ON t.id_produk = p.id_produk

        ORDER BY p.nama_produk
    ");

    return view('admin/profit_barang', [
        'profit' => $query->getResultArray()
    ]);
}



// ==================== Data Kasir ====================
    public function kasir()
    {
        $loginModel = new LoginModel();
        $data['kasir'] = $loginModel->where('level', 'Kasir')->findAll();

        return view('admin/kasir', $data);
    }

    public function approve($id)
    {
    $loginModel = new LoginModel();

    $loginModel->update($id, [
        'verifikasi' => 'active'
    ]);

    return redirect()->to(base_url('admin/kasir'))
                     ->with('success', 'Akun kasir berhasil diaktifkan!');
    }   

    public function deleteKasir($id) { 
        $loginModel = new \App\Models\LoginModel();
        // Hapus data kasir berdasarkan id_login 
        if ($loginModel->delete($id)) { 
            return redirect()->to(base_url('admin/kasir'))->with('success', 'Data kasir berhasil dihapus.');
        } else { 
            return redirect()->to(base_url('admin/kasir'))->with('error', 'Gagal menghapus data kasir.'); 
        } 
    }
    // ==================== JENIS PRODUK ====================
public function jenisProduk()
{
    $jenisModel = new \App\Models\JenisModel();

    $data = [
        'title' => 'Data Jenis Produk',
        'jenis_produk' => $jenisModel->findAll()
    ];

    return view('admin/jenis_produk', $data);
}

public function tambahJenis()
{
    $data = [
        'title' => 'Tambah Jenis Produk'
    ];
    return view('admin/tambah_jenis', $data);
}

public function simpanJenis()
{
    $jenisModel = new \App\Models\JenisModel();
    $nama = trim($this->request->getPost('nama_jenis'));

    if (empty($nama)) {
        return redirect()->back()->with('error', 'Nama jenis produk tidak boleh kosong.');
    }

    $insert = $jenisModel->insert(['nama_jenis' => $nama]);
    if ($insert) {
        return redirect()->to('/admin/jenis')->with('success', 'Jenis produk berhasil ditambahkan!');
    } else {
        return redirect()->back()->with('error', 'Gagal menambahkan jenis produk.');
    }
}

public function editJenis($id)
{
    $jenisModel = new \App\Models\JenisModel();
    $jenis = $jenisModel->find($id);

    if (!$jenis) {
        return redirect()->to('/admin/jenis')->with('error', 'Data jenis tidak ditemukan.');
    }

    $data = [
        'title' => 'Edit Jenis Produk',
        'jenis' => $jenis
    ];

    return view('admin/edit_jenis', $data);
}

public function updateJenis($id)
{
    $jenisModel = new \App\Models\JenisModel();
    $nama = trim($this->request->getPost('nama_jenis'));

    if (empty($nama)) {
        return redirect()->back()->with('error', 'Nama jenis produk tidak boleh kosong.');
    }

    $update = $jenisModel->update($id, ['nama_jenis' => $nama]);
    if ($update) {
        return redirect()->to('/admin/jenis')->with('success', 'Jenis produk berhasil diperbarui!');
    } else {
        return redirect()->back()->with('error', 'Gagal memperbarui jenis produk.');
    }
}

public function deleteJenis($id)
{
    $jenisModel  = new \App\Models\JenisModel();
    $produkModel = new \App\Models\ProdukModel(); 

    // Cek apakah jenis masih digunakan oleh produk
    $jumlahProduk = $produkModel
        ->where('id_jenis', $id)
        ->countAllResults();

    if ($jumlahProduk > 0) {
        return redirect()->to('/admin/jenis')
            ->with('error', 'Tidak bisa menghapus Jenis Produk ini dikarenakan sudah terdapat Produk pada Jenis ini');
    }

    // Jika tidak digunakan, baru hapus
    $jenisModel->delete($id);

    // Reset AUTO_INCREMENT jika tabel kosong
    if ($jenisModel->countAllResults() === 0) {
        $db = \Config\Database::connect();
        $db->query("ALTER TABLE jenis_produk AUTO_INCREMENT = 1");
    }

    return redirect()->to('/admin/jenis')
        ->with('success', 'Jenis produk berhasil dihapus!');
}


    // ==================== RESTOCK ====================
    public function restock()
    {
    $restock = $this->supplierModel
        ->select('
            supplier.*,
            produk.nama_produk,
            produk.kode_produk,
            produk.gambar,
            supplier.nama_supplier
        ')
        ->join('produk', 'produk.id_produk = supplier.id_produk')
        ->orderBy('supplier.id_supplier', 'DESC')
        ->paginate(7);

    // ================== TOTAL SEMUA PENGELUARAN ==================
    $totalPengeluaran = $this->supplierModel
        ->select('SUM(qty * harga_beli) AS total')
        ->first();

    $data = [
        'title'            => 'Riwayat Restock Produk',
        'restock'          => $restock,
        'pager'            => $this->supplierModel->pager,
        'totalPengeluaran' => $totalPengeluaran['total'] ?? 0
    ];

    return view('admin/restock', $data);
    }



    public function tambahRestock()
    {
        // pastikan memakai property productModel yang di-set di __construct()
        $data = [
            'title'  => 'Tambah Restock',
            'produk' => $this->productModel->findAll(),   // untuk mode produk lama
            'jenis'  => (new \App\Models\JenisModel())->findAll() // untuk produk baru
        ];

        return view('admin/tambah_restock', $data);
    }

    public function simpanRestock()
    {
        $produkModel   = $this->productModel;
        $supplierModel = $this->supplierModel;

        $mode = $this->request->getPost('mode') ?? 'baru'; // default 'baru' jika tidak dikirim

        // ambil input umum
        $tanggalMasuk = $this->request->getPost('tanggal_masuk');
        $jumlah       = (int)$this->request->getPost('jumlah');
        $hargaBeli    = $this->request->getPost('harga_beli');
        $namaSupplier = null;

        if ($mode === 'baru') {

            $namaSupplier = $this->request->getPost('asal_pt');
        
            // upload gambar (opsional)
            $gambar = $this->request->getFile('gambar');
            $namaGambar = null;
            if ($gambar && $gambar->isValid()) {
                $namaGambar = $gambar->getRandomName();
                $gambar->move('uploads/produk', $namaGambar);
            }
        
            $produkData = [
                'kode_produk' => $this->request->getPost('kode_produk'),
                'nama_produk' => $this->request->getPost('nama_produk'),
                'id_jenis'    => $this->request->getPost('id_jenis'),
                'stok'        => $jumlah,
                'harga'       => $this->request->getPost('harga'),
                'gambar'      => $namaGambar,
                'asal_pt'     => $namaSupplier
            ];
        
            $produkModel->insert($produkData);
            $idProduk = $produkModel->getInsertID();
        
        } else {

            $idProduk = $this->request->getPost('id_produk');
            $produk = $produkModel->find($idProduk);

            if (!$produk) {
                return redirect()->back()->with('error', 'Produk tidak ditemukan');
            }

            // update stok
            $produkModel->update($idProduk, [
                'stok' => $produk['stok'] + $jumlah
            ]);

            $ubahSupplier = $this->request->getPost('ubah_supplier');
            $asalPtBaru   = $this->request->getPost('asal_pt_baru');

            if ($ubahSupplier && !empty($asalPtBaru)) {
                // update supplier aktif di produk
                $produkModel->update($idProduk, [
                    'asal_pt' => $asalPtBaru
                ]);

                $namaSupplier = $asalPtBaru; // 🔥 INI KUNCI UTAMA
            } else {
                // pakai supplier lama
                $namaSupplier = $produk['asal_pt'];
            }
        }
        

        // simpan riwayat restock ke tabel supplier
        $supplierData = [
            'id_produk'     => $idProduk,
            'nama_supplier' => $namaSupplier,
            'tanggal_masuk' => $tanggalMasuk,
            'qty'           => $jumlah,
            'harga_beli'    => $hargaBeli
        ];

        $supplierModel->insert($supplierData);

        return redirect()->to('admin/restock')->with('success', 'Restock berhasil ditambahkan!');
    }




// ==================== PRODUK ====================
public function produk()
{
    $produkModel = new \App\Models\ProdukModel();
    $jenisModel  = new \App\Models\JenisModel();

    $keyword = $this->request->getGet('keyword');

    if (!empty($keyword)) {
        $produk = $produkModel->searchProduk($keyword);
    } else {
        $produk = $produkModel->getProduk();
    }

    $data = [
        'title'  => 'Data Produk',
        'produk' => $produk,
        'jenis'  => $jenisModel->findAll()
    ];

    return view('admin/produk', $data);
}

public function searchProduk()
{
    $produkModel = new \App\Models\ProdukModel();
    $keyword = $this->request->getGet('keyword');

    $produk = $keyword
        ? $produkModel->searchProduk($keyword)
        : $produkModel->getProduk();

    return view('admin/produk_ajax', [
        'produk' => $produk
    ]);
}

}
