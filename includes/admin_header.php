<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$base_url = '/kuliah/pbl/admin/'; // sesuaikan path sesuai projectmu

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel - Portal Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .sidebar {
            height: 100vh;
            background: #343a40;
            color: white;
            position: fixed;
            width: 250px;
        }

        .sidebar a {
            color: white;
            display: block;
            padding: 12px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #495057;
        }

        .content {
            margin-left: 250px;
            padding: 20px;
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <h4 class="text-center py-3 border-bottom">Admin Panel</h4>
        <a href="<?= $base_url ?>dashboard.php">🏠 Dashboard</a>
        <!-- <a href="<?= $base_url ?>users/index.php">👤 Kelola Users</a> -->
        <a href="<?= $base_url ?>berita/index.php">📰 Berita</a>
        <a href="<?= $base_url ?>galeri/index.php">📂 Galeri</a>
        <a href="<?= $base_url ?>kategori/index.php">📂 Kategori</a>
        <a href="<?= $base_url ?>layanan/index.php">⚙️ Layanan</a>
        <a href="<?= $base_url ?>pesan/index.php">✉️ Pesan</a>

        <a href="../logout.php" class="text-danger border-top mt-3">🚪 Logout</a>
    </div>
    <div class="content">