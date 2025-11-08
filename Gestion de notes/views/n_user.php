<?php
require_once '../config/Database.php';

$db = new Database();
$totalEtudiants = $db->NumberUser('etudiant');
$totalProfs = $db->NumberUser('professeur');
$totalAdmin = $db->NumberUser('administrateur');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../publics/css/dashboard.css">
    <style>
        figure img{
            width: 300px;
            padding: 10px;
            background-image: url('../publics/images/67278.jpg');
            background-size: cover;   
            background-position: center;   
            background-repeat: no-repeat;   
            border-radius: 2em;
            border: rgba(196, 196, 196, 0.5) solid 2px;
        }
        #admin{
            width: 220px;
            padding: 49px;
        }
        figure{
            text-align: center;
            cursor: default;
        }
        figcaption{
            background-color: rgba(196, 196, 196, 0.5);
            border-radius: .9em;
        }
        figcaption:hover{
            cursor: pointer;
            text-decoration: underline;
        }
        .n_user{
            display: flex;
            flex-direction: row;
            justify-content: space-evenly;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);            
        }
    </style>
</head>
<body>
    <?php include_once '../publics/header.php'; ?>
    <div class="n_user">
        <figure>
            <img src="../publics/images/student.png" alt="student">
            <figcaption><b><?php echo $totalEtudiants; ?></b> etudiant(s)</figcaption>
        </figure>
        <figure>
            <img src="../publics/images/teacher.png" alt="teacher">
            <figcaption><b><?php echo $totalProfs; ?></b> professeur(s)</figcaption>
        </figure>
        <figure>
            <img src="../publics/images/admin.png" alt="admin" id="admin">
            <figcaption><b><?php echo $totalAdmin; ?></b> administrateur(s)</figcaption>
        </figure>
    </div>
</body>
</html>


