<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Online - Roja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f8f9fa; }
        .order-container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .product-card { border: 1px solid #dee2e6; border-radius: 10px; padding: 15px; margin-bottom: 15px; }
        .quantity-btn { width: 30px; height: 30px; border: 1px solid #ddd; background: white; }
        .summary-box { background: white; border-radius: 10px; padding: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <nav class="navbar navbar-light bg-white shadow">
        <div class="container">
            <a class="navbar-brand text-danger" href="../index.php">
                <i class="fas fa-banana"></i> Roja Keripik Pisang
            </a>
            <a href="../index.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </nav>
    
    <div class="order-container">
        <h1 class="text-center mb-4">Pesan Keripik Pisang Roja</h1>
        
        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-shopping-basket"></i> Pilih Produk</h5>
                    </div>
                    <div class="card-body">
                        <!-- Product list akan diisi JavaScript -->
                        <p class="text-center">Loading produk...</p>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-user"></i> Data Diri</h5>
                    </div>
                    <div class="card-body">
                        <form id="orderForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>Nama Lengkap *</label>
                                    <input type="text" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>WhatsApp *</label>
                                    <input type="tel" class="form-control" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label>Alamat Lengkap *</label>
                                <textarea class="form-control" rows="3" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="fas fa-check-circle"></i> Buat Pesanan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="summary-box">
                    <h4><i class="fas fa-receipt"></i> Ringkasan</h4>
                    <div class="mt-4">
                        <p>Subtotal: <strong class="float-end">Rp 0</strong></p>
                        <p>Ongkir: <strong class="float-end">Rp 15.000</strong></p>
                        <hr>
                        <h5>Total: <strong class="float-end text-danger">Rp 15.000</strong></h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Simple JavaScript untuk order system
        alert("Form pemesanan siap digunakan! Lengkapi dengan backend PHP sesuai kebutuhan.");
    </script>
</body>
</html>