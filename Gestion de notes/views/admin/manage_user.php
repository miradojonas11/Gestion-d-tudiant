<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'administrateur') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../../models/User.php';
$userModel = new User();
$users = $userModel->getAllUsers();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Gestion des utilisateurs</title>
    <link rel="stylesheet" href="../../publics/css/admin.css">
    <style>
        #modifier{
            background-color: rgba(0, 0, 255, 0.5);
            border-radius: .5em;
            padding: 5px 10px;
            transition: all 0.2s ease;
        }
        #suprimer{
            background-color: rgba(255, 0, 0, 0.5);
            border-radius: .5em;
            padding: 5px 10px;
            transition: all 0.2s ease;
        }
        #suprimer:hover{
            background-color: rgba(145, 0, 0, 0.8);
        }
        #modifier:hover{
            background-color: rgba(0, 0, 145, 0.8);
        }
        a{
            border: rgba(140, 140, 140, 0.5) solid 1px;
            border-radius: .5em;
            padding: 5px 20px;
            transition: all 0.2s ease;
        }
        a:hover{
            background-color: rgba(140, 140, 140, 0.5);
        }
        .retour{
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Utilisateurs</h2>

        <table border="1">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Rôle</th>
                    <th>Classe</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['name']) ?></td>
                        <td><?= htmlspecialchars($user['role']) ?></td>
                        <td><?= $user['role'] === 'etudiant' ? htmlspecialchars($user['classe']) : '-' ?></td>
                        <td>
                            <a href="edit_user.php?id=<?= $user['id'] ?>" id="modifier">Modifier</a> |
                            <a href="delete_user.php?id=<?= $user['id'] ?>" id="suprimer" onclick="return confirm('Confirmer la suppression ?')">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="4"><a href="add_user.php">Ajouter un utilisateur</a></td>
                </tr>
            </tbody>
        
        </table>
        <div class="retour">
            <a href="../dashboard.php">Retour</a>
        </div>
    </div>

</body>
</html>
