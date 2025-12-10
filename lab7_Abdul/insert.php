<?php
include 'Database.php';
include 'User.php';

$database = new Database();
$db = $database->getConnection();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    
    $user = new User($db);

    $result = $user->createUser($_POST['matric'], $_POST['name'], $_POST['password'], $_POST['role']);

    if ($result === true) {
        header("location: register_form.php?message=success");
    } else {
        header("location: register_form.php?message=error");
    }
    
    $db->close();
    exit;
} else {
    header("location: register_form.php");
    exit;
}
?>