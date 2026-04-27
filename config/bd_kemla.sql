-- phpMyAdmin SQL Dump
-- version 5.1.2
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:3306
-- Généré le : dim. 26 avr. 2026 à 09:38
-- Version du serveur : 5.7.24
-- Version de PHP : 8.3.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `shop_sante1`
--

-- --------------------------------------------------------

--
-- Structure de la table `commandes`
--

CREATE TABLE `commandes` (
  `id` int(11) NOT NULL,
  `utilisateur_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `frais_livraison` decimal(10,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `commandes`
--

INSERT INTO `commandes` (`id`, `utilisateur_id`, `total`, `frais_livraison`, `created_at`) VALUES
(1, 2, '43.80', '4.90', '2026-04-15 18:29:14'),
(2, 2, '116.70', '0.00', '2026-04-15 21:26:12'),
(3, 8, '85.50', '7.00', '2026-04-25 22:01:47');

-- --------------------------------------------------------

--
-- Structure de la table `commande_details`
--

CREATE TABLE `commande_details` (
  `id` int(11) NOT NULL,
  `commande_id` int(11) NOT NULL,
  `produit_id` int(11) NOT NULL,
  `quantite` int(11) NOT NULL,
  `prix_unitaire` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `commande_details`
--

INSERT INTO `commande_details` (`id`, `commande_id`, `produit_id`, `quantite`, `prix_unitaire`) VALUES
(1, 1, 6, 1, '38.90'),
(2, 2, 6, 3, '38.90'),
(3, 3, 18, 1, '62.00'),
(4, 3, 17, 1, '16.50');

-- --------------------------------------------------------

--
-- Structure de la table `produits`
--

CREATE TABLE `produits` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `categorie` varchar(50) NOT NULL,
  `prix` decimal(10,2) NOT NULL,
  `bestseller` tinyint(1) DEFAULT '0',
  `icone` varchar(50) DEFAULT 'fa-box',
  `image_url` varchar(255) DEFAULT 'default-product.jpg',
  `description` text,
  `stock` int(11) DEFAULT '100'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `produits`
--

INSERT INTO `produits` (`id`, `nom`, `categorie`, `prix`, `bestseller`, `icone`, `image_url`, `description`, `stock`) VALUES
(1, 'Whey Isolat Premium 1kg', 'proteines', '49.99', 0, 'fa-dumbbell', 'Capture d’écran_15-4-2026_165548_www.bing.com.jpeg', NULL, 100),
(2, 'Whey Concentrate 500g', 'proteines', '34.90', 0, 'fa-dumbbell', 'Capture d’écran_15-4-2026_165713_www.bing.com.jpeg', NULL, 100),
(3, 'Pain de mille sans gluten', 'sans gluten', '18.90', 0, 'fa-capsules', 'Pain de Mie Sans gluten.jpeg', NULL, 100),
(4, 'Poudre Protéinée Saveur Chocolat', 'proteines', '72.50', 0, 'fa-candy-cane', 'Protéine Végétale Chocolat.jpeg', NULL, 100),
(5, 'Poudre Protéine Vanille', 'proteines', '44.99', 0, 'fa-ice-cream', 'Whey Protéine Vanille.jpg', NULL, 100),
(6, 'Protéine Pois Bio 500g', 'vegan', '38.90', 0, 'fa-leaf', 'Capture d’écran_15-4-2026_17257_www.bing.com.jpeg', NULL, 100),
(7, 'Crème Protéinée Vegan Cacao', 'vegan', '24.90', 0, 'fa-apple-alt', 'Capture d’écran_15-4-2026_17417_www.bing.com.jpeg', NULL, 100),
(8, 'Biscotte Delight 320g', 'vegan', '12.90', 1, 'fa-box', 'Capture d’écran_15-4-2026_17135_nutridiet.tn.jpeg', NULL, 100),
(9, 'Cookisanas Avoine Sans Sucre 150g', 'sans sucre', '9.90', 0, 'fa-carrot', 'Capture d’écran_15-4-2026_171714_nutridiet.tn.jpeg', NULL, 100),
(10, 'Energy Drink Sans Sucre 500ml', 'sans sucre', '3.49', 0, 'fa-droplet', 'Boisson Énergisante 0_ sucre.jpg', NULL, 100),
(11, 'Barre Énergétique Sans Sucre', 'sans sucre', '9.90', 0, 'fa-utensils', 'top-view-energy-bars-arrangement-mockup_23-2150235098.jpg', NULL, 100),
(12, 'Granola Sans Sucre', 'sans sucre', '21.99', 0, 'fa-glass-water', 'Granola Sans sucre.jpeg', NULL, 100),
(13, 'Graines de Chia Bio', 'bio', '17.30', 0, 'fa-tablets', 'Graines de Chia Bio.jpeg', NULL, 100),
(14, 'Coconut Milk', 'vegan', '16.50', 0, 'fa-box', 'Coconut tetra packaging design.jpg', NULL, 100),
(15, 'Complexe Multivitamines', 'vitamines', '49.90', 0, 'fa-capsules', 'Complexe Multivitamines.jpeg', NULL, 100),
(16, 'Mélange de Superfoods Bio', 'vitamines', '34.99', 0, 'fa-fish', 'Mélange de Superfoods Bio.jpeg', NULL, 100),
(17, 'Biscuits sans gluten', 'sans gluten', '16.50', 0, 'fa-flask', 'Capture d’écran_17-4-2026_23436_www.bing.com.jpeg', NULL, 100),
(18, 'Vitamine C 1000mg', 'vitamines', '62.00', 0, 'fa-droplet', 'Vitamine C 1000mg.jpeg', NULL, 100),
(19, 'Caséine Protéinée Nocturne', 'proteines', '39.99', 0, 'fa-moon', 'Capture d’écran_15-4-2026_165831_www.bing.com.jpeg', NULL, 100),
(20, 'pàtes de mais Bio', 'bio', '9.00', 0, 'fa-box', 'Pâtes de Maïs & Quinoa.jpeg', NULL, 100),
(21, 'Huile de coco Bio', 'bio', '70.20', 0, 'fa-box', 'Huile de Coco Bio.jpeg', NULL, 100),
(22, 'Sparkling water', 'sans sucre', '16.50', 1, 'fa-box', 'télécharger.jpg', '', 100),
(23, 'vitamins gummies', 'vitamines', '35.00', 0, 'fa-box', 'Be So Happy - Branding & Packaging Design - 3D - Marka Works Branding Agency.jpg', NULL, 100),
(24, 'Cookies Low Carb', 'sans gluten', '28.00', 0, 'fa-box', 'Kefood _ Low Carb, ma con Gusto _ Shop Online Italia.jpg', NULL, 100),
(25, 'Protéine Bar', 'proteines', '8.00', 1, 'fa-box', 'Tandem Energizes the Snacking Category With the Striking Identity of Refuel Protein Bars - World Brand Design Society.jpg', NULL, 100),
(26, 'Oat milk', 'vegan', '17.00', 0, 'fa-box', '饮品摄影 _ oatly ✖ foodography - Foodography 食摄集.jpg', NULL, 100);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `email` varchar(191) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `telephone` varchar(30) DEFAULT NULL,
  `adresse` varchar(255) DEFAULT NULL,
  `ville` varchar(120) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `nom`, `email`, `password`, `created_at`, `telephone`, `adresse`, `ville`) VALUES
(1, 'rim', 'ghattasrim@gmail.com', '$2y$10$L8tdfwsTnOZ.qsMhaoXjZOpfs1AzKUsR00ldprXasQhklmE2laWSa', '2026-04-15 18:28:08', NULL, NULL, NULL),
(2, 'rim', 'rymghattas@gmail.com', '$2y$10$S1DwerK/HnY/HZyihTeSIOEOAVCBxmFG1Cf4Pi23GzkBURVrrOLnC', '2026-04-15 18:28:28', NULL, NULL, NULL),
(3, 'rim', 'rim.ghattas@isgb.ucar.tn', '$2y$10$OfMhDcCkCKl/mfVBv5bJp.qRkfnY46/2txlqScMcenIY.zoFsq3fe', '2026-04-17 23:23:46', NULL, NULL, NULL),
(4, 'nour', 'nour@gmail.com', '$2y$10$5m8XiE82FTUc9It1i7BRb.GIhHHwguDN6btWdJbUMYeVnphs8QccS', '2026-04-20 19:57:17', NULL, NULL, NULL),
(5, 'moha', 'mohamed@gmail.com', '$2y$10$4VzFPsTMSNbGnyYI2Bg6NOENxrun.5u92VfCBl9auUlR8g0/oYlsG', '2026-04-23 20:13:06', '58997621', 'sousse,rue de la liberté', 'sousse'),
(7, 'Salma', 'Salma@gmail.com', '$2y$10$MAL2nMByy.h1SWcEkpFdKuotK/XIAaWur2kbfpUaXX/cCX93bwZVG', '2026-04-23 20:16:31', '25877893', 'bizerte centre ville', 'bizerte'),
(8, 'ahmed', 'ahmed@gmail.com', '$2y$10$1Xp0F6jiJ0nVeHwEWayShOTe07cV.6SqoVJdDlYSlx.0PaY.7yu7W', '2026-04-23 20:17:36', '89756146', 'houmet souk', 'djerba'),
(9, 'emna', 'emna@gmail.com', '$2y$10$jmSKDcFyaQx4uEBdfJNRN.j8g6Y.KqXhgtj2dwcT3EM4dnduyDnJ6', '2026-04-23 20:18:37', '56987213', '10 rue yemen', 'tabarka');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_commandes_utilisateur_id` (`utilisateur_id`);

--
-- Index pour la table `commande_details`
--
ALTER TABLE `commande_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_commande_details_commande_id` (`commande_id`),
  ADD KEY `idx_commande_details_produit_id` (`produit_id`);

--
-- Index pour la table `produits`
--
ALTER TABLE `produits`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_utilisateurs_email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `commandes`
--
ALTER TABLE `commandes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `commande_details`
--
ALTER TABLE `commande_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `produits`
--
ALTER TABLE `produits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD CONSTRAINT `fk_commandes_utilisateur` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `commande_details`
--
ALTER TABLE `commande_details`
  ADD CONSTRAINT `fk_commande_details_commande` FOREIGN KEY (`commande_id`) REFERENCES `commandes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_commande_details_produit` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
