-- =================================================================================
-- -- Script de création de la base de données pour l'application Link-Shield
-- -- SGBD      : MySQL
-- -- Auteur    : Hugues Junior
-- -- Version   : 1.0
-- -- Date      : 2025-08-22
-- -- Description : Ce script crée la structure complète de la base de données,
-- --               incluant les tables, les clés primaires, les clés étrangères,
-- --               les index et les contraintes pour un fonctionnement optimal.


-- =================================================================================
-- TABLE : utilisateurs
-- Description : Stocke les informations des comptes utilisateurs.
-- =================================================================================
CREATE TABLE `utilisateurs` (
  `id_utilisateur` INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID unique auto-incrémenté de l''utilisateur (Clé primaire).',
  `prenom` VARCHAR(50) NOT NULL COMMENT 'Prénom de l''utilisateur.',
  `nom` VARCHAR(50) NOT NULL COMMENT 'Nom de famille de l''utilisateur.',
  `email` VARCHAR(100) NOT NULL COMMENT 'Adresse e-mail unique, utilisée pour la connexion.',
  `mot_de_passe_hash` VARCHAR(255) NOT NULL COMMENT 'Mot de passe haché avec un algorithme sécurisé (ex: bcrypt).',
  `date_creation` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Date et heure de la création du compte.',
  `date_derniere_connexion` TIMESTAMP NULL DEFAULT NULL COMMENT 'Date et heure de la dernière connexion réussie.',
  
  -- Définition des clés et contraintes
  PRIMARY KEY (`id_utilisateur`),
  UNIQUE KEY `uk_email` (`email`) COMMENT 'Garantit que chaque adresse e-mail est unique dans la table.'
  
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Table contenant les informations des utilisateurs inscrits.';



-- =================================================================================
-- TABLE : verification_codes
-- Description : Stocke les codes de vérification envoyés aux utilisateurs (email, SMS, etc.).
-- =================================================================================
CREATE TABLE `verification_codes` (
  `id_code` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID unique auto-incrémenté du code (Clé primaire).',
  `id_utilisateur` INT UNSIGNED NOT NULL COMMENT 'Clé étrangère liant le code à son utilisateur.',
  `code` VARCHAR(10) NOT NULL COMMENT 'Code de vérification envoyé (ex: 6 chiffres).',
  `type` ENUM('email','phone','reset_password','2fa') DEFAULT 'email' COMMENT 'Type de vérification.',
  `is_used` TINYINT(1) DEFAULT 0 COMMENT 'Statut du code : 0 = non utilisé, 1 = utilisé.',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Date de génération du code.',
  `expires_at` TIMESTAMP NOT NULL COMMENT 'Date et heure d’expiration du code (par défaut 10 minutes après création).',

  -- Définition des clés et contraintes
  PRIMARY KEY (`id_code`),

  -- Index pour optimiser les recherches
  KEY `idx_id_utilisateur` (`id_utilisateur`),
  KEY `idx_code` (`code`),

  -- Contrainte de clé étrangère
  CONSTRAINT `fk_codes_utilisateurs`
    FOREIGN KEY (`id_utilisateur`)
    REFERENCES `utilisateurs` (`id_utilisateur`)
    ON DELETE CASCADE -- Supprime les codes si l’utilisateur est supprimé
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Table contenant les codes de vérification des utilisateurs.';



-- =================================================================================
-- TABLE : analyses
-- Description : Historique de toutes les analyses de liens effectuées par les utilisateurs.
-- =================================================================================
CREATE TABLE `analyses` (
  `id_analyse` INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID unique auto-incrémenté de l''analyse (Clé primaire).',
  `url_soumise` TEXT NOT NULL COMMENT 'URL complète soumise à l''analyse.',
  `verdict` ENUM('Sûr', 'Suspect', 'Dangereux') NOT NULL COMMENT 'Résultat final de l''analyse (Sûr, Suspect, ou Dangereux).',
  `details_ia` TEXT NULL DEFAULT NULL COMMENT 'Explication détaillée du verdict, générée par l''IA.',
  `date_analyse` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Date et heure précises de l''analyse.',
  `id_utilisateur` INT UNSIGNED NOT NULL COMMENT 'Clé étrangère liant l''analyse à son utilisateur.',
  
  -- Définition des clés et contraintes
  PRIMARY KEY (`id_analyse`),
  
  -- Création d'un index sur la clé étrangère pour optimiser les recherches d'analyses par utilisateur.
  KEY `idx_id_utilisateur` (`id_utilisateur`),
  
  -- Définition de la contrainte de clé étrangère
  CONSTRAINT `fk_analyses_utilisateurs`
    FOREIGN KEY (`id_utilisateur`)
    REFERENCES `utilisateurs` (`id_utilisateur`)
    ON DELETE CASCADE -- Si un utilisateur est supprimé, toutes ses analyses le sont aussi.
    ON UPDATE CASCADE -- Si l'ID d'un utilisateur change (rare), la mise à jour est propagée.
    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Table stockant l''historique des analyses de liens.';

-- -----------------------------------------------------------------------------
-- -- Réactivation des vérifications de clés étrangères
-- -----------------------------------------------------------------------------
SET foreign_key_checks = 1;

-- =================================================================================
-- -- Fin du script
-- =================================================================================
