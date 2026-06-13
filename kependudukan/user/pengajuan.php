<?php

session_start();

include "../config/koneksi.php";

if(isset($_POST['ajukan']))
{
    $nama = $_POST['nama'];
    $jenis_surat = $_POST['jenis_surat'];
    $keterangan = $_POST['keterangan'];

    mysqli_query(
        $conn,
        "INSERT INTO pengajuan
        (nama, jenis_surat, keterangan)

        VALUES

        (
            '$nama',
            '$jenis_surat',
            '$keterangan'
        )"
    );

    echo "
    <script>
        alert('Pengajuan berhasil dikirim');
    </script>
    ";
}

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

        <div class="card-header bg-success text-white">

            <h4>Pengajuan Surat</h4>

        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">

                    <label>Nama</label>

                    <input
                    type="text"
                    name="nama"
                    class="form-control"
                    required>

                </div>

                <div class="mb-3">

                    <label>Jenis Surat</label>

                    <select
                    name="jenis_surat"
                    class="form-control">

                        <option>
                            Surat Domisili
                        </option>

                        <option>
                            Surat Pengantar KTP
                        </option>

                        <option>
                            Surat Pengantar KK
                        </option>

                    </select>

                </div>

                <div class="mb-3">

                    <label>Keterangan</label>

                    <textarea
                    name="keterangan"
                    class="form-control"></textarea>

                </div>

                <button
                type="submit"
                name="ajukan"
                class="btn btn-success">

                    Ajukan Surat

                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>