<?php
include('../../config/koneksi.php');
include('../../includes/admin_header.php');

$query = "SELECT * FROM galeri";

$result = mysqli_query($conn, $query);

?>

<div class="container">
    <h3 class="mb-3">📰 Data Galeri</h3>
    <a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Galeri </a>

    <table class="table table-striped table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th width="50">No</th>
                <th>Judul</th>
                <th>Deskripsi</th>
                <th>Gambar</th>
                <th width="120">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
            while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['judul']) ?></td>
                    <td><?= $row['deskripsi'] ?: '-' ?></td>

                    <td>
                        <?php if ($row['gambar']): ?>
                            <img src="../../uploads/<?= $row['gambar'] ?>" width="80">
                        <?php else: ?>
                            <span class="text-muted">Tidak ada</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="hapus.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus gambar ini?')" class="btn btn-sm btn-danger">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include('../../includes/footer.php'); ?>