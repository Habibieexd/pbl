<?php
include('../../config/koneksi.php');
$id = $_GET['id'];

$q = mysqli_query($conn, "SELECT gambar FROM berita WHERE id='$id'");
$data = mysqli_fetch_assoc($q);

if ($data && $data['gambar']) {
    unlink("../../uploads/" . $data['gambar']);
}

mysqli_query($conn, "DELETE FROM berita WHERE id='$id'");
header("Location: index.php");
exit;
