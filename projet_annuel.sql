-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mar. 26 août 2025 à 20:05
-- Version du serveur : 9.1.0
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `projet_annuel`
--

-- --------------------------------------------------------

--
-- Structure de la table `bill`
--

DROP TABLE IF EXISTS `bill`;
CREATE TABLE IF NOT EXISTS `bill` (
  `id` int NOT NULL AUTO_INCREMENT,
  `price` int NOT NULL,
  `date` date DEFAULT NULL,
  `user_id` int NOT NULL,
  `game_id` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb3;

--
-- Déchargement des données de la table `bill`
--

INSERT INTO `bill` (`id`, `price`, `date`, `user_id`, `game_id`) VALUES
(1, 30, NULL, 1, 5),
(2, 70, NULL, 1, 2),
(3, 20, NULL, 1, 3),
(4, 20, NULL, 1, 4),
(5, 20, NULL, 1, 3),
(6, 70, NULL, 1, 2),
(7, 70, NULL, 1, 6),
(8, 30, NULL, 55, 1),
(9, 30, NULL, 1, 1),
(10, 20, NULL, 1, 4),
(11, 30, NULL, 1, 5);

-- --------------------------------------------------------

--
-- Structure de la table `events`
--

DROP TABLE IF EXISTS `events`;
CREATE TABLE IF NOT EXISTS `events` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `eventDate` date NOT NULL,
  `status` int NOT NULL DEFAULT '1',
  `id_owner` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb3;

--
-- Déchargement des données de la table `events`
--

INSERT INTO `events` (`id`, `name`, `description`, `eventDate`, `status`, `id_owner`) VALUES
(19, 'zaergh', 'zaerrthvc', '2023-07-14', 0, 1);

-- --------------------------------------------------------

--
-- Structure de la table `event_user`
--

DROP TABLE IF EXISTS `event_user`;
CREATE TABLE IF NOT EXISTS `event_user` (
  `event_id` int NOT NULL,
  `user_id` int NOT NULL,
  `join_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`event_id`,`user_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Structure de la table `games`
--

DROP TABLE IF EXISTS `games`;
CREATE TABLE IF NOT EXISTS `games` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(250) NOT NULL,
  `price` float DEFAULT NULL,
  `release_date` date DEFAULT NULL,
  `developer` varchar(250) DEFAULT NULL,
  `editor` varchar(250) DEFAULT NULL,
  `stock` varchar(3) DEFAULT NULL,
  `description` varchar(800) DEFAULT NULL,
  `system` varchar(50) DEFAULT NULL,
  `platform` varchar(50) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `picture` varchar(250) DEFAULT NULL,
  `picture2` varchar(250) DEFAULT NULL,
  `picture3` varchar(250) DEFAULT NULL,
  `picture4` varchar(250) DEFAULT NULL,
  `picture5` varchar(250) DEFAULT NULL,
  `picture6` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb3;

--
-- Déchargement des données de la table `games`
--

INSERT INTO `games` (`id`, `name`, `price`, `release_date`, `developer`, `editor`, `stock`, `description`, `system`, `platform`, `category`, `picture`, `picture2`, `picture3`, `picture4`, `picture5`, `picture6`) VALUES
(1, 'League of Legends', 29.99, '2009-10-27', 'Riot Games', 'Riot Games', 'oui', 'League of Legends est un jeu de stratégie en équipe dans lequel deux équipes de cinq champions s\'affrontent pour détruire la base adverse. Faites votre choix parmi plus de 140 champions disponibles, partez au combat, éliminez vos adversaires avec adresse et abattez les tourelles ennemies pour décrocher la victoire.', 'PC', 'Autre', 'Multijoueur', 'image-6495b320f0fc4.jpg', 'image-6495b320f12a4.jpg', 'image-6495b320f14e1.jpg', 'image-6495b320f16d6.jpg', 'image-6495b320f18a7.jpg', 'image-6495b320f1a93.jpg'),
(2, 'Assassin\'s creed Valhalla', 69.99, '2020-11-10', 'Ubisoft', 'Ubisoft', 'oui', 'Assassin\'s Creed Valhalla pour PC est le 12ème épisode de la série Assassin\'s Creed, et ce dernier se déroule au 9ème siècle (à partir de 873) et vous emmène partout en Europe pour faire voyager votre clan d\'une Norvège gravement surpeuplée et déchirée par la guerre vers l\'Angleterre, une terre verdoyante où règnent la paix, la prospérité et des champs fertiles où vous pourrez faire pousser vos récoltes. Le Royaume-Uni a peut-être la réputation d\'être un pays froid et pluvieux, mais comparé à la désolation qui règne en Arctique, ce n\'est pas si mal comme substitut ! Il s\'agit d\'un jeu d\'action et d\'aventure dans un open world.', 'Xbox', '0', 'Aventure', 'image-6495bfc450218.jpg', 'image-6495bfc4505da.jpg', 'image-6495bfc450a26.jpg', 'image-6495bfc450ddc.jpg', 'image-6495bfc4510a9.jpg', 'image-6495bfc4518c2.jpg'),
(3, 'Rocket League', 19.99, '2015-07-07', 'Psyonix LLC', 'Psyonix LLC', 'oui', 'Rocket League pour PC est un jeu de football en voiture dans lequel le joueur contrôle une voiture qui tourne autour d\'un ballon, dans le but d\'éviter l\'opposition et de marquer des buts. Oh, et les voitures sont toutes propulsées par fusée ! Le ballon est plus grand que les voitures, ce qui ajoute un aspect visuel satisfaisant aux frappes et aux buts bien conçus.', 'PC', 'Steam', 'Multijoueur', 'image-6495c0650a28a.jpg', 'image-6495c0650a567.jpg', 'image-6495c0650a78d.jpg', 'image-6495c0650f1c9.jpg', 'image-6495c0650f5ec.jpg', 'image-6495c0650f8ed.jpg'),
(4, 'Dead by Daylight', 20, '2016-06-14', 'Behaviour Interactive Inc.', 'Behaviour Interactive Inc.', 'oui', 'Dead by Daylight sur PC est un jeu de survie d’horreur de Behaviour Interactive.', 'PC', 'Steam', 'Action', 'image-6495c1a47601d.jpg', 'image-6495c1a4763f3.jpg', 'image-6495c1a4766a6.jpg', 'image-6495c1a476942.jpg', 'image-6495c1a476ba1.jpg', 'image-6495c1a476f0c.jpg'),
(5, 'Farming Simulator 22', 29.99, '2021-11-22', 'Giants Software', 'Giants Software', 'oui', 'Farming Simulator 22 pour PC est , comme on peut le deviner à partir du nom, un jeu de simulation agricole dans une série qui comprend environ quatorze éditions, répartis sur les deux PC et mobiles. Le joueur incarne un agriculteur, avec pour objectif de maintenir et d’améliorer la croissance de votre ferme.', 'PC', 'Autre', 'Jeu solo', 'image-6495dc6ad4b09.jpg', 'image-6495dc6ad5026.jpg', 'image-6495dc6ad5448.jpg', 'image-6495dc6ad57b9.jpg', 'image-6495dc6ad5cba.jpg', 'image-6495dc6ad608a.jpg'),
(6, 'F1 23', 70, '2023-06-16', 'Codemasters', 'Electronic Arts', 'oui', 'Dépassez le point de rupture dans EA SPORTS F1 23, le jeu vidéo officiel du 2023 FIA Formula One World Championship.', 'PC', 'Autre', 'Sport', 'image-6495de441b877.jpg', 'image-6495de441bece.jpg', 'image-6495de441c306.jpg', 'image-6495de441c8c5.jpg', 'image-6495de441cd08.jpg', 'image-6495de441d1eb.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `inactivity mail`
--

DROP TABLE IF EXISTS `inactivity mail`;
CREATE TABLE IF NOT EXISTS `inactivity mail` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `creationDate` date NOT NULL,
  `content` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3;

--
-- Déchargement des données de la table `inactivity mail`
--

INSERT INTO `inactivity mail` (`id`, `title`, `creationDate`, `content`) VALUES
(1, 'GAME OVER', '2023-07-03', 'ça fait un bail revient sur GAME OVER on a plein de nouveautés');

-- --------------------------------------------------------

--
-- Structure de la table `message`
--

DROP TABLE IF EXISTS `message`;
CREATE TABLE IF NOT EXISTS `message` (
  `id` int NOT NULL AUTO_INCREMENT,
  `content` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `user_id1` int NOT NULL,
  `user_id2` int NOT NULL,
  `timestamp` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Structure de la table `newsletter`
--

DROP TABLE IF EXISTS `newsletter`;
CREATE TABLE IF NOT EXISTS `newsletter` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(250) NOT NULL,
  `creationDate` date DEFAULT NULL,
  `content` varchar(250) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3;

--
-- Déchargement des données de la table `newsletter`
--

INSERT INTO `newsletter` (`id`, `title`, `creationDate`, `content`) VALUES
(2, 'GAME OVER ça fais longtemps ', '2023-07-02', 'Viens visiter'),
(3, 'PROMOS Rocket league', '2023-07-10', '-15%');

-- --------------------------------------------------------

--
-- Structure de la table `opinion`
--

DROP TABLE IF EXISTS `opinion`;
CREATE TABLE IF NOT EXISTS `opinion` (
  `id` int NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `star` varchar(250) NOT NULL,
  `texte` varchar(250) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pseudo` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `email` varchar(250) NOT NULL,
  `roles` int NOT NULL DEFAULT '2',
  `password` varchar(250) NOT NULL,
  `verificationCode` varchar(255) NOT NULL,
  `userVerified` int NOT NULL DEFAULT '0',
  `token` varchar(255) DEFAULT NULL,
  `newsletter` int NOT NULL DEFAULT '0',
  `creationDate` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=72 DEFAULT CHARSET=utf8mb3;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `pseudo`, `email`, `roles`, `password`, `verificationCode`, `userVerified`, `token`, `newsletter`, `creationDate`) VALUES
(1, 'ekyyyy12', 'testpcoklm@gmail.com', 1, '$2y$10$feyrbifad5Lutk0DpGOgIOXz.w0o2X6pwTNbJmWd0TrpxsfcAcPg.', '856843679567581', 1, NULL, 1, '2023-06-29'),
(55, 'POMME1265', 'slimi.omar126@gmail.com', 1, '$2y$10$jkVUxnajVt93U0uV8T/Kfuwet53dlvCNtXnTYYpduPV0mePJgexmS', '585480403368292', 1, NULL, 1, '2023-06-29');

-- --------------------------------------------------------

--
-- Structure de la table `user_avatar`
--

DROP TABLE IF EXISTS `user_avatar`;
CREATE TABLE IF NOT EXISTS `user_avatar` (
  `user_id` int NOT NULL,
  `face` varchar(255) DEFAULT NULL,
  `eyes` varchar(255) DEFAULT NULL,
  `hair` varchar(255) DEFAULT NULL,
  `beard` varchar(255) DEFAULT NULL,
  `mouth` varchar(255) DEFAULT NULL,
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Déchargement des données de la table `user_avatar`
--

INSERT INTO `user_avatar` (`user_id`, `face`, `eyes`, `hair`, `beard`, `mouth`) VALUES
(1, 'http://127.0.0.1/Projet_annuel_game_over/assets/imgAvatar/face/image-64ac1a2c868bd.png', 'http://127.0.0.1/Projet_annuel_game_over/assets/imgAvatar/eyes/eyes3.png', 'http://127.0.0.1/Projet_annuel_game_over/assets/imgAvatar/hair/hair2.png', 'http://127.0.0.1/Projet_annuel_game_over/assets/imgAvatar/beard/beard1.png', 'http://127.0.0.1/Projet_annuel_game_over/assets/imgAvatar/mouth/mouth2.png'),
(1, 'http://127.0.0.1/Projet_annuel_game_over/assets/imgAvatar/face/image-64ac1a2c868bd.png', 'http://127.0.0.1/Projet_annuel_game_over/assets/imgAvatar/eyes/eyes3.png', 'http://127.0.0.1/Projet_annuel_game_over/assets/imgAvatar/hair/hair2.png', 'http://127.0.0.1/Projet_annuel_game_over/assets/imgAvatar/beard/beard1.png', 'http://127.0.0.1/Projet_annuel_game_over/assets/imgAvatar/mouth/mouth2.png'),
(1, 'http://127.0.0.1/Projet_annuel_game_over/assets/imgAvatar/face/image-64ac1a2c868bd.png', 'http://127.0.0.1/Projet_annuel_game_over/assets/imgAvatar/eyes/eyes3.png', 'http://127.0.0.1/Projet_annuel_game_over/assets/imgAvatar/hair/hair2.png', 'http://127.0.0.1/Projet_annuel_game_over/assets/imgAvatar/beard/beard1.png', 'http://127.0.0.1/Projet_annuel_game_over/assets/imgAvatar/mouth/mouth2.png'),
(1, 'http://127.0.0.1/Projet_annuel_game_over/assets/imgAvatar/face/image-64ac1a2c868bd.png', 'http://127.0.0.1/Projet_annuel_game_over/assets/imgAvatar/eyes/eyes3.png', 'http://127.0.0.1/Projet_annuel_game_over/assets/imgAvatar/hair/hair2.png', 'http://127.0.0.1/Projet_annuel_game_over/assets/imgAvatar/beard/beard1.png', 'http://127.0.0.1/Projet_annuel_game_over/assets/imgAvatar/mouth/mouth2.png'),
(55, 'http://127.0.0.1/Projet_annuel_game_over/assets/imgAvatar/face/face1.png', 'http://127.0.0.1/Projet_annuel_game_over/assets/imgAvatar/eyes/eyes1.png', 'http://127.0.0.1/Projet_annuel_game_over/assets/imgAvatar/hair/hair3.png', 'http://127.0.0.1/Projet_annuel_game_over/assets/imgAvatar/beard/beard3.png', 'http://127.0.0.1/Projet_annuel_game_over/assets/imgAvatar/mouth/mouth1.png');

-- --------------------------------------------------------

--
-- Structure de la table `user_game_favorites`
--

DROP TABLE IF EXISTS `user_game_favorites`;
CREATE TABLE IF NOT EXISTS `user_game_favorites` (
  `user_id` int NOT NULL,
  `game_id` int NOT NULL,
  PRIMARY KEY (`user_id`,`game_id`),
  KEY `game_id` (`game_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Déchargement des données de la table `user_game_favorites`
--

INSERT INTO `user_game_favorites` (`user_id`, `game_id`) VALUES
(1, 1),
(1, 3),
(1, 5);

-- --------------------------------------------------------

--
-- Structure de la table `user_panier`
--

DROP TABLE IF EXISTS `user_panier`;
CREATE TABLE IF NOT EXISTS `user_panier` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `game_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `game_id` (`game_id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb3;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `event_user`
--
ALTER TABLE `event_user`
  ADD CONSTRAINT `event_user_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`),
  ADD CONSTRAINT `event_user_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `user_avatar`
--
ALTER TABLE `user_avatar`
  ADD CONSTRAINT `user_avatar_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `user_game_favorites`
--
ALTER TABLE `user_game_favorites`
  ADD CONSTRAINT `user_game_favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `user_game_favorites_ibfk_2` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`);

--
-- Contraintes pour la table `user_panier`
--
ALTER TABLE `user_panier`
  ADD CONSTRAINT `user_panier_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `user_panier_ibfk_2` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
