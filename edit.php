<?php
require 'config.php';
cekAdmin();

$id = (int)($_GET['id'] ?? 0);
$stmt = mysqli_prepare($conn, "SELECT * FROM karyawan WHERE id_karyawan = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nip        = trim($_POST['nip']);
    $nama       = trim($_POST['nama']);
    $jabatan    = trim($_POST['jabatan']);
    $departemen = trim($_POST['departemen']);
    $email      = trim($_POST['email']);
    $no_hp      = trim($_POST['no_hp']);
    $fotoLama   = $data['foto'];

    if ($_FILES['foto']['error'] === 4) {
        $foto = $fotoLama;
    } else {
        $foto = uploadFoto($_FILES['foto']);
        if ($foto !== false && $fotoLama !== 'default.png' && file_exists('uploads/' . $fotoLama)) {
            unlink('uploads/' . $fotoLama);
        }
    }

    if ($foto !== false) {
        $update = mysqli_prepare($conn, "UPDATE karyawan SET nip=?, nama=?, jabatan=?, departemen=?, email=?, no_hp=?, foto=? WHERE id_karyawan=?");
        mysqli_stmt_bind_param($update, "sssssssi", $nip, $nama, $jabatan, $departemen, $email, $no_hp, $foto, $id);
        mysqli_stmt_execute($update);
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-4">
    <div class="container col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-warning">Edit Data Karyawan</div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3"><label class="form-label">NIP</label><input type="text" name="nip" class="form-control" value="<?= htmlspecialchars($data['nip']); ?>" required></div>
                    <div class="mb-3"><label class="form-label">Nama Lengkap</label><input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama']); ?>" required></div>
                    <div class="mb-3"><label class="form-label">Jabatan</label><input type="text" name="jabatan" class="form-control" value="<?= htmlspecialchars($data['jabatan']); ?>" required></div>
                    <div class="mb-3"><label class="form-label">Departemen</label>
                        <select name="departemen" class="form-select" required>
                            <?php foreach (['IT','HRD','Keuangan','Marketing','Operasional'] as $dept): ?>
                                <option value="<?= $dept; ?>" <?= ($data['departemen'] === $dept) ? 'selected' : ''; ?>><?= $dept; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($data['email']); ?>" required></div>
                    <div class="mb-3"><label class="form-label">No. HP</label><input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($data['no_hp']); ?>" required></div>
                    <div class="mb-3">
                        <label class="form-label d-block">Foto Profil Baru (kosongkan jika tidak diubah)</label>
                        <?php if ($data['foto'] && file_exists('uploads/' . $data['foto'])): ?>
                            <img src="uploads/<?= htmlspecialchars($data['foto']); ?>" width="70" height="70" class="rounded mb-2 object-fit-cover border">
                        <?php endif; ?>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
