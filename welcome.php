<?php

header("Content-Security-Policy-Report-Only: default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; object-src 'none'; base-uri 'self'; frame-ancestors 'self'; report-uri /csp-report.php");

ini_set('session.cookie_samesite', 'Strict');
ini_set('session.cookie_httponly', 1);

if (file_exists(__DIR__ . '/csrf.php')) {
    require_once __DIR__ . '/csrf.php'; 
} else {
   
    if (session_status() === PHP_SESSION_NONE) 
    session_start();
    session_regenerate_id();
}

// Récupère le nom d'utilisateur en session 
$username = $_SESSION['username'] ?? null;

if (!isset($_SESSION['user_id'])) {
    header("Location: welcome.php");
    exit(); 
}

require_once 'csrf.php';


// Config PDO 
$dsn = 'mysql:host=localhost;dbname=lesupercoin_vulnerable;charset=utf8mb4';
$dbUser = 'root';
$dbPass = '';

$pdoOptions = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

$loginErr = '';
$loggedUser = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if (function_exists('csrf_validate')) {
        if (!isset($_POST['csrf_token']) || !csrf_validate($_POST['csrf_token'])) {
            $loginErr = 'Requête invalide (CSRF).';
        }
    }

    if ($loginErr === '') {
        $login = trim((string)($_POST['login'] ?? ''));
        $mdp   = (string)($_POST['mdp'] ?? '');

        if ($login === '' || $mdp === '') {
            $loginErr = 'Veuillez remplir tous les champs.';
        } else {
            try {
                $pdo = new PDO($dsn, $dbUser, $dbPass, $pdoOptions);

                // === REQUÊTE PRÉPARÉE (PROTÈGE CONTRE L'INJECTION SQL) ===
                $stmt = $pdo->prepare(
                    'SELECT id, username, prenomClient, numCompte, solde, password
                     FROM users
                     WHERE username = :login
                     LIMIT 1'
                );

                // on exécute en liant la valeur utilisateur (aucune concaténation)
                $stmt->execute([':login' => $login]);

                $user = $stmt->fetch(); // false si aucun résultat

                if (!$user) {
                    $loginErr = 'Nom ou mot de passe incorrect.';
                } else {
                    // Comparaison du mot de passe en clair (conformément à ta demande)
                    // Utiliser hash_equals pour réduire risque timings attacks
                    if (isset($user['password']) && hash_equals((string)$user['password'], $mdp)) {
                        // Auth OK
                        session_regenerate_id(true);
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['username'] = $user['username'];
                        $loggedUser = $user;
                    } else {
                        $loginErr = 'Nom ou mot de passe incorrect.';
                    }
                }

            } catch (PDOException $e) {
                error_log('DB error (welcome.php): ' . $e->getMessage());
                $loginErr = 'Erreur serveur, réessayez plus tard.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Bienvenue</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<?php if ($loggedUser === null): ?>
    <h1>Connexion</h1>
    <?php if ($loginErr): ?>
        <p style="color:red"><?= htmlspecialchars($loginErr, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
    <?php endif; ?>

    <p><a href="login.php">Retour à la page de login</a></p>
<?php else: ?>
    <h1>Bienvenue <?= htmlspecialchars($loggedUser['prenomClient'] ?? $loggedUser['username'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h1>
    <p>Numéro de compte : <?= htmlspecialchars($loggedUser['numCompte'] ?? 'N/A', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
    <p>Solde : <?= htmlspecialchars((string)($loggedUser['solde'] ?? '0'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?> €</p>

    <?php include __DIR__ . '/menu.php'; ?>
<?php endif; ?>

</body>
</html>
