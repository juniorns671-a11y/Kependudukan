<?php

session_start();
include "../config/koneksi.php";

$id = $_GET['id'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM pengaduan
     WHERE id='$id'"
);

$data = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Detail Pengaduan Saya</title>

<link rel="stylesheet" href="../assets/css/style.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-success text-white">
            <h3 class="mb-0">Detail Pengaduan Saya</h3>
        </div>

        <div class="card-body">

            <div class="mb-3">
                <label><strong>Nama Pengadu</strong></label>
                <input type="text"
                       class="form-control"
                       value="<?= $data['nama_pengadu']; ?>"
                       readonly>
            </div>

            <div class="mb-3">
                <label><strong>Hubungan Dengan Pemilik Akun</strong></label>
                <input type="text"
                       class="form-control"
                       value="<?= $data['hubungan_pengadu']; ?>"
                       readonly>
            </div>

            <div class="mb-3">
                <label><strong>Jenis Surat</strong></label>
                <input type="text"
                       class="form-control"
                       value="<?= $data['jenis_surat']; ?>"
                       readonly>
            </div>

            <div class="mb-3">
                <label><strong>Nama Pegawai</strong></label>
                <input type="text"
                       class="form-control"
                       value="<?= $data['nama_pegawai']; ?>"
                       readonly>
            </div>

            <div class="mb-3">
                <label><strong>Kategori</strong></label>
                <input type="text"
                       class="form-control"
                       value="<?= $data['kategori']; ?>"
                       readonly>
            </div>

            <div class="mb-3">
                <label><strong>Kronologi</strong></label>

                <textarea class="form-control"
                          rows="5"
                          readonly><?= $data['kronologi']; ?></textarea>
            </div>

            <div class="mb-3">

                <label><strong>Foto Bukti</strong></label>

                <br>

                <?php if($data['bukti_foto'] != "") { ?>

                    <img
                    src="../uploads/pengaduan/<?= $data['bukti_foto']; ?>"
                    class="img-thumbnail"
                    style="max-width:500px;">

                <?php } else { ?>

                    <div class="alert alert-secondary">
                        Tidak ada foto bukti.
                    </div>

                <?php } ?>

            </div>

            <div class="mb-3">
                <label><strong>Status Pengaduan</strong></label>
                <input type="text"
                       class="form-control"
                       value="<?= $data['status_pengaduan']; ?>"
                       readonly>
            </div>

            <div class="mb-3">
                <label><strong>Catatan Admin</strong></label>

                <textarea class="form-control"
                          rows="4"
                          readonly><?= $data['catatan_admin']; ?></textarea>
            </div>

            <div class="mb-3">
                <label><strong>Tanggal Pengaduan</strong></label>
                <input type="text"
                       class="form-control"
                       value="<?= $data['tanggal_pengaduan']; ?>"
                       readonly>
            </div>

            <a href="pengaduan_saya.php"
               class="btn btn-secondary">
               ← Kembali
            </a>

        </div>

    </div>

</div>

</body>
</html>