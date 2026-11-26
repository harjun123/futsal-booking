
<?php
include 'config.php';

$data = mysqli_query($koneksi, "SELECT * FROM lapangan");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking Lapangan Futsal</title>
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4">
        Booking Lapangan Futsal
    </h2>

    <div class="row">

    <?php while ($l = mysqli_fetch_assoc($data)) { ?>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4><?= htmlspecialchars($l['nama_lapangan']) ?></h4>

                    <p>
                        Harga:
                        Rp <?= number_format($l['harga']) ?>/jam
                    </p>

                    <a href="booking.php?id=<?= $l['id'] ?>"
                       class="btn btn-primary">
                       Booking Sekarang
                    </a>
                </div>
            </div>
        </div>

    <?php } ?>

    </div>

    <a href="daftar_booking.php" class="btn btn-success">
        Lihat Daftar Booking
    </a>
</div>

</body>
</html>
