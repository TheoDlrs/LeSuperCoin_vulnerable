<!DOCTYPE html>
<html>

<?php 
header("Content-Security-Policy-Report-Only: default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; object-src 'none'; base-uri 'self'; frame-ancestors 'self'; report-uri /csp-report.php");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
    session_regenerate_id();
}

// Récupère le nom d'utilisateur en session 
$username = $_SESSION['username'] ?? null;

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit(); 
}
?>


<head>
    <meta http-equiv="Content-Type" content="text/html" ; charset="utf-8" />
    <link rel="stylesheet" type="text/css" href="styles.css">
    <title>Liste des articles</title>
</head>

<body>

    <?php

    if (!empty($_GET)) {
        $articleid = $_GET['id'];
    }

    $connect = new PDO('mysql:host=localhost;dbname=lesupercoin_vulnerable', 'root', '');

    //Ceci est une démo de ce qu'il ne faut surtout pas faire.
    $result = $connect->query('SELECT * FROM articles where id=' . $articleid . '');
    $lignes = $result->fetchall();

    if (!$lignes) {
        echo 'Aucun article trouvé.';
    } else {
    ?>

        <h1>Article sélectionné</h1>

        <?php

        foreach ($lignes as $ligne) {
        ?>

            <p>
                Id :<em><?= $ligne['id'] ?></em><br>
                Nom de l'article : <em><?= $ligne['articleName'] ?></em><br>
                Description de l'article : <em><?= $ligne['articleDescription'] ?></em>
            </p>
        <?php
        }
        ?>


    <?php
    }
    ?>
    <?php
    include 'menu.php';
    ?>
</body>

</html>