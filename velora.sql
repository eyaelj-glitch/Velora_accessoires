

CREATE TABLE `commandes` (
  `id` int(11) NOT NULL,
  `date_commande` datetime DEFAULT current_timestamp(),
  `total` decimal(10,2) NOT NULL,
  `statut` varchar(20) DEFAULT 'en_attente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `commandes` (`id`, `date_commande`, `total`, `statut`) VALUES
(1, '2026-04-26 20:26:07', 65.50, 'livre'),
(2, '2026-04-27 17:07:39', 45.00, 'confirme'),
(3, '2026-04-27 17:33:49', 96.80, 'annule');



CREATE TABLE `commande_details` (
  `id` int(11) NOT NULL,
  `id_commande` int(11) DEFAULT NULL,
  `id_produit` int(11) DEFAULT NULL,
  `quantite` int(11) NOT NULL,
  `prix_unitaire` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `commande_details` (`id`, `id_commande`, `id_produit`, `quantite`, `prix_unitaire`) VALUES
(1, 1, 8, 1, 45.00),
(2, 1, 3, 1, 20.50),
(3, 2, 8, 1, 45.00),
(4, 3, 9, 1, 35.00),
(5, 3, 11, 2, 30.90);


CREATE TABLE `produits` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `prix` decimal(10,2) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `categorie` varchar(50) DEFAULT NULL,
  `genre` enum('homme','femme','mixte') DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `produits` (`id`, `nom`, `description`, `prix`, `stock`, `categorie`, `genre`, `image`) VALUES
(1, 'Boucles Roses', 'Boucles d\'oreilles en or rose avec perles', 15.50, 15, 'boucles', 'femme', 'uploads/produits/Roses.jpg'),
(2, 'Boucles d\'oreilles en cristal vert ', 'Boucles d\'oreilles de mariée en cristal vert émeraude : pendentif floral en plaqué or', 65.50, 15, 'boucles', 'femme', 'uploads/produits/bouclesVert.jpg'),
(3, 'Collier Étoile', 'Collier fin avec pendentif étoile doré', 20.50, 9, 'collier', 'femme', 'uploads/produits/collier_etoile.jpg'),
(4, 'bracelet', 'Bracelet ', 21.00, 20, 'bracelet', 'femme', 'uploads/produits/bracelet.jpg'),
(5, 'Montre Élégance', 'Montre femme cadran blanc bracelet doré', 45.90, 8, 'montre', 'femme', 'uploads/produits/Montre Élégance.jpg'),
(6, 'Bague Cristal', 'Bague argent avec cristal transparent', 11.90, 25, 'bague', 'femme', 'uploads/produits/bague_cristal.jpg'),
(7, 'collier ras de cou fleur violette ', 'collier ras de cou fleur violette en larme', 15.50, 15, 'collier', 'femme', 'uploads/produits/fleur.jpg'),
(8, 'chaines de bracelet minimaliste', 'Bracelets argentés et dorés à chevrons,trombone, corde,chaine box* Bijoux délicats de tous les jours', 45.00, 4, 'bracelet', 'femme', 'uploads/produits/chaine.jpg'),
(9, 'colliers', 'Ensemble de collier pendentif fleur minimaliste, collier en or avec perles', 35.00, 5, 'collier', 'femme', 'uploads/produits/ensemble.jpg'),
(10, 'Montre Classic', 'Montre homme cadran marron bracelet cuir', 50.90, 12, 'montre', 'homme', 'uploads/produits/montre_sport.jpg'),
(11, 'Bracelet Acier', 'Bracelet homme en acier inoxydable', 30.90, 16, 'bracelet', 'homme', 'uploads/produits/bracelet_acier.jpg'),
(12, 'Collier', 'Collier homme argent', 25.90, 14, 'collier', 'homme', 'uploads/produits/collier_croix.jpg'),
(13, 'Bague Force', 'Bague homme acier avec gravure', 23.90, 20, 'bague', 'homme', 'uploads/produits/bague_force.jpg'),
(14, 'Montre classic', 'Montre homme classic en argent', 60.90, 6, 'montre', 'homme', 'uploads/produits/montre_classic.jpg'),
(15, 'Sac Homme Business', 'Sac business cuir marron homme', 95.00, 6, 'sac', 'homme', 'uploads/produits/roses.jpg');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `commande_details`
--
ALTER TABLE `commande_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_commande` (`id_commande`),
  ADD KEY `id_produit` (`id_produit`);

--
-- Index pour la table `produits`
--
ALTER TABLE `produits`
  ADD PRIMARY KEY (`id`);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `produits`
--
ALTER TABLE `produits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commande_details`
--
ALTER TABLE `commande_details`
  ADD CONSTRAINT `commande_details_ibfk_1` FOREIGN KEY (`id_commande`) REFERENCES `commandes` (`id`),
  ADD CONSTRAINT `commande_details_ibfk_2` FOREIGN KEY (`id_produit`) REFERENCES `produits` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
