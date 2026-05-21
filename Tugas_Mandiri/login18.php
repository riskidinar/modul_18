<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Modul 17</title>

<style>
body{
    font-family: Arial, Helvetica, sans-serif;
    background: linear-gradient(135deg,#4CAF50,#2196F3);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.container{
    background:white;
    padding:30px;
    border-radius:10px;
    width:300px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
    margin-bottom:30px;
    font-size: 18px;
}

input[type="text"],
input[type="password"]{
    width:93%;
    padding:10px;
    margin-top:5px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:5px;
}

input[type="submit"]{
    width:100%;
    padding:10px;
    background:#4CAF50;
    border:none;
    color:white;
    font-weight:bold;
    border-radius:5px;
    cursor:pointer;
}

input[type="submit"]:hover{
    background:#45a049;
}

.register{
    display:block;
    text-align:center;
    margin-top:15px;
    text-decoration:none;
    color:#2196F3;
    font-size:14px;
}

.register:hover{
    text-decoration:underline;
}
</style>

</head>
<body>

<div class="container">
    <h2>Login Melihat Berita</h2>

    <form method="post" action="proses_login18.php">
        Username
        <input type="text" name="username" required>

        Password
        <input type="password" name="password" required>

        <input type="submit" name="login" value="Login">
    </form>

    <a class="register" href="register17.php">Belum punya akun? Register</a>
</div>

</body>
</html>