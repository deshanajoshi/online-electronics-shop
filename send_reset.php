<?php
include 'db.php';

if (isset($_POST['email'])) {
    $email = $_POST['email'];
    $token = bin2hex(random_bytes(32));

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Password Reset</title>
    </head>
    <body style="margin: 0; padding: 0; font-family: Poppins, sans-serif; background: linear-gradient(to right, #004e92, #000428); display: flex; justify-content: center; align-items: center; height: 100vh;">
    
    <div style="background: #fff; padding: 40px; border-radius: 15px; width: 100%; max-width: 420px; box-shadow: 0 8px 16px rgba(0,0,0,0.3); text-align: center;">';

    if (mysqli_num_rows($check) > 0) {
        $update = mysqli_query($conn, "UPDATE users SET reset_token='$token' WHERE email='$email'");

        if ($update) {
            $link = "http://localhost/MyProject/reset_password.php?token=$token";
            echo "<h2 style='color: green; margin-bottom: 15px;'>Reset Link Sent</h2>";
            echo "<p style='font-size: 15px; margin-bottom: 20px;'>Click the link below to reset your password:</p>";
            echo "<a href='$link' style='color: #004e92; word-break: break-all;'>$link</a>";
        } else {
            echo "<h2 style='color: red;'>Error</h2><p>Failed to update token. Please try again.</p>";
        }
    } else {
        echo "<h2 style='color: red;'>Email Not Found</h2><p>Please check and try again.</p>";
    }

    echo '<p style="margin-top: 30px; font-size: 14px;"><a href="login.php" style="color: #004e92; text-decoration: none;">Back to Login</a></p>';
    echo '</div></body></html>';
}
?>
