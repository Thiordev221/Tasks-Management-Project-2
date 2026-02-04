-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu. 05 fév. 2026 à 00:44
-- Version du serveur : 10.4.20-MariaDB
-- Version de PHP : 8.0.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `gestiontaches`
--

-- --------------------------------------------------------

--
-- Structure de la table `tache`
--

CREATE TABLE `tache` (
  `id` int(11) NOT NULL,
  `titre` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `priorite` enum('BASSE','MOYENNE','HAUTE') NOT NULL,
  `statut` enum('A_FAIRE','EN_COURS','TERMINEE') DEFAULT 'A_FAIRE',
  `dateCreation` datetime NOT NULL DEFAULT current_timestamp(),
  `responsable` int(11) NOT NULL DEFAULT 1,
  `dateLimite` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `tache`
--

INSERT INTO `tache` (`id`, `titre`, `description`, `priorite`, `statut`, `dateCreation`, `responsable`, `dateLimite`) VALUES
(5, 'Corriger les bugs de connexion', 'Résoudre les problèmes de login utilisateur', 'HAUTE', 'TERMINEE', '2026-02-03 13:11:21', 1, '2026-02-05'),
(7, 'Corriger les bugs de connexion', 'Résoudre les problèmes de login utilisateur', 'HAUTE', 'TERMINEE', '2026-02-03 13:11:55', 1, '2026-02-05'),
(8, 'Design de la page accueil', 'Créer le mockup et le design de la page principale...', 'MOYENNE', 'TERMINEE', '2026-02-03 13:11:55', 1, '2026-02-02'),
(10, 'Mettre à jour la documentation', 'Documenter les nouvelles API et fonctionnalités', 'BASSE', 'A_FAIRE', '2026-02-03 13:11:55', 1, '2026-02-20'),
(11, 'Intégrer Bootstrap 5', 'Implémenter Bootstrap 5 dans tous les templates', 'MOYENNE', 'EN_COURS', '2026-02-03 13:11:55', 1, '2026-02-10'),
(13, 'Créer le système de rôles', 'Implémenter les rôles admin, utilisateur, responsable', 'MOYENNE', 'A_FAIRE', '2026-02-03 13:11:55', 1, '2026-02-15'),
(15, 'Implémenter l\'authentification', 'Créer le système de login et inscription', 'HAUTE', 'A_FAIRE', '2026-02-03 13:11:55', 1, '2026-02-07'),
(17, 'coder l\'interface utilisateur', 'description de la tâche', 'MOYENNE', 'A_FAIRE', '2026-02-03 19:25:34', 1, '2026-02-27'),
(18, 'Optimiser la base de données ', 'Optimiser la base de données pour plus de performance', 'MOYENNE', 'A_FAIRE', '2026-02-04 21:58:30', 1, '2026-02-19'),
(19, 'Corriger les bugs de connexion', 'Résoudre les problèmes de login utilisateur', 'HAUTE', 'A_FAIRE', '2026-02-04 22:19:55', 1, '2026-01-31'),
(20, 'Corriger les bugs de connexion', 'Résoudre les problèmes de login utilisateur', 'HAUTE', 'A_FAIRE', '2026-02-04 22:33:54', 1, '2026-01-31'),
(21, 'Corriger les bugs de connexion', 'Résoudre les problèmes de login utilisateur', 'HAUTE', 'A_FAIRE', '2026-02-04 22:34:12', 1, '2026-02-05');

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `prenom` varchar(50) DEFAULT NULL,
  `nom` varchar(50) DEFAULT NULL,
  `login` varchar(50) DEFAULT NULL,
  `role` enum('ADMIN','USER') DEFAULT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`id`, `prenom`, `nom`, `login`, `role`, `password`) VALUES
(1, 'Abdoulaye', 'Thior', 'abdoulaye1234', 'ADMIN', 'adf4654');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `tache`
--
ALTER TABLE `tache`
  ADD PRIMARY KEY (`id`),
  ADD KEY `responsable` (`responsable`);

--
-- Index pour la table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `login` (`login`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `tache`
--
ALTER TABLE `tache`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT pour la table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `tache`
--
ALTER TABLE `tache`
  ADD CONSTRAINT `tache_ibfk_1` FOREIGN KEY (`responsable`) REFERENCES `user` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
