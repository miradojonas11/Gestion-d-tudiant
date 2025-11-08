<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../models/Note.php';

$noteModel = new Note();

$action = $_GET['action'] ?? null;

switch ($action) {
    case 'add':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (
                isset($_POST['etudiant_id'], $_POST['matiere'], $_POST['note'], $_POST['date_note']) &&
                isset($_SESSION['user']['id'])
            ) {
                $user_id   = intval($_POST['etudiant_id']);
                $matiere   = trim($_POST['matiere']);
                $note      = floatval($_POST['note']);
                $date_note = $_POST['date_note'];

                if ($noteModel->create($user_id, $matiere, $note, $date_note)) {
                    if ($_SESSION['user']['role'] === 'etudiant') {
                        header('Location: NoteController.php?action=list');
                    } else {
                        header('Location: ../views/dashboard.php');
                    }
                    exit();
                } else {
                    echo "Erreur lors de l'ajout de la note.";
                }
            } else {
                echo "Champs manquants ou utilisateur non authentifié.";
            }
        } else {
            echo "Méthode non autorisée.";
        }
        break;

    case 'list':
        if (isset($_SESSION['user']['id'])) {
            $user_id = $_SESSION['user']['id'];
            $notes = $noteModel->getNotesByUser($user_id);

            include_once '../views/notes/list.php';
        } else {
            echo "Utilisateur non authentifié.";
            header('Location: ../publics/error/Error.php');
        }
        break;

    default:
        echo "Aucune action valide spécifiée.";
        break;
}
?>
