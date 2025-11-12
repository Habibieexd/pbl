<?php
include('../../config/koneksi.php');
include('../../includes/admin_header.php');

// Ambil kategori
$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama ASC");

if (isset($_POST['simpan'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    $id_kategori = $_POST['id_kategori'];
    $id_user = 1; // sementara admin login default id=1
    $tanggal = date('Y-m-d');

    // Upload gambar
    $gambar = null;
    if (!empty($_FILES['gambar']['name'])) {
        $targetDir = "../../uploads/";
        $fileName = time() . "_" . basename($_FILES["gambar"]["name"]);
        $targetFilePath = $targetDir . $fileName;
        move_uploaded_file($_FILES["gambar"]["tmp_name"], $targetFilePath);
        $gambar = $fileName;
    }

    $query = "INSERT INTO berita (judul, isi, gambar, id_kategori, id_user, tanggal)
              VALUES ('$judul', '$isi', '$gambar', '$id_kategori', '$id_user', '$tanggal')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Berita berhasil ditambahkan!');window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan berita!');</script>";
    }
}
?>

<div class="container">
    <h3 class="mb-3">Tambah Berita</h3>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Isi Berita</label>
            <textarea name="isi" class="form-control" rows="6" required></textarea>
        </div>
        <div class="mb-3">
            <label>Kategori</label>
            <select name="id_kategori" class="form-select" required>
                <option value="">-- Pilih Kategori --</option>
                <?php while ($k = mysqli_fetch_assoc($kategori)): ?>
                    <option value="<?= $k['id'] ?>"><?= $k['nama'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Gambar (opsional)</label>
            <input type="file" name="gambar" class="form-control">
        </div>
        <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php include('../../includes/footer.php'); ?>