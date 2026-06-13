<?php

session_start();

if(!isset($_SESSION['username']))
{
    header("Location: ../login.php");
    exit;
}

include "../config/koneksi.php";

$query = mysqli_query(
    $conn,
    "SELECT * FROM pengajuan"
);

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Laporan Pengajuan Surat</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-4">

    <h2 class="text-center">
        LAPORAN PENGAJUAN SURAT
    </h2>

    <p class="text-center">
        Tanggal Cetak :
        <?php echo date('d F Y H:i'); ?>
    </p>

    <p class="text-center">

    Sistem Informasi Kependudukan

    </p>

    <hr>

    <table class="table table-bordered">

        <thead class="table-dark">

            <tr>

                <th>No</th>
                <th>Nama</th>
                <th>Jenis Surat</th>
                <th>Keterangan</th>
                <th>Status</th>

            </tr>

        </thead>

        <tbody>

        <?php

        $no = 1;

        while($data = mysqli_fetch_assoc($query))
        {

        ?>

        <tr>

            <td><?php echo $no++; ?></td>

            <td><?php echo $data['nama']; ?></td>

            <td><?php echo $data['jenis_surat']; ?></td>

            <td><?php echo $data['keterangan']; ?></td>

            <td><?php echo $data['status']; ?></td>

        </tr>

        <?php

        }

        ?>

        </tbody>

    </table>

</div>

<script>

window.print();

</script>

</body>
</html>