<?php

session_start();

if(!isset($_SESSION['username']))
{
    header("Location: login.php");
    exit;
}

include "config/koneksi.php";

$query_total = mysqli_query(
    $conn,
    "SELECT * FROM penduduk"
);

$jumlah_penduduk = mysqli_num_rows($query_total);



$query_laki = mysqli_query(
    $conn,
    "SELECT * FROM penduduk
     WHERE jenis_kelamin='Laki-laki'"
);

$jumlah_laki = mysqli_num_rows($query_laki);



$query_perempuan = mysqli_query(
    $conn,
    "SELECT * FROM penduduk
     WHERE jenis_kelamin='Perempuan'"
);

$jumlah_perempuan = mysqli_num_rows($query_perempuan);



$query_pengajuan = mysqli_query(
    $conn,
    "SELECT * FROM pengajuan"
);

$jumlah_pengajuan = mysqli_num_rows($query_pengajuan);

$query_pengaduan_baru = mysqli_query(
    $conn,
    "SELECT * FROM pengaduan
     WHERE status_pengaduan='Baru'"
);

$jumlah_pengaduan_baru =
    mysqli_num_rows($query_pengaduan_baru);



$query_pengaduan_diproses = mysqli_query(
    $conn,
    "SELECT * FROM pengaduan
     WHERE status_pengaduan='Diproses'"
);

$jumlah_pengaduan_diproses =
    mysqli_num_rows($query_pengaduan_diproses);



$query_pengaduan_selesai = mysqli_query(
    $conn,
    "SELECT * FROM pengaduan
     WHERE status_pengaduan='Selesai'"
);

$jumlah_pengaduan_selesai =
    mysqli_num_rows($query_pengaduan_selesai);

?>

<!DOCTYPE html>
<html>
<head>

<meta name="viewport"
      content="width=device-width, initial-scale=1">

    <title>Dashboard Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<div class="sidebar-admin">

<h4 class="text-white text-center mb-4">
    Sistem Admin
</h4>

<a href="dashboard.php" class="active">
    Dashboard
</a>

    <a href="admin/penduduk.php">
        Data Penduduk
    </a>

    <a href="admin/pengajuan.php">
        Pengajuan Surat
    </a>

    <a href="admin/arsip_pengajuan.php">
        Arsip Pengajuan
    </a>

    <a href="admin/pengaduan.php">
        Pengaduan Pelayanan
    </a>

    <a href="admin/laporan_penduduk.php">
        Cetak Data Penduduk
    </a>

    <a href="logout.php">
        Logout
    </a>

</div>

<div class="content">

    <h2>
        Selamat Datang,
        <?php echo $_SESSION['username']; ?>
    </h2>

    <br>

    <div class="row">

    <div class="col-12 col-md-3 mb-3">

    <div class="card shadow-sm border-0">

        <div class="card-body">

            <h5>Total Penduduk</h5>

            <h2>
                <?php echo $jumlah_penduduk; ?>
            </h2>

        </div>

    </div>

</div>



<div class="col-12 col-md-3 mb-3">

    <div class="card shadow-sm border-0 bg-primary text-white">

        <div class="card-body">

            <h5>Laki-laki</h5>

            <h2>
                <?php echo $jumlah_laki; ?>
            </h2>

        </div>

    </div>

</div>



<div class="col-12 col-md-3 mb-3">

    <div class="card shadow-sm border-0 bg-danger text-white">

        <div class="card-body">

            <h5>Perempuan</h5>

            <h2>
                <?php echo $jumlah_perempuan; ?>
            </h2>

        </div>

    </div>

</div>

<div class="col-md-3 mb-3">

    <div class="card shadow-sm border-0 bg-success text-white">

        <div class="card-body">

            <h5>Pengajuan Surat</h5>

            <h2>
                <?php echo $jumlah_pengajuan; ?>
            </h2>

        </div>

    </div>

</div>

<div class="col-md-4 mb-3">

    <div class="card shadow-sm border-0 bg-warning text-dark">

        <div class="card-body">

            <h5>Pengaduan Baru</h5>

            <h2>
                <?= $jumlah_pengaduan_baru; ?>
            </h2>

        </div>

    </div>

</div>

<div class="col-md-4 mb-3">

    <div class="card shadow-sm border-0 bg-primary text-white">

        <div class="card-body">

            <h5>Pengaduan Diproses</h5>

            <h2>
                <?= $jumlah_pengaduan_diproses; ?>
            </h2>

        </div>

    </div>

</div>

<div class="col-md-4 mb-3">

    <div class="card shadow-sm border-0 bg-success text-white">

        <div class="card-body">

            <h5>Pengaduan Selesai</h5>

            <h2>
                <?= $jumlah_pengaduan_selesai; ?>
            </h2>

        </div>

    </div>

</div>

</div>

    <br>

    <div class="card shadow-sm mb-4">

    <div class="card-body">

        <h4>Grafik Penduduk</h4>

        <canvas id="grafikPenduduk" height="80"></canvas>

    </div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('grafikPenduduk');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: ['Laki-laki', 'Perempuan'],

        datasets: [{

            label: 'Jumlah Penduduk',

            data: [
                <?php echo $jumlah_laki; ?>,
                <?php echo $jumlah_perempuan; ?>
            ]

        }]

    }

});

</script>

</body>
</html>