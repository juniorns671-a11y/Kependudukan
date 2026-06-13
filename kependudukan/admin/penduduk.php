<?php

session_start();

if(!isset($_SESSION['username']))
{
    header("Location: ../login.php");
    exit;
}

include "../config/koneksi.php";

$cari = "";

if(isset($_GET['cari']))
{
    $cari = $_GET['cari'];

    $query = mysqli_query(
        $conn,
        "SELECT * FROM penduduk
         WHERE nama LIKE '%$cari%'
         OR nik LIKE '%$cari%'"
    );
}
else
{
    $query = mysqli_query(
        $conn,
        "SELECT * FROM penduduk"
    );
}

?>

<!DOCTYPE html>
<html>
<head>

<meta name="viewport"
      content="width=device-width, initial-scale=1">

    <title>Data Penduduk</title>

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

    <a href="penduduk.php" class="active">
        Data Penduduk
    </a>

    <a href="pengajuan.php">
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

        <h2>Data Penduduk</h2>

        <a href="tambah_penduduk.php"
           class="btn btn-success">

           + Tambah Penduduk

        </a>

    </div>

    <form method="GET" class="mb-4">

    <div class="row">

        <div class="col-md-10">

            <input
                type="text"
                name="cari"
                class="form-control"
                placeholder="Cari berdasarkan Nama atau NIK"
                value="<?php echo $cari; ?>">

        </div>

        <div class="col-md-2">

            <button
                type="submit"
                class="btn btn-primary w-100">

                Cari

            </button>

        </div>

    </div>

</form>

    <div class="card shadow-sm">

        <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead class="table-primary">

                    <tr>
                        <th>No</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Tanggal Lahir</th>
                        <th>Jenis Kelamin</th>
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

    <td><?php echo $data['nik']; ?></td>

    <td><?php echo $data['nama']; ?></td>

    <td><?php echo $data['alamat']; ?></td>

    <td><?php echo $data['tanggal_lahir']; ?></td>

    <td><?php echo $data['jenis_kelamin']; ?></td>

    <td>

    <a href="edit_penduduk.php?id=<?php echo $data['id']; ?>"
       class="btn btn-warning btn-sm">

       Edit

    </a>

    <a href="hapus_penduduk.php?id=<?php echo $data['id']; ?>"
       class="btn btn-danger btn-sm"
       onclick="return confirm('Yakin ingin menghapus data ini?')">

       Hapus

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

</div>

</body>
</html>