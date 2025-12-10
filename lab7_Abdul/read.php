<?php
require_once "session_check.php"; 
include 'Database.php';
include 'User.php';

$database = new Database();
$db = $database->getConnection();

$user = new User($db);
$result = $user->getUsers();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users List (Level Access)</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>Registered Users and Access Levels</h2>
        <p style="text-align: right; margin-bottom: 20px;">
            Logged in as: <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong> (<?php echo htmlspecialchars($_SESSION['role']); ?>) | <a href="logout.php">Logout</a>
        </p>
        
        <table>
            <thead>
                <tr>
                    <th>Matric</th>
                    <th>Name</th>
                    <th>Level</th> 
                    <th colspan="2">Action</th> 
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row["matric"]); ?></td>
                            <td><?php echo htmlspecialchars($row["name"]); ?></td>
                            <td><?php echo htmlspecialchars($row["role"]); ?></td>
                            <td><a href="update_form.php?matric=<?php echo htmlspecialchars($row["matric"]); ?>">Update</a></td> 
                            <!-- Confirmation before deleting -->
                            <td><a href="delete.php?matric=<?php echo htmlspecialchars($row["matric"]); ?>" onclick="return confirm('Are you sure you want to delete user <?php echo htmlspecialchars($row['matric']); ?>?');">Delete</a></td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='4' style='text-align: center;'>No users found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>

<?php
if (isset($db)) {
    $db->close();
}
?>