
<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit("Akses tidak valid");
}

$nama = trim($_POST['nama'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');
$lapangan_id = (int) ($_POST['lapangan_id'] ?? 0);
$tanggal = $_POST['tanggal'] ?? '';
$jam = $_POST['jam'] ?? '';
$durasi = (int) ($_POST['durasi'] ?? 0);

if (
    $nama === '' ||
    $no_hp === '' ||
    !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal) ||
    !preg_match('/^(0[8-9]|1[0-9]|2[0-2]):00$/', $jam) ||
    !in_array($durasi, [1, 2, 3], true)
) {
    exit("Data booking tidak valid");
}

if ($tanggal < date('Y-m-d')) {
    exit("Tanggal booking tidak boleh lewat");
}

// Cek lapangan
$stmt = mysqli_prepare($koneksi,
    "SELECT harga FROM lapangan WHERE id = ?");

mysqli_stmt_bind_param($stmt, "i", $lapangan_id);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$lapangan = mysqli_fetch_assoc($hasil);

if (!$lapangan) {
    exit("Lapangan tidak ditemukan");
}

// Cek jam yang bertabrakan
$stmt = mysqli_prepare($koneksi,
    "SELECT id FROM booking
     WHERE lapangan_id = ?
     AND tanggal = ?
     AND status != 'Dibatalkan'
     AND jam < ADDTIME(?, SEC_TO_TIME(? * 3600))
     AND ADDTIME(jam, SEC_TO_TIME(durasi * 3600)) > ?");

mysqli_stmt_bind_param(
    $stmt, "issis",
    $lapangan_id,
    $tanggal,
    $jam,
    $durasi,
    $jam
);

mysqli_stmt_execute($stmt);
$cek = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($cek) > 0) {
    exit("Maaf, jadwal tersebut sudah dibooking!");
}

// Hitung biaya
$total = $lapangan['harga'] * $durasi;

// Simpan booking
$stmt = mysqli_prepare($koneksi,
    "INSERT INTO booking
    (nama_pelanggan, no_hp, lapangan_id,
     tanggal, jam, durasi, total_harga)
     VALUES (?, ?, ?, ?, ?, ?, ?)");

mysqli_stmt_bind_param(
    $stmt, "ssissii",
    $nama, $no_hp, $lapangan_id,
    $tanggal, $jam, $durasi, $total
);

if (mysqli_stmt_execute($stmt)) {
    echo "<script>
        alert('Booking berhasil disimpan!');
        window.location='daftar_booking.php';
    </script>";
} else {
    echo "Gagal menyimpan booking: " .
         htmlspecialchars(mysqli_error($koneksi));
}
?>
