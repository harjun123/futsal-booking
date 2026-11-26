
<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit("Akses tidak valid");
}

$id = (int) ($_POST['id'] ?? 0);

$stmt = mysqli_prepare($koneksi,
    "DELETE FROM booking WHERE id = ?");

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: daftar_booking.php");
    exit;
}

echo "Gagal menghapus data";
?>
