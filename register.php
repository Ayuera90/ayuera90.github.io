<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - MERIKA MedTerm</title>
    <link rel="stylesheet" href="styles4.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Video Background -->
    <video class="bg-video" autoplay muted loop playsinline>
        <source src="assets/mp4/bg.mp4" type="video/mp4">
    </video>

    <!-- Dark overlay -->
    <div class="overlay"></div>

    <!-- Form Container -->
    <div class="container">
        <div class="container" style="position: relative; z-index: 1;">
            <div class="form-box active" id="register-form">
                <form action="register_action.php" method="post">
                    <h2>Registrasi Akun</h2>
                    <h3>MERIKA MedTerm</h3>
                    <img src="assets/img/gambar1.png" alt="Logo" width="90">

                    <div class="password-container">
                        <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required>
                        <input type="text" name="username" placeholder="Username" required>
                        <input type="email" name="email" placeholder="Email" required>
                        <input type="password" id="register-password" name="password" placeholder="Password" required>
                        <i class="fas fa-eye toggle-password" onclick="togglePassword('register-password')"></i>
                    </div>

                    <button type="submit" name="register">Daftar</button>
                    <p style="margin-top: 10px;">Sudah punya akun? 
                        <a href="masuk.php" style="color: #00c3ff;">Login di sini</a>
                    </p>
                </form>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(id) {
            const passwordInput = document.getElementById(id);
            const icon = document.querySelector(`[onclick="togglePassword('${id}')"]`);
            
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                passwordInput.type = "password";
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
</body>
</html>
