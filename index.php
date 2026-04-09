<?php
session_start();
$conn = mysqli_connect("localhost","root","","rajaordersystem");
if(!$conn){ die("Kesalahan basis data"); }

// PROSES LOGIN
if(isset($_POST['login'])){
  $username = $_POST['username'];
$password = md5($_POST['password']);

$q = mysqli_query($conn,"
  SELECT * FROM user 
  WHERE username='$username' 
  AND password='$password'
");

if(mysqli_num_rows($q) > 0){
  $u = mysqli_fetch_assoc($q);
  $_SESSION['login'] = true;
  $_SESSION['id_user'] = $u['id'];
  $_SESSION['nama'] = $u['nama'];
  header("Location:index.php");
  exit;
}else{
  $error = "Login gagal";
}

}

// JIKA BELUM LOGIN
if(!isset($_SESSION['login'])){
?>
<!DOCTYPE html>
<html>
<head>
<title>Login | Roja Keripik Pisang</title>
<style>
body{margin:0;height:100vh;display:flex;justify-content:center;align-items:center;
background:linear-gradient(rgba(255,255,255,.85),rgba(255,255,255,.85)),
url('https://images.unsplash.com/photo-1574226516831-e1dff420e43e');
background-size:cover;font-family:Segoe UI}
.login{background:#fff;padding:30px;border-radius:18px;box-shadow:0 10px 30px rgba(0,0,0,.2);width:320px}
input,button{width:100%;padding:12px;margin-top:10px;border-radius:10px;border:1px solid #ddd}
button{background:#ffcc00;font-weight:bold;border:none;cursor:pointer}
</style>
</head>
<body>
<div class="login">
<h2 align="center">🍌 Roja Keripik Pisang</h2>
<?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
<form method="post">
<input name="username" placeholder="Username" required>
<input name="password" type="password" placeholder="Password" required>
<button name="login">Login</button>
</form>
</div>
</body>
</html>
<?php exit; } ?>
<!-- ================== HALAMAN UTAMA ================== -->
<!DOCTYPE html>
<html>
<head>
<title>Roja Keripik Pisang</title>
<style>
*{box-sizing:border-box;font-family:Segoe UI}
body{margin:0;background:linear-gradient(rgba(255,255,255,.9),rgba(255,255,255,.9)),
url('https://images.unsplash.com/photo-1574226516831-e1dff420e43e');
background-size:cover;background-attachment:fixed}
header{background:#ffcc00;padding:18px 30px;font-size:24px;font-weight:bold}
.container{padding:30px;max-width:1200px;margin:auto}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:25px}
.card{background:#fff;border-radius:20px;box-shadow:0 8px 20px rgba(0,0,0,.15);overflow:hidden}
.card img{width:100%;height:160px;object-fit:cover}
.card-body{padding:15px}
.price{color:#ff9800;font-weight:bold}
button{width:100%;padding:10px;border:none;border-radius:12px;background:#ffcc00;font-weight:bold;cursor:pointer}
.cart{position:fixed;right:20px;bottom:20px;background:#fff;border-radius:18px;
box-shadow:0 10px 30px rgba(0,0,0,.25);width:300px;padding:18px}
.logout{float:right;font-size:14px;text-decoration:none;color:#000}
/* ===== HEADER MARKETPLACE STYLE ===== */
.topbar{
  display:flex;
  justify-content:space-between;
  align-items:center;
  background:#ffcc00;
  padding:16px 30px;
  position:sticky;
  top:0;
  z-index:999;
}

.logo{
  font-size:24px;
  font-weight:bold;
}

.menu a{
  margin-left:20px;
  text-decoration:none;
  font-weight:600;
  color:#000;
}

.menu a:hover{
  text-decoration:underline;
}

.logout-btn{
  background:#000;
  color:#fff !important;
  padding:6px 14px;
  border-radius:8px;
}
</style>
</head>
<body>
<header class="topbar">
  <div class="logo">🍌 Roja Keripik Pisang</div>

  <div class="menu">
    <a href="riwayat.php">Riwayat</a>
    <a href="admin.php">Admin</a>
    <a href="logout.php" class="logout-btn">Logout</a>
  </div>
</header>

<a href="logout.php" class="logout">Logout</a>
</header>

<div class="container">
<h2>Produk Keripik Pisang</h2>

<div class="grid">
<?php
$produk = mysqli_query($conn,"SELECT * FROM produk");
while($p=mysqli_fetch_assoc($produk)){
?>
<div class="card">
<img src="images/<?= $p['gambar'] ?>">
<div class="card-body">
<h3><?= $p['nama_produk'] ?></h3>
<div class="price">Rp <?= number_format($p['harga']) ?></div>
<form method="post" action="tambah_keranjang.php">
<input type="hidden" name="id" value="<?= $p['id'] ?>">
<button type="submit">Tambah</button>
</form>
</div>
</div>
<?php } ?>
</div>
</div>

<div class="cart">
<h4>🛒 Keranjang</h4>
<?php
$total=0;
$q=mysqli_query($conn,"SELECT k.*,p.nama_produk,p.harga FROM keranjang k JOIN produk p ON k.id_produk=p.id");
while($k=mysqli_fetch_assoc($q)){
$sub=$k['qty']*$k['harga']; $total+=$sub;
echo "<div>{$k['nama_produk']} x{$k['qty']}<br>Rp ".number_format($sub)."</div>";
}
?>
<hr>
<strong>Total Rp <?= number_format($total) ?></strong>
<form action="checkout.php" method="post">
<button>Checkout</button>
</form>
</div>

</body>
</html>

