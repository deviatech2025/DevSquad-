<?php
/**
 * =================================================================================
 * API Endpoint: /api/analyze.php
 * Description : Reçoit une URL, l'analyse en utilisant l'API Google Safe Browsing
 * et retourne un verdict sécurisé au format JSON.
 * Auteur      : Hugues Junior
 * Version     : 2.0 (Intégration Google Safe Browsing API)
 * =================================================================================
 */

// -----------------------------------------------------------------------------
// -- 1. CONFIGURATION ET SÉCURITÉ
// -----------------------------------------------------------------------------

// Indique au client que la réponse sera au format JSON. C'est indispensable.
header('Content-Type: application/json; charset=utf-8');

//
// Ne JAMAIS écrire la clé directement dans le code d'un projet public.
// Idéalement, utilisez des variables d'environnement pour la stocker.
//
define('GOOGLE_API_KEY', 'AIzaSyC4qhYDklJ2JZQTm5adaWk6r3-02LbsSYw');

// Vérifiez si la clé API a bien été remplacée.
if (GOOGLE_API_KEY === 'AIzaSyC4qhYDklJ2JZQTm5adaWk6r3-02LbsSYw') {
    http_response_code(500); // Erreur serveur
    echo json_encode(['error' => 'La clé API Google Safe Browsing n\'a pas été configurée dans le script PHP.']);
    exit;
}

// On s'assure que la requête est bien de type POST pour des raisons de sécurité.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Méthode non autorisée. Seules les requêtes POST sont acceptées.']);
    exit;
}

// -----------------------------------------------------------------------------
// -- 2. RÉCUPÉRATION ET VALIDATION DES DONNÉES D'ENTRÉE
// -----------------------------------------------------------------------------

// On récupère le corps de la requête POST (qui est en JSON).
$json_input = file_get_contents('php://input');
$data = json_decode($json_input, true);

// On vérifie que le JSON est valide et que la clé 'url' est présente.
if (json_last_error() !== JSON_ERROR_NONE || !isset($data['url'])) {
    http_response_code(400); // Bad Request
    echo json_encode(['error' => 'Données JSON invalides ou URL manquante.']);
    exit;
}

// On nettoie et on valide l'URL.
$url_to_analyze = trim($data['url']);
if (!filter_var($url_to_analyze, FILTER_VALIDATE_URL)) {
    http_response_code(400);
    echo json_encode(['error' => 'Le format de l\'URL fournie est invalide.']);
    exit;
}

// -----------------------------------------------------------------------------
// -- 3. APPEL À L'API GOOGLE SAFE BROWSING
// -----------------------------------------------------------------------------

/**
 * Interroge l'API Google Safe Browsing pour vérifier si une URL est dangereuse.
 *
 * @param string $url L'URL à vérifier.
 * @param string $apiKey La clé API pour le service Google.
 * @return string Le verdict ('safe' ou 'dangerous').
 * @throws Exception En cas d'erreur de communication avec l'API.
 */
function callGoogleSafeBrowsingAPI(string $url, string $apiKey): string
{
    // L'URL de l'endpoint de l'API Google Safe Browsing v4.
    $api_url = 'https://safebrowsing.googleapis.com/v4/threatMatches:find?key=' . $apiKey;

    // Le corps de la requête (payload) doit être au format JSON, comme spécifié par la documentation de Google.
    $payload = [
        'client' => [
            'clientId'      => 'Dev-Squad', // Nom de votre application
            'clientVersion' => '1.0.0'
        ],
        'threatInfo' => [
            // On demande à Google de vérifier plusieurs types de menaces.
            'threatTypes'      => ['MALWARE', 'SOCIAL_ENGINEERING', 'UNWANTED_SOFTWARE', 'POTENTIALLY_HARMFUL_APPLICATION'],
            // Sur toutes les plateformes.
            'platformTypes'    => ['ANY_PLATFORM'],
            // Pour le type d'entrée "URL".
            'threatEntryTypes' => ['URL'],
            // La liste des URLs à vérifier (ici, une seule).
            'threatEntries' => [
                ['url' => $url]
            ]
        ]
    ];

    // On utilise cURL, la méthode standard en PHP pour faire des requêtes HTTP.
    $ch = curl_init();

    // Configuration des options de cURL.
    curl_setopt($ch, CURLOPT_URL, $api_url); // Définir l'URL de l'API
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Retourner la réponse comme une chaîne de caractères
    curl_setopt($ch, CURLOPT_POST, true); // Spécifier que c'est une requête POST
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload)); // Envoyer le corps de la requête en JSON
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']); // Préciser le type de contenu
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10); // Temps maximum pour la connexion (10 secondes)
    curl_setopt($ch, CURLOPT_TIMEOUT, 20); // Temps maximum total pour la requête (20 secondes)

    // Exécution de la requête.
    $response_body = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE); // Récupérer le code de statut HTTP
    $curl_error = curl_error($ch); // Récupérer les erreurs cURL

    // Fermeture de la session cURL.
    curl_close($ch);

    // Gestion des erreurs de communication (ex: pas de réseau, timeout).
    if ($curl_error) {
        throw new Exception("Erreur de communication avec l'API Google : " . $curl_error);
    }

    // Gestion des erreurs de l'API Google (ex: clé API invalide, mauvaise requête).
    if ($http_code !== 200) {
        throw new Exception("L'API Google a retourné une erreur (Code: $http_code). Réponse : $response_body");
    }

    // Interprétation de la réponse de Google.
    $response_data = json_decode($response_body, true);

    // Si la réponse contient la clé "matches", cela signifie que Google a trouvé une ou plusieurs menaces.
    if (isset($response_data['matches']) && !empty($response_data['matches'])) {
        return 'dangerous';
    }

    // Si la réponse est vide (un objet JSON `{}`), cela signifie qu'aucune menace n'a été trouvée.
    return 'safe';
}

// -----------------------------------------------------------------------------
// -- 4. EXÉCUTION DE L'ANALYSE ET ENVOI DE LA RÉPONSE
// -----------------------------------------------------------------------------

try {
    // On appelle notre fonction pour obtenir le verdict.
    $verdict = callGoogleSafeBrowsingAPI($url_to_analyze, GOOGLE_API_KEY);

    // On prépare la réponse finale.
    $response = [
        'verdict' => $verdict,
        'analyzed_url' => $url_to_analyze,
        'timestamp' => time()
    ];

    // On envoie une réponse 200 "OK".
    http_response_code(200);
    echo json_encode($response);

} catch (Exception $e) {
    // Si une erreur survient pendant l'appel à l'API (timeout, clé invalide, etc.),
    // on la "capture" ici et on envoie une réponse d'erreur générique au client.
    // Il est important de logger l'erreur réelle pour le débogage côté serveur.
    // error_log($e->getMessage()); // Ligne à activer sur un serveur de production.

    http_response_code(503); // Service Unavailable
    echo json_encode([
        'error' => 'Le service d\'analyse est temporairement indisponible. Veuillez réessayer plus tard.',
        // 'debug_info' => $e->getMessage() // Ne pas envoyer en production !
    ]);
}

exit;
?>
