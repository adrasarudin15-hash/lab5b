<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'Database.php';
if (isset($_GET['matric'])) {
    $database = new Database();
    $db = $database->getConnection();

    $stmt = $db->prepare("DELETE FROM users WHERE matric = ?");
    $stmt->bind_param("s", $_GET['matric']);
    $stmt->execute();
}

header("Location: read.php");
exit();
?>
