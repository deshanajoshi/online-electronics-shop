<?php
include 'db.php';
session_start();

if (!isset($_GET['token'])) {
    die("Token missing.");
}

$token = $_GET['token'];
$result = mysqli_query($conn, "SELECT * FROM users WHERE reset_token='$token'");

if (mysqli_num_rows($result) == 0) {
    die("Invalid reset link.");
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    $update = mysqli_query($conn, "UPDATE users SET password='$new_password', reset_token=NULL WHERE reset_token='$token'");

    if ($update) {
        $message = "<h2 style='color: green;'>Password reset successful</h2><p><a href='login.php' style='color: #004e92;'>Login now</a></p>";
    } else {
        $message = "<h2 style='color: red;'>Error</h2><p>Error updating password.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset Password</title>
</head>
<body style="margin: 0; padding: 0; font-family: Poppins, sans-serif; background: linear-gradient(to right, #004e92, #000428); display: flex; justify-content: center; align-items: center; height: 100vh;">

<div style="background: #fff; padding: 40px; border-radius: 15px; width: 100%; max-width: 420px; box-shadow: 0 8px 16px rgba(0,0,0,0.3); text-align: center;">

<?php
// show message if form submitted
if (!empty($message)) {
    echo $message;
} else {
?>
    <h2 style="margin-bottom: 25px; color: #111;">Reset Password</h2>

    <form method="POST">
        <input type="password" name="new_password" placeholder="Enter new password" required
               style="width: 100%; padding: 12px 15px; margin: 10px 0 20px; border: 1px solid #ccc; border-radius: 8px; font-size: 15px;">

        <button type="submit"
                style="width: 100%; background: #004e92; color: white; padding: 12px 0; border: none; border-radius: 8px; font-size: 16px; cursor: pointer;">
            Reset Password
        </button>
    </form>
<?php } ?>

</div>
</body>
</html>
