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

    if (!empty($_POST)) {
        $articleid = $_POST['id'];
        header("Location: page_article.php?id=" . $articleid);
        die();
    }

    $connect = new PDO('mysql:host=localhost;dbname=lesupercoin_vulnerable', 'root', '');

    $result = $connect->query('SELECT * FROM articles');
    $lignes = $result->fetchAll();

    if (!$lignes) {
        echo 'Aucun article trouvé.';
    } else {
    ?>

        <h1>Liste des articles</h1>
        <table>
            <tr>
                <th>Nom de l'Article</th>
                <th>Description</th>
                <th></th>
            </tr><?php
                    foreach ($lignes as $ligne) {
                    ?>

                <td><?= $ligne['articleName'] ?></td>
                <!-- <td><?= $ligne["articleDescription"] ?></td> -->
                <td>
                    <form method="post" action="liste_articles.php">

                        <input type="hidden" name="id" value="<?= $ligne["id"] ?>">
                        <input type="submit" name="afficher" value="Afficher">
                    </form>
                </td>
                </tr>
            <?php
                    }
            ?>
        </table>


    <?php
    }
    ?>

    <?php
    include 'menu.php';
    ?>


</body>

</html>