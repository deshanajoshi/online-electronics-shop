<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];
    $user_id = $_SESSION['user_id'];

    // Check if product is already in cart
    $check = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = $user_id AND product_id = $product_id");

    if (mysqli_num_rows($check) === 0) {
        // Get price from product table
        $product_result = mysqli_query($conn, "SELECT price FROM product WHERE product_id = $product_id");
        if ($product_data = mysqli_fetch_assoc($product_result)) {
            $price = $product_data['price'];

            // Add to cart
            mysqli_query($conn, "INSERT INTO cart (user_id, product_id, quantity, price) VALUES ($user_id, $product_id, 1, $price)");
        }
    }

    header("Location: cart.php");
    exit();
} else {
    header("Location: index.php");
    exit();
}
