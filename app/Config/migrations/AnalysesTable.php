
<?php

class AnalysesTable
{
    public static function up(PDO $pdo)
    {
        $sql = "
            CREATE TABLE IF NOT EXISTS `analyses` (
            `id_analyse` INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID unique auto-incrémenté de l''analyse (Clé primaire).',
            `url_soumise` TEXT NOT NULL COMMENT 'URL complète soumise à l''analyse.',
            `verdict` ENUM('Sûr', 'Dangereux') NOT NULL COMMENT 'Résultat final de l''analyse (Sûr, Suspect, ou Dangereux).',
            `details_ia` TEXT NULL DEFAULT NULL COMMENT 'Explication détaillée du verdict, générée par l''IA.',
            `date_analyse` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Date et heure précises de l''analyse.',
            `id_utilisateur` INT UNSIGNED NOT NULL COMMENT 'Clé étrangère liant l''analyse à son utilisateur.',
            PRIMARY KEY (`id_analyse`),
            KEY `idx_id_utilisateur` (`id_utilisateur`),
            CONSTRAINT `fk_analyses_utilisateurs`
                FOREIGN KEY (`id_utilisateur`)
                REFERENCES `utilisateurs` (`id_utilisateur`)
                ON DELETE CASCADE
                ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ";

        $pdo->exec($sql);
        echo "Table analyses créée avec succes.\n ";
    }
}
