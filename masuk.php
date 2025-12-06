
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login-MERIKA MedTerm</title>
    <link rel="stylesheet" href="css/styles.css">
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
        <!-- Login Form -->
        <div class="container" style="position: relative; z-index: 1;">
        <div class="form-box active" id="login-form">
        <form action="login.php" method="post">
                <h2>Welcome!</h2>
                <h3>MERIKA MedTerm</h3>
                <img src="assets/img/gambar1.png" alt="Logo" width="90">

                
                <div class="password-container">
                    <input type="text" name="username" placeholder="Username" required>
                    <input type="password" name="password" id="login-password" placeholder="Password" required>
                    <i class="fas fa-eye toggle-password" onclick="togglePassword('login-password')"></i>
                </div>

                <button type="submit" name="login">Login</button>
                <p style="margin-top: 10px;">Belum punya akun? 
                    <a href="register.php" style="color: #00c3ff;">Daftar di sini</a>
            </form>
        </div>

    <script>
        function showForm(formId) {
            document.querySelectorAll('.form-box').forEach(f => f.classList.remove('active'));
            document.getElementById(formId).classList.add('active');
        }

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
