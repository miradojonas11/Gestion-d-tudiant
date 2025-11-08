<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'professeur') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../../config/Database.php';
$db = new Database();
$conn = $db->getConnection();
$etudiants = $conn->query("SELECT id, name FROM users WHERE role = 'etudiant'");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter note</title>
    <link rel="stylesheet" href="../../publics/css/connection.css">
    <style>
        input[type='number'], input[type='date']{
            width: 90%;
            padding: 10px;
            margin: 8px 0;
            border: none ;
            border-radius: .9em;
            background-color: rgba(196, 196, 196, 0.5);
        }
        input[type="number"]::-webkit-inner-spin-button,input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

    </style>
</head>
<body>
    <div class="container">
        <form method="POST" action="../../controllers/NoteController.php?action=add">
            <label for="etudiant_id">Étudiant :</label>
            <select name="etudiant_id" id="etudiant_id" required>
                <option value="">-- Sélectionner un étudiant --</option>
                <?php foreach ($etudiants as $e): ?>
                    <option value="<?= $e['id'] ?>"><?= htmlspecialchars($e['name']) ?></option>
                <?php endforeach; ?>
            </select><br>

            <label for="matiere">Matière :</label>
            <input type="text" name="matiere" id="matiere" required><br>

            <label for="note">Note :</label>
            <input type="number" name="note" id="note" min="0" max="20" step="0.01" required><br>

            <label for="date_note">Date de la note :</label>
            <input type="date" name="date_note" id="date_note" required><br>

            <button type="submit">Ajouter</button>
        </form>
    </div>
   
</body>
</html>