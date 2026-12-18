<?php
require 'config.php';
cekAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nip        = trim($_POST['nip']);
    $nama       = trim($_POST['nama']);
    $jabatan    = trim($_POST['jabatan']);
    $departemen = trim($_POST['departemen']);
    $email      = trim($_POST['email']);
    $no_hp      = trim($_POST['no_hp']);

    $foto = uploadFoto($_FILES['foto']);
    if ($foto !== false) {
        $stmt = mysqli_prepare($conn, "INSERT INTO karyawan (nip, nama, jabatan, departemen, email, no_hp, foto) VALUES (?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssssss", $nip, $nama, $jabatan, $departemen, $email, $no_hp, $foto);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-4">
    <div class="container col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white">Tambah Data Karyawan</div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3"><label class="form-label">NIP</label><input type="text" name="nip" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Nama Lengkap</label><input type="text" name="nama" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Jabatan</label><input type="text" name="jabatan" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Departemen</label>
                        <select name="departemen" class="form-select" required>
                            <option value="IT">IT</option>
                            <option value="HRD">HRD</option>
                            <option value="Keuangan">Keuangan</option>
                            <option value="Marketing">Marketing</option>
                            <option value="Operasional">Operasional</option>
                        </select>
                    </div>
                    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">No. HP</label><input type="text" name="no_hp" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Foto Profil (JPG/PNG, maks 2MB)</label><input type="file" name="foto" class="form-control" accept="image/*"></div>
                    <button type="submit" class="btn btn-success">Simpan</button>
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
