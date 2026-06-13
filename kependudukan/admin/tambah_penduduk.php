<?php

session_start();

if(!isset($_SESSION['username']))
{
    header("Location: ../login.php");
    exit;
}

include "../config/koneksi.php";

if(isset($_POST['simpan']))
{
    $nik            = $_POST['nik'];
    $nama           = $_POST['nama'];
    $alamat         = $_POST['alamat'];
    $tanggal_lahir  = $_POST['tanggal_lahir'];
    $jenis_kelamin  = $_POST['jenis_kelamin'];

    mysqli_query(
        $conn,
        "INSERT INTO penduduk
        (nik,nama,alamat,tanggal_lahir,jenis_kelamin)

        VALUES

        (
        '$nik',
        '$nama',
        '$alamat',
        '$tanggal_lahir',
        '$jenis_kelamin'
        )"
    );

    echo "
    <script>
        alert('Data berhasil ditambahkan');
        window.location='penduduk.php';
    </script>
    ";
}

?>

<!DOCTYPE html>
<html>
<head>

<meta name="viewport"
      content="width=device-width, initial-scale=1">

    <title>Tambah Penduduk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/style.css">

</head>
<body>

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="../dashboard.php">
            Sistem Kependudukan
        </a>
    </div>
</nav>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card shadow-sm">

                <div class="card-header bg-success text-white">

                    <h4 class="mb-0">
                        Tambah Data Penduduk
                    </h4>

                </div>

                <div class="card-body">

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">
                                NIK
                            </label>

                            <input
                                type="text"
                                name="nik"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Nama
                            </label>

                            <input
                                type="text"
                                name="nama"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Alamat
                            </label>

                            <textarea
                                name="alamat"
                                class="form-control"
                                rows="3"
                                required></textarea>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Tanggal Lahir
                            </label>

                            <input
                                type="date"
                                name="tanggal_lahir"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Jenis Kelamin
                            </label>

                            <select
                                name="jenis_kelamin"
                                class="form-select">

                                <option>Laki-laki</option>
                                <option>Perempuan</option>

                            </select>

                        </div>

                        <button
                            type="submit"
                            name="simpan"
                            class="btn btn-success">

                            Simpan

                        </button>

                        <a href="penduduk.php"
                           class="btn btn-secondary">

                           Kembali

                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>