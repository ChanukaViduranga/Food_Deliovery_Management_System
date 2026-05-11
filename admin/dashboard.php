<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Get quick stats
$users = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role = 'customer'")->fetch_assoc();
$foods = $conn->query("SELECT COUNT(*) AS total FROM foods")->fetch_assoc();
$orders = $conn->query("SELECT COUNT(*) AS total FROM orders")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - Food Delivery</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Admin Panel</a>
    <a href="../logout.php" class="btn btn-outline-light">Logout</a>
  </div>
</nav>

<div class="container mt-5">
  <h2 class="mb-4">Welcome, Admin</h2>

  <div class="row text-center">
    <div class="col-md-4 mb-4">
      <div class="card shadow-sm bg-light p-3">
        <h5>Total Customers</h5>
        <p class="display-6"><?= $users['total'] ?></p>
      </div>
    </div>
    <div class="col-md-4 mb-4">
      <div class="card shadow-sm bg-light p-3">
        <h5>Total Foods</h5>
        <p class="display-6"><?= $foods['total'] ?></p>
      </div>
    </div>
    <div class="col-md-4 mb-4">
      <div class="card shadow-sm bg-light p-3">
        <h5>Total Orders</h5>
        <p class="display-6"><?= $orders['total'] ?></p>
      </div>
    </div>
  </div>

  <div class="text-center mt-4">
    <a href="add_food.php" class="btn btn-success me-3">➕ Add Food</a>
    <a href="manage_orders.php" class="btn btn-primary">📋 Manage Orders</a>
  </div>
</div>

</body>
</html>
