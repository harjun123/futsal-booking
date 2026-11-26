
<?php
include 'config.php';

$id = (int) ($_GET['id'] ?? 0);

$query = mysqli_query($koneksi,
    "SELECT * FROM lapangan WHERE id = $id");

$lapangan = mysqli_fetch_assoc($query);

if (!$lapangan) {
    die("Lapangan tidak ditemukan");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Booking</title>
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card p-4 shadow">
        <h3>Form Booking Lapangan</h3>

        <form action="simpan_booking.php" method="POST">

            <input type="hidden" name="lapangan_id"
                   value="<?= $lapangan['id'] ?>">

            <div class="mb-3">
                <label>Nama Pelanggan</label>
                <input type="text" name="nama"
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Nomor HP</label>
                <input type="text" name="no_hp"
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Lapangan</label>
                <input type="text" class="form-control"
                       value="<?= htmlspecialchars($lapangan['nama_lapangan']) ?>"
                       readonly>
            </div>

            <div class="mb-3">
                <label>Tanggal Booking</label>
                <input type="date" name="tanggal"
                       min="<?= date('Y-m-d') ?>"
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Jam Booking</label>
                <select name="jam" class="form-select" required>
                    <?php
                    for ($i = 8; $i <= 22; $i++) {
                        $jam = sprintf("%02d:00", $i);
                        echo "<option value='$jam'>$jam</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label>Durasi (Jam)</label>
                <select name="durasi" class="form-select">
                    <option value="1">1 Jam</option>
                    <option value="2">2 Jam</option>
                    <option value="3">3 Jam</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Booking
            </button>

            <a href="index.php" class="btn btn-secondary">
                Kembali
            </a>

        </form>
    </div>
</div>

</body>
</html>
