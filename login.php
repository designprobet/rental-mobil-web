<?php
session_start();
require_once 'koneksi.php';

// Jika sudah login, redirect ke index
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Ambil redirect parameter jika ada
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';

// Proses login
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    
    // Query untuk cek user
    $query = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['nama'];
            $_SESSION['user_email'] = $user['email'];
            
            // Redirect
            header("Location: " . $redirect);
            exit();
        } else {
            $error = 'Password salah!';
        }
    } else {
        $error = 'Email tidak ditemukan!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sovereign</title>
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

        .login-card {
            background: rgba(54, 3, 3, 0.35);
            backdrop-filter: blur(20px);
            border-radius: 15px;
            margin-right:30px ;
            padding: 15px 25px;
            width: 100%;
            max-width: 370px;
            max-height: 85vh;
            position: relative;
            z-index: 1;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        .login-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .login-header h2 {
            color: white;
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 5px;
            line-height: 1.2;
        }

        .form-group {
            margin-bottom: 18px;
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
            height: 50px;
            padding: 12px 16px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            font-size: 0.9rem;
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
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: rgba(0, 0, 0, 0.5);
            font-size: 20px;
            transition: all 0.3s ease;
        }

        .password-toggle:hover {
            color: #333;
        }

        .forgot-password {
            text-align: right;
            margin-top: -12px;
            margin-bottom: 25px;
        }

        .forgot-password a {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.85rem;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .forgot-password a:hover {
            color: white;
        }

        .error-message {
            background: rgba(220, 38, 38, 0.2);
            color: #ffcccc;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.9rem;
            border-left: 4px solid #ff6b6b;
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

        .error-message i {
            font-size: 20px;
        }

        .btn-login {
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
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 255, 255, 0.3);
        }

        .btn-login:active {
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

        .signup-link {
            text-align: center;
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.85rem;
        }

        .signup-link a {
            color: white;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .signup-link a:hover {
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

            .login-card {
                max-width: 100%;
            }
        }

        @media (max-width: 620px) {
            .login-card {
                padding: 40px 30px;
                border-radius: 20px;
            }

            .login-header h2 {
                font-size: 1.8rem;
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

    <div class="login-card">
        <div class="login-header">
            <h2>Hello!</h2>
            <h2>Welcome Back</h2>
        </div>

        <?php if ($error): ?>
            <div class="error-message">
                <i class='bx bx-error-circle'></i>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="email">Enter Email</label>
                <div class="input-wrapper">
                    <input type="email" id="email" name="email" placeholder="your@email.com" required>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrapper">
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                    <i class='bx bx-hide password-toggle' onclick="togglePassword()"></i>
                </div>
            </div>

            <div class="forgot-password">
                <a href="#">Forgot Password?</a>
            </div>

            <button type="submit" class="btn-login">Sign In</button>
        </form>

        <div class="divider">
            <span>Or continue with</span>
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

        <div class="signup-link">
            Don't have an account? <a href="signup.php<?php echo $redirect != 'index.php' ? '?redirect='.$redirect : ''; ?>">Create Account!</a>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.querySelector('.password-toggle');
            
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