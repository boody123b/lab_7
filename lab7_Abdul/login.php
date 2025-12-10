<?php
session_start();
// If user is already logged in, redirect them to the user list page
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: read.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>User Login</h2>
        <?php
        // Check if there's an error message from the authentication process
        if (isset($_GET['error']) && $_GET['error'] == 1) {
            echo '<div class="error-message">Invalid username or password, try login again.</div>';
        }
        ?>
        <form action="authenticate.php" method="post">
            <label for="matric">Matric:</label>
            <input type="text" name="matric" id="matric" required><br>
            
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required><br>
            
            <input type="submit" name="submit" value="Login">
        </form>
        <p style="text-align: center; margin-top: 20px;">
            <a href="register_form.php">Register here if you have not.</a> 
        </p>
    </div>
</body>
</html>