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

<title>Detail Pengaduan Pelayanan</title>

<link rel="stylesheet" href="../assets/css/style.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-danger text-white">
            <h3 class="mb-0">Detail Pengaduan Pelayanan</h3>
        </div>

        <div class="card-body">

        <form
            method="POST"
            action="update_pengaduan.php">

            <div class="mb-3">
                <label class="form-label">
                    <strong>Nama Pengadu</strong>
                </label>

                <input
                    type="text"
                    class="form-control"
                    value="<?= $data['nama_pengadu']; ?>"
                    readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    <strong>Hubungan Dengan Pemilik Akun</strong>
                </label>

                <input
                    type="text"
                    class="form-control"
                    value="<?= $data['hubungan_pengadu']; ?>"
                    readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    <strong>Jenis Surat</strong>
                </label>

                <input
                    type="text"
                    class="form-control"
                    value="<?= $data['jenis_surat']; ?>"
                    readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    <strong>Nama Pegawai Yang Dilaporkan</strong>
                </label>

                <input
                    type="text"
                    class="form-control"
                    value="<?= $data['nama_pegawai']; ?>"
                    readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    <strong>Kategori Pengaduan</strong>
                </label>

                <input
                    type="text"
                    class="form-control"
                    value="<?= $data['kategori']; ?>"
                    readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    <strong>Kronologi Kejadian</strong>
                </label>

                <textarea
                    class="form-control"
                    rows="6"
                    readonly><?= $data['kronologi']; ?></textarea>
            </div>

            <div class="mb-3">

                <label class="form-label">
                    <strong>Foto Bukti</strong>
                </label>

                <br>

                <?php if($data['bukti_foto'] != "") { ?>

                    <img
                        src="../uploads/pengaduan/<?= $data['bukti_foto']; ?>"
                        class="img-thumbnail"
                        style="max-width:800px;">

                <?php } else { ?>

                    <div class="alert alert-secondary">
                        Tidak ada foto bukti yang diunggah.
                    </div>

                <?php } ?>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    <strong>Status Pengaduan</strong>
                </label>

                <select
                    name="status_pengaduan"
                    class="form-control">

                    <option value="Baru"
                    <?= $data['status_pengaduan']=='Baru' ? 'selected' : ''; ?>>
                    Baru
                    </option>

                    <option value="Diproses"
                    <?= $data['status_pengaduan']=='Diproses' ? 'selected' : ''; ?>>
                    Diproses
                    </option>

                    <option value="Selesai"
                    <?= $data['status_pengaduan']=='Selesai' ? 'selected' : ''; ?>>
                    Selesai
                    </option>

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    <strong>Catatan Admin</strong>
                </label>

                <textarea
                    name="catatan_admin"
                    class="form-control"
                    rows="4"><?= $data['catatan_admin']; ?></textarea>

            </div>

            <div class="mb-4">
                <label class="form-label">
                    <strong>Tanggal Pengaduan</strong>
                </label>

                <input
                    type="text"
                    class="form-control"
                    value="<?= $data['tanggal_pengaduan']; ?>"
                    readonly>
            </div>

            <input
                type="hidden"
                name="id"
                value="<?= $data['id']; ?>">

            <button
                type="submit"
                class="btn btn-success">
                Simpan Tindak Lanjut
            </button>

            <a
                href="pengaduan.php"
                class="btn btn-secondary">
                ← Kembali
            </a>

        </form>

        </div>

    </div>

</div>

</body>
</html>