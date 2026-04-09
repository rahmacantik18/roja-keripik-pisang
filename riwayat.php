<?php
session_start();
if(!isset($_SESSION['login'])){
  header("Location:index.php");
  exit;
}

$conn = mysqli_connect("localhost","root","","rajaordersystem");

// =======================
// SET ROLE & ID USER
// =======================

// DEFAULT (anggap admin)
$is_admin = true;
$id_user  = null;

// kalau sistem kamu sudah multi user
if(isset($_SESSION['id_user'])){
  $id_user = $_SESSION['id_user'];
  $is_admin = false;
}

// =======================
// FILTER QUERY
// =======================
$where = "WHERE 1";

if(!$is_admin)
 $where = "WHERE status = 'selesai'";

if(!empty($_GET['dari']) && !empty($_GET['sampai'])) {
    $dari   = $_GET['dari'];
    $sampai = $_GET['sampai'];
    $where .= " AND DATE(tanggal) BETWEEN '$dari' AND '$sampai'";
}



// =======================
// DATA RIWAYAT
// =======================
$data = mysqli_query($conn,"
  SELECT * FROM transaksi
  $where
  ORDER BY id DESC
");

// =======================
// TOTAL OMZET
// =======================
$omzetQ = mysqli_query($conn,"
  SELECT SUM(total) AS omzet
  FROM transaksi
  $where
");

$omzet = mysqli_fetch_assoc($omzetQ);
?>
<!DOCTYPE html>
<html>
<head>
<title>Riwayat Pembayaran</title>
<style>
*{font-family:Segoe UI}
body{background:#f4f6fb;margin:0;padding:30px}
.wrap{max-width:1000px;margin:auto}
.card{
  background:#fff;
  padding:25px;
  border-radius:16px;
  box-shadow:0 15px 40px rgba(0,0,0,.08)
}
h2{margin-top:0}
.filter{display:flex;gap:10px;margin-bottom:20px}
input,button{
  padding:10px 14px;
  border-radius:10px;
  border:1px solid #ddd
}
button{
  background:#ffcc00;
  border:none;
  font-weight:bold;
  cursor:pointer
}
table{width:100%;border-collapse:collapse;margin-top:20px}
th,td{padding:12px;border-bottom:1px solid #eee;text-align:left}
th{background:#fafafa}
.badge{
  padding:6px 12px;
  border-radius:10px;
  font-size:13px;
  font-weight:bold;
  background:#ffcc00
}
.omzet{
  background:#fff8d6;
  padding:15px;
  border-radius:12px;
  font-weight:bold;
  margin-top:15px
}
a{color:#6c2bd9;text-decoration:none}
</style>
</head>
<body>

<div class="wrap">
<div class="card">

<h2>🧾 Riwayat Pembayaran</h2>

<form method="get" class="filter">
  <input type="date" name="dari" value="<?= $_GET['dari'] ?? '' ?>">
  <input type="date" name="sampai" value="<?= $_GET['sampai'] ?? '' ?>">
  <button>🔍 Filter</button>
</form>

<div class="omzet">
💰 Total Omzet: Rp <?= number_format($omzet['omzet'] ?? 0) ?>
</div>

<table>
<tr>
  <th>ID</th>
  <th>Tanggal</th>
  <th>Status</th>
  <th>Total</th>
  <th>Aksi</th>
</tr>

<?php if(mysqli_num_rows($data)==0){ ?>
<tr>
  <td colspan="5" align="center">Belum ada transaksi</td>
</tr>
<?php } ?>

<?php while($t=mysqli_fetch_assoc($data)){ ?>
<tr>
  <td>#<?= $t['id'] ?></td>
  <td><?= $t['tanggal'] ?></td>
  <td><span class="badge"><?= $t['status'] ?></span></td>
  <td>Rp <?= number_format($t['total']) ?></td>
  <td>
    <a href="detail_transaksi.php?id=<?= $t['id'] ?>">Detail</a> |
    <a href="struk.php?id=<?= $t['id'] ?>">Struk</a>
  </td>
</tr>
<?php } ?>
</table>

<br>
<a href="index.php">⬅ Kembali</a>

</div>
</div>

</body>
</html>
