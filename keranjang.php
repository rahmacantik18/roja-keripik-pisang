<?php
$conn = mysqli_connect("localhost","root","","rajaordersystem");
$data = mysqli_query($conn,"
SELECT k.*, p.nama_produk, p.harga 
FROM keranjang k 
JOIN produk p ON p.id=k.id_produk
");
$total=0;
?>
<!DOCTYPE html>
<html>
<head>
<title>Keranjang</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">
<h2>🛒 Keranjang Belanja</h2>

<div class="card">
<?php while($k=mysqli_fetch_assoc($data)){
$sub = $k['qty']*$k['harga'];
$total += $sub;
?>
<p>
<b><?= $k['nama_produk'] ?></b><br>
Qty: <?= $k['qty'] ?> |
Rp <?= number_format($sub) ?>
<a href="hapus_keranjang.php?id=<?= $k['id'] ?>">❌</a>
</p>
<?php } ?>

<hr>
<h3>Total: Rp <?= number_format($total) ?></h3>

<form action="checkout.php" method="post">
<button>Checkout</button>
</form>

<a href="index.php">⬅ Kembali</a>
</div>
</div>

</body>
</html>
