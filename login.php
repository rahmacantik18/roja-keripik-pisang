<?php
session_start();
$conn = mysqli_connect("localhost","root","","rajaordersystem");

if(!$conn){
    die("Koneksi database gagal");
}

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $q = mysqli_query($conn,"SELECT * FROM user WHERE username='$username'");

    if(mysqli_num_rows($q) == 1){
        $user = mysqli_fetch_assoc($q);

        if($password == $user['password']){
            $_SESSION['login'] = true;
            $_SESSION['id_user'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['nama'] = $user['nama']; // ✅ FIX

            header("Location:index.php");
            exit;
        }else{
            echo "❌ Password salah";
        }
    }else{
        echo "❌ Username tidak ditemukan";
    }
}
?>
