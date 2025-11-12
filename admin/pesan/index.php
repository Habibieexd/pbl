<?php
include('../../config/koneksi.php');
include('../../includes/admin_header.php');

// Proses Hapus
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM kontak WHERE id='$id'");
    echo "<script>window.location='index.php';</script>";
}

// Ambil data pesan
$result = mysqli_query($conn, "SELECT * FROM kontak ORDER BY id DESC");
?>

<div class="container">
    <h3 class="mb-3">✉️ Pesan Kontak</h3>

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th width="50">No</th>
                <th>Nama Instansi</th>
                <th>Alamat</th>
                <th>Telepon</th>
                <th>Pesan</th>
                <th width="100">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
            while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nama_instansi']) ?></td>
                    <td><?= htmlspecialchars($row['alamat']) ?></td>
                    <td><?= htmlspecialchars($row['telepon']) ?></td>
                    <td><?= htmlspecialchars(substr($row['pesan'], 0, 100)) ?>...</td>
                    <td>
                        <a href="?hapus=<?= $row['id'] ?>"
                            onclick="return confirm('Yakin ingin menghapus pesan ini?')"
                            class="btn btn-danger btn-sm">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include('../../includes/footer.php'); ?>