<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="../../publics/css/connection.css">
</head>
<body>
    <div class="container">
        <form method="POST" action="../../controllers/AuthController.php?action=register">
            <label>Nom :</label>
            <input type="text" name="name" required>
            <label>Email :</label>
            <input type="email" name="email" required>
            <label>Genre :</label>
            <select name="genre">
                <option value="Homme">Homme</option>
                <option value="Femme">Femme</option>
            </select>
            <label>Mot de passe :</label>
            <input type="password" name="password" required>
            <label>Rôle :</label>
            <select name="role">
                <option value="etudiant">Étudiant</option>
                <option value="professeur">Professeur</option>
                <option value="administrateur">Administrateur</option>
            </select>
            <div class="form-group" id="classe-container" style="display: none;">
                <label>Classe :</label>
                <select name="classe" class="form-control">
                    <option value="classe1">Classe 1</option>
                    <option value="classe2">Classe 2</option>
                    <option value="classe3">Classe 3</option>
                </select>
            </div>

            <button type="submit">Inscription</button>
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

