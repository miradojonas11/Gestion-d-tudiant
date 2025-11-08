<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'administrateur') {
    header("Location: ../auth/login.php");
    exit();
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un utilisateur</title>
    <link rel="stylesheet" href="../../publics/css/connection.css">
    <style>
        h2{
            text-align: center;
        }
    </style>
</head>
<body>
    <h2>Ajouter un utilisateur</h2>
    <div class="container">
        <form method="POST" action="../../controllers/AdminController.php?action=add_user">
            <label>Nom :</label>
            <input type="text" name="name" required><br>

            <label>Email :</label>
            <input type="email" name="email" required><br>

            <label>Genre :</label>
            <select name="genre">
                <option value="Homme">Homme</option>
                <option value="Femme">Femme</option>
            </select><br>

            <label>Mot de passe :</label>
            <input type="password" name="password" required><br>

            <label>Rôle :</label>
            <select name="role">
                <option value="etudiant">Étudiant</option>
                <option value="professeur">Professeur</option>
                <option value="administrateur">Administrateur</option>
            </select><br>

            <div class="form-group" id="classe-container" style="display: none;">
                <label for="classe">Classe</label>
                <select name="classe" class="form-control">
                    <option value="classe1">Classe 1</option>
                    <option value="classe2">Classe 2</option>
                    <option value="classe3">Classe 3</option>
                </select>
            </div>


            <button type="submit">Ajouter</button>
        </form>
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
