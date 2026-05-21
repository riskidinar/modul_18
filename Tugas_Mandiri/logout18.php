<?php
session_start();
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Logout</title>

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
    padding:30px;
    border-radius:10px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
    width:300px;
}

h2{
    color:#f44336;
    margin-bottom:10px;
}

a{
    display:inline-block;
    margin-top:15px;
    background:#2196F3;
    color:white;
    padding:10px 15px;
    text-decoration:none;
    border-radius:5px;
}

a:hover{
    background:#1e88e5;
}
</style>

</head>
<body>

<div class="box">
    <h2>Anda Sudah Logout</h2>
    <p>Terima kasih telah menggunakan sistem</p>

    <a href="login18.php">Login Kembali</a>
</div>

</body>
</html>