<?php

session_start();
include "../config/koneksi.php";

$nik = $_SESSION['username'];

$qPenduduk = mysqli_query(
    $conn,
    "SELECT * FROM penduduk
     WHERE nik='$nik'"
);

$dataPenduduk = mysqli_fetch_assoc($qPenduduk);

$id_penduduk = $dataPenduduk['id'];

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Pengaduan Saya</title>

<link rel="stylesheet" href="../assets/css/style.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

</head>

<body>

<?php include "sidebar.php"; ?>

<div class="content">

    <div class="card shadow">

        <div class="card-header bg-success text-white">
            <h3>Riwayat Pengaduan Saya</h3>
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <thead>

                    <tr>
                        <th>No</th>
                        <th>Nama Pengadu</th>
                        <th>Pegawai</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                <?php

                $no = 1;

                $query = mysqli_query(
                    $conn,
                    "SELECT *
                     FROM pengaduan
                     WHERE id_penduduk='$id_penduduk'
                     ORDER BY tanggal_pengaduan DESC"
                );

                while($data = mysqli_fetch_assoc($query))
                {

                ?>

                <tr>

                    <td><?= $no++; ?></td>

                    <td><?= $data['nama_pengadu']; ?></td>

                    <td><?= $data['nama_pegawai']; ?></td>

                    <td><?= $data['kategori']; ?></td>

                    <td>

                    <?php

                    if($data['status_pengaduan']=="Baru")
                    {
                        $warna = "warning";
                    }
                    elseif($data['status_pengaduan']=="Diproses")
                    {
                        $warna = "primary";
                    }
                    else
                    {
                        $warna = "success";
                    }

                    ?>

                    <span class="badge bg-<?= $warna ?>">
                        <?= $data['status_pengaduan']; ?>
                    </span>

                    </td>

                    <td>

                        <a
                        href="detail_pengaduan_saya.php?id=<?= $data['id']; ?>"
                        class="btn btn-primary btn-sm">

                        Detail

                        </a>

                    </td>

                </tr>

                <?php
                }
                ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>