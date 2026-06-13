<?php

session_start();
include "../config/koneksi.php";

$nik = $_SESSION['username'];

$qPenduduk = mysqli_query(
    $conn,
    "SELECT * FROM penduduk
     WHERE nik='$nik'"
);

$dataPenduduk = mysqli_fetch_assoc($qPenduduk);

$id_penduduk = $dataPenduduk['id'];

$nama_pengadu      = $_POST['nama_pengadu'];
$hubungan_pengadu  = $_POST['hubungan_pengadu'];

$jenis_surat  = $_POST['jenis_surat'];
$nama_pegawai = $_POST['nama_pegawai'];
$kategori     = $_POST['kategori'];
$kronologi    = $_POST['kronologi'];

$nama_file = "";

if($_FILES['bukti_foto']['name'] != "")
{
    $nama_file =
        time() . "_" .
        $_FILES['bukti_foto']['name'];

    move_uploaded_file(
        $_FILES['bukti_foto']['tmp_name'],
        "../uploads/pengaduan/" . $nama_file
    );
}

mysqli_query(
    $conn,
    "INSERT INTO pengaduan
    (
        id_penduduk,
        nama_pengadu,
        hubungan_pengadu,
        jenis_surat,
        nama_pegawai,
        kategori,
        kronologi,
        bukti_foto
    )
    VALUES
    (
        '$id_penduduk',
        '$nama_pengadu',
        '$hubungan_pengadu',
        '$jenis_surat',
        '$nama_pegawai',
        '$kategori',
        '$kronologi',
        '$nama_file'
    )"
);

echo "
<script>
alert('Pengaduan berhasil dikirim');
window.location='pengaduan.php';
</script>
";

?>