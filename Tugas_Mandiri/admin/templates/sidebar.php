<div class="sidebar">
    <h2>Admin</h2>

    <a href="index.php?page=dashboard"
       class="<?= ($page=='dashboard') ? 'active' : '' ?>">
       Dashboard
    </a>

    <a href="index.php?page=users"
       class="<?= ($page=='users') ? 'active' : '' ?>">
       User
    </a>

    <a href="index.php?page=berita"
       class="<?= ($page=='berita') ? 'active' : '' ?>">
       Berita
    </a>

    <hr>

    <a href="logout18.php" onclick="return confirm('Yakin ingin Logout ?')">Logout</a>
</div>