<?php
include "authMD18.php";
include "koneksiMD18.php";

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM md17 WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "Data tidak ditemukan";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Detail Berita</title>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6f9;
    margin: 0;
}

/* Container */
.container {
    width: 65%;
    margin: 40px auto;
}

/* Card */
.card {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

/* Judul */
.title {
    font-size: 26px;
    margin-bottom: 10px;
}

/* Info */
.meta {
    font-size: 15px;
    color: #555;
    margin-bottom: 20px;
}

.meta span {
    margin-right: 15px;
}


.image-box {
    text-align: left;
    margin-bottom: 20px;
}

.image-box img {
    max-width: 80%;
    height: auto;
    border-radius: 10px;
}

/* Konten */
.content {
    font-size: 17px;
    line-height: 1.8;
    text-align: justify;
}

/* Tombol */
.btn-back {
    display: inline-block;
    margin-top: 25px;
    padding: 10px 16px;
    background: #007bff;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-size: 14px;
}

.btn-back:hover {
    opacity: 0.85;
}
</style>

</head>
<body>

<div class="container">
<div class="card">

<h2 class="title"><?= $data['title']; ?></h2>

<div class="meta">
    <span>👤 <b>Author : </b><?= $data['author']; ?></span>
    <span>📅 <b>Tanggal : </b><?= $data['date']; ?></span>
</div>

<div class="image-box">
    <img src="upload18/<?= $data['image']; ?>">
</div>

<div class="content">
    <?= nl2br($data['content']); ?>
</div>

<a href="index.php?page=berita" class="btn-back">Kembali</a>

</div>
</div>

</body>
</html>