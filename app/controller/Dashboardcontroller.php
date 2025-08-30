<?php
session_start();
require_once __DIR__.'/../model/Analysesmodel.php';
require_once __DIR__.'/../model/Utilisateurmodel.php';
if(empty($_SESSION['user_id']))
{
    header('Location: /accueil');
    exit();
}
class Dashboardcontroller
{
    private $utilisateurmodel;
    private $analysesmodel;
    public $viewData = [];

    public function __construct()
    {
        $this->utilisateurmodel = new Utilisateurmodel();
        $this->analysesmodel = new Analysesmodel();
    }

    protected function view($viewName, $data = [])
    {
        $this->viewData = $data;
        return $viewName;
    }

    // Vérifie que l'utilisateur est connecté
    private function checkSession()
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: /login');
            exit();
        }
    }

    // Dashboard : affichage des analyses
    public function analyses()
    {
        $this->checkSession();

        $userId = $_SESSION['user_id'];
        $analyses = $this->analysesmodel->historique($userId);
        $derniere_analyse = $analyses[0] ?? null;

        $totalAnalyses = count($analyses);
        $analysesPositives = count(array_filter($analyses, fn($a) => $a['verdict'] === 'Sûr'));
        $analysesnegatives = count(array_filter($analyses, fn($b) => $b['verdict'] === 'Dangereux'));

        $user_info = $this->utilisateurmodel->info_user($userId);

        $data = [
            'user_info' => $user_info,
            'analyses' => $analyses,
            'derniere_analyse' => $derniere_analyse,
            'totalAnalyses' => $totalAnalyses,
            'analysesPositives' => $analysesPositives,
            'analysesnegatives' => $analysesnegatives
        ];

        return $this->view('dashboard', $data);
    }

    public function index()
    {
        $this->checkSession();
        return 'dashboard';
    }

    // Analyse d'une URL via Google Safe Browsing
   // Analyse d'une URL via Google Safe Browsing
public function analyze()
{
    $this->checkSession();
    header('Content-Type: application/json');

    $data = json_decode(file_get_contents('php://input'), true);
    $url = trim($data['url'] ?? '');
    $userId = $_SESSION['user_id'];

    // Vérif URL
    if (!$url || !filter_var($url, FILTER_VALIDATE_URL)) {
        echo json_encode([
            'success' => false,
            'verdict' => 'Inconnu',
            'message' => 'URL invalide ou non fournie.'
        ]);
        exit();
    }

    $apiKey = 'AIzaSyC4qhYDklJ2JZQTm5adaWk6r3-02LbsSYw';
    if (!$apiKey) {
        echo json_encode([
            'success' => false,
            'verdict' => 'Inconnu',
            'message' => 'Clé API Google Safe Browsing non configurée.'
        ]);
        exit();
    }

    $api_url = "https://safebrowsing.googleapis.com/v4/threatMatches:find?key=$apiKey";

    $postData = [
        'client' => [
            'clientId' => 'Dev_Squad',
            'clientVersion' => '1.0.0'
        ],
        'threatInfo' => [
            'threatTypes' => [
                'MALWARE', 'SOCIAL_ENGINEERING',
                'UNWANTED_SOFTWARE', 'POTENTIALLY_HARMFUL_APPLICATION',
                'THREAT_TYPE_UNSPECIFIED'
            ],
            'platformTypes' => ['ANY_PLATFORM'],
            'threatEntryTypes' => ['URL'],
            'threatEntries' => [['url' => $url]]
        ]
    ];

    $ch = curl_init($api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10); // évite blocage
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($response === false) {
        $verdict = 'Dangereux';
        $message = "Erreur cURL: {$curlError}";
    } elseif ($httpCode === 200) {
        $result = json_decode($response, true);
        if (!empty($result['matches'])) {
            $verdict = 'Dangereux';
            $threatType = $result['matches'][0]['threatType'] ?? 'Inconnu';
            $platformType = $result['matches'][0]['platformType'] ?? 'Inconnu';
            $message = "URL suspecte détectée. Type de menace : {$threatType}, Plateforme : {$platformType}.";
        } else {
            $verdict = 'Sûr';
            $message = "L'URL semble sûre.";
        }
    } else {
        $verdict = 'Inconnu';
        $message = "Erreur lors de la vérification. Code HTTP: {$httpCode}";
    }

    // Enregistrement uniquement si URL valide
    $this->analysesmodel->saveAnalyse($userId, $url, $verdict, $message);

    echo json_encode([
        'success' => true,
        'verdict' => $verdict,
        'message' => $message
    ]);
    exit();
}

    public function accueils(){
        return  $this->view('accueil');
        
    }

    // Suppression d'une analyse
    public function supprimer_analyse()
    {
        $this->checkSession(); // Vérifie que l'utilisateur est bien connecté
        header('Content-Type: application/json');

        // Récupère les données envoyées par JavaScript
        $data = json_decode(file_get_contents('php://input'), true);
        $analyseId = $data['id'] ?? null;
        echo json_encode(['success' => false, 'analyseId' => $analyseId]);

        // Récupère l'ID de l'utilisateur depuis la session
        $userId = $_SESSION['user_id'];

        // --- VALIDATION ET SÉCURITÉ ---
        // On vérifie que l'ID de l'analyse est un entier valide
        if (empty($analyseId) || !filter_var($analyseId, FILTER_VALIDATE_INT)) {
            echo json_encode(['success' => false, 'message' => 'ID d\'analyse invalide ou manquant.']);
            exit(); // On arrête l'exécution
        }

        // On appelle le modèle en passant l'ID de l'analyse ET l'ID de l'utilisateur
        // C'est le point de sécurité le plus important.
        $success = $this->analysesmodel->supprimer_analyse($analyseId, $userId);

        if ($success) {
            echo json_encode(['success' => true, 'message' => 'Analyse supprimée avec succès.']);
        } else {
            // Cette erreur peut se produire si l'analyse n'existe pas,
            // n'appartient pas à l'utilisateur, ou si une erreur DB survient.
            echo json_encode(['success' => false, 'message' => 'Impossible de supprimer cette analyse.']);
        }
        exit(); // On termine le script après avoir envoyé la réponse
    }
}
?>
