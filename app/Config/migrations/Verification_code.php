<?php

class Verification_code
{
    public static function up(PDO $pdo)
    {
        $sql = "
CREATE TABLE `verification_codes` (
  `id_code` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID unique auto-incrémenté du code (Clé primaire).',
  `id_utilisateur` INT UNSIGNED NOT NULL COMMENT 'Clé étrangère liant le code à son utilisateur.',
  `code` VARCHAR(10) NOT NULL COMMENT 'Code de vérification envoyé (ex: 6 chiffres).',
  `type` ENUM('email','phone','reset_password','2fa') DEFAULT 'email' COMMENT 'Type de vérification.',
  `is_used` TINYINT(1) DEFAULT 0 COMMENT 'Statut du code : 0 = non utilisé, 1 = utilisé.',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Date de génération du code.',
  `expires_at` TIMESTAMP NOT NULL COMMENT 'Date et heure d’expiration du code (par défaut 10 minutes après création).',


  PRIMARY KEY (`id_code`),

  KEY `idx_id_utilisateur` (`id_utilisateur`),
  KEY `idx_code` (`code`),

  CONSTRAINT `fk_codes_utilisateurs`
    FOREIGN KEY (`id_utilisateur`)
    REFERENCES `utilisateurs` (`id_utilisateur`)
    ON DELETE CASCADE -- Supprime les codes si l’utilisateur est supprimé
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Table contenant les codes de vérification des utilisateurs.';
 ";

        $pdo->exec($sql);
        echo "Table verification_code créée avec succes.\n ";
    }
}

