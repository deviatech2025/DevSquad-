<?php
session_start();
require_once __DIR__ . '/../model/Analysesmodel.php';
require_once __DIR__ . '/../model/Utilisateurmodel.php';
require_once __DIR__ . '/../lib/Send_mail.php';

class Userscontroller
{
    private $utilisateurmodel;
    private $analysesmodel;
    private $mailer;
    public $viewData = [];

    public function __construct()
    {
        $this->utilisateurmodel = new Utilisateurmodel();
        $this->analysesmodel = new Analysesmodel();
        $this->mailer = new Send_mail();
    }

    protected function view($viewName, $data = [])
    {
        $this->viewData = $data;
        return $viewName;
    }

    // Affichage des analyses pour l'utilisateur
    public function analyses()
    {
        $userId = $_SESSION['user_id'] ?? '';
        // temporaire
        $analyses = $this->analysesmodel->historique($userId);
        $user_info = $this->utilisateurmodel->info_user($userId);
        return $this->view("analyses", compact(["analyses", "user_info"]));
    }

    // Inscription d'un nouvel utilisateur
    public function register()
    {
        $firstname = $_POST['firstname'] ?? '';
        $lastname  = $_POST['lastname'] ?? '';
        $email     = $_POST['email'] ?? '';
        $password  = $_POST['password'] ?? '';

        // Vérification des champs
        if (!$firstname || !$lastname || !$email || !$password) {
            $messages = "Veuillez remplir tous les champs.";
            return $this->view('accueil', ['message' => $messages]);
        }

        // Hash du mot de passe
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        date_default_timezone_set('Africa/Douala');
        $date_expiration = date('Y-m-d H:i:s');




        // Enregistrement de l'utilisateur
        $user = $this->utilisateurmodel->registerUser($firstname, $lastname, $email, $hashed_password, $date_expiration);

        if (!$user) {
            $messages = "Une erreur s'est produite lors de l'enregistrement.";
            return header("Location: /accueil?message=" . urlencode($messages));
        }

        // Générer un code de vérification
        $code   = random_int(100000, 999999);

        $expiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));

        // Récupérer l'utilisateur enregistré
        $utilisateur = $this->utilisateurmodel->getUserByEmail($email);

        // Sauvegarder le code de vérification
        $this->utilisateurmodel->saveVerificationCode($utilisateur['id_utilisateur'], $code, $expiry);

        // Envoyer le mail
        $subject = "Votre code de verification";
        $body = '
<div style="font-family: Arial, sans-serif; max-width: 480px; margin: auto; padding:20px; background:#f9f9f9; border-radius:10px; border:1px solid #ddd;">
    <h2 style="color:#2c3e50; text-align:center;">🔐 Vérification de sécurité</h2>
    <p style="font-size:16px; color:#333;">
        Bonjour <b>' . htmlspecialchars($firstname) . '</b>,
    </p>
    <p style="font-size:16px; color:#333;">
        Votre code de vérification est :
    </p>
    <div style="text-align:center; margin:20px 0;">
        <span style="display:inline-block; font-size:24px; font-weight:bold; color:#ffffff; background:#3498db; padding:12px 24px; border-radius:8px; letter-spacing:3px;">
            ' . htmlspecialchars($code) . '
        </span>
    </div>
    <p style="font-size:14px; color:#555; text-align:center;">
        ⏳ Ce code est valable <b>10 minutes</b>.
    </p>
</div>';

        $this->mailer->Sendmail($email, $subject, $body);

        // Stocker l'email dans la session pour la page de vérification
        $_SESSION['email_verification'] = $email;

        // Redirection vers la page de vérification
        header("Location: /verification?email=" . urlencode($email));
        exit();
    }

    // Connexion
    public function login()
    {
        header('Content-Type: application/json');

        $data = json_decode(file_get_contents('php://input'), true);
        $password = $data['password'] ?? '';

        $email = $data['email'] ?? '';
        if (!$email || !$password) {
            echo json_encode(['success' => false, 'message' => 'Veuillez remplir tous les champs.']);
            return;
            exit();
        }

        $user = $this->utilisateurmodel->getUserByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id_utilisateur'];
            $_SESSION['user_name'] = $user['lastName'];
            echo json_encode(['success' => true, 'message' => 'Connexion réussie.', 'redirect' => '/']);
            exit();
        } else {

            echo json_encode(['success' => false, 'message' => 'Email ou mot de passe incorrect.']);
            // return;
            exit();
        }
    }

    // Déconnexion
    public function logout()
    {
        session_destroy();
        header("Location: /login");
        exit();
    }
    public function verification()
    {
        return $this->view("verification");
    }


    public function verifyCode()
    {
        header('Content-Type: application/json');

        $data = json_decode(file_get_contents('php://input'), true);
        $code = $data['code'] ?? '';

        $email = $data['email'] ?? '';


        if (!$code || !$email) {
            echo json_encode(['success' => false, 'message' => 'Aucun code fourni']);
            return;
        }

        if ($this->utilisateurmodel->verifierCode($email, $code)) {
            $userId = $this->utilisateurmodel->getIdByEmail($email);
            $_SESSION['user_id'] = $userId;
            $_SESSION['user_email'] = $email;
            // unset($_SESSION['email_verification']);
            echo json_encode(['success' => true, 'message' => 'Code correct']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Code incorrect ou expiré', 'email' => $email, 'code' => $code]);
        }
        exit();
    }

    public function resendCode()
    {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);
        $email = $data['email'] ?? null;

        if (!$email) {
            echo json_encode(['success' => false, 'message' => 'Aucun email trouvé en session']);
            return;
        }

        // Vérifier si l'utilisateur existe
        $user = $this->utilisateurmodel->getByEmail($email);
        if (!$user) {
            echo json_encode(['success' => false, 'message' => 'Utilisateur introuvable']);
            return;
        }

        // Générer un nouveau code
        $code   = random_int(100000, 999999);

        $type = 'email';
        // Sauvegarder le code
        $this->utilisateurmodel->saveVerificationCode($user['id_utilisateur'], $code, $type);

        // Envoyer le mail
        $subject = "Nouveau code de vérification";

        $prenom = htmlspecialchars($user['firstName']);
        $codeVerif = htmlspecialchars($code);

        $body = "
            <!DOCTYPE html>
            <html lang='fr'>
            <head>
            <meta charset='UTF-8'>
            </head>
            <body style='font-family: Arial, sans-serif; background-color:#f9fafb; padding:20px; color:#111827;'>
            <div style='max-width:500px; margin:auto; background:#ffffff; padding:25px; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.08);'>
                <p style='font-size:16px; margin-bottom:12px;'>Bonjour <b>$prenom</b>, 👋</p>
                <p style='font-size:15px; margin-bottom:18px;'>Voici votre nouveau code :</p>
                
                <p style='font-size:22px; font-weight:bold; letter-spacing:3px; color:#10b981; background:#ecfdf5; padding:12px 20px; border-radius:6px; text-align:center;'>
                $codeVerif
                </p>
                
                <p style='font-size:14px; color:#4b5563; margin-top:20px;'>⏳ Valable <b>10 minutes</b>.</p>
            </div>
            </body>
            </html>
            ";

        $this->mailer->Sendmail($email, $subject, $body);

        echo json_encode(['success' => true, 'message' => 'Un nouveau code a été envoyé par email']);
        exit();
    }
    public function forgotPassword()
    {
        return $this->view("forgotpassword");
    }

    public function sendResetCode()
    {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);
        $email = $data['email'] ?? null;

        if (!$email) {
            echo json_encode(['success' => false, 'message' => 'Veuillez entrer votre adresse email.']);
            return;
        }

        $user = $this->utilisateurmodel->getUserByEmail($email);
        if (!$user) {
            echo json_encode(['success' => false, 'message' => 'Aucun compte trouvé avec cette adresse email.']);
            exit();
        }

        $code = random_int(100000, 999999);


        $this->utilisateurmodel->saveVerificationCode($user['id_utilisateur'], $code, 'reset_password');

        $subject = "Réinitialisation de votre mot de passe";
        $body = "Bonjour {$user['firstName']},<br>Votre code de réinitialisation de mot de passe est : <b>$code</b><br>Valable 10 minutes.";
        $this->mailer->Sendmail($email, $subject, $body);

        $_SESSION['reset_email'] = $email;
        echo json_encode(['success' => true, 'message' => 'Un code de réinitialisation a été envoyé à votre adresse email.']);
        exit();
    }

    public function verifyResetCode()
    {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);
        $code = $data['code'] ?? '';
        $email = $_SESSION['reset_email'] ?? null;

        if (!$email) {
            echo json_encode(['success' => false, 'message' => 'Email de réinitialisation non trouvé en session.']);
            return;
        }

        if (!$code) {
            echo json_encode(['success' => false, 'message' => 'Veuillez entrer le code de vérification.']);
            return;
        }

        if ($this->utilisateurmodel->verifierCode($email, $code, 'reset_password')) {
            echo json_encode(['success' => true, 'message' => 'Code correct.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Code incorrect ou expiré.']);
        }
        exit();
    }

    public function resetPassword()
    {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);
        $newPassword = $data['newPassword'] ?? '';
        $email = $_SESSION['reset_email'] ?? 'nelsonsiebi237@gmail.com';

        if (!$email) {
            echo json_encode(['success' => false, 'message' => 'Email de réinitialisation non trouvé en session.']);
            return;
        }

        if (!$newPassword) {
            echo json_encode(['success' => false, 'message' => 'Veuillez entrer un nouveau mot de passe.', 'email' => $email]);
            exit();
        }

        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        if ($this->utilisateurmodel->updatePasswordByEmail($email, $hashedPassword)) {
            unset($_SESSION['reset_email']);
            echo json_encode(['success' => true, 'message' => 'Votre mot de passe a été réinitialisé avec succès.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de la réinitialisation du mot de passe.']);
        }
        exit();
    }
    public function resetPasswordPage()
    {
        return $this->view('resetpassword');
    }
}
