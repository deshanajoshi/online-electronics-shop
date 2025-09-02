<?php
session_start();
include 'db.php'; 

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int) $_SESSION['user_id'];

// Cart fetch karna
$cart_items = [];
$cart_query = mysqli_prepare($conn, "SELECT c.*, p.product_name, p.product_image 
                                     FROM cart c
                                     JOIN product p ON c.product_id = p.product_id 
                                     WHERE c.user_id = ?");
mysqli_stmt_bind_param($cart_query, "i", $user_id);
mysqli_stmt_execute($cart_query);
$result = mysqli_stmt_get_result($cart_query);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $cart_items[] = $row;
    }
} else {
    echo "<h2 style='text-align:center;'>🛒 Your cart is empty! <a href='index.php'>Shop Now</a></h2>";
    exit;
}

$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

// Form Submit karne ka kaam
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);

    if (empty($name) || empty($address) || empty($phone) || empty($payment_method)) {
        $error = "All fields are required!";
    } else {
        $order_date = date('Y-m-d H:i:s');

        // Order Insert karna
        $insert_order = mysqli_prepare($conn, "INSERT INTO orders (user_id, name, address, phone, payment_mode, total_amount, order_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($insert_order, "issssis", $user_id, $name, $address, $phone, $payment_method, $subtotal, $order_date);

        if (mysqli_stmt_execute($insert_order)) {
            // Cart ko clear karo
            $clear_cart = mysqli_prepare($conn, "DELETE FROM cart WHERE user_id = ?");
            mysqli_stmt_bind_param($clear_cart, "i", $user_id);
            mysqli_stmt_execute($clear_cart);

            header("Location: order_success.php");
            exit;
        } else {
            $error = "Failed to place the order. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f7f9fc; margin: 0; padding: 20px; }
        .container { display: flex; max-width: 1000px; margin: 0 auto; gap: 20px; }
        .cart, .order-form { background: white; padding: 20px; border-radius: 10px; width: 50%; }
        .cart h2, .order-form h2 { margin-top: 0; }
        ul { list-style: none; padding: 0; }
        li { padding: 10px 0; border-bottom: 1px solid #eee; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input[type="text"], textarea, select {
            width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;
        }
        button {
            background: #6c5ce7; color: white; padding: 10px 20px; border: none; border-radius: 5px;
            cursor: pointer;
        }
        .error { color: red; margin-bottom: 15px; }
    </style>
</head>
<body>

<div class="container">
    
    <!-- Cart Summary -->
    <div class="cart">
        <h2>Your Cart</h2>
        <ul>
            <?php foreach ($cart_items as $item): ?>
                <li>
                    <img src="<?= htmlspecialchars($item['product_image']) ?>" width="50" style="vertical-align: middle;">
                    <?= htmlspecialchars($item['product_name']) ?> 
                    (<?= $item['quantity'] ?> x ₹<?= number_format($item['price'], 2) ?>)
                </li>
            <?php endforeach; ?>
        </ul>
        <h3>Total: ₹<?= number_format($subtotal, 2) ?></h3>
    </div>

    <!-- Order Form -->
    <div class="order-form">
        <h2>Place Your Order</h2>

        <?php if (!empty($error)): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>

        <form action="process_order.php" method="POST">
    <input type="text" name="name" placeholder="Full Name" required><br><br>
    <input type="text" name="address" placeholder="Full Address" required><br><br>
    <input type="text" name="phone" placeholder="Phone Number" required><br><br>

    <h3>Select Payment Mode:</h3>
    <label><input type="radio" name="payment_method" value="cod" checked onchange="toggleQRCode()"> Cash on Delivery</label><br><br>
    <label><input type="radio" name="payment_method" value="paytm" onchange="toggleQRCode()"> Paytm</label><br><br>
    <label><input type="radio" name="payment_method" value="gpay" onchange="toggleQRCode()"> Google Pay</label><br><br>

    <div id="qrcode-section" style="display: none; margin-top: 20px;">
        <h4>Scan to Pay:</h4>
        <img id="qrcode-img" src="" alt="QR Code" style="width: 200px;">
    </div>
    <button type="submit" name="place_order">Place Order</button>
</form>
<script>
function toggleQRCode() {
    var paymentMode = document.querySelector('input[name="payment_method"]:checked').value;
    var qrcodeSection = document.getElementById('qrcode-section');
    var qrcodeImg = document.getElementById('qrcode-img');

    if (paymentMode === 'paytm') {
        qrcodeSection.style.display = 'block';
        qrcodeImg.src = './uploads/QR.jpeg'; 
    } else if (paymentMode === 'gpay') {
        qrcodeSection.style.display = 'block';
        qrcodeImg.src = './uploads/QR.jpeg'; 
    } else {
        qrcodeSection.style.display = 'none';
    }
}
</script>

    </div>

</div>

</body>
</html>
