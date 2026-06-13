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
    "SELECT * FROM pengajuan
     WHERE status != 'Arsip'"
);

?>

<!DOCTYPE html>
<html>
<head>

<meta name="viewport"
      content="width=device-width, initial-scale=1">

    <title>Data Pengajuan</title>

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

    <a href="pengajuan.php" class="active">
        Pengajuan Surat
    </a>

    <a href="arsip_pengajuan.php">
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

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>

            Data Pengajuan Surat

        </h2>

        <a href="laporan_pengajuan.php"
            target="_blank"
            class="btn btn-danger">

            📄 Cetak Laporan Pengajuan

        </a>

</div>

    <div class="card shadow">

        <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead class="table-primary">

                    <tr>

                        <th>No</th>
                        <th>Nama</th>
                        <th>Jenis Surat</th>
                        <th>Keterangan</th>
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

                    <td><?php echo $data['keterangan']; ?></td>

                    <td>

<?php

if($data['status'] == "Menunggu")
{
    echo '<span class="badge bg-warning">Menunggu</span>';
}
elseif($data['status'] == "Disetujui")
{
    echo '<span class="badge bg-success">Disetujui</span>';
}
else
{
    echo '<span class="badge bg-danger">Ditolak</span>';
}

?>

</td>

<td>

<?php

if($data['status'] == "Menunggu")
{
?>

<a href="setujui.php?id=<?php echo $data['id']; ?>"
   class="btn btn-success btn-sm">
   Setujui
</a>

<a href="tolak.php?id=<?php echo $data['id']; ?>"
   class="btn btn-danger btn-sm">
   Tolak
</a>

<?php
}

elseif($data['status'] == "Disetujui")
{

    if(empty($data['file_surat']))
    {
?>

<a href="upload_surat.php?id=<?php echo $data['id']; ?>"
   class="btn btn-primary btn-sm">
   Upload Surat
</a>

<?php
    }
    else
    {
?>

<span class="badge bg-success">
✓ Surat Sudah Dikirim
</span>

<br>

<small class="text-muted">
<?php echo date(
    'd M Y H:i',
    strtotime($data['tanggal_upload'])
); ?>
</small>

<br><br>

<a href="upload_surat.php?id=<?php echo $data['id']; ?>"
   class="btn btn-warning btn-sm">
   Upload Ulang
</a>

<a href="arsipkan.php?id=<?php echo $data['id']; ?>"
class="btn btn-secondary btn-sm mt-1">

Arsipkan

</a>

<?php
    }
}

else
{
?>

<span class="text-danger">
Pengajuan Ditolak
</span>

<?php
}

?>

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

</div>

</body>
</html>