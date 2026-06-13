<?php

session_start();

include "../config/koneksi.php";

$query = mysqli_query(
    $conn,
    "SELECT * FROM pengajuan
     WHERE status='Arsip'"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Arsip Pengajuan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>
<body>

<div class="sidebar-admin">
    
<h4 class="text-white text-center mb-4">
    Sistem Admin
</h4>

    <a href="../dashboard.php">
        Dashboard
    </a>

    <a href="penduduk.php">
        Data Penduduk
    </a>

    <a href="pengajuan.php">
        Pengajuan Surat
    </a>

    <a href="arsip_pengajuan.php" class="active">
        Arsip Pengajuan
    </a>

    <a href="pengaduan.php">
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

<table class="table table-bordered">

<div class="card shadow">

    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h4 class="mb-0">
                Data Arsip Pengajuan
            </h4>

            <span class="badge bg-secondary">
                Total Arsip:
                <?php echo mysqli_num_rows($query); ?>
            </span>

        </div>

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead class="table-primary">

                    <tr>

                        <th>No</th>
                        <th>Nama</th>
                        <th>Jenis Surat</th>
                        <th>Status</th>
                        <th>Aksi</th>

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

                    <td>

                        <span class="badge bg-secondary">
                            Arsip
                        </span>

                    </td>

                    <td>

                        <a href="pulihkan.php?id=<?php echo $data['id']; ?>"
                            class="btn btn-success btn-sm">

                        Pulihkan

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

</table>

</div>

</body>
</html>