<?php
include 'db.php'; 
session_start();

if (isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];

    // Fetch order basic info
    $order_query = mysqli_query($conn, "SELECT * FROM orders WHERE order_id = '$order_id'");
    $order = mysqli_fetch_assoc($order_query);

    // Fetch order items
    $items_query = mysqli_query($conn, "SELECT * FROM order_details WHERE order_id = '$order_id'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #<?php echo $order_id; ?></title>
</head>
<body style="font-family: Arial, sans-serif; background: #f8f9fa; margin: 0; padding: 20px;">

<div style="max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0px 0px 20px rgba(0,0,0,0.1);">

    <!-- Company Logo -->
    <div style="text-align: center; margin-bottom: 20px;">
        <img src="./uploads/flogo1.png" alt="Company Logo" style="max-width: 180px;">
    </div>

    <!-- Invoice Header -->
    <h2 style="text-align: center; color: #333;">INVOICE</h2>
    <!-- Customer Details -->
    <div style="margin-top: 30px;">
        <div style="background: #f1f1f1; padding: 15px; border-radius: 8px;">
            <p><strong>Name:</strong> <?php echo htmlspecialchars($order['delivered_to']); ?></p>
            <p><strong>Address:</strong> <?php echo htmlspecialchars($order['deliver_address']); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone_no']); ?></p>
            <p><strong>Payment Mode:</strong> <?php echo strtoupper($order['pay_method']); ?></p>
            <p><strong>Order Date:</strong> <?php echo htmlspecialchars($order['order_date']); ?></p>
            <p><strong>Status:</strong> 
                <span style="padding:5px 10px; border-radius:5px; background: <?php echo ($order['order_status'] == 0) ? '#ffc107' : '#28a745'; ?>; color: white;">
                    <?php echo ($order['order_status'] == 0) ? 'Pending' : 'Delivered'; ?>
                </span>
            </p>
        </div>
    </div>

    <!-- Order Items -->
    <table style="width: 100%; border-collapse: collapse; margin-top: 30px;">
        <thead>
            <tr>
                <th style="background: #343a40; color: white; padding: 10px; text-align: left;">Variation ID</th>
                <th style="background: #343a40; color: white; padding: 10px; text-align: left;">Quantity</th>
                <th style="background: #343a40; color: white; padding: 10px; text-align: left;">Price (₹)</th>
                <th style="background: #343a40; color: white; padding: 10px; text-align: left;">Subtotal (₹)</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $grand_total = 0;
            while ($item = mysqli_fetch_assoc($items_query)) {
                $subtotal = $item['quantity'] * $item['price'];
                $grand_total += $subtotal;
            ?>
            <tr>
                <td style="padding: 10px; border-bottom: 1px solid #dee2e6;"> <?php echo $item['variation_id']; ?> </td>
                <td style="padding: 10px; border-bottom: 1px solid #dee2e6;"> <?php echo $item['quantity']; ?> </td>
                <td style="padding: 10px; border-bottom: 1px solid #dee2e6;"> ₹<?php echo number_format($item['price'], 2); ?> </td>
                <td style="padding: 10px; border-bottom: 1px solid #dee2e6;"> ₹<?php echo number_format($subtotal, 2); ?> </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <!-- Grand Total -->
    <h3 style="text-align: right; margin-top: 20px; color: #333;">Grand Total: ₹<?php echo number_format($grand_total, 2); ?></h3>

    <!-- Buttons -->
    <div style="text-align: center; margin-top: 30px;">
        <a href="javascript:window.print()" style="background: #007bff; color: white; padding: 12px 25px; border-radius: 5px; text-decoration: none; font-size: 16px; margin-right: 10px;">Print Invoice</a>

        <a href="index.php" style="background: #28a745; color: white; padding: 12px 25px; border-radius: 5px; text-decoration: none; font-size: 16px;">Back to Home</a>
    </div>

</div>

</body>
</html>

<?php
} else {
    echo "Order ID not provided.";
}
?>
