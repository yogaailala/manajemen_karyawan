<?php
require 'config.php';
cekAdmin();

$id = (int)($_GET['id'] ?? 0);

$stmt = mysqli_prepare($conn, "SELECT foto FROM karyawan WHERE id_karyawan = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if ($row) {
    if ($row['foto'] !== 'default.png' && file_exists('uploads/' . $row['foto'])) {
        unlink('uploads/' . $row['foto']);
    }
    $del = mysqli_prepare($conn, "DELETE FROM karyawan WHERE id_karyawan = ?");
    mysqli_stmt_bind_param($del, "i", $id);
    mysqli_stmt_execute($del);
}

header("Location: index.php");
exit;
?>
