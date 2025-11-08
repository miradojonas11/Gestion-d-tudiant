<?php
require_once '../models/User.php';

$userModel = new User();

if (isset($_GET['action']) && $_GET['action'] === 'add_user') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
            echo "L'email est déjà utilisé.";
        } else {
            if ($userModel->register($name, $email, $genre, $password, $role, $classe)) {
                header("Location: ../views/admin/manage_user.php");
                exit;
            } else {
                echo "Erreur lors de l'ajout de l'utilisateur.";
            }
        }
    }
}

