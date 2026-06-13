<?php

$halaman = basename($_SERVER['PHP_SELF']);

?>

<div class="sidebar">

    <h3>Sistem Warga</h3>

    <a href="dashboard.php"
       class="<?php echo ($halaman == 'dashboard.php') ? 'active' : ''; ?>">
       Dashboard
    </a>

    <a href="pengajuan.php"
       class="<?php echo ($halaman == 'pengajuan.php') ? 'active' : ''; ?>">
       Ajukan Surat
    </a>

    <a href="status.php"
       class="<?php echo ($halaman == 'status.php') ? 'active' : ''; ?>">
       Status Pengajuan
    </a>

    <a href="pengaduan.php"
       class="<?php echo ($halaman == 'pengaduan.php') ? 'active' : ''; ?>">
       Pengaduan Pelayanan
    </a>

    <a href="pengaduan_saya.php"
       class="<?php echo ($halaman == 'pengaduan_saya.php') ? 'active' : ''; ?>">
       Pengaduan Saya
    </a>

    <a href="profil.php"
       class="<?php echo ($halaman == 'profil.php') ? 'active' : ''; ?>">
       Profil Saya
    </a>

    <a href="../logout.php">
       Logout
    </a>

</div>