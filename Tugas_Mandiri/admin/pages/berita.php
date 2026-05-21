<?php 
include "koneksiMD18.php";

$sql = "SELECT * FROM md17 ORDER BY id DESC";
$result = $conn->query($sql);
?>

<style>

.container {
    width: 100%;
    overflow-x: auto;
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
    margin-left: 8px;
    border-radius: 6px;
    text-decoration: none;
    color: white;
    font-size: 14px;
}

.btn-add {
    background: #28a745;
}

table {
    width: 100%;
    min-width: 1000px;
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
    vertical-align: middle;
}

tr:nth-child(even) {
    background: #f2f2f2;
}

img {
    border-radius: 5px;
}

.action {
    min-width: 220px;
}

.action a {
    display: inline-block;
    margin: 3px;
    padding: 6px 12px;
    border-radius: 5px;
    font-size: 13px;
    text-decoration: none;
    color: white;
    white-space: nowrap;
}

.detail {
    background: #17a2b8;
}

.edit {
    background: #ffc107;
    color: black;
}

.delete {
    background: #dc3545;
}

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

<div class="container">

<div class="header">

    <h2>📰 Data Berita</h2>

    <div>

        <span class="badge">
            Login: <?= $_SESSION['level']; ?>
        </span>

        <a href="form_upload18.php" class="btn btn-add">
            + Tambah
        </a>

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

<td>
    <?= substr($row['content'],0,50); ?>...
</td>

<td><?= $row['author']; ?></td>

<td>
    <img src="upload18/<?= $row['image']; ?>" width="80">
</td>

<td><?= $row['date']; ?></td>

<td class="action">

    <a href="detailMD18.php?id=<?= $row['id']; ?>" 
       class="detail">
       Detail
    </a>

    <a href="editMD18.php?id=<?= $row['id']; ?>" 
       class="edit">
       Edit
    </a>

    <a href="deleteMD18.php?id=<?= $row['id']; ?>" 
       class="delete"
       onclick="return confirm('Yakin ingin hapus ?')">
       Hapus
    </a>

</td>

</tr>

<?php } ?>

</table>

</div>