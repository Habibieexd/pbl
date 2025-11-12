<?php
include('../../config/koneksi.php');
include('../../includes/admin_header.php');

$id = $_GET['id'];
$q = mysqli_query($conn, "SELECT * FROM layanan WHERE id='$id'");
$data = mysqli_fetch_assoc($q);

if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    $update = "UPDATE layanan SET nama='$nama', deskripsi='$deskripsi' WHERE id='$id'";
    if (mysqli_query($conn, $update)) {
        echo "<script>alert('Layanan berhasil diperbarui!');window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui layanan!');</script>";
    }
}
?>

<div class="container">
    <h3 class="mb-3">Edit Layanan</h3>
    <form method="POST">
        <div class="mb-3">
            <label>Nama Layanan</label>
            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="5" required><?= htmlspecialchars($data['deskripsi']) ?></textarea>
        </div>
        <button type="submit" name="update" class="btn btn-success">Update</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php include('../../includes/footer.php'); ?>