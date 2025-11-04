<!DOCTYPE html>
<html lang="fr">

<?php 
require_once 'csrf.php';
?>

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" type="text/css" href="styles.css">
	<title>Nouveau Compte</title>
</head>


<body>
	<?php
	// Connexion à la base (garder les identifiants hors du code dans la vraie vie)
	try {
		$connect = new PDO('mysql:host=localhost;dbname=lesupercoin_vulnerable;charset=utf8mb4', 'root', '');
		$connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	} catch (PDOException $e) {
		echo 'Erreur de connexion : ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
		exit;
	}

	$errors = [];
	$success = '';

	$nom = '';
	$prenom = '';
	$users = '';

	if (!empty($_POST)) {
		// Récupération et nettoyage des champs
		$nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
		$prenom = isset($_POST['prenom']) ? trim($_POST['prenom']) : '';
		$login = isset($_POST['login']) ? trim($_POST['login']) : '';
		$mdp_raw = isset($_POST['mdp']) ? $_POST['mdp'] : '';

		// Validation : nom et prénom -> seulement lettres et espaces (support Unicode)
		// On autorise les lettres accentuées et les espaces
		if ($nom === '') {
			$errors[] = 'Le champ nom est requis.';
		} elseif (!preg_match('/^[\p{L} ]+$/u', $nom)) {
			$errors[] = '<p style="color: red;">Le nom ne doit contenir que des lettres et des espaces.';
		}

		if ($prenom === '') {
			$errors[] = 'Le champ prénom est requis.';
		} elseif (!preg_match('/^[\p{L} ]+$/u', $prenom)) {
			$errors[] = '<p style="color: red;">Le prénom ne doit contenir que des lettres et des espaces.';
		}

		if (empty($errors)) {
			// Préparer l'insertion pour éviter les injections SQL
			$compte = random_int(100000000, 999999999); // meilleur que rand()
			$solde = 0;
			$mdp = password_hash($mdp_raw, PASSWORD_DEFAULT);

			try {
				$stmt = $connect->prepare(
					"INSERT INTO users (id, username, password, nomClient, prenomClient, numCompte, solde) VALUES (NULL, :username, :mdp, :nom, :prenom, :compte, :solde)"
				);

				$stmt->bindValue(':username', $login, PDO::PARAM_STR);
				$stmt->bindParam(':mdp', $mdp, PDO::PARAM_STR);
				$stmt->bindParam(':nom', $nom, PDO::PARAM_STR);
				$stmt->bindParam(':prenom', $prenom, PDO::PARAM_STR);
				$stmt->bindParam(':compte', $compte, PDO::PARAM_INT);
				$stmt->bindParam(':solde', $solde, PDO::PARAM_INT);

				$executed = $stmt->execute();

				if ($executed) {
					$success = 'Utilisateur ajouté avec succès.';
				} else {
					$errors[] = 'Échec de l\'insertion en base.';
				}
			} catch (PDOException $e) {
				$errors[] = 'Erreur base de données : ' . $e->getMessage();
			}
		}
	}
	?>

	<h1>Créer un compte</h1>

	<?php if (!empty($errors)): ?>
		<div class="errors">
			<ul>
				<?php foreach ($errors as $err): ?>
					<li><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<?php if ($success !== ''): ?>
		<div class="success"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
	<?php endif; ?>

	<form method="post" action="nouveauCompte.php">
		<p>
			<label for="nom">Nom :</label>
			<input type="text" name="nom" id="nom" size="30" maxlength="40" placeholder="Votre nom de famille" required />
		</p>
		<p>
			<label for="prenom">Prénom :</label>
			<input type="text" name="prenom" id="prenom" size="30" maxlength="40" placeholder="Votre prénom" required />
		</p>
		<p>
			<label for="login">Login :</label>
			<input type="text" name="login" id="login" size="30" maxlength="40" placeholder="Votre login" required />
		</p>
		<p>
			<label for="mdp">Mot de passe :</label>
			<input type="password" name="mdp" id="mdp" size="30" maxlength="40" placeholder="Votre mot de passe" required />
		</p>
		<p>
			<input type="reset" value="Effacer tout"> <input type="submit" value="Envoyer">
		</p>
	</form>

	<?php
	include 'menu.php';
	?>
</body>

</html>
