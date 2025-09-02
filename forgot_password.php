<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Forgot Password</title>
</head>
<body style="margin: 0; padding: 0; font-family: Poppins, sans-serif; background: linear-gradient(to right, #004e92, #000428); display: flex; justify-content: center; align-items: center; height: 100vh;">

<form action="send_reset.php" method="POST"
      style="background: #fff; padding: 40px; border-radius: 15px; width: 100%; max-width: 380px; box-shadow: 0 8px 16px rgba(0,0,0,0.3); text-align: center;">

  <h2 style="margin-bottom: 25px; color: #111;">Forgot Password</h2>

  <input type="email" name="email" placeholder="Enter your email" required
         style="width: 100%; padding: 12px 15px; margin: 10px 0 20px; border: 1px solid #ccc; border-radius: 8px; font-size: 15px;">

  <button type="submit"
          style="width: 100%; background: #004e92; color: white; padding: 12px 0; border: none; border-radius: 8px; font-size: 16px; cursor: pointer;">
    Send Reset Link
  </button>

  <p style="margin-top: 20px; font-size: 14px;">Remembered your password? <a href="login.php" style="color: #004e92; text-decoration: none;">Login</a></p>

</form>

</body>
</html>
