<?php
include '../../config/koneksi.php';
include '../../includes/admin/header.php';
include '../../includes/admin/sidebar.php';

if ($_POST) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $koneksi->query("INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')");
    header("Location: index.php");
}
?>

<div class="main-content">
    <h3>Tambah User</h3>
    <form method="POST">
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-control" required>
                <option value="admin">Admin</option>
                <option value="user">User</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php include '../../includes/admin/footer.php'; ?>