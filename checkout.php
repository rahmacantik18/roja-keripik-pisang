<?php
$conn = mysqli_connect("localhost","root","","rajaordersystem");

$q = mysqli_query($conn,"
SELECT k.*, p.harga 
FROM keranjang k 
JOIN produk p ON p.id=k.id_produk
");

$total=0;
while($d=mysqli_fetch_assoc($q)){
  $total += $d['qty']*$d['harga'];
}

mysqli_query($conn,"
INSERT INTO transaksi(tanggal,total,status)
VALUES (NOW(),$total,'Menunggu Pembayaran')
");

$id_transaksi = mysqli_insert_id($conn);

$q = mysqli_query($conn,"
SELECT k.*, p.harga 
FROM keranjang k 
JOIN produk p ON p.id=k.id_produk
");

while($d=mysqli_fetch_assoc($q)){
mysqli_query($conn,"
INSERT INTO transaksi_detail
(id_transaksi,id_produk,qty,harga)
VALUES ($id_transaksi,{$d['id_produk']},{$d['qty']},{$d['harga']})
");
}

mysqli_query($conn,"DELETE FROM keranjang");
header("Location:index.php");
$id_user = $_SESSION['id_user'];
