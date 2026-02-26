<?php 
$session = \Config\Services::session();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Profile - TIBRA HARDWARE</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f8f9fa;
    }
    .profile-card {
      max-width: 800px;
      margin: 30px auto;
      padding: 20px;
      background: white;
      border-radius: 8px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold" href="<?= base_url() ?>">TIBRA HARDWARE</a>
    </div>
  </nav>

  <!-- Profile Content -->
  <div class="container">
    <?php if(session()->getFlashdata('message')): ?>
      <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        <?= session()->getFlashdata('message') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>
    
    <div class="profile-card">
      <div class="d-flex justify-content-between align-items-center">
        <h3 class="mb-4">Profile Information</h3>
      </div>

      <form action="<?= base_url('profile/update') ?>" method="post">
        <?= csrf_field() ?>
        
        <div class="mb-3">
          <label class="form-label">Full Name</label>
          <input type="text" class="form-control" name="fullname" value="<?= esc($session->get('fullname') ?? '') ?>">
        </div>

        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" name="email" value="<?= esc($session->get('email') ?? '') ?>">
          <small class="text-muted">Pastikan email aktif dan valid</small>
        </div>


        <div class="mb-3">
          <label class="form-label">Phone Number</label>
          <input type="text" class="form-control" name="phone" value="<?= esc($session->get('no_telepon') ?? '') ?>">
        </div>

        <div class="mb-3">
          <label class="form-label">Address</label>
          <textarea class="form-control" name="address" rows="3"><?= esc($session->get('address') ?? '') ?></textarea>
        </div>
        
        <div class="row mb-3">
          <div class="col-md-6">
            <label class="form-label">Current Password</label>
            <input type="password" class="form-control" name="current_password" placeholder="Masukkan password saat ini">
          </div>
          <div class="col-md-6">
            <label class="form-label">Change Password (Optional)</label>
            <input type="password" class="form-control" name="confirm_password" placeholder="Masukkan password baru">
          </div>
        </div>
        
        <div class="mb-4">
          <label class="form-label">Re-Type New Password</label>
          <input type="password" class="form-control" name="new_password" placeholder="Ulangi password">
          <small class="text-muted">Kosongkan jika tidak ingin mengganti password</small>
        </div>
        
        <div class="d-grid mb-2">
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </form>
      
      <?php
        $role = $session->get('role');
        $backUrl = ($role === 'Admin') ? base_url('dashboard') : base_url('/');
      ?>
      <a href="<?= $backUrl ?>">
        <button class="btn btn-danger w-100">KEMBALI</button>
      </a>
    </div>
  </div>

  <!-- Footer -->
  <footer class="bg-dark text-white text-center p-3 mt-5">
    <p>© 2025 TIBRA HARDWARE. All rights reserved.</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
