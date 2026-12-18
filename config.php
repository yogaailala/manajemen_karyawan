<?php
session_start();

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'db_karyawan';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

function cekLogin() {
    if (!isset($_SESSION['login'])) {
        header("Location: login.php");
        exit;
    }
}

function cekAdmin() {
    cekLogin();
    if ($_SESSION['role'] !== 'admin') {
        echo "<script>alert('Akses ditolak! Halaman ini khusus Admin.'); window.location='index.php';</script>";
        exit;
    }
}

function uploadFoto($file) {
    $namaFile   = $file['name'];
    $ukuranFile = $file['size'];
    $error      = $file['error'];
    $tmpName    = $file['tmp_name'];

    if ($error === 4) {
        return 'default.png';
    }

    $ekstensiValid = ['jpg', 'jpeg', 'png', 'webp'];
    $ekstensiFoto  = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    if (!in_array($ekstensiFoto, $ekstensiValid)) {
        echo "<script>alert('Format file tidak valid! Gunakan JPG, JPEG, PNG, atau WEBP.');</script>";
        return false;
    }

    if ($ukuranFile > 2000000) {
        echo "<script>alert('Ukuran foto terlalu besar! Maksimal 2MB.');</script>";
        return false;
    }

    $namaBaru = uniqid('emp_') . '.' . $ekstensiFoto;
    move_uploaded_file($tmpName, 'uploads/' . $namaBaru);
    return $namaBaru;
}
?>
