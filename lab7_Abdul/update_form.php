<?php
require_once "session_check.php"; 
include 'Database.php';
include 'User.php';

$userDetails = null;
$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['matric'])) {
    $matric = $_GET['matric'];

    $database = new Database();
    $db = $database->getConnection();

    $user = new User($db);
    $userDetails = $user->getUser($matric); 

    if (!$userDetails) {
        $error_message = "User not found.";
    }

    $db->close();
} else {
    header("location: read.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>Update User</h2> 

        <?php if (!empty($error_message)): ?>
            <div class="error-message"><?php echo $error_message; ?></div>
        <?php elseif ($userDetails): ?>
            <form action="update.php" method="post">
                <input type="hidden" name="matric" value="<?php echo htmlspecialchars($userDetails['matric']); ?>">
                
                <label for="matric_display">Matric</label>
            
                <input type="text" id="matric_display" value="<?php echo htmlspecialchars($userDetails['matric']); ?>" readonly> 
                
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($userDetails['name']); ?>" required><br>
                
                <label for="role">Access Level</label> 
                <select name="role" id="role" required>
                    <option value="lecturer" <?php if ($userDetails['role'] == 'lecturer') echo "selected" ?>>lecturer</option>
                    <option value="student" <?php if ($userDetails['role'] == 'student') echo "selected" ?>>student</option>
                </select><br>
                
                <input type="submit" value="Update">
                <a href="read.php" style="margin-left: 10px;">Cancel</a> 
            </form>
        <?php endif; ?>
    </div>
</body>
</html>