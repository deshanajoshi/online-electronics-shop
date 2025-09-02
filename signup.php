<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['signup'])) {
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $contact_no = $_POST['contact_no'];
        $isAdmin = $_POST['isAdmin'];
        $user_address = $_POST['user_address'];

        // Check if the email already exists
        $query = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $query);
        if (mysqli_num_rows($result) > 0) {
            echo "Email already exists. Please log in.";
        } else {
            // Insert the new user into the database
            $sql = "INSERT INTO users (first_name, last_name, email, password, contact_no, isAdmin, user_address)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssis", $first_name, $last_name, $email, $password, $contact_no, $isAdmin, $user_address);

            if ($stmt->execute()) {
                echo "Signup successful!";
                header("Location: login.php"); // Redirect to login page after successful signup
                exit();
            } else {
                echo "Error: " . $stmt->error;
            }
        }
    }
}
?>

<html>
<body>
<head>
    <link rel="stylesheet" href="style.css">
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const signupForm = document.querySelector("form.signup");

            signupForm.addEventListener("submit", function (e) {
                const password = signupForm.querySelector('input[name="password"]').value;
                const confirmPassword = signupForm.querySelector('input[name="confirm_password"]').value;

                if (password !== confirmPassword) {
                    e.preventDefault(); // Stop form submission
                    alert("Passwords do not match!");
                }
            });
        });
    </script>
</head>

<div class="wrapper">
    <div class="title-text">
        <div class="title login">Login Form</div>
        <div class="title signup">Signup Form</div>
    </div>
    <div class="form-container">
        <div class="slide-controls">
            <input type="radio" name="slide" id="login">
            <input type="radio" name="slide" id="signup" checked>
            <label for="login" class="slide login"><a href="login.php" style=" text-decoration: none;">Login</a></label>
            <label for="signup" class="slide signup"><a href="signup.php" style=" text-decoration: none;color:white;">Signup</a></label>
            <div class="slider-tab"></div>
        </div>
        <div class="form-inner">
            <form action="signup.php" class="signup" method="post">
                <div class="field">
                    <input type="text" name="first_name" placeholder="First Name" required>
                </div>
                <div class="field">
                    <input type="text" name="last_name" placeholder="Last Name" required>
                </div>
                <div class="field">
                    <input type="text" name="email" placeholder="Email Address" required>
                </div>
                <div class="field">
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <div class="field">
                    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                </div>
                <div class="field">
                    <input type="text" name="contact_no" placeholder="Contact Number" required>
                </div>
                <div class="field">
                    <input type="text" name="user_address" placeholder="Address" required>
                </div>
                <div class="field">
                    <label for="isAdmin">Is Admin?</label>
                    <select name="isAdmin" required>
                        <option value="0" selected>No</option>
                        <option value="1">Yes</option>
                    </select>
                </div>
                <div class="field btn">
                    <div class="btn-layer"></div>
                    <input type="submit" name="signup" value="Signup">
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
