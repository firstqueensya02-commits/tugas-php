<?php
require_once 'koneksi.php';

$id = $_GET['id'];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $jurusan = $_POST['jurusan'];

    $query = "UPDATE siswa SET
                nis = '$nis',
                nama = '$nama',
                kelas = '$kelas',
                jurusan = '$jurusan'
              WHERE id = '$id'";

    $sql = mysqli_query($koneksi, $query);

    if ($sql) {
        header("Location: index.php");
        exit;
    } else {
        echo "Data gagal diubah: " . mysqli_error($koneksi);
    }
}

// Mengambil data siswa berdasarkan ID
$query = "SELECT * FROM siswa WHERE id = '$id'";
$result = mysqli_query($koneksi, $query);

$data = mysqli_fetch_assoc($result);
?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>STUDENT APP</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">

            <a class="navbar-brand" href="#">StudentAPP</a>

            <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav">

                    <li class="nav-item">
                        <a class="nav-link active"
                            href="index.php">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            Features
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            Profile
                        </a>
                    </li>

                </ul>

            </div>
        </div>
    </nav>
    <!-- End Navbar -->


    <div class="container my-5">

        <div class="card">

            <div class="card-header">
                Form Edit Data Siswa
            </div>

            <div class="card-body">

                <form action="" method="POST">

                    <!-- NIS -->
                    <div class="mb-3 row">

                        <label for="nis"
                            class="col-sm-2 col-form-label">
                            NIS
                        </label>

                        <div class="col-sm-10">

                            <input type="text"
                                class="form-control"
                                id="nis"
                                name="nis"
                                value="<?= $data['nis'] ?>">

                        </div>

                    </div>


                    <!-- Nama -->
                    <div class="mb-3 row">

                        <label for="nama"
                            class="col-sm-2 col-form-label">
                            Nama
                        </label>

                        <div class="col-sm-10">

                            <input type="text"
                                class="form-control"
                                id="nama"
                                name="nama"
                                value="<?= $data['nama'] ?>">

                        </div>

                    </div>


                    <!-- Kelas -->
                    <div class="mb-3 row">

                        <label for="kelas"
                            class="col-sm-2 col-form-label">
                            Kelas
                        </label>

                        <div class="col-sm-10">

                            <input type="text"
                                class="form-control"
                                id="kelas"
                                name="kelas"
                                value="<?= $data['kelas'] ?>">

                        </div>

                    </div>


                    <!-- Jurusan -->
                    <div class="mb-3 row">

                        <label for="jurusan"
                            class="col-sm-2 col-form-label">
                            Jurusan
                        </label>

                        <div class="col-sm-10">

                            <select class="form-select"
                                id="jurusan"
                                name="jurusan">

                                <option value="PPLG"
                                    <?= $data['jurusan'] == 'PPLG' ? 'selected' : '' ?>>
                                    PPLG
                                </option>

                                <option value="TKJ"
                                    <?= $data['jurusan'] == 'TKJ' ? 'selected' : '' ?>>
                                    TKJ
                                </option>

                                <option value="MPLB"
                                    <?= $data['jurusan'] == 'MPLB' ? 'selected' : '' ?>>
                                    MPLB
                                </option>

                                <option value="PS"
                                    <?= $data['jurusan'] == 'PS' ? 'selected' : '' ?>>
                                    PS
                                </option>

                                <option value="AKKUL"
                                    <?= $data['jurusan'] == 'AKKUL' ? 'selected' : '' ?>>
                                    AKKUL
                                </option>

                            </select>

                        </div>

                    </div>


                    <!-- Tombol -->
                    <div class="mb-3 row">

                        <div class="col-sm-10 offset-sm-2">

                            <button type="submit"
                                class="btn btn-primary">
                                Simpan Perubahan
                            </button>

                            <a href="index.php"
                                class="btn btn-secondary">
                                Kembali
                            </a>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>


    <!-- Footer -->
    <footer class="bg-body-tertiary text-center text-lg-start mt-auto">

        <div class="container p-4">

            <p>
                &copy; 2026 StudentAPP. All rights reserved.
            </p>

        </div>

    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>

</body>

</html>