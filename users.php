<?php
require 'config.php';
cekAdmin();

// Proses Tambah User
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_user'])) {
  $username     = trim($_POST['username']);
  $nama_lengkap = trim($_POST['nama_lengkap']);
  $role         = ($_POST['role'] === 'admin') ? 'admin' : 'user';
  $passwordHash = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $stmt = mysqli_prepare($conn, "INSERT INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, ?)");
  mysqli_stmt_bind_param($stmt, "ssss", $username, $passwordHash, $nama_lengkap, $role);
  mysqli_stmt_execute($stmt);
  header("Location: users.php");
  exit;
}

// Proses Hapus User (cegah admin menghapus akunnya sendiri yang sedang login)
if (isset($_GET['hapus'])) {
  $idHapus = (int)$_GET['hapus'];
  if ($idHapus !== (int)$_SESSION['id_user']) {
    $del = mysqli_prepare($conn, "DELETE FROM users WHERE id_user = ?");
    mysqli_stmt_bind_param($del, "i", $idHapus);
    mysqli_stmt_execute($del);
  }
  header("Location: users.php");
  exit;
}

$users = mysqli_query($conn, "SELECT id_user, username, nama_lengkap, role FROM users ORDER BY id_user ASC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Kelola User Akses</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light py-4">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="fw-bold text-primary">Kelola Akun & Hak Akses</h4>
      <a href="index.php" class="btn btn-secondary btn-sm">Kembali ke Data Karyawan</a>
    </div>

    <div class="row g-4">
      <div class="col-md-4">
        <div class="card shadow-sm border-0">
          <div class="card-header bg-success text-white">Tambah User Baru</div>
          <div class="card-body">
            <form method="POST">
              <div class="mb-2">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
              </div>
              <div class="mb-2">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control" required>
              </div>
              <div class="mb-2">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Hak Akses (Role)</label>
                <select name="role" class="form-select">
                  <option value="user">User (Lihat Saja)</option>
                  <option value="admin">Admin (Akses Penuh)</option>
                </select>
              </div>
              <button type="submit" name="tambah_user" class="btn btn-success w-100">Simpan User</button>
            </form>
          </div>
        </div>
      </div>

      <div class="col-md-8">
        <div class="card shadow-sm border-0">
          <div class="card-header bg-primary text-white">Daftar Akun Pengguna</div>
          <div class="card-body table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead>
                <tr>
                  <th>Username</th>
                  <th>Nama Lengkap</th>
                  <th>Role</th>
                  <th class="text-center">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php while ($u = mysqli_fetch_assoc($users)): ?>
                  <tr>
                    <td><?= htmlspecialchars($u['username']); ?></td>
                    <td><?= htmlspecialchars($u['nama_lengkap']); ?></td>
                    <td>
                      <span class="badge <?= ($u['role'] === 'admin') ? 'bg-danger' : 'bg-secondary'; ?> text-uppercase">
                        <?= htmlspecialchars($u['role']); ?>
                      </span>
                    </td>
                    <td class="text-center">
                      <?php if ((int)$u['id_user'] !== (int)$_SESSION['id_user']): ?>
                        <a href="users.php?hapus=<?= (int)$u['id_user']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus user ini?')">Hapus</a>
                      <?php else: ?>
                        <small class="text-muted">Sedang login</small>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>

</html>