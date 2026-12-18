<?php
require 'config.php';
cekLogin();
$isAdmin = ($_SESSION['role'] === 'admin');
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Karyawan Kantor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">Manajemen Karyawan</a>
            <div class="d-flex align-items-center text-white gap-3">
                <span>
                    <?= htmlspecialchars($_SESSION['nama_lengkap']); ?>
                    <span class="badge bg-warning text-dark text-uppercase ms-1"><?= htmlspecialchars($_SESSION['role']); ?></span>
                </span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="row g-2 align-items-center mb-3">
                    <div class="col-md-6">
                        <input type="text" id="keyword" class="form-control" placeholder="Cari NIP, Nama, Jabatan, atau Departemen...">
                    </div>
                    <div class="col-md-6 text-md-end">
                        <?php if ($isAdmin): ?>
                            <a href="users.php" class="btn btn-outline-primary me-1">Kelola User</a>
                            <a href="tambah.php" class="btn btn-success">+ Tambah Karyawan</a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>Foto</th>
                                <th>NIP</th>
                                <th>Nama Lengkap</th>
                                <th>Jabatan &amp; Departemen</th>
                                <th>Kontak</th>
                                <?php if ($isAdmin): ?>
                                    <th class="text-center">Aksi</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody id="tabel-karyawan"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        const keywordInput = document.getElementById('keyword');
        const tabelBody = document.getElementById('tabel-karyawan');

        function loadData(keyword = '') {
            fetch('search_ajax.php?keyword=' + encodeURIComponent(keyword))
                .then(response => response.text())
                .then(data => {
                    tabelBody.innerHTML = data;
                });
        }

        loadData();

        keywordInput.addEventListener('keyup', function() {
            loadData(this.value);
        });
    </script>
</body>

</html>