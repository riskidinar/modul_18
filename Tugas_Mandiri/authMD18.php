<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login18.php");
    exit;
}
?>
