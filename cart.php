<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle item deletion (via GET)
if (isset($_GET['delete'])) {
    $cart_id = (int) $_GET['delete'];
    $conn->query("DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id");
    header("Location: cart.php");
    exit;
}

// Fetch cart items
$query = "SELECT cart.id AS cart_id, foods.*, cart.quantity
          FROM cart
          JOIN foods ON cart.food_id = foods.id
          WHERE cart.user_id = $user_id";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Cart - FoodExpress</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<div class="container mt-5 mb-5">
  <h2 class="mb-4">🛒 My Cart</h2>

  <?php if ($result->num_rows > 0): ?>
    <table class="table table-bordered shadow-sm bg-white">
      <thead class="table-dark">
        <tr>
          <th>Food</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Subtotal</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="cart-body">
        <?php
          $total = 0;
          while ($row = $result->fetch_assoc()):
            $subtotal = $row['price'] * $row['quantity'];
            $total += $subtotal;
        ?>
        <tr data-cart-id="<?= $row['cart_id'] ?>">
          <td><?= htmlspecialchars($row['name']) ?></td>
          <td>Rs. <?= number_format($row['price'], 2) ?></td>
          <td style="width:120px;">
            <input type="number"
                   value="<?= $row['quantity'] ?>"
                   class="form-control quantity-input"
                   min="1"
                   data-cart-id="<?= $row['cart_id'] ?>"
                   data-price="<?= $row['price'] ?>">
          </td>
          <td>Rs. <span class="subtotal"><?= number_format($subtotal, 2) ?></span></td>
          <td>
            <a href="cart.php?delete=<?= $row['cart_id'] ?>" class="btn btn-sm btn-danger">Remove</a>
          </td>
        </tr>
        <?php endwhile; ?>
        <tr>
          <td colspan="3" class="text-end fw-bold">Total:</td>
          <td colspan="2" class="fw-bold">Rs. <span id="cart-total"><?= number_format($total, 2) ?></span></td>
        </tr>
      </tbody>
    </table>
    <div class="text-end">
      <a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>
    </div>
  <?php else: ?>
    <div class="alert alert-info">Your cart is empty. <a href="home.php">Browse food</a></div>
  <?php endif; ?>
</div>

<!-- AJAX + JS Script -->
<script>
document.querySelectorAll('.quantity-input').forEach(input => {
  input.addEventListener('input', function () {
    const quantity = parseInt(this.value) || 1;
    const price = parseFloat(this.dataset.price);
    const cartId = this.dataset.cartId;
    const row = this.closest('tr');
    const subtotalSpan = row.querySelector('.subtotal');

    // Update subtotal
    const subtotal = quantity * price;
    subtotalSpan.innerText = subtotal.toFixed(2);

    // Update total
    let total = 0;
    document.querySelectorAll('.quantity-input').forEach(i => {
      const q = parseInt(i.value) || 1;
      const p = parseFloat(i.dataset.price);
      total += q * p;
    });
    document.getElementById('cart-total').innerText = total.toFixed(2);

    // Send AJAX update to backend
    fetch('update_cart.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ cart_id: cartId, quantity: quantity })
    })
    .then(response => response.text())
    .then(data => {
      console.log('Cart updated:', data);
    });
  });
});
</script>

</body>
</html>
