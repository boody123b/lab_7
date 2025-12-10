<?php
require_once "session_check.php"; // 
include 'Database.php';
include 'User.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $role = $_POST['role'];

    $database = new Database();
    $db = $database->getConnection();

    $user = new User($db);
    $result = $user->updateUser($matric, $name, $role);

    $db->close();
    
    // Always redirect back to the user list after attempting update
    header("location: read.php");
    exit;
} else {
    // If not a POST request, redirect to the user list
    header("location: read.php");
    exit;
}
?>