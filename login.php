<?php
session_start();
include 'koneksit.php'; // koneksi ke database

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Ambil data user lengkap dari DB
    $query = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");
    $user = mysqli_fetch_assoc($query);

    if ($user && password_verify($password, $user['password'])) {
        // Simpan semua data user ke session
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];

        // Pop-up alert
        echo "<script>
            alert('Selamat datang, " . addslashes($user['nama_lengkap']) . "!'); 
            window.location.href='beranda.php';
        </script>";
        exit;
    } else {
        echo "<script>
            alert('Username atau password salah!');
            window.location.href='masuk.php';
        </script>";
        exit;
    }
} // ← ini penutup untuk if ($_SERVER['REQUEST_METHOD'] === 'POST')
?>
