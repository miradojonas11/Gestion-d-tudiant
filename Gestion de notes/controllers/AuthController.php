<?php
session_start();
require_once '../models/User.php';

$userModel = new User();

$action = $_GET['action'] ?? null;

switch ($action) {
    case 'register':
        $name     = trim($_POST['name']);
        $email    = trim($_POST['email']);
        $genre    = $_POST['genre'];
        $password = $_POST['password'];
        $classe = $_POST['classe'] ?? null;
        $role = $_POST['role'] ?? null;

        if ($role !== 'etudiant') {
            $classe = null;
        } else {
            $classes_valides = ['classe1', 'classe2', 'classe3'];
            if (!in_array($classe, $classes_valides)) {
                exit('Classe invalide.');
            }
        }        

        if ($userModel->checkEmailExists($email)) {
            echo "Email déjà utilisé.";
        } else {
            if ($userModel->register($name, $email, $genre, $password, $role, $classe)) {
                header('Location: ../views/auth/login.php');
                exit;
            } else {
                echo "Erreur lors de l'inscription.";
            }
        }
        break;

    case 'login':
        $email    = trim($_POST['email']);
        $password = $_POST['password'];

        $user = $userModel->login($email, $password);

        if ($user) {
            $_SESSION['user'] = $user;
            header('Location: ../views/dashboard.php');
            exit;
        } else {
            echo "Identifiants invalides.";
            header('Location: ../publics/error/Error.php');
        }
        break;

    case 'logout':
        session_destroy();
        header('Location: ../views/auth/login.php');
        exit;

    default:
        echo "Action non reconnue.";
        break;
}
?>
