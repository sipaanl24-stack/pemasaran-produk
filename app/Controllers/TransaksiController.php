<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class TransaksiController extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        if(session()->get('role') !== 'Admin'){
            return redirect()->to('/')->with('error', 'Halaman tidak ditemukan');
        }
        $db = \Config\Database::connect();

    $builder = $db->table('checkout')
        ->select('checkout.*, user.fullname, user.email')
        ->join('user', 'user.id_user = checkout.id_user')
        ->orderBy('checkout.created_at', 'DESC');

    // Filter pencarian
    $keyword = $this->request->getGet('keyword');
    $tanggal_awal = $this->request->getGet('tanggal_awal');
    $tanggal_akhir = $this->request->getGet('tanggal_akhir');

    if (!empty($keyword)) {
        $builder->like('t.produk', $keyword);
    }

    if (!empty($tanggal_awal) && !empty($tanggal_akhir)) {
        $builder->where('DATE(checkout.created_at) >=', $tanggal_awal);
        $builder->where('DATE(checkout.created_at) <=', $tanggal_akhir);
    }

    $checkout = $builder->get()->getResultArray();

    $pembelian = [];
    foreach ($checkout as $row) {
        $items = json_decode($row['cartItems'], true);

        // Hitung total harga dari semua item
        $total = 0;
        if (is_array($items)) {
            foreach ($items as $item) {
                $harga = isset($item['harga_produk']) ? (int)$item['harga_produk'] : 0;
                $qty = isset($item['qty']) ? (int)$item['qty'] : 0;
                $total += $harga * $qty;
            }
        }

        $pembelian[] = [
            'id' => $row['id'],
            'fullname' => $row['fullname'],
            'email' => $row['email'],
            'items' => $items,
            'metode_pembayaran' => $row['metode_pembayaran'],
            'pengiriman' => $row['pengiriman'],
            'harga_total' => $total,
            'created_at' => $row['created_at']
        ];
    }

    return view('admin/transaksi', ['pembelian' => $pembelian]);

        return view('admin/transaksi', $data);
    }

    public function delete($id)
        {
            // Hapus transaksi dari tabel checkout
            $this->db->table('checkout')->where('id', $id)->delete();

            // Redirect balik ke halaman transaksi dengan flash message (opsional)
            return redirect()->to('/transaksi')->with('success', 'Transaksi berhasil dihapus.');
        }

        

}
