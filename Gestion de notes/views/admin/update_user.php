<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'administrateur') {
    header('Location: ../auth/login.php');
    exit();
}

require_once '../../config/Database.php';

$database = new Database();
$conn = $database->getConnection();

if (!isset($_POST['id'], $_POST['name'], $_POST['role'], $_POST['classe'])) {
    exit();
}

$id   = intval($_POST['id']);
$name = trim($_POST['name']);
$role = $_POST['role'];
$classe = $_POST['classe'];

$roles_valides = ['etudiant', 'professeur', 'administrateur'];
if (!in_array($role, $roles_valides)) {
    exit();
}

if ($role !== 'etudiant') {
    $classe = null;
} else {
    $classes_valides = ['classe1', 'classe2', 'classe3'];
    if (!in_array($classe, $classes_valides)) {
        exit('Classe invalide.');
    }
}


$stmt = $conn->prepare("UPDATE users SET name = ?, role = ? , classe = ? WHERE id = ?");
if ($stmt) {
    $stmt->bind_param("sssi", $name, $role, $classe, $id);
    $stmt->execute();
    $stmt->close();
}

header("Location: manage_user.php");
exit();
