<?php
require 'config.php';
cekLogin();

$isAdmin = ($_SESSION['role'] === 'admin');
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$like    = "%" . $keyword . "%";

$stmt = mysqli_prepare($conn, "SELECT * FROM karyawan 
    WHERE nip LIKE ? OR nama LIKE ? OR jabatan LIKE ? OR departemen LIKE ? 
    ORDER BY id_karyawan DESC");
mysqli_stmt_bind_param($stmt, "ssss", $like, $like, $like, $like);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$no = 1;
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $fotoPath = (!empty($row['foto']) && file_exists('uploads/' . $row['foto']))
            ? 'uploads/' . htmlspecialchars($row['foto'])
            : 'https://via.placeholder.com/50?text=No+Img';
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td>
                <img src="<?= $fotoPath; ?>" alt="Foto" width="48" height="48" class="rounded-circle object-fit-cover border">
            </td>
            <td><span class="fw-semibold"><?= htmlspecialchars($row['nip']); ?></span></td>
            <td><?= htmlspecialchars($row['nama']); ?></td>
            <td>
                <div><?= htmlspecialchars($row['jabatan']); ?></div>
                <small class="text-muted"><?= htmlspecialchars($row['departemen']); ?></small>
            </td>
            <td>
                <div><?= htmlspecialchars($row['email']); ?></div>
                <small class="text-muted"><?= htmlspecialchars($row['no_hp']); ?></small>
            </td>
            <?php if ($isAdmin): ?>
                <td class="text-center">
                    <a href="edit.php?id=<?= (int)$row['id_karyawan']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="hapus.php?id=<?= (int)$row['id_karyawan']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                </td>
            <?php endif; ?>
        </tr>
        <?php
    }
} else {
    $colspan = $isAdmin ? 7 : 6;
    echo "<tr><td colspan='$colspan' class='text-center text-muted py-4'>Data karyawan tidak ditemukan.</td></tr>";
}
?>
