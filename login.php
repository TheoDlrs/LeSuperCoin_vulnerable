<?php

// Session sécurisée
$host = $_SERVER['HTTP_HOST'] ?? '';
$domain = (strpos($host, ':') !== false) ? explode(':', $host)[0] : $host;

header("Content-Security-Policy: default-src 'self'; object-src 'none'; frame-ancestors 'self'; form-action 'self';");
header("X-Content-Type-Options: nosniff");
header_remove("X-Powered-By");


// Session sécurisée
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => $domain ?: null,
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once 'csrf.php';
$_SESSION['csrf_token'] = csrf_token(); 
$_SESSION['csrf_token_time'] = time();


error_log('$_POST: ' . json_encode($_POST));
error_log('$_SESSION: ' . json_encode($_SESSION));


$error = null;

// Initialiser compteur de tentatives
if (!isset($_SESSION['login_failures'])) {
    $_SESSION['login_failures'] = 0;
    $_SESSION['first_failure_time'] = time();
}

$maxAttempts = 5;
$attemptWindow = 15 * 60; // 15 minutes

if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    // --- Vérification CSRF ---
    if (!isset($_POST['csrf_token']) || !csrf_validate((string)$_POST['csrf_token'])) {
        $error = "Requête invalide.";
    } else {


        // Protection brute-force
        if ($_SESSION['login_failures'] >= $maxAttempts && (time() - ($_SESSION['first_failure_time'] ?? 0)) < $attemptWindow) {
            $error = "Trop de tentatives. Réessayez plus tard.";
        } else {

            $login = trim((string)($_POST['login'] ?? ''));
            $mdp   = (string)($_POST['mdp'] ?? '');

            if ($login === '' || $mdp === '') {
                $error = "Identifiants manquants.";
            } else {
                try {
                    // Connexion DB
                    $pdo = new PDO(
                        'mysql:host=localhost;dbname=lesupercoin_vulnerable;charset=utf8mb4',
                        'root',
                        '',
                        [
                            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                            PDO::ATTR_EMULATE_PREPARES => false,
                        ]
                    );

                    // Récupérer l’utilisateur
                    $stmt = $pdo->prepare('SELECT id, username, password FROM users WHERE username = :username LIMIT 1');
                    $stmt->bindValue(':username', $login, PDO::PARAM_STR);
                    $stmt->execute();
                    $user = $stmt->fetch();

                    if ($user && isset($user['password']) && password_verify($mdp, $user['password'])) {
                        // Login réussi
                        session_regenerate_id(true);
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['username'] = $user['username'];

                        error_log('Login check: ligne=' . json_encode($ligne) . ', mdp=' . $mdp);

                        // Reset compteur de tentatives
                        $_SESSION['login_failures'] = 0;
                        unset($_SESSION['first_failure_time']);

                        header('Location: menu.php');
                        exit();
                    } else {
                        // Login échoué
                        $_SESSION['login_failures'] = ($_SESSION['login_failures'] ?? 0) + 1;
                        if ($_SESSION['login_failures'] === 1) {
                            $_SESSION['first_failure_time'] = time();
                        }
                        $error = "Identifiants incorrects.";
                    }

                } catch (PDOException $e) {
                    error_log('DB error: ' . $e->getMessage());
                    $error = "Erreur interne. Veuillez réessayer plus tard.";
                }
            }
        }
    }
}

// Fonction d’échappement HTML
function e($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-Content-Type-Options" content="nosniff">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="styles.css">
    <title>Login</title>
</head>
<body>
    <h1>Connexion à votre compte</h1>

    <?php if (!empty($error)): ?>
        <div role="alert" style="color:crimson;"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <?= csrf_field_html() ?>

        <label for="login">Login :</label>
        <input type="text" name="login" id="login" size="30" maxlength="40"
               placeholder="Votre nom d'utilisateur" required autocomplete="username" />

        <label for="mdp">Mot de passe :</label>
        <input type="password" name="mdp" id="mdp" size="30" maxlength="128"
               placeholder="Votre mot de passe" required autocomplete="current-password" />

        <p>
            <input type="reset" value="Effacer tout">
            <input type="submit" value="Se connecter">
        </p>
    </form>
</body>
</html>
