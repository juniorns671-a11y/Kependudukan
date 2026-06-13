<?php

session_start();

include "../config/koneksi.php";

$nik = $_SESSION['username'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM penduduk WHERE nik='$nik'"
);

$data = mysqli_fetch_assoc($query);

$total_surat = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT * FROM pengajuan"
    )
);

$total_disetujui = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT * FROM pengajuan
         WHERE status='Disetujui'"
    )
);

$total_menunggu = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT * FROM pengajuan
         WHERE status='Menunggu'"
    )
);

$total_ditolak = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT * FROM pengajuan
         WHERE status='Ditolak'"
    )
);

$surat_terakhir = mysqli_query(
    $conn,
    "SELECT * FROM pengajuan
     ORDER BY id DESC
     LIMIT 1"
);

$data_surat = mysqli_fetch_assoc($surat_terakhir);

?>

<!DOCTYPE html>
<html>
<head>

<meta name="viewport"
      content="width=device-width, initial-scale=1">

<title>Dashboard Warga</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content">

    <div class="card shadow-sm mb-4">

        <div class="card-body">

        <h2>

            Selamat Datang,
            <?php echo $data['nama']; ?> 👋

        </h2>

        <p>

            <strong>NIK :</strong>
            <?php echo $data['nik']; ?>

        </p>

        <hr>

            <p>

                Silahkan gunakan menu di samping untuk mengakses layanan kependudukan.

            </p>

        </div>

    </div>

    <div class="row">

    <div class="col-md-3 mb-3">

        <div class="card shadow-sm text-center">

            <div class="card-body">

                <h2 class="text-primary">

                    <?php echo $total_surat; ?>

                </h2>

                <p>Total Surat</p>

            </div>

        </div>

    </div>

    <div class="col-md-3 mb-3">

        <div class="card shadow-sm text-center">

            <div class="card-body">

                <h2 class="text-success">

                    <?php echo $total_disetujui; ?>

                </h2>

                <p>Disetujui</p>

            </div>

        </div>

    </div>

    <div class="col-md-3 mb-3">

        <div class="card shadow-sm text-center">

            <div class="card-body">

                <h2 class="text-warning">

                    <?php echo $total_menunggu; ?>

                </h2>

                <p>Menunggu</p>

            </div>

        </div>

    </div>

    <div class="col-md-3 mb-3">

        <div class="card shadow-sm text-center">

            <div class="card-body">

                <h2 class="text-danger">

                    <?php echo $total_ditolak; ?>

                </h2>

                <p>Ditolak</p>

            </div>

        </div>

    </div>

</div>

<div class="card shadow-sm mt-4">

    <div class="card-body">

        <h4 class="mb-3">

            Pengajuan Terakhir

        </h4>

        <table class="table">

            <tr>
                <th width="200">Nama</th>
                <td><?php echo $data_surat['nama']; ?></td>
            </tr>

            <tr>
                <th>Jenis Surat</th>
                <td><?php echo $data_surat['jenis_surat']; ?></td>
            </tr>

            <tr>
                <th>Status</th>
                <td><?php echo $data_surat['status']; ?></td>
            </tr>

            <tr>
                <th>Keterangan</th>
                <td><?php echo $data_surat['keterangan']; ?></td>
            </tr>

        </table>

    </div>

</div>

</div>

</body>