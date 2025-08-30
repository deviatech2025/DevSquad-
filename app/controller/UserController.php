<?php
/**
 * Contrôleur pour la gestion des utilisateurs
 * Gère la logique métier des opérations utilisateur
 */
class UserController {
    private $userModel;

    /**
     * Constructeur - Initialise le modèle utilisateur
     * @param PDO $database Instance de connexion PDO
     */
    public function __construct($database) {
        // Crée une instance du modèle UserModel
        $this->userModel = new UserModel($database);
    }

    /**
     * Traite l'inscription d'un nouvel utilisateur
     * Vérifie les données et crée le compte utilisateur
     */
    public function register() {
        // Vérifie que la requête est de type POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405); // Méthode non autorisée
            echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
            return;
        }

        // Récupère les données JSON envoyées par le client
        $input = json_decode(file_get_contents('php://input'), true);
        
        // Vérifie si les données JSON sont valides
        if (!$input) {
            http_response_code(400); // Mauvaise requête
            echo json_encode(['success' => false, 'message' => 'Données invalides']);
            return;
        }

        // Valide les données d'inscription
        $errors = $this->validateRegistrationData($input);
        
        // Si des erreurs sont trouvées, les retourner
        if (!empty($errors)) {
            http_response_code(400); // Mauvaise requête
            echo json_encode(['success' => false, 'message' => $errors[0]]);
            return;
        }

        // Vérifie si l'email existe déjà
        if ($this->userModel->emailExists($input['email'])) {
            http_response_code(409); // Conflit
            echo json_encode(['success' => false, 'message' => 'Cette adresse email est déjà utilisée']);
            return;
        }

        // Hache le mot de passe avec l'algorithme par défaut (bcrypt)
        $passwordHash = password_hash($input['password'], PASSWORD_DEFAULT);

        // Tente de créer l'utilisateur
        try {
            $success = $this->userModel->createUser(
                $input['firstName'], 
                $input['lastName'], 
                $input['email'], 
                $passwordHash
            );

            if ($success) {
                // Succès - compte créé
                http_response_code(201); // Créé
                echo json_encode(['success' => true, 'message' => 'Inscription réussie']);
            } else {
                // Erreur lors de la création
                http_response_code(500); // Erreur serveur
                echo json_encode(['success' => false, 'message' => 'Erreur lors de la création du compte']);
            }
        } catch (Exception $e) {
            // Exception capturée
            http_response_code(500); // Erreur serveur
            echo json_encode(['success' => false, 'message' => 'Erreur serveur: ' . $e->getMessage()]);
        }
    }

    /**
     * Traite la connexion d'un utilisateur
     * Vérifie les identifiants et crée une session
     */
    public function login() {
        // Vérifie que la requête est de type POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405); // Méthode non autorisée
            echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
            return;
        }

        // Récupère les données JSON envoyées par le client
        $input = json_decode(file_get_contents('php://input'), true);
        
        // Vérifie si les données JSON sont valides
        if (!$input) {
            http_response_code(400); // Mauvaise requête
            echo json_encode(['success' => false, 'message' => 'Données invalides']);
            return;
        }

        // Valide les données de connexion
        $errors = $this->validateLoginData($input);
        
        // Si des erreurs sont trouvées, les retourner
        if (!empty($errors)) {
            http_response_code(400); // Mauvaise requête
            echo json_encode(['success' => false, 'message' => $errors[0]]);
            return;
        }

        // Récupère l'utilisateur par email
        $user = $this->userModel->getUserByEmail($input['email']);
        
        // Vérifie le mot de passe
        if ($user && password_verify($input['password'], $user['password'])) {
            // Mot de passe correct - connexion réussie
            
            // Met à jour la date de dernière connexion
            $this->userModel->updateLastLogin($user['id_utilisateur']);
            
            // Démarre la session PHP
            session_start();
            
            // Stocke les informations utilisateur dans la session
            $_SESSION['user_id'] = $user['id_utilisateur'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['firstName'] . ' ' . $user['lastName'];
            
            // Réponse de succès
            http_response_code(200); // OK
            echo json_encode([
                'success' => true, 
                'message' => 'Connexion réussie',
                'user' => [
                    'id' => $user['id_utilisateur'],
                    'email' => $user['email'],
                    'name' => $user['firstName'] . ' ' . $user['lastName']
                ]
            ]);
        } else {
            // Identifiants incorrects
            http_response_code(401); // Non autorisé
            echo json_encode(['success' => false, 'message' => 'Email ou mot de passe incorrect']);
        }
    }

    /**
     * Déconnecte l'utilisateur en détruisant la session
     */
    public function logout() {
        // Démarre la session
        session_start();
        
        // Détruit toutes les données de session
        session_destroy();
        
        // Réponse de succès
        echo json_encode(['success' => true, 'message' => 'Déconnexion réussie']);
    }

    /**
     * Valide les données d'inscription
     * @param array $data Données à valider
     * @return array Liste des erreurs de validation
     */
    private function validateRegistrationData($data) {
        $errors = [];
        
        // Validation du prénom
        if (empty($data['firstName']) || strlen($data['firstName']) < 2) {
            $errors[] = 'Le prénom doit contenir au moins 2 caractères';
        }
        
        // Validation du nom
        if (empty($data['lastName']) || strlen($data['lastName']) < 2) {
            $errors[] = 'Le nom doit contenir au moins 2 caractères';
        }
        
        // Validation de l'email
        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Veuillez entrer une adresse email valide';
        }
        
        // Validation du mot de passe
        if (empty($data['password']) || strlen($data['password']) < 8) {
            $errors[] = 'Le mot de passe doit contenir au moins 8 caractères';
        } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/', $data['password'])) {
            $errors[] = 'Le mot de passe doit contenir au moins une majuscule, une minuscule, un chiffre et un caractère spécial';
        }
        
        return $errors;
    }

    /**
     * Valide les données de connexion
     * @param array $data Données à valider
     * @return array Liste des erreurs de validation
     */
    private function validateLoginData($data) {
        $errors = [];
        
        // Validation de l'email
        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Veuillez entrer une adresse email valide';
        }
        
        // Validation du mot de passe
        if (empty($data['password'])) {
            $errors[] = 'Le mot de passe est requis';
        }
        
        return $errors;
    }
}
?>