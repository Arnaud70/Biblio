<?php
/**
 * ============================================
 * Configuration Application Bibliothèque
 * ============================================
 * 
 * Fichier de configuration centrale
 * Contient les paramètres de connexion BD et constantes globales
 */

// ============================================
// Mode et Débogage
// ============================================

// Mode développement - DOIT être défini en premier
define('ENVIRONMENT', 'development'); // 'development' ou 'production'

error_reporting(E_ALL);
ini_set('display_errors', ENVIRONMENT === 'development' ? 1 : 0);

// ============================================
// Paramètres de Connexion à la Base de Données
// ============================================

// Constantes de debug
define('DEBUG_MODE', ENVIRONMENT === 'development');

// Connexion MySQL - PDO
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // WAMP par défaut
define('DB_NAME', 'library_db');
define('DB_PORT', 3306);
define('DB_CHARSET', 'utf8mb4');

// Constantes d'Application
define('APP_NAME', 'Biblio Manager');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/biblio');
define('BASE_URL', '/biblio');
define('APP_TITLE', 'Gestion de Bibliothèque en Ligne');

// ============================================
// Chemins des Répertoires
// ============================================

define('ROOT_PATH', __DIR__);
define('APP_PATH', ROOT_PATH . '/app');
define('CONTROLLERS_PATH', APP_PATH . '/controllers');
define('MODELS_PATH', APP_PATH . '/models');
define('VIEWS_PATH', APP_PATH . '/views');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('UPLOADS_PATH', PUBLIC_PATH . '/uploads');
define('LOGS_PATH', ROOT_PATH . '/logs');

// ============================================
// Configuration de Session
// ============================================

define('SESSION_NAME', 'BIBLIO_SESSION');
define('SESSION_TIMEOUT', 3600); // 1 heure
define('COOKIE_LIFETIME', 3600 * 24 * 7); // 1 semaine

// ============================================
// Configuration de Sécurité
// ============================================

define('HASH_ALGO', 'bcrypt');
define('BCRYPT_COST', 10);
define('SALT', 'your-secure-salt-here-change-in-production');

// CSRF Token
define('CSRF_TOKEN_NAME', '_csrf_token');
define('CSRF_TOKEN_LIFETIME', 3600);

// ============================================
// Rôles et Permissions
// ============================================

define('ROLE_ADMIN', 'admin');
define('ROLE_USER', 'user');

// Statuts Utilisateur
define('USER_STATUS_ACTIVE', 'active');
define('USER_STATUS_SUSPENDED', 'suspended');
define('USER_STATUS_DELETED', 'deleted');

// Statuts Livre
define('BOOK_STATUS_AVAILABLE', 'available');
define('BOOK_STATUS_UNAVAILABLE', 'unavailable');
define('BOOK_STATUS_ARCHIVED', 'archived');

// ============================================
// Configuration Email (optionnel)
// ============================================

define('MAIL_HOST', 'smtp.example.com');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'noreply@library.local');
define('MAIL_PASSWORD', 'password');
define('MAIL_FROM_NAME', 'Biblio Manager');

// ============================================
// Configuration Fichiers Upload
// ============================================

define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5 MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp']);
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'webp']);
// Documents (PDF) upload settings
define('ALLOWED_DOC_TYPES', ['application/pdf']);
define('MAX_DOC_UPLOAD_SIZE', 10 * 1024 * 1024); // 10 MB

// ============================================
// Autoloader pour Controllers et Models
// ============================================

spl_autoload_register(function ($class) {
    $paths = [CONTROLLERS_PATH . '/', MODELS_PATH . '/'];
    foreach ($paths as $p) {
        $file = $p . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// ============================================
// Démarrage de la Session
// ============================================

if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => COOKIE_LIFETIME,
        'path' => '/',
        'domain' => $_SERVER['HTTP_HOST'] ?? 'localhost',
        'secure' => false, // Mettre à true en HTTPS
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
    
    // Vérifier l'expiration de la session
    if (isset($_SESSION['last_activity'])) {
        if (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT) {
            session_destroy();
            unset($_SESSION);
            header('Location: ' . APP_URL . '/index.php?page=login&message=session_expired');
            exit();
        }
    }
    $_SESSION['last_activity'] = time();
}

// ============================================
// Fonction Utilitaire: Connexion BD
// ============================================

function getDatabase() {
    static $pdo = null;
    
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            
            $options = [
                PDO::ATTR_ERRMODE => DEBUG_MODE ? PDO::ERRMODE_EXCEPTION : PDO::ERRMODE_SILENT,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_PERSISTENT => false,
            ];
            
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
            
            // Test de connexion
            $pdo->query("SELECT 1");
            
        } catch (PDOException $e) {
            die("Erreur de connexion à la base de données: " . $e->getMessage());
        }
    }
    
    return $pdo;
}

// ============================================
// Fonctions Globales Utiles
// ============================================

/**
 * Générer un CSRF Token
 */
function generateCSRFToken() {
    if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
        $_SESSION['csrf_token_time'] = time();
    }
    
    // Vérifier l'expiration et régénérer si nécessaire
    if (isset($_SESSION['csrf_token_time'])) {
        $age = time() - $_SESSION['csrf_token_time'];
        if ($age > CSRF_TOKEN_LIFETIME) {
            // Token expiré, régénérer
            $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
            $_SESSION['csrf_token_time'] = time();
        }
    }
    
    return $_SESSION[CSRF_TOKEN_NAME];
}

/**
 * Vérifier le CSRF Token
 */
function verifyCSRFToken($token) {
    // Vérifier que le token existe dans la session
    if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
        return false;
    }
    
    // Vérifier que le token est fourni
    if (empty($token)) {
        return false;
    }
    
    // Vérifier que le temps de création du token existe
    if (!isset($_SESSION['csrf_token_time'])) {
        return false;
    }
    
    // Vérifier l'expiration du token
    $tokenAge = time() - $_SESSION['csrf_token_time'];
    if ($tokenAge > CSRF_TOKEN_LIFETIME) {
        return false;
    }
    
    // Vérifier l'égalité du token (compare-timing safe)
    return hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

function ensure_csrf()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST[CSRF_TOKEN_NAME] ?? '';
        
        if (empty($token)) {
            $_SESSION['message'] = 'Token CSRF manquant. Veuillez essayer de nouveau.';
            $_SESSION['message_type'] = 'danger';
            redirectWithMessage($_SERVER['HTTP_REFERER'] ?? APP_URL . '/index.php', 
                'Token CSRF manquant', 'danger');
        }
        
        if (!verifyCSRFToken($token)) {
            $_SESSION['message'] = 'Token CSRF invalide ou expiré. Veuillez essayer de nouveau.';
            $_SESSION['message_type'] = 'danger';
            redirectWithMessage($_SERVER['HTTP_REFERER'] ?? APP_URL . '/index.php', 
                'Token CSRF invalide', 'danger');
        }
    }
}

/**
 * Vérifier si l'utilisateur est connecté
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Vérifier si l'utilisateur est admin
 */
function isAdmin() {
    return isLoggedIn() && $_SESSION['role'] === ROLE_ADMIN;
}

/**
 * Rediriger vers une page
 */
function redirect($url) {
    header("Location: " . $url);
    exit();
}

/**
 * Rediriger avec message
 */
function redirectWithMessage($url, $message, $type = 'info') {
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
    redirect($url);
}

/**
 * Logger une action
 */
function logAction($action, $entity_type = null, $entity_id = null, $description = null) {
    try {
        $db = getDatabase();
        $user_id = isLoggedIn() ? $_SESSION['user_id'] : null;
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        
        $stmt = $db->prepare("
            INSERT INTO activity_logs 
            (user_id, action, entity_type, entity_id, description, ip_address) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([$user_id, $action, $entity_type, $entity_id, $description, $ip]);
    } catch (Exception $e) {
        if (DEBUG_MODE) {
            error_log("Logging error: " . $e->getMessage());
        }
    }
}

/**
 * Formater une date
 */
function formatDate($date, $format = 'd/m/Y') {
    if (empty($date)) return '-';
    return date($format, strtotime($date));
}

/**
 * Afficher un message flash
 */
function getFlashMessage($type = null) {
    $message = null;
    if (isset($_SESSION['message'])) {
        // Si un type spécifique est demandé
        if ($type && isset($_SESSION['message_type'])) {
            if ($_SESSION['message_type'] !== $type) {
                return '';
            }
        }
        
        $message = $_SESSION['message'];
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
        return $message;
    }
    
    return '';
}

/**
 * Échapper une chaîne pour HTML
 */
function escape($string) {
    if (!is_string($string)) {
        return '';
    }
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Valider un email
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Générer un champ HTML CSRF
 */
function generate_csrf_field() {
    $token = generateCSRFToken();
    echo '<input type="hidden" name="' . CSRF_TOKEN_NAME . '" value="' . $token . '">';
}

// Créer les répertoires s'ils n'existent pas
if (!is_dir(UPLOADS_PATH)) {
    @mkdir(UPLOADS_PATH, 0755, true);
}

if (!is_dir(LOGS_PATH)) {
    @mkdir(LOGS_PATH, 0755, true);
}
