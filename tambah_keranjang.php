<?php
$conn = mysqli_connect("localhost","root","","rajaordersystem");

if(!$conn){
  die("Kesalahan basis data");
}


if(!isset($_POST['id'])){
  header("Location:index.php");
  exit;
}

$id = (int)$_POST['id'];

$cek = mysqli_query($conn,"SELECT * FROM keranjang WHERE id_produk=$id");

if(mysqli_num_rows($cek) > 0){
  mysqli_query($conn,"UPDATE keranjang SET qty = qty + 1 WHERE id_produk=$id");
}else{
  mysqli_query($conn,"INSERT INTO keranjang (id_produk, qty) VALUES ($id,1)");
}

header("Location:index.php");
exit;
