<?php

include "config/koneksi.php";

$cari = "";

if(isset($_GET['cari']))
{
    $cari = $_GET['cari'];
}

if($cari != "")
{
    $query = mysqli_query(
        $conn,
        "SELECT * FROM penduduk
         WHERE nama LIKE '%$cari%'
         ORDER BY nama ASC"
    );
}
else
{
    $query = mysqli_query(
        $conn,
        "SELECT * FROM penduduk
         ORDER BY nama ASC"
    );
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Informasi Penduduk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<link rel="stylesheet"
      href="assets/css/style.css">

</head>

<body style="background:#f5f7fa;">

<div class="container mt-5">

            <a href="index.php"
            
                class="btn btn-secondary">

                ← Kembali

            </a>

    <div class="card shadow">

        <div class="card-header bg-success text-white">

            <h3 class="mb-0">
                Informasi Data Penduduk
            </h3>

        </div>

        <div class="card-body">
        <form method="GET" class="mb-3">

<div class="row">

    <div class="col-md-6">

        <label class="form-label">
            <strong>Cari Nama Penduduk</strong>
        </label>

        <input
            type="text"
            name="cari"
            class="form-control"
            placeholder="Masukkan nama penduduk..."
            value="<?= isset($_GET['cari']) ? $_GET['cari'] : ''; ?>">

    </div>

    <div class="col-md-2 d-flex align-items-end">

        <button
            type="submit"
            class="btn btn-success w-100">

            Cari

        </button>

    </div>

    <div class="col-md-2 d-flex align-items-end">

        <a href="informasi_penduduk.php"
            class="btn btn-secondary w-100">

        Reset

        </a>

    </div>

    <div class="col-md-2 d-flex align-items-end">

        <a href="cetak_penduduk.php"
            class="btn btn-danger w-100">

        Cetak PDF

        </a>

    </div>

</div>

</form>

            <p class="text-muted">

                Data ini disediakan untuk kebutuhan
                informasi dan penelitian.

            </p>

            <table class="table table-bordered table-striped">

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

                    <td>
                        <?= $data['nama']; ?>
                    </td>

                    <td>
                        <?= $data['alamat']; ?>
                    </td>

                    <td>
                        <?= $data['jenis_kelamin']; ?>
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