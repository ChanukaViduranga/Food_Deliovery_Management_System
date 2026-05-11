<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Handle status update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['order_id']) && isset($_POST['status'])) {
    $order_id = (int) $_POST['order_id'];
    $status = $conn->real_escape_string($_POST['status']);
    $conn->query("UPDATE orders SET status='$status' WHERE id=$order_id");
    header("Location: manage_orders.php");
    exit;
}

// Get all orders
$orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Orders - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">← Back to Dashboard</a>
    <a href="../logout.php" class="btn btn-outline-light">Logout</a>
  </div>
</nav>

<div class="container mt-5">
  <h2 class="mb-4">Manage Orders</h2>

  <?php if ($orders->num_rows > 0): ?>
    <table class="table table-bordered shadow-sm bg-white">
      <thead class="table-dark">
        <tr>
          <th>Order ID</th>
          <th>User ID</th>
          <th>Total (Rs.)</th>
          <th>Status</th>
          <th>Date</th>
          <th>Update</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $orders->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= $row['user_id'] ?></td>
          <td><?= number_format($row['total'], 2) ?></td>
          <td><?= $row['status'] ?></td>
          <td><?= $row['created_at'] ?></td>
          <td>
            <form method="POST" class="d-flex">
              <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
              <select name="status" class="form-select me-2">
                <option <?= $row['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                <option <?= $row['status'] == 'Preparing' ? 'selected' : '' ?>>Preparing</option>
                <option <?= $row['status'] == 'Delivered' ? 'selected' : '' ?>>Delivered</option>
              </select>
              <button type="submit" class="btn btn-primary btn-sm">Update</button>
            </form>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php else: ?>
    <div class="alert alert-info">No orders found.</div>
  <?php endif; ?>

</div>

</body>
</html>
