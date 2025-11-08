<?php
require_once '../config/Database.php'; 

$db = new Database;
$conn = $db->getConnection();

$classes = ['classe1', 'classe2', 'classe3'];

$classeSelectionnee = $_GET['classe'] ?? null;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../publics/css/dashboard.css">
    <style>
        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
        }

        form {
            max-width: 500px;
            margin: 0 auto 40px auto;
            padding: 20px;
            background-color: rgba(196, 196, 196, 0.5);
            border: 1px solid rgba(196, 196, 196, 0.5);
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        form label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        form select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
            background-color: rgba(196, 196, 196, 0.5);

        }
        select option{
            text-align: center;
            background-color: rgba(196, 196, 196, 0.5);
        }

        form button {
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: .9em;
            cursor: pointer;
            font-size: 16px;
        }

        form button:hover {
            background-color: #2980b9;
        }

        h2 {
            text-align: center;
            color: #34495e;
            margin-bottom: 20px;
        }

        table {
            width: 80%;
            margin: 0 auto;
            border-collapse: separate;
            border-spacing: 0;
            background-color: rgba(255, 255, 255, 0.55); 
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
            border-radius: 12px;
            overflow: hidden;
        }

        table thead {
            background-color: rgba(70, 70, 70, 0.5);
            color: white;
        }

        table tbody {
            background-color: rgba(196, 196, 196, 0.3);
        }

        table th, table td {
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }

        table tbody tr:last-child td {
            border-bottom: none;
        }


        p {
            text-align: center;
            font-style: italic;
            color: #888;
        }
    </style>
</head>
<body>
    <?php include_once '../publics/header.php'; ?>
    <h1>Afficher les élèves par classe</h1>

    <form method="get" action="">
        <label for="classe">Choisissez une classe :</label>
        <select name="classe" id="classe">
            <option value="">-- Sélectionnez --</option>
            <?php foreach ($classes as $classe) { ?>
                <option value="<?= $classe ?>" <?= ($classe === $classeSelectionnee) ? 'selected' : '' ?>>
                    <?= $classe ?>
                </option>
            <?php } ?>
        </select>
        <button type="submit">Afficher</button>
    </form>

    <?php if ($classeSelectionnee) { ?>
        <h2>Élèves de la classe <?= htmlspecialchars($classeSelectionnee) ?></h2>
        <?php 
        $stmt = $conn->prepare("SELECT name, email FROM users WHERE role = 'etudiant' AND classe = ?");
        $stmt->bind_param("s", $classeSelectionnee);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) { ?>
            <table border="1">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } else { ?>
            <p>Aucun élève dans cette classe.</p>
        <?php }

        $stmt->close();
    }

    $conn->close(); 
    ?>
</body>
</html>
