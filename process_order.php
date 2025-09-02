<?php
session_start();
include 'db.php'; 

if (isset($_POST['place_order'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    $user_id = $_SESSION['user_id'];

    $order_date = date('Y-m-d H:i:s');
    $order_status = 0; // Pending
    $pay_status = 0;   // Not Paid

    // Total cart amount calculation (optional)
    $cart_query = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = '$user_id'");
    if (mysqli_num_rows($cart_query) > 0) {

        // 1. Insert into orders table
        $insert_order = mysqli_query($conn, "INSERT INTO orders (user_id, delivered_to, deliver_address, phone_no, pay_method, pay_status, order_status, order_date)
        VALUES ('$user_id', '$name', '$address', '$phone', '$payment_method', '$pay_status', '$order_status', '$order_date')");

        if ($insert_order) {
            $order_id = mysqli_insert_id($conn);

            // 2. Insert each cart item into order_details table
            while ($item = mysqli_fetch_assoc($cart_query)) {
                $variation_id = $item['variation_id'];
                $quantity = $item['quantity'];
                $price = $item['price'];

                mysqli_query($conn, "INSERT INTO order_details (order_id, variation_id, quantity, price)
                VALUES ('$order_id', '$variation_id', '$quantity', '$price')");
            }

            // 3. Clear the cart after order placed
            mysqli_query($conn, "DELETE FROM cart WHERE user_id = '$user_id'");

            // 4. Redirect to invoice
            header("Location: invoice.php?order_id=$order_id");
            exit();
        } else {
            echo "Order Failed!";
        }
    } else {
        echo "Your cart is empty!";
    }
} else {
    header("Location: checkout.php");
    exit();
}
?>
