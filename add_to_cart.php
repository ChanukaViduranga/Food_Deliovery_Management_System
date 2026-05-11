<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo "Unauthorized";
    exit;
}

if (!isset($_GET['id'])) {
    http_response_code(400);
    echo "No food ID provided";
    exit;
}

$user_id = $_SESSION['user_id'];
$food_id = (int)$_GET['id'];

// Check if food exists in cart
$result = $conn->query("SELECT * FROM cart WHERE user_id = $user_id AND food_id = $food_id");

if ($result->num_rows > 0) {
    // Update quantity
    $conn->query("UPDATE cart SET quantity = quantity + 1 WHERE user_id = $user_id AND food_id = $food_id");
} else {
    // Insert new item
    $conn->query("INSERT INTO cart (user_id, food_id, quantity) VALUES ($user_id, $food_id, 1)");
}

echo "Added to cart";
