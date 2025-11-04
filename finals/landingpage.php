<?php 
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CarZone - Luxury Car Rentals & Trading</title>

<!-- Bootstrap & Font Awesome -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
body {
  font-family: 'Segoe UI', sans-serif;
  margin: 0;
  background-color: #fff;
  color: #222;
  overflow-x: hidden;
}

/* NAVBAR */
.navbar {
  background: white;
  box-shadow: 0 2px 10px rgba(0,0,0,0.05);
  padding: 1rem 2rem;
}
.navbar-brand {
  font-weight: bold;
  font-size: 1.6rem;
  color: #000 !important;
}
.navbar-nav .nav-link {
  color: #333 !important;
  font-weight: 500;
  margin-left: 1rem;
}
.navbar-nav .nav-link:hover {
  color: #8b4513 !important;
}

/* HERO SECTION */
.hero {
  display: flex;
  align-items: center;
  justify-content: flex-start;
  min-height: 100vh;
  padding: 5rem 8%;
  position: relative;
  overflow: hidden;
  background: linear-gradient(135deg, #ffffff 0%, #f3f3f3 100%);
}

/* add car image as background */
.hero::before {
  content: "";
  position: absolute;
  right: 0;
  bottom: 0;
  width: 70%;
  height: 100%;
  background: url('https://png.pngtree.com/png-vector/20241110/ourlarge/pngtree-white-luxury-car-on-transparent-background-png-image_14388019.png') no-repeat right bottom;
  background-size: contain;
  opacity: 0.95;
  pointer-events: none;
}

.hero-content {
  position: relative;
  z-index: 2;
  max-width: 600px;
}
.hero-content h1 {
  font-size: 4rem;
  font-weight: 800;
  color: #000;
  line-height: 1.1;
}
.hero-content h1 span {
  display: block;
  color: #8b4513;
}
.hero-content p {
  margin-top: 1.5rem;
  font-size: 1.1rem;
  color: #444;
  letter-spacing: 0.5px;
}
.hero-content .btn-main {
  margin-top: 2rem;
  background: #000;
  color: #fff;
  border: none;
  border-radius: 30px;
  padding: 0.9rem 2rem;
  font-weight: 600;
  transition: all 0.3s ease;
}
.hero-content .btn-main:hover {
  background: #8b4513;
}

/* BACKGROUND LIGHT EFFECT */
.hero::after {
  content: "";
  position: absolute;
  top: -100px;
  right: -150px;
  width: 600px;
  height: 600px;
  background: radial-gradient(circle, rgba(255,255,255,0.8) 0%, rgba(255,255,255,0) 70%);
  filter: blur(30px);
  z-index: 1;
}

/* FEATURES */
.features {
  padding: 5rem 10%;
  background-color: #f8f9fc;
  text-align: center;
}
.features h2 {
  font-weight: 700;
  margin-bottom: 3rem;
}
.feature-box {
  background: #fff;
  padding: 2rem;
  border-radius: 1rem;
  box-shadow: 0 5px 20px rgba(0,0,0,0.05);
  transition: transform 0.3s;
}
.feature-box:hover {
  transform: translateY(-10px);
}
.feature-box i {
  font-size: 2.5rem;
  color: #8b4513;
  margin-bottom: 1rem;
}

/* TESTIMONIALS */
.testimonials {
  background-color: #000;
  color: white;
  padding: 4rem 10%;
  text-align: center;
}
.testimonial-box {
  background-color: rgba(255,255,255,0.1);
  padding: 2rem;
  border-radius: 1rem;
  margin-bottom: 2rem;
}

/* FOOTER */
footer {
  background-color: #111;
  color: white;
  text-align: center;
  padding: 1.5rem 0;
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">CarZone</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
        <li class="nav-item"><a class="nav-link" href="#testimonials">Testimonials</a></li>
        <?php if(isset($_SESSION['buyer_id']) && isset($_SESSION['seller_id'])): ?>
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO SECTION -->
<section class="hero">
  <div class="hero-content">
    <h1><span>CAR</span>TRADING</h1>
    <p>Find the perfect car to trade or rent today! Experience seamless and secure car transactions online with CarZone.</p>
    <a href="login.php" class="btn-main">LOG IN</a>
  </div>
</section>

<!-- FEATURES -->
<section class="features" id="features">
  <h2>Why Choose CarZone?</h2>
  <div class="row g-4 justify-content-center">
    <div class="col-md-4">
      <div class="feature-box">
        <i class="fa fa-search"></i>
        <h4>Find Cars Easily</h4>
        <p>Search cars with detailed info, photos, and pricing to make smart choices easily.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="feature-box">
        <i class="fa fa-upload"></i>
        <h4>Sell Your Car</h4>
        <p>Post your car for sale quickly and reach potential buyers nationwide.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="feature-box">
        <i class="fa fa-star"></i>
        <h4>Ratings & Reviews</h4>
        <p>Build trust and confidence through user ratings and verified reviews.</p>
      </div>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="testimonials" id="testimonials">
  <h2>What Our Users Say</h2>
  <div class="row justify-content-center">
    <div class="col-md-4">
      <div class="testimonial-box">
        <p>"CarZone made selling my car so fast and easy. Highly recommended!"</p>
        <strong>- Janelle Fajardo</strong>
      </div>
    </div>
    <div class="col-md-4">
      <div class="testimonial-box">
        <p>"I found my dream car in just a few clicks. Great platform!"</p>
        <strong>- John Leonard Abao</strong>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <p>&copy; <?= date('Y') ?> CarZone. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
