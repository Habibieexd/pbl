<?php
include('../../config/koneksi.php');
include('../../includes/admin_header.php');

$id = $_GET['id'];
$q = mysqli_query($conn, "SELECT * FROM galeri WHERE id='$id'");
$data = mysqli_fetch_assoc($q);

$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama ASC");

if (isset($_POST['update'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    $gambar = $_POST['gambar'];

    $gambar = $data['gambar'];
    if (!empty($_FILES['gambar']['name'])) {
        $targetDir = "../../uploads/";
        $fileName = time() . "_" . basename($_FILES["gambar"]["name"]);
        $targetFile = $targetDir . $fileName;

        // 🔥 Hapus gambar lama jika ada
        if (!empty($data['gambar']) && file_exists($targetDir . $data['gambar'])) {
            unlink($targetDir . $data['gambar']);
        }

        // Upload gambar baru
        move_uploaded_file($_FILES["gambar"]["tmp_name"], $targetFile);
        $gambar = $fileName;
    }

    $update = "UPDATE galeri SET 
                judul='$judul', deskripsi='$isi', gambar='$gambar'
               WHERE id='$id'";
    if (mysqli_query($conn, $update)) {
        echo "<script>alert('galeri berhasil diperbarui!');window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal update galeri!');</script>";
    }
}
?>

<div class="container">
    <h3 class="mb-3">Edit Berita</h3>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($data['judul']) ?>" required>
        </div>
        <div class="mb-3">
            <label>deskripsi</label>
            <textarea name="isi" class="form-control" rows="6" required><?= htmlspecialchars($data['deskripsi']) ?></textarea>
        </div>
        <div class="mb-3">

            <label>Gambar</label><br>
            <?php if ($data['gambar']): ?>
                <img src="../../uploads/<?= $data['gambar'] ?>" width="120" class="mb-2"><br>
            <?php endif; ?>
            <input type="file" name="gambar" class="form-control">
        </div>
        <button type="submit" name="update" class="btn btn-success">Update</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php include('../../includes/footer.php'); ?>