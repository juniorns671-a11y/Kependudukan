<?php

include "config/koneksi.php";

$totalPenduduk =
mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM penduduk")
);

$totalPengajuan =
mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM pengajuan")
);

?>

<!DOCTYPE html>
<html>
<head>

<meta name="viewport"
      content="width=device-width, initial-scale=1">

<title>Sistem Kependudukan</title>

<link rel="icon"
      type="image/png"
      href="assets/img/logo.png">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

<link rel="preconnect"
href="https://fonts.googleapis.com">

<link rel="preconnect"
href="https://fonts.gstatic.com"
crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
rel="stylesheet">

</head>

<body class="landing-page">

<div class="landing-card">

    <div class="logo-watermark">

        <img src="assets/img/logo.png">

    </div>

    <h1>
        Sistem Informasi Kependudukan
    </h1>

    <p class="subtitle">

        Pelayanan Administrasi Kependudukan
        Secara Cepat, Mudah dan Online

    </p>

    <hr>

    <div class="fitur">

    <p>✓ Layanan Pengajuan Surat Kependudukan Berbasis Web</p>

    <p>✓ Sistem Pengaduan Pelayanan dan Tindak Lanjut</p>

    <p>✓ Penyediaan Informasi Data Penduduk untuk Penelitian</p>

    <p>✓ Monitoring Status dan Unduh Dokumen Digital</p>

</div>

    <div class="stat-card">

        <h3>
            <?php echo $totalPenduduk; ?>
        </h3>

        <p>Penduduk</p>

    </div>

    <div class="d-grid gap-3 mt-4">

<a href="informasi_penduduk.php"
    class="btn btn-success btn-lg">

   📊 Lihat Informasi Penduduk

</a>

<a href="login.php"
   class="btn btn-success btn-lg">

   🔐 Masuk ke Sistem

</a>

</div>

</body>
</html>