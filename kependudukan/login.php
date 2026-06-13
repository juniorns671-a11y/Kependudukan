<?php

session_start();

include "config/koneksi.php";

if(isset($_POST['login']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query(
        $conn,
        "SELECT * FROM users
         WHERE username='$username'
         AND password='$password'"
    );

    $cek = mysqli_num_rows($query);

    if($cek > 0)
    {
        $data = mysqli_fetch_assoc($query);
    
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];
    
        if($data['role'] == "admin")
        {
            header("Location: dashboard.php");
        }
        else
        {
            header("Location: user/dashboard.php");
        }
    
        exit;
    }
    else
    {
        echo "<script>
                alert('Username atau Password Salah!');
              </script>";
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<meta name="viewport"
      content="width=device-width, initial-scale=1">

    <title>Login Kependudukan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container">

    <div class="row justify-content-center align-items-center vh-100">

        <div class="col-md-4">

            <div class="card shadow-lg">

                <div class="card-body p-4">

                    <h2 class="text-center mb-4">
                        Sistem Kependudukan
                    </h2>

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">
                                NIK / Username Admin
                            </label>

                            <input
                                type="text"
                                name="username"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                required>

                        </div>

                        <button
                            type="submit"
                            name="login"
                            class="btn btn-primary w-100">

                            Login

                        </button>

                        <a
                            href="index.php"
                            class="btn btn-secondary w-100 mt-2">

                            Kembali ke Beranda

                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>