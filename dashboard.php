<?php
session_start();
if(!isset($_SESSION['admin'])) header('Location: login.php');

require_once '../includes/OrderSystem.php';
$os = new OrderSystem();
$orders = $os->getOrders();
$stats = $os->getStats();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Roja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f8f9fa; }
        .sidebar {
            background: #343a40;
            color: white;
            min-height: 100vh;
            padding: 20px 0;
        }
        .sidebar a {
            color: #adb5bd;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            transition: 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
            color: white;
            background: rgba(255,255,255,0.1);
        }
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .stat-icon {
            font-size: 2.5rem;
            color: #d32f2f;
        }
        .navbar-admin {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 p-0 sidebar">
                <div class="text-center mb-4">
                    <i class="fas fa-banana fa-3x mb-3"></i>
                    <h5>Roja Admin</h5>
                    <small class="text-muted"><?= $_SESSION['admin_name'] ?></small>
                </div>
                <nav>
                    <a href="dashboard.php" class="active">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <a href="orders.php">
                        <i class="fas fa-shopping-cart"></i> Pesanan
                    </a>
                    <a href="products.php">
                        <i class="fas fa-box"></i> Produk
                    </a>
                    <a href="customers.php">
                        <i class="fas fa-users"></i> Pelanggan
                    </a>
                    <a href="../index.php" class="mt-5">
                        <i class="fas fa-external-link-alt"></i> Website
                    </a>
                    <a href="logout.php">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </nav>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-10 p-0">
                <!-- Navbar -->
                <nav class="navbar navbar-admin">
                    <div class="container-fluid">
                        <span class="navbar-brand">
                            <i class="fas fa-calendar-alt"></i> <?= date('d F Y') ?>
                        </span>
                        <div>
                            <i class="fas fa-user-circle"></i> <?= $_SESSION['admin_name'] ?>
                        </div>
                    </div>
                </nav>
                
                <!-- Content -->
                <div class="p-4">
                    <h3 class="mb-4">Dashboard Admin</h3>
                    
                    <!-- Stats -->
                    <div class="row">
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <div class="h2"><?= $stats['total'] ?? 0 ?></div>
                                        <div>Pesanan Hari Ini</div>
                                    </div>
                                    <div class="stat-icon">
                                        <i class="fas fa-shopping-cart"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <div class="h2">Rp 0</div>
                                        <div>Pendapatan Hari Ini</div>
                                    </div>
                                    <div class="stat-icon">
                                        <i class="fas fa-money-bill-wave"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <div class="h2">0</div>
                                        <div>Pelanggan Baru</div>
                                    </div>
                                    <div class="stat-icon">
                                        <i class="fas fa-user-plus"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <div class="h2">8</div>
                                        <div>Total Produk</div>
                                    </div>
                                    <div class="stat-icon">
                                        <i class="fas fa-box"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Recent Orders -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-history"></i> Pesanan Terbaru</h5>
                        </div>
                        <div class="card-body">
                            <?php if(!empty($orders)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Kode Pesanan</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th>Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($orders as $order): ?>
                                        <tr>
                                            <td><?= $order['order_code'] ?></td>
                                            <td>Rp <?= number_format($order['total'], 0, ',', '.') ?></td>
                                            <td><span class="badge bg-secondary">Pending</span></td>
                                            <td><?= date('d M Y', strtotime($order['created_at'])) ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <?php else: ?>
                            <p class="text-muted text-center py-4">Belum ada pesanan</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>