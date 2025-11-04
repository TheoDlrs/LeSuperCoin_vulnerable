<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// if (!isset($_SESSION['user_id'])) {
//     header("Location: nouveauCompte.php");
//     exit();
// }


if (empty($_SESSION['regenerated'])) {
    session_regenerate_id(true);
    $_SESSION['regenerated'] = true;
}


$username = $_SESSION['username'] ?? null;


function e($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}



?>

<nav aria-label="Menu principal">
  <hr>
  <ul style="list-style:none;padding:0;margin:0;display:flex;gap:0.5rem;flex-wrap:wrap;">
    <li><a href="liste_articles.php">→ Voir les articles</a></li>
    <li><a href="commentaire.php">→ Poster un commentaire</a></li>
    <li><a href="liste_commentaires.php">→ Voir les commentaires</a></li>
    <li><a href="welcome.php">→ Voir votre profil</a></li>
    <li><a href="nouveauCompte.php">→ Créer un compte</a></li>

    <?php if ($username !== null): ?>
      <li style="margin-left:0.5rem;">|</li>
      <li><span>Connecté en tant que <strong><?= e($username) ?></strong></span></li>
      <li>
        <form method="post" action="logout.php" style="display:inline;margin:0;padding:0;">
          <?php
          if (function_exists('csrf_field_html')) {

          } elseif (!empty($_SESSION['csrf_token'])) {
              echo '<input type="hidden" name="csrf_token" value="' . e($_SESSION['csrf_token']) . '">';
          }
          ?>
          <button type="submit" style="background:none;border:none;color:blue;text-decoration:underline;cursor:pointer;padding:0;">Se déconnecter</button>
        </form>
      </li>
    <?php endif; ?>
  </ul>
</nav>

