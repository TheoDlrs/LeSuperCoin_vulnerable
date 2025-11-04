<?php
// scripts/migration_hash_users.php
// Usage (terminal): 
// export DB_DSN="mysql:host=127.0.0.1;dbname=lesupercoin_vulnerable;charset=utf8mb4"
// export DB_USER="ton_user"
// export DB_PASS="ton_pass"
// php scripts/migration_hash_users.php

declare(strict_types=1);

$dsn  = getenv('DB_DSN') ?: 'mysql:host=127.0.0.1;dbname=lesupercoin_vulnerable;charset=utf8mb4';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') ?: '';

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    echo "Erreur de connexion à la DB : " . $e->getMessage() . PHP_EOL;
    exit(1);
}

try {
    echo "=== Début de la migration des mots de passe ===" . PHP_EOL;

    // 1) Back-up de la table users (local)
    $backupName = 'users_backup_' . date('Ymd_His');
    echo "Création d'une sauvegarde : $backupName ... ";
    $pdo->exec("CREATE TABLE {$backupName} AS SELECT * FROM users");
    echo "OK" . PHP_EOL;

    // 2) Vérifier / modifier la longueur de la colonne password si nécessaire
    // On met VARCHAR(255) pour être sûr.
    echo "Vérification/alter de la colonne `password` -> VARCHAR(255) ... ";
    $pdo->exec("ALTER TABLE users MODIFY password VARCHAR(255) NOT NULL");
    echo "OK" . PHP_EOL;

    // 3) Sélection des utilisateurs
    $stmt = $pdo->query("SELECT id, username, password FROM users");
    $users = $stmt->fetchAll();

    if (!$users) {
        echo "Aucun utilisateur trouvé. Fin." . PHP_EOL;
        exit(0);
    }

    // Prépare l'update
    $update = $pdo->prepare("UPDATE users SET password = :hash WHERE id = :id");

    $updated = 0;
    $skipped = 0;
    $errors = 0;

    // Fonction pour détecter si le champ est déjà un hash (bcrypt / argon2 / others starting with $)
    $isHashed = function(string $pw): bool {
        // On considère comme hash si commence par $2y$|$2a$|$2b$ (bcrypt) ou $argon2... ou $pbkdf2$ ...
        return (bool) preg_match('/^\$(2y|2a|2b|argon2id|argon2i|pbkdf2)\$/', $pw);
    };

    foreach ($users as $u) {
        $id = $u['id'];
        $pw = $u['password'];

        if ($pw === null || $pw === '') {
            // optionnel: ignorer
            $skipped++;
            continue;
        }

        if ($isHashed($pw)) {
            // Déjà hashé
            $skipped++;
            continue;
        }

        // Ici, on suppose que c'est un mot de passe en clair -> on hache
        try {
            $hash = password_hash($pw, PASSWORD_DEFAULT);
            if ($hash === false) {
                throw new RuntimeException("password_hash() a retourné false");
            }
            $update->execute([':hash' => $hash, ':id' => $id]);
            $updated += $update->rowCount();
            echo " -> id={$id} hashé." . PHP_EOL;
        } catch (Exception $e) {
            echo "Erreur pour id={$id} : " . $e->getMessage() . PHP_EOL;
            $errors++;
        }
    }

    echo PHP_EOL . "=== Résumé ===" . PHP_EOL;
    echo "Utilisateurs total scannés : " . count($users) . PHP_EOL;
    echo "Déjà hashés / ignorés : $skipped" . PHP_EOL;
    echo "Mis à jour (hashés) : $updated" . PHP_EOL;
    echo "Erreurs : $errors" . PHP_EOL;
    echo "La table de sauvegarde est : $backupName" . PHP_EOL;
    echo "=== Fin ===" . PHP_EOL;

} catch (PDOException $e) {
    echo "Erreur SQL : " . $e->getMessage() . PHP_EOL;
    exit(1);
}
