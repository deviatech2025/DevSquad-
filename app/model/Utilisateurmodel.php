<?php
class Utilisateurmodel
{
    private $db;

    public function __construct() {
        $config = require 'app/Config/database/db.php';
        $dsn = "{$config['driver']}:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";
        try {
            $this->db = new PDO($dsn, $config['username'], $config['password']);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Error connecting to the database: " . $e->getMessage());
        }
    }

    // Inscription
    public function registerUser($firstname, $lastname, $email, $hashed_password,$date_actuel) {
        // Vérifier si l'e-mail existe déjà
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetchColumn() > 0) {
            return false; // L'e-mail existe déjà
        }
        // Insérer l'utilisateur dans la base de données
        $stmt = $this->db->prepare("INSERT INTO utilisateurs (firstname, lastname, email, password,date_derniere_connexion) VALUES (?, ?, ?, ?,?)");
        return $stmt->execute([$firstname, $lastname, $email, $hashed_password,$date_actuel]);
        
        
    }

    // Connexion
    public function getUserByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Informations utilisateur
    public function info_user($userId) {
        $stmt = $this->db->prepare("SELECT * FROM utilisateurs WHERE id_utilisateur = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    

    /**
 * Récupérer un utilisateur par email
 */
public function getByEmail(string $email): ?array {
    $sql = "SELECT * FROM utilisateurs WHERE email = :email LIMIT 1";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    return $user ?: null;
}

/**
 * Enregistrer un code de vérification
 */

public function saveVerificationCode($id_utilisateur, $code, $type) {
    $sql = "INSERT INTO verification_codes (id_utilisateur, type, code, expires_at) 
            VALUES (:id_utilisateur, :type, :code, DATE_ADD(NOW(), INTERVAL 10 MINUTE))";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':id_utilisateur' => $id_utilisateur,
        ':type' => $type,
        ':code' => $code,
    ]);
}



/**
 * Vérifier qu’un code est valide et non utilisé
 */
public function verifierCode(string $email, string $code): bool {
    $user = $this->getByEmail($email);
    if (!$user) return false;

    $sql = "SELECT id_code FROM verification_codes 
            WHERE id_utilisateur = :id_utilisateur 
              AND code = :code 
              AND is_used = 0 
              AND expires_at > NOW() 
            LIMIT 1";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':id_utilisateur' =>$user['id_utilisateur'],
        ':code' => $code
    ]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        // Marquer le code comme utilisé
        $sqlUpdate = "UPDATE verification_codes SET is_used = 1 WHERE id_code = :id_code";
        $stmtUpdate = $this->db->prepare($sqlUpdate);
        $stmtUpdate->execute([':id_code' => $row['id_code']]);
        return true;
    }

    return false;
}

/**
 * Récupérer l’ID d’un utilisateur par son email
 */
public function getIdByEmail(string $email): ?int {
    $user = $this->getByEmail($email);
    return $user['id_utilisateur'] ?? null;
}

/**
 * Supprimer les codes expirés (optionnel)
 */
public function cleanExpiredCodes(): void {
    $sql = "DELETE FROM verification_codes WHERE expires_at <= NOW()";
    $this->db->exec($sql);
}
public function updatePasswordByEmail(string $email, string $hashedPassword): bool {
    $sql = "UPDATE utilisateurs SET password = :password WHERE email = :email";
    $stmt = $this->db->prepare($sql);
    return $stmt->execute([
        ':password' => $hashedPassword,
        ':email' => $email
    ]);
}


}
