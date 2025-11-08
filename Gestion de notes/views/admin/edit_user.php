<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'administrateur') {
    header('Location: ../auth/login.php');
    exit();
}

require_once '../../config/Database.php';

$database = new Database();
$conn = $database->getConnection();

if (!isset($_GET['id'])) {
    exit();
}

$user_id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Modifier l'utilisateur</title>
    <link rel="stylesheet" href="../../publics/css/connection.css">
    <style>
        .body{
            text-align: center;
            display: flex;
            flex-direction: column;
        }
        .retour a{
            text-decoration: none;
            color: black;
            border: rgba(140, 140, 140, 0.5) solid 1px;
            border-radius: .5em;
            padding: 5px 20px;
            transition: all 0.2s ease;
        }
        .retour a:hover{
            background-color: rgba(140, 140, 140, 0.5);
        }
    </style>
</head>
<body>
    <div class="body">
        <h2>Modifier l'utilisateur</h2>
        <div class="container">
            <form method="POST" action="update_user.php">
                <input type="hidden" name="id" value="<?= htmlspecialchars($user['id']) ?>">

                <label for="name">Nom :</label><br>
                <input type="text" name="name" id="name" value="<?= htmlspecialchars($user['name']) ?>" required><br><br>

                <label for="role">Rôle :</label><br>
                <select name="role" id="role" required>
                    <option value="etudiant" <?= $user['role'] === 'etudiant' ? 'selected' : '' ?>>Étudiant</option>
                    <option value="professeur" <?= $user['role'] === 'professeur' ? 'selected' : '' ?>>Professeur</option>
                    <option value="administrateur" <?= $user['role'] === 'administrateur' ? 'selected' : '' ?>>Administrateur</option>
                </select><br><br>

                <div class="form-group" id="classe-container" style="display: none;">
                    <label for="classe">Classe :</label><br>
                    <select name="classe" id="classe" required>
                        <option value="classe1" <?= ($user['classe'] == 'classe1') ? 'selected' : '' ?>>Classe 1</option>
                        <option value="classe2" <?= ($user['classe'] == 'classe2') ? 'selected' : '' ?>>Classe 2</option>
                        <option value="classe3" <?= ($user['classe'] == 'classe3') ? 'selected' : '' ?>>Classe 3</option>
                    </select>
                </div>


                <button type="submit">Mettre à jour</button>
            </form>
        </div>
        <div class="retour">
            <a href="../admin/manage_user.php">Retour</a>
        </div>
    </div>
    
    <script>
        const roleSelect = document.querySelector('select[name="role"]');
        const classeContainer = document.getElementById('classe-container');

        function toggleClasseField() {
            if (roleSelect.value === 'etudiant') {
                classeContainer.style.display = 'block';
            } else {
                classeContainer.style.display = 'none';
            }
        }

        roleSelect.addEventListener('change', toggleClasseField);
        window.addEventListener('DOMContentLoaded', toggleClasseField);
    </script>

</body>
</html>
