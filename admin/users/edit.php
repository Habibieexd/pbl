<?php
include '../../config/koneksi.php';
include '../../includes/admin/header.php';
include '../../includes/admin/sidebar.php';

$id = $_GET['id'];
$user = $koneksi->query("SELECT * FROM users WHERE id = $id")->fetch_assoc();

if ($_POST) {
    $username = $_POST['username'];
    $role = $_POST['role'];
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $koneksi->query("UPDATE users SET username='$username', password='$password', role='$role' WHERE id=$id");
    } else {
        $koneksi->query("UPDATE users SET username='$username', role='$role' WHERE id=$id");
    }
    header("Location: index.php");
}
?>

<div class="main-content">
    <h3>Edit User</h3>
    <form method="POST">
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" value="<?= $user['username'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Password (Kosongkan jika tidak diubah)</label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-control" required>
                <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                <option value="user" <?= $user['role'] == 'user' ? 'selected' : '' ?>>User</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php include '../../includes/admin/footer.php'; ?>