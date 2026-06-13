<?php

session_start();

include "../config/koneksi.php";

$nik = $_SESSION['username'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM penduduk WHERE nik='$nik'"
);

$data = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html>
<meta name="viewport"
      content="width=device-width, initial-scale=1">

<title>Dashboard Warga</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content">

    <div class="card shadow">

        <div class="card-header bg-warning">

            <h4>Data Profil</h4>

        </div>

        <div class="card-body">

            <table class="table">

                <tr>
                    <th>Nama</th>
                    <td><?php echo $data['nama']; ?></td>
                </tr>

                <tr>
                    <th>NIK</th>
                    <td><?php echo $data['nik']; ?></td>
                </tr>

                <tr>
                    <th>Alamat</th>
                    <td><?php echo $data['alamat']; ?></td>
                </tr>

                <tr>
                    <th>Tanggal Lahir</th>
                    <td><?php echo $data['tanggal_lahir']; ?></td>
                </tr>

                <tr>
                    <th>Jenis Kelamin</th>
                    <td><?php echo $data['jenis_kelamin']; ?></td>
                </tr>

            </table>

        </div>

    </div>

</div>

</body>
</html>