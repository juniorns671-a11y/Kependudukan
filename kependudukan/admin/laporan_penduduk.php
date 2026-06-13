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
    "SELECT * FROM penduduk"
);

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Laporan Data Penduduk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-4">

    <h2 class="text-center">
        LAPORAN DATA PENDUDUK
    </h2>

    <hr>

    <table class="table table-bordered">

        <thead class="table-dark">

            <tr>
                <th>No</th>
                <th>NIK</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Tanggal Lahir</th>
                <th>Jenis Kelamin</th>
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