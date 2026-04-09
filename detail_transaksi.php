<?php
session_start();
$conn = mysqli_connect("localhost","root","","rajaordersystem");

if(!$conn){
  die("Koneksi gagal: " . mysqli_connect_error());
}

// ============================
// VALIDASI ID TRANSAKSI
// ============================
if(!isset($_GET['id'])){
  die("ID transaksi tidak ditemukan");
}

$id_transaksi = intval($_GET['id']);

// ============================
// AMBIL DATA TRANSAKSI
// ============================
$transaksiQ = mysqli_query($conn,"
  SELECT * FROM transaksi 
  WHERE id = '$id_transaksi'
");

if(!$transaksiQ){
  die("Query transaksi error: " . mysqli_error($conn));
}

$transaksi = mysqli_fetch_assoc($transaksiQ);

if(!$transaksi){
  die("Transaksi tidak ditemukan");
}

// ============================
// AMBIL DETAIL PRODUK
// ============================
$detailQ = mysqli_query($conn,"
  SELECT td.*, p.nama_produk
  FROM transaksi_detail td
  JOIN produk p ON td.id_produk = p.id
  WHERE td.id_transaksi = '$id_transaksi'
");

if(!$detailQ){
  die("Query detail error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Detail Transaksi</title>
  <style>
    body{
      font-family:Segoe UI;
      background:#f4f6f8;
    }
    .card{
      width:800px;
      margin:40px auto;
      background:#fff;
      border-radius:12px;
      padding:25px;
      box-shadow:0 10px 30px rgba(0,0,0,.1);
    }
    h2{
      margin-top:0;
    }
    table{
      width:100%;
      border-collapse:collapse;
      margin-top:20px;
    }
    th,td{
      padding:12px;
      border-bottom:1px solid #ddd;
      text-align:left;
    }
    th{
      background:#ffcc00;
    }
    .btn{
      display:inline-block;
      padding:10px 15px;
      background:#ffcc00;
      color:#000;
      text-decoration:none;
      border-radius:6px;
      margin-top:20px;
    }
  </style>
</head>

<body>

<div class="card">
  <h2>🧾 Detail Transaksi #<?= $transaksi['id'] ?></h2>

  <p>
    <b>Tanggal:</b> <?= $transaksi['tanggal'] ?><br>
    <b>Status:</b> <?= $transaksi['status'] ?>
  </p>

  <table>
    <tr>
      <th>Produk</th>
      <th>Qty</th>
      <th>Harga</th>
      <th>Subtotal</th>
    </tr>

    <?php
    $grandTotal = 0;

    if(mysqli_num_rows($detailQ) == 0){
      echo "<tr><td colspan='4' align='center'>Tidak ada produk</td></tr>";
    } else {
      while($d = mysqli_fetch_assoc($detailQ)){
        $subtotal = $d['qty'] * $d['harga'];
        $grandTotal += $subtotal;
    ?>
      <tr>
        <td><?= $d['nama_produk'] ?></td>
        <td><?= $d['qty'] ?></td>
        <td>Rp <?= number_format($d['harga']) ?></td>
        <td>Rp <?= number_format($subtotal) ?></td>
      </tr>
    <?php } } ?>
    
    <tr>
      <th colspan="3">Total</th>
      <th>Rp <?= number_format($grandTotal) ?></th>
    </tr>
  </table>

  <a href="riwayat.php" class="btn">⬅ Kembali ke Riwayat</a>
  <a href="struk.php?id=<?= $transaksi['id'] ?>" class="btn">🖨 Cetak Struk</a>
</div>

</body>
</html>
