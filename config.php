<?php
session_start();
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'roja_order_system');
define('SITE_NAME', 'Roja Keripik Pisang');
define('SITE_URL', 'http://localhost/roja-order-system');
define('SHIPPING_COST', 15000);
date_default_timezone_set('Asia/Jakarta');
error_reporting(0); // Nonaktifkan error untuk user
?>