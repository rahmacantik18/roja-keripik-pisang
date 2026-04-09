<?php
session_start();
if(!isset($_SESSION['login'])){
  header("Location:index.php");
  exit;
}

if(!isset($_GET['id'])){
  die("ID tidak ditemukan");
}

$conn = mysqli_connect("localhost","root","","rajaordersystem");
$id = $_GET['id'];

$q = mysqli_query($conn,"SELECT * FROM transaksi WHERE id='$id'");
if(mysqli_num_rows($q)==0){
  die("Data tidak ada");
}
$t = mysqli_fetch_assoc($q);
?>
<!DOCTYPE html>
<html>
<head>
<title>Struk Transaksi</title>
<style>
*{font-family:Segoe UI}
body{background:#f4f4f4;padding:20px}
.struk{
  background:#fff;
  max-width:420px;
  margin:auto;
  padding:20px;
  border-radius:14px
}
.row{display:flex;justify-content:space-between;margin:6px 0}
button{
  width:100%;
  padding:12px;
  margin-top:15px;
  background:#ffcc00;
  border:none;
  border-radius:10px;
  font-weight:bold
}
@media print{button{display:none}}
</style>
</head>
<body>

<div class="struk">
<h3 align="center">🍌 Roja Keripik Pisang</h3>
<hr>

<div class="row"><span>ID</span><span>#<?= $t['id'] ?></span></div>
<div class="row"><span>Tanggal</span><span><?= $t['tanggal'] ?></span></div>
<div class="row"><span>Status</span><span><?= $t['status'] ?></span></div>

<hr>
<div class="row"><b>Total</b><b>Rp <?= number_format($t['total']) ?></b></div>

<button onclick="window.print()">🖨 Cetak</button>
</div>

</body>
</html>
