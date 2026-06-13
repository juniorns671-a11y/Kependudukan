<?php

include "../config/koneksi.php";

$query = mysqli_query(
    $conn,
    "SELECT * FROM pengajuan"
);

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

        <div class="card-header bg-info text-white">

            <h4>Status Pengajuan</h4>

        </div>

        <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead>

                    <tr>

                        <th>No</th>
                        <th>Nama</th>
                        <th>Jenis Surat</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Download Surat</th>

                    </tr>

                </thead>

                <tbody>

                <?php

                $no = 1;

                while($data = mysqli_fetch_assoc($query))
                {

                ?>

                <tr>

                    <td><?php echo $no++; ?></td>

                    <td><?php echo $data['nama']; ?></td>

                    <td><?php echo $data['jenis_surat']; ?></td>

                    <td><?php echo $data['keterangan']; ?></td>

                    <td>

<span class="badge bg-warning">

    <?php echo $data['status']; ?>

</span>

</td>

<td>

<?php

if(
$data['status'] == "Disetujui"
&&
$data['file_surat'] != ""
)
{
?>

<small class="text-success">
📄 Surat tersedia sejak:
<?php
echo date(
    'd M Y H:i',
    strtotime($data['tanggal_upload'])
);
?>
</small>

<br><br>

<a href="../surat/<?php echo $data['file_surat']; ?>"
class="btn btn-success btn-sm"
target="_blank">

Download

</a>

<?php
}
else
{
echo "-";
}
?>

</td>

</tr>

                <?php

                }

                ?>

                </tbody>

            </table>

            </div>

        </div>

    </div>

</div>

</body>
</html>