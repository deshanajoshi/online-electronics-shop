<?php
session_start();
include 'db.php'; // Database connection file

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle removal
if (isset($_GET['action']) && $_GET['action'] == 'remove' && isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];
    mysqli_query($conn, "DELETE FROM cart WHERE user_id = $user_id AND product_id = $product_id");
    header("Location: cart.php");
    exit();
}

// Fetch cart items
$cart_items = [];
$cart_query = mysqli_query($conn, "SELECT cart.*, product.product_name, product.product_image 
                                   FROM cart 
                                   JOIN product ON cart.product_id = product.product_id 
                                   WHERE cart.user_id = $user_id");

if ($cart_query && mysqli_num_rows($cart_query) > 0) {
    while ($row = mysqli_fetch_assoc($cart_query)) {
        $cart_items[] = $row;
    }
}

$subtotal = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shopping Cart</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f7f9fc; margin: 0; padding: 20px;">

<!-- Header -->
<div style="text-align: center; margin-bottom: 20px;">
    <h1>Shopping Cart</h1>
    <p style="color: #f39c12;">Hurry up! Your items are reserved for 3 days ⏰</p>
</div>

<!-- Cart Table -->
<div style="background: white; border-radius: 10px; padding: 20px; width: 80%; margin: 0 auto;">
    <?php if (!empty($cart_items)): ?>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="text-align: left; border-bottom: 1px solid #ddd;">
                    <th style="padding: 10px 0;">Product</th>
                    <th style="padding: 10px 0;">Price</th>
                    <th style="padding: 10px 0;">Quantity</th>
                    <th style="padding: 10px 0;">Total</th>
                    <th style="padding: 10px 0;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $item): 
                    $total = $item['price'] * $item['quantity'];
                    $subtotal += $total;
                ?>
                <tr style="border-bottom: 1px solid #f0f0f0;">
                    <td style="padding: 15px 0;">
                        <img src="<?= $item['product_image'] ?>" alt="" width="50" style="vertical-align: middle; margin-right: 10px;">
                        <strong><?= $item['product_name']; ?></strong>
                    </td>
                    <td>₹<?= number_format($item['price'], 2); ?></td>
                    <td><?= $item['quantity']; ?></td>
                    <td>₹<?= number_format($total, 2); ?></td>
                    <td>
                        <a href="?action=remove&product_id=<?= $item['product_id']; ?>" 
                           style="padding: 5px 10px; background: #e74c3c; color: white; text-decoration: none; border-radius: 5px;">
                           Remove
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Subtotal and Buttons -->
        <div style="margin-top: 20px; text-align: right;">
            <p style="font-size: 18px;">Sub Total: <strong>₹<?= number_format($subtotal, 2); ?></strong></p>
            <div style="margin-top: 10px;">
                <a href="index.php" style="padding: 10px 20px; background: #bdc3c7; color: white; text-decoration: none; border-radius: 5px; margin-right: 10px;">
                    Continue Shopping
                </a>
                <a href="checkout.php" style="padding: 10px 20px; background: #6c5ce7; color: white; text-decoration: none; border-radius: 5px;">
                    Go to Checkout
                </a>
            </div>
        </div>
    <?php else: ?>
        <p style="text-align: center; font-size: 18px;">🛒 Your cart is empty. <a href="index.php">Start shopping</a>.</p>
    <?php endif; ?>
</div>

</body>
</html>
