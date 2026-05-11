<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    echo "Unauthorized";
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$cart_id = (int)$data['cart_id'];
$quantity = (int)$data['quantity'];
$user_id = $_SESSION['user_id'];

if ($cart_id > 0 && $quantity > 0) {
    $conn->query("UPDATE cart SET quantity = $quantity WHERE id = $cart_id AND user_id = $user_id");
    echo "Updated";
} else {
    http_response_code(400);
    echo "Invalid input";
}
