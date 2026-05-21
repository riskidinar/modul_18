<?php
// koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$db = "db_latihan";
$conn = new mysqli($host, $user, $pass, $db);
// cek koneksi
if ($conn->connect_error) {
    die("koneksi gagal: ". $conn->connect_error);
}
?>