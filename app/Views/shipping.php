<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Riwayat Pengiriman - TIBRA HARDWARE</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f0f4f8;
    }
    .card-box {
      background: #ffffff;
      border-radius: 15px;
      padding: 25px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
      margin-bottom: 30px;
    }
    .status-line {
      display: flex;
      justify-content: space-between;
      margin-top: 20px;
    }
    .status-step {
      text-align: center;
      flex: 1;
      position: relative;
    }
    .status-step::after {
      content: "";
      position: absolute;
      top: 12px;
      right: -50%;
      height: 4px;
      background: #5e84a2;
      width: 100%;
      z-index: -1;
    }
    .status-step:last-child::after {
      content: none;
    }
    .circle {
      width: 25px;
      height: 25px;
      background: #b0c4d4;
      border-radius: 50%;
      margin: 0 auto;
    }
    .circle.active {
      background: #5e84a2;
    }
    .circle.success {
      background: #198754;
    }

    .btn-selesai {
      background: #5e84a2;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 20px;
      font-weight: bold;
    }
  </style>
</head>
<body>

<div class="container my-5">
  <h3 class="text-center mb-4">Daftar Riwayat Pengiriman</h3>

  <?php if (isset($checkoutList) && count($checkoutList) > 0): ?>
    <?php foreach ($checkoutList as $checkout): ?>
      <div class="card-box">
        <div class="row">
          <div class="col-md-6">
            <p><strong>Produk:</strong></p>
            <ul>
              <?php foreach ($checkout['cartItems'] as $item): ?>
                <li>
                  <?= esc($item['nama_produk']) ?>
                  <?php if (isset($item['type_produk'])): ?>
                    (<?= esc($item['type_produk']) ?>)
                  <?php endif; ?> -
                  <?php if (!empty($item['diskon'])): ?>
                    <span class="text-danger text-decoration-line-through">Rp <?= number_format($item['harga_produk_asli']) ?></span>
                    <span class="text-success fw-bold">Rp <?= number_format($item['harga_produk']) ?></span>
                  <?php else: ?>
                    Rp <?= number_format($item['harga_produk']) ?>
                  <?php endif; ?>
                </li>
              <?php endforeach; ?>
            </ul>
            <p><strong>Metode:</strong> <?= strtoupper(esc($checkout['metode_pembayaran'] ?? '-')) ?></p>
            <p><strong>Ekspedisi:</strong> <?= strtoupper(esc($checkout['pengiriman'] ?? '-')) ?></p>
            <p><strong>Total:</strong> <span class="fw">Rp <?= number_format($checkout['harga_total']) ?></span></p>
            <p><strong>Tanggal Beli:</strong>
                <span class="fw">
                    <?= date('d-m-Y - H:i', strtotime($checkout['created_at'])) ?>
                </span>
            </p>

            <p><strong>Tanggal Diterima:</strong>
                <span class="fw">
                    <?= !empty($checkout['waktu_dikirim']) ? date('d-m-Y - H:i', strtotime($checkout['waktu_dikirim'])) : '-' ?>
                </span>
            </p>
          </div>
          <div class="col-md-6 text-center">
            <?php if (isset($checkout['cartItems'][0]['photo_produk'])): ?>
              <img src="/uploads/<?= esc($checkout['cartItems'][0]['photo_produk']) ?>" class="img-fluid rounded" style="width: 120px;" alt="Produk">
            <?php endif; ?>

            <!-- Garis Status -->
            <div class="status-line mt-4">
              <div class="status-step">
                <div class="circle <?= ($checkout['status'] == 'dikemas' || $checkout['status'] == 'dikirim' || $checkout['status'] == 'diterima') ? 'active' : '' ?>"></div>
                <p class="mt-2">Dikemas</p>
              </div>
              <div class="status-step">
                <div class="circle <?= ($checkout['status'] == 'dikirim' || $checkout['status'] == 'diterima') ? 'active' : '' ?>"></div>
                <p class="mt-2">Dikirim</p>
              </div>
              <div class="status-step">
                <div class="circle <?= ($checkout['status'] == 'diterima') ? 'success' : '' ?>"></div>
                <p class="mt-2">Diterima</p>
              </div>
            </div>

            <div class="mt-4">
              <?php if ($checkout['status'] === 'dikirim' && $checkout['allowReceived']): ?>
                  <form method="post" action="<?= base_url('/home/markAsReceived/' . $checkout['id']) ?>">
                      <button type="submit" class="btn btn-success mb-2">Sudah Diterima</button>
                  </form>
              <?php elseif ($checkout['status'] === 'dikirim'): ?>
                  <div class="text-muted">Dalam perjalanan...</div>
              <?php elseif ($checkout['status'] === 'diterima'): ?>
                  <div class="alert alert-success d-inline-block mb-2">Pesanan telah sampai</div>
                  <form method="post" action="<?= base_url('/home/deleteHistory/' . $checkout['id']) ?>" onsubmit="return confirm('Yakin ingin menghapus riwayat ini?');">
                      <button type="submit" class="btn btn-outline-danger btn-sm">Hapus Riwayat</button>
                  </form>
              <?php elseif ($checkout['status'] === 'dikemas'): ?>
                  <div class="text-muted">Menunggu pengiriman...</div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <div class="alert alert-info text-center">Belum ada transaksi pembelian.</div>
  <?php endif; ?>
</div>
<div class="text-center my-4">
  <a href="<?= base_url('/') ?>" class="btn btn-secondary">
    <i class="fas fa-arrow-left me-2"></i> Kembali ke Beranda
  </a>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
