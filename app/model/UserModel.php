<?php
/**
 * Modèle pour la gestion des utilisateurs
 * Gère toutes les opérations de base de données liées aux utilisateurs
 */
class UserModel {
    private $db;

    /**
     * Constructeur - Initialise la connexion à la base de données
     * @param PDO $database Instance de connexion PDO
     */
    public function __construct($database) {
        $this->db = $database;
    }

    /**
     * Crée un nouvel utilisateur dans la base de données
     * @param string $firstName Prénom de l'utilisateur
     * @param string $lastName Nom de famille de l'utilisateur
     * @param string $email Email de l'utilisateur
     * @param string $passwordHash Mot de passe haché
     * @return bool True si réussite, false si échec
     */
    public function createUser($firstName, $lastName, $email, $passwordHash) {
        // Préparation de la requête SQL
        $query = "INSERT INTO utilisateurs (firstName, lastName, email, password) 
                  VALUES (:firstName, :lastName, :email, :password)";
        
        // Préparation et exécution de la requête
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':firstName', $firstName);
        $stmt->bindParam(':lastName', $lastName);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $passwordHash);
        
        // Exécution et retour du résultat
        return $stmt->execute();
    }

    /**
     * Récupère un utilisateur par son email
     * @param string $email Email de l'utilisateur
     * @return array|false Données de l'utilisateur ou false si non trouvé
     */
    public function getUserByEmail($email) {
        // Préparation de la requête SQL
        $query = "SELECT * FROM utilisateurs WHERE email = :email";
        
        // Préparation et exécution de la requête
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        // Retourne les données sous forme de tableau associatif
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère un utilisateur par son ID
     * @param int $id ID de l'utilisateur
     * @return array|false Données de l'utilisateur ou false si non trouvé
     */
    public function getUserById($id) {
        // Préparation de la requête SQL
        $query = "SELECT * FROM utilisateurs WHERE id_utilisateur = :id";
        
        // Préparation et exécution de la requête
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        // Retourne les données sous forme de tableau associatif
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Met à jour la date de dernière connexion
     * @param int $userId ID de l'utilisateur
     * @return bool True si réussite, false si échec
     */
    public function updateLastLogin($userId) {
        // Préparation de la requête SQL
        $query = "UPDATE utilisateurs 
                  SET date_derniere_connexion = CURRENT_TIMESTAMP 
                  WHERE id_utilisateur = :id";
        
        // Préparation et exécution de la requête
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $userId);
        
        // Exécution et retour du résultat
        return $stmt->execute();
    }

    /**
     * Vérifie si un email existe déjà dans la base de données
     * @param string $email Email à vérifier
     * @return bool True si l'email existe, false sinon
     */
    public function emailExists($email) {
        // Préparation de la requête SQL
        $query = "SELECT COUNT(*) FROM utilisateurs WHERE email = :email";
        
        // Préparation et exécution de la requête
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        // Retourne true si au moins un résultat est trouvé
        return $stmt->fetchColumn() > 0;
    }
}
?>