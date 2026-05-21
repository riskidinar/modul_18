<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Upload Berita</title>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6f9;
    margin: 0;
}

/* Container tengah */
.container {
    width: 400px;
    margin: 60px auto;
}

/* Card */
.card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

/* Judul */
h2 {
    text-align: center;
    margin-bottom: 30px;
}

/* Label */
label {
    font-size: 14px;
    font-weight: 500;
}

/* Input */
input[type="text"],
textarea,
input[type="file"] {
    width: 94%;
    padding: 10px;
    margin-top: 5px;
    margin-bottom: 15px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 14px;
}

/* Textarea */
textarea {
    height: 100px;
    resize: none;
}

/* Button */
button {
    width: 100%;
    padding: 10px;
    background: #28a745;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 15px;
    cursor: pointer;
}

button:hover {
    opacity: 0.85;
}

/* Back */
.back {
    display: block;
    width: fit-content;
    margin: 25px auto 0;
    padding: 10px 16px;
    background: #007bff;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-size: 14px;
    text-align: center;
}
</style>

</head>

<body>

<div class="container">
<div class="card">

<h2>📝 Tambah Berita</h2>

<form action="proses_upload18.php" method="POST" enctype="multipart/form-data">

<label>Judul</label>
<input type="text" name="title" required>

<label>Konten</label>
<textarea name="content" required></textarea>

<label>Author</label>
<input type="text" name="author" required>

<label>Gambar</label>
<input type="file" name="image" required>

<button type="submit">Upload</button>

</form>

<a href="tampilMD18.php" class="back">Kembali</a>

</div>
</div>

</body>
</html>