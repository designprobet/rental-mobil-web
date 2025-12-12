<?php
session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sovereign - Cars</title>
  <!-- Box Icons -->
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <!-- Link To CSS -->
  <link rel="stylesheet" href="<?php echo '../../assets/css/common.css'; ?>">
  <link rel="stylesheet" href="<?php echo '../../assets/css/rentals.css'; ?>">
  <link rel="stylesheet" href="<?php echo '../../assets/css/style.css'; ?>">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
</head>
<body>
  
  <?php include __DIR__ . '/../../templates/admin/navbar.php'; ?>

  <!-- Hero Section -->
  <section class="hero">
    <video autoplay muted loop playsinline class="hero-video">
      <source src="<?php echo '../../Video/sovereign-showcase.mp4'; ?>" type="video/mp4">
      Your browser does not support the video tag.
    </video>
    <div class="hero-overlay"></div>
    <div class="hero-inner">
      <h1>Our Cars</h1>
      <p>Luxury, comfort, and style – choose your perfect drive.</p>
    </div>
  </section>

  <!-- Mini Filter -->
  <div class="mini-filter">
    <input type="text" id="searchInput" placeholder="Search model or brand…" />
    <div class="pickup">
      <label for="pickupDate">Pick-up Date:</label>
      <input type="date" id="pickupDate" />
    </div>
    <button id="filterToggle" class="btn-oval"><i class='bx bx-filter-alt'></i> Filter</button>
  </div>

  <!-- Filter Panel -->
  <div class="filter-panel" id="filterPanel">
    <h3>Filter Options</h3>
    <div class="filter-item">
      <label>Price Range:</label>
      <input type="range" id="priceRange" min="100" max="1000" value="500" />
      <span id="priceValue">Rp5.000.000/day</span>
    </div>
    <div class="filter-item">
      <label>Service Type:</label>
      <select id="serviceSelect">
        <option>All</option>
        <option>Long & Short Term</option>
        <option>Corporate Package</option>
        <option>Chauffeur Package</option>
        <option>Charter Service</option>
      </select>
    </div>
    <div class="filter-item">
      <label>Transmission:</label>
      <select id="transmissionSelect">
        <option>All</option>
        <option>Automatic</option>
        <option>Manual</option>
      </select>
    </div>
    <div class="filter-item">
      <label>Passenger Capacity:</label>
      <select id="capacitySelect">
        <option>All</option>
        <option>2</option>
        <option>4</option>
        <option>6</option>
        <option>8+</option>
      </select>
    </div>
    <button id="applyFilter">Apply Filter</button>
  </div>

  <!-- Cars Section -->
  <section class="cars-container" id="carsContainer">
    <!-- JS akan generate cards -->
  </section>
  
  <?php include __DIR__ . '/../../templates/admin/footer.php'; ?>

  <script src="<?php echo '../../assets/js/rentals.js'; ?>"></script>
</body>
</html>
