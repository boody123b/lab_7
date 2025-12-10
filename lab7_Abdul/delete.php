<?php
require_once "session_check.php"; // Question 9
include 'Database.php';
include 'User.php';

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['matric'])) {
    $matric = $_GET['matric'];

    $database = new Database();
    $db = $database->getConnection();

    $user = new User($db);
    $user->deleteUser($matric);

    $db->close();
    
    // Redirect back to the user list after deletion
    header("location: read.php");
    exit;
} else {
    header("location: read.php");
    exit;
}
?>