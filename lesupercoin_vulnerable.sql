-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : dim. 28 sep. 2025 à 20:08
-- Version du serveur : 8.3.0
-- Version de PHP : 8.3.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `lesupercoin_vulnerable`
--
create DATABASE lesupercoin_vulnerable;
use lesupercoin_vulnerable;
-- --------------------------------------------------------

--
-- Structure de la table `articles`
--

CREATE TABLE IF NOT EXISTS `articles` (
  `id` int NOT NULL AUTO_INCREMENT,
  `articleName` varchar(50) NOT NULL,
  `articleDescription` varchar(100) NOT NULL,
  `prix` float NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


--
-- Déchargement des données de la table `articles`
--

INSERT INTO `articles` (`id`, `articleName`, `articleDescription`, `prix`) VALUES
(1, 'Corde à tourner le vent', 'Très pratique quand on a un moulin à vent.', 100),
(2, 'BQTT', 'Le Bout Qui Tient Tout. Il Permet de résoudre tous les problèmes mécaniques.', 120),
(3, 'Coupeur de cheveux en quatre', 'Idéal pour créer un problème quand il n\'y en a pas.', 2600),
(4, 'Moulin à paroles', 'La solution ultime contre le silence.', 0),
(5, 'Lime à épaissir', 'Quand on a trop limé.', 12.5),
(6, 'Boite de Pandore', 'A n\'ouvrir sous aucun prétexte.', 0.2);

-- --------------------------------------------------------

--
-- Structure de la table `comments`
--

DROP TABLE IF EXISTS `comments`;
CREATE TABLE IF NOT EXISTS `comments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `comment` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=830 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `comments`
--

INSERT INTO `comments` (`id`, `name`, `comment`) VALUES
(824, 'Marcel', 'rien à dire'),
(825, 'Aymé', 'Rien à dire'),
(826, 'zeboss', 'C&#039;est cool'),
(828, 'Durand Dupuis', 'blabal'),
(829, 'HackPower', '&lt;script&gt;alert(&#039;Je vous ai hackés bande de nazes&#039;)&lt;/script&gt;');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nomClient` varchar(50) NOT NULL,
  `prenomClient` varchar(50) NOT NULL,
  `numCompte` int NOT NULL,
  `solde` float NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nomClient`, `prenomClient`, `numCompte`, `solde`) VALUES
(16, 'mayme', '$2y$10$ENGPGI.qm7ZK5T84vjaN/uXdt9iLmHva079Ju8WSO.kNiRr0XGvDi', 'Ayme', 'Marcel', 926802627, 0),
(20, 'ZAP', '$2y$10$gYlKihVq.aAb06kRdy4v1.CWzio5kOalL9MzEmY28Zn1sWOZn5a/q', 'ZAP', 'ZAP', 291639475, 0),
(25, 'Theo', '$2y$10$YKr9diOniQ2xYMEwCtzbuOTAFZ2OqzIMZOgkNdfKH1YM.sxDrgcf', 'deleris', 'theo', 30092005, 0);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
