<?php
session_start();
if($_SESSION['role'] != 'admin'){
  header("Location:index.php"); exit;
}
$conn = mysqli_connect("localhost","root","","rajaordersystem");

$users = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM user"));
$trx   = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM transaksi"));
$omzet = mysqli_fetch_assoc(mysqli_query($conn,"
  SELECT SUM(total) AS total FROM transaksi
"));
?>
<h2>📊 Admin Dashboard</h2>
<div>Total User : <?= $users ?></div>
<div>Total Transaksi : <?= $trx ?></div>
<div>Total Omzet : Rp <?= number_format($omzet['total']) ?></div>
