
<?php
include 'config.php';

$query = mysqli_query($koneksi,
    "SELECT booking.*, lapangan.nama_lapangan
     FROM booking
     JOIN lapangan ON booking.lapangan_id = lapangan.id
     ORDER BY booking.id DESC");

function e($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Booking</title>
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">

    <h2 class="mb-4">Daftar Booking Futsal</h2>

    <a href="index.php" class="btn btn-primary mb-3">
        Tambah Booking
    </a>

    <div class="table-responsive">
    <table class="table table-bordered table-striped bg-white">

        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>No HP</th>
                <th>Lapangan</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Durasi</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        <?php $no = 1; ?>
        <?php while ($row = mysqli_fetch_assoc($query)) { ?>

            <tr>
                <td><?= $no++ ?></td>
                <td><?= e($row['nama_pelanggan']) ?></td>
                <td><?= e($row['no_hp']) ?></td>
                <td><?= e($row['nama_lapangan']) ?></td>
                <td><?= e($row['tanggal']) ?></td>
                <td><?= e($row['jam']) ?></td>
                <td><?= e($row['durasi']) ?> Jam</td>
                <td>
                    Rp <?= number_format($row['total_harga']) ?>
                </td>
                <td><?= e($row['status']) ?></td>
                <td>
                    <form action="hapus_booking.php"
                          method="POST"
                          onsubmit="return confirm('Hapus booking ini?')">

                        <input type="hidden" name="id"
                               value="<?= $row['id'] ?>">

                        <button class="btn btn-danger btn-sm">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>

        <?php } ?>

        </tbody>
    </table>
    </div>
</div>

</body>
</html>
