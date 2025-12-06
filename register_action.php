<?php
include 'koneksit.php';

if (isset($_POST['register'])) {
    $nama_lengkap = $_POST['nama_lengkap'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Cek apakah username/email sudah digunakan
    $check = mysqli_query($conn, "SELECT * FROM user WHERE username='$username' OR email='$email'");
    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('Username atau Email sudah terdaftar!'); window.location='register.php';</script>";
    } else {
        $query = "INSERT INTO user (nama_lengkap, username, email, password) 
                  VALUES ('$nama_lengkap', '$username', '$email', '$password')";
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='masuk.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>
