<?php

mysqli_report(MYSQLI_REPORT_OFF);

$host = "localhost";
$username = "root";
$password = "";
$database = "db_perpustakaan10";

$koneksi = mysqli_connect($host, $username, $password, $database);

if(!$koneksi) {
    die("koneksi gagal: " . htmlspecialchars(mysqli_connect_erroe()));
}