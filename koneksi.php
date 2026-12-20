<?php
define('HOST_NAME', 'localhost');
define('USER_NAME', 'root');
define('PASSWORD', '');
define('DB_NAME', 'app_bukutamu');
define('PORT', 3307);

$koneksi = mysqli_connect(HOST_NAME, USER_NAME, PASSWORD, DB_NAME, PORT);

if (!$koneksi) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}

mysqli_set_charset($koneksi, 'utf8mb4');
