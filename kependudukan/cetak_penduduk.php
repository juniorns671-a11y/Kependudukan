<?php

include "config/koneksi.php";

$query = mysqli_query(
    $conn,
    "SELECT *
     FROM penduduk
     ORDER BY nama ASC"
);

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Laporan Data Penduduk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<style>

body{
    padding:20px;
}

h2{
    text-align:center;
    margin-bottom:20px;
}

</style>

</head>

<body>

<h2>
    LAPORAN DATA PENDUDUK
</h2>

<table class="table table-bordered">

    <thead class="table-success">

        <tr>

            <th>No</th>
            <th>Nama</th>
            <th>Alamat</th>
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

        <td><?= $no++; ?></td>

        <td><?= $data['nama']; ?></td>

        <td><?= $data['alamat']; ?></td>

        <td><?= $data['jenis_kelamin']; ?></td>

    </tr>

    <?php

    }

    ?>

    </tbody>

</table>

<script>

window.print();

</script>

</body>
</html>