<?php
session_start();

// FIXED PATH - karena file ini ada di /public/user/signup.php
require_once __DIR__ . '/../../config/database.php';

// Jika sudah login, redirect ke user index
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Ambil redirect parameter jika ada
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';

// Proses signup
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validasi
    if (empty($nama) || empty($email) || empty($phone) || empty($password)) {
        $error = 'Semua field harus diisi!';
    } elseif ($password !== $confirm_password) {
        $error = 'Password dan konfirmasi password tidak sama!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } else {
        // Cek apakah email sudah terdaftar
        $check_query = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
        $check_result = mysqli_query($conn, $check_query);
        
        if (mysqli_num_rows($check_result) > 0) {
            $error = 'Email sudah terdaftar! Gunakan email lain.';
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert user baru
            $insert_query = "INSERT INTO users (nama, email, phone, password, created_at) 
                            VALUES ('$nama', '$email', '$phone', '$hashed_password', NOW())";
            
            if (mysqli_query($conn, $insert_query)) {
                // Auto login setelah signup
                $user_id = mysqli_insert_id($conn);
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_name'] = $nama;
                $_SESSION['user_email'] = $email;
                
                // Redirect
                header("Location: " . $redirect);
                exit();
            } else {
                $error = 'Terjadi kesalahan. Silakan coba lagi!';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Sovereign</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Emblema+One&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 20px;
            position: relative;
            overflow: hidden;
            background: #000;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('Picture/login.png') center/cover no-repeat;
            z-index: 0;
        }

        .logo-header {
            position: fixed;
            top: 30px;
            left: 40px;
            z-index: 10;
        }

        .logo-header h1 {
            font-family: 'Emblema One', cursive;
            font-size: 1.8rem;
            color: white;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
        }

        .signup-card {
            background: rgba(54, 3, 3, 0.35);
            backdrop-filter: blur(20px);
            border-radius: 15px;
            margin-right: 30px;
            padding: 15px 25px;
            width: 100%;
            max-width: 370px;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            z-index: 1;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        .signup-card::-webkit-scrollbar {
            width: 6px;
        }

        .signup-card::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }

        .signup-card::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 10px;
        }

        .signup-card::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        .signup-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .signup-header h2 {
            color: white;
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 5px;
            line-height: 1.2;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
            margin-bottom: 7px;
            font-size: 0.85rem;
        }

        .input-wrapper {
            position: relative;
        }

        .form-group input {
            width: 100%;
            height: 45px;
            padding: 10px 14px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.95);
            color: #333;
        }

        .form-group input::placeholder {
            color: rgba(0, 0, 0, 0.4);
        }

        .form-group input:focus {
            outline: none;
            border-color: rgba(255, 255, 255, 0.5);
            background: white;
        }

        .password-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: rgba(0, 0, 0, 0.5);
            font-size: 18px;
            transition: all 0.3s ease;
        }

        .password-toggle:hover {
            color: #333;
        }

        .error-message {
            background: rgba(220, 38, 38, 0.2);
            color: #ffcccc;
            padding: 10px 14px;
            border-radius: 10px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.8rem;
            border-left: 4px solid #ff6b6b;
            animation: slideIn 0.3s ease;
        }

        .success-message {
            background: rgba(34, 197, 94, 0.2);
            color: #ccffcc;
            padding: 10px 14px;
            border-radius: 10px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.8rem;
            border-left: 4px solid #22c55e;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .error-message i,
        .success-message i {
            font-size: 18px;
        }

        .btn-signup {
            width: 100%;
            height: 40px;
            padding: 5px;
            background: white;
            color: #360303;
            border: none;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 5px;
            margin-top: 10px;
        }

        .btn-signup:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 255, 255, 0.3);
        }

        .btn-signup:active {
            transform: translateY(0);
        }

        .divider {
            text-align: center;
            margin: 6px 0;
            position: relative;
        }

        .divider span {
            background: rgba(54, 3, 3, 0.35);
            padding: 0 6px;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.8rem;
            position: relative;
            z-index: 1;
        }

        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: rgba(255, 255, 255, 0.2);
        }

        .social-login {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 10px;
        }

        .social-btn {
            padding: 10px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.15);
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .social-btn:hover {
            border-color: rgba(255, 255, 255, 0.4);
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
        }

        .social-btn.facebook { color: #3b5998; }
        .social-btn.apple { color: #000; background: rgba(255, 255, 255, 0.9); }
        .social-btn.google { color: #ea4335; }

        .login-link {
            text-align: center;
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.85rem;
        }

        .login-link a {
            color: white;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 1024px) {
            body {
                justify-content: center;
            }

            .logo-header {
                top: 30px;
                left: 30px;
            }

            .logo-header h1 {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 768px) {
            .logo-header {
                position: static;
                text-align: center;
                margin-bottom: 30px;
            }

            .logo-header h1 {
                font-size: 2rem;
            }

            body {
                flex-direction: column;
                justify-content: center;
                padding: 20px;
            }

            .signup-card {
                max-width: 100%;
                margin-right: 0;
            }
        }

        @media (max-width: 620px) {
            .signup-card {
                padding: 30px 25px;
                border-radius: 20px;
            }

            .signup-header h2 {
                font-size: 1.6rem;
            }

            .logo-header h1 {
                font-size: 1.8rem;
            }

            .social-login {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="logo-header">
        <h1>SOVEREIGN</h1>
    </div>

    <div class="signup-card">
        <div class="signup-header">
            <h2>Create</h2>
            <h2>Account!</h2>
        </div>

        <?php if ($error): ?>
            <div class="error-message">
                <i class='bx bx-error-circle'></i>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success-message">
                <i class='bx bx-check-circle'></i>
                <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="nama">Full Name</label>
                <div class="input-wrapper">
                    <input type="text" id="nama" name="nama" placeholder="Enter your full name" required>
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-wrapper">
                    <input type="email" id="email" name="email" placeholder="your@email.com" required>
                </div>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <div class="input-wrapper">
                    <input type="tel" id="phone" name="phone" placeholder="08xxxxxxxxxx" required>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrapper">
                    <input type="password" id="password" name="password" placeholder="Min 6 characters" required>
                    <i class='bx bx-hide password-toggle' onclick="togglePassword('password')"></i>
                </div>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <div class="input-wrapper">
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter password" required>
                    <i class='bx bx-hide password-toggle' onclick="togglePassword('confirm_password')"></i>
                </div>
            </div>

            <button type="submit" class="btn-signup">Sign Up</button>
        </form>

        <div class="divider">
            <span>Or sign up with</span>
        </div>

        <div class="social-login">
            <button class="social-btn facebook" type="button">
                <i class='bx bxl-facebook'></i>
            </button>
            <button class="social-btn apple" type="button">
                <i class='bx bxl-apple'></i>
            </button>
            <button class="social-btn google" type="button">
                <i class='bx bxl-google'></i>
            </button>
        </div>

        <div class="login-link">
            Already have an account? 
            <a href="login.php<?php echo $redirect != 'index.php' ? '?redirect='.$redirect : ''; ?>">Login!</a>
        </div>
    </div>

    <script>
        function togglePassword(fieldId) {
            const passwordInput = document.getElementById(fieldId);
            const toggleIcon = passwordInput.nextElementSibling;
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('bx-hide');
                toggleIcon.classList.add('bx-show');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('bx-show');
                toggleIcon.classList.add('bx-hide');
            }
        }
    </script>
</body>
</html>
