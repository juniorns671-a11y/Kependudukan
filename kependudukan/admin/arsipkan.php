<?php

include "../config/koneksi.php";

$id = $_GET['id'];

mysqli_query(
    $conn,
    "UPDATE pengajuan
     SET status='Arsip'
     WHERE id='$id'"
);

header("Location: pengajuan.php");

?>