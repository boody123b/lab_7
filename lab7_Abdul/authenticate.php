<?php
session_start();

include 'Database.php';
include 'User.php';

if (isset($_POST['submit']) && ($_SERVER['REQUEST_METHOD'] == 'POST')) {
    $database = new Database();
    $db = $database->getConnection();

    $matric = $db->real_escape_string($_POST['matric']);
    $password = $db->real_escape_string($_POST['password']);

    if (!empty($matric) && !empty($password)) {
        $user = new User($db);
        $userDetails = $user->getUser($matric);

        if ($userDetails && password_verify($password, $userDetails['password'])) {
            
            // Login Successful: Setup session variables
            $_SESSION["loggedin"] = true;
            $_SESSION["matric"] = $userDetails['matric'];
            $_SESSION["name"] = $userDetails['name'];
            $_SESSION["role"] = $userDetails['role'];

            header("location: read.php");
            exit;
            
        } else {
            // Login Failed: Redirect back to login with error flag
            header("location: login.php?error=1");
            exit;
        }
    } else {
        header("location: login.php?error=1");
        exit;
    }
    $db->close();
} else {
    header("location: login.php");
    exit;
}
?>