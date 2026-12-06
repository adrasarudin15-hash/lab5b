<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'Database.php';
$database = new Database();
$db = $database->getConnection();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $role = $_POST['role'];

    $stmt = $db->prepare("UPDATE users SET name = ?, role = ? WHERE matric = ?");
    $stmt->bind_param("sss", $name, $role, $matric);
    $stmt->execute();

    header("Location: read.php");
    exit();
}

$matric = $_GET['matric'];
$stmt = $db->prepare("SELECT matric, name, role FROM users WHERE matric = ?");
$stmt->bind_param("s", $matric);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Update User</title>
</head>
<body>
    <h1>Update User</h1>
    <form action="update.php" method="post">
        Matric <input type="text" name="matric" value="<?php echo $user['matric']; ?>" readonly><br><br>
        Name <input type="text" name="name" value="<?php echo $user['name']; ?>" required><br><br>
        Access Level <input type="text" name="role" value="<?php echo $user['role']; ?>" required><br><br>
        <input type="submit" value="Update">
        <a href="read.php">Cancel</a>
    </form>
</body>
</html>