<?php

class UtilisateurTable
{
    public static function up(PDO $pdo)
    {
        $sql = "
          CREATE TABLE IF NOT EXISTS `utilisateurs` (
            `id_utilisateur` INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID unique auto-incrémenté de l''utilisateur (Clé primaire).',
            `firstName` VARCHAR(50) NOT NULL COMMENT 'Prénom de l''utilisateur.',
            `lastName` VARCHAR(50) NOT NULL COMMENT 'Nom de famille de l''utilisateur.',
            `email` VARCHAR(100) NOT NULL COMMENT 'Adresse e-mail unique, utilisée pour la connexion.',
            `password` VARCHAR(255) NOT NULL COMMENT 'Mot de passe haché avec un algorithme sécurisé (ex: bcrypt).',
            `date_creation` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Date et heure de la création du compte.',
            `date_derniere_connexion` TIMESTAMP NULL DEFAULT NULL COMMENT 'Date et heure de la dernière connexion réussie.',
            `is_verified` TINYINT(1) NOT NULL DEFAULT '0' COMMENT 'Indique si le compte a été vérifié ou non.',
            PRIMARY KEY (`id_utilisateur`),
            UNIQUE KEY `uk_email` (`email`)
          ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ";

        $pdo->exec($sql);
        echo "Table utilisateurs créée avec succes.\n ";
    }
}
