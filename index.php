<?php
session_start();
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sovereign</title>
    <!-- Box Icons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <!-- Link To CSS -->
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    
    <?php include 'navbar.php'; ?>

    <!-- Home -->
    <section class="home" id="home">
        <div class="home-content container home-img">
           <img src="Picture/home.png" alt="shadow" class="shadow" />
           <img src="Picture/home.png" alt="main" class="main" />
           <div class="bottom-shadow"></div>
        </div>
        <form action="" class="input-form">
            <div class="input-box input-border">
                <span>Location</span>
                <input type="search" name="" placeholder="search Places">
            </div>
            <div class="input-box input-border">
                <span>Start</span>
                <input type="date" name="start-date" id="start-date">
            </div>
            <div class="input-box">
                <span>Return</span>
                <input type="date" name="return-date" id="return-date">
            </div>
            <i class='bx bx-search search-btn'></i>
        </form>
    </section>
    <!-- Trending-->
    <section class="trending container" id="trending">
        <!-- Heading -->
        <div class="heading">
            <h2>Trending Vehicle</h2>
        </div>
        <!-- Trending Content -->
        <div class="trending-content">
            <div class="trend-box">
                <h4>Electric</h4>
                <img src="Picture/trend-1.png" alt="">
                <h3>Taycan S</h3>
                <p>From 18jt / day</p>
            </div>
            <div class="trend-box">
                <h4>Electric</h4>
                <img src="Picture/trend-2.png" alt="">
                <h3>Taycan Turbo</h3>
                <p>From 10jt / day</p>
            </div>
            <div class="trend-box">
                <h4>Electric</h4>
                <img src="Picture/trend-3.png" alt="">
                <h3>Taycan</h3>
                <p>From 16jt / day</p>
            </div>
            <div class="trend-box">
                <h4>Electric</h4>
                <img src="Picture/trend-4.png" alt="">
                <h3>Taycan Turismo</h3>
                <p>From 15jt / day</p>
            </div>
        </div>
    </section>
    <!-- Rental -->
    <section class="rental container" id="rentals">
        <!-- Heading -->
        <div class="heading">
            <h2>Our Top Rentals</h2>
            <p>Discover our top car rentals, providing comfort, affordability,and convenience to make your next journey smooth and enjoyable!</p>
        </div>
        <!-- Rental Content -->
        <div class="rental-content">
            <!-- Box 1 -->
            <div class="rental-box">
                <div class="rental-top">
                    <h3>Sedan</h3>
                    <i class="bx bxs-heart"></i>
                </div>
                <img src="Picture/rental-1.png" alt="">
                <h2>Rolls-Royce</h2>
                <h4>Automatic</h4>
                <div class="price-btn">
                    <p>25jt<span>/Day</span></p>
                    <a href="booking.php" class="rental-btn">Rent</a>
                </div>
            </div>
            <!-- Box 2 -->
            <div class="rental-box">
                <div class="rental-top">
                    <h3>Sedan</h3>
                    <i class="bx bxs-heart"></i>
                </div>
                <img src="Picture/rental-2.png" alt="">
                <h2>Macan 4</h2>
                <h4>Automatic</h4>
                <div class="price-btn">
                    <p><span>12jt/Day</span></p>
                    <a href="booking.php" class="rental-btn">Rent</a>
                </div>
            </div>
            <!-- Box 3 -->
            <div class="rental-box">
                <div class="rental-top">
                    <h3>Sedan</h3>
                    <i class="bx bxs-heart"></i>
                </div>
                <img src="Picture/rental-3.png" alt="">
                <h2>Cayenne S E-Hybrid</h2>
                <h4>Automatic/Hybrid</h4>
                <div class="price-btn">
                    <p>43jt<span>/Day</span></p>
                    <a href="booking.php" class="rental-btn">Rent</a>
                </div>
            </div>
            <!-- Box 4 -->
            <div class="rental-box">
                <div class="rental-top">
                    <h3>Sedan</h3>
                    <i class="bx bxs-heart"></i>
                </div>
                <img src="Picture/rental-4.png" alt="">
                <h2>Nissan GT-R</h2>
                <h4>Automatic</h4>
                <div class="price-btn">
                    <p>23jt<span>/Day</span></p>
                    <a href="booking.php" class="rental-btn">Rent</a>
                </div>
            </div>
            <!-- Box 5 -->
            <div class="rental-box">
                <div class="rental-top">
                    <h3>Sedan</h3>
                    <i class="bx bxs-heart"></i>
                </div>
                <img src="Picture/rental-5.png" alt="">
                <h2>Panamera Turbo</h2>
                <h4>Automatic</h4>
                <div class="price-btn">
                    <p>35jt<span>/Day</span></p>
                    <a href="booking.php" class="rental-btn">Rent</a>
                </div>
            </div>
            <!-- Box 6 -->
            <div class="rental-box">
                <div class="rental-top">
                    <h3>Sedan</h3>
                    <i class="bx bxs-heart"></i>
                </div>
                <img src="Picture/rental-6.png" alt="">
                <h2>Nissan Ariya</h2>
                <h4>Automatic/Manual</h4>
                <div class="price-btn">
                    <p>13jt<span>/Day</span></p>
                    <a href="booking.php" class="rental-btn">Rent</a>
                </div>
            </div>
            <!-- Box 7 -->
            <div class="rental-box">
                <div class="rental-top">
                    <h3>Sedan</h3>
                    <i class="bx bxs-heart"></i>
                </div>
                <img src="Picture/rental-7.png" alt="">
                <h2>Cayenne Turbo</h2>
                <h4>Automatic</h4>
                <div class="price-btn">
                    <p>39jt<span>/Day</span></p>
                    <a href="booking.php" class="rental-btn">Rent</a>
                </div>
            </div>
            <!-- Box 8 -->
            <div class="rental-box">
                <div class="rental-top">
                    <h3>Sedan</h3>
                    <i class="bx bxs-heart"></i>
                </div>
                <img src="Picture/rental-8.png" alt="">
                <h2>718 Boxster S</h2>
                <h4>Automatic</h4>
                <div class="price-btn">
                    <p>29jt<span>/Day</span></p>
                    <a href="booking.php" class="rental-btn">Rent</a>
                </div>
            </div>
        </div>
    </section>
    <!-- Team -->
    <section class="team container" id="team">
        <!-- Heading -->
        <div class="heading">
            <h2>Meet Our Experts</h2>
        </div>
        <!-- Team Content -->
        <div class="team-content">
            <div class="team-box">
                <img src="Picture/team-1.png" alt="">
                <h2>Isnaini Safitri Nurkartika Putri</h2>
                <span>Co-Head</span>
                <p> As a car rental company, we seek out top manufactures to provide our customers with the best vehicles.</p>
            </div>
            <div class="team-box">
                <img src="Picture/team-2.png" alt="">
                <h2>Danella Andritya Putri</h2>
                <span>CEO</span>
                <p> As a car rental company, we seek out top manufactures to provide our customers with the best vehicles.</p>
            </div>
            <div class="team-box">
                <img src="Picture/team-3.png" alt="">
                <h2>Netha Yuwira Almaizzani</h2>
                <span>Manager</span>
                <p> As a car rental company, we seek out top manufactures to provide our customers with the best vehicles.</p>
            </div>
        </div>
    </section>
    <!-- Reviews -->
    <section class="reviews" id="reviews">
        <!-- Heading -->
        <div class="heading">
            <h2>Our Customer</h2>
        </div>
        <!-- Reviews Content -->
        <div class="reviews-content container">
            <div class="t-box">
                <div class="Stars">
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                </div>
                <p>"Waktu itu aku sewa mobil mewah di sini, rasanya bener-bener nyaman banget! Awalnya kira cuma yang harga mahal doang, tapi ternyata ada juga yang affordable, tetap keren dan gak kalah nyaman."</p>
                <div class="profile">
                    <img src="Picture/profile-1.png" alt="">
                    <div class="profile-data">
                        <h3>Nicholas Saputra</h3>
                        <span>Jakarta</span>
                    </div>
                </div>
            </div>
            <div class="t-box">
                <div class="Stars">
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                </div>
                <p>"Pengalaman sewa mobil luxury di sini enak banget, pelayanannya ramah, mobilnya mewah, dan pilihan harganya lengkap. Aku pilih yang lebih terjangkau tapi tetep bikin perjalanan makin spesial."</p>
                <div class="profile">
                    <img src="Picture/profile-2.png" alt="">
                    <div class="profile-data">
                        <h3>otman payis</h3>
                        <span>Laguboti</span>
                    </div>
                </div>
            </div>
            <div class="t-box">
                <div class="Stars">
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                </div>
                <p>"Gak nyesel sewa di sini! Mobil mewahnya keren, dari yang premium sampai yang affordable, semua nyaman dan bikin perjalanan aku makin berkesan."</p>
                <div class="profile">
                    <img src="Picture/profile-3.png" alt="">
                    <div class="profile-data">
                        <h3>Anya Geraldine</h3>
                        <span>Jakarta</span>
                    </div>
                </div>
            </div>
            <div class="t-box">
                <div class="Stars">
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                </div>
                <p>"Seru banget sewa mobil di sini, aku cobain yang harganya pas di kantong tapi ternyata tetap super nyaman dan classy. Bener-bener pengalaman yang aku bakal inget terus!"</p>
                <div class="profile">
                    <img src="Picture/profile-4.png" alt="">
                    <div class="profile-data">
                        <h3>Uni Bakwan</h3>
                        <span>Sumatera Barat</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- NewsLetter -->
    <section class="newsletter container" id="newsletter">
        <h2>Subscribe and Get 20% Discount</h2>
        <p>Stay updated with the latest news and exclusive offers from Sovereign Rental Car.</p>
        <form action="">
            <input type="email" name="" id="" class="email" placeholder="Enter your email">
            <input type="submit" value="Subscribe" class="s-btn">
        </form>
    </section>
    
    <?php include 'footer.php'; ?>

    <!-- Link To JS -->
    <script src="js/script.js"></script>
</body>
</html>