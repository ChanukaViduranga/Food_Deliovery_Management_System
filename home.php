<?php
session_start();
include 'includes/db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch food items
$result = $conn->query("SELECT * FROM foods");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>FoodExpress - Home</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <!-- Bootstrap & Custom CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
  <link rel="stylesheet" href="assets/css/style.css">

  <style>
    .food-card img {
      object-fit: cover;
      height: 200px;
      border-radius: 0.5rem 0.5rem 0 0;
    }
  </style>
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<!-- Hero Section -->
<section class="bg-dark text-white text-center py-5 mb-4">
  <div class="container">
    <h1 class="display-5 fw-bold">Welcome Back to FoodExpress!</h1>
    <p class="lead">Choose from a variety of fresh and delicious meals, delivered fast to your door.</p>
  </div>
</section>

<!-- Food Listing -->
<div class="container pb-5">
  <h2 class="mb-4 text-center fw-bold">🍽️ Popular Dishes</h2>
  <div class="row">
    <?php while ($row = $result->fetch_assoc()): ?>
      <div class="col-md-4 col-sm-6 mb-4">
        <div class="card shadow-sm food-card h-100 animate__animated animate__fadeInUp">
          <img src="assets/img/<?= htmlspecialchars($row['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['name']) ?>">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?= htmlspecialchars($row['name']) ?></h5>
            <p class="card-text text-muted small"><?= htmlspecialchars($row['description']) ?></p>
            <div class="mt-auto">
              <p class="fw-bold text-success fs-5">Rs. <?= number_format($row['price'], 2) ?></p>
              <button class="btn btn-sm btn-success w-100 add-to-cart" data-id="<?= $row['id'] ?>">🛒 Add to Cart</button>
            </div>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-3 mt-5">
  <p class="mb-0">&copy; 2025 FoodExpress. All rights reserved.</p>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
