<?php
session_start();
include 'Database.php';

$error = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $database = new Database();
    $db = $database->getConnection();

    $matric = $_POST['matric'];
    $password = $_POST['password'];

    $stmt = $db->prepare("SELECT matric, name, password, role FROM users WHERE matric = ?");
    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['matric'] = $row['matric'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['role'] = $row['role'];
            header("Location: read.php");
            exit();
        }
    }
    $error = true;
    $stmt->close();
    $db->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login</title>
</head>
<body>
    <?php if ($error): ?>
        <p>Invalid username or password, try <a href="login.php">login</a> again.</p>
    <?php else: ?>
        <form action="login.php" method="post">
            Matric: <input type="text" name="matric" required><br><br>
            Password: <input type="password" name="password" required><br><br>
            <input type="submit" value="Login">
        </form>
        <br>
        <a href="register.php">Register</a> here if you have not.
    <?php endif; ?>
</body>
</html>