session_start();
$_SESSION['login'] = true;
$_SESSION['id_user'] = $user['id_user']; // dari tabel user
$_SESSION['role'] = $user['role']; // admin / user
