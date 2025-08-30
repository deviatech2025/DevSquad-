<?php
// Active le rapport d'erreurs pour le débogage
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Inclut les fichiers nécessaires
require_once '../Config/database/db.php'; // Configuration de la base de données
require_once '../model/UserModel.php'; // Modèle utilisateur
require_once '../controller/UserController.php'; // Contrôleur utilisateur

// Définit le type de contenu de la réponse comme JSON
header('Content-Type: application/json');

try {
    // Charge la configuration de la base de données
    $config = require '../Config/database/db.php';

    // Crée la chaîne DSN pour PDO
    $dsn = "{$config['driver']}:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";
    
    // Crée la connexion PDO
    $pdo = new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
    
    // Crée une instance du contrôleur utilisateur
    $userController = new UserController($pdo);
    
    // Appelle la méthode d'inscription
    $userController->register();
} catch (Exception $e) {
    // Gestion des erreurs
    http_response_code(500); // Erreur serveur
    echo json_encode(['success' => false, 'message' => 'Erreur serveur: ' . $e->getMessage()]);
}
?>