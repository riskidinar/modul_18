<?php
include "authMD18.php";
include "koneksiMD18.php";

$title = $_POST['title'];
$content = $_POST['content'];
$author = $_POST['author'];

// Upload Gambar 
$image = $_FILES['image']['name'];
$image_baru = time() . '_' . basename($image);
$tmp = $_FILES['image']['tmp_name'];
$target = "upload18/" . $image_baru;

// Validasi Ekstensi
$ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
$allowed = ['jpg', 'jpeg', 'png', 'gif'];

if (!in_array($ext, $allowed)) {
    die("Format gambar tidak valid!");
}

// Pindahkan File
if (move_uploaded_file($tmp, $target)) {

    // Simpan ke database
    $sql = "INSERT INTO md17 (title, content, author, image)
                VALUES ('$title', '$content', '$author', '$image_baru')";
    if ($conn->query($sql) === TRUE) {

        // jika admin
        if ($_SESSION['level'] == "admin") {

            header("location: index.php?page=berita");

        }

        // jika user
        else {

            header("location: tampilMD18.php");

        }

        exit;
    }
} else {
    echo "Gagal upload Gambar";
}

?>