<?php

include('../../config/koneksi.php');
$id = $_GET['id'];

$q = mysqli_query($conn, "SELECT gambar FROM galeri WHERE id='$id'");
$data = mysqli_fetch_assoc($q);

if ($data && $data['gambar']) {
    unlink("../../uploads/" . $data['gambar']);
}

mysqli_query($conn, "DELETE FROM galeri WHERE id='$id'");
header("Location: index.php");
exit;
