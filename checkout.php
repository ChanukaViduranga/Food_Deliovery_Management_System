<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get cart items and calculate total
$query = "SELECT cart.id AS cart_id, foods.*, cart.quantity
          FROM cart
          JOIN foods ON cart.food_id = foods.id
          WHERE cart.user_id = $user_id";
$result = $conn->query($query);

$total = 0;
$items = [];

while ($row = $result->fetch_assoc()) {
    $subtotal = $row['price'] * $row['quantity'];
    $total += $subtotal;
    $items[] = $row;
}

// Handle order placement
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (count($items) > 0) {
        // Insert order
        $conn->query("INSERT INTO orders (user_id, total) VALUES ($user_id, $total)");
        $order_id = $conn->insert_id;

        // Clear cart
        $conn->query("DELETE FROM cart WHERE user_id = $user_id");

        $success = "Your order has been placed successfully!";
    } else {
        $error = "Your cart is empty.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Checkout - Food Delivery</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<div class="container mt-5">
  <h2 class="mb-4">Checkout</h2>

  <?php if (!empty($success)): ?>
    <div class="alert alert-success"><?= $success ?></div>
    <a href="home.php" class="btn btn-primary">Back to Home</a>
  <?php elseif (!empty($error)): ?>
    <div class="alert alert-danger"><?= $error ?></div>
  <?php else: ?>
    <div class="card p-4 shadow-sm">
      <h5>Order Summary</h5>
      <ul class="list-group mb-3">
        <?php foreach ($items as $item): ?>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <?= $item['name'] ?> (x<?= $item['quantity'] ?>)
            <span>Rs. <?= number_format($item['price'] * $item['quantity'], 2) ?></span>
          </li>
        <?php endforeach; ?>
        <li class="list-group-item d-flex justify-content-between fw-bold">
          Total
          <span>Rs. <?= number_format($total, 2) ?></span>
        </li>
      </ul>
      <form method="POST">
        <button type="submit" class="btn btn-success w-100">Place Order</button>
      </form>
    </div>
  <?php endif; ?>
</div>

</body>
</html>
