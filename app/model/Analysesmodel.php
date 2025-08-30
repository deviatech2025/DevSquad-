<?php

class Analysesmodel {
    private $db;

    public function __construct() {
        $config = require 'app/Config/database/db.php';
        $dsn = "{$config['driver']}:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";
        try {
            $this->db = new PDO($dsn, $config['username'], $config['password']);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Erreur de connexion à la base de données : " . $e->getMessage());
        }
    }

    // Historique des 5 dernières analyses pour un utilisateur
    public function historique(int $userId): array {
        $query = "SELECT * FROM analyses WHERE id_utilisateur = :userId ORDER BY date_analyse DESC LIMIT 5";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Sauvegarde d'une analyse
    public function saveAnalyse(int $userId, string $url, string $verdict, string $detailsIA): bool {
        $query = "INSERT INTO analyses (id_utilisateur, url_soumise, verdict, details_ia, date_analyse) 
                  VALUES (:userId, :url, :verdict, :detailsIA, NOW())";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':url', $url, PDO::PARAM_STR);
        $stmt->bindParam(':verdict', $verdict, PDO::PARAM_STR);
        $stmt->bindParam(':detailsIA', $detailsIA, PDO::PARAM_STR);
        return $stmt->execute();
    }

    // Récupérer une analyse par son ID
    public function getAnalysisById(int $analysisId): ?array {
        $query = "SELECT * FROM analyses WHERE id_analyse = :analysisId";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':analysisId', $analysisId, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    // Supprimer une analyse
    /**
     * Supprime une analyse spécifique APPARTENANT à un utilisateur donné.
     *
     * @param int $analysisId L'ID de l'analyse à supprimer.
     * @param int $userId L'ID de l'utilisateur qui effectue la demande.
     * @return bool True si la suppression a réussi, false sinon.
     */
    public function supprimer_analyse(int $analysisId, int $userId): bool
    {
        // La requête SQL DOIT inclure les deux conditions pour être sécurisée
        $query = "DELETE FROM analyses 
              WHERE id_analyse = :analysisId AND id_utilisateur = :userId";

        $stmt = $this->db->prepare($query);

        $stmt->bindParam(':analysisId', $analysisId, PDO::PARAM_INT);
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);

        $stmt->execute();

        // C'est plus fiable de vérifier si une ligne a bien été supprimée.
        // rowCount() renverra 1 si la suppression a eu lieu, 0 sinon.
        return $stmt->rowCount() > 0;
    }

    // Toutes les analyses d'un utilisateur (limité à 5)
    public function all(int $userId): array {
        $query = "SELECT * FROM analyses WHERE id_utilisateur = :userId ORDER BY date_analyse DESC LIMIT 5";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
