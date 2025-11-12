<?php
include '../../config/koneksi.php';
$koneksi->query("DELETE FROM users WHERE id = " . $_GET['id']);
header("Location: index.php");
