<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Feedback</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f2f2f2; margin: 0; padding: 0;">

<div style="width: 400px; margin: 80px auto; padding: 30px; background: white; box-shadow: 0px 4px 10px rgba(0,0,0,0.1); border-radius: 10px;">
    <h2 style="text-align: center; margin-bottom: 30px; color: #333;">Feedback Form</h2>
    
    <form action="submit_feedback.php" method="POST" style="display: flex; flex-direction: column;">

        <input type="text" name="name" placeholder="Your Name" required 
            style="padding: 10px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 5px;">

        <input type="email" name="email" placeholder="Your Email" required 
            style="padding: 10px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 5px;">

        <textarea name="message" placeholder="Your Feedback" rows="5" required 
            style="padding: 10px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 5px; resize: none;"></textarea>

        <button type="submit" 
            style="padding: 12px; background-color: #4CAF50; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; margin-bottom: 10px;">
            Submit Feedback
        </button>

    </form>

    <!-- Back to Home Button -->
    <div style="text-align: center; margin-top: 10px;">
        <a href="index.php" 
           style="display: inline-block; padding: 10px 20px; background-color: #087c95; color: white; text-decoration: none; border-radius: 5px; font-size: 16px;">
            Back to Home
        </a>
    </div>

</div>

</body>
</html>
