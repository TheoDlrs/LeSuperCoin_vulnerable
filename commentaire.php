<!DOCTYPE html>
<html lang="en">

<?php 
header("Content-Security-Policy-Report-Only: default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; object-src 'none'; base-uri 'self'; frame-ancestors 'self'; report-uri /csp-report.php");
require_once 'csrf.php';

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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="styles.css">
    <title>Votre commentaire</title>
</head>

<body>
<?php
$connect = new PDO('mysql:host=localhost;dbname=lesupercoin_vulnerable', 'root', '');

if (!empty($_POST)) {
    $nom = trim($_POST['nom']);
    $commentaire = trim($_POST['comment']);

    // Validation du nom 
    if (!preg_match('/^[a-zA-ZÀ-ÿ\s]+$/u', $nom)) {
        echo '<p style="color: red;">Attention : Le nom ne peut contenir que des lettres et des espaces !</p>';
    } else {
        // Requête pour éviter les injections SQL
        $stmt = $connect->prepare('INSERT INTO comments (nom, commentaire) VALUES (:nom, :commentaire)');
        $stmt->bindParam(':nom', $nom);
        $stmt->bindParam(':commentaire', $commentaire);

        if ($stmt->execute()) {
            echo 'Commentaire ajouté';
        } else {
            echo 'Échec de l\'insertion';
        }
    }
}
?>


    <h1>Entrez un commentaire sur le site</h1>

    <form method="post" action="commentaire.php">
        <p>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
            <label for="nom"> Nom : </label>
            <input type="text" id="name" name="nom" placeholder="Votre nom">
        </p>
        <p>
            <label for="comment">Commentaire:</label>

            <textarea id="comment" name="comment" rows="5" cols="100">
                Entrez ici votre commentaire.
            </textarea>
        </p>
        <p>
            <input type="submit">
            <input type="reset">
        </p>

    </form>
    <?php
    include 'menu.php';
    ?>

</body>

</html>