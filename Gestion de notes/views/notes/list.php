<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

if (!isset($notes)) {
    echo "Aucune donnée reçue depuis le contrôleur.";
    exit();
}

function getAppreciation($note) {
    switch (true) {
        case ($note >= 16):
            return "Excellent";
        case ($note >= 14):
            return "Très bien";
        case ($note >= 12):
            return "Bien";
        case ($note >= 10):
            return "Assez bien";
        case ($note >= 8):
            return "Passable";
        case ($note >= 6):
            return "Insuffisant";
        default:
            return "Très insuffisant";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../publics/css/admin.css">
    <title>Notes</title>
    <style>
        a{
            border: rgba(140, 140, 140, 0.5) solid 1px;
            border-radius: .5em;
            padding: 5px 20px;
            transition: all 0.2s ease;
        }
        a:hover{
            background-color: rgba(140, 140, 140, 0.5);
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Mes notes</h2>

        <?php if (!empty($notes)) : ?>
            <table border="1">
                <thead>
                    <tr>
                        <th>Matière</th>
                        <th>Note</th>
                        <th>Appréciation</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($notes as $note) : ?>
                        <tr>
                            <td><?= htmlspecialchars($note['matiere']) ?></td>
                            <td><?= htmlspecialchars($note['note']) ?></td>
                            <td><?= getAppreciation($note['note']) ?></td>
                            <td><?= htmlspecialchars($note['date_note']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>

            </table>
        <?php else : ?>
            <p>Aucune note disponible.</p>
        <?php endif; ?>

        <br>
        <a href="../views/dashboard.php">Retour au tableau de bord</a>
    </div>
    
</body>
</html>