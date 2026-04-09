<?php
session_start();
if(!isset($_SESSION['login'])){ header("Location:index.php"); exit; }
$conn = mysqli_connect("localhost","root","","rajaordersystem");

if(isset($_POST['update'])){
  mysqli_query($conn,"UPDATE transaksi SET status='$_POST[status]' WHERE id=$_POST[id]");
}

$data = mysqli_query($conn,"SELECT * FROM transaksi ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Pesanan</title>
<style>
body{font-family:Segoe UI;background:#eee}
table{width:90%;margin:30px auto;border-collapse:collapse;background:#fff}
th,td{padding:12px;border-bottom:1px solid #ddd;text-align:center}
select,button{padding:6px;border-radius:8px}
button{background:#ffcc00;border:none;font-weight:bold}
</style>
</head>
<body>

<h2 align="center">📋 Admin – Data Pesanan</h2>
<table>
<tr>
<th>ID</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Aksi</th>
</tr>

<?php while($t=mysqli_fetch_assoc($data)){ ?>
<tr>
<td><?= $t['id'] ?></td>
<td><?= $t['tanggal'] ?></td>
<td>Rp <?= number_format($t['total']) ?></td>
<td><?= $t['status'] ?></td>
<td>
<form method="post">
<input type="hidden" name="id" value="<?= $t['id'] ?>">
<select name="status">
<option>Menunggu Pembayaran</option>
<option>Diproses</option>
<option>Dikirim</option>
<option>Selesai</option>
</select>
<button name="update">Update</button>
</form>
</td>
</tr>
<?php } ?>
</table>

<a href="index.php" style="margin-left:5%">⬅ Kembali</a>
</body>
</html>
