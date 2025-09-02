<?php
session_start();
include 'db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Store wishlist items in an array
$wishlist_items = [];
$wishlist_query = mysqli_query($conn, "
SELECT 
    p.product_id, 
    p.product_name, 
    p.price, 
    p.product_image, 
    p.category_id, 
    c.category_name 
FROM wishlist w
JOIN product p ON w.product_id = p.product_id
JOIN category c ON p.category_id = c.category_id
WHERE w.user_id = $user_id
");

if ($wishlist_query && mysqli_num_rows($wishlist_query) > 0) {
    while ($row = mysqli_fetch_assoc($wishlist_query)) {
        $wishlist_items[] = $row;
    }
}

// Handle item removal
if (isset($_GET['remove_id'])) {
    $remove_id = (int)$_GET['remove_id'];
    mysqli_query($conn, "DELETE FROM wishlist WHERE user_id = $user_id AND product_id = $remove_id");
    header("Location: wishlist.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Wishlist</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f1f3f6; margin: 0; padding: 20px;">
<div style="background: #fffae6; padding: 20px; border: 1px solid #ffe58f; border-radius: 10px; margin-bottom: 30px; text-align: center;">
    <h2 style="margin: 0; color: #ff9900;">🎁 Welcome to Your Wishlist!</h2>
    <p style="margin-top: 10px; color: #555;">
        Here are the products you've saved for later. Add them to your cart whenever you're ready!
    </p>
</div>
<!-- Wishlist Items -->
<div style="max-width: 900px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 10px;">
    <?php if (!empty($wishlist_items)): ?>
        <?php foreach ($wishlist_items as $item): ?>
            <div style="display: flex; align-items: center; justify-content: space-between; padding: 15px 0; border-bottom: 1px solid #eee;">
                
                <div style="display: flex; align-items: center;">
                    <img src="<?php echo $item['product_image']; ?>" alt="Product" style="border: 1px solid #ddd; margin-right: 20px; width: 80px; height: 80px; object-fit: cover;">
                    <div>
                        <h3 style="margin: 0; font-size: 18px;"><?php echo $item['product_name']; ?></h3>
                        <p style="margin: 5px 0;"><strong>₹<?php echo number_format($item['price']); ?></strong></p>
                    </div>
                </div>

                <div style="text-align: right;">
                <a href="addToCart.php?product_id=<?php echo $item['product_id']; ?>" 
                style="text-decoration: none;">
                    <button style="padding: 10px 20px; background: orange; border: none; border-radius: 5px; color: white; cursor: pointer;">
                        Add to Cart
                    </button></a>
                    <br><br>
                    <a href="?remove_id=<?php echo $item['product_id']; ?>" 
                       style="color: #e74c3c; font-size: 14px; text-decoration: none;">
                        Remove ❌
                    </a>
                </div>

            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="text-align: center;">No items in your wishlist.</p>
    <?php endif; ?>
</div>
<div style="text-align: center; margin-bottom: 30px;">
    <a href="index.php" 
       style="padding: 12px 25px; background: #3498db; color: white; border-radius: 8px; font-size: 16px; text-decoration: none; display: inline-block;">
        ← Back to Home
    </a>
</div>

</body>
</html>
