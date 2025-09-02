<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user['email'];
            $_SESSION['isAdmin'] = $user['isAdmin']; 
            $_SESSION['user_id'] = $user['user_id']; 
            $_SESSION['email'] = $row['email'];
            header("Location: index.php"); 
            exit();
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "Invalid email or user not found.";
    }
}
?>

<html>
<body>
<head>
    <link rel="stylesheet" href="style.css">
</head>

<div class="wrapper">
    <div class="title-text">
        <div class="title login">Login Form</div>
        <div class="title signup">Signup Form</div>
    </div>
    <div class="form-container">
        <div class="slide-controls">
            <input type="radio" name="slide" id="login" checked>
            <input type="radio" name="slide" id="signup">
            <label for="login" class="slide login"><a href="login.php" style=" text-decoration: none;color:white;">Login</a></label>
            <label for="signup" class="slide signup"><a href="signup.php" style=" text-decoration: none;">Signup</a></label>
            <div class="slider-tab"></div>
        </div>
        <div class="form-inner">
            <form action="login.php" class="login" method="post">
                <div class="field">
                    <input type="text" name="email" placeholder="Email Address" required>
                </div>
                <div class="field">
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <div class="pass-link"><a href="forgot_password.php">Forgot password?</a></div>
                <div class="field btn">
                    <div class="btn-layer"></div>
                    <input type="submit" name="login" value="Login">
                </div>
                <div class="signup-link">Not a member? <a href="signup.php">Signup now</a></div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
