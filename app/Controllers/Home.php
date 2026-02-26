<?php

namespace App\Controllers;
use App\Models\ProdukModel;
use App\Models\DiskonModel;
use App\Models\UserModel;
use App\Models\PembelianModel;
use App\Models\CartModel;
use App\Models\CheckoutModel;


class Home extends BaseController
{
    protected $produkModel;
    protected $diskonModel;
    protected $userModel;
    protected $cartModel;
    protected $id_user;
    protected $checkoutModel;

    public function __construct()
    {
        $this->produkModel = new \App\Models\ProdukModel();
        $this->diskonModel = new DiskonModel();
        $this->userModel = new UserModel();
        $this->cartModel = new CartModel();
        $this->checkoutModel = new CheckoutModel();
        helper(['form', 'url']);
        $this->id_user = session()->get('id_user');
    }

    public function index(): string
    {
        $data['cart'] = $this->cartModel->where('id_user', $this->id_user)->findAll();
        
        $produkModel = new \App\Models\ProdukModel();
        
             
        $data['produkTerbatas'] = $produkModel
            ->where('jumlah <', 10)
            ->findAll();

            $data['produk'] = $this->produkModel->getProdukWithDiskon();
            $diskonModel = new \App\Models\DiskonModel();
            $data['produkDiskon'] = $diskonModel->select('diskon.*, produk.nama_produk, produk.photo_produk, produk.merk_produk, produk.type_produk, produk.harga_produk')
            ->join('produk', 'produk.id_produk = diskon.id_produk')
            ->findAll();


       
        $data['produk'] = $produkModel->findAll();  
    
        return view('index', $data);
    } 

    public function kategori()
    {
        $produkModel = new ProdukModel();
        $keyword = $this->request->getGet('keyword');
    
        if ($keyword) {
            $produk = $produkModel->like('nama_produk', $keyword)
                                  ->orLike('merk_produk', $keyword)
                                  ->orLike('type_produk', $keyword)
                                  ->findAll();
        } else {
            $produk = $produkModel->findAll();
        }
    
        // Tambah data diskon ke setiap produk
        $diskonModel = new \App\Models\DiskonModel(); // pastikan model ini ada
        foreach ($produk as &$item) {
            $diskon = $diskonModel->where('id_produk', $item['id_produk'])->first();
            if ($diskon) {
                $item['diskon'] = $diskon['diskon'];
                $item['harga_akhir'] = $diskon['harga_akhir'];
            } else {
                $item['diskon'] = null;
                $item['harga_akhir'] = null;
            }
        }
        unset($item);
    
        $data = [
            'produk' => $produk,
            'keyword' => $keyword
        ];
        $data['cart'] = $this->cartModel->where('id_user', $this->id_user)->findAll();
    
        return view('kategori', $data);
    }

    public function about(): string
    {
        return view('about');
    }

    public function detail($id = null): string
    {
        if ($id === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('ID Produk tidak ditemukan.');
        } 

        $produkModel = new ProdukModel();
        $diskonModel = new DiskonModel();

        $produk = $produkModel->find($id);
        if (!$produk) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Produk tidak ditemukan.");
        }

        // Cek diskon
        $diskon = $diskonModel->where('id_produk', $id)->first();
        if ($diskon) {
            $produk['harga_akhir'] = $diskon['harga_akhir'];
            $produk['diskon'] = $diskon['diskon'];
        } else {
            $produk['harga_akhir'] = $produk['harga_produk'];
            $produk['diskon'] = 0;
        }

        return view('detail', ['produk' => $produk]);
    }


    public function history()
    {
        $checkout = session()->get('last_checkout');

        if (!$checkout) {
            return redirect()->to(base_url('/'))->with('error', 'Riwayat tidak ditemukan.');
        }

        // WAJIB PAKAI ['checkout' => $checkout]
        return view('history', ['checkout' => $checkout]);
    }

    public function cart()
    {
        $cartModel = new CartModel();
        $data['cart'] = $cartModel->findAll();
        return view('cart/index', $data); // sesuaikan jika filenya ada di views/cart/index.php
    }

    public function shopnow()
    {
        $id_user = session()->get('id_user');

        if (!$id_user) {
            return redirect()->to('/login')->with('error', 'Silakan login untuk checkout');
        }

        $db = \Config\Database::connect();
        $diskonModel = new DiskonModel();

        // Ambil cart + produk
        $cartItems = $db->table('cart')
            ->select('cart.id_cart, cart.id_user, cart.id_produk, cart.qty, produk.nama_produk, produk.photo_produk, produk.type_produk, produk.harga_produk')
            ->join('produk', 'cart.id_produk = produk.id_produk')
            ->where('cart.id_user', $id_user)
            ->get()
            ->getResultArray();

        if (empty($cartItems)) {
            return redirect()->to('/')->with('error', 'Keranjang Anda kosong');
        }

        // Hitung harga diskon jika ada
        foreach ($cartItems as &$item) {
            $diskon = $diskonModel->getByProduk($item['id_produk']);
            if ($diskon) {
                $item['harga_akhir'] = $diskon['harga_akhir'];
                $item['diskon'] = $diskon['diskon'];
            } else {
                $item['harga_akhir'] = $item['harga_produk'];
                $item['diskon'] = 0;
            }

            $item['harga_total'] = $item['qty'] * $item['harga_akhir'];
        }

        return view('shopnow', [
            'cartItems' => $cartItems
        ]);
    }

    public function finishPayment()
    {
        $session = session();
        $id_user = $session->get('id_user');

        $diskonModel = new DiskonModel();
        $cartItems = $this->cartModel->where('id_user', $id_user)->findAll();

        foreach ($cartItems as $item) {
            $produk = $this->produkModel->find($item['id_produk']);
            if (!$produk) continue;

            // Tambahkan detail produk
            $item['photo_produk'] = $produk['photo_produk'];
            $item['nama_produk'] = $produk['nama_produk'];
            $item['type_produk'] = $produk['type_produk'];

            // Cek diskon
            $diskon = $diskonModel->getByProduk($item['id_produk']);
            if ($diskon) {
                $item['harga_produk_asli'] = $produk['harga_produk'];
                $item['harga_produk'] = $diskon['harga_akhir'];
                $item['diskon'] = $diskon['diskon'];
            } else {
                $item['harga_produk'] = $produk['harga_produk'];
                $item['diskon'] = 0;
            }

            // Hitung total harga
            $item['harga_total'] = $item['qty'] * $item['harga_produk'];

            // Kurangi stok produk
            $newQty = $produk['jumlah'] - $item['qty'];
            if ($newQty < 0) $newQty = 0;
            $this->produkModel->update($item['id_produk'], ['jumlah' => $newQty]);

            // Simpan checkout untuk satu produk ini
            $this->checkoutModel->insert([
                'id_user'            => $id_user,
                'cartItems'          => json_encode([$item]), // hanya satu item
                'pengiriman'         => $this->request->getPost('shipping'),
                'metode_pembayaran'  => $this->request->getPost('payment'),
                'harga_total'        => $item['harga_total'],
                'status'             => 'dikemas',
                'created_at'         => date('Y-m-d H:i:s')
            ]);
        }

        // Kosongkan keranjang
        $this->cartModel->where('id_user', $id_user)->delete();

        return redirect()->to('/shipping');
    }


    public function shipping()
    {
        $session = session();
        $id_user = $session->get('id_user');

        // Ambil semua riwayat checkout
        $checkoutList = $this->checkoutModel
            ->where('id_user', $id_user)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $now = time();

        foreach ($checkoutList as &$checkout) {
            $checkout['cartItems'] = json_decode($checkout['cartItems'], true);

            $createdAt = strtotime($checkout['created_at']);

            // Simulasi tombol "Sudah Diterima" aktif setelah 10–30 detik setelah dikirim
            if ($checkout['status'] === 'dikirim') {
                $dikirimTime = strtotime($checkout['waktu_dikirim']);
                $secondsSinceDikirim = $now - $dikirimTime;

                $randomReceiveDelay = 10 + rand(0, 20); // 10–30 detik
                $checkout['allowReceived'] = $secondsSinceDikirim >= $randomReceiveDelay;
            } else {
                $checkout['allowReceived'] = false;
            }
        }

        return view('shipping', ['checkoutList' => $checkoutList]);
    }


    public function setDelivered($id_checkout)
    {
        // Ubah status jadi 'diterima'
        $this->checkoutModel->update($id_checkout, ['status' => 'diterima']);
        return redirect()->to('/shipping')->with('success', 'Pesanan telah ditandai sebagai diterima.');
    }
    
    public function deleteHistory($id_checkout)
    {
        $checkout = $this->checkoutModel->find($id_checkout);

        if ($checkout && $checkout['status'] === 'diterima') {
            $this->checkoutModel->delete($id_checkout);
            return redirect()->to('/shipping')->with('success', 'Riwayat berhasil dihapus.');
        }

        return redirect()->to('/shipping')->with('error', 'Tidak bisa menghapus riwayat sebelum diterima.');
    }

}