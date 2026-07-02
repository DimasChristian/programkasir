<?php

namespace App\Controllers;

use App\Models\ProdukModel;
use App\Models\TransaksiModel;
use App\Models\DetailTransaksiModel;
use CodeIgniter\Controller;

class Kasir extends BaseController
{
    // ================== HALAMAN TRANSAKSI ==================
    public function transaksi()
{
    $transaksiModel = new TransaksiModel();
    $idKasir = session()->get('id_login');

    $data = [
        'transaksi' => $transaksiModel
            ->select('transaksi.*, tblogin.username')
            ->join('tblogin', 'tblogin.id_login = transaksi.id_kasir')
            ->where('transaksi.id_kasir', $idKasir)
            ->orderBy('transaksi.tanggal', 'DESC')
            ->findAll(),
        'lastTransaksiId' => session()->getFlashdata('lastTransaksiId')
    ];

    return view('kasir/transaksi', $data);
    }


    // ================== DETAIL TRANSAKSI ==================
    public function detailTransaksi($id)
    {
        $transaksiModel = new TransaksiModel();
        $detailModel = new DetailTransaksiModel();

        $data['transaksi'] = $transaksiModel
            ->select('transaksi.*, tblogin.username')
            ->join('tblogin', 'tblogin.id_login = transaksi.id_kasir')
            ->where('id_transaksi', $id)
            ->first();

        $data['detail'] = $detailModel
            ->select('detail_transaksi.*, produk.nama_produk, produk.harga, produk.gambar')
            ->join('produk', 'produk.id_produk = detail_transaksi.id_produk')
            ->where('id_transaksi', $id)
            ->findAll();

        return view('kasir/detail_transaksi', $data);
    }

    // ================== CARI PRODUK ==================
    public function getProduk()
    {
        $produkModel = new ProdukModel();
        $keyword = $this->request->getPost('kode_produk');
    
        // Cari hanya berdasarkan kode_produk
        $produk = $produkModel->where('kode_produk', $keyword)->first();
    
        if (!$produk) {
            return $this->response->setJSON(['error' => 'Produk tidak ditemukan.']);
        }
    
        // Hasil untuk dikirim ke JavaScript
        $response = [
            'id_produk'   => $produk['id_produk'],
            'kode_produk' => $produk['kode_produk'],
            'nama_produk' => $produk['nama_produk'],
            'harga'       => $produk['harga'],
            'stok'        => $produk['stok'],
            'gambar'      => $produk['gambar'],
        ];
    
        return $this->response->setJSON($response);
    }
    


    // ================== SCAN PRODUK BERDASARKAN BARCODE ==================
    public function getProdukByKode()
    {
        $kode = $this->request->getPost('kode_produk');

        if (!$kode) {
            return $this->response->setJSON([
                'error' => 'Kode produk tidak valid'
            ]);
        }

        $produkModel = new \App\Models\ProdukModel();
        $produk = $produkModel->where('kode_produk', $kode)->first();

        if (!$produk) {
            return $this->response->setJSON([
                'error' => 'Produk tidak ditemukan'
            ]);
        }

        // 🔑 Kembalikan data langsung (bukan dibungkus)
        return $this->response->setJSON([
            'kode_produk' => $produk['kode_produk'],
            'nama_produk' => $produk['nama_produk'],
            'harga'       => $produk['harga'],
            'stok'        => $produk['stok'],
            'gambar'      => $produk['gambar'] ?? null
        ]);
    }



    // ================== SIMPAN TRANSAKSI ==================
    public function simpanTransaksi()
    {
        $transaksiModel = new TransaksiModel();
        $detailModel = new DetailTransaksiModel();
        $produkModel = new ProdukModel();
        $db = \Config\Database::connect();

        $db->transStart();

        try {
            $dataTransaksi = [
                'id_kasir' => session()->get('id_login'),
                'tanggal' => date('Y-m-d H:i:s'),
                'total_harga' => $this->request->getPost('total_harga'),
                'metode_pembayaran' => 'Tunai'
            ];

            $id_transaksi = $transaksiModel->insert($dataTransaksi);
            $produkList = json_decode($this->request->getPost('produk'), true);

            if (!$produkList || count($produkList) == 0) {
                throw new \Exception('Daftar produk kosong!');
            }

            foreach ($produkList as $item) {
                $produk = $produkModel->where('kode_produk', $item['id_produk'])->first();
               // if (!$produk) throw new \Exception('Produk tidak ditemukan!');
                if ($produk['stok'] < $item['jumlah'])
                    throw new \Exception('Stok produk tidak mencukupi!');

                $detailModel->insert([
                    'id_transaksi' => $id_transaksi,
                    'id_produk' => $produk['id_produk'],
                    'jumlah' => $item['jumlah'],
                    'subtotal' => $item['subtotal']
                ]);

                $produkModel->update($produk['id_produk'], [
                    'stok' => $produk['stok'] - $item['jumlah']
                ]);
            }

            $db->transComplete();

            if ($db->transStatus() === false)
                throw new \Exception('Transaksi gagal disimpan.');

            return redirect()
            ->to(base_url('kasir/transaksi'))
            ->with('success', 'Transaksi berhasil disimpan!')
            ->with('lastTransaksiId', $id_transaksi);
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    // ================== RIWAYAT TRANSAKSI ==================
    public function riwayatTransaksi()
    {
        $db = \Config\Database::connect();
        $idKasir = session()->get('id_login');

        $query = $db->table('transaksi')
            ->select('transaksi.*, tblogin.username AS nama_kasir')
            ->join('tblogin', 'tblogin.id_login = transaksi.id_kasir', 'left')
            ->where('transaksi.id_kasir', $idKasir)
            ->orderBy('transaksi.tanggal', 'DESC')
            ->get();

        $data['transaksi'] = $query->getResultArray();

        return view('kasir/riwayat_transaksi', $data);
    }

    // ================== PROFIL KASIR ==================
    public function profil()
    {
        $idKasir = session()->get('id_login');
        $db = \Config\Database::connect();

        $kasir = $db->table('tblogin')
            ->select('username, nama_lengkap, shift_kerja')
            ->where('id_login', $idKasir)
            ->get()
            ->getRowArray();

        if (!$kasir) {
            return redirect()->back()->with('error', 'Data kasir tidak ditemukan.');
        }

        return view('kasir/profil', ['kasir' => $kasir]);
    }

    // ================== UPDATE PASSWORD ==================
    public function updatePassword()
    {
        $idKasir = session()->get('id_login');
        $db = \Config\Database::connect();

        $passwordLama = $this->request->getPost('password_lama');
        $passwordBaru = $this->request->getPost('password_baru');
        $konfirmasiPassword = $this->request->getPost('konfirmasi_password');

        $kasir = $db->table('tblogin')->where('id_login', $idKasir)->get()->getRowArray();

        if (!$kasir) {
            return redirect()->back()->with('error', 'Data kasir tidak ditemukan.');
        }

        if (!password_verify($passwordLama, $kasir['password'])) {
            return redirect()->back()->with('error', 'Password lama tidak sesuai.');
        }

        if ($passwordBaru !== $konfirmasiPassword) {
            return redirect()->back()->with('error', 'Konfirmasi password tidak cocok.');
        }

        $db->table('tblogin')
            ->where('id_login', $idKasir)
            ->update(['password' => password_hash($passwordBaru, PASSWORD_DEFAULT)]);

        return redirect()->to(base_url('kasir/profil'))
            ->with('success', 'Password berhasil diperbarui.');
    }
    // ================== CETAK STRUK TRANSAKSI ==================
public function cetakStruk($id)
{
    $transaksiModel = new TransaksiModel();
    $detailModel = new DetailTransaksiModel();

    $data['transaksi'] = $transaksiModel
        ->select('transaksi.*, tblogin.nama_lengkap AS nama_kasir')
        ->join('tblogin', 'tblogin.id_login = transaksi.id_kasir')
        ->where('id_transaksi', $id)
        ->first();

    if (!$data['transaksi']) {
        return redirect()->back()->with('error', 'Data transaksi tidak ditemukan.');
    }

    $data['detail'] = $detailModel
        ->select('detail_transaksi.*, produk.nama_produk, produk.harga')
        ->join('produk', 'produk.id_produk = detail_transaksi.id_produk')
        ->where('id_transaksi', $id)
        ->findAll();

    return view('kasir/cetak_struk', $data);
}

}
