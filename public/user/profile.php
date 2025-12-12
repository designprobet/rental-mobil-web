<?php
session_start();

require_once __DIR__ . '/../../config/database.php';

// Base URL & path
$base_url = '/rental/public';
$base_path = $_SERVER['DOCUMENT_ROOT'] . $base_url;

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: $base_url/user/login.php?redirect=profile.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Ambil data user
$query = "SELECT * FROM users WHERE id = $user_id LIMIT 1";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Proses update profile
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !isset($_POST['update_password'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    
    // Update data
    $update_query = "UPDATE users SET 
                     nama = '$nama',
                     email = '$email', 
                     phone = '$phone',
                     alamat = '$alamat'
                     WHERE id = $user_id";
    
    if (mysqli_query($conn, $update_query)) {
        $_SESSION['user_name'] = $nama;
        $_SESSION['user_email'] = $email;
        $success = 'Profile berhasil diupdate!';
        
        // Refresh data
        $result = mysqli_query($conn, $query);
        $user = mysqli_fetch_assoc($result);
    } else {
        $error = 'Gagal mengupdate profile!';
    }
}

// Proses update password
if (isset($_POST['update_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (password_verify($current_password, $user['password'])) {
        if ($new_password === $confirm_password) {
            if (strlen($new_password) >= 6) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $update_pass = "UPDATE users SET password = '$hashed_password' WHERE id = $user_id";
                
                if (mysqli_query($conn, $update_pass)) {
                    $success = 'Password berhasil diubah!';
                } else {
                    $error = 'Gagal mengubah password!';
                }
            } else {
                $error = 'Password baru minimal 6 karakter!';
            }
        } else {
            $error = 'Konfirmasi password tidak cocok!';
        }
    } else {
        $error = 'Password lama salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - Sovereign</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Emblema+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $base_url; ?>/user/css/common.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f5f5f5;
            padding-top: 100px;
            padding-bottom: 50px;
        }

        .profile-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .profile-header {
            background: linear-gradient(135deg, #360303, #6a0b0b);
            color: white;
            padding: 40px;
            border-radius: 15px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            color: #360303;
        }

        .profile-info h1 {
            font-size: 2rem;
            margin-bottom: 5px;
        }

        .profile-info p {
            opacity: 0.9;
        }

        .card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .card h2 {
            color: #360303;
            font-size: 1.5rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            color: #360303;
            font-weight: 500;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
            font-family: 'Poppins', sans-serif;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #360303;
        }

        .btn-primary {
            background: linear-gradient(135deg, #360303, #6a0b0b);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(54, 3, 3, 0.3);
        }

        .btn-secondary {
            background: white;
            color: #360303;
            border: 2px solid #360303;
            padding: 12px 30px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-secondary:hover {
            background: #360303;
            color: white;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .profile-header {
                flex-direction: column;
                text-align: center;
            }

            .profile-info h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <?php include $base_path . '/user/navbar.php'; ?>

    <div class="profile-container">
        <!-- Header -->
        <div class="profile-header">
            <div class="profile-avatar">
                <i class='bx bx-user'></i>
            </div>
            <div class="profile-info">
                <h1><?php echo htmlspecialchars($user['nama']); ?></h1>
                <p><?php echo htmlspecialchars($user['email']); ?></p>
            </div>
        </div>

        <!-- Form Profile -->
        <div class="card">
            <h2><i class='bx bx-edit'></i> Edit Profile</h2>
            <form method="POST" action="">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nama">Full Name</label>
                        <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($user['nama']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                    </div>

                    <div class="form-group full-width">
                        <label for="alamat">Address</label>
                        <textarea id="alamat" name="alamat" placeholder="Masukkan alamat lengkap"><?php echo htmlspecialchars($user['alamat'] ?? ''); ?></textarea>
                    </div>
                </div>

                <button type="submit" class="btn-primary">Save Changes</button>
                <a href="<?php echo $base_url; ?>/index.php" class="btn-secondary" style="margin-left: 10px;">Cancel</a>
            </form>
        </div>

        <!-- Form Change Password -->
        <div class="card">
            <h2><i class='bx bx-lock-alt'></i> Change Password</h2>
            <form method="POST" action="">
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label for="current_password">Current Password</label>
                        <input type="password" id="current_password" name="current_password" required>
                    </div>

                    <div class="form-group">
                        <label for="new_password">New Password</label>
                        <input type="password" id="new_password" name="new_password" placeholder="Minimum 6 characters" required>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm New Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" required>
                    </div>
                </div>

                <button type="submit" name="update_password" class="btn-primary">Change Password</button>
            </form>
        </div>
    </div>

    <?php include $base_path . '/user/footer.php'; ?>

    <script>
        <?php if ($success): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '<?php echo $success; ?>',
            confirmButtonColor: '#360303'
        });
        <?php endif; ?>

        <?php if ($error): ?>
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '<?php echo $error; ?>',
            confirmButtonColor: '#360303'
        });
        <?php endif; ?>
    </script>
</body>
</html>
