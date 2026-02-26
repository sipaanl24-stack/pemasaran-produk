<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Shopping Cart</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container my-5">
  <h2><i class="fas fa-shopping-cart"></i> Keranjang Belanja</h2>
  <table class="table table-bordered table-striped mt-3">
    <thead class="thead-dark">
      <tr>
        <th>Produk</th>
        <th>Harga</th>
        <th>Jumlah</th>
        <th>Total</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
<?php foreach ($cart as $item): ?>
  <tr>
    <td><?= esc($item['nama_produk']) ?></td>
    <td>
      <?php if ($item['diskon'] > 0): ?>
        <span class="text-danger text-decoration-line-through">Rp <?= number_format($item['harga_produk'] / (1 - $item['diskon'] / 100), 0, ',', '.') ?></span><br>
        <span class="text-success fw-bold">Rp <?= number_format($item['harga_produk'], 0, ',', '.') ?></span><br>
        <span class="badge badge-danger">Diskon <?= $item['diskon'] ?>%</span>
      <?php else: ?>
        Rp <?= number_format($item['harga_produk'], 0, ',', '.') ?>
      <?php endif; ?>
    </td>
    <td><?= $item['qty'] ?></td>
    <td>Rp <?= number_format($item['harga_total'], 0, ',', '.') ?></td>
    <td>
      <a href="<?= base_url('cart/delete/' . $item['id_cart']) ?>" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Hapus</a>
    </td>
  </tr>
<?php endforeach; ?>
</tbody>

  </table>

  <div class="text-right">
    <h4>Total: <strong>Rp35.000</strong></h4>
    <?php
$totalAll = array_sum(array_column($cart, 'harga_total'));
?>
<div class="text-right">
  <h4>Total: <strong>Rp <?= number_format($totalAll, 0, ',', '.') ?></strong></h4>
  <button class="btn btn-success"><i class="fas fa-credit-card"></i> Checkout</button>
</div>

    <button class="btn btn-success"><i class="fas fa-credit-card"></i> Checkout</button>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

</body>
</html>
