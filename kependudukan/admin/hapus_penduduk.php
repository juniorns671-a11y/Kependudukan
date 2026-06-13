<?php

session_start();

if(!isset($_SESSION['username']))
{
    header("Location: ../login.php");
    exit;
}

include "../config/koneksi.php";

$id = $_GET['id'];

mysqli_query(
    $conn,
    "DELETE FROM penduduk
     WHERE id='$id'"
);

echo "
<script>
    alert('Data berhasil dihapus');
    window.location='penduduk.php';
</script>
";

?>