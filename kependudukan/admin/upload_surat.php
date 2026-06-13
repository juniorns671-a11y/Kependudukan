<?php

include "../config/koneksi.php";

$id = $_GET['id'];

if(isset($_POST['upload']))
{

$nama_file = $_FILES['file_surat']['name'];

$tmp_file = $_FILES['file_surat']['tmp_name'];

move_uploaded_file(
    $tmp_file,
    "../surat/" . $nama_file
);

mysqli_query(
    $conn,
    "UPDATE pengajuan
     SET file_surat='$nama_file',
         tanggal_upload=NOW()
     WHERE id='$id'"
);

echo "

<script>

alert('Surat berhasil diupload');

window.location='pengajuan.php';

</script>

";

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Upload Surat</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<h2>Upload Surat PDF</h2>

<form method="POST"
      enctype="multipart/form-data">

<input type="file"
       name="file_surat"
       accept=".pdf"
       class="form-control mb-3"
       required>

<button type="submit"
        name="upload"
        class="btn btn-success">

Upload

</button>

</form>

</div>

</body>
</html>