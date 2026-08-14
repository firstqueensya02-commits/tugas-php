<?php
define("HOST_NAME", "localhost");
define("USER_NAME", "root");
define("PASSWORD", "");
define("DATABASE_NAME", "crud");

$koneksi = mysqli_connect(HOST_NAME, USER_NAME, PASSWORD, DATABASE_NAME);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
