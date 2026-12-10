-- VietnamEats : schéma et données de démonstration.
-- Tables et colonnes reprises du dump d'origine (juin 2024). Seuls le catalogue et les actualités
-- en sont repris : les commandes, paniers et paiements de test d'origine contenaient des données personnelles.

SET NAMES utf8mb4;

CREATE TABLE tva (
  id INT NOT NULL AUTO_INCREMENT,
  taux FLOAT NOT NULL COMMENT 'Multiplicateur appliqué au prix HT (1.1 = 10 %)',
  nom VARCHAR(255) NOT NULL,
  description VARCHAR(255) NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE categorie (
  id INT NOT NULL AUTO_INCREMENT,
  nom VARCHAR(255) NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE produit (
  id INT NOT NULL AUTO_INCREMENT,
  identifiant VARCHAR(255) NOT NULL,
  nom VARCHAR(255) NOT NULL,
  description LONGTEXT NOT NULL,
  categorie VARCHAR(255) NOT NULL,
  prix FLOAT NOT NULL COMMENT 'Prix HT',
  id_tva INT NOT NULL,
  stock INT NOT NULL,
  image VARCHAR(255) NOT NULL,
  poids INT NOT NULL,
  date_visibilite DATETIME NOT NULL,
  statut INT NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uk_produit_identifiant (identifiant),
  CONSTRAINT fk_produit_tva FOREIGN KEY (id_tva) REFERENCES tva (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE actualite (
  id INT NOT NULL AUTO_INCREMENT,
  titre VARCHAR(200) NOT NULL,
  description VARCHAR(500) NOT NULL,
  image VARCHAR(255) DEFAULT NULL,
  date_creation DATE NOT NULL,
  statut INT NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE client (
  id INT NOT NULL AUTO_INCREMENT,
  nom VARCHAR(255) NOT NULL,
  prenom VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  telephone VARCHAR(255) NOT NULL,
  date_creation DATETIME NOT NULL,
  statut INT NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE panier (
  id INT NOT NULL AUTO_INCREMENT,
  id_client INT NOT NULL,
  date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT fk_panier_client FOREIGN KEY (id_client) REFERENCES client (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE panier_produit (
  id INT NOT NULL AUTO_INCREMENT,
  id_panier INT NOT NULL,
  id_produit INT NOT NULL,
  quantite INT NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uk_panier_produit (id_panier, id_produit),
  CONSTRAINT fk_panier_produit_panier FOREIGN KEY (id_panier) REFERENCES panier (id),
  CONSTRAINT fk_panier_produit_produit FOREIGN KEY (id_produit) REFERENCES produit (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE commande (
  id INT NOT NULL AUTO_INCREMENT,
  id_client INT NOT NULL,
  nom VARCHAR(255) NOT NULL,
  prenom VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  telephone VARCHAR(255) NOT NULL,
  adresse VARCHAR(255) NOT NULL,
  complement VARCHAR(255) NOT NULL,
  code_postal VARCHAR(255) NOT NULL,
  ville VARCHAR(255) NOT NULL,
  nom_livraison VARCHAR(255) NOT NULL,
  prenom_livraison VARCHAR(255) NOT NULL,
  email_livraison VARCHAR(255) NOT NULL,
  telephone_livraison VARCHAR(255) NOT NULL,
  adresse_livraison VARCHAR(255) NOT NULL,
  complement_livraison VARCHAR(255) NOT NULL,
  code_postal_livraison VARCHAR(255) NOT NULL,
  ville_livraison VARCHAR(255) NOT NULL,
  date_creation DATETIME NOT NULL,
  date_visibilite DATETIME NOT NULL,
  statut INT NOT NULL COMMENT '1 en attente de paiement, 2 payée, 3 refusée, 4 annulée',
  PRIMARY KEY (id),
  CONSTRAINT fk_commande_client FOREIGN KEY (id_client) REFERENCES client (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE commande_produit (
  id INT NOT NULL AUTO_INCREMENT,
  id_commande INT NOT NULL,
  id_produit INT NOT NULL,
  quantite INT NOT NULL,
  prix_unitaire FLOAT NOT NULL COMMENT 'Prix HT au moment de la commande',
  id_tva INT NOT NULL,
  PRIMARY KEY (id),
  CONSTRAINT fk_commande_produit_commande FOREIGN KEY (id_commande) REFERENCES commande (id),
  CONSTRAINT fk_commande_produit_produit FOREIGN KEY (id_produit) REFERENCES produit (id),
  CONSTRAINT fk_commande_produit_tva FOREIGN KEY (id_tva) REFERENCES tva (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Une ligne par notification de la banque (PBX_REPONDRE_A).
CREATE TABLE paiements (
  id INT NOT NULL AUTO_INCREMENT,
  id_commande INT NOT NULL,
  montant DECIMAL(10,2) NOT NULL,
  reference VARCHAR(255) NOT NULL,
  autorisation VARCHAR(255) DEFAULT NULL,
  erreur VARCHAR(255) DEFAULT NULL,
  transaction VARCHAR(255) DEFAULT NULL,
  date_traitement VARCHAR(255) DEFAULT NULL,
  heure_traitement TIME DEFAULT NULL,
  numero_carte VARCHAR(50) DEFAULT NULL,
  type_paiement VARCHAR(50) DEFAULT NULL,
  type_carte VARCHAR(50) DEFAULT NULL,
  garantie VARCHAR(1) DEFAULT NULL,
  code_pays VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (id),
  CONSTRAINT fk_paiements_commande FOREIGN KEY (id_commande) REFERENCES commande (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE test (
  id INT NOT NULL AUTO_INCREMENT,
  datetest DATE NOT NULL,
  contenu LONGTEXT NOT NULL,
  page VARCHAR(255) NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO tva (id, taux, nom, description) VALUES
(1, 1.1, 'TVA 10 %', 'Restauration');

INSERT INTO client (id, nom, prenom, email, telephone, date_creation, statut) VALUES
(1, 'Client', 'Démo', 'client.demo@example.com', '0102030405', '2024-04-10 19:21:54', 1);

INSERT INTO produit (id, identifiant, nom, description, categorie, prix, id_tva, stock, image, poids, date_visibilite, statut) VALUES
(1, 'platVietnamien1', 'Bò bún', 'Le bò bún ou bún bò nam bộ est une recette traditionnelle vietnamienne.', 'Vietnamien', 15, 1, 50, 'bobun.jpg', 100, '2024-04-02 13:53:55', 1),
(2, 'platVietnamien2', 'Bánh cuốn', 'Le banh cuôn est bien un plat populaire vietnamien, du nord du Vietnam.', 'Vietnamien', 10, 1, 50, 'banh-cuon.jpeg', 100, '2024-04-02 14:48:43', 1),
(4, 'platVietnamien3', 'Bánh mì', 'Un pain croustillant, des légumes croquants, des herbes fraîches et une viande délicatement grillée, le tout savamment assaisonné de sauce soja.', 'Vietnamien', 5, 1, 50, 'banh_mi.png', 100, '2024-05-23 14:31:26', 1),
(5, 'platVietnamien4', 'Phở', 'Le phở également appelé pho ou soupe tonkinoise, est un plat traditionnel de cuisine vietnamienne, à base de bouillon de viande et de nouilles de riz, agrémentés de divers ingrédients. Le phở se cuisine traditionnellement avec du bœuf ou encore du poulet.', 'Vietnamien', 9, 1, 50, 'pho.jpg', 100, '2024-05-23 14:40:19', 1),
(6, 'platVietnamien5', 'Gỏi cuốn', 'Le rouleau de printemps est une spécialité de la cuisine vietnamienne, consommée en apéritif ou en entrée. Enroulée dans une feuille de riz crue, la garniture est le plus souvent déclinée en plusieurs variétés : à la farce de porc, de bœuf ou de crevettes.', 'Vietnamien', 3, 1, 50, 'goi_cuon.jpg', 100, '2024-05-23 14:45:43', 1);

INSERT INTO actualite (id, titre, description, image, date_creation, statut) VALUES
(1, 'Découvrez nos nouvelles recettes authentiques vietnamiennes !', 'Nous avons ajouté de nouveaux plats à notre menu, y compris le fameux Banh Mi et des variations uniques de Pho. Venez découvrir nos nouvelles saveurs.', 'actualite_banh_mi.jpg', '2024-04-02', 1),
(2, 'Soirée dégustation de cuisine vietnamienne !', 'Rejoignez-nous pour une soirée spéciale où nous présenterons des plats vietnamiens traditionnels. Réservez votre place dès maintenant !', 'actualite_degustation.jpg', '2024-04-02', 1),
(4, 'Offre spéciale de printemps - 20% de réduction sur tous les plats !', 'Profitez de notre offre spéciale de printemps et obtenez 20% de réduction sur votre commande. Valable jusqu\'à la fin du mois. Ecrivez "printemps" dans votre panier ! ', 'actualite_promo.jpeg', '2024-05-30', 1);
