<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="../../publics/css/connection.css">
</head>
<body>
    <div class="container">
        <form method="POST" action="../../controllers/AuthController.php?action=login">
            <label>Email :</label>
            <input type="email" name="email" required>
            <label>Mot de passe :</label>
            <input type="password" name="password" required>
            <button type="submit">Connexion</button>
        </form>
    </div>

</body>
</html>