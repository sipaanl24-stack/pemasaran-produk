<?php

namespace App\Models;

use CodeIgniter\Model;

class CheckoutModel extends Model
{
    protected $table = 'checkout'; // nama tabel di database
    protected $primaryKey = 'id';  // kolom primary key
    protected $allowedFields = [
        'id_user',
        'cartItems',
        'pengiriman',
        'metode_pembayaran',
        'harga_total',
        'status',
        'waktu_dikirim',
        'created_at'
    ];


    // Kalau mau auto timestamps (created_at, updated_at)
    // protected $useTimestamps = true;
}
