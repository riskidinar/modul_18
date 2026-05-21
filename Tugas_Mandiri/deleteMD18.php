<?php
include "authMD18.php";
include "koneksiMD18.php";

if ($_SESSION['level'] != "admin") {
    die("Akses ditolak!");
}

$id = $_GET['id'];

$data = $conn->query("SELECT image FROM md17 WHERE id=$id");
$row = $data->fetch_assoc();

unlink("upload18/".$row['image']);

$conn->query("DELETE FROM md17 WHERE id=$id");

header("Location: index.php?page=berita");
?>