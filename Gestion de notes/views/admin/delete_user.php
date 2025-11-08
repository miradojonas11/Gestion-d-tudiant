<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'administrateur') {
    header('Location: ../auth/login.php');
    exit();
}

if (isset($_GET['id'])) {
    $user_id = intval($_GET['id']);

    require_once '../../config/Database.php';
    $database = new Database();
    $conn = $database->getConnection();

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->close();

    header("Location: manage_user.php");
    exit();
}

exit();
