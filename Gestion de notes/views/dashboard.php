<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");  
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord</title>
    <link rel="stylesheet" href="../publics/css/dashboard.css">
</head>
<body>
    <?php include_once '../publics/header.php'; ?>
    <h2>Bienvenue "<strong><?= htmlspecialchars($_SESSION['user']['name']) ?></strong>"</h2>

    <div class="container">
        <?php
        switch ($_SESSION['user']['role']) {
            case 'etudiant':
                ?>
                <a href="../controllers/NoteController.php?action=list">Voir mes notes</a><br>
                <?php
                break;

            case 'professeur':
                ?>
                <a href="../views/notes/add.php">Ajouter une note</a><br>
                <?php
                break;

            case 'administrateur':
                ?>
                <a href="../views/admin/manage_user.php">Gérer les utilisateurs</a><br>
                <?php
                break;
        }
        ?>

        <br>
        <a href="./auth/logout.php">Déconnexion</a>
    </div>
   

</body>
</html>