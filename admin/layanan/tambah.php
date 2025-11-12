<?php
include('../../config/koneksi.php');
include('../../includes/admin_header.php');

if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    $query = "INSERT INTO layanan (nama, deskripsi) VALUES ('$nama', '$deskripsi')";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Layanan berhasil ditambahkan!');window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan layanan!');</script>";
    }
}
?>

<div class="container">
    <h3 class="mb-3">Tambah Layanan</h3>
    <form method="POST">
        <div class="mb-3">
            <label>Nama Layanan</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="5" required></textarea>
        </div>
        <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php include('../../includes/footer.php'); ?>