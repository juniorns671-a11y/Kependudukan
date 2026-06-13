<?php
session_start();
include '../config/koneksi.php';
?>

<!DOCTYPE html>
<html>

<head>

    <title>Pengaduan Pelayanan</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<?php include "sidebar.php"; ?>

<div class="content">

    <div class="card shadow">

        <div class="card-header bg-danger text-white">

            <h3 class="mb-0">
                Pengaduan Pelayanan
            </h3>

        </div>

        <div class="card-body">

            <form
                action="simpan_pengaduan.php"
                method="POST"
                enctype="multipart/form-data">

                <div class="mb-3">
    <label class="form-label">
        Nama Pengadu
    </label>

    <input
        type="text"
        name="nama_pengadu"
        class="form-control"
        required>
</div>

<div class="mb-3">
    <label class="form-label">
        Hubungan Dengan Pemilik Akun
    </label>

    <select
        name="hubungan_pengadu"
        class="form-control"
        required>

        <option value="">
            -- Pilih Hubungan --
        </option>

        <option>Diri Sendiri</option>
        <option>Ayah</option>
        <option>Ibu</option>
        <option>Suami</option>
        <option>Istri</option>
        <option>Anak</option>
        <option>Saudara</option>
        <option>Lainnya</option>

    </select>
</div>

                <div class="mb-3">

                    <label class="form-label">
                        Jenis Surat
                    </label>

                    <input
                        type="text"
                        name="jenis_surat"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Nama Pegawai
                    </label>

                    <input
                        type="text"
                        name="nama_pegawai"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Kategori Pengaduan
                    </label>

                    <select
                        name="kategori"
                        class="form-control">

                        <option>Sikap Pegawai</option>

                        <option>Pelayanan Lambat</option>

                        <option>Informasi Tidak Jelas</option>

                        <option>Pungutan Liar</option>

                        <option>Lainnya</option>

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Kronologi Kejadian
                    </label>

                    <textarea
                        name="kronologi"
                        rows="5"
                        class="form-control"></textarea>

                </div>

                <div class="mb-4">

                    <label class="form-label">
                        Upload Bukti Foto
                    </label>

                    <input
                        type="file"
                        name="bukti_foto"
                        class="form-control">

                </div>

                <button
                    type="submit"
                    class="btn btn-danger">

                    Kirim Pengaduan

                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>