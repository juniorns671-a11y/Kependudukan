<?php

include "../config/koneksi.php";

$id = $_POST['id'];

$status_pengaduan = $_POST['status_pengaduan'];

$catatan_admin = $_POST['catatan_admin'];

mysqli_query(
    $conn,
    "UPDATE pengaduan
    SET
        status_pengaduan='$status_pengaduan',
        catatan_admin='$catatan_admin'
    WHERE id='$id'"
);

echo "
<script>
alert('Tindak lanjut berhasil disimpan');
window.location='pengaduan.php';
</script>
";

?>