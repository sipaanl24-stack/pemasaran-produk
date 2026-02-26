<?php

namespace App\Controllers;
use App\Models\ProdukModel;
use App\Models\DiskonModel;
use App\Models\UserModel;
use App\Models\PembelianModel;
use App\Models\CartModel;
use App\Models\CheckoutModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use CodeIgniter\Controller;
use Config\Database;


class AdminController extends BaseController
{
    protected $produkModel;
    protected $diskonModel;
    protected $userModel;
    protected $cartModel;
     protected $db;

    protected $id_user;
    
    public function __construct()
    {
        $this->db = Database::connect();
        $this->produkModel = new \App\Models\ProdukModel();
        $this->diskonModel = new DiskonModel();
        $this->userModel = new UserModel();
        $this->cartModel = new CartModel();
        $this->checkoutModel = new CheckoutModel();
        helper(['form', 'url']);
        $this->id_user = session()->get('id_user');
    }

    public function index()
    {
        $data['produk'] = $this->produkModel->findAll();
        
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        if(session()->get('role') !== 'Admin'){
            return redirect()->to('/')->with('error', 'Halaman tidak ditemukan');
        }

        $db = \Config\Database::connect();
        $data['log'] = $db->table('log')->orderBy('created_at', 'ASCN')->get()->getResultArray();

        return view('Admin/index.php', $data);
    }

    public function produk()
    {
        if(session()->get('role') !== 'Admin'){
            return redirect()->to('/')->with('error', 'Halaman tidak ditemukan');
        }
        $data['produk'] = $this->produkModel->findAll();
        return view('Admin/produk.php', $data);
    }

    public function diskon()
    {
        if(session()->get('role') !== 'Admin'){
            return redirect()->to('/')->with('error', 'Halaman tidak ditemukan');
        }
        // Ambil data produk dan diskon
        $data['produk'] = $this->produkModel->findAll();
        $data['diskon'] = $this->diskonModel->getDiskonWithProduk();
        // Kirim data ke view
        return view('Admin/discount.php', $data);
    }
    

    public function user()
    {
        if(session()->get('role') !== 'Admin'){
            return redirect()->to('/')->with('error', 'Halaman tidak ditemukan');
        }
        $data['user'] = $this->userModel->findAll();
        return view('Admin/user.php',$data);
    }

    public function update_user($id)
    {
        if(!$this->validate([
            'fullname' => 'required',
            'email' => 'required'
        ])){
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->userModel->update($id,[
            'fullname' => $this->request->getPost('fullname'),
            'email' => $this->request->getPost('email'),
            'role' => $this->request->getPost('role'),
        ]);
        return redirect()->to('/user')->with('success', 'User berhasil diUpdate.');
    }

    public function delete_user($id)
    {
        $user = $this->userModel->find($id);
        $this->userModel->delete($id);
        return redirect()->to('/user')->with('success', 'Produk berhasil dihapus.');
    }

    // public function transaksi()
    // {

    //     $keyword = $this->request->getGet('keyword');
    //     $tanggal_awal = $this->request->getGet('tanggal_awal');
    //     $tanggal_akhir = $this->request->getGet('tanggal_akhir');

    //     $builder = $this->db->table('transaksi');
    //     $builder->select('transaksi.*, user.fullname, user.email');
    //     $builder->join('user', 'user.id_user = transaksi.id_user');

    //     if ($tanggal_awal) {
    //         $builder->where('DATE(transaksi.created_at) >=', $tanggal_awal);
    //     }
    //     if ($tanggal_akhir) {
    //         $builder->where('DATE(transaksi.created_at) <=', $tanggal_akhir);
    //     }

    //     $result = $builder->get()->getResultArray();

    //     $filtered = [];
    //     foreach ($result as $row) {
    //         $cartItems = json_decode($row['produk'], true); // Atau 'cartItems' jika itu nama kolomnya

    //         if (is_array($cartItems)) {
    //             // Filter keyword jika ada
    //             $match = false;

    //             if ($keyword) {
    //                 foreach ($cartItems as $item) {
    //                     if (stripos($item['nama_produk'], $keyword) !== false) {
    //                         $match = true;
    //                         break;
    //                     }
    //                 }
    //             } else {
    //                 $match = true;
    //             }

    //             if ($match) {
    //                 $row['cartItems'] = $cartItems;
    //                 $filtered[] = $row;
    //             }
    //         }
    //     }

    //     return view('admin/transaksi', [
    //         'pembelian' => $filtered,
    //         'keyword' => $keyword,
    //         'tanggal_awal' => $tanggal_awal,
    //         'tanggal_akhir' => $tanggal_akhir
    //     ]);
    // }

    public function store()
    {
        if (!$this->validate([
            'nama_produk'    => 'required',
            'harga_produk'   => 'required|numeric',
            'tahun_pembuatan'=> 'required|numeric|exact_length[4]',
            'photo_produk'   => 'max_size[photo_produk,2048]|is_image[photo_produk]|mime_in[photo_produk,image/jpg,image/jpeg,image/png]'
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Upload photo
        $filePhoto = $this->request->getFile('photo_produk');
        if ($filePhoto && $filePhoto->isValid() && !$filePhoto->hasMoved()) {
            $newName = $filePhoto->getRandomName();
            $filePhoto->move('uploads/', $newName);
        } else {
            $newName = null;
        }
        $nama_produk = $this->request->getPost('nama_produk');
        $this->produkModel->save([
            'nama_produk'     => $nama_produk,
            'harga_produk'    => $this->request->getPost('harga_produk'),
            'deskripsi_produk'=> $this->request->getPost('deskripsi_produk'),
            'merk_produk'     => $this->request->getPost('merk_produk'),
            'type_produk'     => $this->request->getPost('type_produk'),
            'tahun_pembuatan' => $this->request->getPost('tahun_pembuatan'),
            'jumlah'          => $this->request->getPost('jumlah'),
            'photo_produk'    => $newName
        ]);

        $db = \Config\Database::connect();
        $db->table('log')->insert([
            'id_user'   => session()->get('id_user'),
            'fullname'  => session()->get('fullname'),
            'activity'  => 'Telah Menambahkan Produk ' . $nama_produk,
            'created_at'=> date('Y-m-d H:i:s')
        ]);
        
        return redirect()->to('/produk')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update($id)
    {
        $produkLama = $this->produkModel->find($id);

        // ---------- Validasi ----------
        if (! $this->validate([
            'nama_produk'     => 'required',
            'harga_produk'    => 'required|numeric',
            'tahun_pembuatan' => 'required|numeric|exact_length[4]',
            'photo_produk'    => 'max_size[photo_produk,2048]|is_image[photo_produk]|mime_in[photo_produk,image/jpg,image/jpeg,image/png]'
        ])) {
            return redirect()->back()
                            ->withInput()
                            ->with('errors', $this->validator->getErrors());
        }

        $filePhoto = $this->request->getFile('photo_produk');
        $oldPhoto  = $this->request->getPost('old_photo_produk');

        // ---------- Upload baru ----------
        if ($filePhoto && $filePhoto->isValid() && !$filePhoto->hasMoved()) {

            $newName    = $filePhoto->getRandomName();
            $uploadPath = FCPATH . 'uploads';

            if (! is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $filePhoto->move($uploadPath, $newName);

            // hapus foto lama kalau bukan default
            if ($oldPhoto && $oldPhoto !== 'default.png' && file_exists($uploadPath . '/' . $oldPhoto)) {
                unlink($uploadPath . '/' . $oldPhoto);
            }

        } else {
            // tidak ada upload baru
            $newName = $oldPhoto;
        }

        // ---------- Simpan ke DB ----------
        $this->produkModel->update($id, [
            'nama_produk'      => $this->request->getPost('nama_produk'),
            'harga_produk'     => $this->request->getPost('harga_produk'),
            'deskripsi_produk' => $this->request->getPost('deskripsi_produk'),
            'merk_produk'      => $this->request->getPost('merk_produk'),
            'type_produk'      => $this->request->getPost('type_produk'),
            'tahun_pembuatan'  => $this->request->getPost('tahun_pembuatan'),
            'jumlah'           => $this->request->getPost('jumlah'),
            'photo_produk'     => $newName
        ]);

        return redirect()->to('/produk')->with('success', 'Data produk berhasil diperbarui');
    }


    public function delete($id)
    {
        $produk = $this->produkModel->find($id);
        $nama_produk = $produk['nama_produk'] ?? 'Unknown Produk';
        $nama_produk = $this->request->getPost('nama_produk');
        $db = \Config\Database::connect();
        $db->table('log')->insert([
            'id_user'   => session()->get('id_user'),
            'fullname'  => session()->get('fullname'),
            'activity'  => 'Telah Menghapus Produk ' . $nama_produk,
            'created_at'=> date('Y-m-d H:i:s')
        ]);
        if ($produk && $produk['photo_produk'] && file_exists('uploads/' . $produk['photo_produk'])) {
            unlink('uploads/' . $produk['photo_produk']);
        }

        $this->produkModel->delete($id);
        return redirect()->to('/produk')->with('success', 'Produk berhasil dihapus.');
    }


    public function export()
    {
        $db = \Config\Database::connect();

        $builder = $db->table('checkout')
            ->select('checkout.*, user.fullname, user.email')
            ->join('user', 'user.id_user = checkout.id_user');

        $keyword = $this->request->getGet('keyword');
        $tanggal_awal = $this->request->getGet('tanggal_awal');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir');

        if ($keyword) {
            $builder->like('user.fullname', $keyword);
        }

        if ($tanggal_awal && $tanggal_akhir) {
            $builder->where('checkout.created_at >=', $tanggal_awal . ' 00:00:00');
            $builder->where('checkout.created_at <=', $tanggal_akhir . ' 23:59:59');
        }

        $checkoutData = $builder->get()->getResultArray();

        // Buat array untuk export
        $data = [];
        foreach ($checkoutData as $row) {
            $items = json_decode($row['cartItems'], true) ?? [];
            $total = 0;
            $produkList = [];
            foreach ($items as $item) {
                $produkList[] = $item['nama_produk'] . " ({$item['qty']}x)";
                $total += $item['harga_produk'] * $item['qty'];
            }

            $data[] = [
                'Nama' => $row['fullname'],
                'Email' => $row['email'],
                'Produk' => implode(", ", $produkList),
                'Metode Pembayaran' => $row['metode_pembayaran'],
                'Pengiriman' => $row['pengiriman'],
                'Total Harga' => $total,
                'Tanggal' => $row['created_at']
            ];
            $db = \Config\Database::connect();
            $db->table('log')->insert([
                'id_user'   => session()->get('id_user'),
                'fullname'  => session()->get('fullname'),
                'activity'  => 'Telah Mengexport Laporan ',
                'created_at'=> date('Y-m-d H:i:s')
            ]);
        }

        // Export ke Excel
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=report_transaksi.xls");

        echo "<table border='1'>";
        echo "<tr>";
        foreach (array_keys($data[0]) as $header) {
            echo "<th>$header</th>";
        }
        echo "</tr>";

        foreach ($data as $row) {
            echo "<tr>";
            foreach ($row as $value) {
                echo "<td>" . htmlspecialchars($value) . "</td>";
            }
            echo "</tr>";
        }

        echo "</table>";
        exit;
    }

    public function pengiriman()
    {
        $checkoutModel = new \App\Models\CheckoutModel();
        $checkoutList = $this->checkoutModel
        ->select('checkout.*, user.fullname')
        ->join('user', 'user.id_user = checkout.id_user')
        ->where('checkout.status', 'dikemas')
        ->findAll();
        

        foreach ($checkoutList as &$checkout) {
            $checkout['cartItems'] = json_decode($checkout['cartItems'], true);
        }

        return view('Admin/pengiriman', ['checkoutList' => $checkoutList]);
    }

    public function kirim($id)
    {
        $checkoutModel = new \App\Models\CheckoutModel();

        // Ambil data checkout berdasarkan ID
        $checkout = $checkoutModel->find($id);

        if (!$checkout) {
            return redirect()->to('/pengiriman')->with('error', 'Data checkout tidak ditemukan.');
        } 

        // Cek apakah status saat ini sudah dikirim
        if ($checkout['status'] === 'dikirim') {
            return redirect()->to('/pengiriman')->with('info', 'Pesanan sudah dalam status dikirim.');
        }

        // Jalankan update hanya jika ada perubahan
        $updateData = [];

        if ($checkout['status'] !== 'dikirim') {
            $updateData['status'] = 'dikirim';
            $updateData['waktu_dikirim'] = date('Y-m-d H:i:s');
        }

        if (!empty($updateData)) {
            $checkoutModel->update($id, $updateData);
            $db = \Config\Database::connect();
            $db->table('log')->insert([
                'id_user'   => session()->get('id_user'),
                'fullname'  => session()->get('fullname'),
                'activity'  => 'Telah Mengirim Pesanan ',
                'created_at'=> date('Y-m-d H:i:s')
            ]);
            return redirect()->to('/pengiriman')->with('success', 'Pesanan berhasil dikirim!');
        } else {
            return redirect()->to('/pengiriman')->with('warning', 'Tidak ada perubahan data.');
        }
    }

}
