<?php
include('../../config/koneksi.php');
include('../../includes/admin_header.php');

$query = "SELECT * FROM layanan ORDER BY id DESC";
$result = mysqli_query($conn, $query);

if (isset($_POST['hapus'])) {
    $id = $_POST['id'];
    mysqli_query($conn, "DELETE FROM layanan WHERE id='$id'");
    header("Location: index.php");
}
?>

<div class="container">
    <h3 class="mb-3">⚙️ Data Layanan</h3>
    <a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Layanan</a>

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th width="70">No</th>
                <th>Nama Layanan</th>
                <th>Deskripsi</th>
                <th width="150">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
            while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= htmlspecialchars(substr($row['deskripsi'], 0, 100)) ?>...</td>
                    <td>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <button class="btn btn-danger btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#modalHapus<?= $row['id'] ?>">Hapus</button>
                    </td>
                </tr>

                <!-- Modal Hapus -->
                <div class="modal fade" id="modalHapus<?= $row['id'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST">
                                <div class="modal-header bg-danger text-white">
                                    <h5 class="modal-title">Hapus Kategori</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <p>Yakin ingin menghapus kategori <b><?= htmlspecialchars($row['nama']) ?></b>?</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" name="hapus" class="btn btn-danger">Hapus</button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include('../../includes/footer.php'); ?>