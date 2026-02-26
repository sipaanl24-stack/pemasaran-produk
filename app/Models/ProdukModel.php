<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id_produk';
    protected $allowedFields = [
        'nama_produk',
        'harga_produk',
        'deskripsi_produk',
        'merk_produk',
        'type_produk',
        'tahun_pembuatan',
        'jumlah',
        'photo_produk',
        'stok_produk',
        'disokon'

    ];
    
    public function getProdukWithDiskon()
    {
        return $this->db->table('produk')
            ->select('produk.*, diskon.diskon, diskon.harga_akhir')
            ->join('diskon', 'diskon.id_produk = produk.id_produk', 'left')
            ->get()->getResultArray();
    }

    protected $useTimestamps = false;   
}
