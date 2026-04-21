<?php
define('BASE_URL', 'http://fanekenasupercar.alwaysdata.net/');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #1e1e2f, #3a3a5f);
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            text-align: center;
            background: rgba(0,0,0,0.4);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }

        h1 {
            margin-bottom: 30px;
        }

        a {
            display: inline-block;
            margin: 10px;
            padding: 12px 25px;
            text-decoration: none;
            color: white;
            background: #ff4c60;
            border-radius: 8px;
            transition: 0.3s;
        }

        a:hover {
            background: #ff1e40;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Bienvenue</h1>

    <a href="<?= BASE_URL . "client" ?>">Client</a>
    <a href="<?= BASE_URL . "admin/login.php" ?>">Admin</a>
</div>

</body>
</html>