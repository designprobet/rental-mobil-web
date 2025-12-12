<?php
session_start();

require_once __DIR__ . '/../../config/database.php';


// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=review.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Jika ada pesanan_id, ambil data pesanan
if (isset($_GET['pesanan_id'])) {
    $pesanan_id = intval($_GET['pesanan_id']);
    
    // Ambil data pesanan
    $query = "SELECT p.*, m.nama_mobil, m.brand, m.foto 
              FROM pesanan p 
              JOIN mobil m ON p.mobil_id = m.id 
              WHERE p.id = $pesanan_id 
              AND p.user_id = $user_id 
              AND p.status = 'completed' 
              LIMIT 1";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) == 0) {
        header("Location: riwayat.php");
        exit();
    }
    
    $pesanan = mysqli_fetch_assoc($result);
    
    // Cek apakah sudah pernah review
    $check_review = "SELECT id FROM review WHERE pesanan_id = $pesanan_id LIMIT 1";
    $check_result = mysqli_query($conn, $check_review);
    if (mysqli_num_rows($check_result) > 0) {
        header("Location: riwayat.php");
        exit();
    }
}

// Proses submit review
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pesanan_id = intval($_POST['pesanan_id']);
    $mobil_id = intval($_POST['mobil_id']);
    $rating = intval($_POST['rating']);
    $komentar = mysqli_real_escape_string($conn, $_POST['komentar']);
    
    if ($rating < 1 || $rating > 5) {
        $error = 'Rating harus antara 1-5!';
    } else {
        $insert_query = "INSERT INTO review (pesanan_id, user_id, mobil_id, rating, komentar, created_at) 
                        VALUES ($pesanan_id, $user_id, $mobil_id, $rating, '$komentar', NOW())";
        
        if (mysqli_query($conn, $insert_query)) {
            $success = 'Review berhasil dikirim! Terima kasih atas feedback Anda.';
            header("refresh:2;url=riwayat.php");
        } else {
            $error = 'Gagal mengirim review. Silakan coba lagi!';
        }
    }
}

// Ambil semua review user
$reviews_query = "SELECT r.*, m.nama_mobil, m.brand, m.foto, p.tanggal_selesai 
                  FROM review r 
                  JOIN mobil m ON r.mobil_id = m.id 
                  JOIN pesanan p ON r.pesanan_id = p.id 
                  WHERE r.user_id = $user_id 
                  ORDER BY r.created_at DESC";
$reviews_result = mysqli_query($conn, $reviews_query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review - Sovereign</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Emblema+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/common.css">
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

        .review-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .page-header {
            background: linear-gradient(135deg, #360303, #6a0b0b);
            color: white;
            padding: 40px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .review-form-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .car-preview {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .car-preview img {
            width: 150px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
        }

        .car-preview-info h3 {
            color: #360303;
            font-size: 1.3rem;
            margin-bottom: 5px;
        }

        .car-preview-info p {
            color: #777;
            font-size: 0.9rem;
        }

        .rating-input {
            text-align: center;
            margin: 30px 0;
        }

        .rating-input h3 {
            color: #360303;
            margin-bottom: 15px;
        }

        .stars {
            display: flex;
            justify-content: center;
            gap: 10px;
            font-size: 40px;
        }

        .stars i {
            cursor: pointer;
            color: #ddd;
            transition: all 0.2s ease;
        }

        .stars i:hover,
        .stars i.active {
            color: #ffd700;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #360303;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .form-group textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            resize: vertical;
            min-height: 120px;
            font-family: 'Poppins', sans-serif;
        }

        .form-group textarea:focus {
            outline: none;
            border-color: #360303;
        }

        .btn-submit {
            background: linear-gradient(135deg, #360303, #6a0b0b);
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(54, 3, 3, 0.3);
        }

        .my-reviews {
            margin-top: 40px;
        }

        .my-reviews h2 {
            color: #360303;
            font-size: 1.8rem;
            margin-bottom: 20px;
        }

        .review-item {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .review-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .review-header img {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }

        .review-car-info h4 {
            color: #360303;
            font-size: 1.1rem;
            margin-bottom: 3px;
        }

        .review-car-info p {
            color: #777;
            font-size: 0.85rem;
        }

        .review-stars {
            color: #ffd700;
            font-size: 20px;
        }

        .review-content {
            color: #555;
            line-height: 1.6;
            margin-top: 15px;
        }

        .review-date {
            color: #999;
            font-size: 0.85rem;
            margin-top: 10px;
        }

        @media (max-width: 768px) {
            .car-preview {
                flex-direction: column;
                text-align: center;
            }

            .car-preview img {
                width: 100%;
                height: 150px;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="review-container">
        <div class="page-header">
            <h1><i class='bx bx-star'></i> Review</h1>
            <p>Bagikan pengalaman Anda dengan kami</p>
        </div>

        <?php if (isset($pesanan)): ?>
        <!-- Form Review -->
        <div class="review-form-card">
            <h2>Beri Review</h2>
            
            <div class="car-preview">
                <img src="Picture/<?php echo $pesanan['foto']; ?>" alt="<?php echo $pesanan['nama_mobil']; ?>">
                <div class="car-preview-info">
                    <h3><?php echo $pesanan['nama_mobil']; ?></h3>
                    <p><?php echo $pesanan['brand']; ?></p>
                    <p style="color: #360303; font-weight: 600; margin-top: 5px;">
                        Order #<?php echo str_pad($pesanan['id'], 6, '0', STR_PAD_LEFT); ?>
                    </p>
                </div>
            </div>

            <form method="POST" action="">
                <input type="hidden" name="pesanan_id" value="<?php echo $pesanan['id']; ?>">
                <input type="hidden" name="mobil_id" value="<?php echo $pesanan['mobil_id']; ?>">
                <input type="hidden" name="rating" id="rating-value" value="5">
                
                <div class="rating-input">
                    <h3>Bagaimana pengalaman Anda?</h3>
                    <div class="stars" id="star-rating">
                        <i class='bx bxs-star active' data-rating="1"></i>
                        <i class='bx bxs-star active' data-rating="2"></i>
                        <i class='bx bxs-star active' data-rating="3"></i>
                        <i class='bx bxs-star active' data-rating="4"></i>
                        <i class='bx bxs-star active' data-rating="5"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="komentar">Tulis Review Anda</label>
                    <textarea id="komentar" name="komentar" placeholder="Ceritakan pengalaman Anda sewa mobil ini..." required></textarea>
                </div>

                <button type="submit" class="btn-submit">Kirim Review</button>
            </form>
        </div>
        <?php endif; ?>

        <!-- My Reviews -->
        <div class="my-reviews">
            <h2>Review Saya</h2>
            
            <?php if (mysqli_num_rows($reviews_result) > 0): ?>
                <?php while ($review = mysqli_fetch_assoc($reviews_result)): ?>
                    <div class="review-item">
                        <div class="review-header">
                            <img src="Picture/<?php echo $review['foto']; ?>" alt="<?php echo $review['nama_mobil']; ?>">
                            <div class="review-car-info">
                                <h4><?php echo $review['nama_mobil']; ?></h4>
                                <p><?php echo $review['brand']; ?></p>
                                <div class="review-stars">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class='bx <?php echo $i <= $review['rating'] ? 'bxs-star' : 'bx-star'; ?>'></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </div>
                        <div class="review-content">
                            <?php echo nl2br(htmlspecialchars($review['komentar'])); ?>
                        </div>
                        <div class="review-date">
                            <i class='bx bx-time'></i> <?php echo date('d M Y, H:i', strtotime($review['created_at'])); ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align: center; color: #777; padding: 40px;">Anda belum memiliki review.</p>
            <?php endif; ?>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script>
        // Star rating functionality
        const stars = document.querySelectorAll('.stars i');
        const ratingValue = document.getElementById('rating-value');

        if (stars.length > 0 && ratingValue) {
            stars.forEach(star => {
                star.addEventListener('click', function() {
                    const rating = parseInt(this.getAttribute('data-rating'));
                    ratingValue.value = rating;
                    
                    stars.forEach((s, index) => {
                        if (index < rating) {
                            s.classList.add('active');
                        } else {
                            s.classList.remove('active');
                        }
                    });
                });
            });
        }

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