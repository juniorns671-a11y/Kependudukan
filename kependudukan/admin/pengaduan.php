<?php
session_start();
include "../config/koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pengaduan Pelayanan</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<div class="sidebar-admin">

    <h3>Sistem Admin</h3>

    <a href="../dashboard.php">
        Dashboard
    </a>

    <a href="penduduk.php">
        Data Penduduk
    </a>

    <a href="pengajuan.php">
        Pengajuan Surat
    </a>

    <a href="arsip_pengajuan.php">
        Arsip Pengajuan
    </a>

    <a href="pengaduan.php" class="active">
        Pengaduan Pelayanan
    </a>

    <a href="laporan_penduduk.php">
        Cetak Data Penduduk
    </a>

    <a href="../logout.php">
        Logout
    </a>

</div>

<div class="content">

    <div class="card shadow">

        <div class="card-header bg-danger text-white">
            <h3>Data Pengaduan Pelayanan</h3>
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <thead>

                <tr>
                    <th>No</th>
                    <th>Nama Pengadu</th>
                    <th>Hubungan</th>
                    <th>Nama Pegawai</th>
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
                    "SELECT * FROM pengaduan
                     ORDER BY tanggal_pengaduan DESC"
                );

                while($data = mysqli_fetch_assoc($query))
                {
                ?>

                <tr>

                    <td><?= $no++; ?></td>

                    <td><?= $data['nama_pengadu']; ?></td>

                    <td><?= $data['hubungan_pengadu']; ?></td>

                    <td><?= $data['nama_pegawai']; ?></td>

                    <td><?= $data['kategori']; ?></td>

                    <td>

                    <?php

                    if($data['status_pengaduan'] == "Baru")
                    {
                        $warna = "warning";
                    }
                    elseif($data['status_pengaduan'] == "Diproses")
                    {
                        $warna = "primary";
                    }
                    elseif($data['status_pengaduan'] == "Selesai")
                    {
                        $warna = "success";
                    }
                    else
                    {
                        $warna = "secondary";
                    }

                    ?>

                    <span class="badge bg-<?= $warna ?>">
                        <?= $data['status_pengaduan']; ?>
                    </span>

                    </td>

                    <td>
                        
                        <a href="detail_pengaduan.php?id=<?= $data['id'] ?>"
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