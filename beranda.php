<?php
session_start();
if(!isset($_SESSION['id_user'])){
    header("Location: masuk.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>MERIKA MedTerm</title>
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
        <!-- Modal Istilah Tidak Ditemukan -->


        <style>
        .welcome-message {
            position: absolute;
            top: 42px;
            right: 225px;
            color: purple;
            font-size: 14px;
            z-index: 100;
            background: rgba(0,0,0,0.0);
            padding: 8px 12px;
            border-radius: 5px;
        }
        /* Video Background */
        .bg-video {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1;
        }
        </style>

    </head>
    <body class="d-flex flex-column h-100">
    <!-- Video Background -->
    <video class="bg-video" autoplay muted loop playsinline>
        <source src="assets/mp4/bg1.mp4" type="video/mp4">
    </video>
    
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
            <!-- Header-->
            <header class="py-1">
                <div class="container px-5 pb-5">
                    <div class="row gx-5 align-items-start">
                        <div class="col-xxl-5">
            <!-- Header text content-->
                            <div class="text-left text-xxl-start">
                            </div>
                                <h1 class="display-5 fw-bolder mt-3"><span class="text-gradient d-inline">Jelajahi Terminologi Medis Dengan Mudah</span></h1>
                        <div class="fs-5 fw-light text-muted">Temukan, pelajari, dan pahami istilah medis dalam satu tempat</div>
                        </div>
                        </div>
            <div class="col-xxl-7">
            <div class="d-grid gap-3 d-sm-flex justify-content-sm-left justify-content-xxl-start mt-4 mb-3">
            <a class="btn btn-primary btn-lg px-5 py-3 me-sm-3 fs-6 fw-bolder" href="panduan.php">Panduan</a>
            <a class="btn btn-outline-dark btn-lg px-5 py-3 fs-6 fw-bolder" href="tentang.php">Tentang</a>
            </div>

            <!-- Panduan -->
            <div class="card" style="width: 30rem; margin-top: 20px;">
                <div class="card-body">
                    <h5 class="card-title">Apa Itu Terminologi Medis?</h5>
                    <p class="card-text" style="font-size: 14px; text-align: justify;">Terminologi Medis adalah ilmu tentang bahasa medis (istilah medis) yang digunakan oleh orang-orang yang berperan secara langsung ataupun tidak langsung di bidang pelayanan kesehatan atau pelayanan medis yang bertujuan sebagai sarana komunikasi bagi para penggunanya. Istilah-istilah ini biasanya berasal dari bahasa Latin dan Yunani, dan tersusun dari tiga unsur utama.</p>
                </div>
                </div>

            <!-- Elemen Terminologi Medis -->
            <div class="card" style="width: 34rem; font-size: 14px; margin-top: -240px; margin-left: 500px;">
                <h5 class="fw-bold text-center pt-3 mb-10">Unsur Pembentukan Istilah Medis</h5>
            <div class="card-body">
            <div class="accordion accordion-flush" id="accordionFlushExample">
            <div class="accordion-item">
                <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                <div class="badge bg-gradient-primary-to-secondary text-white mt-6"><div class="text-uppercase">Prefix</div></div>
                </button>
                </h2>
                <div id="flush-collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                <div class="accordion-body">Bagian awal dari istilah medis yang memberikan informasi tambahan, seperti lokasi, jumlah, atau waktu. Contoh: "Hypo-" berarti kurang atau di bawah normal
                </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                <div class="badge bg-gradient-primary-to-secondary text-white mt-6"><div class="text-uppercase">Root</div></div>
                </button>
                </h2>
                <div id="flush-collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                <div class="accordion-body">Root (Akar Kata) adalah Bagian utama yang mengandung makna dasar dari istilah medis. Biasanya merujuk pada bagian tubuh atau kondisi medis. Contoh: "Cardi" berarti jantung
                </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                <div class="badge bg-gradient-primary-to-secondary text-white mt-6"><div class="text-uppercase">Suffix</div></div>
                </button>
                </h2>
                <div id="flush-collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                <div class="accordion-body">Bagian akhir yang memberikan informasi tentang kondisi, prosedur, atau penyakit. Contoh: "-itis" berarti peradangan (seperti pada "bronchitis")
                </div>
                </div>
            </div>
            </div>
            </div>
            </div>
             
            <!-- Search Terminologimedis-->
            <div class="search-box">
                <input type="text" id="kosaKataInput" placeholder="Masukkan Istilah Medis" /><button id="cariBtn">Cari</button>
            </div>

            <!-- Hasil Pencarian -->
             <div id="hasil-container">
                <div class="kotak-hasil">
                    <div class="judul">Prefix</div>
                    <div class="isi" id="prefix-box"></div>
                </div>

            <div class="kotak-hasil">
                <div class="judul">Arti Prefix</div>
                <div class="isi" id="arti-prefix-box"></div>
            </div>

            <div class="kotak-hasil">
                <div class="judul">Root</div>
                <div class="isi" id="root-box"></div>
            </div>

            <div class="kotak-hasil">
                <div class="judul">Arti Root</div>
                <div class="isi" id="arti-root-box"></div>
            </div>

            <div class="kotak-hasil">
                <div class="judul">Suffix</div>
                <div class="isi" id="suffix-box"></div>
            </div>

            <div class="kotak-hasil">
                <div class="judul">Arti Suffix</div>
                <div class="isi" id="arti-suffix-box"></div>
            </div>

            <div class="kotak-hasil">
                <div class="judul">Arti Istilah Medis</div>
                <div class="isi" id="arti-istilahmedis-box"></div>
            </div>

            </div>

<!-- JavaScript untuk pencarian -->
<script>
document.getElementById('cariBtn').addEventListener('click', function () {
    const kata = document.getElementById('kosaKataInput').value.trim();

    if (!kata) {
        Swal.fire({
            icon: 'warning',
            title: 'Peringatan',
            text: 'Masukkan istilah medis terlebih dahulu sebelum melakukan pencarian.',
        });
        return;
    }

    fetch('search.php?istilah_medis=' + encodeURIComponent(kata))
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const hasil = data.data;
                document.getElementById('prefix-box').textContent = hasil.prefix || '-';
                document.getElementById('arti-prefix-box').textContent = hasil.arti_prefix || '-';
                document.getElementById('root-box').textContent = hasil.root || '-';
                document.getElementById('arti-root-box').textContent = hasil.arti_root || '-';
                document.getElementById('suffix-box').textContent = hasil.suffix || '-';
                document.getElementById('arti-suffix-box').textContent = hasil.arti_suffix || '-';
                document.getElementById('arti-istilahmedis-box').textContent = hasil.arti_istilahmedis || '-';

             } else {
                // jika ada saran mirip
                if (data.suggestion) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Cek kembali',
                        text: data.suggestion,
                        confirmButtonText: 'Cari Istilah',
                        showCancelButton: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById('kosaKataInput').value = data.suggestion.replace("Mungkin maksud Anda: ", "");
                            document.getElementById('cariBtn').click();
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Data tidak ditemukan',
                    });
                }
            }
        })
        .catch(error => {
            Swal.fire({
                icon: 'error',
                title: 'Terjadi kesalahan',
                text: 'Gagal mengambil data dari server.'
            });
            console.error(error);
        });
});
</script>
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
        <!-- SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
    </body>
</html>
