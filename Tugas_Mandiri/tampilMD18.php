<?php 
include "authMD18.php";
include "koneksiMD18.php";

$sql = "SELECT * FROM md17 ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Berita</title>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6f9;
    margin: 0;
}

.container {
    width: 90%;
    margin: 30px auto;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.header h2 {
    margin: 0;
}

.btn {
    padding: 8px 14px;
    border-radius: 6px;
    text-decoration: none;
    color: white;
    font-size: 14px;
}

.btn-add { background: #28a745; }
.btn-logout { background: #dc3545; }

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

th {
    background: #007bff;
    color: white;
    padding: 12px;
}

td {
    padding: 10px;
    text-align: center;
}

tr:nth-child(even) {
    background: #f2f2f2;
}

img {
    border-radius: 3px;
}

.action a {
    margin: 2px;
    padding: 5px 10px;
    border-radius: 5px;
    font-size: 13px;
    text-decoration: none;
    color: white;
}

.detail { background: #17a2b8; }
.edit { background: #ffc107; color: black; }
.delete { background: #dc3545; }

.action a:hover {
    opacity: 0.8;
}

.badge {
    background: #343a40;
    color: white;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
}
</style>

</head>

<body>

<div class="container">

<div class="header">
    <h2>📰 Daftar Berita</h2>

    <div>
        <span class="badge">Login: <?= $_SESSION['level']; ?></span>

        <!-- <?php if ($_SESSION['level'] == "user") { ?>
            <a href="form_upload18.php" class="btn btn-add">+ Tambah</a>
        <?php } ?> -->

        <a href="logout18.php" class="btn btn-logout">Logout</a>
    </div>
</div>

<table>
<tr>
    <th>No</th>
    <th>Judul</th>
    <th>Content</th>
    <th>Author</th>
    <th>Gambar</th>
    <th>Tanggal</th>
    <th>Aksi</th>
</tr>

<?php $no=1; while($row=$result->fetch_assoc()) { ?>
<tr>
<td><?= $no++; ?></td>
<td><?= $row['title']; ?></td>
<td><?= substr($row['content'],0,50); ?>...</td>
<td><?= $row['author']; ?></td>
<td>
    <img src="upload18/<?= $row['image']; ?>" width="80">
</td>
<td><?= $row['date']; ?></td>

<td class="action">
    <a href="detailMD18.php?id=<?= $row['id']; ?>" class="detail">Detail</a>

    <?php if ($_SESSION['level']=="admin") { ?>
        <a href="editMD18.php?id=<?= $row['id']; ?>" class="edit">Edit</a>
        <a href="deleteMD18.php?id=<?= $row['id']; ?>" class="delete"
           onclick="return confirm('Yakin ingin hapus ?')">Hapus</a>
    <?php } ?>
</td>
</tr>
<?php } ?>

</table>

</div>

</body>
</html>