<!DOCTYPE html>
<html lang="en">

<?php 
header("Content-Security-Policy-Report-Only: default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; object-src 'none'; base-uri 'self'; frame-ancestors 'self'; report-uri /csp-report.php");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
    session_regenerate_id();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit(); 
}

// Récupère le nom d'utilisateur en session 
$username = $_SESSION['username'] ?? null;

?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="styles.css">
    <title>Liste des commentaires</title>
</head>

<body>
    <?php
    $connect = new PDO('mysql:host=localhost;dbname=lesupercoin_vulnerable', 'root', '');

    $getComments = $connect->query('SELECT * FROM comments');
    $comments = $getComments->fetchAll();
    ?>

    <h1>Liste des commentaires</H1>
    <table>
        <tr>
            <th>Nom du client</th>
            <th>Commentaire</th>
        </tr>

        <?php
        foreach ($comments as $comment) {
        ?>
            <tr>

                <td><?= $comment['name'] ?></td>
                <td><?= $comment['comment'] ?></td>
            </tr>
        <?php
        }
        ?>
    </table>

    <?php
    include 'menu.php';
    ?>
</body>

</html>