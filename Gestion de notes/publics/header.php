<?php
$server = $_SERVER['PHP_SELF'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        header{
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: rgba(196, 196, 196, 0.2);;
        }
        header>img{
            width: 70px;
            height: 70px;
            margin: 20px;
        }
        header ul{
            display: flex;
            align-items: center;
        }
        header li, header a{
            list-style: none;
            text-decoration: none;
            color: black;
            padding: 0 20px;
        }
        header a{
            border: rgba(196, 196, 196, 0.2) solid 1px;
            padding: 10px 20px;
            border-radius: .9em;
            transition: background-color 0.2s ease;
        }
        header a:hover{
            background-color: rgba(196, 196, 196, 0.2);
            padding: 10px 20px;
            border-radius: .9em;
        }
    </style>
</head>
<body>
    <header>
        <img src="../publics/images/education.png" alt="School">
        <ul>
            <?php if (basename($_SERVER['PHP_SELF']) == 'dashboard.php'): ?>
                <li><a href="../views/n_user.php">Utilisateur</a></li>
                <li><a href="../views/class.php">Classe</a></li>
            <?php else: ?>
                <li><a href="../views/dashboard.php">Home</a></li>
            <?php endif; ?>
        </ul>

    </header>

    