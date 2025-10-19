<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'perpustakaan_digital';

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>