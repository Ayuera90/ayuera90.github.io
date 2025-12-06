<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: masuk.php");
    exit;
}
$id_user = $_SESSION['id_user'] ?? 'Tidak tersedia';
$nama_lengkap = $_SESSION['nama_lengkap'] ?? 'Tidak tersedia';
$email = $_SESSION['email'] ?? 'Tidak tersedia';
$username = $_SESSION['username'] ?? 'Tidak tersedia';
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Tentang-MERIKA MedTerm</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Custom Google font-->
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@100;200;300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet" />
        <!-- Bootstrap icons-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="styles1.css" rel="stylesheet" />

    </head>
    <body class="d-flex flex-column h-100 bg-light">
        <main class="flex-shrink-0">
            <!-- Navigation-->
            <nav class="navbar navbar-expand-lg navbar-light bg-white py-3">
                <div class="container px-5">
                    <a class="navbar-brand" href="beranda.html"><span class="fw-bolder text-primary">MERIKA MedTerm</span></a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 small fw-bolder">
                            <li class="nav-item"><a class="nav-link" href="beranda.php">Beranda</a></li>
                            <li class="nav-item"><a class="nav-link" href="panduan.php">Panduan</a></li>
                            <li class="nav-item"><a class="nav-link" href="tentang.php">Tentang</a></li>
                        </ul>
                    <button class="btn btn-outline-danger btn-sm" onclick="window.location.href='welcome.php'"><i class="bi bi-power"></i></button>
                    </div>
                </div>
            </nav>
            <!-- Projects Section-->
            <section class="py-5">
            <div class="container px-5 mb-5">
            <div class="text-center mb-5">
            <h1 class="display-5 fw-bolder mb-0"><span class="text-gradient d-inline">Tentang</span></h1>
            </div>
            <div class="row gx-5 justify-content-center">
            <div class="col-lg-11 col-xl-9 col-xxl-8">

            <!-- Project Card 1-->
            <div class="card overflow-hidden shadow rounded-4 border-0 mb-5">
            <div class="card-body p-0">
            <div class="d-flex align-items-center">
            <div class="p-5">
                <h2 class="fw-bolder">Profil</h2>
                <p><strong>ID User:</strong> <?= htmlspecialchars($id_user); ?></p>
                <p><strong>Username:</strong> <?= htmlspecialchars($username); ?></p>
                <p><strong>Nama Lengkap:</strong> <?= htmlspecialchars($nama_lengkap); ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($email) ?: 'Tidak tersedia'; ?></p>
                </div>
            </div>
            </div>
            </div>
            
            <!-- Project Card 2-->
            <div class="card overflow-hidden shadow rounded-4 border-0">
            <div class="card-body p-0">
            <div class="d-flex align-items-center">
                <div class="p-5">
                <h2 class="fw-bolder">Terminologi Medis</h2>
                <p style="text-align:justify;">Tujuan utama dari website ini adalah untuk memberikan kemudahan kepada pengguna dalam mecari arti istilah medis</p>
                <p style="text-align:justify;">Dengan adanya fitur pemenggalan kata (prefix, root, suffix) serta penjelasan makna dari setiap istilah, website ini diharapkan dapat menjadi media pembelajaran yang efektif bagi mahasiswa di STIKES Wira Medika Bali</p>
                </div>
                <img class="img-fluid" src="assets/img/gambar1.png" alt="..." width="250"/>
            </div>
            </div>
            </div>

            </div>
            </div>
            </div>
            </section>
        </main>
 <!-- Footer-->
        <footer class="bg-white py-4 mt-auto">
            <div class="container px-5">
                <div class="row align-items-center justify-content-sm-center flex-column flex-sm-row">
                    <div class="col-auto"><div class="small m-0">Copyright &copy; TerminologimedisEraProject2025</div></div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
    </body>
</html>
