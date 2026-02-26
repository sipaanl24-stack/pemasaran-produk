<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>TIBRA - PRODUCT</title>

    <!-- Custom fonts for this template-->
    <link href="admin/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="admin/css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="dashboard">
                <div class="sidebar-brand-text mx-3">TIBRA <sup>v1.00</sup></div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="dashboard">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Interface
            </div>

            <!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item active">
                <a class="nav-link" href="#" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true"
                    aria-controls="collapseTwo">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Data Setting</span>
                </a>
                <div id="collapseTwo" class="collapse show" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">List Data:</h6>
                        <a class="collapse-item" href="produk">Produk</a>
                        <a class="collapse-item" href="diskon">Discount</a>
                        <a class="collapse-item" href="user">User</a>
                        <a class="collapse-item active" href="report">Report</a>
                        <a class="collapse-item" href="pengiriman">Pengiriman</a>
                    </div>
                </div>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?= session()->get('fullname'); ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="<?= base_url('profile') ?>">Profile</a></li>
                            <li><a class="dropdown-item" href="dashboard">Activity Log</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="login">Logout</a></li>
                        </ul>
                        </li>
                    </ul>
                </nav>
                <!-- Begin Page Content -->
                <div class="container-fluid">

            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-3">
                <h1 class="h3 mb-0 text-gray-800">Penjualan</h1>
            </div>

            <!-- Form Search & Filter -->
            <form class="mb-3" method="get" action="">
                <div class="form-row">
                    <div class="col-md-3 mb-2">
                        <input type="text" name="keyword" class="form-control" placeholder="Cari Barang..." value="<?= esc($_GET['keyword'] ?? '') ?>">
                    </div>

                    <div class="col-md-3 mb-2">
                        <button type="submit" class="btn btn-primary btn-block">Search</button>
                    </div>
                </div>
            </form>

            <!-- Content Row -->
            <div class="row">
                <div class="container my-3">
                    <div class="card shadow-lg">
                        <div class="card-body">
                            <div style="max-height: 400px; overflow-y: auto;">
                                <table class="table table-bordered table-hover table-striped align-middle">
                                    <thead class="table-primary">
                                        <tr class="text-center">
                                            <th scope="col">No</th>
                                            <th scope="col">Nama</th>
                                            <th scope="col">Email</th>
                                            <th scope="col">Produk</th>
                                            <th scope="col">Metode</th>
                                            <th scope="col">Pengiriman</th>
                                            <th scope="col">Total</th>
                                            <th scope="col">Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($pembelian)): ?>
                                            <?php foreach ($pembelian as $i => $row): ?>
                                                <tr>
                                                    <td><?= $i + 1 ?></td>
                                                    <td><?= esc($row['fullname']) ?></td>
                                                    <td><?= esc($row['email']) ?></td>
                                                    <td>
                                                        <ul class="mb-0">
                                                        <?php if (!empty($row['items'])): ?>
                                                            <?php foreach ($row['items'] as $item): ?>
                                                                <li><?= esc($item['nama_produk']) ?> (<?= esc($item['qty']) ?>x)</li>
                                                            <?php endforeach; ?>
                                                        <?php else: ?>
                                                            <li><em>Tidak ada item</em></li>
                                                        <?php endif; ?>
                                                        </ul>
                                                    </td>
                                                    <td><?= esc($row['metode_pembayaran']) ?></td>
                                                    <td><?= esc($row['pengiriman']) ?></td>
                                                    <td>Rp <?= number_format($row['harga_total'], 0, ',', '.') ?></td>
                                                    <td><?= date('Y-m-d H:i', strtotime($row['created_at'])) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="8" class="text-center text-danger">Penjualan tidak ditemukan.</td>
                                                    </tr>
                                                <?php endif; ?>
                                                </tbody>
                                        </table>
                                    </div>
                                </div>
                                <?php if (!empty($pembelian)): ?>
                                            <?php
                                                $exportUrl = base_url('admincontroller/export') . '?' . http_build_query([
                                                    'keyword' => $_GET['keyword'] ?? '',
                                                    'tanggal_awal' => $_GET['tanggal_awal'] ?? '',
                                                    'tanggal_akhir' => $_GET['tanggal_akhir'] ?? '',
                                                ]);
                                            ?>
                                            <div style="margin-left:20px;"><a href="<?= $exportUrl ?>" class="btn btn-success mb-3">Export Excel</a></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        </div>
                <!-- End of container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; TIBRA HARDWARE 2025</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="<?= base_url('logout') ?>">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL -->
    <div class="modal fade" id="modalUser" tabindex="-1" role="dialog" aria-labelledby="modalUserLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="simpan_diskon.php" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalUserLabel">Edit User</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="harga">Nama</label>
                            <input type="text" class="form-control" name="harga" id="harga" required>
                        </div>
                        <div class="form-group">
                            <label for="harga">Email</label>
                            <input type="email" class="form-control" name="harga" id="harga" required>
                        </div>
                        <div class="form-group">
                            <label for="kategori">Type</label>
                            <select class="form-control" name="kategori" id="kategori" required>
                                <option value="" disabled selected>Pilih Kategori</option>
                                <option value="Keyboard">Customer</option>
                                <option value="Mouse">Admin</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="admin/vendor/jquery/jquery.min.js"></script>
    <script src="admin/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="admin/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="admin/js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="admin/vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="admin/js/demo/chart-area-demo.js"></script>
    <script src="admin/js/demo/chart-pie-demo.js"></script>

</body>

</html>
