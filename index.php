<?php
session_start();
include 'includes/db.php';

// Redirect to home.php if user already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: home.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress - Welcome</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <!-- Navbar -->
  <?php include('includes/navbar.php'); ?>

  <!-- Hero Section -->
  <section class="hero text-center text-white bg-dark py-5 animate__animated animate__fadeIn">
    <div class="container">
      <h1 class="display-4 animate__animated animate__fadeInDown">Welcome to FoodExpress</h1>
      <p class="lead animate__animated animate__fadeInUp">Delicious food delivered fast to your doorstep.</p>
      <a href="register.php" class="btn btn-light btn-lg mx-2 animate__animated animate__zoomIn">Register</a>
      <a href="login.php" class="btn btn-outline-light btn-lg mx-2 animate__animated animate__zoomIn">Login</a>
    </div>
  </section>

  <!-- Features Section -->
  <section class="container py-5" id="features">
    <div class="row text-center">
      <div class="col-md-4" data-aos="fade-up">
        <img src="assets/img/OIP.png" class="mb-3" width="80" alt="Delivery">
        <h5>Fast Delivery</h5>
        <p>Quick and reliable delivery to your doorstep.</p>
      </div>
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
        <img src="assets/img/Fresh.jpg" class="mb-3" width="80" alt="Fresh">
        <h5>Fresh Ingredients</h5>
        <p>Our meals are prepared using fresh and quality ingredients.</p>
      </div>
      <div class="col-md-4" data-aos="fade-left" data-aos-delay="200">
        <img src="assets/img/24-7.png" class="mb-3" width="80" alt="Support">
        <h5>24/7 Support</h5>
        <p>We’re here for you anytime you need help or have questions.</p>
      </div>
    </div>
  </section>

  <!-- Testimonials Section -->
  <section class="container py-5" id="testimonials" data-aos="fade-up">
    <h2 class="text-center mb-4 fw-bold">What Our Customers Say</h2>
    <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner text-center">
        <div class="carousel-item active">
          <blockquote class="blockquote">
            <p>"Fast delivery and the food was still hot. Great experience!"</p>
            <footer class="blockquote-footer">Amal Perera</footer>
          </blockquote>
        </div>
        <div class="carousel-item">
          <blockquote class="blockquote">
            <p>"User interface is super simple. Ordered in 2 minutes!"</p>
            <footer class="blockquote-footer">Dilani Fernando</footer>
          </blockquote>
        </div>
        <div class="carousel-item">
          <blockquote class="blockquote">
            <p>"Best food delivery app in town. Highly recommend!"</p>
            <footer class="blockquote-footer">Ravindu Jayasuriya</footer>
          </blockquote>
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>
    </div>
  </section>

  <!-- Category Filter Section -->
  <section class="container py-5" id="categoryFilter" data-aos="fade-up">
    <h2 class="text-center mb-4 fw-bold">Explore by Category</h2>
    <div class="d-flex justify-content-center flex-wrap gap-3 mb-4">
      <button class="btn btn-outline-dark filter-btn" data-filter="all">All</button>
      <button class="btn btn-outline-primary filter-btn" data-filter="pizza">Pizza</button>
      <button class="btn btn-outline-success filter-btn" data-filter="burgers">Burgers</button>
      <button class="btn btn-outline-warning filter-btn" data-filter="desserts">Desserts</button>
      <button class="btn btn-outline-danger filter-btn" data-filter="drinks">Drinks</button>
    </div>

    <div class="row" id="foodItems">
      <div class="col-md-4 mb-4 food-card" data-category="pizza">
        <div class="card shadow">
          <img src="assets/img/intro-1672326374.jpg" class="card-img-top" alt="Pizza">
          <div class="card-body">
            <h5 class="card-title">Cheese Pizza</h5>
            <p class="card-text">Melty, cheesy pizza with tomato base.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4 food-card" data-category="burgers">
        <div class="card shadow">
          <img src="assets/img/burger-and-fries.jpg" class="card-img-top" alt="Burger">
          <div class="card-body">
            <h5 class="card-title">Beef Burger</h5>
            <p class="card-text">Juicy burger loaded with veggies.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4 food-card" data-category="desserts">
        <div class="card shadow">
          <img src="assets/img/Desserts.jpg" class="card-img-top" alt="Burger">
          <div class="card-body">
            <h5 class="card-title">Chocolate Delight</h5>
            <p class="card-text">Juicy Chocolate loaded with Vanila.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-dark text-white text-center py-3">
    <p class="mb-0">&copy; 2025 FoodExpress. All Rights Reserved.</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init({ duration: 1000, once: true });

    const filterButtons = document.querySelectorAll('.filter-btn');
    const foodCards = document.querySelectorAll('.food-card');

    filterButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        const filter = btn.dataset.filter;
        foodCards.forEach(card => {
          card.style.display = (filter === 'all' || card.dataset.category === filter) ? 'block' : 'none';
        });
      });
    });
  </script>
</body>
</html>
