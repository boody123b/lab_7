<?php
// No session check required for the registration page (Question 9)
$message = isset($_GET['message']) ? $_GET['message'] : '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>New User Registration</h2>
        
        <?php if ($message == 'success'): ?>
            <div class="success-message">Registration successful! You may now login.</div>
        <?php elseif ($message == 'error'): ?>
            <div class="error-message">Registration failed. Matric may already exist or required fields were empty.</div>
        <?php endif; ?>

        <form action="insert.php" method="post">
            <label for="matric">Matric:</label>
            <input type="text" name="matric" id="matric" required maxlength="10"><br>
            
            <label for="name">Name:</label>
            <input type="text" name="name" id="name" required maxlength="100"><br>
            
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required maxlength="255"><br>
            
            <label for="role">Role:</label>
            <select name="role" id="role" required>
                <option value="">Please select</option> 
                <option value="lecturer">lecturer</option>
                <option value="student">student</option>
            </select><br>
            
            <input type="submit" name="submit" value="Submit">
        </form>
        <p style="text-align: center; margin-top: 20px;">
            <a href="login.php">Back to Login</a>
        </p>
    </div>
</body>
</html>