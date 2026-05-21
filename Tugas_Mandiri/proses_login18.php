<?php
session_start();
include "koneksi18.php";

$pesan = "";

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM tb_user WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();
    $data = $result->fetch_assoc();

    if ($data) {

        if (password_verify($password, $data['password'])) {

            $_SESSION['login'] = true;
            $_SESSION['username'] = $data['username'];
            $_SESSION['level'] = $data['level'];

            // ADMIN
            if ($data['level'] == "admin") {

                header("Location: index.php?page=dashboard");
                exit();

            }

            // USER
            else if ($data['level'] == "user") {

                header("Location: tampilMD18.php");
                exit();

            }

        } 
        
        else {

            $pesan = "Password salah!";

        }

    } 
    
    else {

        $pesan = "Username tidak ditemukan!";

    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Proses Login</title>

<style>

body{
    font-family: Arial, Helvetica, sans-serif;
    background: linear-gradient(135deg,#f44336,#ff9800);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.box{
    background:white;
    padding:35px;
    border-radius:12px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
    width:320px;
}

.icon{
    font-size:50px;
    margin-bottom:15px;
}

h2{
    margin-top:0;
    margin-bottom:20px;
    color:#333;
}

.pesan{
    color:#f44336;
    font-weight:bold;
    margin-bottom:20px;
    background:#fff4f4;
    padding:12px;
    border-radius:6px;
    border:1px solid #ffd1d1;
}

a{
    display:inline-block;
    margin-top:10px;
    padding:10px 16px;
    background:#2196F3;
    color:white;
    text-decoration:none;
    border-radius:5px;
    font-weight:bold;
}

.footer{
    margin-top:20px;
    color:#888;
    font-size:13px;
}

</style>

</head>

<body>

<div class="box">

    <!-- <div class="icon">
        ❌
    </div> -->

    <h2>Login Gagal</h2>

    <?php if($pesan != "") { ?>

        <div class="pesan">
            <?= $pesan; ?>
        </div>

    <?php } ?>

    <a href="login18.php">
        Kembali ke Login
    </a>

    <!-- <div class="footer">
        Sistem Login Modul 18
    </div> -->

</div>

</body>
</html>